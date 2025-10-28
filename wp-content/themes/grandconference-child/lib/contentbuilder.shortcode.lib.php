<?php 
/**
  speakout child theme by koder 
  override some of the content builder stuff in grandconference
  minimising change to theme file
***************************************************************/

//Get all speaker topics
$speaker_topic_select = array();
$speaker_topic_select[''] = '';

if($grandconference_custom_post_activated)
{
	$speaker_cat_arr = get_terms('speakertopic', 'hide_empty=0&hierarchical=0&parent=0&orderby=menu_order');
	
	if(!empty($speaker_cat_arr) && is_array($speaker_cat_arr)) {
		foreach ($speaker_cat_arr as $speaker_cat) {
			$speaker_topic_select[$speaker_cat->slug] = $speaker_cat->name;
		}
	}
}

$ppb_shortcodes['ppb_speaker_grid']['attr']['speakertopic'] = [
  'title' => 'Filter by topic',
  'type' => 'select',
  'options' => $speaker_topic_select,
  'desc' => 'You can choose to display only some posts from selected topic',
];

$ppb_shortcodes['ppb_speaker_grid']['attr']['featured'] = [
  'title' => 'Featured speakers',
  'type' => 'select',
  'options' => [0 => 'No', 1 => 'Yes'],
  'desc' => 'Display only featured speakers',
];
