<?php
/**
 * MOLERA LIVING theme setup.
 *
 * @package MoleraLiving
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'MOLERA_LIVING_RELEASE', '1.1.8' );

function molera_living_setup(): void {
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'align-wide' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'editor-styles' );
    add_theme_support( 'woocommerce' );
    add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'molera_living_setup' );

function molera_living_assets(): void {
    wp_enqueue_style(
        'molera-living',
        get_stylesheet_uri(),
        array(),
        MOLERA_LIVING_RELEASE
    );

    wp_enqueue_style(
        'molera-living-brand-polish',
        get_template_directory_uri() . '/assets/css/brand-polish.css',
        array( 'molera-living' ),
        MOLERA_LIVING_RELEASE
    );

    wp_enqueue_style(
        'molera-living-layout-refinement',
        get_template_directory_uri() . '/assets/css/layout-refinement.css',
        array( 'molera-living-brand-polish' ),
        MOLERA_LIVING_RELEASE
    );

    wp_enqueue_style(
        'molera-living-premium-correction',
        get_template_directory_uri() . '/assets/css/premium-correction.css',
        array( 'molera-living-layout-refinement' ),
        MOLERA_LIVING_RELEASE
    );

    wp_enqueue_style(
        'molera-living-form-footer-polish',
        get_template_directory_uri() . '/assets/css/form-footer-polish.css',
        array( 'molera-living-premium-correction' ),
        MOLERA_LIVING_RELEASE
    );

    wp_enqueue_style(
        'molera-living-contact-form-compat',
        get_template_directory_uri() . '/assets/css/contact-form-compat.css',
        array( 'molera-living-form-footer-polish' ),
        MOLERA_LIVING_RELEASE
    );

    wp_enqueue_script(
        'molera-living-navigation',
        get_template_directory_uri() . '/assets/js/navigation.js',
        array(),
        MOLERA_LIVING_RELEASE,
        true
    );
}
add_action( 'wp_enqueue_scripts', 'molera_living_assets' );

function molera_living_pattern_categories(): void {
    register_block_pattern_category(
        'molera-living',
        array(
            'label' => __( 'MOLERA LIVING', 'molera-living' ),
        )
    );
}
add_action( 'init', 'molera_living_pattern_categories' );
