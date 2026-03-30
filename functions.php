<?php

function signup_theme_enqueue() {
    wp_enqueue_style(
        'signup-style',
        get_template_directory_uri() . '/assets/css/signup.css',
        array(),
        '1.0'
    );
}
add_action( 'wp_enqueue_scripts', 'signup_theme_enqueue' );