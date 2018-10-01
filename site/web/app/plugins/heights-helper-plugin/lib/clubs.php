<?php

// Functions for grabbing data from custom post types.
// Dependent on Co-Authors Plus and AFC Pro plugins.
if( function_exists('get_coauthors') && function_exists('get_field') && function_exists('hs_get_teachers_list') ) {

    /**
     * Function for getting custom fields from course post-type.
     * @return Array
     */
    function hs_get_club_info() {
        global $post;
        if( get_post_type() != 'club' ) {
            return;
        }
        // Get custom field data.
        $grades = get_field('grade_range');
        $times = '';
        $location = get_field('location');
        $seasons = get_field('seasons') ? get_field('seasons') : false;
        $info = get_field('additional_information');

        if( $grades['lowest_grade'] == $grades['highest_grade'] || $grades['highest_grade'] < $grades['lowest_grade']){
            $grades = $grades['highest_grade'];
        } else {
            $grades = sprintf(
                '%s-%s',
                $grades['lowest_grade'],
                $grades['highest_grade']
            );
        }

        while(have_rows('meeting_times')) : the_row();
            $times .= '<span>' . get_sub_field('day');
            $times .= 's at ' . get_sub_field('time') . '</span><br />';
        endwhile;
        $payload = array(
            'grades' => $grades,
            'times' => $times,
            'location' => $location,
            'seasons' => $seasons,
            'info' => $info,
        );
        return $payload;
    }

    /**
     * Function for echoing a <ul> with club information.
     * Takes an array from hs_get_club_info.
     * @param Array $course
     * @param String $ul_class
     * @param String $li_class
     * @param String $span_class
     * @return Array
     */
    function hs_render_club_info( $club, $ul_class='', $li_class='', $span_class='' ) {
        $list = sprintf('<ul class="%s">', $ul_class);
        $item = '<li class="' . $li_class . '"><i class="fa %s"></i><span class="' . $span_class . '">%s</span><span>%s</span></li>';
        $list .= sprintf($item, 'fa-user-graduate', 'Grade level:', $club['grades']);
        $list .= sprintf($item, 'fa-clock', 'Meeting Times:', $club['times']);
        $list .= sprintf($item, 'fa-map-marker-alt', 'Location:', $club['location']);
        if( $club['seasons'] ) {
            $list .= sprintf($item, 'fa-calendar', 'Seasons:', $club['seasons']);
        }
        if( $club['info'] ) {
            $list .= sprintf($item, 'fa-exclamation-circle', 'Notice:', $club['info']);
        }
        $list .= sprintf($item, 'fa-chalkboard-teacher', 'Advisors:', hs_get_teachers_list() );
        $list .= '</ul>';
        echo $list;
    }
}
