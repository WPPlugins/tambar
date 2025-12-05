<?php
/**
 * Plugin Name:       Tambar
 * Plugin URI:        https://wordpress.org/plugins/tambar/
 * Description:       Change the position of your admin bar to achieve more convenience and versatility.
 * Version:           1.0.0
 * Tags:              admin, bar, adminbar, toolbar, bottom
 * Requires at least: 4.7
 * Requires PHP:      5.6
 * Tested up to:      6.0.2
 * Stable tag:        1.0.0
 * Author:            Yan Metelitsa
 * Author URI:        https://yanmet.com/
 * License:           GPL v3
 * License URI:       https://www.gnu.org/licenses/gpl-3.0.html
 * Contributors:      Yan Metelitsa
 */

	/* Variables */
	define( 'TAMBAR_DIR', plugin_dir_path( __FILE__ ) );
	define( 'TAMBAR_ASSETS_DIR', plugin_dir_url( __FILE__ ) . 'assets/' );

	/* Connect lolization */
	add_action( 'init', function () {
		load_plugin_textdomain( 'tambar', false, basename( TAMBAR_DIR ) . '/lang/' );
	});

	if ( !class_exists( 'Tambar' ) ) {
		class Tambar {
			/* Constructor */
			public function __construct () {
				$this->connect_tambar_custom_files();
				$this->init_tambar_options_page();
				$this->setup_tambar_cookies();
			}
	
			/* Set cookie value or default */
			public static function set_tambar_cookie ( $name, $value = null, int $expire_days, $default = null ) {
				if ( !isset( $_COOKIE[ $name ] ) ) {
					$value = $default;
				}
				if ( !is_null( $value ) ) {
					setcookie( $name, $value, time() + $expire_days * 86400, '/' );
				}
			}
			/* Set tambar cookies */
			public function setup_tambar_cookies () {
				$this->set_tambar_cookie( 'tambar_is_visible', null, 7, 1 );
				$this->set_tambar_cookie( 'tambar_plugin_dir', TAMBAR_DIR, 7, TAMBAR_DIR );
				$this->set_tambar_cookie( 'tambar_assets_dir', TAMBAR_ASSETS_DIR, 7, TAMBAR_ASSETS_DIR );

				$this->set_tambar_cookie( 'tambar_admin_bar_position', get_option( 'tambar_admin_bar_position' ), 7, get_option( 'tambar_admin_bar_position' ) );
			}
	
			/* Connect CSS and JS files */
			public function connect_tambar_custom_files () {
				add_action( 'wp_enqueue_scripts', function () {
					if ( is_admin_bar_showing() ) {
						wp_enqueue_style( 'tambar', TAMBAR_ASSETS_DIR . 'css/tambar.css', [], null, 'all' );
						wp_enqueue_script( 'tambar', TAMBAR_ASSETS_DIR . 'js/tambar.js', [], null, false );
					}
				});
			}

			/* Init Tambar options page */
			public function init_tambar_options_page () {
				/* Init page */
				add_action( 'admin_menu', function () {
					add_options_page(
						__( 'Tambar settings', 'tambar' ), /* Settings page title text */
						__( 'Tambar', 'tambar' ),          /* Admin menu text */
						'manage_options',                  /* Access type */
						'tambar',                          /* Settings page URL slug */
						function () { ?>
							<div class="wrap">
								<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
								<form action="options.php" method="post">
									<?php 
										settings_fields( 'tambar_main_settings' );
										do_settings_sections( 'tambar' );
										submit_button();
									?>
								</form>
							</div>
				  <?php }
					);
				});

				/* Init settings */
				add_action( 'admin_init', function () {
					/* Init settings section */
					add_settings_section(
						'tambar_main_settings_section', /* Section ID */
						__( '', 'tambar' ),             /* Section title text */
						function () {                   /* Section description */
							echo '<p>' . __( '', 'tambar' ) . '</p>';
						},
						'tambar'
					);

					/* Init admin bar position setting */
					register_setting(
						'tambar_main_settings',      /* Option group */
						'tambar_admin_bar_position',  /* Option name */
						array(
							'default' => 'bottom',
							'type'    => 'string',
						)
					);
					add_settings_field(
						'tambar_admin_bar_position_field',
						__( 'Admin bar position', 'tambar' ),
						'tambar_print_select_option',
						'tambar',
						'tambar_main_settings_section',
						array( 
							'option_name' => 'tambar_admin_bar_position',
							'options' => [
								'top'    => __( 'Top', 'tambar' ),
								'bottom' => __( 'Bottom', 'tambar' )
							]
						)
					);

					function tambar_print_select_option ( $args ) {
						$option_name = $args[ 'option_name' ]; ?>
						<select name="<?php echo $option_name; ?>" id="<?php echo $option_name; ?>">
							<?php foreach ( $args[ 'options' ] as $value => $option ) : ?>
								<option value="<?php echo $value; ?>" <?php echo ( get_option( $option_name ) == $value ? 'selected="selected"' : '' ); ?>><?php echo $option; ?></option>
							<?php endforeach; ?>
						</select>
			  <?php }
				});
			}
		}
	
		new Tambar();
	}