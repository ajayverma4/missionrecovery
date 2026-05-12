<?php

/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after
 *
 * @package storefront
 */

?>

</div><!-- .col-full -->
</div><!-- #content -->

<?php do_action('storefront_before_footer'); ?>

<div class="footer-up-sec" style="background-image:url('<?php the_field('footer_up_bgbackground', "options"); ?>');">


	<div class="footer-up col-full">
		<div class="col-four"><?php the_field("footer_up_col_first", "options") ?></div>
		<div class="col-four">

			<div class="loc-icon">
				<img src="<?php the_field("footer_up_col-2_icon", "options") ?>" />
				<div class="loc-title">
					<?php the_field("footer_up_col-2_description", "options") ?>
				</div>
			</div>
		</div>
		<div class="col-four">
			<div class="phone-icon">
				<img src="<?php the_field("footer_up_col-3_icon", "options") ?>" />
				<div class="email-1">
					<?php the_field("footer_up_col-3_email", "options") ?>
					</div>

					<div class="email-2">

					<?php the_field("footer_up_col-3_email-2", "options") ?>
				</div>
			</div>
		</div>
		<div class="col-four">
			<div class="loc-icon">
				<img src="<?php the_field("footer_up_col-4_icon", "options") ?>" />
				<div class="phone-1">
					<?php the_field("footer_up_col-4__phone", "options") ?>
					</div>
					<div class="phone-2">

					<?php the_field("footer_up_col-4_phone-2", "options") ?>
				</div>
			</div>
		</div>
	</div>
</div>



<footer id="colophon" class="site-footer" role="contentinfo">
	<div class="col-full">

		<?php
		/**
		 * Functions hooked in to storefront_footer action
		 *
		 * @hooked storefront_footer_widgets - 10
		 * @hooked storefront_credit         - 20
		 */
		do_action('storefront_footer');
		?>

	</div><!-- .col-full -->
</footer><!-- #colophon -->

<?php do_action('storefront_after_footer'); ?>

</div><!-- #page -->

<?php wp_footer(); ?>

<script type="text/javascript" src="//code.jquery.com/jquery-1.11.0.min.js"></script>
<script type="text/javascript" src="//code.jquery.com/jquery-migrate-1.2.1.min.js"></script>

<script type='text/javascript' src='<?php bloginfo('template_directory'); ?>/js/slick.min.js' id='waypoints-js'>
</script>

<script type='text/javascript' src='<?php bloginfo('template_directory'); ?>/js/bootstrap.min.js' id='waypoints-js'>
</script>


<script type='text/javascript' src='<?php bloginfo('template_directory'); ?>/js/scripts.js' id='waypoints-js'>
</script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init();
</script>


<script>
	document.addEventListener("DOMContentLoaded", function () {
  const boxes = document.querySelectorAll(".img-box");

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add("active", entry.target.dataset.animate);
      }
    });
  }, { threshold: 0.2 });

  boxes.forEach(box => {
    observer.observe(box);
  });
});

</script>

</body>

</html>