<?php
if (!defined('ABSPATH')) {
    exit;
}

require get_template_directory() . '/inc/customizer.php';

function ademma_builder_pro_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array(
        'height'      => 120,
        'width'       => 240,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
    add_theme_support('responsive-embeds');
    add_theme_support('editor-styles');
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'ademma-builder-pro'),
    ));
}
add_action('after_setup_theme', 'ademma_builder_pro_setup');

function ademma_builder_pro_scripts() {
    wp_enqueue_style('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css', array(), '5.3.3');
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css', array(), '6.5.2');
    wp_enqueue_style('aos', 'https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css', array(), '2.3.4');
    wp_enqueue_style('ademma-builder-pro-main', get_template_directory_uri() . '/assets/css/main.css', array('bootstrap', 'font-awesome', 'aos'), '1.0.0');
    wp_enqueue_script('bootstrap-bundle', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', array(), '5.3.3', true);
    wp_enqueue_script('aos', 'https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js', array(), '2.3.4', true);
    wp_enqueue_script('ademma-builder-pro-main', get_template_directory_uri() . '/assets/js/main.js', array('aos'), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'ademma_builder_pro_scripts');

function ademma_builder_pro_widgets_init() {
    register_sidebar(array(
        'name'          => __('Primary Sidebar', 'ademma-builder-pro'),
        'id'            => 'sidebar-1',
        'before_widget' => '<section class="widget">',
        'after_widget'  => '</section>',
        'before_title'  => '<h5 class="widget-title">',
        'after_title'   => '</h5>',
    ));
}
add_action('widgets_init', 'ademma_builder_pro_widgets_init');

function ademma_builder_pro_excerpt_length($length) {
    return 24;
}
add_filter('excerpt_length', 'ademma_builder_pro_excerpt_length', 999);

function ademma_builder_pro_body_classes($classes) {
    $classes[] = 'ademma-theme';
    return $classes;
}
add_filter('body_class', 'ademma_builder_pro_body_classes');

function ademma_builder_pro_customizer_css() {
    $hero_bg = get_theme_mod('ademma_hero_background', 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1600&q=80');
    echo '<style type="text/css">.hero-section{background-image:linear-gradient(110deg, rgba(13,43,82,.92), rgba(13,43,82,.72)), url(' . esc_url($hero_bg) . ');}</style>';
}
add_action('wp_head', 'ademma_builder_pro_customizer_css');
