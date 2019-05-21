<?php

/**
 * Register custom widgets and deregister default widgets only if
 * Advanced Custom Fields is activated.
 */
if( function_exists('get_field') ) {

    require_once dirname( __FILE__ ) . '/widgets/AlertWidget.php';
    require_once dirname( __FILE__ ) . '/widgets/ContactInfoWidget.php';
    require_once dirname( __FILE__ ) . '/widgets/ButtonWidget.php';
    require_once dirname( __FILE__ ) . '/widgets/CtaWidget.php';
    require_once dirname( __FILE__ ) . '/widgets/EventWidget.php';
    require_once dirname( __FILE__ ) . '/widgets/RecentPostsWidget.php';

    /**
     * Register Heights Widgets.
     */
    function register_heights_widgets()
    {
      register_widget( 'AlertWidget' );
      register_widget( 'ContactInfoWidget' );
      register_widget( 'ButtonWidget' );
      register_widget( 'CtaWidget' );
      register_widget( 'EventWidget' );
      register_widget( 'RecentPostsWidget' );
    }
    add_action( 'widgets_init', 'register_heights_widgets' );

    /**
     * Deregister default widgets.
     */
     function unregister_default_wp_widgets() {
        unregister_widget('WP_Widget_Pages');
        unregister_widget('WP_Widget_Calendar');
        unregister_widget('WP_Widget_Links');
        unregister_widget('WP_Widget_Meta');
        unregister_widget('WP_Widget_Archives');
        unregister_widget('WP_Widget_Search');
        unregister_widget('WP_Widget_Recent_Posts');
        unregister_widget('WP_Widget_Categories');
        unregister_widget('WP_Widget_Recent_Comments');
        unregister_widget('WP_Widget_RSS');
        unregister_widget('WP_Widget_Tag_Cloud');
        unregister_widget('WP_Widget_Media_Audio');
        unregister_widget('WP_Widget_Media_Image');
        }
     add_action( 'widgets_init', 'unregister_default_wp_widgets' );

}
