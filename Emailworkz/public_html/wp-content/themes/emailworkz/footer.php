<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package WordPress
 * @subpackage Twenty_Seventeen
 * @since 1.0
 * @version 1.2
 */

?>
<footer>
   <div class="footer_top">
      <div class="container">
         <div class="row">
            <div class="col-md-5">
               <div class="f_block">
                 <?php dynamic_sidebar('sidebar-2'); ?>
               </div>
            </div>
            <div class="col-md-3 col-sm-6">
               <div class="f_block">
                  <h3>QUICK LINKS</h3>
                  <ul>
				  	<?php wp_nav_menu( array('menu' => 'footer-menu' , 'container' => '' , 'items_wrap' => '%3$s' )); ?>
                  </ul>
               </div>
            </div>
            <div class="col-md-4 col-sm-6">
               <div class="f_block">
                  <?php echo do_shortcode('[contact-form-7 id="432" title="Footer Form"]'); ?>
               </div>
            </div>
         </div>
      </div>
   </div>
   <div class="footer_bottom">
      <div class="container">
         <div class="row">
            <div class="col-md-6 col-sm-9">
               <div class="footer_menu">
			   		<span class="bar-text">© <?php echo date("Y");?> EmailWorkz - Email Marketing Made Easy. All Rights Reserved</span>
               </div>
            </div>
            <div class="col-md-6 col-sm-3 footer_bottom_right_menu">
               <ul>
					<?php wp_nav_menu( array('menu' => 'social-menu' , 'container' => '' , 'items_wrap' => '%3$s' )); ?>
               </ul>
            </div>
            <div class="clearfix"></div>
         </div>
      </div>
   </div>
</footer>
<script>
   document.addEventListener( 'wpcf7mailsent', function( event ) {
      location = '<?php echo site_url('thank-you'); ?>';
   }, false );
</script>
<?php wp_footer(); ?>
</body>
</html>
