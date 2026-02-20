<?php
/**
 * Admin settings UI.
 *
 * @package RKPerformanceLab
 */

defined( 'ABSPATH' ) || exit;

class RKPL_Admin {
	/**
	 * Initialize admin hooks.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'admin_init', array( __CLASS__, 'register_settings' ) );
		add_action( 'admin_menu', array( __CLASS__, 'register_settings_page' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_assets' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( RKPL_FILE ), array( __CLASS__, 'add_plugin_action_links' ) );
	}

	/**
	 * Register plugin option.
	 *
	 * @return void
	 */
	public static function register_settings() {
		register_setting(
			'rkpl_settings',
			RKPL_OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( __CLASS__, 'sanitize_options' ),
				'default'           => RKPL_Plugin::default_options(),
			)
		);
	}

	/**
	 * Sanitize incoming checkbox values.
	 *
	 * @param mixed $input Raw input from form submit.
	 *
	 * @return array<string,int>
	 */
	public static function sanitize_options( $input ) {
		$input     = is_array( $input ) ? $input : array();
		$sanitized = array();

		foreach ( RKPL_Experiments::get_definitions() as $key => $definition ) {
			$sanitized[ $key ] = ! empty( $input[ $key ] ) ? 1 : 0;
		}

		return $sanitized;
	}

	/**
	 * Register settings page under Settings.
	 *
	 * @return void
	 */
	public static function register_settings_page() {
		add_options_page(
			'RK Performance Lab',
			'Performance Lab',
			'manage_options',
			'rkpl-settings',
			array( __CLASS__, 'render_settings_page' )
		);
	}

	/**
	 * Enqueue admin assets on plugin page.
	 *
	 * @param string $hook Current admin page hook.
	 *
	 * @return void
	 */
	public static function enqueue_assets( $hook ) {
		if ( 'settings_page_rkpl-settings' !== $hook ) {
			return;
		}

		wp_enqueue_style(
			'rkpl-admin',
			RKPL_URL . 'assets/admin.css',
			array(),
			RKPL_VERSION
		);

		wp_enqueue_script(
			'rkpl-admin',
			RKPL_URL . 'assets/admin.js',
			array(),
			RKPL_VERSION,
			true
		);

		wp_localize_script(
			'rkpl-admin',
			'rkplAdmin',
			array(
				'riskyToggles'   => array( 'disable_global_styles_css', 'disable_block_library_css' ),
				'warningMessage' => 'Heads up: this change can affect page layout. Run visual checks before shipping.',
			)
		);
	}

	/**
	 * Add shortcut link on plugins screen.
	 *
	 * @param array<int,string> $links Existing action links.
	 *
	 * @return array<int,string>
	 */
	public static function add_plugin_action_links( $links ) {
		$url = admin_url( 'options-general.php?page=rkpl-settings' );

		array_unshift( $links, '<a href="' . esc_url( $url ) . '">Settings</a>' );

		return $links;
	}

	/**
	 * Render plugin settings page.
	 *
	 * @return void
	 */
	public static function render_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$options  = RKPL_Plugin::get_options();
		$sections = RKPL_Experiments::get_sections();
		$defs     = RKPL_Experiments::get_definitions();
		$enabled  = RKPL_Experiments::get_enabled_definitions();
		$theme    = wp_get_theme();
		?>
		<div class="wrap rkpl-wrap">
			<h1>RK Performance Lab</h1>
			<p class="description rkpl-intro">Use this plugin to run controlled front-end performance experiments. Enable one toggle at a time, test, then keep only changes that provide clear wins.</p>

			<div id="rkpl-risk-notice" class="notice notice-warning" style="display:none;"><p></p></div>

			<div class="rkpl-layout">
				<div class="rkpl-main">
					<form method="post" action="options.php">
						<?php settings_fields( 'rkpl_settings' ); ?>

						<?php foreach ( $sections as $section_key => $section ) : ?>
							<section class="rkpl-card">
								<h2><?php echo esc_html( $section['title'] ); ?></h2>
								<p class="description"><?php echo esc_html( $section['description'] ); ?></p>
								<table class="form-table" role="presentation">
									<tbody>
										<?php foreach ( $defs as $key => $definition ) : ?>
											<?php if ( $definition['section'] !== $section_key ) : ?>
												<?php continue; ?>
											<?php endif; ?>
											<tr>
												<th scope="row"><?php echo esc_html( $definition['label'] ); ?></th>
												<td>
													<label>
														<input
															type="checkbox"
															name="<?php echo esc_attr( RKPL_OPTION ); ?>[<?php echo esc_attr( $key ); ?>]"
															value="1"
															<?php checked( ! empty( $options[ $key ] ) ); ?>
														/>
														Enable
													</label>
													<p class="description"><?php echo esc_html( $definition['description'] ); ?></p>
												</td>
											</tr>
										<?php endforeach; ?>
									</tbody>
								</table>
							</section>
						<?php endforeach; ?>

						<?php submit_button( 'Save Experiments' ); ?>
					</form>
				</div>

				<aside class="rkpl-sidebar">
					<section class="rkpl-card rkpl-card-sidebar">
						<h2>Diagnostics</h2>
						<ul>
							<li><strong>Enabled experiments:</strong> <?php echo esc_html( (string) count( $enabled ) ); ?></li>
							<li><strong>WordPress:</strong> <?php echo esc_html( get_bloginfo( 'version' ) ); ?></li>
							<li><strong>Theme:</strong> <?php echo esc_html( $theme->get( 'Name' ) ); ?></li>
							<li><strong>Block theme:</strong> <?php echo esc_html( function_exists( 'wp_is_block_theme' ) && wp_is_block_theme() ? 'Yes' : 'No' ); ?></li>
							<li><strong>theme.json present:</strong> <?php echo esc_html( function_exists( 'wp_theme_has_theme_json' ) && wp_theme_has_theme_json() ? 'Yes' : 'No' ); ?></li>
						</ul>
					</section>

					<section class="rkpl-card rkpl-card-sidebar">
						<h2>Suggested Workflow</h2>
						<ol>
							<li>Capture baseline results (Lighthouse, WebPageTest, or RUM data).</li>
							<li>Enable one experiment at a time.</li>
							<li>Validate key templates for visual regressions.</li>
							<li>Keep only toggles that improve performance without breaking layout.</li>
						</ol>
					</section>
				</aside>
			</div>
		</div>
		<?php
	}
}
