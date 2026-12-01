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
 * `/<category-path>/` instead of `/category/<category-path>/`, the same
 * URLs as Rank Math's and Yoast SEO's "strip category base":
 *
 * - category links lose the category permastruct prefix;
 * - the category rewrite rules are rebuilt from the category paths (they
 *   stay at the top of the rule list, like core's category rules);
 * - an old `/category/<path>` URL answers with a 301 to the new one.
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
	 * Query var set by the rule that matches an old category URL.
	 */
	public const QUERY_VAR = 'lw_seo_category_redirect';

	/**
	 * Register the hooks.
	 *
	 * @return void
	 */
	public function register(): void {
		add_filter( 'category_link', [ $this, 'filter_link' ], 10, 1 );
		add_filter( 'category_rewrite_rules', [ $this, 'filter_rules' ] );
		add_filter( 'query_vars', [ $this, 'add_query_var' ] );
		add_filter( 'request', [ $this, 'redirect_old_url' ] );

		add_action( 'created_category', [ $this, 'schedule_flush' ] );
		add_action( 'edited_category', [ $this, 'schedule_flush' ] );
		add_action( 'delete_category', [ $this, 'schedule_flush' ] );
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
	 * @param string $link Category link.
	 * @return string
	 */
	public function filter_link( string $link ): string {
		if ( ! self::enabled() ) {
			return $link;
		}

		return self::strip( $link, home_url( self::old_prefix() ), home_url( '/' ) );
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
	 * The category permastruct without the category placeholder, with a
	 * leading and a trailing slash: "/category/" by default, "/blog/topics/"
	 * with a "/blog" front and a "topics" category base.
	 *
	 * @return string
	 */
	private static function old_prefix(): string {
		global $wp_rewrite;

		if ( ! $wp_rewrite instanceof \WP_Rewrite ) {
			return '';
		}

		$prefix = trim( str_replace( '%category%', '', (string) $wp_rewrite->get_category_permastruct() ), '/' );

		return '' === $prefix ? '' : '/' . $prefix . '/';
	}

	/**
	 * Rebuild the category rewrite rules without the base.
	 *
	 * @param array<string, string> $rules Core category rules.
	 * @return array<string, string>
	 */
	public function filter_rules( array $rules ): array {
		if ( ! self::enabled() ) {
			return $rules;
		}

		global $wp_rewrite;

		$paths = [];

		/**
		 * Every category, empty ones included.
		 *
		 * @var array<int, \WP_Term> $categories
		 */
		$categories = get_categories( [ 'hide_empty' => false ] );

		foreach ( $categories as $category ) {
			$paths[] = self::path( $category );
		}

		return self::build_rules( $paths, (string) $wp_rewrite->pagination_base, self::old_prefix() );
	}

	/**
	 * Path of a category, its parents included ("parent/child").
	 *
	 * @param \WP_Term $category Category.
	 * @return string
	 */
	private static function path( \WP_Term $category ): string {
		$parents = '';

		if ( $category->parent > 0 && $category->parent !== $category->term_id ) {
			$chain   = get_category_parents( $category->parent, false, '/', true );
			$parents = is_string( $chain ) ? $chain : '';
		}

		return $parents . $category->slug;
	}

	/**
	 * Rewrite rules for the category paths, plus the rule that sends an old
	 * URL to the redirect.
	 *
	 * @param array<int, string> $paths           Category paths.
	 * @param string             $pagination_base Rewrite pagination base ("page").
	 * @param string             $old_prefix      Old URL prefix ("/category/"), '' for none.
	 * @return array<string, string>
	 */
	public static function build_rules( array $paths, string $pagination_base, string $old_prefix ): array {
		$rules = [];

		foreach ( $paths as $path ) {
			$variants = array_unique( [ $path, self::upper_encoded( $path ) ] );

			foreach ( $variants as $variant ) {
				$quoted = '(' . preg_quote( $variant, '#' ) . ')';

				$rules[ $quoted . '/(?:feed/)?(feed|rdf|rss|rss2|atom)/?$' ]    = 'index.php?category_name=$matches[1]&feed=$matches[2]';
				$rules[ $quoted . '/embed/?$' ]                                 = 'index.php?category_name=$matches[1]&embed=true';
				$rules[ $quoted . '/' . $pagination_base . '/?([0-9]{1,})/?$' ] = 'index.php?category_name=$matches[1]&paged=$matches[2]';
				$rules[ $quoted . '/?$' ]                                       = 'index.php?category_name=$matches[1]';
			}
		}

		if ( '' !== $old_prefix ) {
			$rules[ ltrim( $old_prefix, '/' ) . '(.+)$' ] = 'index.php?' . self::QUERY_VAR . '=$matches[1]';
		}

		return $rules;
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
	 * Answer an old category URL with a 301 to the URL without the base.
	 *
	 * @param array<string, mixed> $query_vars Parsed query vars.
	 * @return array<string, mixed>
	 */
	public function redirect_old_url( array $query_vars ): array {
		if ( ! isset( $query_vars[ self::QUERY_VAR ] ) ) {
			return $query_vars;
		}

		$path = self::redirect_path( (string) $query_vars[ self::QUERY_VAR ] );

		if ( '' === $path || ! self::enabled() ) {
			unset( $query_vars[ self::QUERY_VAR ] );
			return $query_vars;
		}

		wp_safe_redirect( home_url( '/' . user_trailingslashit( $path, 'category' ) ), 301, 'LW SEO' );
		exit;
	}

	/**
	 * The matched old path, without leading or trailing slashes.
	 *
	 * @param string $matched Path the old-URL rule captured.
	 * @return string
	 */
	public static function redirect_path( string $matched ): string {
		return trim( $matched, '/' );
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
