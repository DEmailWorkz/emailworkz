<?php 
/**
 * Template Name: FAQ
 */
get_header();?>

<section class="advance_s">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h3>ENTERPRISE <span>Large senders or More specific needs</span></h3>
                <a href="<?php echo site_url('contact'); ?>" class="c_us">Contact Us</a>
            </div>
        </div>
    </div>
</section>

<section class="faq_area">
  <div class="container">
    <div class="row">

      <?php
        while(have_posts()){ the_post();
            the_content();
        }
      ?>
  
  <div class="panel-group" id="accordion">
    <div class="col-md-12 column_sec">
        <?php
            $i = 1;
            $faq = new WP_Query(array(
                'post_type' => 'faq'
            ));
            while($faq->have_posts()): $faq->the_post();
        ?>
        <div class="panel panel-default">
            <div class="panel-heading">
            <h4 class="panel-title">
                <a data-toggle="collapse" data-parent="#accordion" href="#collapse<?php echo $i;?>"><?php the_title(); ?></a>
            </h4>
            </div>
        <div id="collapse<?php echo $i;?>" class="panel-collapse collapse <?php if($i==1){ ?>in<?php } ?>">
            <div class="panel-body"><?php the_content(); ?></div>
            </div>
        </div>
        <?php $i++; endwhile;?>
    </div>
    <div class="clearfix"></div>
  </div> 
    </div>
  </div>
</section>
<div class="clearfix"></div>
<?php get_footer();?>