<?php

function tailwind_assets() {

    wp_enqueue_style(
        'tailwind-style',
        get_template_directory_uri() . '/assets/css/styles.css'
    );

    // Enqueue both scripts everywhere; each script early-exits when not on its target page.
    wp_enqueue_script(
        'homepage-js',
        get_template_directory_uri() . '/assets/js/homepage.js',
        [],
        null,
        true
    );

    wp_enqueue_script(
        'dogs-js',
        get_template_directory_uri() . '/assets/js/dogs.js',
        [],
        null,
        true
    );

}

add_action('wp_enqueue_scripts', 'tailwind_assets');


function theme_setup() {
    register_nav_menus([
        'primary_menu' => 'Primary Menu'
    ]);

     add_theme_support('custom-logo', [
        'height'      => 80,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true
    ]);
}

add_action('after_setup_theme', 'theme_setup');

if( function_exists('acf_add_options_page') ) {

    acf_add_options_page([
        'page_title' => 'Theme Settings',
        'menu_title' => 'Theme Settings',
        'menu_slug'  => 'theme-settings',
        'capability' => 'edit_posts',
        'redirect'   => false
    ]);

}

if ( function_exists('acf_add_options_page') ) {
    acf_add_options_page([
        'page_title' => 'Dog Data',
        'menu_title' => 'Dog Data',
        'menu_slug'  => 'dog-data',
        'capability' => 'edit_posts',
        'redirect'   => false,
    ]);
}