<?php
/**
 * Plugin Name: MOLERA Core
 * Description: Business content architecture for MOLERA LIVING, including portfolio projects, core pages and consultation enquiries.
 * Version: 1.1.2
 * Author: SalesFunnels Digital
 * Text Domain: molera-core
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'MOLERA_CORE_VERSION', '1.1.2' );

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
            'public'       => true,
            'hierarchical' => true,
            'show_in_rest' => true,
            'rewrite'      => array( 'slug' => 'project-type' ),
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
            'public'       => true,
            'hierarchical' => false,
            'show_in_rest' => true,
            'rewrite'      => array( 'slug' => 'design-style' ),
        )
    );
}
add_action( 'init', 'molera_core_register_projects' );

function molera_core_ensure_pages(): void {
    $pages = array(
        'about'    => 'About',
        'services' => 'Services',
        'process'  => 'Process',
        'contact'  => 'Contact',
        'shop'     => 'Shop',
    );

    foreach ( $pages as $slug => $title ) {
        if ( get_page_by_path( $slug, OBJECT, 'page' ) ) {
            continue;
        }

        wp_insert_post(
            array(
                'post_type'    => 'page',
                'post_status'  => 'publish',
                'post_title'   => $title,
                'post_name'    => $slug,
                'post_content' => '',
            )
        );
    }
}

function molera_core_maybe_upgrade(): void {
    $installed = (string) get_option( 'molera_core_version', '' );

    if ( MOLERA_CORE_VERSION === $installed ) {
        return;
    }

    molera_core_ensure_pages();
    flush_rewrite_rules();
    update_option( 'molera_core_version', MOLERA_CORE_VERSION );
}
add_action( 'admin_init', 'molera_core_maybe_upgrade' );

function molera_core_consultation_redirect( string $status ): void {
    $fallback = home_url( '/contact/' );
    $referer  = wp_get_referer();
    $target   = $referer ? $referer : $fallback;

    wp_safe_redirect( add_query_arg( 'consultation', $status, $target ) . '#consultation' );
    exit;
}

function molera_core_consultation_form(): string {
    $status = isset( $_GET['consultation'] ) ? sanitize_key( wp_unslash( $_GET['consultation'] ) ) : '';

    ob_start();

    if ( 'sent' === $status ) {
        echo '<div class="ml-form-notice ml-form-notice--success"><strong>Thank you.</strong> Your consultation request has been sent to MOLERA LIVING.</div>';
    } elseif ( 'incomplete' === $status ) {
        echo '<div class="ml-form-notice ml-form-notice--error">Please complete your name and a valid email address.</div>';
    } elseif ( 'failed' === $status ) {
        echo '<div class="ml-form-notice ml-form-notice--error">We could not send your request just now. Please try again shortly.</div>';
    }
    ?>
    <form class="ml-consultation-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
        <input type="hidden" name="action" value="molera_consultation">
        <?php echo wp_nonce_field( 'molera_consultation', 'molera_consultation_nonce', true, false ); ?>
        <div class="ml-honeypot" aria-hidden="true">
            <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
        </div>
        <div class="ml-form-grid">
            <div class="ml-form-row">
                <label class="ml-form-field"><span>Full Name *</span><input type="text" name="full_name" required autocomplete="name"></label>
                <label class="ml-form-field"><span>Phone Number</span><input type="tel" name="phone" autocomplete="tel"></label>
            </div>
            <div class="ml-form-row">
                <label class="ml-form-field"><span>Email *</span><input type="email" name="email" required autocomplete="email"></label>
                <label class="ml-form-field"><span>Project Location</span><input type="text" name="project_location"></label>
            </div>
            <div class="ml-form-row">
                <label class="ml-form-field"><span>Property Type</span><select name="property_type"><option value="">Select</option><option>Home / Residence</option><option>Apartment</option><option>Short-let / Airbnb</option><option>Office</option><option>Retail</option><option>Hospitality</option><option>Other</option></select></label>
                <label class="ml-form-field"><span>Space(s) to be designed</span><input type="text" name="spaces" placeholder="e.g. Living room, bedroom, full home"></label>
            </div>
            <div class="ml-form-row">
                <label class="ml-form-field"><span>Estimated Budget</span><input type="text" name="budget"></label>
                <label class="ml-form-field"><span>Project Timeline</span><input type="text" name="timeline" placeholder="e.g. 2–3 months"></label>
            </div>
        </div>
        <label class="ml-form-message"><span>Tell us about your project</span><textarea name="message" rows="6"></textarea></label>
        <button type="submit" class="ml-form-submit">Request Consultation</button>
        <p class="ml-form-note">Your information is used only to respond to your project enquiry.</p>
    </form>
    <?php

    $html = (string) ob_get_clean();

    /*
     * The core/shortcode block can pass shortcode output through automatic
     * paragraph formatting. Inter-tag line breaks then become <br> nodes and
     * participate in CSS Grid. Compact only whitespace BETWEEN tags so the
     * semantic form markup survives that formatting stage intact.
     */
    $compact = preg_replace( '/>\s+</', '><', $html );

    return is_string( $compact ) ? $compact : $html;
}
add_shortcode( 'molera_consultation_form', 'molera_core_consultation_form' );

