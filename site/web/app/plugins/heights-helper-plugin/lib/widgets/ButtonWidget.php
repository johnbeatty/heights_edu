<?

if(!class_exists('ButtonWidget')) {

  class ButtonWidget extends WP_Widget {

    /**
    * Sets up the widgets name etc
    */
    public function __construct() {
      $widget_ops = array(
        'classname' => 'button_widget',
        'description' => 'A widget for creating a custom Heights button.',
      );
      parent::__construct( 'button_widget', 'Heights Button Widget', $widget_ops );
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
        $classes = 'hs-button is-inverted is-full-width';
        $payload = sprintf(
            '<a href="%s" class="button %s">%s</a>',
            get_field('button_link', $widget_id),
            $classes,
            get_field('button_text', $widget_id)
        );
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
