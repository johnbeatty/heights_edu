<?

if(!class_exists('ContactInfoWidget')) {

  class ContactInfoWidget extends WP_Widget {

    /**
    * Sets up the widgets name etc
    */
    public function __construct() {
      $widget_ops = array(
        'classname' => 'contact_info_widget',
        'description' => 'A widget for selecting users to display contact info.',
      );
      parent::__construct( 'contact_info_widget', 'Heights Users Widget', $widget_ops );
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
      $payload = '';

      if ( $title ) {
          $payload .= sprintf(
              '<h2>%s</h2><hr />',
              $title
          );
      }

      if ( have_rows( 'users', $widget_id ) ) :
        $payload .= sprintf(
            '<div class="%s">',
            'content hs-sports-coach-container'
        );
        while ( have_rows( 'users', $widget_id ) ) : the_row();
          $user = get_sub_field('user');
          $payload .= sprintf(
              '<span class="%s">%s</span>',
              'hs-coach-name is-marginless has-text-left',
              get_field( 'title', 'user_' . $user['ID'] )
          );
          $payload .= '<ul>';
          // User Display Name
          $payload .= sprintf(
              '<li><a href="%s"><i class="%s"></i></a>%s</li>',
              get_author_posts_url( $user['ID'] ),
              'fa fa-user',
              $user['display_name']
          );
          // User Phone Number
          $phone = '301.365.0227 ext. ' . get_field('extension', 'user_' . $user['ID'] );
          $payload .= sprintf(
              '<li><a href="tel:%s"><i class="%s"></i></a>%s</li>',
              $phone,
              'fa fa-phone',
              $phone
          );
          // User Email
          $payload .= sprintf(
              '<li><a href="mailto:%s"><i class="%s"></i></a>%s</li>',
              $user['user_email'],
              'fa fa-envelope',
              $user['user_email']
          );
          $payload .= '</ul>';
        endwhile;
        $payload .= '</div>';
      else :
          // do nothing.
      endif;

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
