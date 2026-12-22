<?php
/**
 * Categories whose short URL already belongs to something else.
 *
 * @package LightweightPlugins\SEO
 */

declare(strict_types=1);

namespace LightweightPlugins\SEO\Permalinks;

/**
 * Category rules sit at the top of the rewrite rules, so a category called
 * "checkout" would answer instead of the checkout page. Such a category is
 * skipped: it keeps its normal /category/ URL, link and rules included.
 *
 * The skipped IDs are stored when the rewrite rules are built, so links,
 * rules and redirects always work from the same list.
 */
final class CategoryCollisions {

	/**
	 * Option holding the IDs of the skipped categories.
	 */
	public const OPTION = 'lw_seo_category_base_skipped';

	/**
	 * Path segments WordPress reads as part of another URL (/news/feed/).
	 */
	private const ENDPOINTS = [ 'feed', 'rdf', 'rss', 'rss2', 'atom', 'embed', 'page', 'attachment', 'trackback' ];

	/**
	 * Whether a category keeps its /category/ URL.
	 *
	 * @param int $term_id Category ID.
	 * @return bool
	 */
	public static function is_skipped( int $term_id ): bool {
		return in_array( $term_id, self::stored(), true );
	}

	/**
	 * The IDs the current rewrite rules were built with.
	 *
	 * @return array<int, int>
	 */
	public static function stored(): array {
		$ids = get_option( self::OPTION, [] );

		return is_array( $ids ) ? array_values( array_map( 'intval', $ids ) ) : [];
	}

	/**
	 * Detect the skipped categories and store them if the list changed.
	 *
	 * @param array<int, \WP_Term> $categories Categories by ID.
	 * @return array<int, int> Skipped category IDs.
	 */
	public static function refresh( array $categories ): array {
		$skipped = self::detect( $categories );

		if ( self::stored() !== $skipped ) {
			update_option( self::OPTION, $skipped );
		}

		return $skipped;
	}

	/**
	 * Find the categories whose short URL is taken.
	 *
	 * @param array<int, \WP_Term> $categories Categories by ID.
	 * @return array<int, int> Category IDs, ascending.
	 */
	public static function detect( array $categories ): array {
		$slugs    = array_values( array_unique( array_map( static fn( \WP_Term $term ): string => $term->slug, $categories ) ) );
		$taken    = [] === $slugs ? [] : TakenPaths::exact( $slugs );
		$prefixes = TakenPaths::prefixes();
		$years    = TakenPaths::has_root_year_archives();
		$skipped  = [];

		foreach ( $categories as $id => $category ) {
			// The link, not the path: a language plugin can put its prefix in front.
			$short = TakenPaths::relative( CategoryBase::short_link( $category ) );

			if ( self::collides( CategoryPaths::path( $category ), $taken, $prefixes, $years ) || in_array( strtolower( $short ), $taken, true ) ) {
				$skipped[] = $id;
			}
		}

		sort( $skipped );

		return $skipped;
	}

	/**
	 * Whether a category path belongs to something else.
	 *
	 * @param string             $path     Category path ("parent/child").
	 * @param array<int, string> $taken    Lower-case paths of other content.
	 * @param array<int, string> $prefixes Lower-case paths that own everything below them too.
	 * @param bool               $years    Whether /2024/ is a date archive.
	 * @return bool
	 */
	public static function collides( string $path, array $taken, array $prefixes, bool $years ): bool {
		$path = strtolower( trim( $path, '/' ) );

		if ( in_array( $path, $taken, true ) || [] !== array_intersect( explode( '/', $path ), self::ENDPOINTS ) ) {
			return true;
		}

		foreach ( $prefixes as $prefix ) {
			if ( $path === $prefix || str_starts_with( $path, $prefix . '/' ) ) {
				return true;
			}
		}

		return $years && 1 === preg_match( '#^[0-9]{4}(/|$)#', $path );
	}
}
