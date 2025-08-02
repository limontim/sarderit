<?php
/**
 * Checkout Form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/form-checkout.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 3.5.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$enexus_redux_demo = get_option('redux_demo'); ?>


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
				<h2 class="text-uppercase text-white mrb-10"><?php echo esc_html__( 'Our Shop', 'enexus' )?></h2>
				<ul class="mb-0 justify-content-center">
					<li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>" class="text-white"><?php echo esc_html__( 'Home', 'enexus' );?></a></li>
					<li class="breadcrumb-item text-primary-color"><?php echo esc_html__( 'Checkout', 'enexus' )?></li>
				</ul>
			</div>
		</div>
	</div>
</section>

<section class="coupon-area pt-100 pb-30">
	<div class="container">
		<div class="row">

			<?php
			do_action( 'woocommerce_before_checkout_form', $checkout );


// If checkout registration is disabled and not logged in, the user cannot checkout.
			if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
				echo esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'You must be logged in to checkout.', 'woocommerce' ) ) );
				return;
			}

			?>
			<form name="checkout" method="post" class="checkout woocommerce-checkout" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data">

				<?php if ( sizeof( $checkout->checkout_fields ) > 0 ) : ?>

					<?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>
					<div class="row">
						<div class="col-lg-6">
							<div class="checkbox-form">
								<?php do_action( 'woocommerce_checkout_billing' ); ?>
							</div>

							<div class="order-notes pb-80">
								<?php do_action( 'woocommerce_checkout_shipping' ); ?>
							</div>
						</div>

						<?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>


						<div class="col-lg-6">
							<div class="your-order mb-30 ">
								<h3 id="order_review_heading"><?php _e( 'Your order', 'woocommerce' ); ?></h3>

								<?php do_action( 'woocommerce_checkout_before_order_review' ); ?>

								<div id="order_review" class="woocommerce-checkout-review-order">
									<?php do_action( 'woocommerce_checkout_order_review' ); ?>
								</div>
							</div>
						</div>
					</div>
					<?php do_action( 'woocommerce_checkout_after_order_review' ); ?>
				<?php endif; ?>
			</form>
			<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>
		</div>
	</div>
</section>