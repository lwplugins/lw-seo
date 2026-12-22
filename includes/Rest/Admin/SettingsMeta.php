<?php
/**
 * Read-only context for the settings screen.
 *
 * @package LightweightPlugins\SEO
 */

declare(strict_types=1);

namespace LightweightPlugins\SEO\Rest\Admin;

use LightweightPlugins\SEO\Admin\Data\BusinessTypes;
use LightweightPlugins\SEO\Content\PostTypes;
use LightweightPlugins\SEO\Crawlers\Registry;
use LightweightPlugins\SEO\Images\ImageVars;
use LightweightPlugins\SEO\Meta\HeadMeta;
use LightweightPlugins\SEO\Meta\PostTypeTemplates;
use LightweightPlugins\SEO\Options;
use LightweightPlugins\SEO\Permalinks\CategoryBase;
use LightweightPlugins\SEO\Permalinks\CategoryCollisions;
use LightweightPlugins\SEO\Permalinks\CategoryPaths;
use LightweightPlugins\SEO\ReplaceVars;
use LightweightPlugins\SEO\RobotsTxt;
use LightweightPlugins\SEO\Sitemap\ProviderRegistry;
use LightweightPlugins\SEO\Integrations\Loader;
use LightweightPlugins\SEO\Integrations\WooCommerce\PermalinkWatcher;

/**
 * Builds the `meta` block of the settings response: choices, URLs and
 * environment facts the settings UI needs but never writes.
 */
final class SettingsMeta {

	/**
	 * Build the meta block. Computed on every request (the robots.txt
	 * preview depends on the just-saved options).
	 *
	 * @return array<string, mixed>
	 */
	public static function build(): array {
		$post_types = PostTypes::post_types();

		return [
			'woo_active'             => Loader::is_active( 'woocommerce' ),
			'woo_currency'           => function_exists( 'get_woocommerce_currency' ) ? (string) get_woocommerce_currency() : '',
			'conflict_plugin'        => HeadMeta::conflicting_plugin_name(),
			'urls'                   => [
				'sitemap' => home_url( '/sitemap.xml' ),
				'llms'    => home_url( '/llms.txt' ),
				'robots'  => home_url( '/robots.txt' ),
			],
			'separators'             => Options::get_separators(),
			'post_types'             => self::pairs( $post_types ),
			'taxonomies'             => self::pairs( PostTypes::taxonomies() ),
			'template_post_types'    => self::template_post_types( $post_types ),
			'sitemap_post_types'     => self::pairs( array_diff_key( $post_types, ProviderRegistry::POST_TYPE_TOGGLES ) ),
			'sitemap_taxonomies'     => self::pairs( array_diff_key( PostTypes::taxonomies(), ProviderRegistry::TAXONOMY_TOGGLES ) ),
			'business_types'         => BusinessTypeOptions::build(
				BusinessTypes::get_grouped(),
				BusinessTypes::get_all(),
				(string) Options::get( 'local_business_type', '' ),
				__( 'Other', 'lw-seo' )
			),
			'crawlers'               => self::crawlers(),
			'robots'                 => [
				'physical_file' => RobotsTxt::physical_file(),
				'preview'       => RobotsTxt::preview(),
			],
			'woo_skipped_categories' => array_values( array_map( 'strval', PermalinkWatcher::get_skipped() ) ),
			'category_base_skipped'  => self::category_base_skipped(),
			'variables'              => self::variables(),
			'image_variables'        => ImageVars::labels(),
			'indexnow'               => IndexNowController::meta(),
		];
	}

	/**
	 * Name => label map as a list of { name, label }.
	 *
	 * @param array<string, string> $items Name => label.
	 * @return array<int, array{name: string, label: string}>
	 */
	private static function pairs( array $items ): array {
		$list = [];
		foreach ( $items as $name => $label ) {
			$list[] = [
				'name'  => (string) $name,
				'label' => (string) $label,
			];
		}
		return $list;
	}

	/**
	 * Custom post types with their own title template and noindex options,
	 * and whether they have an archive (an archive title template).
	 *
	 * @param array<string, string> $post_types Public post types, name => label.
	 * @return array<int, array{name: string, option: string, label: string, archive: bool}>
	 */
	private static function template_post_types( array $post_types ): array {
		$list = [];
		foreach ( PostTypeTemplates::post_types() as $name ) {
			$list[] = [
				'name'    => $name,
				'option'  => PostTypeTemplates::option_name( $name ),
				'label'   => (string) ( $post_types[ $name ] ?? $name ),
				'archive' => in_array( $name, PostTypeTemplates::archives(), true ),
			];
		}
		return $list;
	}

	/**
	 * Categories that keep the category base because something else uses
	 * their short URL. Detected now: right after the option is turned on,
	 * the rewrite rules (and the stored list) are not rebuilt yet.
	 *
	 * @return array<int, array{name: string, path: string}>
	 */
	private static function category_base_skipped(): array {
		if ( ! CategoryBase::enabled() ) {
			return [];
		}

		$categories = CategoryPaths::categories();

		return array_map(
			static fn( int $id ): array => [
				'name' => html_entity_decode( $categories[ $id ]->name, ENT_QUOTES, 'UTF-8' ),
				'path' => '/' . urldecode( CategoryPaths::path( $categories[ $id ] ) ) . '/',
			],
			CategoryCollisions::detect( $categories )
		);
	}

	/**
	 * Built-in crawlers with their first purpose.
	 *
	 * @return array<int, array{key: string, agent: string, company: string, purpose: string}>
	 */
	private static function crawlers(): array {
		$list = [];
		foreach ( Registry::builtin() as $key => $crawler ) {
			$list[] = [
				'key'     => (string) $key,
				'agent'   => $crawler['agent'],
				'company' => $crawler['company'],
				'purpose' => (string) ( $crawler['purposes'][0] ?? '' ),
			];
		}
		return $list;
	}

	/**
	 * Replacement variables keyed by name without the %% delimiters.
	 *
	 * @return array<string, string>
	 */
	private static function variables(): array {
		$variables = [];
		foreach ( ReplaceVars::get_available_variables() as $token => $label ) {
			$variables[ trim( (string) $token, '%' ) ] = $label;
		}
		return $variables;
	}
}
