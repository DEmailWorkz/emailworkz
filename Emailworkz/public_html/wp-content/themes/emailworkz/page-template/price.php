<?php 
/**
 * Template Name: Price
 */
get_header();?>
<div class="container">
  <ul class="step-menu">
  <?php if( have_rows('tab') ): ?>
      <?php 
         $count = 1;
         while( have_rows('tab') ): the_row(); 
            $number_of_emails = get_sub_field('number_of_emails');
      ?>
         <li role="button" <?php if($count==1) { ?>class="current"<?php } ?>><a href="#tab<?php echo $count; ?>"><?php echo $count; ?><span><?php echo $number_of_emails; ?></span></a></li>
    <?php $count++; endwhile; wp_reset_query(); ?>
   <?php endif; ?>
  </ul>
   <?php if( have_rows('main_content') ): ?>
      <?php 
         $i = 1;
         while( have_rows('main_content') ): the_row(); 
            $heading = get_sub_field('heading');
            $content = get_sub_field('content');
      ?>
  <div class="tab_view" id="tab<?php echo $i; ?>" <?php if($i==1) { ?>style="display:block;"<?php } ?>>
      <div class="tab_info_con">
         <div class="tab_top_part">
            <?php echo $heading; ?>
         </div>
         <div class="tab_main_info">
            <?php echo $content; ?>
         </div>
      </div>
  </div>
   <?php $i++; endwhile; wp_reset_query(); ?>
   <?php endif; ?>
</div>
<div class="clearfix"></div>
<?php get_footer();?>