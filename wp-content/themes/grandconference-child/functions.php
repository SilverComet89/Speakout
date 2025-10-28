<?php
/**
 * Child theme functions for Speakout customisation of grandconference
 */
add_action('admin_enqueue_scripts',	function () {
  wp_enqueue_style( 
    'speakout-style', 
    get_stylesheet_uri(),
    array( 'thickbox' ), 
    wp_get_theme()->get('Version') 
  );
});

/* add_action('wp_enqueue_scripts', function () {
  wp_enqueue_style( 
    'speakout-style', 
    get_stylesheet_uri(),
    array( 'grandconference-screen' ), 
    wp_get_theme()->get('Version') 
  );
}); */

/*
add_action('plugins_loaded', function(){
  register_post_meta(
    'speaker',
    '_speaker_video_main',
    [
      'type' => 'string',
      'single' => true,
    ]
  );
});

add_action('add_meta_boxes', function(){
  $screens = ['speaker'];
  foreach ($screens as $screen) {
    add_meta_box(
      'spkout_mbox_spkr_video_main', // id
      'Video', // box title
    );
  }
});
add_filter('post_type_speaker', function($labels) {
  $labels->
});
*/

function spkout_speaker_grid_func($atts, $content = null) {
  //override theme speaker grid
	//extract short code attr
	extract(shortcode_atts(array(
		'size' => 'one',
		'slug' => '',
		'title' => '',
		'items' => 10,
		'speakercat' => '',
		'speakertopic' => '',
    'featured' => 0,
		'columns' => 5,
		'effect' => '',
		'custom_css' => '',
		'margin_top' => 0,
		'margin_right' => 0,
		'margin_bottom' => 0,
		'margin_left' => 0,
		'builder_id' => '',
	), $atts));
	
	if(!is_numeric($items))
	{
		$items = 10;
	}
	$all_items = $items;
	
	if(!is_numeric($columns))
	{
		$columns = 5;
	}
	
	$sec_id = '';
	if(!empty($slug))
	{
		$sec_id = 'id="'.esc_attr($slug).'"';
	}
	
	$return_html = '<div '.$sec_id.' class="ppb_speaker_grid '.$size.' nopadding ';
	
	$return_html.= '" ';
	
	if(!empty($margin_top))
	{
		$custom_css.= 'margin-top:'.esc_attr($margin_top).'px;';
	}
	if(!empty($margin_right))
	{
		$custom_css.= 'margin-right:'.esc_attr($margin_right).'px;';
	}
	if(!empty($margin_bottom))
	{
		$custom_css.= 'margin-bottom:'.esc_attr($margin_bottom).'px;';
	}
	if(!empty($margin_left))
	{
		$custom_css.= 'margin-left:'.esc_attr($margin_left).'px;';
	}
	
	if(!empty($custom_css))
	{
		$return_html.= 'style="'.esc_attr(rawurldecode($custom_css)).'" ';
	}
	
	$return_html.= '>';
	
	//Set begin wrapper div for live builder
	$return_html.= grandconference_live_builder_begin_wrapper($builder_id);
	
	$return_html.='<div class="page_content_wrapper page_main_content sidebar_content full_width fixed_column">';
	
	//Get portfolio items
	$args = array(
	    'numberposts' => $items,
	    'post_type' => array('speaker'),
	    'suppress_filters' => false,
	    'orderby' => 'menu_order',
	    'order' => 'ASC',
	);
	
	if(!empty($speakercat))
	{
		$args['speakercat'] = $speakercat;
	}
	if(!empty($speakertopic))
	{
		$args['speakertopic'] = $speakertopic;
	}
	if($featured == 1)
	{
		$args['meta_key'] = 'featured';
		$args['meta_value'] = 1;
	}
	
	
	$portfolios_arr = get_posts($args);
	
	$custom_id = time().rand();
	$column_class = '';
	$image_size = 'grandconference-gallery-list';
	$header_tag = 'h4';
	
	switch($columns)
	{
		case 2:
			$column_class = 'one_half_bg';
			$image_size = 'grandconference-blog';
			$header_tag = 'h3';
		break;
		
		case 3:
			$column_class = 'one_third_bg';
			$image_size = 'grandconference-blog';
		break;
		
		case 4:
			$column_class = 'one_fourth_bg';
		break;
		
		case 5:
			$column_class = 'one_fifth_bg';
		break;
	}
	
	if(!empty($portfolios_arr) && is_array($portfolios_arr))
	{
		$return_html.= '<div id="'.$custom_id.'" data-columns="'.esc_attr($columns).'">';
	
		foreach($portfolios_arr as $key => $portfolio)
		{
			$image_url = '';
			$portfolio_ID = $portfolio->ID;
					
			if(has_post_thumbnail($portfolio_ID, 'original'))
			{
			    $image_id = get_post_thumbnail_id($portfolio_ID);
			    $image_url = wp_get_attachment_image_src($image_id, 'original', true);
			    
			    $small_image_url = wp_get_attachment_image_src($image_id, $image_size, true);
			}
			
			$permalink_url = get_permalink($portfolio_ID);
			
			if(!empty($image_url[0]))
			{
				//Begin display HTML
				$return_html.= '<div class="element grid '.esc_attr($column_class).'">';
				$return_html.= '<a class="speaker_grid_link" href="'.esc_url($permalink_url).'">';
				$return_html.= '<img src="'.esc_url($small_image_url[0]).'" alt="'.esc_attr($portfolio->post_title).'" class="'.esc_attr($effect).'"/>';
				$return_html.= '<div class="speaker_info_wrapper">';
				$return_html.= '<'.esc_attr($header_tag).'>'.get_the_title($portfolio_ID).'</'.esc_attr($header_tag).'>';
				
        $speaker_desciption = get_post_meta($portfolio_ID, 'speaker_desciption', true);
				if(!empty($speaker_desciption))
				{

					$return_html.= '<div class="speaker_desc">'.esc_attr($speaker_desciption).'</div>';

				} else {

          $speaker_tagline = get_post_meta($portfolio_ID, 'speaker_tag_line', true);
          if(!empty($speaker_tagline))
          {
            $return_html.= '<div class="speaker_desc">'.esc_attr($speaker_tagline).'</div>';
          }
          
        }
				
				$return_html.= '</div>';
				$return_html.= '</a>';

				$return_html.= '</div>';
				
				if(($key+1)%$columns == 0)
				{
					$return_html.= '<br class="clear"/>';
				}
			}
		}
		
		$return_html.= '</div>';
	}
	else
	{
		$return_html.= '<div class="search_noresult"><span class="ti-info-alt"></span>'.esc_html_e("We haven't found any speaker that matches your criteria", 'grandconference-custom-post').'</div>';
	}
	
	//$return_html.= '<div>speakout version</div>';
	$return_html.= '</div>';
	
	//Set end wrapper div for live builder
	$return_html.= grandconference_live_builder_end_wrapper($builder_id);
	
	$return_html.= '</div>';
	
	return $return_html;
}

