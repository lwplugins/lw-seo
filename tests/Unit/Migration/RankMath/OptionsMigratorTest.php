<?php
/**
 * Rank Math settings importer: taxonomy and archive title templates.
 *
 * Issue #26: only the category and tag templates were imported, so a
 * WooCommerce shop lost its product category, tag and attribute templates
 * (e.g. the "Gyártó: " prefix of the brand pages) and the shop archive title.
 *
 * @package LightweightPlugins\SEO
 */

declare(strict_types=1);

namespace LightweightPlugins\SEO\Tests\Unit\Migration\RankMath;

use LightweightPlugins\SEO\Meta\PostTypeTemplates;
use LightweightPlugins\SEO\Meta\TaxonomyTemplates;
use LightweightPlugins\SEO\Migration\RankMath\OptionsMigrator;
use LightweightPlugins\SEO\Options;
use LightweightPlugins\SEO\Tests\Unit\Migration\MigrationStoreTrait;
use LightweightPlugins\SEO\Tests\Unit\MonkeyTestCase;

/**
 * @covers \LightweightPlugins\SEO\Migration\RankMath\OptionsMigrator
 */
final class OptionsMigratorTest extends MonkeyTestCase {

	use MigrationStoreTrait;

	protected function setUp(): void {
		parent::setUp();
		$this->stub_store();
		TaxonomyTemplates::set( [ 'product_cat', 'pa_gyarto' ] );
		PostTypeTemplates::set( [ 'book', 'event' ], [ 'book' ] );

		$this->options['rank-math-options-titles'] = [
			'tax_product_cat_title'    => '%term% %page% %sep% %sitename%',
			'tax_product_cat_robots'   => [ 'noindex' ],
			'tax_pa_gyarto_title'      => 'Gyártó: %term% %page% %sep% %sitename%',
			'tax_unregistered_title'   => '%term% %sep% %sitename%',
			'pt_product_archive_title' => '%pt_plural% %page% %sep% %sitename%',
			'pt_book_title'            => '%title% %sep% Books %sep% %sitename%',
			'pt_book_archive_title'    => '%pt_plural% %page% %sep% %sitename%',
			'pt_book_robots'           => [ 'noindex' ],
			'pt_event_title'           => '%title% %sep% %sitename%',
			'pt_event_archive_title'   => '%pt_plural% %sep% %sitename%',
			'pt_event_robots'          => [],
			'pt_unregistered_title'    => '%title% %sep% %sitename%',
		];
	}

	protected function tearDown(): void {
		TaxonomyTemplates::set( [] );
		PostTypeTemplates::set( [] );
		parent::tearDown();
	}

	/**
	 * Saved LW SEO options after the import.
	 *
	 * @return array<string, mixed>
	 */
	private function imported(): array {
		( new OptionsMigrator() )->migrate();

		return $this->options[ Options::OPTION_NAME ];
	}

	public function test_imports_the_title_template_of_every_public_taxonomy(): void {
		$lw = $this->imported();

		$this->assertSame( '%%term_title%% %%pagenumber%% %%sep%% %%sitename%%', $lw['title_product_cat'] );
		$this->assertSame( 'Gyártó: %%term_title%% %%pagenumber%% %%sep%% %%sitename%%', $lw['title_pa_gyarto'] );
	}

	public function test_imports_the_noindex_setting_of_a_taxonomy(): void {
		$this->assertTrue( $this->imported()['noindex_product_cat'] );
	}

	public function test_skips_taxonomies_that_are_not_registered(): void {
		$this->assertArrayNotHasKey( 'title_unregistered', $this->imported() );
	}

	public function test_imports_the_product_archive_title(): void {
		$this->assertSame( '%%title%% %%pagenumber%% %%sep%% %%sitename%%', $this->imported()['title_ptarchive_product'] );
	}

	public function test_overwrites_a_stored_default_but_keeps_a_customised_template(): void {
		$this->options[ Options::OPTION_NAME ] = [
			'title_product_cat' => TaxonomyTemplates::TITLE,
			'title_pa_gyarto'   => 'Saját: %%term_title%%',
		];

		$lw = $this->imported();

		$this->assertSame( '%%term_title%% %%pagenumber%% %%sep%% %%sitename%%', $lw['title_product_cat'] );
		$this->assertSame( 'Saját: %%term_title%%', $lw['title_pa_gyarto'] );
	}

	public function test_imports_the_title_template_and_noindex_setting_of_every_custom_post_type(): void {
		$lw = $this->imported();

		$this->assertSame( '%%title%% %%sep%% Books %%sep%% %%sitename%%', $lw['title_book'] );
		$this->assertTrue( $lw['noindex_book'] );
		$this->assertSame( '%%title%% %%sep%% %%sitename%%', $lw['title_event'] );
		$this->assertFalse( $lw['noindex_event'] );
	}

	public function test_imports_the_archive_title_of_a_post_type_that_has_an_archive(): void {
		$lw = $this->imported();

		$this->assertSame( '%%title%% %%pagenumber%% %%sep%% %%sitename%%', $lw['title_ptarchive_book'] );
		$this->assertArrayNotHasKey( 'title_ptarchive_event', $lw );
	}

	public function test_skips_post_types_that_are_not_registered(): void {
		$this->assertArrayNotHasKey( 'title_unregistered', $this->imported() );
	}

	public function test_keeps_a_customised_post_type_template(): void {
		$this->options[ Options::OPTION_NAME ] = [
			'title_book'  => 'Mine: %%title%%',
			'title_event' => '',
		];

		$lw = $this->imported();

		$this->assertSame( 'Mine: %%title%%', $lw['title_book'] );
		$this->assertSame( '%%title%% %%sep%% %%sitename%%', $lw['title_event'] );
	}

	public function test_a_post_type_and_a_taxonomy_of_the_same_name_are_imported_separately(): void {
		TaxonomyTemplates::set( [ 'book' ] );
		$this->options['rank-math-options-titles'] = [
			'pt_book_title'   => '%title% %sep% Book',
			'pt_book_robots'  => [ 'noindex' ],
			'tax_book_title'  => '%term% %sep% %sitename%',
			'tax_book_robots' => [],
		];

		$lw = $this->imported();

		$this->assertSame( '%%title%% %%sep%% Book', $lw['title_pt_book'] );
		$this->assertTrue( $lw['noindex_pt_book'] );
		$this->assertSame( '%%term_title%% %%sep%% %%sitename%%', $lw['title_book'] );
		$this->assertFalse( $lw['noindex_book'] );
	}

	public function test_imports_the_category_base_removal(): void {
		$this->options['rank-math-options-general'] = [ 'strip_category_base' => 'on' ];

		$this->assertTrue( $this->imported()['strip_category_base'] );
	}

	public function test_a_disabled_category_base_removal_is_imported_as_false(): void {
		$this->options['rank-math-options-general'] = [ 'strip_category_base' => 'off' ];

		$this->assertFalse( $this->imported()['strip_category_base'] );
	}

	public function test_imports_the_category_base_removal_over_a_stored_default(): void {
		$this->options['rank-math-options-general'] = [
			'strip_category_base' => 'on',
			'knowledgegraph_name' => 'Rank Math name',
		];
		$this->options[ Options::OPTION_NAME ]      = [
			'strip_category_base' => false,
			'knowledge_name'      => 'Kept name',
		];

		$lw = $this->imported();

		$this->assertTrue( $lw['strip_category_base'] );
		$this->assertSame( 'Kept name', $lw['knowledge_name'] );
	}
}
