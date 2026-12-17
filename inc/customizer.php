<?php

/**
 * Site Theme Customizer
 *
 * @package block-startup-theme
 */

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function site_customize_register($wp_customize)
{
    // ==========================================
    // Social Settings Section
    // ==========================================
    $wp_customize->add_section(
        'site_social_links',
        [
        'title' => esc_html__('Social Links', 'block-startup-theme'),
        'priority' => 30,
        'description' => esc_html__('Enter your social media URLs here.', 'block-startup-theme'),
    ]
    );

    // Social Media Fields (Array for cleaner loop)
    $social_networks = [
      'site_facebook' => esc_html__('Facebook URL', 'block-startup-theme'),
      'site_instagram' => esc_html__('Instagram URL', 'block-startup-theme'),
      'site_linkedin' => esc_html__('LinkedIn URL', 'block-startup-theme'),
      'site_twitter' => esc_html__('X (Twitter) URL', 'block-startup-theme'),
      'site_youtube' => esc_html__('YouTube URL', 'block-startup-theme'),
    ];

    foreach ($social_networks as $setting_id => $label) {
        // Setting
        $wp_customize->add_setting(
            $setting_id,
            [
            'default' => '',
            'sanitize_callback' => 'esc_url_raw',
            'transport' => 'refresh',
      ]
        );

        // Control
        $wp_customize->add_control(
            $setting_id,
            [
            'label' => $label,
            'section' => 'site_social_links',
            'type' => 'url',
      ]
        );
    }

    // ==========================================
    // Contact Details Section
    // ==========================================
    $wp_customize->add_section(
        'site_contact_details',
        [
        'title' => esc_html__('Contact Details', 'block-startup-theme'),
        'priority' => 31,
        'description' => esc_html__('Enter your contact information here.', 'block-startup-theme'),
    ]
    );

    // Contact Email
    $wp_customize->add_setting(
        'site_contact_email',
        [
        'default' => '',
        'sanitize_callback' => 'sanitize_email',
        'transport' => 'refresh',
    ]
    );
    $wp_customize->add_control(
        'site_contact_email',
        [
        'label' => esc_html__('Email Address', 'block-startup-theme'),
        'section' => 'site_contact_details',
        'type' => 'email',
    ]
    );

    // Contact Phone
    $wp_customize->add_setting(
        'site_contact_phone',
        [
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'refresh',
    ]
    );
    $wp_customize->add_control(
        'site_contact_phone',
        [
        'label' => esc_html__('Phone Number', 'block-startup-theme'),
        'section' => 'site_contact_details',
        'type' => 'text',
    ]
    );

    // Contact Address
    $wp_customize->add_setting(
        'site_contact_address',
        [
        'default' => '',
        'sanitize_callback' => 'wp_kses_post', // Allow basic HTML like <br>
        'transport' => 'refresh',
    ]
    );
    $wp_customize->add_control(
        'site_contact_address',
        [
        'label' => esc_html__('Address', 'block-startup-theme'),
        'section' => 'site_contact_details',
        'type' => 'textarea',
    ]
    );
}
add_action('customize_register', 'site_customize_register');
