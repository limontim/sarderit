<?php
/**
 * Empty cart page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/cart/cart-empty.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 3.5.0
 */
$enexus_redux_demo = get_option('redux_demo');
defined( 'ABSPATH' ) || exit;?>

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
        	<?php if ( apply_filters( 'woocommerce_show_page_title', true ) ) : ?>
          <h2 class="text-uppercase text-white mrb-10"><?php echo esc_html__( 'Shoping Cart', 'enexus' )?></h2>
          <?php endif; ?>
          <ul class="mb-0 justify-content-center">
            <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>" class="text-white"><?php echo esc_html__( 'Home', 'enexus' );?></a></li>
            <li class="breadcrumb-item text-primary-color"><?php echo esc_html__( 'Cart', 'enexus' )?></li>
          </ul>
        </div>
      </div>
    </div>
  </section>

<?php
/*
 * @hooked wc_empty_cart_message - 10
 */
do_action( 'woocommerce_cart_is_empty' );

if ( wc_get_page_id( 'shop' ) > 0 ) : ?>
	<p class="return-to-shop">
		<a class="button wc-backward" href="<?php echo esc_url( apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) ) ); ?>">
			<?php esc_html_e( 'Return to shop', 'woocommerce' ); ?>
		</a>
	</p>
<?php endif; ?>
