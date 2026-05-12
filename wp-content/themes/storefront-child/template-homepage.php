<?php

    /**
     * The template for displaying the homepage.
     *
     * This page template will display any functions hooked into the `homepage` action.
     * By default this includes a variety of product displays and the page content itself. To change the order or toggle these components
     * use the Homepage Control plugin.
     * https://wordpress.org/plugins/homepage-control/
     *
     * Template name: Homepage
     *
     * @package storefront
     */

get_header(); ?>


<!--------Homepage-banner-slider-start---------->


<div class="section-1-bg-img" style="background-image:url('<?php the_field('homepage_first_secttion_image'); ?>');">
    <img src="<?php the_field("homepage_first_secttion_image")?>" style="width: 100%; visibility: hidden" />

    <div class="main-banner-section">
        <div class="container">
            <div class="row">
                <div class=" col-12 col-md-5 ml-auto">
                    <div class="author-right-box">
                        <div class="author-title">
                            <?php the_field("Author_title")?>
                        </div>
                        <div class="author-content">
                            <?php the_field("author_Content")?>
                        </div>
                        <a href="<?php the_field("shop_now_url")?>">
                            <div class="button-shop">
                                <?php the_field("shop_now_button")?>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="home-banner-slider-section" style="background-image:url('<?php the_field('section_1_bg_img'); ?>');">

    <div class="container">
        <div class="our-puspose-section">

            <div class="row">

                <div class=" our-puspose-section-left col-12  col-md-6">
                    <div class="our-puspose-title feature-title">
                        <?php the_field("about_heading")?>
                    </div>
                    <div class="our-purpose-subtitle feature-subtitle">
                        <?php the_field("about_content")?>
                    </div>
                </div>
                <div class=" our-puspose-section-right col-12 col-md-6">
                    <div class="our-purpose-subtitle feature-subtitle">
                        <?php the_field("about_content_2")?>
                    </div>
                </div>
            </div>


        </div>

    </div>
    <a href="<?php the_field("about_button_url")?>" class="anchor-btn">
        <div class="uncover-story-btn">
            <?php the_field("about_button_text")?>
        </div>
    </a>
</div>

<!--------Homepage-banner-slider-end---------->



<div id="primary" class="content-area">
    <main id="main" class="site-main" role="main">

        <div class="col-full">

            <?php
                /**
                 * Functions hooked in to homepage action
                 *
                 * @hooked storefront_homepage_content      - 10
                 * @hooked storefront_product_categories    - 20
                 * @hooked storefront_recent_products       - 30
                 * @hooked storefront_popular_products      - 50
                 * @hooked storefront_featured_products     - 40
                 * @hooked storefront_on_sale_products      - 60
                 * @hooked storefront_best_selling_products - 70
                 */
                // do_action( 'homepage' );
            ?>

            <div class="home-section-4">
                <h2><?php the_field("section_2_title"); ?></h2>
                <?php the_field("section_2_content"); ?>
                <div class="home-section-4-description">
                    <?php if (have_rows('section_2_repeater')): ?>
                    <?php while (have_rows('section_2_repeater')): the_row(); ?>
                    <div class="home-section-4-image">
                        <a href="<?php the_sub_field("section_2_repeater_url"); ?>">
                            <img src="<?php the_sub_field("section_2_repeater_image"); ?>" alt="">
                        </a>

                        <div class="fea-box">
                            <div class="fea-category-title">
                                <?php the_sub_field("title"); ?>
                            </div>

                            <a href="<?php the_sub_field("url"); ?>">
                                <div class="base-btn">
                                    <?php the_sub_field("button"); ?>
                                </div>

                            </a>
                        </div>
                    </div>
                    <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>


        <div class="Arrive-secion" style="background-image:url('<?php the_field('arrivals_background'); ?>');">

            <h2><?php the_field("new_arrivals"); ?></h2>

            <p><?php the_field("arrivals_subtitle"); ?></p>

            <a href="<?php the_field("shop_now_url")?>">
                <div class="button-shop">
                    <?php the_field("shop_now_button")?>
                </div>
            </a>

        </div>


        <div class="col-full">
            <div class="container home-section-5">
                <h2 data-aos="fade-left" data-aos-anchor="#example-anchor" data-aos-offset="500"
                    data-aos-duration="500"><?php the_field("gallery_title"); ?></h2>
                <div class="row">
                    <div class="home-section-5-left">
                        <?php if (have_rows('gallery_repeater')): ?>
                        <?php while (have_rows('gallery_repeater')): the_row(); ?>
                        <div data-aos="fade-up" data-aos-duration="3000"
                            class="home-section-5-image-1 home-section-5-description">
                            <img src="<?php the_sub_field("gallery_images"); ?>" alt="">
                        </div>
                        <?php endwhile; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>



        <div class="Arrive-fea-btm"
            style="background-image:url('<?php the_field('bottom_feature_section_bgimage'); ?>');">


            <div class="col-full fea-thumb-sec">

                <div class="fea-thumb-box">
                    <h2><?php the_field("bottom_feature_section_title")?></h2>

                    <?php the_field("bottom_feature_section_description")?>

                    <a href="<?php the_field("bottom_feature_section_button_url")?>">
                        <div class="button-shop">
                            <?php the_field("bottom_feature_section_button")?>

                        </div>

                    </a>
                </div>
            </div>

        </div>



        <section class="home-blog-section">
            <div class="our-puspose-section">
                <div class="our-puspose-title feature-title">
                    <?php the_field("blog_heading")?>
                </div>
                <div class="our-purpose-subtitle feature-subtitle">
                    <?php the_field("blog_subheading")?>
                </div>
            </div>

            <div class="home-banner-row-2">
                <?php
                    $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
                    $args  = [
                        'post_type' => 'post',
                        'order'     => 'DESC',
                        'orderby'   => 'ID',
                    ];

                    $the_query = new WP_Query($args);
                    if ($the_query->have_posts()) {
                        while ($the_query->have_posts()) {
                        $the_query->the_post(); ?>

                <div class="home-banner-blog cus-col">
                    <article>
                        <a href="/about-us/">
                            <div itemprop="thumbnailUrl" class="card-image">
                                <?php the_post_thumbnail()?>
                            </div>
                        </a>
                    </article>

                    <div class="blog-content-box">
                        <div class="fea-blog-title">
                            <b> <?php the_title()?></b>

                            <span class="blog-fea-subtitle"> <?php the_field("add_subtitle")?></span>
                        </div>
                        <?php the_content()?>

                    </div>

                </div>
                <?php
                    }
                    } else {
                        // no posts found
                    }
                    /* Restore original Post Data */
                wp_reset_postdata(); ?>



            </div>


        </section>


        <div class="col-full">

            <div class="section-6">
                <div class="results">
                    <div class="row">
                        <div class="col-12 col-lg-6">
                            <div class="Section-6-left-dis">
                                <?php the_field("section_6_right_tittle")?>
                                <h4> <?php the_field("section_6_right_subtittle")?></h4>
                                <div class="Section-6-left-content">
                                    <?php the_field("section_6_right_content")?>
                                </div>
                            </div>


                        </div>
                        <div class="col-12 col-lg-6">

                            <div class="section-6-right-descr">
                                <?php if (have_rows('section_6_repeater')) : ?>
                                <?php while (have_rows('section_6_repeater')) : the_row(); ?>
                                <div class="section_6_repeater-description">
