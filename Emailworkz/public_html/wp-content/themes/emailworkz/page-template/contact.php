<?php 
/**
 * Template Name: Contact Us
 */
get_header();?>
<section class="contact_area">
  <div class="container">
    <div class="row">
      <div  class="col-md-6 contact_left">
        <?php echo do_shortcode('[contact-form-7 id="433" title="Contact Us"]'); ?>
      </div>
      <div class="col-md-6 contact_right">
        <?php
            while(have_posts()){ the_post();
                the_content();
            }
        ?>
      </div>
    </div>
  </div>
</section>

<section class="con_map_con">
  <div class="mapouter"><div class="gmap_canvas"><iframe width="100%" height="300" id="gmap_canvas" src="<?php if(get_field('google_map_url')){ echo get_field('google_map_url');} ?>" frameborder="0" scrolling="no" marginheight="0" marginwidth="0"></iframe><a href="https://www.embedgooglemap.net">embedgooglemap.net</a></div><style>.mapouter{position:relative;text-align:right;height:300px;width:100%;}.gmap_canvas {overflow:hidden;background:none!important;height:300px;width:100%;}</style></div>
</section>
<div class="clearfix"></div>
<?php get_footer();?>