<?php
/**
 * URL paths used by everything other than post categories.
 *
 * @package LightweightPlugins\SEO
 */

declare(strict_types=1);

namespace LightweightPlugins\SEO\Permalinks;

use LightweightPlugins\SEO\Content\PostTypes;
use LightweightPlugins\SEO\Content\QueryArgs;
use LightweightPlugins\SEO\Markdown\RequestPath;

/**
 * Collects the paths a category without its base must not take over.
 *
 * Paths are lower case and relative to the site home, so a subdirectory
 * install compares the same values.
 */
final class TakenPaths {

	/**
	 * WordPress paths outside the rewrite rules.
	 */
	private const CORE = [ 'comments', 'wp-admin', 'wp-content', 'wp-includes', 'wp-login.php', 'xmlrpc.php' ];

	/**
	 * WooCommerce pages with endpoints below them (/my-account/orders/).
	 */
	private const WOO_PAGES = [ 'shop', 'cart', 'checkout', 'myaccount' ];

	/**
	 * Paths of the posts, pages, post type archives and terms that can meet
	 * a category with one of these slugs.
	 *
	 * @param array<int, string> $slugs Category slugs.
	 * @return array<int, string>
	 */
	public static function exact( array $slugs ): array {
		$urls = array_merge( self::post_urls( $slugs ), self::term_urls( $slugs ) );

		foreach ( array_keys( PostTypes::post_types() ) as $post_type ) {
			$urls[] = (string) get_post_type_archive_link( $post_type );
		}

		return self::normalize( array_map( [ self::class, 'relative' ], $urls ) );
	}

	/**
	 * Paths that own everything below them: WordPress directories, the REST
	 * API, author, search, taxonomy and post type bases, the WooCommerce
	 * pages and the category base itself (its URLs are redirected).
	 *
	 * @return array<int, string>
	 */
	public static function prefixes(): array {
		global $wp_rewrite;

		$paths   = self::CORE;
		$paths[] = rest_get_url_prefix();
		$paths[] = CategoryBase::old_prefix();
		$paths[] = self::fixed_part( $wp_rewrite->get_author_permastruct() );
		$paths[] = self::fixed_part( $wp_rewrite->get_search_permastruct() );

		foreach ( array_keys( PostTypes::post_types() + PostTypes::taxonomies() ) as $name ) {
			if ( 'category' !== $name ) {
				$paths[] = self::fixed_part( $wp_rewrite->get_extra_permastruct( $name ) );
			}
		}

		if ( function_exists( 'wc_get_page_id' ) ) {
			foreach ( self::WOO_PAGES as $page ) {
				$paths[] = (string) get_page_uri( max( 0, (int) wc_get_page_id( $page ) ) );
			}
		}

		// A structure that starts with the permalink front only (/blog/%post%/)
		// does not own the front: other content lives there too.
		return array_values( array_diff( self::normalize( $paths ), self::normalize( [ (string) $wp_rewrite->front ] ) ) );
	}

	/**
	 * Whether year archives live at the root (/2024/).
	 *
	 * @return bool
	 */
	public static function has_root_year_archives(): bool {
		global $wp_rewrite;

		return str_starts_with( ltrim( (string) $wp_rewrite->get_date_permastruct(), '/' ), '%year%' );
	}

	/**
	 * Path of a URL relative to the site home, without outer slashes.
	 *
	 * @param string $url URL.
	 * @return string
	 */
	public static function relative( string $url ): string {
		return RequestPath::relative( (string) wp_parse_url( $url, PHP_URL_PATH ), (string) wp_parse_url( home_url(), PHP_URL_PATH ) );
	}

	/**
	 * URLs of the published posts, of any public type, with one of the slugs.
	 *
	 * @param array<int, string> $slugs Slugs.
	 * @return array<int, string>
	 */
	private static function post_urls( array $slugs ): array {
		$posts = get_posts(
			QueryArgs::filter(
				[
					'post_type'              => array_keys( PostTypes::post_types() ),
					'post_status'            => [ 'publish', 'private' ],
					'post_name__in'          => $slugs,
					'numberposts'            => -1,
					'update_post_meta_cache' => false,
				],
				QueryArgs::PERMALINKS
			)
		);

		return array_map( static fn( $post ): string => (string) get_permalink( $post ), $posts );
	}

	/**
	 * URLs of the terms of other public taxonomies with one of the slugs
	 * (product categories can be served without a base too).
	 *
	 * @param array<int, string> $slugs Slugs.
	 * @return array<int, string>
	 */
	private static function term_urls( array $slugs ): array {
		$taxonomies = array_values( array_diff( array_map( 'strval', array_keys( PostTypes::taxonomies() ) ), [ 'category' ] ) );

		if ( [] === $taxonomies ) {
			return [];
		}

		$terms = get_terms(
			QueryArgs::filter(
				[
					'taxonomy'   => $taxonomies,
					'slug'       => $slugs,
					'hide_empty' => false,
				],
				QueryArgs::PERMALINKS
			)
		);
		$urls  = [];

		foreach ( is_array( $terms ) ? $terms : [] as $term ) {
			$link = $term instanceof \WP_Term ? get_term_link( $term ) : '';

			if ( is_string( $link ) ) {
				$urls[] = $link;
			}
		}

		return $urls;
	}

	/**
	 * The part of a permastruct before its first placeholder.
	 *
	 * @param string|false $struct Permastruct, false when there is none.
	 * @return string
	 */
	private static function fixed_part( $struct ): string {
		return explode( '%', (string) $struct )[0];
	}

	/**
	 * Lower case, without outer slashes, empty values and duplicates.
	 *
	 * @param array<int, string> $paths Paths.
	 * @return array<int, string>
	 */
	private static function normalize( array $paths ): array {
		$paths = array_map( static fn( string $path ): string => strtolower( trim( $path, '/' ) ), $paths );

		return array_values( array_unique( array_filter( $paths, static fn( string $path ): bool => '' !== $path ) ) );
	}
}
