<?php

// Functions for grabbing data from custom Camp post types.
// Dependent on Co-Authors Plus and AFC Pro plugins.
if( function_exists('get_coauthors') && function_exists('get_field') ) {

    /**
     * Function for getting custom fields from camps post-type.
     * @return Array
     */
     function hs_get_camp_info() {
         global $post;
         if( get_post_type() != 'camp' ) {
             return;
         }
         // Get custom field data.
         $id = get_the_ID();
         $title = get_the_title();
         $link = get_the_permalink();
         $notes = get_field('notes');
         $rangeType = get_field('range_type');
         if( $rangeType == 'age'){
             $rstart = get_field('age_range')['start_age'];
             $rend = get_field('age_range')['end_age'];
         } elseif ( $rangeType == 'grade' ) {
             $rstart = get_field('grade_range')['start_grade'];
             $rend = get_field('grade_range')['end_grade'];
         }
         $packages = array();
         if( have_rows('packages') ):
             while( have_rows('packages') ) : the_row();
                 array_push( $packages, array(get_sub_field('price'), get_sub_field('description')));
             endwhile;
         endif;
         usort($packages, function ($a, $b){
             return $a[0] - $b[0];
         });
         $img = wp_get_attachment_url(get_post_thumbnail_id($id));
         $weeks = array();
         if( have_rows('weeks') ):
             while( have_rows('weeks') ) : the_row();
                 array_push($weeks, get_sub_field('week'));
             endwhile;
         endif;
         $time = get_field('camp_times');
         $timeStr = $time['start_time'] . '-' . $time['end_time'];
         $payload = array(
             'id' => $id,
             'title' => $title,
             'url' => $link,
             'notes' => $notes,
             'range_type' => $rangeType,
             'range' => array($rstart, $rend),
             'packages' => $packages,
             'img' => $img,
             'weeks' => $weeks,
             'time' => $timeStr
         );
         return $payload;
     }

     /**
      * Function for echoing a <ul> with camp information.
      * Takes an array from hs_get_camp_info.
      * @param Array $course
      * @param String $ul_class
      * @param String $li_class
      * @param String $span_class
      * @return Array
      */
     function hs_render_camp_info( $camp, $ul_class='', $li_class='', $span_class='' ) {
         $list = sprintf('<ul class="%s">', $ul_class);
         $item = '<li class="' . $li_class . '"><i class="fa %s"></i><span class="' . $span_class . '">%s</span><span>%s</span></li>';
         $weekStr = '';
         foreach( $camp['weeks'] as $week ) {
             $weekStr .= date( 'M. j, Y', strtotime($week));
             $weekStr .= '<br />';
         }
         $list .= sprintf($item, 'fa-calendar', 'Weeks:', $weekStr);
         $list .= sprintf($item, 'fa-clock', 'Time:', $camp['time']);
         if ($camp['notes']) {
             $list .= sprintf($item, 'fa-info-circle', 'Note:', $camp['notes']);
         }
         $pkgStr = '';
         foreach( $camp['packages'] as $pkg ){
             $pkgStr .= '$' . $pkg[0] . ' ' . $pkg[1] . '<br />';
         }
         $list .= sprintf($item, 'fa-shopping-cart', 'Cost:', $pkgStr);
         $rangeType = ( $camp['range_type'] == 'age' ? 'Ages:' : 'Grades:' );
         $list .= sprintf($item, 'fa-user-graduate', $rangeType, $camp['range'][0] . '-' . $camp['range'][1]);
         $list .= sprintf($item, 'fa-chalkboard-teacher', 'Staff:', hs_get_teachers_list() );
         $list .= '</ul>';
         echo $list;
     }
}
