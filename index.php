<?php
/*
 * The Template for displaying all posts
 * 
 */
 $enexus_redux_demo = get_option('redux_demo');
get_header(); ?>

<?php if(isset($enexus_redux_demo['blog_image']['url']) && $enexus_redux_demo['blog_image']['url'] != ''){?>
    <section class="page-title-section" style="padding: 110px 0;
    background-color: #f8f8f8;
    background-image: url(<?php echo esc_url($enexus_redux_demo['blog_image']['url']);?>);
    color: #fff;">
<?php }else{?> 
    <section class="page-title-section">
<?php } ?>  
    <div class="container">
      <div class="row">
        <div class="col-xl-12 text-center">
          <h2 class="text-uppercase text-white mrb-10"><?php if(isset($enexus_redux_demo['blog_title']) && $enexus_redux_demo['blog_title'] != ''){?>
            <?php echo htmlspecialchars_decode(esc_attr($enexus_redux_demo['blog_title']));?>
        <?php }else{?>
            <?php echo esc_html__( 'Blog Right Sidebar', 'enexus' );
        }?></h2>
          <ul class="mb-0 justify-content-center">
            <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>" class="text-white"><?php echo esc_html__( 'Home', 'enexus' );?></a></li>
            <li class="breadcrumb-item text-primary-color"><?php if(isset($enexus_redux_demo['blog_title']) && $enexus_redux_demo['blog_title'] != ''){?>
                    <?php echo htmlspecialchars_decode(esc_attr($enexus_redux_demo['blog_title']));?>
                    <?php }else{?>
                    <?php echo esc_html__( 'Blog Right Sidebar', 'enexus' );
                    }
                    ?></li>
          </ul>
        </div>
      </div>
    </div>
  </section>
  <!-- Page Title End -->
  <!-- Service Details Section Start -->
  <div class="service-details-page pdt-110 pdb-90 blog-page">
    <div class="container">
      <div class="row">
        <div class="col-xl-8 col-lg-7">
          <div class="row">
            <?php 
                while (have_posts()): the_post();
            ?> 
              <div class="news-wrapper mrb-30">
                <?php if (has_post_thumbnail()) { ?>
                <div class="news-thumb">
                  <img class="img-full" src="<?php echo wp_get_attachment_url(get_post_thumbnail_id());?>" alt="">
                </div>
                <?php } ?>
                <div class="news-details">
                  <div class="news-meta">
                    <span class="admin"><?php echo esc_html__( 'By', 'enexus' );?> <?php the_author_posts_link(); ?></span> <span class="mrr-5 mrl-5">|</span> <?php the_time(get_option( 'date_format'));?> </div>
                  <div class="news-description mb-20">
                    <h4 class="the-title"><a href="<?php the_permalink();?>"><?php the_title();?></a></h4>
                    <p class="the-content"><?php if(isset($enexus_redux_demo['blog_excerpt'])){?>
                                    <?php echo esc_attr(enexus_excerpt2($enexus_redux_demo['blog_excerpt'])); ?>
                                    <?php }else{?>
                                    <?php echo esc_attr(enexus_excerpt2(40)); 
                                    }
                                    ?></p>
                  </div>
                  <div class="news-link">
                    <a href="<?php the_permalink();?>" class="cs-btn-one btn-sm"><?php if(isset($enexus_redux_demo['read_more'])){?>
                                        <?php echo htmlspecialchars_decode(esc_attr($enexus_redux_demo['read_more']));?>
                                        <?php }else{?>
                                        <?php echo esc_html__( 'Read more', 'enexus' );
                                        }
                                        ?> <i class="fa fa-angle-right mrl-5"></i></a>
                  </div>
                </div>
              </div>
            <?php endwhile; ?>
          </div>
          <div class="row">
            <div class="col-xl-12">
              <nav class="pagination-nav pdt-30">
                <?php enexus_pagination();?>
              </nav>
            </div>
          </div>
        </div>
        <div class="col-xl-4 col-lg-5 sidebar-right">
          <aside class="news-sidebar-widget">
            <?php get_sidebar();?>
          </aside>
        </div>
      </div>
    </div>
  </div>

<?php
    get_footer();
?>