add_action('init', function() { 
  // add topics
  $labels = [
    'name' => _x('Topics', 'taxonomy general name'),
    'singular_name' => _x('Topic', 'taxonomy singular name'),
    'search_items' => __('Search Topics'),
    'all_items' => __('All Topics'),
    'edit_item' => __('Edit Topic'),
    'update_item' => __('Update Topic'),
    'add_new_item' => __('Add New Topic'),
    'new_item_name' => __('New Topic'),
    'menu_name' => __('Topics'),
  ];
  register_taxonomy(
    'speakertopic', // slug
    'speaker', // cpt
    [
      'labels' => $labels,
      'rewrite' => ['slug' => 'speaker-topic'],
      'hierarchical' => false,
      'meta_box_cb' => 'post_categories_meta_box', // category not tag admin interface
      'show_in_rest' => true,
    ]
  );
  
  //override speaker grid
  remove_shortcode('ppb_speaker_grid');
  add_shortcode('ppb_speaker_grid', 'spkout_speaker_grid_func'); 
});
// mitigate collateral damage of using checkbox interface 
add_filter('post_edit_category_parent_dropdown_args', function($args) { // suppress parent choice for topics
  if ('speakertopic' == $args['taxonomy']) {
    $args['echo'] = false;
  }
  return $args;
});

