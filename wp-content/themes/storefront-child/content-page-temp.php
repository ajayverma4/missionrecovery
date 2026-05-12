<?php

/**
 * The template used for displaying page content in page.php
 *
 * @package storefront
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>








	<div class="account-section">

		<div class="left-account">


			<div class="toggle-account-button">
				<div class="signup-btn" id="login-btn">
					Login
				</div>
				<div class="signup-btn" id="signup-btn">
					Singup
				</div>


			</div>


			<?php
			/**
			 * Functions hooked in to storefront_page add_action
			 *
			 * @hooked storefront_page_header          - 10
			 * @hooked storefront_page_content         - 20
			 */
			do_action('storefront_page');
			?>
		</div>
		<div class="right-account">
			dsfdf
		</div>

	</div>


















	<?php
	/**
	 * Functions hooked in to storefront_page add_action
	 *
	 * @hooked storefront_page_header          - 10
	 * @hooked storefront_page_content         - 20
	 */
	// do_action( 'storefront_page' ); 
	?>
</article><!-- #post-## -->