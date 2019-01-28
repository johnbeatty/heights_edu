<?php

// Functions for grabbing data from custom post types.
// Dependent on Co-Authors Plus and AFC Pro plugins.
if( function_exists('get_coauthors') && function_exists('get_field') ) {

    /**
     * Function for getting authors and relevent data for posts.
     * @return Array
     */
    function hs_get_teachers() {
        global $post;
        $teachers = array();
        foreach( get_coauthors() as $teacher ) {
            $teachers[$teacher->display_name] = [
                'email' => $teacher->user_email,
                'link' => get_author_posts_url($teacher->ID),
            ];
        }
        return $teachers;
    }

    /**
     * Function for echoing element with teachers and email icon.
     * @param String
     * @return String
     */
    function hs_get_teachers_list( $wrap='span' ) {
        $teachers = hs_get_teachers();
        $item = sprintf( '<%s>',  $wrap);
        $format = '<a href="%s">%s</a><a href="%s"><i class="fa fa-envelope"></i></a>';
        $i = 0;
        foreach( $teachers as $name => $data ){
            if( $i > 0 ) {
                $item .= '<br />';
            }
            $mail = 'mailto:' . $data['email'];
            $item .= sprintf($format, $data['link'], $name, $mail);
            $i++;
        }
        return $item;
    }

    /**
     * Function for getting custom fields from course post-type.
     * @return Array
     */
    function hs_get_course_info($postObj = null) {
        if ($postObj == null) {
            global $post;
        } else {
            $post = $postObj;
        }
        if( get_post_type() != 'course' ) {
            return;
        }
        // Get custom field data.
        $semesters = get_field('semesters');
        $number = get_field('course_number');
        $number_s = (string)$number;
        if( $semesters > 1 ) {
            $number_s .= '/';
            $number_s .= $number + 1;
        }
        $abr = get_field('abbreviation');
        $courseId = $abr . ' ' . $number_s;
        $rank = array();
        if( get_field('is_required')) {
            array_push($rank, 'Required');
        }
        if( get_field('is_ap')) {
            array_push($rank, 'College Level');
        }
        if( get_field('is_honors')) {
            array_push($rank, 'Honors');
        }
        $departments = array();
        foreach( wp_get_post_terms( $post->ID, 'department' ) as $term ) {
            array_push( $departments, $term->name );
        }
        $departments_s = '';
        $i = 0;
        foreach( $departments as $department ){
            if( $i > 0 ){
                $departments_s .= ', ';
            }
            $departments_s .= $department;
            $i++;
        };
        $payload = array(
            'semesters' => $semesters,
            'abbreviation' => $abr,
            'id' => $courseId,
            'number' => $number,
            'departments' => $departments,
            'departments_s' => $departments_s,
            'rank' => $rank,
        );
        return $payload;
    }

    /**
     * Function for echoing a <ul> with course information.
     * Takes an array from hs_get_course_info.
     * @param Array $course
     * @param String $ul_class
     * @param String $li_class
     * @param String $span_class
     * @return Array
     */
    function hs_render_course_info( $course, $ul_class='', $li_class='', $span_class='' ) {
        $list = sprintf('<ul class="%s">', $ul_class);
        $item = '<li class="' . $li_class . '"><i class="fa %s"></i><span class="' . $span_class . '">%s</span><span>%s</span></li>';
        $list .= sprintf($item, 'fa-info-circle', 'Course ID:', $course['id']);
        $list .= sprintf($item, 'fa-calendar', 'Semesters:', $course['semesters']);
        $list .= sprintf($item, 'fa-project-diagram', 'Department:', $course['departments_s']);
        if( ! empty($course['rank']) ){
            $i = 0;
            $rank_s = '';
            foreach( $course['rank'] as $rank ) {
                if( $i > 0 ) {
                    $rank_s .= ', ';
                }
                $rank_s .= $rank;
                $i++;
            }
            $list .= sprintf($item, 'fa-check-circle', 'Course Rank:', $rank_s);
        }
        $list .= sprintf($item, 'fa-chalkboard-teacher', 'Teachers:', hs_get_teachers_list() );
        $list .= '</ul>';
        echo $list;
    }
}

// Functions for Courses Browse page.
function hs_render_taxonomy( $tax, $wrap='li' ) {
    $terms = get_terms( array(
        'taxonomy' => $tax,
        'hide_empty' => true,
        'orderby' => 'name',
        'order' => 'ASC',
    ) );
    foreach( $terms as $term ) {
        echo sprintf(
            '<%s id="%s"><a>%s</a></%s>',
            $wrap,
            $term->slug,
            $term->name,
            $wrap
        );
    }
}
