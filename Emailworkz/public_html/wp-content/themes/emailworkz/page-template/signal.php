<?php 
/**
 * Template Name: Signal
 */
get_header();?>
<?php if( have_rows('signal_sections') ): ?>
	<?php $i = 2; while( have_rows('signal_sections') ): the_row(); 
        $image = get_sub_field('image');
        $content = get_sub_field('content');
        if($i%2 == 0){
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
<?php }else{ ?>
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
<?php } $i++;  endwhile; wp_reset_query(); ?>
<?php endif; ?>


<div class="clearfix"></div>
<?php get_footer();?>