<?php 
/**
 * Template Name: Common Template
 */
get_header();?>
<section class="about_info_area common-temp">
   <div class="container">
      <div class="row">
         <div class="col-md-12 col-sm-12">
           <?php 
                while(have_posts()): the_post();
                    the_content();
                endwhile;           
           ?>
         </div>         
      </div>
   </div>
</section>
<?php get_footer(); ?>