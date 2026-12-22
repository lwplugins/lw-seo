<?php
/**
 * Optional removal of the category base from post category URLs.
 *
 * @package LightweightPlugins\SEO
 */

declare(strict_types=1);

namespace LightweightPlugins\SEO\Permalinks;

use LightweightPlugins\SEO\Options;
use LightweightPlugins\SEO\RewriteFlusher;

/**
 * With `strip_category_base` on, post categories are served at
 * `/<category-path>/` instead of `/category/<category-path>/`:
 *
 * - category links lose the category permastruct prefix;
 * - the category rewrite rules are repeated for every category path without
 *   the base (at the top of the rule list, like core's category rules);
 * - the core rules stay behind them, flagged, so an old `/category/<path>`
 *   URL is redirected (CategoryRedirect).
 *
 * A category whose short URL already belongs to a page or another part of
 * the site is skipped (CategoryCollisions): it keeps core's link and rules.
 *
 * The hooks are always registered and read the option when they run, so a
 * flush in the request that turns the option on (the Rank Math import)
 * already builds the right rules. Turning the option on or off, and
 * adding, editing or deleting a category, schedules a rewrite flush.
 */
final class CategoryBase {

	/**
	 * Option key.
	 */
	public const OPTION = 'strip_category_base';

	/**
	 * Query var that flags a request matched by an old category URL.
	 */
	public const QUERY_VAR = 'lw_seo_category_redirect';

	/**
	 * Return the short link of skipped categories too (short_link()).
	 *
	 * @var bool
	 */
	private static bool $ignore_collisions = false;

	/**
	 * Register the hooks.
	 *
	 * @return void
	 */
	public function register(): void {
		add_filter( 'category_link', [ $this, 'filter_link' ], 10, 2 );
		add_filter( 'category_rewrite_rules', [ $this, 'filter_rules' ] );
		add_filter( 'query_vars', [ $this, 'add_query_var' ] );
		add_filter( 'request', [ new CategoryRedirect(), 'handle' ] );

		add_action( 'created_category', [ $this, 'schedule_flush' ] );
		add_action( 'edited_category', [ $this, 'schedule_flush' ] );
		add_action( 'delete_category', [ $this, 'schedule_flush' ] );

		( new CollisionWatcher() )->register();
	}

	/**
	 * Whether the option is on and the site uses pretty permalinks.
	 *
	 * @return bool
	 */
	public static function enabled(): bool {
		return (bool) Options::get( self::OPTION ) && '' !== (string) get_option( 'permalink_structure' );
	}

	/**
	 * Drop the category base from a category link.
	 *
	 * @param string $link    Category link.
	 * @param int    $term_id Category ID.
	 * @return string
	 */
	public function filter_link( string $link, int $term_id = 0 ): string {
		if ( ! self::enabled() || ( ! self::$ignore_collisions && CategoryCollisions::is_skipped( $term_id ) ) ) {
			return $link;
		}

		$prefix = self::old_prefix();

		return '' === $prefix ? $link : self::strip( $link, home_url( '/' . $prefix ), home_url( '/' . self::root() ) );
	}

	/**
	 * The link a category has, or would have if nothing else used its URL.
	 *
	 * @param \WP_Term $category Category.
	 * @return string
	 */
	public static function short_link( \WP_Term $category ): string {
		self::$ignore_collisions = true;
		$link                    = get_term_link( $category );
		self::$ignore_collisions = false;

		return is_string( $link ) ? $link : '';
	}

	/**
	 * Replace the old URL prefix of a link with the new one.
	 *
	 * @param string $link       Category link.
	 * @param string $old_prefix Old prefix, e.g. https://example.com/category/.
	 * @param string $new_prefix New prefix, e.g. https://example.com/.
	 * @return string The link without the base; unchanged if it does not start with the old prefix.
	 */
	public static function strip( string $link, string $old_prefix, string $new_prefix ): string {
		if ( '' === $old_prefix || ! str_starts_with( $link, $old_prefix ) ) {
			return $link;
		}

		return $new_prefix . substr( $link, strlen( $old_prefix ) );
	}

