<?php

function organza_enqueue_assets() {
    wp_enqueue_style(
        'organza-style',
        get_stylesheet_uri(),
        array(),
        (string) filemtime( get_stylesheet_directory() . '/style.css' )
    );

    wp_enqueue_script(
        'organza-script',
        get_template_directory_uri() . '/script.js',
        array(),
        (string) filemtime( get_template_directory() . '/script.js' ),
        true
    );
}

add_action( 'wp_enqueue_scripts', 'organza_enqueue_assets' );
