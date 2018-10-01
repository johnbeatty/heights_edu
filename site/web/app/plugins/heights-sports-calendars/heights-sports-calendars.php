<?php
/*
Plugin Name:        Heights Sports Calendars
Plugin URI:         https://heights.edu/
Description:        Functions and scripts to grab and parse data from Dan Lively's Google Calendars for single sports posts.
Version:            0.0.1
Author:             George C. Martin
Author URI:         https://heights.edu/

License:            MIT License
License URI:        http://opensource.org/licenses/MIT
*/

add_action( 'wp_enqueue_scripts', 'enqueue_moment' );
add_action( 'wp_enqueue_scripts', 'enqueue_sports_scripts' );

function enqueue_moment() {
    if ( 'sport' === get_post_type() ) {
        if ( wp_script_is( 'moment', 'enqueued' ) ) {
            return;
        } else {
            wp_register_script( 'moment', plugin_dir_url(__FILE__) . '/js/moment.min.js', null, null, false );
            wp_enqueue_script( 'moment' );
        }
    }
}

function enqueue_sports_scripts() {
    if ( 'sport' === get_post_type() ) {
        if ( wp_script_is( 'heights-sports-calendars', 'enqueued' ) ) {
            return;
        } else {
            wp_register_script( 'heights-sports-calendars', plugin_dir_url(__FILE__) . '/js/cal_scripts.min.js', array('jquery', 'moment'), null, false );
            wp_enqueue_script( 'heights-sports-calendars' );
        }
    }
}
