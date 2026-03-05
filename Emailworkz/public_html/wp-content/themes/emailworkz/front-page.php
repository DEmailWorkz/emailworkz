<?php
/**
 * The front page template file
 *
 * If the user has selected a static page for their homepage, this is what will
 * appear.
 * Learn more: https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package WordPress
 * @subpackage Twenty_Seventeen
 * @since 1.0
 * @version 1.0
 */

get_header(); ?>

<div class="banner">
   <div  class="owl-carousel owl-theme">
		<?php
			$home_slider = new WP_Query(array(
				'post_type' => 'slider',
				'posts_per_page' => -1
			));
			while($home_slider->have_posts()): $home_slider->the_post();
		?>
      	<div class="item">
			<?php
				$thumb_id = get_post_thumbnail_id(get_the_ID());
				$alt = get_post_meta($thumb_id, '_wp_attachment_image_alt', true);
			?>
			<img src="<?php the_post_thumbnail_url(); ?>" alt="<?php echo $alt; ?>" title="<?php the_title_attribute(); ?>">
         	<div class="bantext">
				<h1><?php the_title(); ?></h1>
				<?php the_content(); ?>
			</div>
      	</div>   
		<?php endwhile; wp_reset_postdata(); ?>     
   </div>
</div>
<?php if( have_rows('home_section_one') ): ?>
	<?php while( have_rows('home_section_one') ): the_row(); 
        $image = get_sub_field('image');
        $content = get_sub_field('content');
	?>
<section class="advanced_dashboard_area">
   <div class="container">
      <div class="row">
         <div class="col-md-7 col-sm-6 adv_dash_left">
            <?php echo $content; ?>
         </div>
         <div class="col-md-5 col-sm-6 adv_dash_pic">
			<img src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( $image['alt'] ); ?>" title="<?php echo esc_attr( $image['title'] ); ?>" />
         </div>
      </div>
   </div>
</section>
	<?php endwhile; wp_reset_query(); ?>
<?php endif; ?>
<?php if( have_rows('home_section_two') ): ?>
	<?php while( have_rows('home_section_two') ): the_row(); 
        $heading_content = get_sub_field('heading_content');
        $button_content = get_sub_field('button_content');
	?>
<section class="what_do_area">
   <div class="container">
      <div class="row">
	  	<?php echo $heading_content; ?>
			<div class="what_don_con">
				<?php 
					while( have_rows('service_content') ): the_row(); 
					$content = get_sub_field('content');
				?>
				<div class="col-md-3 col-sm-6">
					<div class="what_don_con_hold">                  
						<?php echo $content; ?>
					</div>
				</div>
				<?php endwhile; wp_reset_query(); ?>
			</div>
			<div class="what_do_but">
				<?php echo $button_content; ?>
			</div>
		</div>
   </div>
</section>
<?php endwhile; wp_reset_query(); ?>
<?php endif; ?>
<?php if( have_rows('home_section_three') ): ?>
	<?php while( have_rows('home_section_three') ): the_row(); 
        $image = get_sub_field('image');
        $content = get_sub_field('content');
	?>
<section class="our_client_area">
   <div class="container">
      <div class="row">         
		 <?php echo $content; ?>
		 <img src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( $image['alt'] ); ?>" title="<?php echo esc_attr( $image['title'] ); ?>" />
      </div>
   </div>
</section>
<?php endwhile; wp_reset_query(); ?>
<?php endif; ?>
<section class="testimonial" style="background: url(<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/testimonial.jpg)">
   <div class="container">
      <div class="row">
         <div class="testi_heading">
		 	<?php echo get_field('home_section_four'); ?>            
         </div>
         <div class="col-md-12 testimonial_con">
            <div  class="owl-carousel owl-theme">
			<?php
				$testimonial = new WP_Query(array(
					'post_type' => 'testimonial'
				));
				while($testimonial->have_posts()): $testimonial->the_post();
			?>
               <div class="item">
                  <div class="testi_info">
                     	<div class="test_pic_con">
							<?php
								$thumb_id = get_post_thumbnail_id(get_the_ID());
								$alt = get_post_meta($thumb_id, '_wp_attachment_image_alt', true);
							?>
							<img src="<?php the_post_thumbnail_url(); ?>" alt="<?php echo $alt; ?>" title="<?php the_title_attribute(); ?>">
						</div>
                     <?php the_content(); ?>
                     <h3>- <?php the_title(); ?>, <?php echo get_field('designation'); ?></h3>
                  </div>
               </div>
			   	<?php endwhile; wp_reset_query(); ?>
            </div>
         </div>
      </div>
   </div>
</section>
<?php if( have_rows('home_section_five') ): ?>
	<?php while( have_rows('home_section_five') ): the_row(); 
        $heading = get_sub_field('heading');
	?>
<section class="plan_area">
   <div class="container">
      <div class="row">
         <h1><?php echo $heading; ?></h1>
			<?php 
				while( have_rows('plans') ): the_row(); 
				$content = get_sub_field('content');
			?>
         <div class="col-md-3 col-sm-3 plan_con">
            <div class="plan_con_hold">
				<?php echo $content; ?>
            </div>
         </div>
		 <?php endwhile; wp_reset_query(); ?>
      </div>
   </div>
</section>
<?php endwhile; wp_reset_query(); ?>
<?php endif; ?>
<?php if( have_rows('home_section_six') ): ?>
	<?php while( have_rows('home_section_six') ): the_row(); 
        $heading = get_sub_field('heading');
        $button_link = get_sub_field('button_link');
	?>
<section class="question_area">
   <div class="container">
      	<div class="row">
			<h1><?php echo $heading; ?></h1>
				<?php 
					while( have_rows('faq_content') ): the_row(); 
					$content = get_sub_field('content');
				?>
			<div class="col-md-6 col-sm-6 qus_info_con">
				<div class="qus_info_hold">
					<?php echo $content; ?>
				</div>
			</div>
			<?php endwhile; wp_reset_query(); ?>
			<div class="faq_but"><?php echo $button_link; ?></div>
      	</div>
   </div>
</section>
<?php endwhile; wp_reset_query(); ?>
<?php endif; ?>
<section class="em_strategy_area">
   <div class="container">
      <div class="row">
		<?php 
			if(get_field('home_section_seven')){
				echo get_field('home_section_seven');
			}
		?>
      </div>
   </div>
</section>
<section class="r_post_area">
   <h1>Recent Posts</h1>
   <?php
		$recent_blog = new WP_Query(array(
			'post_type' => 'post',
			'posts_per_page' => 8,
			'order' => 'DESC'
		));
		while($recent_blog->have_posts()): $recent_blog->the_post();
   ?>
   <div class="col-md-3 col-sm-3 col-xs-6 r_post_pic">
		<?php
				$thumb_id = get_post_thumbnail_id(get_the_ID());
				$alt = get_post_meta($thumb_id, '_wp_attachment_image_alt', true);
			?>
		<img src="<?php the_post_thumbnail_url(); ?>" alt="<?php echo $alt; ?>" title="<?php the_title_attribute(); ?>">
      <a href="<?php the_permalink(); ?>" title="">
         <div class="gal_hover">
            <div class="gal_info">
               <h3><?php the_title(); ?></h3>
               <h4><?php get_the_date( 'F j, Y' );?></h4>
               <p><i class="fas fa-comment"></i> <?php echo get_comments_number($post->ID); ?></p>
            </div>
         </div>
      </a>
   </div>
   <?php endwhile;?>
</section>
<div class="clearfix"></div>
<?php
get_footer();
