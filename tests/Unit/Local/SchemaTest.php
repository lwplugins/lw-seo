<?php
/**
 * Local Business schema tests: the Organization merge and the block filter.
 *
 * @package LightweightPlugins\SEO
 */

declare(strict_types=1);

namespace LightweightPlugins\SEO\Tests\Unit\Local;

use Brain\Monkey\Filters;
use Brain\Monkey\Functions;
use LightweightPlugins\SEO\Local\Schema as LocalSchema;
use LightweightPlugins\SEO\Options;
use LightweightPlugins\SEO\Schema\Schema;
use LightweightPlugins\SEO\Tests\Unit\MonkeyTestCase;

/**
 * @covers \LightweightPlugins\SEO\Local\Schema
 */
final class SchemaTest extends MonkeyTestCase {

	/**
	 * Local SEO settings of a business with an address and a phone number.
	 */
	private const LOCAL = [
		'local_enabled'       => true,
		'local_business_type' => 'HomeAndConstructionBusiness',
		'local_business_name' => 'Example Renovations',
		'local_street'        => '1 Main Street',
		'local_city'          => 'Springfield',
		'local_zip'           => '1000',
		'local_country'       => 'BE',
		'local_phone'         => '+32 2 000 00 00',
	];

	/**
	 * Stub the WordPress surface used by the schema builders.
	 *
	 * @param array<string, mixed> $options Values layered onto lw_seo_options.
	 * @return void
	 */
	private function arrange_environment( array $options ): void {
		Options::clear_cache();

		Functions\when( 'wp_parse_args' )->alias(
			static fn( $args, $defaults = [] ) => array_merge( (array) $defaults, (array) $args )
		);
		Functions\when( 'get_option' )->alias(
			static fn( string $key, $default_value = false ) => 'lw_seo_options' === $key ? $options : $default_value
		);
		Functions\when( 'home_url' )->alias( static fn( $path = '' ) => 'https://example.test' . $path );
		Functions\when( 'get_bloginfo' )->alias(
			static fn( string $show ) => 'name' === $show ? 'Example' : ''
		);
		Functions\when( 'get_locale' )->justReturn( 'en_US' );
		Functions\when( 'get_permalink' )->justReturn( 'https://example.test/' );
		Functions\when( 'get_the_title' )->justReturn( 'Home' );
		Functions\when( 'get_the_date' )->justReturn( '2026-07-17T10:00:00+00:00' );
		Functions\when( 'get_the_modified_date' )->justReturn( '2026-07-17T12:00:00+00:00' );
		Functions\when( 'has_post_thumbnail' )->justReturn( false );
		Functions\when( 'has_blocks' )->justReturn( false );
		Functions\when( 'is_front_page' )->justReturn( true );
		Functions\when( 'is_home' )->justReturn( false );
	}

	/**
	 * Build the REST graph with the Local SEO merge callback hooked in.
	 *
	 * @return array<array<string, mixed>>
	 */
	private function graph(): array {
		$local = new LocalSchema();

		Filters\expectApplied( 'lw_seo_schema_node' )->andReturnUsing(
			static fn( $node, $key ) => $local->merge_into_organization( $node, $key )
		);

		$post = new \WP_Post( [ 'ID' => 2, 'post_type' => 'page', 'post_content' => '' ] );

		return ( new Schema() )->build_graph_for_post( $post )['@graph'];
	}

	/**
	 * Capture what the standalone LocalBusiness block prints.
	 *
	 * @return string
	 */
	private function local_output(): string {
		ob_start();
		( new LocalSchema() )->output_schema();
		return (string) ob_get_clean();
	}

	/**
	 * Decode the JSON-LD the standalone block prints, or null when it prints nothing.
	 *
	 * @return array<string, mixed>|null
	 */
	private function local_block(): ?array {
		$output = $this->local_output();
		if ( '' === $output ) {
			return null;
		}
		preg_match( '#<script type="application/ld\+json">(.*)</script>#s', $output, $m );
		return json_decode( $m[1], true );
	}

