<?php
    /**
     * The template for displaying services pages.
     *
     * Template Name: services
     *
     * @package storefront
     */

get_header(); ?>

<div class="services section-1">

    <div class="services-bg-img"> </div>
    <img src="<?php the_field("services_header_bg_img")?>" />

    <div class="services-tittle">
        <div class="col-full">
        <h2> <?php the_field("services_header_tittle")?></h2>
    </div>
    </div>

</div>

<div class="col-full">
    <div class="services-content">
        <?php the_field("services_header_content")?>
    </div>



    <div class="services-section-2">


        <div class="services-tittle-section-2">
            <h3> <?php the_field("services__tittle_")?></h3>
        </div>
    </div>



    <div class="image-grid">
        <?php if (have_rows('services__repeater')): $i = 1; ?>
        <?php while (have_rows('services__repeater')): the_row(); ?>

        <div class="img-box gradient-<?php echo $i; ?> anim-<?php echo $i; ?>">
            <div class="img-shadow">

                <img src="<?php the_sub_field("services__repeater_img"); ?>" alt="">

                <div class="image-repater-content">
                    <div class="tittle-hover">
                        <h4><?php the_sub_field("services__repeater_tittle"); ?></h4>
                    </div>
                    <a href="<?php the_sub_field("services__repeater_url"); ?>">Explore More</a>
                </div>
                <div class="services-bg-img"> </div>
            </div>

        </div>



        <?php $i++;endwhile; ?>
        <?php endif; ?>
    </div>


    <div class=" service-section-3">

        <div class="row">
            <div class="box-right col-md-6    ">
                <div class="service-slider">
                    <div class="service-slider-tittle">
                        <h3> <?php the_field("section-2-title")?></h3>
                    </div>
                    <?php the_field("section-2-content")?>

                </div>
            </div>
            <div class="box  col-md-6   ">
                <div class="service-sliderssss">
                    <?php if (have_rows('section-2-right-content-repeater')) : ?>
                    <?php while (have_rows('section-2-right-content-repeater')) : the_row(); ?>
                    <div class="section-2-right-content-repeater-description">
                        <h3>#</h3>

                        <?php the_sub_field("section-2-right-reviews");?>
                        <div class="review-section">
                            <img src="<?php the_sub_field("section-2-right-content-repeater-img"); ?>" alt="">
                            <h2> <?php the_sub_field("section-2-right-content-repeater-name");?></h2>
                            <div class="name-content">
                                <?php the_sub_field("section-2-right-content-repeater-content");?>
                            </div>
                        </div>



                    </div>
                    <?php endwhile; ?>
                    <?php endif; ?>
                </div>

            </div>
        </div>



    </div>
</div>





<?php
get_footer();