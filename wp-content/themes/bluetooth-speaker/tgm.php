<?php

require get_template_directory() . '/class-tgm-plugin-activation.php';
/**
 * Recommended plugins.
 */
function bluetooth_speaker_register_recommended_plugins() {
	$plugins = array(		
		array(
			'name'      => esc_html__( 'WooCommerce', 'bluetooth-speaker' ),
			'slug'      => 'woocommerce',
			'source'           => '',
			'required'         => false,
			'force_activation' => false,
		),
		array(
			'name'      => esc_html__( 'Essential Blocks – Page Builder Gutenberg Blocks, Patterns & Templates', 'bluetooth-speaker' ),
			'slug'      => 'essential-blocks',
			'source'           => '',
			'required'  => false,
			'force_activation' => false,
		),
		array(
			'name'      => esc_html__( 'WooCommerce', 'bluetooth-speaker' ),
			'slug'      => 'woocommerce',
			'source'           => '',
			'required'  => false,
			'force_activation' => false,
		),
		array(
			'name'      => esc_html__( 'FOX - Currency Switcher', 'bluetooth-speaker' ),
			'slug'      => 'woocommerce-currency-switcher',
			'source'           => '',
			'required'  => false,
			'force_activation' => false,
		),
		array(
			'name'      => esc_html__( 'Translate WordPress with GTranslate', 'bluetooth-speaker' ),
			'slug'      => 'gtranslate',
			'source'           => '',
			'required'  => false,
			'force_activation' => false,
		)
	);
	$config = array();
	tgmpa( $plugins, $config );
}
add_action( 'tgmpa_register', 'bluetooth_speaker_register_recommended_plugins' );