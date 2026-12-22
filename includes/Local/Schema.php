<?php
/**
 * Local Business Schema class.
 *
 * @package LightweightPlugins\SEO
 */

declare(strict_types=1);

namespace LightweightPlugins\SEO\Local;

use LightweightPlugins\SEO\Options;
use LightweightPlugins\SEO\Schema\JsonLd;

/**
 * Handles LocalBusiness Schema.org JSON-LD output.
 */
final class Schema {

	/**
	 * Days mapping for Schema.org.
	 *
	 * @var array<string, string>
	 */
	private const DAYS_MAP = [
		'monday'    => 'Monday',
		'tuesday'   => 'Tuesday',
		'wednesday' => 'Wednesday',
		'thursday'  => 'Thursday',
		'friday'    => 'Friday',
		'saturday'  => 'Saturday',
		'sunday'    => 'Sunday',
	];

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'wp_head', [ $this, 'output_schema' ], 98 );
		// Early priority, so callbacks at the default priority see the merged node.
		add_filter( 'lw_seo_schema_node', [ $this, 'merge_into_organization' ], 5, 2 );
	}

	/**
	 * Whether the business is described by the Organization node instead of a
	 * separate LocalBusiness block (the "local_merge_organization" option).
	 *
	 * Only applies while Local SEO and schema are on and the Knowledge Graph
	 * type is an organization.
	 *
	 * @return bool
	 */
	public static function merges_into_organization(): bool {
		return Options::get( 'local_merge_organization' )
			&& Options::get( 'local_enabled' )
			&& Options::get( 'schema_enabled' )
			&& 'organization' === Options::get( 'knowledge_type' );
	}

	/**
	 * Merge the LocalBusiness data into the Organization node of the main graph.
	 *
	 * The Organization keeps its @id, name, url, logo, image and sameAs; the
	 * business type is added to @type and the Local SEO fields (address,
	 * telephone, geo, opening hours...) are added to the node.
	 *
	 * @param mixed  $node Graph node.
	 * @param string $key  Piece name.
	 * @return mixed
	 */
	public function merge_into_organization( $node, $key ) {
		if ( 'knowledge' !== $key || ! is_array( $node ) || ! self::merges_into_organization() ) {
			return $node;
		}

		$business = $this->build_schema();
		$type     = is_string( $business['@type'] ?? null ) ? $business['@type'] : '';

		unset( $business['@context'], $business['@type'], $business['@id'], $business['image'], $business['logo'] );

		// @type and @id first, as in the other nodes; an earlier callback of
		// the node filter may have removed them.
		return array_merge(
			[
				'@type' => in_array( $type, [ '', 'Organization' ], true ) ? ( $node['@type'] ?? 'Organization' ) : [ $type, 'Organization' ],
				'@id'   => $node['@id'] ?? home_url( '/#organization' ),
			],
			$business,
			array_diff_key( $node, [ '@type' => true ] )
		);
	}

	/**
	 * Output LocalBusiness Schema.org JSON-LD.
	 *
	 * @return void
	 */
	public function output_schema(): void {
		if ( ! Options::get( 'local_enabled' ) ) {
			return;
		}

		if ( ! Options::get( 'schema_enabled' ) ) {
			return;
		}

		// Only on front page or home.
		if ( ! is_front_page() && ! is_home() ) {
			return;
		}

		// The Organization node of the main graph carries the business instead.
		if ( self::merges_into_organization() ) {
			return;
		}

		/**
		 * Filter the standalone LocalBusiness JSON-LD block. Return an empty
		 * value to print nothing.
		 *
		 * @since n.e.x.t
		 *
		 * @param mixed $schema LocalBusiness data (an array); an empty or non-array return prints nothing.
		 */
		$schema = apply_filters( 'lw_seo_local_business_schema', $this->build_schema() );

		if ( ! is_array( $schema ) || empty( $schema ) ) {
			return;
		}

		$json = JsonLd::encode( $schema );

		echo "\n<!-- LW SEO Local Business Schema -->\n";
		echo '<script type="application/ld+json">' . "\n";
		echo $json . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '</script>' . "\n";
		echo "<!-- /LW SEO Local Business Schema -->\n";
	}

	/**
	 * Build LocalBusiness schema data.
	 *
	 * @return array<string, mixed>
	 */
	private function build_schema(): array {
		$business_type = Options::get( 'local_business_type', 'LocalBusiness' );
		$business_name = Options::get( 'local_business_name' );

		if ( empty( $business_name ) ) {
			$business_name = get_bloginfo( 'name' );
		}

		$schema = [
			'@context' => 'https://schema.org',
			'@type'    => $business_type,
			'@id'      => home_url( '/#localbusiness' ),
			'name'     => $business_name,
			'url'      => home_url( '/' ),
		];

		// Description.
		$description = Options::get( 'local_description' );
		if ( ! empty( $description ) ) {
			$schema['description'] = $description;
		}

		// Logo/image.
		$logo = Options::get( 'knowledge_logo' );
		if ( ! empty( $logo ) ) {
			$schema['image'] = $logo;
			$schema['logo']  = $logo;
		}

		// Price range.
		$price_range = Options::get( 'local_price_range' );
		if ( ! empty( $price_range ) ) {
			$schema['priceRange'] = $price_range;
		}

		// Address.
		$address = $this->get_address_schema();
		if ( ! empty( $address ) ) {
			$schema['address'] = $address;
		}

		// Contact.
		$phone = Options::get( 'local_phone' );
		if ( ! empty( $phone ) ) {
			$schema['telephone'] = $phone;
		}

		$email = Options::get( 'local_email' );
		if ( ! empty( $email ) ) {
			$schema['email'] = $email;
		}

		// Geo coordinates.
		$geo = $this->get_geo_schema();
		if ( ! empty( $geo ) ) {
			$schema['geo'] = $geo;
		}

		// Opening hours.
		if ( Options::get( 'local_hours_enabled' ) ) {
			$hours = $this->get_opening_hours_schema();
			if ( ! empty( $hours ) ) {
				$schema['openingHoursSpecification'] = $hours;
			}
		}

		// Social profiles.
		$same_as = $this->get_social_profiles();
		if ( ! empty( $same_as ) ) {
			$schema['sameAs'] = $same_as;
		}

		return $schema;
	}

	/**
	 * Get PostalAddress schema.
	 *
	 * @return array<string, string>|null
	 */
	private function get_address_schema(): ?array {
		$street  = Options::get( 'local_street' );
		$city    = Options::get( 'local_city' );
		$country = Options::get( 'local_country' );

		// Minimum required fields.
		if ( empty( $street ) || empty( $city ) ) {
			return null;
		}

		$address = [
			'@type' => 'PostalAddress',
		];

		// Street address.
		$street_parts = [ $street ];
		$street_2     = Options::get( 'local_street_2' );
		if ( ! empty( $street_2 ) ) {
			$street_parts[] = $street_2;
		}
		$address['streetAddress'] = implode( ', ', $street_parts );

		// City.
		$address['addressLocality'] = $city;

		// State/region.
		$state = Options::get( 'local_state' );
		if ( ! empty( $state ) ) {
			$address['addressRegion'] = $state;
		}

		// Postal code.
		$zip = Options::get( 'local_zip' );
		if ( ! empty( $zip ) ) {
			$address['postalCode'] = $zip;
		}

		// Country.
		if ( ! empty( $country ) ) {
			$address['addressCountry'] = $country;
		}

		return $address;
	}

	/**
	 * Get GeoCoordinates schema.
	 *
	 * @return array<string, mixed>|null
	 */
	private function get_geo_schema(): ?array {
		$lat = Options::get( 'local_lat' );
		$lng = Options::get( 'local_lng' );

		if ( empty( $lat ) || empty( $lng ) ) {
			return null;
		}

		return [
			'@type'     => 'GeoCoordinates',
			'latitude'  => floatval( $lat ),
			'longitude' => floatval( $lng ),
		];
	}

	/**
	 * Get OpeningHoursSpecification schema.
	 *
	 * @return array<array<string, mixed>>
	 */
	private function get_opening_hours_schema(): array {
		$hours = [];

		foreach ( self::DAYS_MAP as $day_key => $day_schema ) {
			$is_closed = Options::get( "local_hours_{$day_key}_closed", false );

			if ( $is_closed ) {
				continue;
			}

			$open  = Options::get( "local_hours_{$day_key}_open" );
			$close = Options::get( "local_hours_{$day_key}_close" );

			if ( empty( $open ) || empty( $close ) ) {
				continue;
			}

			$hours[] = [
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => $day_schema,
				'opens'     => $open,
				'closes'    => $close,
			];
		}

		return $hours;
	}

	/**
	 * Get social profile URLs.
	 *
	 * @return array<string>
	 */
	private function get_social_profiles(): array {
		$profiles = [];
		$keys     = [ 'social_facebook', 'social_twitter', 'social_instagram', 'social_linkedin', 'social_youtube' ];

		foreach ( $keys as $key ) {
			$url = Options::get( $key );
			if ( ! empty( $url ) ) {
				$profiles[] = $url;
			}
		}

		return $profiles;
	}
}
