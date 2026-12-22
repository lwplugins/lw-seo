<?php
/**
 * Post categories and their URL paths.
 *
 * @package LightweightPlugins\SEO
 */

declare(strict_types=1);

namespace LightweightPlugins\SEO\Permalinks;

use LightweightPlugins\SEO\Content\QueryArgs;

/**
 * Reads every post category and the path its URL is built from.
 */
final class CategoryPaths {

	/**
	 * Every category of the site, empty ones and every language included.
	 *
	 * @return array<int, \WP_Term> Keyed by term ID.
	 */
	public static function categories(): array {
		$terms = get_terms(
			QueryArgs::filter(
				[
					'taxonomy'   => 'category',
					'hide_empty' => false,
				],
				QueryArgs::PERMALINKS
			)
		);

		$categories = [];
		foreach ( is_array( $terms ) ? $terms : [] as $term ) {
			if ( $term instanceof \WP_Term ) {
				$categories[ $term->term_id ] = $term;
			}
		}

		return $categories;
	}

	/**
	 * Path of a category, its parents included ("parent/child").
	 *
	 * @param \WP_Term $category Category.
	 * @return string
	 */
	public static function path( \WP_Term $category ): string {
		$parents = '';

		if ( $category->parent > 0 && $category->parent !== $category->term_id ) {
			$chain   = get_category_parents( $category->parent, false, '/', true );
			$parents = is_string( $chain ) ? $chain : '';
		}

		return $parents . $category->slug;
	}
}
