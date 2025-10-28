<?php /* speakout search form by koder */ ?>
<form role="search" method="get" id="searchform" class="searchform" action="/">
  <div>
    <label class="screen-reader-text" for="s">Search for:</label>
    <input type="text" value="" name="s" id="s" placeholder="Search&hellip;" size="15">
    <button type="submit" id="submitsearch"><img alt="Search" src="<?= get_stylesheet_directory_uri() ?>/images/search-w-20.png"></button>
  </div>
</form>