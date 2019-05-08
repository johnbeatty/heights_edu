<?php

$coursesApiEnabled = get_option('hs_enable_courses_api');

if ($coursesApiEnabled) {
    add_action( 'rest_api_init', function() {
        register_rest_route( 'heightshelper/v1', '/courses', array(
            'methods' => 'GET',
            'callback' => 'hs_get_course_revisions',
        ));
    });
}

function hs_get_course_revisions() {
    $args = array(
        'post_type' => 'course',
        'posts_per_page' => -1
    );
    $query = new WP_Query( $args );
    $courses = array();
    if ( $query->have_posts() ) {
      while ( $query->have_posts() ) {
        $query->the_post();
        $id = get_the_ID();
        $content = get_field('description');
        if ( strlen($content) < 20 ) {
            $teachers = hs_get_teachers();
            $teacherEmails = array();
            foreach ($teachers as $teacher) {
                array_push( $teacherEmails, $teacher['email'] );
            }
            $title = get_the_title();
            $lastModified = get_the_modified_date();
            $course = array(
                'id' => $id,
                'teachers' => implode(' ', $teacherEmails),
                'title' => $title,
                'modified' => $lastModified,
                'content' => $content
            );
            array_push( $courses, $course );
        }
      }
    }
    $payload = wp_json_encode( $courses );
    return $payload;
}

?>