function molera_core_handle_consultation(): void {
    if (
        ! isset( $_POST['molera_consultation_nonce'] ) ||
        ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['molera_consultation_nonce'] ) ), 'molera_consultation' )
    ) {
        wp_die(
            esc_html__( 'Invalid consultation request.', 'molera-core' ),
            esc_html__( 'Invalid Request', 'molera-core' ),
            array( 'response' => 403 )
        );
    }

    if ( ! empty( $_POST['website'] ) ) {
        molera_core_consultation_redirect( 'sent' );
    }

    $full_name        = isset( $_POST['full_name'] ) ? sanitize_text_field( wp_unslash( $_POST['full_name'] ) ) : '';
    $phone            = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
    $email            = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
    $project_location = isset( $_POST['project_location'] ) ? sanitize_text_field( wp_unslash( $_POST['project_location'] ) ) : '';
    $property_type    = isset( $_POST['property_type'] ) ? sanitize_text_field( wp_unslash( $_POST['property_type'] ) ) : '';
    $spaces           = isset( $_POST['spaces'] ) ? sanitize_text_field( wp_unslash( $_POST['spaces'] ) ) : '';
    $budget           = isset( $_POST['budget'] ) ? sanitize_text_field( wp_unslash( $_POST['budget'] ) ) : '';
    $timeline         = isset( $_POST['timeline'] ) ? sanitize_text_field( wp_unslash( $_POST['timeline'] ) ) : '';
    $message          = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

    if ( '' === $full_name || ! is_email( $email ) ) {
        molera_core_consultation_redirect( 'incomplete' );
    }

    $recipient = sanitize_email( (string) get_option( 'admin_email' ) );
    $subject   = sprintf( 'New MOLERA LIVING consultation — %s', $full_name );
    $body      = implode(
        "\n\n",
        array(
            'New MOLERA LIVING consultation request',
            'Full Name: ' . $full_name,
            'Phone: ' . $phone,
            'Email: ' . $email,
            'Project Location: ' . $project_location,
            'Property Type: ' . $property_type,
            'Spaces: ' . $spaces,
            'Estimated Budget: ' . $budget,
            'Project Timeline: ' . $timeline,
            "Project Details:\n" . $message,
        )
    );

    $headers = array( 'Reply-To: ' . $full_name . ' <' . $email . '>' );
    $sent    = wp_mail( $recipient, $subject, $body, $headers );

    molera_core_consultation_redirect( $sent ? 'sent' : 'failed' );
}
add_action( 'admin_post_molera_consultation', 'molera_core_handle_consultation' );
add_action( 'admin_post_nopriv_molera_consultation', 'molera_core_handle_consultation' );

function molera_core_activate(): void {
    molera_core_register_projects();
    molera_core_ensure_pages();
    flush_rewrite_rules();
    update_option( 'molera_core_version', MOLERA_CORE_VERSION );
}
register_activation_hook( __FILE__, 'molera_core_activate' );

function molera_core_deactivate(): void {
    flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'molera_core_deactivate' );
