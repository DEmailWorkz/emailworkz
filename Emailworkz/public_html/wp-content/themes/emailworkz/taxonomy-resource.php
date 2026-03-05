<?php get_header();?>
<section class="email_delivery_area">
  <div class="container">
    <div class="row">
        <?php the_archive_description( '<div class="cat-content">', '</div>' ); ?>
        <?php            
            while (have_posts()): the_post();
        ?>
        <div class="col-md-4 email_delivery">
            <div class="email_delivery_con">
              <?php
                $thumb_id = get_post_thumbnail_id(get_the_ID());
                $alt = get_post_meta($thumb_id, '_wp_attachment_image_alt', true);
              ?>
            <img src="<?php the_post_thumbnail_url(); ?>" alt="<?php echo $alt; ?>" title="<?php the_title_attribute(); ?>">
            <h2><?php the_title(); ?></h2>
            <h5>By <span><?php the_author(); ?></span></h5>
            <p><?php echo wp_trim_words( get_the_content(), 40, '...' ); ?></p>
            <a href="<?php the_permalink(); ?>" title="">READ MORE</a>
            <div class="email_blog_bot">
                <p><?php get_the_date( 'F j, Y' );?> BY <span><?php the_author(); ?></span> <label><i class="fas fa-comment"></i><?php echo get_comments_number($post->ID); ?></label></p>
            </div>
            </div>
        </div>
            <?php endwhile;   ?>
        <div class="pagination">
            <?php the_posts_pagination(); ?>
        </div>
    </div>
  </div>
</section>
<div class="clearfix"></div>
<?php get_footer();?>