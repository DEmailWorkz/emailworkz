<?php
   /**
    * The template for displaying archive pages
    *
    * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
    *
    * @package WordPress
    * @subpackage Twenty_Seventeen
    * @since 1.0
    * @version 1.0
    */
   
   get_header(); ?>
<section class="maincontent_area">
   <div class="container">
      <div class="row">
         <div id="fullwidth_blog" class="js-masonry">
            <?php
               if ( have_posts() ) :
                  ?>
            <?php
               /* Start the Loop */
               while ( have_posts() ) :
                  the_post();
               
                  /*
                   * Include the Post-Format-specific template for the content.
                   * If you want to override this in a child theme, then include a file
                   * called content-___.php (where ___ is the Post Format name) and that will be used instead.
                   */
                  // get_template_part( 'template-parts/post/content', get_post_format() );?>
            <div class="col-lg-4">
               <article class="post">
                  <a class="post_featured_link" href="<?php the_permalink(); ?>">
                     <div class="append-feature-media"></div>
                     <p>
                     <div class="featured">
					 	<?php
							$thumb_id = get_post_thumbnail_id(get_the_ID());
							$alt = get_post_meta($thumb_id, '_wp_attachment_image_alt', true);
						?>
						<img src="<?php the_post_thumbnail_url(); ?>" alt="<?php echo $alt; ?>" title="<?php the_title_attribute(); ?>">
                     </div>
                     <h2>
                  <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2></a>
                  <p class="post_meta"><i class="fa fa-calendar" aria-hidden="true"></i>
                     <?php echo get_the_date( 'd M Y'); ?> &nbsp &nbsp<i class="fa fa-user" aria-hidden="true"></i>
                     posted by <?php the_author(); ?>
                  </p>
                  <p class="blog_short_para"><?php echo wp_trim_words( get_the_content(), 40, '...' ); ?></p>
                  </p>
                  <hr/>
                  <a href="<?php the_permalink(); ?>" class="readmore">Read More...</a>
               </article>
            </div>
            <?php endwhile; ?>
         </div>
         <ul class="pagination">
            <?php
               // custom_pagination( $blog_post ); //Pagination
               the_posts_pagination();
               wp_reset_postdata();
               ?>
         </ul>
         <?php else :
            get_template_part( 'template-parts/post/content', 'none' );
            
            endif;
            ?>
      </div>
   </div>
</section>
<div class="clearfix"></div>
<?php
get_footer();