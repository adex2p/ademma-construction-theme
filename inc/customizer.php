<?php
if (!defined('ABSPATH')) {
    exit;
}

function ademma_builder_pro_customize_register($wp_customize) {
    $wp_customize->add_section('ademma_company_details', array(
        'title'    => __('Company Details', 'ademma-builder-pro'),
        'priority' => 30,
    ));

    $wp_customize->add_setting('ademma_company_logo', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'ademma_company_logo', array(
        'label'   => __('Company Logo', 'ademma-builder-pro'),
        'section' => 'ademma_company_details',
        'settings'=> 'ademma_company_logo',
    )));

    $wp_customize->add_setting('ademma_hero_background', array(
        'default'           => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1600&q=80',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'ademma_hero_background', array(
        'label'   => __('Hero Background', 'ademma-builder-pro'),
        'section' => 'ademma_company_details',
        'settings'=> 'ademma_hero_background',
    )));

    $wp_customize->add_setting('ademma_phone_1', array(
        'default'           => '+2347042721126',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('ademma_phone_1', array(
        'label'   => __('Primary Phone', 'ademma-builder-pro'),
        'section' => 'ademma_company_details',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('ademma_phone_2', array(
        'default'           => '+2348133661950',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('ademma_phone_2', array(
        'label'   => __('Secondary Phone', 'ademma-builder-pro'),
        'section' => 'ademma_company_details',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('ademma_phone_3', array(
        'default'           => '+2348101188921',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('ademma_phone_3', array(
        'label'   => __('Alternate Phone', 'ademma-builder-pro'),
        'section' => 'ademma_company_details',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('ademma_email_1', array(
        'default'           => 'adamsemmanuel247@mail.com',
        'sanitize_callback' => 'sanitize_email',
    ));
    $wp_customize->add_control('ademma_email_1', array(
        'label'   => __('Primary Email', 'ademma-builder-pro'),
        'section' => 'ademma_company_details',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('ademma_email_2', array(
        'default'           => 'solarie@msn.com',
        'sanitize_callback' => 'sanitize_email',
    ));
    $wp_customize->add_control('ademma_email_2', array(
        'label'   => __('Secondary Email', 'ademma-builder-pro'),
        'section' => 'ademma_company_details',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('ademma_address', array(
        'default'           => '116 Odetunde Street, Fagba, Lagos State, Nigeria',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('ademma_address', array(
        'label'   => __('Business Address', 'ademma-builder-pro'),
        'section' => 'ademma_company_details',
        'type'    => 'textarea',
    ));

    $wp_customize->add_setting('ademma_business_hours', array(
        'default'           => 'Monday – Friday: 8:00 AM – 6:00 PM | Saturday: 9:00 AM – 2:00 PM | Sunday: Closed',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('ademma_business_hours', array(
        'label'   => __('Business Hours', 'ademma-builder-pro'),
        'section' => 'ademma_company_details',
        'type'    => 'textarea',
    ));

    $wp_customize->add_setting('ademma_social_facebook', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('ademma_social_facebook', array(
        'label'   => __('Facebook URL', 'ademma-builder-pro'),
        'section' => 'ademma_company_details',
        'type'    => 'url',
    ));

    $wp_customize->add_setting('ademma_social_instagram', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('ademma_social_instagram', array(
        'label'   => __('Instagram URL', 'ademma-builder-pro'),
        'section' => 'ademma_company_details',
        'type'    => 'url',
    ));

    $wp_customize->add_setting('ademma_social_linkedin', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('ademma_social_linkedin', array(
        'label'   => __('LinkedIn URL', 'ademma-builder-pro'),
        'section' => 'ademma_company_details',
        'type'    => 'url',
    ));
}
add_action('customize_register', 'ademma_builder_pro_customize_register');
