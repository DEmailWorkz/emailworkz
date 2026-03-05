<?php get_header();?>
<section class="email_blog_details">
  <div class="container">
    <div class="row">
      <div class="col-md-9 email_blog_left">
            <?php
                $thumb_id = get_post_thumbnail_id(get_the_ID());
                $alt = get_post_meta($thumb_id, '_wp_attachment_image_alt', true);
                while(have_posts()): the_post();
            ?>
            <img src="<?php the_post_thumbnail_url(); ?>" alt="<?php echo $alt; ?>" title="<?php the_title_attribute(); ?>">
            <p><?php the_content(); ?></p>
            <?php endwhile; ?>
            <div class="comment-box">
                <?php comments_template(); ?>
            </div>
      </div>
        
        
      <div class="col-md-3 email_blog_right_panel">
            <div class="email_blog_right_search">
                <form action="" method="get">                    
                    <input type="text" name="s" id="search" value="<?php the_search_query(); ?>" placeholder="Type & Enter" />
                    <input type="submit" class="blog_right_but"  value="GO!"/>
                </form>
                <div class="clearfix"></div>
            </div>
            <div class="email_blog_right_cat">
            <h2>CATEGORIES</h2>
            <ul>
                <?php
                    $terms =  get_terms( array(
                        'taxonomy' => 'resource',
                        'hide_empty' => true,
                        'orderby'=> 'name',
                        'order'=>'ASC'
                    ));
                    foreach( $terms as $term){
                        $term_link = get_term_link( $term );
                        echo '<li><a href="' . esc_url( $term_link ) . '">' . $term->name . '</a></li>';
                    }
                ?>
            </ul>
            </div>
            <div class="email_blog_right_cat">
                <h2>ARCHIVE</h2>
                <select name="archive-dropdown" onchange="document.location.href=this.options[this.selectedIndex].value;">
                    <option value=""><?php esc_attr( _e( 'Select Month', 'textdomain' ) ); ?></option> 
                    <?php wp_get_archives( array( 'post_type' => 'resources','type' => 'monthly', 'format' => 'option' ) ); ?>
                </select>
            </div>
            <?php dynamic_sidebar('resource-sidebar'); ?>
      </div>
    </div>
  </div>
</section>
<div class="clearfix"></div>
<?php get_footer();?>