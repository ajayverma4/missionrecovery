<?php

/**
 * The template for displaying contact pages.
 *
 * Template Name: about
 *
 * @package storefront
 */

get_header(); ?>


<div id="primary" class="content-area about-section">
    <main id="main" class="site-main" role="main">


        <?php
        while (have_posts()) :
            the_post(); ?>




        <div class="home-banner-slider-section"
            style="background-image:url('<?php the_field('section_1_header_background_image'); ?>');">

        

                <div class="main-banner-section">

                    <div class="home-banner-row-1">

                        <div class="about-cus-col-second">
                            <div class="author-right-box">
                                <div class="about-author-title">

                                    <img src="<?php the_field("section_1_header_left_icon") ?>" />

                                    <div class="author-title ">

                                        <?php the_field("section_1_header_title") ?>

                                    </div>

                                    <img src="<?php the_field("section_1_header_left_icon") ?>" class="rotate-icon" />

                                </div>

                                <div class="author-content">
                                    <?php the_field("section_1_header_content") ?>
                                </div>
                                <a href="<?php the_field("section_1_button_url") ?>">
                                    <div class="button-shop">
                                        <?php the_field("section_1_button") ?>

                                    </div>

                                </a>
                            </div>
                        </div>
                    </div>


                </div>
            

        </div>

        <div class="about-bg-color">
            <div class="about-section-6">
                <div class="container">
                    <div class="about-sec-6 row">
                        <div class="col-12 col-lg-6 about-section-6-left">
                            <img src="<?php the_field("about_section_6_left_img"); ?>" alt="">
                        </div>
                        <div class="col-12  col-lg-6 about-section-6-right">
                            <a href="">ABOUT US </a>
                            <h2><?php the_field("about_section_6_tittle"); ?></h2>
                            <?php the_field("about_section_6_content"); ?>

                            <div class="row about-section-6-desc">
                                <?php if (have_rows('about_section_6_repeater')) : ?>
                                <?php while (have_rows('about_section_6_repeater')) : the_row(); ?>
                                <div class="col-md-6 about_section_6-repeater-description">


                                    <h5><?php the_sub_field("about_section_6_repeater_tittle");?></h5>

                                    <?php the_sub_field("about_section_6_repeater_content");?>



                                </div>
                                <?php endwhile; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>






            <div class="col-full">

                <div class="about-page-bg-solor">

                    <div class="row about-section-2">
                        <div class="col-md-6 about-section-2-right">

                            <h2><?php the_field("section_2_title"); ?></h2>
                            <?php the_field("section_2_content"); ?>
                            <div class="about-section-2-"></div>
                        </div>

                        <div class=" col-md-6 about-section-2-left">
                            <img src="<?php the_field("section_2_image"); ?>" alt="">
                        </div>

                    </div>
                    <div class="about-section-2 about-section-3">

                        <div class="col-md-6 about-section-2-left about-section-3-right">
                            <?php the_field("section_3_image"); ?>
                        </div>

                        <div class="col-md-6 about-section-2-right about-section-3-left">
                            <h2><?php the_field("section_3_title"); ?></h2>
                            <?php the_field("section_3_content"); ?>
                            <div class="about-section-2-"></div>
                        </div>



                    </div>


                    <div class="about-section-4">
                        <div class="about-section-4-right about-section-2-right">
                            <h2><?php the_field("section_4_title"); ?></h2>
                            <?php the_field("section_4_content"); ?>
                            <div class="about-section-2-"></div>
                        </div>

                        <div class="about-section-4-left">
                            <img src="<?php the_field("section_4_image"); ?>" alt="">
                        </div>

                    </div>

                    <div class="about-section-5 ">
                        <div class="about-section-5-right about-section-2-right">
                            <h2><?php the_field("section_5_title"); ?></h2>
                            <?php the_field("section_5_content"); ?>
                            <div class="about-section-2-"></div>
                        </div>

                        <div class="about-section-5-left">
                            <img src="<?php the_field("section_5_image"); ?>" alt="">
                        </div>


                    </div>

                </div>


            </div>
        </div>



        <?php endwhile;  ?>


    </main><!-- #main -->
</div><!-- #primary -->


<?php
get_footer();