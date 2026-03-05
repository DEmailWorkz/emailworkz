<?php 
/**
 * Template Name: About Us
 */
get_header();?>
<?php if( have_rows('info_area') ): ?>
	<?php while( have_rows('info_area') ): the_row(); 
        $image = get_sub_field('image');
        $content = get_sub_field('content');
	?>
<section class="about_info_area">
   <div class="container">
      <div class="row">
         <div class="col-md-6 col-sm-5 about_info_left">
            <img src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( $image['alt'] ); ?>" title="<?php echo esc_attr( $image['title'] ); ?>" />
         </div>
         <div class="col-md-6 col-sm-7 about_info_right">
            <?php echo $content; ?>
         </div>
      </div>
   </div>
</section>
<?php endwhile; wp_reset_query(); ?>
<?php endif; ?>
<?php if( have_rows('vision_area') ): ?>
	<?php while( have_rows('vision_area') ): the_row(); 
        $image = get_sub_field('image');
        $content = get_sub_field('content');
	?>
<section class="vission_area">
   <div class="container">
      <div class="row">
         <div class="col-md-6 col-sm-7 about_info_right">
            <?php echo $content; ?>
         </div>
         <div class="col-md-6 col-sm-5 about_info_left">
            <img src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( $image['alt'] ); ?>" title="<?php echo esc_attr( $image['title'] ); ?>" />
         </div>
      </div>
   </div>
</section>
<?php endwhile; wp_reset_query(); ?>
<?php endif; ?>
<?php if( have_rows('team_section') ): ?>
  <?php 
    while( have_rows('team_section') ): the_row(); 
      $heading = get_sub_field('heading');
	?>
<section class="team_area">
   <div class="container">
      <div class="row">
          <?php echo $heading; ?>         
          <?php 
            while( have_rows('content_area') ): the_row(); 
              $image = get_sub_field('image');
              $content = get_sub_field('content');
          ?>
         <div class="col-md-4 col-sm-4 team_con">
            <div class="team_hold">
                <img src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( $image['alt'] ); ?>" title="<?php echo esc_attr( $image['title'] ); ?>" />
                <?php echo $content; ?>
            </div>
         </div>
         <?php endwhile; wp_reset_query(); ?>         
      </div>
   </div>
</section>
<?php endwhile; wp_reset_query(); ?>
<?php endif; ?>
<div class="clearfix"></div>
<?php get_footer();?>