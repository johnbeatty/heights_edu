<?

if(!class_exists('EventWidget')) {

  $classname = 'event_widget';
  $description = 'A widget for displaying Heights Events';
  $displayname = 'Heights Events Widget';

  class EventWidget extends WP_Widget {

    /**
    * Sets up the widgets name etc
    */
    public function __construct() {
      $widget_ops = array(
        'classname' => 'event_widget',
        'description' => 'A widget for displaying upcoming events.',
      );
      parent::__construct( 'event_widget', 'Heights Event Widget', $widget_ops );
    }

    /**
    * Outputs the content of the widget
    *
    * @param array $args
    * @param array $instance
    */
    public function widget( $args, $instance ) {
        // outputs the content of the widget
        if ( ! isset( $args['widget_id'] ) ) {
            $args['widget_id'] = $this->id;
        }

        $widget_id = 'widget_' . $args['widget_id'];
        $title = get_field('title', $widget_id);
        $events = array();
        $payload = '';
        if (have_rows('events', $widget_id)) :
            if ( $title ) {
                $payload .= sprintf(
                    '<h2>%s</h2><hr />',
                    $title
                );
            }
            while (have_rows('events', $widget_id)) : the_row() ;
                if (get_sub_field('event')) {
                    $event_id = get_sub_field('existing_event');
                    $link = get_the_permalink($event_id);
                    $title = get_sub_field('event_title');
                    $date = get_field('date', $event_id);
                    array_push($events, [$title, $date, $link]);
                } else {
                    $title = get_sub_field('event_title');
                    $date = get_sub_field('event_date');
                    array_push($events, [$title, $date, false]);
                }
            endwhile;
        endif;

        $payload .= '<div class="hs-events-widget">';
        foreach ($events as $event) {
            $payload .= '<div class="hs-events-widget-event">';
            $payload .= sprintf(
                '<span class="widget-event-date">%s</span>: ',
                $event[1]
            );
            if ($event[2]) {
                $payload .= sprintf(
                    '<a href="%s"><span>%s</span></a>',
                    $event[2],
                    $event[0]
                );
            } else {
                $payload .= sprintf(
                    '<span>%s</span>',
                    $event[0]
                );
            }
            $payload .= '</div>';
        }
        $payload .= '</div>';

        echo $payload;
    }

    /**
     * Outputs the options form on admin
     *
     * @param array $instance The widget options
     */
    public function form( $instance ) {
    	// outputs the options form on admin
    }

    /**
     * Processing widget options on save
     *
     * @param array $new_instance The new options
     * @param array $old_instance The previous options
     *
     * @return array
     */
    public function update( $new_instance, $old_instance ) {
    	// processes widget options to be saved
    }

  }

}
