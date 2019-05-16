<?php

function hs_parse_string( $field, $sep ) {
    if ( ! $field ) {
        return array();
    }
    $phrases = explode($sep, $field);
    $phrases = array_map('trim', $phrases);
    return $phrases;
}

function hs_notify_post_update_email( $post_id ) {

    // Jump out of function if post is revision.
    if ( wp_is_post_revision( $post_id ) || get_post_status( $post_id ) !== 'publish' ) {
        return;
    }

    // Get the post type.
    $postType = get_post_type( $post_id );
    $monitoredTypes = array( 'page', 'course', 'sport', 'club', 'camp' );

    // Jump out of function if we don't care about the post type.
    if ( ! in_array( $postType, $monitoredTypes ) ) {
        return;
    }

    // Global Post Information
    $title = get_the_title( $post_id );
    $url = get_the_permalink( $post_id );
    $time  = get_post_modified_time( 'n.j.y g:ia', null, $post_id, null );
    $last_id = get_post_meta( $post_id, '_edit_last', true );
    $last_user = get_userdata( $last_id )->display_name;

    $subject = sprintf(
        '%s UPDATE: %s at %s.',
        strtoupper($postType),
        $title,
        $time
    );

    $message = "The following %s was updated.\n\n";
    $message .= "%s\n\n";
    $message .= "Please review the changes here: %s.\n";
    $message .= "Update made by: %s.";
    $message = sprintf(
        $message,
        $postType,
        $title,
        $url,
        $last_user
    );


    function hs_send_email_notification( $postType, $subject, $message ) {
        $option = sprintf( "hs_%s_updates", $postType );
        $emails = hs_parse_string( get_option($option), ',' );
        wp_mail( $emails, $subject, $message );
        return;
    }

    hs_send_email_notification( $postType, $subject, $message );
    return;
}

add_action( 'save_post', 'hs_notify_post_update_email' );

// replace WordPress "Howdy."
function replace_howdy( $wp_admin_bar ) {
    $greetings = hs_parse_string( get_option('hs_custom_greetings'), ';' );
    $greetings = empty( $greetings ) ? array('Hello,') : $greetings;
    $my_account=$wp_admin_bar->get_node('my-account');
    // $greetings = array('Salve,', 'χαῖρε,', "Go get 'em,", 'Rise up,', "Don't start any fires,", "You're in the Matrix,");
    $choice = array_rand($greetings);
    $newtitle = str_replace( 'Howdy,', $greetings[$choice] . ',', $my_account->title );
    $wp_admin_bar->add_node( array(
        'id' => 'my-account',
        'title' => $newtitle,
    ) );
}
add_filter( 'admin_bar_menu', 'replace_howdy', 25 );

// Generate Quote for 404 page. Not in use currently.
function hs_get_404_quote() {
    $field = hs_parse_string( get_option('hs_404_quotes'), ';' );
    if (empty($quotes)) {
        return false;
    }
    $quotes = array();
    foreach ($field as $quote) {
        $split = hs_parse_string( $quote, '>' );
        if (empty($split)) {
            continue;
        }
        array_push(
            $quotes,
            array($split[0], $split[1])
        );
    }
    $choice = array_rand($quotes);
    return $quotes[$choice];
}
