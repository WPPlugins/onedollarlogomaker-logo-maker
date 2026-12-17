<?php
/**
 * The "Logo Maker" admin page and its AJAX endpoints.
 *
 * @package OneDollarLogoMaker
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin page.
 */
class ODLM_Admin {

	const SLUG       = 'odlm-logo-maker';
	const NONCE      = 'odlm_logo_maker';
	const CAPABILITY = 'manage_options';

	/**
	 * API client.
	 *
	 * @var ODLM_Api
	 */
	private $api;

	/**
	 * Hook suffix of our page, set when the menu is added.
	 *
	 * @var string
	 */
	private $hook = '';

	/**
	 * Constructor.
	 *
	 * @param ODLM_Api $api API client.
	 */
	public function __construct( ODLM_Api $api ) {
		$this->api = $api;
	}

	/**
	 * Register hooks.
	 */
	public function init() {
		add_action( 'admin_menu', array( $this, 'add_menu' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue' ) );
		add_action( 'wp_ajax_odlm_search', array( $this, 'ajax_search' ) );
		add_action( 'wp_ajax_odlm_svg', array( $this, 'ajax_svg' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( ODLM_FILE ), array( $this, 'action_links' ) );
	}

	/**
	 * Add the "Logo Maker" menu item.
	 */
	public function add_menu() {
		$this->hook = add_menu_page(
			__( 'Logo Maker', 'onedollarlogomaker-logo-maker' ),
			__( 'Logo Maker', 'onedollarlogomaker-logo-maker' ),
			self::CAPABILITY,
			self::SLUG,
			array( $this, 'render' ),
			'dashicons-art',
			81
		);
	}

	/**
	 * "Open Logo Maker" link on the Plugins screen.
	 *
	 * @param array $links Links.
	 * @return array
	 */
	public function action_links( $links ) {
		$url = admin_url( 'admin.php?page=' . self::SLUG );
		array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Open Logo Maker', 'onedollarlogomaker-logo-maker' ) . '</a>' );
		return $links;
	}

	/**
	 * Scripts and styles, only on our own page.
	 *
	 * @param string $hook Current admin page hook.
	 */
	public function enqueue( $hook ) {
		if ( ! $this->hook || $hook !== $this->hook ) {
			return;
		}
		wp_enqueue_style( 'odlm-admin', ODLM_URL . 'assets/admin.css', array(), ODLM_VERSION );
		wp_enqueue_script( 'odlm-admin', ODLM_URL . 'assets/admin.js', array(), ODLM_VERSION, true );
		wp_localize_script(
			'odlm-admin',
			'odlmData',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( self::NONCE ),
				'i18n'    => array(
					'searching'   => __( 'Searching…', 'onedollarlogomaker-logo-maker' ),
					'noResults'   => __( 'No logos found. Try a broader word, like the type of business (for example "bakery" or "construction").', 'onedollarlogomaker-logo-maker' ),
					/* translators: 1: number of logos, 2: current page, 3: number of pages */
					'found'       => __( '%1$s logo templates · page %2$s of %3$s', 'onedollarlogomaker-logo-maker' ),
					'getLogo'     => __( 'Get this logo', 'onedollarlogomaker-logo-maker' ),
					'getLogoHelp' => __( 'Opens OneDollarLogoMaker.com in a new tab with your name filled in.', 'onedollarlogomaker-logo-maker' ),
					'from'        => __( 'from $1.99', 'onedollarlogomaker-logo-maker' ),
					'free'        => __( 'Free', 'onedollarlogomaker-logo-maker' ),
					'prev'        => __( '← Previous', 'onedollarlogomaker-logo-maker' ),
					'next'        => __( 'Next →', 'onedollarlogomaker-logo-maker' ),
					'needQuery'   => __( 'Type what your business does, or choose an industry.', 'onedollarlogomaker-logo-maker' ),
					'error'       => __( 'Something went wrong. Please try again.', 'onedollarlogomaker-logo-maker' ),
					'yourName'    => __( 'Your Business', 'onedollarlogomaker-logo-maker' ),
				),
			)
		);
	}

	/**
	 * Page markup.
	 */
	public function render() {
		if ( ! current_user_can( self::CAPABILITY ) ) {
			return;
		}
		$terms   = 'https://onedollarlogomaker.com/terms';
		$privacy = 'https://onedollarlogomaker.com/privacy';
		?>
		<div class="wrap odlm-wrap">
			<h1 class="odlm-title"><?php esc_html_e( 'Logo Maker', 'onedollarlogomaker-logo-maker' ); ?></h1>
			<p class="odlm-intro">
				<?php esc_html_e( 'Find a logo for your site. Type your business name, search by what you do, and preview thousands of professional templates with your name on them.', 'onedollarlogomaker-logo-maker' ); ?>
			</p>

			<form id="odlm-form" class="odlm-form" autocomplete="off">
				<div class="odlm-field">
					<label for="odlm-name"><?php esc_html_e( 'Business name', 'onedollarlogomaker-logo-maker' ); ?></label>
					<input type="text" id="odlm-name" maxlength="40" value="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" />
				</div>
				<div class="odlm-field">
					<label for="odlm-slogan"><?php esc_html_e( 'Slogan (optional)', 'onedollarlogomaker-logo-maker' ); ?></label>
					<input type="text" id="odlm-slogan" maxlength="60" value="" />
				</div>
				<div class="odlm-field">
					<label for="odlm-query"><?php esc_html_e( 'What does your business do?', 'onedollarlogomaker-logo-maker' ); ?></label>
					<input type="search" id="odlm-query" maxlength="60" placeholder="<?php esc_attr_e( 'e.g. coffee shop, plumbing, yoga', 'onedollarlogomaker-logo-maker' ); ?>" />
				</div>
				<div class="odlm-field">
					<label for="odlm-category"><?php esc_html_e( 'Industry', 'onedollarlogomaker-logo-maker' ); ?></label>
					<select id="odlm-category">
						<option value=""><?php esc_html_e( 'Any industry', 'onedollarlogomaker-logo-maker' ); ?></option>
						<?php foreach ( odlm_categories() as $slug => $label ) : ?>
							<option value="<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="odlm-field odlm-submit">
					<button type="submit" class="button button-primary button-hero"><?php esc_html_e( 'Find logos', 'onedollarlogomaker-logo-maker' ); ?></button>
				</div>
			</form>

			<div id="odlm-status" class="odlm-status" role="status" aria-live="polite"></div>
			<div id="odlm-results" class="odlm-grid"></div>
			<div id="odlm-pager" class="odlm-pager"></div>

			<p class="odlm-privacy">
				<?php
				printf(
					/* translators: 1: Terms of Service link, 2: Privacy Policy link */
					esc_html__( 'Searches use the OneDollarLogoMaker.com service, which receives your search words, the industry and, like any web request, the IP address of your server. Your business name and slogan are added to the link only when you click "Get this logo". See the %1$s and %2$s.', 'onedollarlogomaker-logo-maker' ),
					'<a href="' . esc_url( $terms ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Terms of Service', 'onedollarlogomaker-logo-maker' ) . '</a>',
					'<a href="' . esc_url( $privacy ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Privacy Policy', 'onedollarlogomaker-logo-maker' ) . '</a>'
				);
				?>
			</p>
		</div>
		<?php
	}

	/**
	 * Capability check for AJAX calls (the nonce is checked first in each handler).
	 */
	private function require_capability() {
		if ( ! current_user_can( self::CAPABILITY ) ) {
			wp_send_json_error( array( 'message' => __( 'You are not allowed to do this.', 'onedollarlogomaker-logo-maker' ) ), 403 );
		}
	}

	/**
	 * AJAX: search templates.
	 */
	public function ajax_search() {
		check_ajax_referer( self::NONCE, 'nonce' );
		$this->require_capability();
		$query    = isset( $_POST['q'] ) ? sanitize_text_field( wp_unslash( $_POST['q'] ) ) : '';
		$query    = mb_substr( $query, 0, 60 );
		$category = isset( $_POST['category'] ) ? sanitize_title( wp_unslash( $_POST['category'] ) ) : '';
		$page     = isset( $_POST['page'] ) ? absint( $_POST['page'] ) : 1;
		if ( '' !== $category && ! array_key_exists( $category, odlm_categories() ) ) {
			$category = '';
		}
		if ( '' === $query && '' === $category ) {
			wp_send_json_error( array( 'message' => __( 'Type what your business does, or choose an industry.', 'onedollarlogomaker-logo-maker' ) ), 400 );
		}
		$result = $this->api->search( $query, $category, $page );
		if ( is_wp_error( $result ) ) {
			wp_send_json_error( array( 'message' => $result->get_error_message() ), 502 );
		}
		wp_send_json_success( $result );
	}

	/**
	 * AJAX: one template's artwork (sanitized SVG).
	 */
	public function ajax_svg() {
		check_ajax_referer( self::NONCE, 'nonce' );
		$this->require_capability();
		$slug = isset( $_POST['slug'] ) ? sanitize_title( wp_unslash( $_POST['slug'] ) ) : '';
		$svg  = $this->api->svg( $slug );
		if ( is_wp_error( $svg ) ) {
			wp_send_json_error( array( 'message' => $svg->get_error_message() ), 404 );
		}
		wp_send_json_success( array( 'svg' => $svg ) );
	}
}
