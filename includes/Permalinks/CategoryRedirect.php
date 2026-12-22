<?php
/**
 * Redirects old category URLs to the ones without the base.
 *
 * @package LightweightPlugins\SEO
 */

declare(strict_types=1);

namespace LightweightPlugins\SEO\Permalinks;

/**
 * Handles the requests the flagged core category rules matched.
 *
 * The target is the link of the category, so it is always on this site, has
 * the right parents and cannot loop. Whatever cannot be redirected (an
 * unknown or a skipped category) runs as the plain category request it is
 * without the option.
 */
final class CategoryRedirect {

	/**
	 * Answer an old category URL with a 301 to the URL without the base.
	 *
	 * @param array<string, mixed> $query_vars Parsed query vars.
	 * @return array<string, mixed>
	 */
	public function handle( array $query_vars ): array {
		if ( ! array_key_exists( CategoryBase::QUERY_VAR, $query_vars ) ) {
			return $query_vars;
		}

		unset( $query_vars[ CategoryBase::QUERY_VAR ] );

		$name   = $query_vars['category_name'] ?? '';
		$method = sanitize_key( wp_unslash( $_SERVER['REQUEST_METHOD'] ?? 'GET' ) );

		if ( ! is_string( $name ) || '' === $name || ! CategoryBase::enabled() || ! in_array( $method, [ 'get', 'head' ], true ) ) {
			return $query_vars;
		}

		$target = self::target( $name );

		if ( '' === $target ) {
			return $query_vars;
		}

		// Encoded octets of the query are kept; wp_safe_redirect() sanitizes the URL.
		$uri = (string) wp_unslash( $_SERVER['REQUEST_URI'] ?? '' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

		wp_safe_redirect( self::with_query( $target, explode( '?', $uri, 2 )[1] ?? '' ), 301, 'LW SEO' );
		exit;
	}

	/**
	 * URL an old category request belongs to, '' when it must not redirect.
	 *
	 * @param string $name Category path the rule matched ("parent/child").
	 * @return string
	 */
	private static function target( string $name ): string {
		global $wp;

		$prefix = CategoryBase::old_prefix();
		// WordPress reports the path without "index.php/" on a site without URL rewriting.
		$suffix = self::suffix( (string) $wp->request, substr( $prefix, strlen( CategoryBase::root() ) ), $name );
		$parts  = self::segments( $name );
		$term   = null === $suffix ? false : get_term_by( 'slug', (string) end( $parts ), 'category' );

		if ( ! $term instanceof \WP_Term || CategoryCollisions::is_skipped( $term->term_id ) ) {
			return '';
		}

		$link = get_term_link( $term );

		// Another plugin may have put the base back.
		if ( ! is_string( $link ) || str_contains( $link, '/' . $prefix ) ) {
			return '';
		}

		return '' === $suffix ? $link : trailingslashit( $link ) . user_trailingslashit( (string) $suffix, 'category' );
	}

	/**
	 * What follows the category path in an old URL ("page/2", "feed").
	 *
	 * @param string $request Requested path, relative to the home URL.
	 * @param string $prefix  Old prefix, e.g. "category/".
	 * @param string $name    Category path the rule matched, decoded.
	 * @return string|null Null when the request is not an old category URL.
	 */
	public static function suffix( string $request, string $prefix, string $name ): ?string {
		$path   = '/' . implode( '/', self::segments( $request ) ) . '/';
		$offset = '' === $prefix ? false : strpos( $path, '/' . $prefix );

		if ( false === $offset ) {
			return null;
		}

		$rest = self::segments( substr( $path, $offset + strlen( $prefix ) + 1 ) );

		return implode( '/', array_slice( $rest, count( self::segments( $name ) ) ) );
	}

	/**
	 * Add the query string of the request to the target, as core's canonical
	 * redirects do.
	 *
	 * @param string $url   Target URL.
	 * @param string $query Raw query string.
	 * @return string
	 */
	public static function with_query( string $url, string $query ): string {
		$pairs = array_filter(
			explode( '&', $query ),
			static fn( string $pair ): bool => '' !== $pair && ! str_starts_with( $pair, CategoryBase::QUERY_VAR )
		);

		return [] === $pairs ? $url : $url . '?' . implode( '&', $pairs );
	}

	/**
	 * Non-empty segments of a path.
	 *
	 * @param string $path Path.
	 * @return array<int, string>
	 */
	private static function segments( string $path ): array {
		return array_values( array_filter( explode( '/', $path ), static fn( string $segment ): bool => '' !== $segment ) );
	}
}
