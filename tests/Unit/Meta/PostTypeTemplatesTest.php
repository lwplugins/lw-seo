<?php
/**
 * PostTypeTemplates unit tests.
 *
 * Only posts, pages and products had a title template and a noindex
 * setting: a `title_<type>` set for a custom post type was refused by
 * `wp lw-seo option set` and dropped by the next settings save.
 *
 * @package LightweightPlugins\SEO
 */

declare(strict_types=1);

namespace LightweightPlugins\SEO\Tests\Unit\Meta;

use Brain\Monkey\Functions;
use LightweightPlugins\SEO\Admin\SettingsSanitizer;
use LightweightPlugins\SEO\Admin\SettingsStore;
use LightweightPlugins\SEO\Content\Eligibility;
use LightweightPlugins\SEO\Meta\PostTypeTemplates;
use LightweightPlugins\SEO\Meta\TaxonomyTemplates;
use LightweightPlugins\SEO\Options;
use LightweightPlugins\SEO\Tests\Unit\MonkeyTestCase;
use LightweightPlugins\SEO\Tests\Unit\OptionsStubTrait;

/**
 * @covers \LightweightPlugins\SEO\Meta\PostTypeTemplates
 */
final class PostTypeTemplatesTest extends MonkeyTestCase {

	use OptionsStubTrait;

	protected function tearDown(): void {
		PostTypeTemplates::set( [] );
		TaxonomyTemplates::set( [] );
		Options::clear_cache();
		parent::tearDown();
	}

	public function test_posts_pages_and_products_keep_their_own_defaults(): void {
		PostTypeTemplates::set( [ 'post', 'page', 'product', 'book' ], [ 'product', 'book' ] );

		$this->assertSame( [ 'book' ], PostTypeTemplates::post_types() );
		$this->assertSame( [ 'book' ], PostTypeTemplates::archives() );
	}

	/**
	 * `title_author` is the author archive, `title_genre` the genre taxonomy:
	 * a post type of the same name gets its own keys.
	 *
	 * @dataProvider provide_option_names
	 */
	public function test_a_post_type_never_shares_the_option_of_another_setting( string $post_type, string $expected ): void {
		TaxonomyTemplates::set( [ 'genre' ] );

		$this->assertSame( $expected, PostTypeTemplates::option_name( $post_type ) );
	}

	/**
	 * @return array<string, array{string, string}>
	 */
	public static function provide_option_names(): array {
		return [
			'post'                    => [ 'post', 'post' ],
			'product'                 => [ 'product', 'product' ],
			'custom'                  => [ 'book', 'book' ],
			'same name as a setting'  => [ 'author', 'pt_author' ],
			'same name as categories' => [ 'category', 'pt_category' ],
			'same name as a taxonomy' => [ 'genre', 'pt_genre' ],
		];
	}

	public function test_a_post_type_and_a_taxonomy_of_the_same_name_have_separate_defaults(): void {
		TaxonomyTemplates::set( [ 'genre' ] );
		PostTypeTemplates::set( [ 'genre' ], [ 'genre' ] );

		$defaults = Options::get_defaults();

		$this->assertSame( TaxonomyTemplates::TITLE, $defaults['title_genre'] );
		$this->assertFalse( $defaults['noindex_genre'] );
		$this->assertSame( '', $defaults['title_pt_genre'] );
		$this->assertFalse( $defaults['noindex_pt_genre'] );
		$this->assertSame( '', $defaults['title_ptarchive_genre'] );
	}

	public function test_a_noindex_taxonomy_leaves_the_post_type_of_the_same_name_indexable(): void {
		$this->stub_options( [ 'noindex_genre' => true ] );
		TaxonomyTemplates::set( [ 'genre' ] );
		PostTypeTemplates::set( [ 'genre' ] );

		$this->assertTrue( Eligibility::is_type_indexable( 'genre' ) );
	}

	public function test_every_custom_post_type_gets_an_empty_title_template_and_a_noindex_default(): void {
		PostTypeTemplates::set( [ 'book', 'event' ], [ 'book' ] );

		$this->assertSame(
			[
				'title_book'           => '',
				'title_ptarchive_book' => '',
				'noindex_book'         => false,
				'title_event'          => '',
				'noindex_event'        => false,
			],
			PostTypeTemplates::defaults()
		);
	}

	public function test_the_post_type_defaults_are_option_defaults_and_leave_the_fixed_ones_alone(): void {
		PostTypeTemplates::set( [ 'book' ], [ 'book' ] );

		$defaults = Options::get_defaults();

		$this->assertSame( '', $defaults['title_book'] );
		$this->assertSame( '', $defaults['title_ptarchive_book'] );
		$this->assertFalse( $defaults['noindex_book'] );
		$this->assertSame( '%%title%% %%sep%% %%sitename%%', $defaults['title_post'] );
		$this->assertSame( '%%title%% %%sep%% %%sitename%%', $defaults['title_ptarchive_product'] );
	}

	public function test_a_saved_post_type_template_survives_the_settings_sanitizer(): void {
		Functions\when( 'sanitize_text_field' )->alias( static fn( $value ) => trim( (string) $value ) );
		PostTypeTemplates::set( [ 'book' ], [ 'book' ] );

		$sanitized = SettingsSanitizer::sanitize(
			[
				'title_book'           => '%%title%% | Books %%sep%% %%sitename%%',
				'title_ptarchive_book' => 'All books %%sep%% %%sitename%%',
				'noindex_book'         => true,
			],
			Options::get_defaults()
		);

		$this->assertSame( '%%title%% | Books %%sep%% %%sitename%%', $sanitized['title_book'] );
		$this->assertSame( 'All books %%sep%% %%sitename%%', $sanitized['title_ptarchive_book'] );
		$this->assertTrue( $sanitized['noindex_book'] );
	}

	public function test_an_unrelated_settings_save_keeps_a_stored_post_type_template(): void {
		Functions\when( 'sanitize_text_field' )->alias( static fn( $value ) => trim( (string) $value ) );
		PostTypeTemplates::set( [ 'book' ] );

		$merged = SettingsStore::merge(
			[ 'separator' => '|' ],
			[
				'title_book'   => '%%title%% %%sep%% Books',
				'noindex_book' => true,
			],
			[ 'separator' => '-' ] + PostTypeTemplates::defaults()
		);

		$this->assertSame( '|', $merged['separator'] );
		$this->assertSame( '%%title%% %%sep%% Books', $merged['title_book'] );
		$this->assertTrue( $merged['noindex_book'] );
	}

	public function test_load_reads_the_public_post_types_and_their_archives(): void {
		$book  = new \WP_Post_Type( [ 'has_archive' => 'books' ] );
		$event = new \WP_Post_Type( [ 'has_archive' => false ] );

		Functions\when( 'get_post_types' )->justReturn(
			[
				'post'  => (object) [ 'labels' => (object) [ 'name' => 'Posts' ] ],
				'book'  => (object) [ 'labels' => (object) [ 'name' => 'Books' ] ],
				'event' => (object) [ 'labels' => (object) [ 'name' => 'Events' ] ],
			]
		);
		Functions\when( 'is_post_type_viewable' )->justReturn( true );
		Functions\when( 'get_post_type_object' )->alias(
			static fn( string $name ) => [
				'book'  => $book,
				'event' => $event,
			][ $name ] ?? null
		);

		PostTypeTemplates::load();

		$this->assertSame( [ 'book', 'event' ], PostTypeTemplates::post_types() );
		$this->assertSame( [ 'book' ], PostTypeTemplates::archives() );
	}
}
