<?php
/**
 * Template Name: TES Canvas
 * Template Post Type: post
 * 
 * @package TES
 */

 get_header();
 ?>
 
 <main id="main" class="site-main mt-5" role="main">
     <div class="container-xxl">
        <?php the_content(); ?>
     </div>
 </main>
 
 <?php
 get_footer();