<?

if(!class_exists('AlertWidget')) {

  class AlertWidget extends WP_Widget {

    /**
    * Sets up the widgets name etc
    */
    public function __construct() {
      $widget_ops = array(
        'classname' => 'alert_widget',
        'description' => 'A widget for displaying a custom alert or announcement in the sidebar.',
      );
      parent::__construct( 'alert_widget', 'Heights Alert Widget', $widget_ops );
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
        $payload = '';
        $payload .= '<div class="card hs-post-card hs-alert-card is-hidden-touch">';
        $payload .= '<div class="card-content">';
        $payload .= '<div class="content">';
        $payload .= sprintf(
            '<h3 class="has-text-white has-text-weight-bold">%s</h3>',
            get_field('header', $widget_id)
        );
        $payload .= sprintf(
            '<p>%s</p>',
            get_field('message', $widget_id)
        );
        $payload .= '</div></div></div>';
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
