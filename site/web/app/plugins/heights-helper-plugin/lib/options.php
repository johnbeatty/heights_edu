<?php

function hhelper_create_plugin_settings_page() {
    // Add the menu item and page
    $page_title = 'Heights Helper Settings';
    $menu_title = 'Heights Helper';
    $capability = 'manage_options';
    $slug = 'hhelper_options';
    $callback = 'hhelper_plugin_settings_page_content';
    $icon = 'dashicons-admin-generic';
    $position = 100;

    add_menu_page( $page_title, $menu_title, $capability, $slug, $callback, $icon, $position );
}

function hhelper_plugin_settings_page_content() { ?>
    <div class="wrap">
        <h2>Heights Helper Settings</h2>
        <form method="post" action="options.php">
            <?php
                settings_fields( 'hhelper_options' );
                do_settings_sections( 'hhelper_options' );
                submit_button();
            ?>
        </form>
    </div> <?
}

add_action( 'admin_init', 'hhelper_setup_sections' );
add_action( 'admin_menu', 'hhelper_create_plugin_settings_page' );
add_action( 'admin_init', 'hhelper_setup_fields' );


function hhelper_setup_sections() {
    add_settings_section( 'hhelper_weather_alert', 'Weather Alert Notification', 'hhelper_section_callback', 'hhelper_options' );
    add_settings_section( 'hhelper_notify_emails', 'Notification Emails', 'hhelper_section_callback', 'hhelper_options' );
    add_settings_section( 'hhelper_enable_courses_api', 'Courses Status API Endpoint', 'hhelper_section_callback', 'hhelper_options' );
    add_settings_section( 'hhelper_bonus_text', 'Bonus Text', 'hhelper_section_callback', 'hhelper_options' );
}

function hhelper_section_callback( $arguments ) {
    switch( $arguments['id'] ){
        case 'hhelper_weather_alert':
            echo 'Display and edit the weather alert that will appear underneath the main nav bar.';
            break;
        case 'hhelper_notify_emails':
            echo 'Specify where to send emails when content is updated on the site.';
            break;
        case 'hhelper_enable_courses_api':
            echo 'Enable the Courses Status API endpoint at /heightshelper/v1/courses';
            break;
        case 'hhelper_bonus_text':
            echo 'Text to be displayed in various places on heights.edu.';
            break;
    }
}

function hhelper_setup_fields() {
    $fields = array(
        array(
            'uid' => 'hs_alert_message',
            'label' => 'Alert Message',
            'section' => 'hhelper_weather_alert',
            'type' => 'textarea',
            'options' => false,
            'placeholder' => 'Write message here...',
            'helper' => '',
            'supplemental' => 'Keep message brief.',
            'default' => ''
        ),
        array(
            'uid' => 'hs_enable_alert',
            'label' => 'Enable Alert',
            'section' => 'hhelper_weather_alert',
            'type' => 'checkbox',
            'options' => false,
            'placeholder' => '',
            'helper' => '',
            'supplemental' => 'Check this box to enable alert message.',
            'default' => ''
        ),
        array(
            'uid' => 'hs_page_updates',
            'label' => 'Pages',
            'section' => 'hhelper_notify_emails',
            'type' => 'text',
            'options' => false,
            'placeholder' => '',
            'helper' => '',
            'supplemental' => 'Use commas to separate multiple email addresses.',
            'default' => ''
        ),
        array(
            'uid' => 'hs_course_updates',
            'label' => 'Courses',
            'section' => 'hhelper_notify_emails',
            'type' => 'text',
            'options' => false,
            'placeholder' => '',
            'helper' => '',
            'supplemental' => 'Use commas to separate multiple email addresses.',
            'default' => ''
        ),
        array(
            'uid' => 'hs_sport_updates',
            'label' => 'Sports',
            'section' => 'hhelper_notify_emails',
            'type' => 'text',
            'options' => false,
            'placeholder' => '',
            'helper' => '',
            'supplemental' => 'Use commas to separate multiple email addresses.',
            'default' => ''
        ),
        array(
            'uid' => 'hs_club_updates',
            'label' => 'Clubs',
            'section' => 'hhelper_notify_emails',
            'type' => 'text',
            'options' => false,
            'placeholder' => '',
            'helper' => '',
            'supplemental' => 'Use commas to separate multiple email addresses.',
            'default' => ''
        ),
        array(
            'uid' => 'hs_camp_updates',
            'label' => 'Camps',
            'section' => 'hhelper_notify_emails',
            'type' => 'text',
            'options' => false,
            'placeholder' => '',
            'helper' => '',
            'supplemental' => 'Use commas to separate multiple email addresses.',
            'default' => ''
        ),
        array(
            'uid' => 'hs_enable_courses_api',
            'label' => 'Enable Courses API Endpoint',
            'section' => 'hhelper_enable_courses_api',
            'type' => 'checkbox',
            'options' => false,
            'placeholder' => '',
            'helper' => '',
            'supplemental' => 'Check this box to enable the endpoint.',
            'default' => ''
        ),
        array(
            'uid' => 'hs_custom_greetings',
            'label' => 'Custom greetings for Admin Bar.',
            'section' => 'hhelper_bonus_text',
            'type' => 'textarea',
            'options' => false,
            'placeholder' => "Hello;What's happening",
            'helper' => '',
            'supplemental' => 'Separate multiple greetings with a semicolon.',
            'default' => ''
        ),
        array(
            'uid' => 'hs_404_quotes',
            'label' => 'Quotes to choose from on 404 pages.',
            'section' => 'hhelper_bonus_text',
            'type' => 'textarea',
            'options' => false,
            'placeholder' => '',
            'helper' => '',
            'supplemental' => 'Separate multiple quotes with a semicolon. NOTE: NOT CURRENTLY IN USE.',
            'default' => ''
        )
    );
    foreach( $fields as $field ){
        add_settings_field( $field['uid'], $field['label'], 'hhelper_field_callback', 'hhelper_options', $field['section'], $field );
        register_setting( 'hhelper_options', $field['uid'] );
    }
}

function hhelper_field_callback( $arguments ) {
    $value = get_option( $arguments['uid'] );
    if( ! $value ){
        $value = $arguments['default'];
    }
    switch( $arguments['type'] ){
        case 'text':
            printf( '<input name="%1$s" id="%1$s" type="%2$s" placeholder="%3$s" value="%4$s" style="width:100%%;max-width:600px;" />', $arguments['uid'], $arguments['type'], $arguments['placeholder'], $value );
            break;
        case 'checkbox':
            printf( '<input name="%1$s" id="%1$s" type="%2$s" placeholder="%3$s" value="1" ', $arguments['uid'], $arguments['type'], $arguments['placeholder'], $value );
            checked(1, $value, true);
            echo '/>';
            break;
        case 'textarea':
            printf( '<textarea name="%1$s" id="%1$s" placeholder="%2$s" rows="5" cols="50">%3$s</textarea>', $arguments['uid'], $arguments['placeholder'], $value );
            break;
    }
    if( $helper = $arguments['helper'] ){
        printf( '<span class="helper"> %s</span>', $helper ); // Show it
    }
    if( $supplemental = $arguments['supplemental'] ){
        printf( '<p class="description">%s</p>', $supplemental ); // Show it
    }
}
