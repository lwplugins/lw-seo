<?php
/**
 * TitleFilter unit tests.
 *
 * @package LightweightPlugins\SEO
 */

declare(strict_types=1);

namespace LightweightPlugins\SEO\Tests\Unit;

use Brain\Monkey\Functions;
use LightweightPlugins\SEO\Meta\TaxonomyTemplates;
use LightweightPlugins\SEO\Meta\TitleFilter;
use LightweightPlugins\SEO\Options;

/**
 * @covers \LightweightPlugins\SEO\Meta\TitleFilter
 */
final class TitleFilterTest extends MonkeyTestCase {

	protected function setUp(): void {
		parent::setUp();
		Options::clear_cache();

		Functions\when( 'wp_parse_args' )->alias(
			static fn( $args, $defaults = [] ) => array_merge( (array) $defaults, (array) $args )
		);
		Functions\when( 'get_option' )->alias(
			static fn( string $key, $default_value = false ) => match ( $key ) {
				'lw_seo_options' => [],
				'page_for_posts' => 12,
				default          => $default_value,
			}
		);
		Functions\when( 'get_bloginfo' )->alias(
			static fn( string $show ) => 'Site' === $show ? 'Site' : ( 'name' === $show ? 'Site' : 'Tagline' )
		);
		Functions\when( 'is_front_page' )->justReturn( false );
		Functions\when( 'is_home' )->justReturn( false );
		Functions\when( 'is_singular' )->justReturn( false );
		Functions\when( 'is_post_type_archive' )->justReturn( false );
		Functions\when( 'is_category' )->justReturn( false );
		Functions\when( 'is_tag' )->justReturn( false );
		Functions\when( 'is_tax' )->justReturn( false );
		Functions\when( 'is_author' )->justReturn( false );
		Functions\when( 'is_search' )->justReturn( false );
		Functions\when( 'is_404' )->justReturn( false );
	}

	protected function tearDown(): void {
		Options::clear_cache();
		parent::tearDown();
	}

	public function test_front_page_uses_home_template(): void {
		Functions\when( 'is_front_page' )->justReturn( true );
		Functions\when( 'is_home' )->justReturn( true );

		$parts = ( new TitleFilter() )->filter_title(
			[
				'title'   => 'Home',
				'site'    => 'Site',
				'tagline' => 'Tagline',
			]
		);

		$this->assertSame( [ 'title' => 'Site - Tagline' ], $parts );
	}

	public function test_static_front_page_custom_title_replaces_the_home_template(): void {
		Functions\when( 'is_front_page' )->justReturn( true );
		Functions\when( 'get_option' )->alias(
			static fn( string $key, $default_value = false ) => match ( $key ) {
				'lw_seo_options' => [],
				'show_on_front'  => 'page',
				default          => $default_value,
			}
		);
		Functions\when( 'get_queried_object' )->justReturn( new \WP_Post( [ 'ID' => 494, 'post_type' => 'page' ] ) );
		Functions\when( 'get_post_meta' )->justReturn( 'EN home title' );

		$parts = ( new TitleFilter() )->filter_title(
			[
				'title' => 'Home',
				'site'  => 'Site',
			]
		);

		$this->assertSame( [ 'title' => 'EN home title' ], $parts );
	}

	public function test_posts_page_custom_title_replaces_the_whole_title(): void {
		Functions\when( 'is_home' )->justReturn( true );
		Functions\when( 'get_post' )->justReturn( new \WP_Post( [ 'ID' => 12 ] ) );
		Functions\when( 'get_post_meta' )->justReturn( 'Blog SEO title' );

		$parts = ( new TitleFilter() )->filter_title(
			[
				'title' => 'Blog',
				'site'  => 'Site',
			]
		);

		$this->assertSame( [ 'title' => 'Blog SEO title' ], $parts );
	}

	public function test_posts_page_falls_back_to_page_template(): void {
		Functions\when( 'is_home' )->justReturn( true );
		Functions\when( 'get_post_meta' )->justReturn( '' );
		Functions\when( 'get_post' )->justReturn( new \WP_Post( [ 'ID' => 12 ] ) );
		Functions\when( 'get_the_title' )->justReturn( 'Blog' );

		$parts = ( new TitleFilter() )->filter_title(
			[
				'title' => 'Blog',
				'site'  => 'Site',
			]
		);

		$this->assertSame( [ 'title' => 'Blog - Site' ], $parts );
	}

	public function test_singular_custom_title_replaces_the_whole_title(): void {
		Functions\when( 'is_singular' )->justReturn( true );
		Functions\when( 'get_queried_object' )->justReturn( new \WP_Post( [ 'ID' => 7, 'post_type' => 'post' ] ) );
		Functions\when( 'get_post_meta' )->justReturn( 'Custom' );

		$parts = ( new TitleFilter() )->filter_title(
			[
				'title' => 'Hello',
				'site'  => 'Site',
			]
		);

		$this->assertSame( [ 'title' => 'Custom' ], $parts );
	}

	public function test_post_type_archive_uses_its_title_template(): void {
		Functions\when( 'is_post_type_archive' )->justReturn( true );
		Functions\when( 'get_query_var' )->justReturn( 'product' );
		Functions\when( 'post_type_archive_title' )->justReturn( 'Shop' );

		$parts = ( new TitleFilter() )->filter_title(
			[
				'title' => 'Shop',
				'site'  => 'Site',
			]
		);

		$this->assertSame( [ 'title' => 'Shop - Site' ], $parts );
	}

