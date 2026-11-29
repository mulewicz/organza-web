<?php

defined( 'ABSPATH' ) || exit;

$html = file_get_contents( get_theme_file_path( organza_session_file() ) );
if ( false === $html ) {
    status_header( 404 );
    return;
}

status_header( 200 );

// The static galleries share their assets with the theme.
echo preg_replace_callback(
    '/\s(href|src)="((?:assets\/|[a-z0-9-]+\.(?:html|css|js)(?=[#"]))[^"]*)"/i',
    function ( $match ) {
        list( $path, $fragment ) = array_pad( explode( '#', $match[2], 2 ), 2, null );

        if ( 'sesje.html' === $path ) {
            $url = home_url( '/sesje' );
        } elseif ( 'index.html' === $path ) {
            $url = home_url( '/' );
        } elseif ( preg_match( '/\Asesja-[a-z0-9-]+\.html\z/', $path ) ) {
            $url = home_url( '/' . $path );
        } elseif ( 'style.css' === $path ) {
            $url = get_stylesheet_uri();
        } else {
            $url = get_theme_file_uri( $path );
        }

        return ' ' . $match[1] . '="' . esc_url( $url . ( null === $fragment ? '' : '#' . $fragment ) ) . '"';
    },
    $html
);
