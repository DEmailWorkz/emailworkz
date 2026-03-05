<?php 
/**
 * Template Name: Features
 */
get_header();?>
<section class="feature_area">
  <div class="container">
    <div class="row">
      <?php
        $features = new WP_Query(array(
          'post_type' => 'feature',
          'posts_per_page' => -1
        ));
        while($features->have_posts()): $features->the_post();
      ?>
      <div class="col-md-3 col-sm-4 feature_info">
        <div class="feature_info_con">
          <div class="feature_icon_con">
            <?php
              $thumb_id = get_post_thumbnail_id(get_the_ID());
              $alt = get_post_meta($thumb_id, '_wp_attachment_image_alt', true);
            ?>
            <img src="<?php the_post_thumbnail_url(); ?>" alt="<?php echo $alt; ?>" title="<?php the_title_attribute(); ?>">
          </div>
          <h3><?php the_title(); ?></h3>
          <?php the_content(); ?>
        </div>
      </div>
      <?php endwhile;  wp_reset_query();?>
    </div>
  </div>
</section>

<section class="why_choose_area">
  <div class="container">
    <div class="row">
      <?php if( have_rows('feature_heading_section') ): ?>
        <?php 
            while( have_rows('feature_heading_section') ): the_row(); 
              $main_heading = get_sub_field('main_heading');
        ?>
        <?php echo $main_heading; ?>
       <div class="feature_table_con">
         <table width="100%">
           <tr class="choose_table_head">
              <?php 
                while( have_rows('table_heading') ): the_row(); 
                  $heading = get_sub_field('heading');
              ?>
             <th><strong><?php echo $heading; ?></strong></th>
              <?php endwhile; wp_reset_query(); ?>
           </tr>
           <?php endwhile; wp_reset_query(); ?>
            <?php endif; ?>
           <?php if( have_rows('feature_section') ): ?>
              <?php 
                  $i = 1;
                  while( have_rows('feature_section') ): the_row(); 
                    $heading = get_sub_field('heading');
                    if($i%2==0){
              ?>
                <tr class="choose_back2">
                    <td><strong><?php echo $heading; ?></strong></td>
                    <td colspan="4">&nbsp;</td>
                </tr>
                <?php }else{ ?>
                  <tr class="choose_back1">
                    <td><strong><?php echo $heading; ?></strong></td>
                    <td colspan="4">&nbsp;</td>
                  </tr>
                <?php } ?>
              <?php 
                $j = 1;
                while( have_rows('table_content') ): the_row(); 
                  $full_plan_comparison = get_sub_field('full_plan_comparison');
                  $introductory = get_sub_field('introductory');
                  $beginner = get_sub_field('beginner');
                  $intermideary = get_sub_field('intermideary');
                  $custom = get_sub_field('custom');
                  if($j%2==0){
              ?>
           <tr class="choose_back2">
             <td><?php echo $full_plan_comparison; ?></td>
             <td><?php echo $introductory; ?></td>
             <td><?php echo $beginner; ?></td>
             <td><?php echo $intermideary; ?></td>
             <td><?php echo $custom; ?></td>
           </tr>
           <?php }else{ ?>
            <tr class="choose_back1">
             <td><?php echo $full_plan_comparison; ?></td>
             <td><?php echo $introductory; ?></td>
             <td><?php echo $beginner; ?></td>
             <td><?php echo $intermideary; ?></td>
             <td><?php echo $custom; ?></td>
           </tr>
           <?php } ?>
           <?php $j++; endwhile; wp_reset_query(); ?>
           <?php $i++; endwhile; wp_reset_query(); ?>
  <?php endif; ?>
         </table>
       </div> 
    </div>
  </div>
</section>
<div class="clearfix"></div>
<?php get_footer();?>