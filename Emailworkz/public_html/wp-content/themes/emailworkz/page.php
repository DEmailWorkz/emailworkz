<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package WordPress
 * @subpackage Twenty_Seventeen
 * @since 1.0
 * @version 1.0
 */

get_header(); ?>

<?php while( have_posts('signal_sections') ): the_post(); ?>
<section class="about_info_area">
    <div class="container">
        <div class="row">                
            <div class="col-md-12">
                <div class="terms-cond-title">
                    <h1><?php the_title(); ?></h1>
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

<?php
get_footer();
