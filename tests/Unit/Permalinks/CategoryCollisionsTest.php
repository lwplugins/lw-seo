<?php
/**
 * CategoryCollisions unit tests.
 *
 * @package LightweightPlugins\SEO
 */

declare(strict_types=1);

namespace LightweightPlugins\SEO\Tests\Unit\Permalinks;

use LightweightPlugins\SEO\Permalinks\CategoryCollisions;
use LightweightPlugins\SEO\Tests\Unit\MonkeyTestCase;

/**
 * @covers \LightweightPlugins\SEO\Permalinks\CategoryCollisions
 */
final class CategoryCollisionsTest extends MonkeyTestCase {

	/**
	 * @dataProvider provide_paths
	 */
	public function test_a_category_collides_when_its_url_belongs_to_something_else( string $path, bool $expected ): void {
		$taken    = [ 'about', 'services/web', 'caf%c3%a9' ];
		$prefixes = [ 'checkout', 'my-account', 'tag', 'blog/author' ];

		$this->assertSame( $expected, CategoryCollisions::collides( $path, $taken, $prefixes, true ) );
	}

	/**
	 * @return array<string, array{string, bool}>
	 */
	public static function provide_paths(): array {
		return [
			'free'                              => [ 'news', false ],
			'free child'                        => [ 'news/local', false ],
			'page'                              => [ 'about', true ],
			'page, encoding in upper case'      => [ 'caf%C3%A9', true ],
			'child of a page path that is free' => [ 'about/team-news', false ],
			'child page'                        => [ 'services/web', true ],
			'parent of a page'                  => [ 'services', false ],
			'checkout'                          => [ 'checkout', true ],
			'account endpoint'                  => [ 'my-account/orders', true ],
			'similar name'                      => [ 'checkout-tips', false ],
			'tag base'                          => [ 'tag/news', true ],
			'nested base'                       => [ 'blog/author', true ],
			'parent of a nested base'           => [ 'blog', false ],
			'feed of the parent'                => [ 'news/feed', true ],
			'pagination'                        => [ 'page', true ],
			'year archive'                      => [ '2024', true ],
			'child of a year'                   => [ '2024/07', true ],
			'year in a name'                    => [ '2024-plans', false ],
			'child year'                        => [ 'news/2024', false ],
		];
	}

	public function test_a_year_is_free_when_date_archives_are_elsewhere(): void {
		$this->assertFalse( CategoryCollisions::collides( '2024', [], [], false ) );
	}
}