add_action('admin_init', function() { // recast topic ids from strings to integers
  $nonhierchks = ['speakertopic'];
  foreach ($nonhierchks as $tax) {
    if (isset($_POST['tax_input'][$tax]) && is_array($_POST['tax_input'][$tax])) {
      $terms = $_POST['tax_input'][$tax];
      $new_terms = array_map('intval', $terms);
      $_POST['tax_input'][$tax] = $new_terms;
    }
  }
});

add_action('admin_init', function() { // recast topic ids from strings to integers
  $nonhierchks = ['speakertopic'];
  foreach ($nonhierchks as $tax) {
    if (isset($_POST['tax_input'][$tax]) && is_array($_POST['tax_input'][$tax])) {
      $terms = $_POST['tax_input'][$tax];
      $new_terms = array_map('intval', $terms);
      $_POST['tax_input'][$tax] = $new_terms;
    }
  }
});

add_filter('enter_title_here', function($title) {
  $screen = get_current_screen();
  if ('speaker' == $screen->post_type) {
    $title = 'Enter full speaker name';
  }
  return $title;
});

// Adding a copyright text shortcode
add_shortcode( 'copyright_text', function ( $atts, $content = null ) {
  $default_atts = [
    "year_from" => ''
  ];
  $params = shortcode_atts( $default_atts, $atts );
  $html = '<div class="copyright">Copyright &copy; ';
  if ( ! empty( $params['year_from'] ) ) {
    $html .= $params['year_from'] . ' - ';
  }
  $html .= date( 'Y' ) . ' ';
  if ( ! empty( get_bloginfo( 'name' ) ) ) {
    $html .= '<span class = "site-title">' . get_bloginfo( 'name' ) . '</span>' . ' ';
  }
  if ( ! empty( $content ) ) {
    $html .= '<span class="content-after">' . esc_html( $content ) . '</span>';
  }
  $html .= ' - Site by <a href="https://koder.co.uk">Koder</a></div>';
  return $html;
}); 

add_shortcode('speaker_categories', function ( $atts, $content = null) {
  $html = '<ul class="speaker-catgories">';

  $terms = get_terms([
    'taxonomy' => 'speakercat',
    'hide_empty' => true
  ]);
  foreach ($terms as $term) {
    $html .= '<li><a href="' . get_term_link($term) . '">' . $term->name /*print_r($term, true) */ . "</a></li>\n";
  }

  $html .= '</ul>';
  return $html;
});

add_shortcode('speaker_topics', function ( $atts, $content = null) {
  $html = '<ul class="speaker-catgories">';

  $terms = get_terms([
    'taxonomy' => 'speakertopic',
    'hide_empty' => true
  ]);
  foreach ($terms as $term) {
    $html .= '<li><a href="' . get_term_link($term) . '">' . $term->name /*print_r($term, true) */ . "</a></li>\n";
  }

  $html .= '</ul>';
  return $html;
});

