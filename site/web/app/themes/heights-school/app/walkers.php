<?
/**
 * Heights Walker Classes
 * Contents:
 *  - Top Level Nav
 *  - Lower Level Nav
 *  - Mobile Nav
 *  - Child/Parent Navigation
 */

/**
 * Lower Level Nav Walker
 */
 class Main_Walker_Nav_Menu extends Walker_Nav_Menu {

     // Class properties to store parent nav item data.
     private $curName = null;
     private $curImg = null;

     function start_el(&$output, $item, $depth=0, $args=array(), $id=0 ) {
         // If is parent, store data in properties.
         if(in_array('menu-item-has-children', $item->classes)) {
             $this->curName = get_the_title( $item->object_id );
             $this->curImg = get_the_post_thumbnail_url( $item->object_id, 'small' );
         }
         // Display the element.
         $output .= sprintf(
             '<li><a href="%s">%s</a>',
             $item->url,
             $item->title
         );
     }

     function end_el(&$output, $item, $depth=0, $args=Array()) {
         $output .= '</li>';
     }

     function start_lvl(&$output, $depth=0, $args=Array()) {
         // For first branch, add container divs with parent data.
         $output .= sprintf(
             '<div class="hs-submenu-container">'
             . '<div class="hs-submenu-item">'
             . '<h3>%s <i class="fa fa-times-circle"></i></h3>'
             . '<hr />'
             . '<div class="hs-submenu-nav-container columns">'
             . '<div class="column is-one-quarter">'
             . '<img src="%s" />'
             . '</div>'
             . '<div class="column">'
             . '<ul class="hs-submenu-nav">',
             $this->curName,
             $this->curImg
         );
     }

     function end_lvl(&$output, $depth=0, $args=Array()) {
         $output .= '</div>'
             . '</div>'
             . '</div>'
             . '</div>';
     }
 }

 /**
  * Mobile Nav Walker
  */
  class Mobile_Walker_Nav_Menu extends Walker_Nav_Menu {

      private $curName = null;
      private $curUrl = null;

      function start_el(&$output, $item, $depth=0, $args=array(), $id=0 ) {
          if(in_array('menu-item-has-children', $item->classes) && ($depth == 0)) {
              // Display the element.
              $output .= sprintf(
                  '<li class="hs-accordion-top"><a class="mobile-nav-item">%s</a><i class="fa fa-angle-down"></i>',
                  $item->title
              );
              $this->curName = $item->title;
              $this->curUrl = $item->url;
          } elseif (! in_array('menu-item-has-children', $item->classes) && ($depth == 0)) {
              $output .= sprintf(
                  '<li><a href="%s" class="mobile-nav-item">%s</a>',
                  $item->url,
                  $item->title
              );
          } else {
              $output .= sprintf(
                  '<li class="hs-accordion-child"><a href="%s">%s</a>',
                  $item->url,
                  $item->title
              );
          }
      }

      function end_el(&$output, $item, $depth=0, $args=Array()) {
          $output .= '</li>';
      }

      function start_lvl(&$output, $depth=0, $args=Array()) {
          // For first branch, add container divs with parent data.
          $output .= '<ul class="hs-accordion-content">';
          $output .= sprintf(
              '<li class="hs-accordion-child"><a href="%s">%s</a>',
              $this->curUrl,
              $this->curName . ' Page'
          );
      }

      function end_lvl(&$output, $depth=0, $args=Array()) {
          $output .= '</ul>';
      }
  }

/**
 * Filter to get branch of nav menu.
 */
    add_filter("wp_nav_menu_objects",'my_wp_nav_menu_objects_start_in',10,2);

  # filter_hook function to react on start_in argument
    function my_wp_nav_menu_objects_start_in( $sorted_menu_items, $args ) {
        if(isset($args->start_in)) {
            $menu_item_parents = array();
            foreach( $sorted_menu_items as $key => $item ) {
                // init menu_item_parents
                if( $item->object_id == (int)$args->start_in ) $menu_item_parents[] = $item->ID;

                if( in_array($item->menu_item_parent, $menu_item_parents) ) {
                    // part of sub-tree: keep!
                    $menu_item_parents[] = $item->ID;
                } else {
                    // not part of sub-tree: away with it!
                    unset($sorted_menu_items[$key]);
                }
            }
            return $sorted_menu_items;
        } else {
            return $sorted_menu_items;
        }
    }

/**
 * Child/Parent Walker
 */

 class Child_Walker_Nav_Menu extends Walker_Nav_Menu {

     function start_el(&$output, $item, $depth=0, $args=array(), $id=0 ) {
         if(in_array('current-menu-item', $item->classes)) {
             // Display the element.
             $output .= sprintf(
                 '<li class="is-active"><a>%s</a>',
                 $item->title
             );
         } else {
             $output .= sprintf(
                 '<li><a href="%s">%s</a>',
                 $item->url,
                 $item->title
             );
         }
     }

     function end_el(&$output, $item, $depth=0, $args=Array()) {
         $output .= '</li>';
     }
 }

 /**
  * A Walker for displaying menu items as cards.
  */
 class Child_Walker_Card_Menu extends Walker_Nav_Menu {

     function start_el(&$output, $item, $depth=0, $args=array(), $id=0 ) {
         $payload = '<div class="column is-3-fullhd is-4-desktop is-4-tablet is-12-mobile hs-menu-card">';
         $payload .= '<a href="%s"><div class="%s" style="background-image: url(%s)"></div></a>';
         $payload .= '<div class="hs-menu-card-info"><a href="%s"><h2 class="is-marginless">%s</h2><hr /></a><p class="%s">%s</p></div>';
         $output .= sprintf(
             $payload,
             $item->url,
             'hs-menu-card-image has-background-cover',
             get_the_post_thumbnail_url( $item->object_id, 'medium' ),
             $item->url,
             $item->title,
             'hs-menu-card-description',
             get_the_excerpt( $item->object_id )
         );
     }

     function end_el(&$output, $item, $depth=0, $args=Array()) {
         $output .= '</div>';
     }
 }

 /**
  * A Walker for displaying menu items as cards.
  */
 class Walker_Top_Menu extends Walker_Nav_Menu {

     function start_el(&$output, $item, $depth=0, $args=array(), $id=0 ) {
         $output .= sprintf(
             '<a class="hs-top-link" href="%s">%s',
             $item->url,
             $item->title
         );
     }

     function end_el(&$output, $item, $depth=0, $args=Array()) {
         $output .= '</a>';
     }
 }
