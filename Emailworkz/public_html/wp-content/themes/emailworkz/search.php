<?php
/**
 * The template for displaying search results pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 *
 * @package WordPress
 * @subpackage Twenty_Seventeen
 * @since 1.0
 * @version 1.0
 */

get_header(); ?>
<div class="inner_banner">
	<div class="container">
		<div class="row">
			<?php if ( have_posts() ) : ?>
			<h1 class="page-title">
				<?php
				/* translators: Search query. */
				printf( __( 'Search Results for: %s', 'twentyseventeen' ), '<span>' . get_search_query() . '</span>' );
				?>
			</h1>
			<?php else : ?>
				<h1 class="page-title"><?php _e( 'Nothing Found', 'twentyseventeen' ); ?></h1>
			<?php endif; ?>
		</div>
	</div>
</div>
<section class="maincontent_area">
	<div class="container">
		<div class="row">
			<div id="fullwidth_blog" class="blog-class">

				<?php
					if ( have_posts() ) :
					/* Start the Loop */
					while ( have_posts() ) : the_post(); 
				?>
				<div class="col-md-4">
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
						<p><?php echo wp_trim_words( get_the_content(), 40, '...' ); ?></p></p>
						<hr/>
						<a href="<?php the_permalink(); ?>" class="readmore">Read More...</a>
					</article>
				</div>
				<?php endwhile; ?>
				<div class="blogpagi">
					<ul class="pagination">
						<?php						
							the_posts_pagination(array( 'screen_reader_text'=> '&nbsp;'));
							wp_reset_postdata();
						?>
					</ul>
				</div>
				<?php else :
					?>

					<p><?php _e( 'Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'twentyseventeen' ); ?></p>
					<?php
						get_search_form();

				endif;
				?>
			</div><!-- #primary -->
		</div><!-- #primary -->
	</div><!-- #primary -->
</section>
<?php
get_footer();
