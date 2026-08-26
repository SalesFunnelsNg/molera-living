<?php
/**
 * Plugin Name: MOLERA Core
 * Description: Business content architecture for MOLERA LIVING, including portfolio projects and design taxonomies.
 * Version: 1.0.0
 * Author: SalesFunnels Digital
 * Text Domain: molera-core
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function molera_core_register_projects(): void {
    register_post_type(
        'molera_project',
        array(
            'labels' => array(
                'name'          => __( 'Projects', 'molera-core' ),
                'singular_name' => __( 'Project', 'molera-core' ),
                'add_new_item'  => __( 'Add New Project', 'molera-core' ),
                'edit_item'     => __( 'Edit Project', 'molera-core' ),
                'view_item'     => __( 'View Project', 'molera-core' ),
                'search_items'  => __( 'Search Projects', 'molera-core' ),
            ),
            'public'       => true,
            'show_in_rest' => true,
            'menu_icon'    => 'dashicons-art',
            'has_archive'  => true,
            'rewrite'      => array( 'slug' => 'projects' ),
            'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
        )
    );

    register_taxonomy(
        'molera_project_type',
        array( 'molera_project' ),
        array(
            'labels' => array(
                'name'          => __( 'Project Types', 'molera-core' ),
                'singular_name' => __( 'Project Type', 'molera-core' ),
            ),
            'public'            => true,
            'hierarchical'      => true,
            'show_in_rest'      => true,
            'rewrite'           => array( 'slug' => 'project-type' ),
        )
    );

    register_taxonomy(
        'molera_design_style',
        array( 'molera_project' ),
        array(
            'labels' => array(
                'name'          => __( 'Design Styles', 'molera-core' ),
                'singular_name' => __( 'Design Style', 'molera-core' ),
            ),
            'public'            => true,
            'hierarchical'      => false,
            'show_in_rest'      => true,
            'rewrite'           => array( 'slug' => 'design-style' ),
        )
    );
}
add_action( 'init', 'molera_core_register_projects' );

function molera_core_activate(): void {
    molera_core_register_projects();
    flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'molera_core_activate' );

function molera_core_deactivate(): void {
    flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'molera_core_deactivate' );
