<?php
/**
 * Title template and noindex options for every public custom post type.
 *
 * @package LightweightPlugins\SEO
 */

declare(strict_types=1);

namespace LightweightPlugins\SEO\Meta;

use LightweightPlugins\SEO\Content\PostTypes;

/**
 * Posts, pages and WooCommerce products have fixed option defaults; every
 * other public post type gets a `title_<type>` and a `noindex_<type>`
 * default here, plus a `title_ptarchive_<type>` when it has an archive, so
 * the settings screen, the CLI and the migrations keep them.
 *
 * The title defaults are empty: an empty template keeps the title WordPress
 * builds, which is what these post types printed before they had a setting.
 *
 * A post type can carry the name of another setting ("author") or of a
 * public taxonomy: its keys are then `title_pt_<type>` / `noindex_pt_<type>`,
 * see option_name().
 *
 * The list is read once post types are registered (late on init); before
 * that it is empty.
 */
final class PostTypeTemplates {

	/**
	 * Post types whose options are fixed defaults in Options.
	 */
	private const BUILT_IN = [ 'post', 'page', 'product' ];

	/**
	 * Names whose `title_<name>` / `noindex_<name>` keys belong to another
	 * setting (a post type called "author" must not take over the author archive).
	 */
	private const RESERVED = [ 'home', 'author', 'date', 'search', '404', 'category', 'post_tag' ];

	/**
	 * Post type names with dynamic options.
	 *
	 * @var array<int, string>
	 */
	private static array $post_types = [];

	/**
	 * Post type names (among $post_types) that have an archive.
	 *
	 * @var array<int, string>
	 */
	private static array $archives = [];

	/**
	 * Read the post types after every plugin has registered its own.
	 *
	 * @return void
	 */
	public static function register(): void {
		add_action( 'init', [ self::class, 'load' ], PHP_INT_MAX );
	}

	/**
	 * Read the public post types and which of them have an archive.
	 *
	 * @return void
	 */
	public static function load(): void {
		$names    = array_keys( PostTypes::post_types() );
		$archives = [];

		foreach ( $names as $name ) {
			$object = get_post_type_object( (string) $name );

			if ( $object instanceof \WP_Post_Type && ! empty( $object->has_archive ) ) {
				$archives[] = (string) $name;
			}
		}

		self::set( $names, $archives );
	}

	/**
	 * Set the post type names (posts, pages and products are left out).
	 *
	 * @param array<int, string> $names    Post type names.
	 * @param array<int, string> $archives Names of the post types that have an archive.
	 * @return void
	 */
	public static function set( array $names, array $archives = [] ): void {
		self::$post_types = array_values( array_diff( array_map( 'strval', $names ), self::BUILT_IN ) );
		self::$archives   = array_values( array_intersect( self::$post_types, array_map( 'strval', $archives ) ) );
	}

	/**
	 * Post type names with dynamic options.
	 *
	 * @return array<int, string>
	 */
	public static function post_types(): array {
		return self::$post_types;
	}

	/**
	 * Post type names with dynamic options that have an archive.
	 *
	 * @return array<int, string>
	 */
	public static function archives(): array {
		return self::$archives;
	}

	/**
	 * The name a post type has in its `title_<name>` and `noindex_<name>`
	 * option keys: the post type name, prefixed when those keys belong to
	 * another setting or to a public taxonomy.
	 *
	 * @param string $post_type Post type name.
	 * @return string
	 */
	public static function option_name( string $post_type ): string {
		if ( in_array( $post_type, self::BUILT_IN, true ) ) {
			return $post_type;
		}

		$taken = in_array( $post_type, self::RESERVED, true ) || in_array( $post_type, TaxonomyTemplates::taxonomies(), true );

		return $taken ? 'pt_' . $post_type : $post_type;
	}

	/**
	 * Option defaults for the post types.
	 *
	 * @return array<string, string|bool>
	 */
	public static function defaults(): array {
		$defaults = [];

		foreach ( self::$post_types as $post_type ) {
			$name = self::option_name( $post_type );

			$defaults[ 'title_' . $name ] = '';

			if ( in_array( $post_type, self::$archives, true ) ) {
				$defaults[ 'title_ptarchive_' . $post_type ] = '';
			}

			$defaults[ 'noindex_' . $name ] = false;
		}

		return $defaults;
	}
}