	/**
	 * With the option on, one entity: LocalBusiness subtype + Organization under /#organization.
	 */
	public function test_merge_folds_business_into_organization_node(): void {
		$this->arrange_environment(
			self::LOCAL + [
				'local_merge_organization' => true,
				'knowledge_logo'           => 'https://example.test/logo.png',
			]
		);

		$org = $this->graph()[1];

		$this->assertSame( [ 'HomeAndConstructionBusiness', 'Organization' ], $org['@type'] );
		$this->assertSame( 'https://example.test/#organization', $org['@id'] );
		$this->assertSame( [ '@type', '@id' ], array_slice( array_keys( $org ), 0, 2 ) );
		// The Knowledge Graph identity wins: name, url and the ImageObject logo.
		$this->assertSame( 'Example', $org['name'] );
		$this->assertSame( 'ImageObject', $org['logo']['@type'] );
		$this->assertSame( [ '@id' => 'https://example.test/#logo' ], $org['image'] );
		// The Local SEO fields are added.
		$this->assertSame( 'Springfield', $org['address']['addressLocality'] );
		$this->assertSame( '+32 2 000 00 00', $org['telephone'] );
		$this->assertArrayNotHasKey( '@context', $org );
	}

	/**
	 * With the merge on, the separate LocalBusiness block is not printed.
	 */
	public function test_merge_suppresses_standalone_block(): void {
		$this->arrange_environment( self::LOCAL + [ 'local_merge_organization' => true ] );

		$this->assertSame( '', $this->local_output() );
	}

	/**
	 * Default (option off): the Organization node and the separate block are unchanged.
	 */
	public function test_default_keeps_two_separate_entities(): void {
		$this->arrange_environment( self::LOCAL );

		$org = $this->graph()[1];
		$this->assertSame( 'Organization', $org['@type'] );
		$this->assertArrayNotHasKey( 'address', $org );

		$this->assertSame( 'https://example.test/#localbusiness', $this->local_block()['@id'] );
	}

	/**
	 * A Person knowledge graph is never merged, and the block stays.
	 */
	public function test_person_knowledge_type_is_not_merged(): void {
		$this->arrange_environment(
			self::LOCAL + [
				'local_merge_organization' => true,
				'knowledge_type'           => 'person',
			]
		);

		$this->assertSame( 'Person', $this->graph()[1]['@type'] );
		$this->assertSame( 'HomeAndConstructionBusiness', $this->local_block()['@type'] );
	}

	/**
	 * The plain "Organization" business type does not duplicate the type.
	 */
	public function test_organization_business_type_keeps_a_single_type(): void {
		$this->arrange_environment(
			[ 'local_business_type' => 'Organization', 'local_merge_organization' => true ] + self::LOCAL
		);

		$this->assertSame( 'Organization', $this->graph()[1]['@type'] );
	}

	/**
	 * lw_seo_local_business_schema can edit the block or suppress it.
	 */
	public function test_block_filter_can_edit_or_suppress_the_block(): void {
		$this->arrange_environment( self::LOCAL );

		Filters\expectApplied( 'lw_seo_local_business_schema' )->once()->andReturnUsing(
			static fn( array $schema ) => [ 'areaServed' => 'Namur' ] + $schema
		);
		$this->assertSame( 'Namur', $this->local_block()['areaServed'] );

		Filters\expectApplied( 'lw_seo_local_business_schema' )->once()->andReturn( [] );
		$this->assertNull( $this->local_block() );

		Filters\expectApplied( 'lw_seo_local_business_schema' )->once()->andReturn( false );
		$this->assertNull( $this->local_block() );
	}

	/**
	 * The merge callback is hooked on lw_seo_schema_node before the default priority.
	 */
	public function test_constructor_hooks_merge_into_schema_node_filter(): void {
		$local = new LocalSchema();

		$this->assertSame(
			5,
			has_filter( 'lw_seo_schema_node', [ $local, 'merge_into_organization' ] )
		);
	}

	/**
	 * A business type stored empty must not end up as an empty @type.
	 */
	public function test_an_empty_business_type_keeps_the_organization_type(): void {
		$this->arrange_environment(
			[ 'local_business_type' => '', 'local_merge_organization' => true ] + self::LOCAL
		);

		$org = $this->graph()[1];
		$this->assertSame( 'Organization', $org['@type'] );
		$this->assertSame( 'Springfield', $org['address']['addressLocality'] );
	}

	/**
	 * An earlier lw_seo_schema_node callback may return a node without @type / @id.
	 */
	public function test_merge_completes_a_node_without_type_and_id(): void {
		$this->arrange_environment( self::LOCAL + [ 'local_merge_organization' => true ] );

		$org = ( new LocalSchema() )->merge_into_organization( [ 'name' => 'Filtered' ], 'knowledge' );

		$this->assertSame( [ 'HomeAndConstructionBusiness', 'Organization' ], $org['@type'] );
		$this->assertSame( 'https://example.test/#organization', $org['@id'] );
		$this->assertSame( 'Filtered', $org['name'] );
	}
}
