<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package WordPress
 * @subpackage Twenty_Seventeen
 * @since 1.0
 * @version 1.0
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
   <head>
      <meta charset="<?php bloginfo( 'charset' ); ?>">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
	   <link rel="icon" type="image/ico" href="<?php echo get_home_url(); ?>/wp-content/uploads/2020/01/favicon.ico">
	  <?php wp_head(); ?>
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-136537054-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-136537054-1');
</script>
<meta name="google-site-verification" content="-srGSr9eDnPiXOe3VZwa4DPhMms8owDPQQB-gG9BafU" />	   
   </head>
   <body <?php body_class(); ?>>
		<?php wp_body_open(); ?>
      <header>
         <div>
            <div class="container">
               <div class="row">
                  <div class="header_top">
                     <div class="col-md-6 header_top_left">
                        <p>An ROI-Driven Email Marketing Solution</p>
                     </div>
                     <div class="col-md-6 header_top_right">
                        <ul>
							<?php wp_nav_menu( array('menu' => 'top-right-menu' , 'container' => '' , 'items_wrap' => '%3$s' )); ?>
                        </ul>
                     </div>
                     <div class="clearfix"></div>
                  </div>
               </div>
            </div>
         </div>
         <div class="header_bottom">
            <div class="container">
               <div class="row">
                  <div class="col-md-2 col-xs-4 col-sm-2 ">
                     <div class="logo-part"><a href="<?php echo get_home_url(); ?>"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/logo.png" alt="bulk email marketing services" title="business email service providers"></a></div>
                  </div>
                  <div class="col-md-9 col-xs-12 text-right menu-part">
                     <div id="navigation">
                        <nav>
                           <ul>
						   	<?php wp_nav_menu( array('menu' => 'main-menu' , 'container' => '' , 'items_wrap' => '%3$s' )); ?>
                              <!-- <li><a class="search_icon" href="#" data-toggle="modal" data-target="#myModal" title=""><i class="fas fa-search"></i></a></li> -->
                              <div class="modal fade" id="myModal" role="dialog">
                                 <div class="modal-dialog">
                                    <!-- Modal content-->
                                    <div class="modal-content">
										<form method="GET" action="<?php esc_url(bloginfo('home')); ?>">
											<div class="modal-body">
												<input class="form-control" type="text" name="s" value="<?php the_search_query(); ?>" placeholder="Search Here..">
											</div>
											<div class="modal-footer">
                                    <!-- <button type="button" class="btn btn-default" data-dismiss="modal">Submit</button> -->
                                    <input type="submit" class="btn btn-default" value="Submit">
											</div>
									   	</form>
                                       <div class="clearfix"></div>
                                    </div>
                                 </div>
                              </div>
                           </ul>
                        </nav>
                     </div>
                  </div>
                  <div class="col-md-1">
                     <a class="search_icon" href="#" data-toggle="modal" data-target="#myModal" title=""><i class="fas fa-search"></i></a>
                  </div>
               </div>
            </div>
         </div>
      </header>
      <?php if(!is_front_page() && !is_search()){ ?>
         <?php $inner_banner = get_field('inner_banner'); ?>
         <?php $term = get_queried_object(); if(is_home()){ ?>
            <div class="inner_banner" style="background:url(<?php echo get_field('inner_banner', $term);?>);">
         <?php }elseif(is_tax('resource')){ ?>
            <div class="inner_banner" style="background:url(<?php echo get_field('inner_banner', $term);?>);">
         <?php }else{ ?>
            <div class="inner_banner" style="background:url(<?php if(!empty($inner_banner)){ echo $inner_banner; }else{ echo get_template_directory_uri(); ?>/assets/images/header.png<?php } ?>);">
         <?php } ?>
            <div class="container">
               <div class="row">
                  <h1>
                     <?php 
                        if(is_home()){ 
                           echo "Blog"; 
                        } elseif(is_tax('resource')) { 
                           $taxonomy = get_queried_object(); 
                           echo  $taxonomy->name; 
                           } elseif(is_archive()) { 
                              $tax = get_queried_object();
                              $custom_link = get_field('custom_link', $tax); 
                     ?> 
                        <a style="color:white;" href="<?php if($custom_link) { echo $custom_link;  }else{ echo site_url(); }?>"><?php the_archive_title();?></a> 
                     <?php 
                        } else { 
                           the_title(); 
                        }
                     ?>
                  </h1>
               </div>
            </div>
         </div>
      <?php } ?>
