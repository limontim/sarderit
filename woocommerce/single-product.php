<?php
/**
 * The Template for displaying all single products
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://docs.woocommerce.com/document/template-structure/
 * @package     WooCommerce/Templates
 * @version     1.6.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

get_header(); ?>

<?php while ( have_posts() ) : the_post(); 
?>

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
							<h2 class="text-uppercase text-white mrb-10"><?php echo esc_html__( 'Our Shop', 'enexus' )?></h2>
							<ul class="mb-0 justify-content-center">
								<li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>" class="text-white"><?php echo esc_html__( 'Home', 'enexus' );?></a></li>
								<li class="breadcrumb-item text-primary-color"><?php echo esc_html__( 'Shop Details', 'enexus' )?></li>
							</ul>
						</div>
					</div>
				</div>
			</section>

			<section class="shop-details-area pdt-110 pdb-90">
				<div class="container">

					<?php wc_get_template_part( 'content', 'single-product' ); ?>

				</div>
			</section>


	<?php endwhile; // end of the loop. ?>


<?php
get_footer();

/* Omit closing PHP tag at the end of PHP files to avoid "headers already sent" issues. */
