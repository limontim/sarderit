<?php
/**
 * Template Name: Shop Sidebar
 * Description: A Page Template with a Page Builder design.
 *
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 3.4.0
 */

defined( 'ABSPATH' ) || exit;
 $enexus_redux_demo = get_option('redux_demo');
 global $product;
get_header(); ?>

<?php if(isset($enexus_redux_demo['shop_image']['url']) && $enexus_redux_demo['shop_image']['url'] != ''){?>
    <section class="page-title-section" style="padding: 110px 0;
    background-color: #f8f8f8;
    background-image: url(<?php echo esc_url($enexus_redux_demo['shop_image']['url']);?>);
    color: #fff;">
<?php }else{?> 
    <section class="page-title-section">
    <?php } ?>  
    <div class="container">
        <div class="row">
            <div class="col-xl-12 text-center">
                <h2 class="text-uppercase text-white mrb-10"><?php if(isset($enexus_redux_demo['shop_title']) && $enexus_redux_demo['shop_title'] != ''){?>
                    <?php echo htmlspecialchars_decode(esc_attr($enexus_redux_demo['shop_title']));?>
                    <?php }else{?>
                    <?php echo esc_html__( 'Our Shop', 'enexus' );
                    }
                    ?></h2>
                <ul class="mb-0 justify-content-center">
                    <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>" class="text-white"><?php echo esc_html__( 'Home', 'enexus' );?></a></li>
                    <li class="breadcrumb-item text-primary-color"><?php if(isset($enexus_redux_demo['shop_subtitle']) && $enexus_redux_demo['shop_subtitle'] != ''){?>
                    <?php echo htmlspecialchars_decode(esc_attr($enexus_redux_demo['shop_subtitle']));?>
                    <?php }else{?>
                    <?php echo esc_html__( 'shop', 'enexus' );
                    }
                    ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>

        <!-- shop-area start -->
        <section class="shop-area pt-100 pb-100 shop-sidebar">
            <div class="container">
                <div class="row">
                    
                    <div class="col-xl-8 col-lg-8">
                    <?php if(isset($enexus_redux_demo['shop_banner_image']['url']) && $enexus_redux_demo['shop_banner_image']['url'] != ''){?>
                        <div class="shop-banner mb-30">
                            <img src="<?php echo esc_url($enexus_redux_demo['shop_banner_image']['url']);?>" alt="">
                        </div>
                        <?php }else{ ?>
                        <div class="shop-banner mb-30">
                            <img src="<?php echo (get_template_directory_uri().'/assets/img/product/shop-banner.jpg');?>" alt="">
                        </div>
                        <?php } ?>
                        <!-- tab filter -->
                        <div class="row mb-40">
                            
                            <div class="col-xl-12 col-lg-6 col-md-6">
                                <div class="shop-tab f-left mb-30">
                                    <ul class="nav text-center" id="myTab" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home"
                                                aria-selected="true"><i class="fas fa-list-ul"></i> </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile"
                                                aria-selected="false"><i class="fas fa-th-large"></i></a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <!-- tab content -->
                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                                <div class="row">
                                    <?php $args = array(    
                                        'paged' => $paged,
                                        'post_type' => 'product',
                                        'posts_per_page' => $enexus_redux_demo['products_per_page'],
                                        );
                                    $wp_query = new WP_Query($args);
                                    while ( have_posts() ) : the_post(); 
                                    ?>
                                    <div class="col-lg-6 col-md-6">
                                        <div class="product-wrapper mb-50">
                                            <div class="product-img mb-25">
                                                <a href="<?php the_permalink();?>">
                                                    <img src="<?php echo wp_get_attachment_url(get_post_thumbnail_id());?>" alt="">
                                                    <img class="secondary-img" src="<?php echo esc_url($product_image);?>" alt="">
                                                </a>
                                                <div class="product-action text-center">
                                                    <a href="<?php echo htmlspecialchars_decode(esc_attr($enexus_redux_demo['page_cart']));?>" title="Shoppingb Cart">
                                                    <i class="flaticon-shopping-cart"></i>
                                                    </a>
                                                    <a href="<?php the_permalink();?>" title="Quick View">
                                                        <i class="flaticon-eye"></i>
                                                    </a>
                                                </div>
                                                <div class="sale-tag">
                                                    <?php echo apply_filters( 'woocommerce_sale_flash', '<span class="sale">' . __( 'Sale', 'woocommerce' ) . '</span>', $post, $product ); ?>
                                                </div>
                                            </div>
                                            <div class="product-content">
                                                <div class="pro-cat mb-10">
                                                    <?php  $categories = get_the_terms(get_the_ID(),'product_cat');
                                                      foreach( (array)$categories as $categorie){

                                                        $cat_name = $categorie->name;

                                                        $cat_slug = $categorie->slug; ?>

                                                        <a class="product-cat" href="<?php echo esc_url(home_url('/')); ?>?product_cat=<?php echo esc_attr($cat_slug);?>"><?php echo esc_attr($cat_name);?> </a>

                                                      <?php } ?>  
                                                </div>
                                                <h4>
                                                    <a href="<?php the_permalink();?>"><?php the_title();?></a>
                                                </h4>
                                                <div class="product-meta">
                                                    <div class="pro-price">
                                                        <?php echo $product->get_price_html(); ?>
                                                    </div>
                                                </div>
                                                <div class="shop-add-to-cart">
                                                    <?php 
                                                      /**
                                                       * woocommerce_after_shop_loop_item hook.
                                                       *
                                                       * @hooked woocommerce_template_loop_product_link_close - 5
                                                       * @hooked woocommerce_template_loop_add_to_cart - 10
                                                       */
                                                      do_action( 'woocommerce_after_shop_loop_item' );
                                                      ?>
                                                    </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endwhile ?>
                                </div>
                            </div>
                            <div class="tab-pane fade shop-list" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                                <?php $args = array(    
                                        'paged' => $paged,
                                        'post_type' => 'product',
                                        'posts_per_page' => $enexus_redux_demo['products_per_page'],
                                        );
                                    $wp_query = new WP_Query($args);
                                    while ( have_posts() ) : the_post(); 
                                    ?>
                                <div class="row">
                                    <div class="col-xl-5">
                                        <div class="product-wrapper mb-30">
                                            <div class="product-img">
                                                <a href="<?php the_permalink();?>">
                                                  <img src="<?php echo wp_get_attachment_url(get_post_thumbnail_id());?>" alt="">
                                                  <img class="secondary-img" src="<?php echo esc_url($product_image);?>" alt="">
                                                </a>
                                                <div class="sale-tag">
                                                  <?php echo apply_filters( 'woocommerce_sale_flash', '<span class="sale">' . __( 'Sale', 'woocommerce' ) . '</span>', $post, $product ); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-7">
                                        <div class="product-content pro-list-content pr-0 mb-50">
                                            <div class="pro-cat mb-10">
                                                <?php  $categories = get_the_terms(get_the_ID(),'product_cat');
                                                  foreach( (array)$categories as $categorie){

                                                    $cat_name = $categorie->name;

                                                    $cat_slug = $categorie->slug; ?>

                                                    <a class="product-cat" href="<?php echo esc_url(home_url('/')); ?>?product_cat=<?php echo esc_attr($cat_slug);?>"><?php echo esc_attr($cat_name);?> </a>

                                                <?php } ?> 
                                            </div>
                                            <h4>
                                                <a href="<?php the_permalink();?>"><?php the_title();?></a>
                                            </h4>
                                            <div class="product-meta mb-10">
                                                <div class="pro-price">
                                                    <?php echo $product->get_price_html(); ?>
                                                </div>
                                            </div>
                                            <p><?php if(isset($enexus_redux_demo['shop_excerpt'])){?>
                                                <?php echo esc_attr(enexus_excerpt($enexus_redux_demo['shop_excerpt'])); ?>
                                                <?php }else{?>
                                                <?php echo esc_attr(enexus_excerpt(50)); 
                                                }
                                                ?></p>
                                            <div class="shop-add-to-cart">
                                            <?php 
                                              /**
                                               * woocommerce_after_shop_loop_item hook.
                                               *
                                               * @hooked woocommerce_template_loop_product_link_close - 5
                                               * @hooked woocommerce_template_loop_add_to_cart - 10
                                               */
                                              do_action( 'woocommerce_after_shop_loop_item' );
                                              ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                            </div>
                        </div>
                        <div class="basic-pagination basic-pagination-2 text-center mt-20">
                            <?php enexus_pagination();?>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4">
                        <div class="sidebar-box">
                            <?php get_sidebar('shop');?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- shop-area end -->


<?php
get_footer();
?>