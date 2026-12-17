<?php
/**
 * Talks to the OneDollarLogoMaker public API (read-only).
 *
 * Only called when a logged-in administrator searches on the Logo Maker page.
 * Sends only the search words and the chosen category. The business name and
 * slogan are never sent to the API; they are added to the logo preview in the
 * browser, and to the link only when the user clicks "Get this logo".
 *
 * @package OneDollarLogoMaker
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * API client with caching (transients) so repeat searches don't call the service again.
 */
class ODLM_Api {

	/**
	 * API base URL, without trailing slash.
	 *
	 * @var string
	 */
	private $base;

	/**
	 * Constructor.
	 *
	 * @param string $base API base URL.
	 */
	public function __construct( $base ) {
		$this->base = untrailingslashit( $base );
	}

	/**
	 * Search logo templates.
	 *
	 * @param string $query    Search words (e.g. "coffee shop").
	 * @param string $category Category slug or ''.
	 * @param int    $page     Page number.
	 * @return array|WP_Error
	 */
	public function search( $query, $category, $page ) {
		$args = array(
			'q'        => $query,
			'category' => $category,
			'page'     => max( 1, min( 50, (int) $page ) ),
			'per_page' => 12,
			'source'   => 'wordpress',
		);
		$data = $this->get( '/logos', $args, 6 * HOUR_IN_SECONDS );
		if ( is_wp_error( $data ) ) {
			return $data;
		}
		$logos = array();
		foreach ( (array) ( $data['logos'] ?? array() ) as $logo ) {
			$slug = sanitize_title( $logo['slug'] ?? '' );
			if ( '' === $slug ) {
				continue;
			}
			$logos[] = array(
				'slug'          => $slug,
				'name'          => sanitize_text_field( $logo['name'] ?? '' ),
				'categoryLabel' => sanitize_text_field( $logo['categoryLabel'] ?? '' ),
				'price'         => sanitize_text_field( $logo['price'] ?? '' ),
				'previewUrl'    => $this->allowed_url( $logo['previewUrl'] ?? '' ),
				'pageUrl'       => $this->allowed_url( $logo['pageUrl'] ?? '' ),
			);
		}
		return array(
			'total'      => absint( $data['total'] ?? 0 ),
			'page'       => absint( $data['page'] ?? 1 ),
			'totalPages' => max( 1, absint( $data['totalPages'] ?? 1 ) ),
			'logos'      => $logos,
		);
	}

	/**
	 * A template's artwork as cleaned SVG markup.
	 *
	 * @param string $slug Template slug.
	 * @return string|WP_Error
	 */
	public function svg( $slug ) {
		$slug = sanitize_title( $slug );
		if ( '' === $slug ) {
			return new WP_Error( 'odlm_bad_slug', __( 'Unknown logo.', 'onedollarlogomaker-logo-maker' ) );
		}
		$key    = 'odlm_svg_' . md5( $slug );
		$cached = get_transient( $key );
		if ( is_string( $cached ) && '' !== $cached ) {
			return $cached;
		}
		$response = wp_remote_get(
			$this->base . '/logos/' . rawurlencode( $slug ) . '/svg',
			$this->request_args()
		);
		if ( is_wp_error( $response ) ) {
			return $this->service_error();
		}
		if ( 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
			return $this->status_error( (int) wp_remote_retrieve_response_code( $response ) );
		}
		$svg = ODLM_Svg::sanitize( wp_remote_retrieve_body( $response ) );
		if ( '' === $svg ) {
			return new WP_Error( 'odlm_no_svg', __( 'This logo preview is not available.', 'onedollarlogomaker-logo-maker' ) );
		}
		set_transient( $key, $svg, WEEK_IN_SECONDS );
		return $svg;
	}

	/**
	 * GET a JSON endpoint, cached.
	 *
	 * @param string $path Endpoint path.
	 * @param array  $args Query arguments.
	 * @param int    $ttl  Cache time in seconds.
	 * @return array|WP_Error
	 */
	private function get( $path, $args, $ttl ) {
		$args   = array_filter(
			$args,
			static function ( $v ) {
				return '' !== $v && null !== $v;
			}
		);
		$url    = add_query_arg( array_map( 'rawurlencode', $args ), $this->base . $path );
		$key    = 'odlm_' . md5( $url );
		$cached = get_transient( $key );
		if ( is_array( $cached ) ) {
			return $cached;
		}
		$response = wp_remote_get( $url, $this->request_args() );
		if ( is_wp_error( $response ) ) {
			return $this->service_error();
		}
		$code = (int) wp_remote_retrieve_response_code( $response );
		if ( 200 !== $code ) {
			return $this->status_error( $code );
		}
		$data = json_decode( wp_remote_retrieve_body( $response ), true );
		if ( ! is_array( $data ) ) {
			return $this->service_error();
		}
		set_transient( $key, $data, $ttl );
		return $data;
	}

	/**
	 * Arguments for wp_remote_get().
	 *
	 * @return array
	 */
	private function request_args() {
		return array(
			'timeout'    => 30,
			'user-agent' => 'OneDollarLogoMaker-WordPress/' . ODLM_VERSION,
			'headers'    => array( 'Accept' => 'application/json, image/svg+xml' ),
		);
	}

	/**
	 * Only links to onedollarlogomaker.com (and its api subdomain) are passed on.
	 *
	 * @param string $url URL from the API.
	 * @return string
	 */
	private function allowed_url( $url ) {
		$url  = esc_url_raw( (string) $url, array( 'https' ) );
		$host = wp_parse_url( $url, PHP_URL_HOST );
		if ( ! $host ) {
			return '';
		}
		$host = strtolower( $host );
		return ( 'onedollarlogomaker.com' === $host || str_ends_with( $host, '.onedollarlogomaker.com' ) ) ? $url : '';
	}

	/**
	 * Generic "can't reach the service" error.
	 *
	 * @return WP_Error
	 */
	private function service_error() {
		return new WP_Error( 'odlm_service', __( 'Could not reach OneDollarLogoMaker.com. Please try again in a moment.', 'onedollarlogomaker-logo-maker' ) );
	}

	/**
	 * Error for an HTTP status.
	 *
	 * @param int $code HTTP status.
	 * @return WP_Error
	 */
	private function status_error( $code ) {
		if ( 429 === $code ) {
			return new WP_Error( 'odlm_rate', __( 'Too many searches in a short time. Please wait a minute and try again.', 'onedollarlogomaker-logo-maker' ) );
		}
		if ( 404 === $code ) {
			return new WP_Error( 'odlm_not_found', __( 'This logo is no longer available.', 'onedollarlogomaker-logo-maker' ) );
		}
		return $this->service_error();
	}
}