class spkout_taxonomy_walker extends Walker_Nav_Menu {
  /* gc walker does this
	function display_element($element, &$children_elements, $max_depth, $depth=0, $args, &$output) {
        $id_field = $this->db_fields['id'];
        if (!empty($children_elements[$element->$id_field])) { 
            $element->classes[] = 'arrow'; //enter any classname you like here!
        }
        
        Walker_Nav_Menu::display_element($element, $children_elements, $max_depth, $depth, $args, $output);
    } */
  function cust_taxon_name(&$output, $name, $taxonomy) {
    $done = $GLOBALS[$taxonomy . '-startdone'] ?? false;
    if (!$done) {
      $output .= '<li class="menu-item menu-item-type-post_type menu-item-object-page">';
      $output .= "<ul class=\"sub-menu spkr-tax\">\n";
//      $output .= '<a class="spkr-menu">' . $name . "</a>\n" ;
      $GLOBALS[$taxonomy . '-startdone'] = true;
    }
  }
  function cust_taxon_list($element, &$children_elements, $max_depth, $depth, $args, &$output, $taxonomy) {
    /*$done = $GLOBALS[$taxonomy . '-listdone'] ?? false;
    if (!$done) {
      $terms = get_terms([
        'taxonomy' => $taxonomy,
        'hide_empty' => true
      ]);
      foreach ($terms as $term) {
        $output .= '<li><a href="' .  '">' . $term->name  . "</a></li>\n";
      } */
//      $output .= '<pre>' . print_r($item, true) . '</pre>';
    //  $GLOBALS[$taxonomy . '-listdone'] = true;
    //}
  }
  function cust_taxon_end(&$output, $item, $taxonomy, $name) {
    $done = $GLOBALS[$taxonomy . '-enddone'] ?? false;
    if (!$done) {
      $terms = get_terms([
        'taxonomy' => $taxonomy,
        'hide_empty' => true
      ]);
      $nameout = is_wp_error($name) ? $name->get_error_message() : $name;
      foreach ($terms as $term) {
        if ( is_wp_error($term) ) {
          error_log('caught WP_Error on term ' . $term->get_error_message());
        } else {
          $link = get_term_link($term);
          if (is_wp_error($link)) {
            error_log('caught WP_Error on link for ' . $term->name . ' msg ' . $link->get_error_message());
            $link = '#';
          }
          $output .= '<li><a href="' . $link . '">' . $term->name /*print_r($term, true) */ . "</a></li>\n";
        }
      }
//      $output .= '<pre>' . print_r($item, true) . '</pre>';
      $GLOBALS[$taxonomy . '-enddone'] = true;
      $output .= "</ul>\n" . '<a class="spkr-menu">' . $nameout . "</a>\n" . '</li>';
    }
  }
}

class spkout_spkrcat_walker extends spkout_taxonomy_walker {
  function start_el(&$output, $object, $depth = 0, $args = [], $current_object_id = 0) {
    if ($depth == 0) $this->cust_taxon_name($output, 'Speaker Categories', 'speakercat');
  }
  /*function display_element($element, &$children_elements, $max_depth, $depth=0, $args, &$output) {
    if ($depth == 0) $this->cust_taxon_list($element, $children_elements, $max_depth, $depth, $args, $output, 'speakercat');
  } */
  function end_el(&$output, $item, $depth = 0, $args = []) {
    //if ($item->)
    if ($depth == 0) $this->cust_taxon_end($output, $item, 'speakercat', 'Speaker Categories');

  }
}

class spkout_spkrtop_walker extends spkout_taxonomy_walker {
  function start_el(&$output, $object, $depth = 0, $args = [], $current_object_id = 0) {
    if ($depth == 0) $this->cust_taxon_name($output, 'Speaker Topics', 'speakertopic');
  }
  /*function display_element($element, &$children_elements, $max_depth, $depth=0, $args, &$output) {
    if ($depth == 0) $this->cust_taxon_list($element, $children_elements, $max_depth, $depth, $args, $output, 'speakertopic');
  } */
  function end_el(&$output, $item, $depth = 0, $args = []) {
    //if ($item->)
    if ($depth == 0) $this->cust_taxon_end($output, $item, 'speakertopic', 'Speaker Topics');

  }
}
