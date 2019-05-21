<?

if(!class_exists('RecentPostsWidget')) {

  $classname = 'recent_posts_widget';
  $description = 'A widget for displaying recent posts.';
  $displayname = 'Heights Recent Posts';

  class RecentPostsWidget extends WP_Widget {

    /**
    * Sets up the widgets name etc
    */
    public function __construct() {
      $widget_ops = array(
        'classname' => 'recent_posts_widget',
        'description' => 'A widget for displaying recent posts.',
      );
      parent::__construct( 'recent_posts_widget', 'Heights Recent Posts', $widget_ops );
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
        $numPosts = get_field('num_posts', $widget_id);
        $queryArgs = array(
            'post_type' => 'post',
            'posts_per_page' => $numPosts
        );
        $query = new WP_Query( $queryArgs );
        $payload = '<div class="hs-widget-posts">';
        $payload .= sprintf(
            '<h2>%s</h2>',
            $title
        );
        $payload .= '<ul class="hs-widget-posts-list">';
        if ( $query->have_posts() ) {
            while ( $query->have_posts() ) {
                $query->the_post();
                $date = get_the_date( 'F j, Y' );
                $title = get_the_title();
                $url = get_the_permalink();
                $payload .= '<li class="hs-widget-post">';
                $payload .= sprintf(
                    '<span>%s</span><a href="%s">%s</a>',
                    $date,
                    $url,
                    $title
                );
                $payload .= '</li>';
            }
        }
        $payload .= '</ul></div>';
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
