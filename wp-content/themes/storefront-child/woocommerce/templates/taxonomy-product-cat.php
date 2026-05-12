<?php
defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

do_action( 'woocommerce_before_main_content' );

// Display category description
if ( is_product_category() ) {
    $term = get_queried_object();
    echo '<div class="custom-category-content">';
    echo '<h2>' . esc_html( $term->name ) . '</h2>';
    echo '<p>' . esc_html( term_description( $term->term_id, 'product_cat' ) ) . '</p>';
    echo '</div>';
}

if ( woocommerce_product_loop() ) {

    do_action( 'woocommerce_before_shop_loop' );

    woocommerce_product_loop_start();

    if ( wc_get_loop_prop( 'total' ) ) {
        while ( have_posts() ) {
            the_post();

            do_action( 'woocommerce_shop_loop' );

            wc_get_template_part( 'content', 'product' );
        }
    }

    woocommerce_product_loop_end();

    do_action( 'woocommerce_after_shop_loop' );

} else {
    do_action( 'woocommerce_no_products_found' );
}

do_action( 'woocommerce_after_main_content' );

get_footer( 'shop' );
