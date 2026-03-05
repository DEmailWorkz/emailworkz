<?php 
/**
 * Template Name: T&C Common
 */
get_header();?>
<?php while( have_posts('signal_sections') ): the_post(); ?>
<section class="about_info_area">
    <div class="container">
        <div class="row">                
            <div class="col-md-12">
                <div class="terms-cond-title">
                <?php if(!is_page('thank-you')):?>
                    <h1><?php the_title(); ?></h1>
                <?php endif;?>
                </div>
                <div class="terms-cond">
                    <?php the_content(); ?>
                </div>                    
            </div>
        </div>
    </div>
</section>
<?php endwhile; ?>
<div class="clearfix"></div>
<?php get_footer();?>