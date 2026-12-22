<?php
/**
 * CategoryRedirect unit tests.
 *
 * @package LightweightPlugins\SEO
 */

declare(strict_types=1);

namespace LightweightPlugins\SEO\Tests\Unit\Permalinks;

use Brain\Monkey\Functions;
use LightweightPlugins\SEO\Permalinks\CategoryBase;
use LightweightPlugins\SEO\Permalinks\CategoryRedirect;
use LightweightPlugins\SEO\Tests\Unit\MonkeyTestCase;
use LightweightPlugins\SEO\Tests\Unit\OptionsStubTrait;

/**
 * @covers \LightweightPlugins\SEO\Permalinks\CategoryRedirect
 */
final class CategoryRedirectTest extends MonkeyTestCase {

	use OptionsStubTrait;

	protected function setUp(): void {
		parent::setUp();
		Functions\when( 'wp_unslash' )->returnArg();
		Functions\when( 'sanitize_key' )->alias( static fn( $key ) => strtolower( (string) $key ) );
	}

	/**
	 * @dataProvider provide_requests
	 */
	public function test_suffix_is_what_follows_the_category_path( string $request, string $category_name, ?string $expected ): void {
		$this->assertSame( $expected, CategoryRedirect::suffix( $request, 'category/', $category_name ) );
	}

	/**
	 * @return array<string, array{string, string, string|null}>
	 */
	public static function provide_requests(): array {
		return [
			'category'          => [ 'category/news', 'news', '' ],
			'page'              => [ 'category/news/page/2', 'news', 'page/2' ],
			'child feed'        => [ 'category/news/local/feed/atom', 'news/local', 'feed/atom' ],
			'markdown'          => [ 'category/news/md', 'news', 'md' ],
			'non-Latin'         => [ 'category/%D0%BA%D0%B0/page/2', 'ка', 'page/2' ],
			'language prefix'   => [ 'fr/category/news/page/2', 'news', 'page/2' ],
			'double slashes'    => [ 'category///news//page/2', 'news', 'page/2' ],
			'not an old URL'    => [ 'news', 'news', null ],
			'plain home page'   => [ '', 'news', null ],
			'base inside a word' => [ 'subcategory/news', 'news', null ],
		];
	}

	/**
	 * @dataProvider provide_query_strings
	 */
	public function test_query_string_is_kept( string $query, string $expected ): void {
		$this->assertSame( $expected, CategoryRedirect::with_query( 'https://example.com/news/', $query ) );
	}

	/**
	 * @return array<string, array{string, string}>
	 */
	public static function provide_query_strings(): array {
		return [
			'none'    => [ '', 'https://example.com/news/' ],
			'utm'     => [ 'utm_source=a%20b&x=1', 'https://example.com/news/?utm_source=a%20b&x=1' ],
			'own var' => [ 'a=1&' . CategoryBase::QUERY_VAR . '=1&' . CategoryBase::QUERY_VAR . '[]=2&b=2', 'https://example.com/news/?a=1&b=2' ],
		];
	}

	/**
	 * @dataProvider provide_flag_values
	 */
	public function test_the_flag_is_dropped_when_there_is_nothing_to_redirect( mixed $flag ): void {
		$this->stub_options( [], [ 'permalink_structure' => '/%postname%/' ] );

		$this->assertSame(
			[ 'category_name' => 'news' ],
			( new CategoryRedirect() )->handle(
				[
					'category_name'         => 'news',
					CategoryBase::QUERY_VAR => $flag,
				]
			)
		);
	}

	/**
	 * @return array<string, array{mixed}>
	 */
	public static function provide_flag_values(): array {
		return [
			'string' => [ '1' ],
			'array'  => [ [ 'a' ] ],
		];
	}

	public function test_an_array_category_name_is_left_alone(): void {
		$this->stub_options( [ 'strip_category_base' => true ], [ 'permalink_structure' => '/%postname%/' ] );
		Functions\expect( 'wp_safe_redirect' )->never();

		$this->assertSame(
			[ 'category_name' => [ 'x' ] ],
			( new CategoryRedirect() )->handle(
				[
					'category_name'         => [ 'x' ],
					CategoryBase::QUERY_VAR => '1',
				]
			)
		);
	}

	public function test_a_request_without_the_flag_is_untouched(): void {
		$vars = [ 'category_name' => 'news' ];

		$this->assertSame( $vars, ( new CategoryRedirect() )->handle( $vars ) );
	}
}
