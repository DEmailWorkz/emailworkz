<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package WordPress
 * @subpackage Twenty_Seventeen
 * @since 1.0
 * @version 1.0
 */

get_header(); ?>

<!-- Maincontent -->
<section class="maincontent_area internal_page">
   <div class="container">
      <div class="row">
         <div class="col-lg-8">
            <div class="content single_post">
               <article class="post">
				   <?php
				 		while(have_posts()): the_post();  
				   ?>
                  <header>
                     <h1 class="post_title"><?php the_title(); ?></h1>
                  </header>
                  <p class="post_meta"><i class="fa fa-calendar" aria-hidden="true"></i>
				  <?php echo get_the_date( 'd M Y'); ?> &nbsp &nbsp<i class="fa fa-user" aria-hidden="true"></i>
                     posted by <?php the_author(); ?>
                  </p>
                  <div class="featured">
				  		<?php
							$thumb_id = get_post_thumbnail_id(get_the_ID());
							$alt = get_post_meta($thumb_id, '_wp_attachment_image_alt', true);
						?>
					<img src="<?php the_post_thumbnail_url(); ?>" alt="<?php echo $alt; ?>" title="<?php the_title_attribute(); ?>">
                  </div>
				  <p><?php the_content(); ?></p>
				  
					<?php endwhile;?>
               </article>
            </div>
            <div class="tag-cat">
               <div class="tagclass">
                  <h3>Tags:</h3>
                  <?php 
                     $postTags = get_the_tags();
                     
                     if ( ! empty( $postTags ) ) {
                        echo '<ul>';
                        foreach( $postTags as $post_tag ) {
                           echo '<li><a href="' . get_tag_link( $post_tag ) . '">' . $post_tag->name . '</a></li>';
                        }
                        echo '</ul>';
                     }   
                  ?>
               </div>
               <div class="catclass">
                  <h3>Categories:</h3>
                  <?php 
                     $category  = get_the_category( $post_id );
                                               
                     foreach($category as $c){
                        echo '<li><a href="' . get_category_link( $c ) . '">' . $c->name . '</a></li>';
                     }
                    
                  ?>
               </div>
               <?php comments_template(); ?>
            </div>
            <!-- end disqus comment -->
         </div>
         <div class="col-lg-4">
            <aside class="sidebar">
               <div class="sticky">

                  <?php dynamic_sidebar('sidebar-1'); ?>   
                                 
               </div>
            </aside>
         </div>
      </div>
   </div>
</section>
<div class="clearfix"></div>

<?php
get_footer();
