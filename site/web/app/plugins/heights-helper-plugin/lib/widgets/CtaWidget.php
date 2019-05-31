<?

if(!class_exists('CtaWidget')) {

  class CtaWidget extends WP_Widget {

    /**
    * Sets up the widgets name etc
    */
    public function __construct() {
      $widget_ops = array(
        'classname' => 'cta_widget',
        'description' => 'A widget for displaying a call to action with a background image.',
      );
      parent::__construct( 'cta_widget', 'Heights CTA Widget', $widget_ops );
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
        $button = sprintf(
            '<a href="%s" class="button is=primary is-inverted is-outlined">%s</a>',
            get_field('button_link', $widget_id),
            get_field('button_text', $widget_id)
        );
        $payload = '';
        $payload .= sprintf(
            '<div style="%s" class="%s"><div><h2 class="%s">%s</h2><p>%s</p>%s</div></div>',
            sprintf(
                'background-image: url(%s);',
                wp_get_attachment_image_src( get_field('background_image', $widget_id), '600' )[0]
            ),
            'hs-cta-container has-background-cover',
            'is-hs-font-alt is-italic',
            get_field('title', $widget_id),
            get_field('message', $widget_id),
            $button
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
