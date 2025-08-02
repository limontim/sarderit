<?php
/**
 * Cart Page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/cart/cart.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 3.8.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_cart' ); 
$enexus_redux_demo = get_option('redux_demo'); 
?>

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
				<h2 class="text-uppercase text-white mrb-10"><?php echo esc_html__( 'Shoping Cart', 'enexus' )?></h2>
				<ul class="mb-0 justify-content-center">
					<li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>" class="text-white"><?php echo esc_html__( 'Home', 'enexus' );?></a></li>
					<li class="breadcrumb-item text-primary-color"><?php echo esc_html__( 'Cart', 'enexus' )?></li>
				</ul>
			</div>
		</div>
	</div>
</section>

<div class="cart-area pt-100 pb-80">
	<div class="container">
		<div class="row">
			<div class="col-12">
				<form action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">

					<?php do_action( 'woocommerce_before_cart_table' ); ?>

					<div class="table-content table-responsive">

						<table class="table" cellspacing="0">
							<thead>
								<tr>
									<th class="product-thumbnail"><?php _e( 'IMAGE', 'woocommerce' ); ?></th>
									<th class="cart-product-name"><?php _e( 'PRODUCT NAME', 'woocommerce' ); ?></th>
									<th class="product-price"><?php _e( 'UNIT PRICE', 'woocommerce' ); ?></th>
									<th class="product-quantity"><?php _e( 'QUANTITY', 'woocommerce' ); ?></th>
									<th class="product-subtotal"><?php _e( 'TOTAL', 'woocommerce' ); ?></th>
									<th class="product-remove"><?php _e( 'REMOVE', 'woocommerce' ); ?></th>
								</tr>
							</thead>
							<tbody>
								<?php do_action( 'woocommerce_before_cart_contents' ); ?>

								<?php
								foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
									$_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
									$product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

									if ( $_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters( 'woocommerce_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
										$product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
										?>
										<tr class="<?php echo esc_attr( apply_filters( 'woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key ) ); ?>">



											<td class="product-thumbnail">
												<?php
												$thumbnail = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image(), $cart_item, $cart_item_key );

												if ( ! $product_permalink ) {
													echo $thumbnail;
												} else {
													printf( '<a href="%s">%s</a>', esc_url( $product_permalink ), $thumbnail );
												}
												?>
											</td>

											<td class="product-name" data-title="<?php _e( 'Product', 'woocommerce' ); ?>">
												<?php
												if ( ! $product_permalink ) {
													echo apply_filters( 'woocommerce_cart_item_name', $_product->get_title(), $cart_item, $cart_item_key ) . '&nbsp;';
												} else {
													echo apply_filters( 'woocommerce_cart_item_name', sprintf( '<a href="%s">%s</a>', esc_url( $product_permalink ), $_product->get_title() ), $cart_item, $cart_item_key );
												}

							// Meta data
												echo WC()->cart->get_item_data( $cart_item );

							// Backorder notification
												if ( $_product->backorders_require_notification() && $_product->is_on_backorder( $cart_item['quantity'] ) ) {
													echo '<p class="backorder_notification">' . esc_html__( 'Available on backorder', 'woocommerce' ) . '</p>';
												}
												?>
											</td>

											<td class="product-price" data-title="<?php _e( 'Price', 'woocommerce' ); ?>">
												<?php
												echo apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key );
												?>
											</td>

											<td class="product-quantity" data-title="<?php _e( 'Quantity', 'woocommerce' ); ?>">
												<?php
												if ( $_product->is_sold_individually() ) {
													$product_quantity = sprintf( '1 <input type="hidden" name="cart[%s][qty]" value="1" />', $cart_item_key );
												} else {
													$product_quantity = woocommerce_quantity_input( array(
														'input_name'  => "cart[{$cart_item_key}][qty]",
														'input_value' => $cart_item['quantity'],
														'max_value'   => $_product->backorders_allowed() ? '' : $_product->get_stock_quantity(),
														'min_value'   => '0'
													), $_product, false );
												}

												echo apply_filters( 'woocommerce_cart_item_quantity', $product_quantity, $cart_item_key, $cart_item );
												?>
											</td>

											<td class="product-subtotal" data-title="<?php _e( 'Total', 'woocommerce' ); ?>">
												<?php
												echo apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal( $_product, $cart_item['quantity'] ), $cart_item, $cart_item_key );
												?>
											</td>
											<td class="product-remove">
												<?php
												echo apply_filters( 'woocommerce_cart_item_remove_link', sprintf(
													'<a href="%s" class="remove" title="%s" data-product_id="%s" data-product_sku="%s"><i class="fa fa-times"></i></a>',
													esc_url( WC()->cart->get_remove_url( $cart_item_key ) ),
													__( 'Remove this item', 'woocommerce' ),
													esc_attr( $product_id ),
													esc_attr( $_product->get_sku() )
												), $cart_item_key );
												?>
											</td>
										</tr>
										<?php
									}
								}

								do_action( 'woocommerce_cart_contents' );
								?>
								<tr>
									<td colspan="6" class="actions">

										<?php if ( wc_coupons_enabled() ) { ?>

											<div class="coupon">

												<input type="text" name="coupon_code" class="input-text" id="coupon_code" value="" placeholder="<?php esc_attr_e( 'Coupon code', 'woocommerce' ); ?>" /> <input type="submit" class="m-b15 site-button text-uppercase" name="apply_coupon" value="<?php esc_attr_e( 'Apply Coupon', 'woocommerce' ); ?>" />

												<?php do_action( 'woocommerce_cart_coupon' ); ?>
											</div>
										<?php } ?>

										<input type="submit" class="m-b15 site-button m-r15 update-cart text-uppercase" name="update_cart" value="<?php esc_attr_e( 'Update Cart', 'woocommerce' ); ?>" />

										<?php do_action( 'woocommerce_cart_actions' ); ?>

										<?php wp_nonce_field( 'woocommerce-cart' ); ?>
									</td>
								</tr>

								<?php do_action( 'woocommerce_after_cart_contents' ); ?>
							</tbody>
						</table>
					</div>
					<?php do_action( 'woocommerce_after_cart_table' ); ?>

				</form>
			</div>
			<div class="col-md-5 ml-auto">
				<div class="cart-page-total">

					<?php do_action( 'woocommerce_cart_collaterals' ); ?>

				</div>
			</div>

		</div>

	</div>

</div>
</div>


<?php do_action( 'woocommerce_after_cart' ); ?>
