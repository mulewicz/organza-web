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

function organza_session_file() {
    global $wp;

    $request = trim( $wp->request ?? '', '/' );
    if ( 'sesje' === $request || 'sesje.html' === $request ) {
        return 'sesje.html';
    }

    if ( preg_match( '/\Asesja-[a-z0-9-]+\.html\z/', $request )
        && is_file( get_theme_file_path( $request ) ) ) {
        return $request;
    }

    return '';
}

add_action( 'template_redirect', function () {
    global $wp;

    if ( 'sesje.html' === trim( $wp->request ?? '', '/' ) ) {
        wp_safe_redirect( home_url( '/sesje' ), 301 );
        exit;
    }
}, 1 );

add_filter( 'redirect_canonical', function ( $redirect ) {
    return organza_session_file() ? false : $redirect;
} );

add_filter( 'template_include', function ( $template ) {
    $session_file = organza_session_file();
    if ( $session_file && is_readable( get_theme_file_path( $session_file ) ) ) {
        return __DIR__ . '/session-gallery.php';
    }

    return $template;
} );
