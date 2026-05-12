<?php
    /**
     * The template for displaying Reviews pages.
     *
     * Template Name: Reviews 
     *
     * @package storefront
     */

get_header(); ?>



<header style="background-image: url('<?php the_field("section_1_bg_img"); ?>');">
    <h1> <?php the_field("section_1_tittle")?></h1>
</header>


<main class="reviews-container">
    <section class="reviews-header">
        <h2> <?php the_field("section_1_subtittle")?></h2>
        <p><?php the_field("section_1_content")?></p>
        <div class="overall-rating">
            <p><?php the_field("section_1_rating")?>
                <span class="rating-stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star-half-alt"></i>
                </span>
                <span class="rating-number">
                    <?php the_field("section_1_reviews_no")?>
                </span>
            </p>
        </div>
    </section>
    <div class="reviews-dashboard-section">

        <div class="dashboard-header">
            <h2>Reviews</h2>
            <span class="date-range">October 2024 - October 2025</span>
        </div>

        <div class="stats-container">

            <div class="stat-card total-reviews">
                <p class="stat-label">Total Reviews</p>
                <div class="stat-value">
                    <span class="number">10.0k</span>
                    <span class="growth-badge"><i class="fas fa-caret-up"></i> 21%</span>
                </div>
                <p class="stat-detail">Growth in reviews this year</p>
            </div>

            <div class="stat-card average-rating">
                <p class="stat-label">Average Rating</p>
                <div class="rating-display">
                    <span class="rating-number">4.7</span>
                    <span class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="far fa-star"></i>
                    </span>
                </div>
                <p class="stat-detail">Average rating on this year</p>
            </div>

            <div class="stat-card rating-breakdown">
                <div class="breakdown-item">
                    <span class="star-count">5</span>
                    <div class="bar-bg">
                        <div class="bar bar-5" style="width: 80%;"></div>
                    </div>
                    <span class="review-count">2.0k</span>
                </div>
                <div class="breakdown-item">
                    <span class="star-count">4</span>
                    <div class="bar-bg">
                        <div class="bar bar-4" style="width: 40%;"></div>
                    </div>
                    <span class="review-count">1.0k</span>
                </div>
                <div class="breakdown-item">
                    <span class="star-count">3</span>
                    <div class="bar-bg">
                        <div class="bar bar-3" style="width: 20%;"></div>
                    </div>
                    <span class="review-count">500</span>
                </div>
                <div class="breakdown-item">
                    <span class="star-count">2</span>
                    <div class="bar-bg">
                        <div class="bar bar-2" style="width: 8%;"></div>
                    </div>
                    <span class="review-count">200</span>
                </div>
                <div class="breakdown-item">
                    <span class="star-count">1</span>
                    <div class="bar-bg">
                        <div class="bar bar-1" style="width: 0%;"></div>
                    </div>
                    <span class="review-count">0k</span>
                </div>
            </div>

        </div>
    </div>





    <div class="testimonial-grid">


        <?php if (have_rows('section_2_repeater')) : ?>
        <?php while (have_rows('section_2_repeater')) : the_row(); ?>

        <div class="review-card">
            <div class="review-rating">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>

            <h3><?php the_sub_field("section_2_content");?></h3>
            <?php the_sub_field("section_2_sub_s0ntent");?>


            <div class="reviewer-info">

                <p class="reviewer-name"> <?php the_sub_field("section_2_name");?></p>
                <p class="review-date"> <?php the_sub_field("section_2_date_");?></p>

            </div>
        </div>

        <?php endwhile; ?>
        <?php endif; ?>




    </div>
    <div class="Section-review-4">

    <div class="section-review-4-tittle " style="background-image: url('<?php the_field("section_1_bg_img"); ?>');">
  <h1> <?php the_field("section_4_tittle")?></h1>
    </div>
       <?php if (have_rows('section__4_repeater')) : ?>
<div class="video-grid">
    <?php while (have_rows('section__4_repeater')) : the_row(); ?>
        <?php
        $url = get_sub_field("section__4_repeater_url");
        if (!$url) continue;

        $video_embed_html = '';

        // ===== YouTube / Shorts =====
        if (strpos($url, 'youtube.com') !== false || strpos($url, 'youtu.be') !== false) {
            $video_id = '';

            // YouTube Shorts link
            if (preg_match("#/shorts/([^/?\&]+)#", $url, $m_short)) {
                $video_id = $m_short[1];
            }

            // Regular YouTube link (?v=)
            if (empty($video_id)) {
                $parts = parse_url($url);
                if (!empty($parts['query'])) {
                    parse_str($parts['query'], $qs);
                    if (!empty($qs['v'])) {
                        $video_id = $qs['v'];
                    }
                }
            }

            // Shortened youtu.be link
            if (empty($video_id)) {
                if (preg_match("#youtu\.be/([^/\?&]+)#", $url, $m2)) {
                    $video_id = $m2[1];
                }
            }

            // Fallback regex
            if (empty($video_id)) {
                if (preg_match("/[\\?\\&]v=([^\\?\\&]+)/", $url, $m4)) {
                    $video_id = $m4[1];
                }
            }

            if ($video_id) {
                $embed_url = "https://www.youtube.com/embed/" . esc_attr($video_id)
                    . "?autoplay=1&mute=1&controls=0&loop=1&playlist=" . esc_attr($video_id)
                    . "&modestbranding=1&rel=0&disablekb=1";

                $video_embed_html = '
                    <div class="video-wrapper">
                        <iframe src="' . $embed_url . '" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
                    </div>';
            }
        }

        // ===== Instagram / Reels =====
        elseif (strpos($url, 'instagram.com') !== false) {
            $escaped_url = esc_attr($url);
            $video_embed_html = '
                <div class="video-wrapper">
                    <blockquote class="instagram-media" data-instgrm-permalink="' . $escaped_url . '" data-instgrm-version="12"></blockquote>
                    <script async defer src="//www.instagram.com/embed.js"></script>
                </div>';
        }

        // ===== Output =====
        if ($video_embed_html) :
        ?>
            <div class="video-item">
                <?php echo $video_embed_html; ?>
            </div>
        <?php endif; ?>
    <?php endwhile; ?>
</div>
<?php endif; ?>

    </div>

    <section class="cta-review">
        <h2><?php the_field("section_3_tittle")?></h2>
        <a href="/contact-us" class="cta-button">Book Your Appointment Today</a>
    </section>







    <?php
get_footer();