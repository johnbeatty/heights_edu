<?php

if( function_exists('get_coauthors') ) {
    /**
     * Function for getting courses, clubs, and sports for coauthor.
     * @param Object
     *   WP_User object.
     * @return Array
     */
    function hs_get_coauthor_cpts ($author) {
        $courses = array();
        $clubs = array();
        $sports = array();
        $query_args = array(
            'post_type' => array( 'course', 'club', 'sport' ),
            'orderby' => 'title',
            'order' => 'ASC',
            'tax_query' => array(
                array(
                    'taxonomy' => 'author',
                    'field' => 'slug',
                    'terms' => 'cap-' . $author->user_login,
                ),
            ),
        );
        $query = new WP_Query( $query_args );
        if ( $query->have_posts() ) {
            while ( $query->have_posts() ) {
                $query->the_post();
                $title = get_the_title();
                $perma = get_permalink();
                switch (get_post_type()) {
                    case 'course':
                        $courses[$title] = $perma;
                        break;
                    case 'club':
                        $clubs[$title] = $perma;
                        break;
                    case 'sport':
                        $sports[$title] = $perma;
                        break;
                    default:
                        break;
                }
            }
            wp_reset_postdata();
            return array(
                'courses' => $courses,
                'clubs' => $clubs,
                'sports' => $sports,
            );
        } else {
            return false;
        }
    }
}
