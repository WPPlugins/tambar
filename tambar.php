<?php
	/**
	 * Plugin Name:       Tambar - Bottom Admin Toolbar
	 * Plugin URI:        https://wordpress.org/plugins/tambar/
	 * Description:       Plugin that allows you to change the position of the admin bar and hide it to reach better convenience and versatility.
	 * Version:           2.0
	 * Tags:              admin, bar, adminbar, toolbar, bottom
	 * Requires at least: 4.7
	 * Requires PHP:      5.6
	 * Tested up to:      6.2
	 * Stable tag:        2.0
	 * Author:            Yan Metelitsa
	 * Author URI:        https://yanmet.com/
	 * License:           GPL v3
	 * License URI:       https://www.gnu.org/licenses/gpl-3.0.html
	 * Contributors:      Yan Metelitsa
	 */

	/** Define constants */
	define( 'TAMBAR_DIR',        plugin_dir_path( __FILE__ ) );
	define( 'TAMBAR_ASSETS_DIR', plugin_dir_url(  __FILE__ ) . 'assets/' );

	/** Load localizations */
	add_action( 'init', function () {
		load_plugin_textdomain( 'tambar', false, basename( TAMBAR_DIR ) . '/lang/' );
	});

	/** Connect scripts */
	add_action( 'wp_enqueue_scripts', function () {
		wp_enqueue_style(  'tambar', TAMBAR_ASSETS_DIR . 'css/tambar.css', [], null, 'all' );
		wp_enqueue_script( 'tambar', TAMBAR_ASSETS_DIR . 'js/tambar.js',   [], null, false );
	});

	/** Register Tambar options */
	add_action( 'admin_init', function () {
		register_setting( 'tambar', 'tambar_options' );

		/** Add options sections */
		add_settings_section( 'tambar_options_main_section', '', '', 'tambar' );

		/** Register options fields */

		/** Adminbar position */
		add_settings_field(
			'tambar_options_adminbar_position',
			__( 'Admin bar position', 'tambar' ),
			'tambar_options_select_field_callback',
			'tambar',                                 
			'tambar_options_main_section',
			[
				'name'     => 'tambar_options_adminbar_position',
				'options'  => [
					'top'    => __( 'Top', 'tambar' ),
					'bottom' => __( 'Bottom', 'tambar' ),
				],
			]
		);
	});

	/** Init Tambar options page */
	add_action( 'admin_menu', function () {
		add_options_page(
			__( 'Tambar settings', 'tambar' ),      /** Settings page title text */
			__( 'Tambar', 'tambar' ),               /** Admin menu text */
			'manage_options',                       /** Access type */
			'tambar',                               /** Settings page URL slug */
			function () { ?>

				<div class="wrap">
					<h1><?= esc_html( get_admin_page_title() ); ?></h1>
					<form action="options.php" method="post">
						<?php 
							settings_fields( 'tambar' );
							do_settings_sections( 'tambar' );
							submit_button();
						?>
					</form>
				</div>

			<?php
			}
		);
	});

	/** Tambar options fields callbacks */

	/** Select field */
	function tambar_options_select_field_callback ( $args ) {
		// Get options and current option
		$options = get_option( 'tambar_options' );
		$option  = $options[ $args[ 'name' ] ] ?? null; ?>

			<select name="tambar_options[<?= $args[ 'name' ]; ?>]" id="<?= $args[ 'name' ]; ?>">

				<?php foreach ( $args[ 'options' ] as $value => $title ) : ?>

					<?php $selected = ( $option == $value  ? 'selected' : '' ); ?>
					<option value="<?= $value; ?>" <?= $selected ?>><?= $title; ?></option>

				<?php endforeach; ?>
			</select>
		
		<?php
	}

	/** Set default options values */
	$tambar_default_options_values = [
		'tambar_options_adminbar_position' => 'bottom',
	];
	$tambar_current_options = get_option( 'tambar_options' );

	if ( gettype( $tambar_current_options ) != 'array' ) {
		update_option( 'tambar_options', $tambar_default_options_values );
	} else {
		foreach ( $tambar_default_options_values as $option => $value ) {
			$new_tambar_options = $tambar_current_options;

			if ( !isset( $new_tambar_options[ $option ] ) ) {
				$new_tambar_options[ $option ] = $value;
			}
		}

		update_option( 'tambar_options', $new_tambar_options );
	}

	/** Set body class */
	add_filter( 'body_class', function ( $classes ) {
		/** Get refreshed Tambar options */
		$tambar_current_options = get_option( 'tambar_options' );

		foreach ( $classes as $index => $class ) {
			if ( 'admin-bar' === $class ) {
				$new_class = 'admin-bar ' . $tambar_current_options[ 'tambar_options_adminbar_position' ] . '-admin-bar';

				if ( isset( $_COOKIE[ 'tambar-admin-bar-hidden' ] ) ) {
					if ( $_COOKIE[ 'tambar-admin-bar-hidden' ] == 'true' ) {
						$new_class .= ' admin-bar-hidden';
					}
				}
				$classes[ $index ] = $new_class;
			}
		}

		return $classes;
	});