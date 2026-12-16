<?php
function custom_theme_setup()
{
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
}
add_action('after_setup_theme', 'custom_theme_setup');

function my_theme_enqueue_styles() {
    wp_enqueue_style(
        'google-fonts',
        'https://fonts.googleapis.com/css2?family=Zen+Maru+Gothic:wght@400;500;700&display=swap',
        array(),
        null
    );
 
    wp_enqueue_style(
        'reset-css',
        get_template_directory_uri() . '/reset.css',
        array(),
        null
    );
 
    wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css"',
        array(),
        '7.3.1'
    );
 
    wp_enqueue_style(
        'my-theme-style',
        get_stylesheet_uri(),
        array('google-fonts', 'reset-css', 'font-awesome'),
        null
    );
}
add_action('wp_enqueue_scripts', 'my_theme_enqueue_styles');

function my_theme_enqueue_scripts() {
    wp_enqueue_script(
        'hamburger',
        get_template_directory_uri() . '/hamburger.js',
        array(),
        null,
        true
    );
}
add_action('wp_enqueue_scripts', 'my_theme_enqueue_scripts');
?>