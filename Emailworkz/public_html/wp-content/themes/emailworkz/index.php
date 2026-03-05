<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package WordPress
 * @subpackage Twenty_Seventeen
 * @since 1.0
 * @version 1.0
 */

get_header(); ?>

<!-- Maincontent -->
<section class="maincontent_area">
	<div class="container">
		<div class="row">
			<div id="fullwidth_blog" class="blog-class">
				<?php	
					global $paged;
					if ( get_query_var( 'paged' ) ) { 
						$paged = get_query_var( 'paged' ); 
					} elseif ( get_query_var( 'page' ) ) { 
						$paged = get_query_var( 'page' ); 
					} else { 
						$paged = 1; 
					}    
					$count = 0;
                    $blog_post = new WP_Query(array(
                        'post_type' => 'post',
                  		'paged'=>$paged
                    ));
					while($blog_post->have_posts()): $blog_post->the_post();
					if($count%3 == 0){
						echo '<div class="clearfix"></div>';
					}
                ?>
				<div class="col-lg-4 col-md-4 col-sm-6">
					<article class="post">
						<a class="post_featured_link" href="<?php the_permalink(); ?>"><div class="append-feature-media"></div>
						
						<p><div class="featured">
							<?php
								$thumb_id = get_post_thumbnail_id(get_the_ID());
								$alt = get_post_meta($thumb_id, '_wp_attachment_image_alt', true);
							?>
						<img src="<?php the_post_thumbnail_url(); ?>" alt="<?php echo $alt; ?>" title="<?php the_title_attribute(); ?>">
						</div>
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2></a>
						<p class="post_meta"><i class="fa fa-calendar" aria-hidden="true"></i>
							<?php echo get_the_date( 'd M Y'); ?> &nbsp &nbsp<i class="fa fa-user" aria-hidden="true"></i>
						posted by <?php the_author(); ?></p>
						<p class="blog_short_para"><?php echo wp_trim_words( get_the_content(), 40, '...' ); ?></p></p>
						<hr/>
						<div class="tag-cat indx">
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
									<ul>
										<?php 
											$category  = get_the_category( $post_id );
																	
											foreach($category as $c){
										?>
											<li><a href="<?php  echo get_category_link( $c ); ?>"><?php  echo $c->name; ?></a></li>
										<?php } ?>
									</ul>
							</div>
						</div>
						<div class="index-readmore">
							<a href="<?php the_permalink(); ?>" class="readmore">Read More...</a>
						</div>						
					</article>
				</div>
                <?php  $count++; endwhile;?>	
			</div>
			<div class="blogpagi">
				<ul class="pagination">
					<?php
						custom_pagination( $blog_post ); //Pagination
						// the_posts_pagination(array( 'screen_reader_text'=> '&nbsp;'));
						wp_reset_postdata();
					?>
				</ul>
			</div>
		</div>
	</div>	
</section>
<div class="clearfix"></div>

<?php
get_footer();
