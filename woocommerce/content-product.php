<?php
/**
 * The template for displaying product content within loops
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 3.6.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

// Ensure visibility.
if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}
$enexus_redux_demo = get_option('redux_demo');
$product_image = get_post_meta(get_the_ID(),'_cmb_product_image', true);
?>
<div class="col-lg-4 col-md-6 product-item card-container">
  <div class="product-wrapper mb-50">
    <div class="product-img mb-25">
      <?php
  /**
   * woocommerce_before_shop_loop_item hook.
   *
   * @hooked woocommerce_template_loop_product_link_open - 10
   */
  do_action( 'woocommerce_before_shop_loop_item' ); 

  /**
   * woocommerce_before_shop_loop_item_title hook.
   *
   * @hooked woocommerce_show_product_loop_sale_flash - 10
   * @hooked woocommerce_template_loop_product_thumbnail - 10
   */
  do_action( 'woocommerce_before_shop_loop_item_title' );?>

  <img class="secondary-img" src="<?php echo esc_url($product_image);?>" alt="">
  <div class="product-action text-center">
      <a title="Shoppingb Cart" href="<?php echo htmlspecialchars_decode(esc_attr($enexus_redux_demo['page_cart']));?>"> 
        <i class="flaticon-shopping-cart"></i> 
      </a> 
      <a href="<?php the_permalink();?>"> 
        <i class="flaticon-eye"></i> 
      </a> 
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
  <h4 class="shop"><a href="<?php the_permalink();?>"><?php the_title(); ?></a></h4>

  <div class="product-meta">
      <div class="pro-price">

    <?php 

  /**
   * woocommerce_after_shop_loop_item_title hook.
   *
   * @hooked woocommerce_template_loop_rating - 5
   * @hooked woocommerce_template_loop_price - 10
   */
  do_action( 'woocommerce_after_shop_loop_item_title' ); ?>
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
