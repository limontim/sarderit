<?php

$root =dirname(dirname(dirname(dirname(dirname(__FILE__)))));



if ( file_exists( $root.'/wp-load.php' ) ) {

    require_once( $root.'/wp-load.php' );

} elseif ( file_exists( $root.'/wp-config.php' ) ) {

    require_once( $root.'/wp-config.php' );

}

header("Content-type: text/css; charset=utf-8");

function hex2rgb($hex) {

   $hex = str_replace("#", "", $hex);



   if(strlen($hex) == 3) {

      $r = hexdec(substr($hex,0,1).substr($hex,0,1));

      $g = hexdec(substr($hex,1,1).substr($hex,1,1));

      $b = hexdec(substr($hex,2,1).substr($hex,2,1));

   } else {

      $r = hexdec(substr($hex,0,2));

      $g = hexdec(substr($hex,2,2));

      $b = hexdec(substr($hex,4,2));

   }

   $rgb = array($r, $g, $b);

   //return implode(",", $rgb); // returns the rgb values separated by commas

   return $rgb; // returns an array with the rgb values

}

global $enexus_redux_demo; 

$b=$enexus_redux_demo['main-color-1'];

$rgba = hex2rgb($b);  

?>

a:hover {
 color: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>;  
}

.cs-btn-one.btn-gradient-color {
  background: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>!important;
}

.header-top-area .header-top-right-part .social-links li a:hover {
  color: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>;
}

.header-top-area .header-top-right-part .language .language-btn:hover {
  color: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>;
}

.header-style-two .header-wrapper .header-middle .topbar-info-area i {
  color: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>;
}

.header-searchbox-style-two .show-searchbox a i {
  color: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>;
}

.header-style-two .header-wrapper .header-navigation-area .main-menu ul li:hover > a {
  color: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>;
}

.header-style-two .header-wrapper .header-navigation-area .main-menu ul li ul.sub-menu li:hover > a {
  background: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>!important;
}

.bar1, .bar2, .bar3 {
  background: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>!important;
}

.close-icon > button {
  background: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>!important;
}

.text-primary-color {
  color: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>;
}

.social-list li a:hover {
    background: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>;
}

.cs-btn-one.btn-gradient-color:hover {
    background: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>!important;
}

.order-list.primary-color li:before {
  color: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>;
}

.text-under-line:before {
  background-color: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>;
}

.subtitle-block {
  background: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>!important;
}

.team-block .team-bottom-part:after {
  background: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>!important;
}

.team-block .team-upper-part .social-list.vertical-style li a {
  background: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>!important;
}

.team-block .team-bottom-part .designation {
  color: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>;
}

.bg-gradient-color {
  background: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>!important;
}

.project-item .project-overlay {
  background: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>!important;
}

.project-item .link-single-page a {
  background: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>!important;
}

#scrollUp {
  background-color: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>;
}

.accordion .accordion-item .accordion-header span {
  background-color: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>;
}

.funfact .icon span:before {
  color: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>;
}

.news-wrapper .news-details .news-meta .admin {
  color: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>;
}

a[rel="author"] {
  color: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>;
}

.owl-carousel .owl-nav button.owl-prev, .owl-carousel .owl-nav button.owl-next {
  background: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>!important;
}

.testimonial-item:before, .testimonial-item:after {
  background: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>!important;
}

.testimonial-thumb {
  background: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>!important;
}

.cs-btn-one.btn-light {
  color: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>;
  border-color: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>;
}

.widget-title:after {
  background: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>;
}

.preloader-default span {
  background: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>;
}

.cs-btn-one, .cs-btn-one:hover {
  background: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>;
}

.about-icon i {
  color: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>;
}

.solid-line-bottom:before {
    background: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>!important;
}


.form-control:focus {
    border-color: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>!important;
}

.working-process .working-process-block .process-counter {
  background: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>!important;
}

.skills .skill-item .skill-bar .bar-inner .bar {
  background: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>!important;
}

.price-table .recommended {
  background: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>;
}

.price-table .table-header .pricing-plan-name:after {
  background: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>!important;
}

.skills .skill-item .skill-bar .bar-inner .bar::before {
  background: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>;
}

.service-link-list li.active a, .service-link-list li a:hover {
  color: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>;
}

.service-link-list li a:after, .service-link-list li.active a:after {
  background: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>;
}

.project-info-list li span i {
  color: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>;
}

.news-sidebar-widget .widget_categories ul li a:before {
  color: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>;
}

.news-sidebar-widget .widget-search .search-form button {
   background-color: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>;
}

.wp-tag-cloud li:hover a {
  background: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>;
}

.block-quote {
  border-color: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>;
}

.blog-single-news .single-news-details .single-news-content .single-news-tag-social-area .single-news-share .social-icons li a {
  color: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>;
}

.blog-single-news .single-news-details .single-news-content .single-news-tag-social-area .single-news-tags ul li a:hover {
  background-color: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>;
      border-color: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>;
}

.blog-single-news .single-news-details .single-news-content .single-news-tag-social-area .single-news-share .social-icons li a:hover {
  background-color: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>;
}

.blog-single-news .single-news-details .single-news-content .entry-meta .admin {
  color: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>;
}

.input-box i {
  color: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>;
}

.header-searchbox-style-two .toggle-searchbox.show {
      border: 1px solid <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>;
}

.blog-page .search-custom #searchform-all div.input-box .fa-search {
  background: <?php echo esc_attr($enexus_redux_demo['main-color-1']); ?>;
}

.call-to-action .action-btn .cs-btn-one:hover {
    background: #fff;
}