	public function test_post_type_archive_without_a_template_keeps_the_wordpress_title(): void {
		Functions\when( 'is_post_type_archive' )->justReturn( true );
		Functions\when( 'get_query_var' )->justReturn( 'book' );

		$parts = ( new TitleFilter() )->filter_title(
			[
				'title' => 'Books',
				'site'  => 'Site',
			]
		);

		$this->assertSame(
			[
				'title' => 'Books',
				'site'  => 'Site',
			],
			$parts
		);
	}

	public function test_separator_falls_back_to_wordpress_default(): void {
		$this->assertSame( '-', ( new TitleFilter() )->filter_separator( '-' ) );
	}

	public function test_variables_in_a_singular_custom_title_are_filled_in(): void {
		Functions\when( 'is_singular' )->justReturn( true );
		Functions\when( 'get_queried_object' )->justReturn( new \WP_Post( [ 'ID' => 7, 'post_type' => 'post' ] ) );
		Functions\when( 'get_post_meta' )->justReturn( 'Custom %%title%% %%sep%% %%sitename%%' );
		Functions\when( 'get_the_title' )->justReturn( 'Hello' );

		$parts = ( new TitleFilter() )->filter_title( [ 'title' => 'Hello', 'site' => 'Site' ] );

		$this->assertSame( [ 'title' => 'Custom Hello - Site' ], $parts );
	}

	public function test_variables_in_a_posts_page_custom_title_are_filled_in(): void {
		Functions\when( 'is_home' )->justReturn( true );
		Functions\when( 'get_post' )->justReturn( new \WP_Post( [ 'ID' => 12 ] ) );
		Functions\when( 'get_post_meta' )->justReturn( '%%title%% %%sep%% %%sitename%%' );
		Functions\when( 'get_the_title' )->justReturn( 'Blog' );

		$parts = ( new TitleFilter() )->filter_title( [ 'title' => 'Blog', 'site' => 'Site' ] );

		$this->assertSame( [ 'title' => 'Blog - Site' ], $parts );
	}

	public function test_variables_in_a_term_custom_title_are_filled_in(): void {
		Functions\when( 'is_category' )->justReturn( true );
		Functions\when( 'get_queried_object' )->justReturn( new \WP_Term( [ 'term_id' => 5, 'taxonomy' => 'category', 'name' => 'News' ] ) );
		Functions\when( 'get_term_meta' )->justReturn( '%%term_title%% archive %%sep%% %%sitename%%' );

		$parts = ( new TitleFilter() )->filter_title( [ 'title' => 'News', 'site' => 'Site' ] );

		$this->assertSame( [ 'title' => 'News archive - Site' ], $parts );
	}

	/**
	 * Issue #22: a title that prints the page number itself does not get
	 * WordPress's "Page 2" part on top of it.
	 *
	 * @dataProvider provide_page_number_variables
	 *
	 * @param string $variable Page number variable.
	 */
	public function test_a_template_with_a_page_variable_drops_the_wordpress_page_part( string $variable ): void {
		Functions\when( 'is_category' )->justReturn( true );
		Functions\when( 'get_queried_object' )->justReturn( new \WP_Term( [ 'term_id' => 5, 'taxonomy' => 'category', 'name' => 'News' ] ) );
		Functions\when( 'get_term_meta' )->justReturn( '%%term_title%% ' . $variable . ' %%sep%% %%sitename%%' );
		Functions\when( 'get_query_var' )->justReturn( 2 );
		Functions\stubTranslationFunctions();
		$GLOBALS['wp_query'] = (object) [ 'max_num_pages' => 2 ];

		$parts = ( new TitleFilter() )->filter_title( [ 'title' => 'News', 'page' => 'Page 2', 'site' => 'Site' ] );

		unset( $GLOBALS['wp_query'] );
		$this->assertArrayNotHasKey( 'page', $parts );
	}

	/**
	 * @return array<string, array{0: string}>
	 */
	public static function provide_page_number_variables(): array {
		return [
			'%%page%%'       => [ '%%page%%' ],
			'%%pagenumber%%' => [ '%%pagenumber%%' ],
		];
	}

	public function test_a_template_without_a_page_variable_keeps_the_wordpress_page_part(): void {
		Functions\when( 'is_category' )->justReturn( true );
		Functions\when( 'get_queried_object' )->justReturn( new \WP_Term( [ 'term_id' => 5, 'taxonomy' => 'category', 'name' => 'News' ] ) );
		Functions\when( 'get_term_meta' )->justReturn( '%%term_title%% %%sep%% %%sitename%%' );

		$parts = ( new TitleFilter() )->filter_title( [ 'title' => 'News', 'page' => 'Page 2', 'site' => 'Site' ] );

		$this->assertSame( 'Page 2', $parts['page'] ?? null );
	}

	/**
	 * `title_genre` belongs to the taxonomy; its %%term_title%% would leave a
	 * post of the "genre" post type without a title.
	 */
	public function test_a_post_type_does_not_use_the_template_of_a_taxonomy_of_the_same_name(): void {
		TaxonomyTemplates::set( [ 'genre' ] );
		Functions\when( 'is_singular' )->justReturn( true );
		Functions\when( 'get_post_meta' )->justReturn( '' );
		Functions\when( 'get_queried_object' )->justReturn( new \WP_Post( [ 'ID' => 5, 'post_type' => 'genre' ] ) );

		$parts = ( new TitleFilter() )->filter_title( [ 'title' => 'Jazz', 'site' => 'Site' ] );
		TaxonomyTemplates::set( [] );

		$this->assertSame( [ 'title' => 'Jazz', 'site' => 'Site' ], $parts );
	}
}
