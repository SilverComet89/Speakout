<?php
/**
 * The main template file for display archive page.
 *
 * @package WordPress
*/

echo "<!-- child taxonomy.php -->\n";
/*
//Get archive page layout setting
$tg_blog_archive_layout = kirki_get_option('tg_blog_archive_layout');

$located = locate_template($tg_blog_archive_layout.'.php');
if (!empty($located))
{
	get_template_part($tg_blog_archive_layout);
}
else
{
	get_template_part('blog_r');
}
*/
get_template_part('speakercat');
