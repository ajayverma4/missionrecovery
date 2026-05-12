<?php
/**
 * The template for displaying Appointment pages.
 *
 * Template Name: Appointment
 *
 * @package storefront
 */

get_header(); ?>

<div id="primary" class="content-area about-section">
    <main id="main" class="site-main" role="main">

        <?php
			while ( have_posts() ) :
				the_post();?>

   <div class="appointment-bo">
         <div class="row">
            <div class=" appointmm col-md-6">
                <div class="appointment-left-section">
                    <h2><?php the_field("section_1_title");?></h2>
                    <div class="appointment-form">
                        <?php the_content();?>
                    </div>
                </div>

            </div>
            <div class="col-md-6">

                <div class="appointment-right-sectio">
                    <img src=" <?php the_field("appointment_img");?>" alt="">
                </div>




            </div>



            <div class="contact-section-2">
                <img src="<?php the_field("contact_image");?>" alt="">
            </div>



   </div>
   </div>
            <?php
			endwhile; // End of the loop.
			?>

    </main><!-- #main -->
</div><!-- #primary -->

<?php
get_footer();