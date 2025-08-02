<?php
/**
 * The Template for displaying all single posts
 */
$enexus_redux_demo = get_option('redux_demo');
get_header('style2'); ?>

<?php 
    while (have_posts()): the_post();
    $team_facebook = get_post_meta(get_the_ID(),'_cmb_team_facebook', true);
    $team_twitter = get_post_meta(get_the_ID(),'_cmb_team_twitter', true);
    $team_instagram = get_post_meta(get_the_ID(),'_cmb_team_linkedin', true);
    $team_google = get_post_meta(get_the_ID(),'_cmb_team_instagram', true);
    
    $team_job = get_post_meta(get_the_ID(),'_cmb_team_job', true);
?>

<section class="page-title-section">
    <div class="container">
      <div class="row">
        <div class="col-xl-12 text-center">
          <h2 class="text-uppercase text-white mrb-10"><?php the_title();?></h2>
          <ul class="mb-0 justify-content-center">
            <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>" class="text-white"><?php echo esc_html__( 'Home', 'enexus' );?></a></li>
            <li class="breadcrumb-item text-primary-color"><?php the_title();?></li>
          </ul>
        </div>
      </div>
    </div>
  </section>
  <!-- Page Title End -->
  <!-- Team Details Section Start -->
  <section class="team-details-page pdt-110 pdb-90">
    <div class="container">
      <div class="row">
        <div class="col-md-12 col-sm-12 col-lg-5">
          <?php if (has_post_thumbnail()) { ?>
          <div class="single-team-img">
            <img class="img-full" src="<?php echo wp_get_attachment_url(get_post_thumbnail_id());?>" alt="">
          </div>
          <?php } ?>
          <div class="team-member-info mrt-20">
            <h4 class="team-title mrb-5"><a href="<?php the_permalink();?>"><?php the_title();?></a></h4>
            <h6 class="designation text-gray f-weight-400">- <?php echo htmlspecialchars_decode(esc_attr($team_job));?></h6>
            <ul class="social-list list-sm clearfix mrt-20 mrb-md-50">
              <li><a href="<?php echo esc_url($team_facebook); ?>"><i class="fa fa-facebook"></i></a></li>
              <li><a href="<?php echo esc_url($team_twitter); ?>"><i class="fa fa-twitter"></i></a></li>
              <li><a href="<?php echo esc_url($team_instagram); ?>"><i class="fa fa-instagram"></i></a></li>
              <li><a href="<?php echo esc_url($team_google); ?>"><i class="fa fa-google-plus"></i></a></li>
            </ul>
          </div>
        </div>
        <?php the_content(); ?>
        <?php wp_link_pages(); ?>
      </div>
    </div>
  </section>
  <!-- About Section End -->
  <section class="call-to-action pdt-50 pdb-50 bg-gradient-color">
    <div class="container">
      <div class="row">
        <div class="col-md-8">
          <div class="subscribe-content">
            <?php if(isset($enexus_redux_demo['callto_title'])){?>
            <h3 class="text-white mrb-10 mrb-md-15 font-30"><?php echo htmlspecialchars_decode(esc_attr($enexus_redux_demo['callto_title']));?></h3>
            <?php } ?>
            <?php if(isset($enexus_redux_demo['callto_subtitle'])){?>
            <p class="text-white mrb-0 mrb-md-20"><?php echo htmlspecialchars_decode(esc_attr($enexus_redux_demo['callto_subtitle']));?></p>
            <?php } ?>
          </div>
        </div>
        <div class="col-md-4">
          <?php if(isset($enexus_redux_demo['callto_button'])){?>
          <div class="action-btn text-lg-right text-sm-left">
            <a href="<?php echo esc_url($enexus_redux_demo['callto_link']);?>" class="cs-btn-one btn-light mrt-10 f-weight-700"><?php echo htmlspecialchars_decode(esc_attr($enexus_redux_demo['callto_button']));?></a>
          </div>
          <?php } ?>
        </div>
      </div>
    </div>
  </section>
        <!-- blog-area end -->
<?php endwhile; ?>

<?php
get_footer();
?>