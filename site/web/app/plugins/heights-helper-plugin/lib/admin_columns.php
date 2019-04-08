<?php

if( function_exists('get_field') ) {
    // Courses admin columns
    add_filter( 'manage_course_posts_columns', 'hs_filter_course_columns');
    add_action( 'manage_course_posts_custom_column', 'hs_course_column', 10, 2 );
    add_filter( 'manage_edit-course_sortable_columns', 'hs_course_sortable_columns' );
    add_action( 'pre_get_posts', 'hs_posts_orderby' );

    function hs_filter_course_columns( $columns ) {
        $columns = array(
            'cb' => $columns['cb'],
            'title' => __( 'Title' ),
            'courseid' => __( 'Course ID', 'heights' ),
            'author' => __( 'Teachers' )
        );
        return $columns;
    }

    function hs_course_column( $column, $post_id ) {
        if( 'courseid' === $column ){
            echo sprintf(
                '%s %s',
                get_field('abbreviation', $post_id),
                get_field('course_number', $post_id)
            );
        }
    }

    function hs_course_sortable_columns( $columns ) {
        $columns['courseid'] = 'course_id_sort';
        return $columns;
    }

    function hs_posts_orderby( $query ) {
        if( ! is_admin() || ! $query->is_main_query() ) {
            return;
        }
        if( 'course_id_sort' === $query->get( 'orderby' ) ) {
            $order = $query->get( 'order' );
            $query->set( 'meta_query', array(
                'relation' => 'AND',
                'abbreviation' => array(
                    'key' => 'abbreviation',
                    'type' => 'CHAR'
                    ),
                'coursenum' => array(
                    'key' => 'course_number',
                    'type' => 'NUMERIC'
                    )
                )
            );
            $query->set( 'orderby', array(
                'abbreviation' => $order,
                'coursenum' => 'ASC',
                )
            );
        }
    }
}