	/**
	 * The category permastruct without the category placeholder: "category/"
	 * by default, "blog/topics/" with a "/blog" front and a "topics" base.
	 *
	 * @return string
	 */
	public static function old_prefix(): string {
		global $wp_rewrite;

		if ( ! $wp_rewrite instanceof \WP_Rewrite ) {
			return '';
		}

		$prefix = trim( str_replace( '%category%', '', (string) $wp_rewrite->get_category_permastruct() ), '/' );

		return '' === $prefix ? '' : $prefix . '/';
	}

	/**
	 * What every permalink starts with: "index.php/" on a site without URL
	 * rewriting, '' otherwise.
	 *
	 * @return string
	 */
	public static function root(): string {
		global $wp_rewrite;

		return $wp_rewrite instanceof \WP_Rewrite ? (string) $wp_rewrite->root : '';
	}

	/**
	 * Add the category rewrite rules without the base.
	 *
	 * @param array<string, string> $rules Core category rules.
	 * @return array<string, string>
	 */
	public function filter_rules( array $rules ): array {
		if ( ! self::enabled() ) {
			return $rules;
		}

		$categories = CategoryPaths::categories();
		$skipped    = CategoryCollisions::refresh( $categories );
		$paths      = array_map( [ CategoryPaths::class, 'path' ], array_diff_key( $categories, array_flip( $skipped ) ) );

		return self::build_rules( $rules, array_values( $paths ), self::old_prefix(), self::root() );
	}

	/**
	 * Rewrite rules for the category paths, followed by the core rules, which
	 * flag their request as an old URL.
	 *
	 * Working from the core rules keeps everything they serve: feeds, pages,
	 * embeds and the endpoints plugins add to categories (/md).
	 *
	 * @param array<string, string> $rules      Core category rules.
	 * @param array<int, string>    $paths      Category paths.
	 * @param string                $old_prefix Category prefix in the rules, e.g. "category/".
	 * @param string                $root       Prefix of the new rules ('' or "index.php/").
	 * @return array<string, string>
	 */
	public static function build_rules( array $rules, array $paths, string $old_prefix, string $root ): array {
		$pattern = $old_prefix . '(.+?)';
		$new     = [];

		foreach ( $paths as $path ) {
			foreach ( array_unique( [ $path, self::upper_encoded( $path ) ] ) as $variant ) {
				foreach ( $rules as $regex => $query ) {
					if ( str_starts_with( $regex, $pattern ) ) {
						$new[ $root . '(' . preg_quote( $variant, '#' ) . ')' . substr( $regex, strlen( $pattern ) ) ] = $query;
					}
				}
			}
		}

		return $new + array_map( static fn( string $query ): string => $query . '&' . self::QUERY_VAR . '=1', $rules );
	}

	/**
	 * Percent-encoded slugs (non-Latin names) with the encoding in upper
	 * case, which is how browsers send them.
	 *
	 * @param string $path Category path.
	 * @return string
	 */
	private static function upper_encoded( string $path ): string {
		if ( ! str_contains( $path, '%' ) ) {
			return $path;
		}

		return (string) preg_replace_callback( '/%[0-9a-f]{2}/i', static fn( array $match ): string => strtoupper( $match[0] ), $path );
	}

	/**
	 * Register the redirect query var.
	 *
	 * @param array<int, string> $vars Public query vars.
	 * @return array<int, string>
	 */
	public function add_query_var( array $vars ): array {
		$vars[] = self::QUERY_VAR;

		return $vars;
	}

	/**
	 * Schedule a rewrite flush (categories changed while the option is on).
	 *
	 * @return void
	 */
	public function schedule_flush(): void {
		if ( self::enabled() ) {
			set_transient( RewriteFlusher::FLAG, 1, HOUR_IN_SECONDS );
		}
	}
}