<a href="<?php the_sub_field("section_6_repeater_url"); ?>">


                                    <img src="<?php the_sub_field("section_6_repeater_img"); ?>" alt="">

                                    <h4><?php the_sub_field("section_6_repeater_tittle"); ?></h4>
                                    <?php the_sub_field("section_6_repeater_content"); ?>

                                    </a>
                                </div>

                                <?php endwhile; ?>
                                <?php endif; ?>



                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="section-4">
                <div class="row">
                    <div class="left col-12 col-lg-6">
                        <h2> <?php the_field("section_4_left_tittle")?></h2>
                        <?php the_field("section_4_left_content")?>
                    </div>
                    <div class=" right col-12 col-lg-6">
                        <img src=" <?php the_field("section_4_right_img")?>" alt="">
                    </div>
                </div>
            </div>

            <div class="home-section-2">
                <div class="home-section-2-left">
                    <?php if (have_rows('section_5_repeater')): ?>
                    <?php while (have_rows('section_5_repeater')): the_row(); ?>
                    <div class="client-review-image">
                        <img src="<?php the_sub_field("client_image"); ?>" />

                    </div>
                    <?php endwhile; ?>
                    <?php endif; ?>
                </div>
                <div class="home-section-2-right">
                    <?php if (have_rows('section_5_repeater')): ?>
                    <?php while (have_rows('section_5_repeater')): the_row(); ?>
                    <div>
                        <div class="home-section-2-right-description">
                            <div class="home-section-2-right-heading">
                                <h2><?php the_sub_field("heading"); ?></h2>
                                <span><?php the_sub_field("title"); ?></span>
                            </div>
                            <img src="<?php the_sub_field("icon"); ?>" alt="">
                        </div>
                        <div class="home-section-2-right-description-bottom">
                            <img src="<?php the_sub_field("image"); ?>" alt="">
                            <div class="home-section-2-right-bottom">
                                <?php the_sub_field("content"); ?>
                                <div class="home-section-2-name">
                                    <div class="home-section-2-line"></div>
                                    <span><?php the_sub_field("name"); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
















        </div>

<!-- 
        <div class="appointment-section">

            <div class="row">
                <div class="col-8 appointment-left">
                    <h3>Book Your Appointment Today for a Healthier Tomorrow.</h3>
                </div>
                <div class="col-2">
                    <a href="<?php the_field("shop_now_url")?>">
                        <div class="button-shop">
                            <?php the_field("shop_now_button")?>
                        </div>
                    </a>
                </div>
            </div>

        </div> -->



    </main><!-- #main -->
</div><!-- #primary -->
<?php
get_footer();   