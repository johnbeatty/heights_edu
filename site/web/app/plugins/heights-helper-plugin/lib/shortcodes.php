<?php

function hs_hsbtn_shortcode( $atts ) {
    $atrs = shortcode_atts( array(
        'url' => '#',
        'text' => 'Click Here',
        'size' => 'normal',
        'style' => '1'
    ), $atts );
    $btnclass = 'button ';
    switch (esc_attr($atrs['style'])) {
        case '1':
            $btnclass .= 'is-primary is-outlined is-hs-font-alt is-italic ';
            break;
        case '2':
            $btnclass .= 'is-primary is-outlined is-hs-font-alt is-italic is-inverted ';
            break;
        default:
            $btnclass .= 'is-primary is-hs-font-alt is-italic ';
            break;
    }
    switch (esc_attr($atrs['size'])) {
        case 'small':
            $btnclass .= 'is-small ';
            break;
        case 'medium':
            $btnclass .= 'is-medium ';
            break;
        case 'large':
            $btnclass .= 'is-large ';
            break;
        default:
            $btnclass .= 'is-normal ';
            break;
    }
    return sprintf(
        '<a class="%s" href="%s">%s</a>',
        $btnclass,
        esc_attr($atrs['url']),
        esc_attr($atrs['text'])
    );
}

add_shortcode( 'hsbtn', 'hs_hsbtn_shortcode' );
