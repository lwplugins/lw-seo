<?php
/**
 * CategoryBase unit tests.
 *
 * `strip_category_base` serves post categories at /<path>/ instead of
 * /category/<path>/, like Rank Math's option of the same name.
 *
 * @package LightweightPlugins\SEO
 */

declare(strict_types=1);

namespace LightweightPlugins\SEO\Tests\Unit\Permalinks;

use Brain\Monkey\Functions;
use LightweightPlugins\SEO\Permalinks\CategoryBase;
use LightweightPlugins\SEO\Tests\Unit\MonkeyTestCase;
use LightweightPlugins\SEO\Tests\Unit\OptionsStubTrait;

/**
 * @covers \LightweightPlugins\SEO\Permalinks\CategoryBase
 */
final class CategoryBaseTest extends MonkeyTestCase {

	use OptionsStubTrait;

	public function test_the_option_is_off_by_default(): void {
		$this->stub_options( [], [ 'permalink_structure' => '/%postname%/' ] );

		$this->assertFalse( CategoryBase::enabled() );
	}

	public function test_the_option_needs_pretty_permalinks(): void {
		$this->stub_options( [ 'strip_category_base' => true ], [ 'permalink_structure' => '' ] );

		$this->assertFalse( CategoryBase::enabled() );
	}

	public function test_the_option_is_on_with_pretty_permalinks(): void {
		$this->stub_options( [ 'strip_category_base' => true ], [ 'permalink_structure' => '/%postname%/' ] );

		$this->assertTrue( CategoryBase::enabled() );
	}

	public function test_links_and_rules_are_untouched_when_the_option_is_off(): void {
		$this->stub_options( [], [ 'permalink_structure' => '/%postname%/' ] );
		$base  = new CategoryBase();
		$rules = [ 'category/(.+?)/?$' => 'index.php?category_name=$matches[1]' ];

		$this->assertSame( 'https://example.com/category/news/', $base->filter_link( 'https://example.com/category/news/' ) );
		$this->assertSame( $rules, $base->filter_rules( $rules ) );
	}

	public function test_strip_replaces_the_old_prefix(): void {
		$this->assertSame(
			'https://example.com/news/sub/',
			CategoryBase::strip( 'https://example.com/category/news/sub/', 'https://example.com/category/', 'https://example.com/' )
		);
	}

	public function test_strip_keeps_a_link_without_the_old_prefix(): void {
		$link = 'https://example.com/fr/category/news/';

		$this->assertSame( $link, CategoryBase::strip( $link, 'https://example.com/category/', 'https://example.com/' ) );
		$this->assertSame( $link, CategoryBase::strip( $link, '', 'https://example.com/' ) );
	}

	public function test_build_rules_serves_every_category_path_and_redirects_the_old_base(): void {
		$rules = CategoryBase::build_rules( [ 'news', 'news/local' ], 'page', '/category/' );

		$this->assertSame(
			[
				'(news)/(?:feed/)?(feed|rdf|rss|rss2|atom)/?$'       => 'index.php?category_name=$matches[1]&feed=$matches[2]',
				'(news)/embed/?$'                                    => 'index.php?category_name=$matches[1]&embed=true',
				'(news)/page/?([0-9]{1,})/?$'                        => 'index.php?category_name=$matches[1]&paged=$matches[2]',
				'(news)/?$'                                          => 'index.php?category_name=$matches[1]',
				'(news/local)/(?:feed/)?(feed|rdf|rss|rss2|atom)/?$' => 'index.php?category_name=$matches[1]&feed=$matches[2]',
				'(news/local)/embed/?$'                              => 'index.php?category_name=$matches[1]&embed=true',
				'(news/local)/page/?([0-9]{1,})/?$'                  => 'index.php?category_name=$matches[1]&paged=$matches[2]',
				'(news/local)/?$'                                    => 'index.php?category_name=$matches[1]',
				'category/(.+)$'                                     => 'index.php?lw_seo_category_redirect=$matches[1]',
			],
			$rules
		);
	}

	public function test_build_rules_quotes_slugs_and_adds_the_upper_case_encoding(): void {
		$rules = CategoryBase::build_rules( [ 'caf%c3%a9.bar' ], 'page', '' );

		$this->assertArrayHasKey( '(caf%c3%a9\.bar)/?$', $rules );
		$this->assertArrayHasKey( '(caf%C3%A9\.bar)/?$', $rules );
		$this->assertCount( 8, $rules );
	}

	public function test_build_rules_with_a_custom_base_and_front(): void {
		$rules = CategoryBase::build_rules( [ 'news' ], 'page', '/blog/topics/' );

		$this->assertSame( 'index.php?lw_seo_category_redirect=$matches[1]', $rules['blog/topics/(.+)$'] );
	}

	public function test_redirect_path_trims_slashes(): void {
		$this->assertSame( 'news/page/2', CategoryBase::redirect_path( '/news/page/2/' ) );
		$this->assertSame( '', CategoryBase::redirect_path( '/' ) );
	}

	public function test_the_redirect_query_var_is_public(): void {
		$this->assertSame( [ 'p', CategoryBase::QUERY_VAR ], ( new CategoryBase() )->add_query_var( [ 'p' ] ) );
	}

	public function test_a_request_without_the_redirect_var_is_untouched(): void {
		$vars = [ 'category_name' => 'news' ];

		$this->assertSame( $vars, ( new CategoryBase() )->redirect_old_url( $vars ) );
	}

	public function test_the_redirect_var_is_dropped_when_the_option_is_off(): void {
		$this->stub_options( [], [ 'permalink_structure' => '/%postname%/' ] );

		$this->assertSame( [], ( new CategoryBase() )->redirect_old_url( [ CategoryBase::QUERY_VAR => 'news' ] ) );
	}

	public function test_a_category_change_schedules_a_flush_only_when_the_option_is_on(): void {
		if ( ! defined( 'HOUR_IN_SECONDS' ) ) {
			define( 'HOUR_IN_SECONDS', 3600 );
		}
		$calls = 0;
		Functions\when( 'set_transient' )->alias(
			static function () use ( &$calls ): bool {
				++$calls;
				return true;
			}
		);

		$this->stub_options( [], [ 'permalink_structure' => '/%postname%/' ] );
		( new CategoryBase() )->schedule_flush();
		$this->assertSame( 0, $calls );

		$this->stub_options( [ 'strip_category_base' => true ], [ 'permalink_structure' => '/%postname%/' ] );
		( new CategoryBase() )->schedule_flush();
		$this->assertSame( 1, $calls );
	}
}
