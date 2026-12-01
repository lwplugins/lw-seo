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
use LightweightPlugins\SEO\Meta\PostTypeTemplates;
use LightweightPlugins\SEO\Options;
use LightweightPlugins\SEO\Tests\Unit\MonkeyTestCase;

/**
 * @covers \LightweightPlugins\SEO\Meta\PostTypeTemplates
 */
final class PostTypeTemplatesTest extends MonkeyTestCase {

	protected function tearDown(): void {
		PostTypeTemplates::set( [] );
		Options::clear_cache();
		parent::tearDown();
	}

	public function test_posts_pages_and_products_keep_their_own_defaults(): void {
		PostTypeTemplates::set( [ 'post', 'page', 'product', 'book' ], [ 'product', 'book' ] );

		$this->assertSame( [ 'book' ], PostTypeTemplates::post_types() );
		$this->assertSame( [ 'book' ], PostTypeTemplates::archives() );
	}

	public function test_a_post_type_named_like_another_setting_is_left_out(): void {
		PostTypeTemplates::set( [ 'author', 'home', 'date', 'search', '404', 'category', 'post_tag', 'book' ] );

		$this->assertSame( [ 'book' ], PostTypeTemplates::post_types() );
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
