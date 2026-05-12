<?php
/**
 * Storefront engine room
 *
 * @package storefront
 */

/**
 * Assign the Storefront version to a var
 */
$theme              = wp_get_theme( 'storefront' );
$storefront_version = $theme['Version'];

/**
 * Set the content width based on the theme's design and stylesheet.
 */
if ( ! isset( $content_width ) ) {
	$content_width = 980; /* pixels */
}

$storefront = (object) array(
	'version'    => $storefront_version,

	/**
	 * Initialize all the things.
	 */
	'main'       => require 'inc/class-storefront.php',
	'customizer' => require 'inc/customizer/class-storefront-customizer.php',
);

require 'inc/storefront-functions.php';
require 'inc/storefront-template-hooks.php';
require 'inc/storefront-template-functions.php';
require 'inc/wordpress-shims.php';

if ( class_exists( 'Jetpack' ) ) {
	$storefront->jetpack = require 'inc/jetpack/class-storefront-jetpack.php';
}

if ( storefront_is_woocommerce_activated() ) {
	$storefront->woocommerce            = require 'inc/woocommerce/class-storefront-woocommerce.php';
	$storefront->woocommerce_customizer = require 'inc/woocommerce/class-storefront-woocommerce-customizer.php';

	require 'inc/woocommerce/class-storefront-woocommerce-adjacent-products.php';

	require 'inc/woocommerce/storefront-woocommerce-template-hooks.php';
	require 'inc/woocommerce/storefront-woocommerce-template-functions.php';
	require 'inc/woocommerce/storefront-woocommerce-functions.php';
}

if ( is_admin() ) {
	$storefront->admin = require 'inc/admin/class-storefront-admin.php';

	require 'inc/admin/class-storefront-plugin-install.php';
}

/**
 * NUX
 * Only load if wp version is 4.7.3 or above because of this issue;
 * https://core.trac.wordpress.org/ticket/39610?cversion=1&cnum_hist=2
 */
if ( version_compare( get_bloginfo( 'version' ), '4.7.3', '>=' ) && ( is_admin() || is_customize_preview() ) ) {
	require 'inc/nux/class-storefront-nux-admin.php';
	require 'inc/nux/class-storefront-nux-guided-tour.php';
	require 'inc/nux/class-storefront-nux-starter-content.php';
}

/**
 * Note: Do not add any custom code here. Please use a custom plugin so that your customizations aren't lost during updates.
 * https://github.com/woocommerce/theme-customisations
 */

 if (function_exists('acf_add_options_page')) {
    acf_add_options_page();
}


 function storefront_credit() {
    ?>
<div class="site-info">
    <div class="footer-bottom-left">
        <?php the_field("footer_left_title", "option");?>
    </div>
    <div class="footer-bottom-center">
        <?php the_field("footer_center_title", "option");?>
    </div>
    <div class="footer-bottom-right socia-site-icons row">
        <?php $Case = get_field('footer_right_icon', "option");
                    if (is_array($Case)) {
                        foreach ($Case as $Case_list) {
                    ?>
        <div class="social-icon-app">
            <a target="_blank" href="<?php echo $Case_list['footer_icon_url']; ?>">
                <img src="<?php echo $Case_list['footer_icon_text']; ?>" alt="">
            </a>
        </div>
        <?php
                        }
                    }
                    ?>
    </div>

</div><!-- .site-info -->
<?php
}
?>



<?php



// Add filter to use custom template
add_filter( 'woocommerce_locate_template', function( $template, $template_name, $template_path ) {
    if ( 'myaccount/form-login.php' === $template_name ) {
        $template = get_stylesheet_directory() . '/woocommerce/form-login.php';
    }
    return $template;
}, 10, 3 );







// Remove the 'sizes' attribute from WooCommerce product thumbnail images
add_filter( 'wp_get_attachment_image_attributes', 'remove_thumbnail_sizes_attribute', 10, 3 );

function remove_thumbnail_sizes_attribute( $attr, $attachment, $size ) {
    // Check if the image size is for WooCommerce thumbnails
    if ( $size === 'woocommerce_thumbnail' ) {
        // Remove the 'sizes' attribute
        unset( $attr['sizes'] );
    }

    return $attr;
}



add_filter ('add_to_cart_redirect', 'redirect_to_checkout');

function redirect_to_checkout() {
    global $woocommerce;
    $checkout_url = $woocommerce->cart->get_checkout_url();
    return $checkout_url;
}


// // Add the custom deposit field on the product page before "Add to Cart" button
// add_action( 'woocommerce_before_add_to_cart_button', 'add_custom_deposit_field' );
// function add_custom_deposit_field() {
//     echo '<div class="custom-deposit-field">';
//     echo '<label for="custom_deposit">Enter Deposit Amount:</label>';
//     echo '<input type="number" id="custom_deposit" name="custom_deposit" step="0.01" min="0.01" style="width: 150px;" required />';
//     echo '</div>';
// }

// // Save the custom deposit field data to the cart item
// add_filter( 'woocommerce_add_cart_item_data', 'save_custom_deposit_to_cart_item', 10, 2 );
// function save_custom_deposit_to_cart_item( $cart_item_data, $product_id ) {
//     if ( isset( $_POST['custom_deposit'] ) ) {
//         $cart_item_data['custom_deposit'] = (float) $_POST['custom_deposit'];
//         // Prevent merging of items
//         $cart_item_data['unique_key'] = md5( microtime().rand() );
//     }
//     return $cart_item_data;
// }

// // Display the custom deposit in the cart and checkout
// add_filter( 'woocommerce_get_item_data', 'display_custom_deposit_on_cart_and_checkout', 10, 2 );
// function display_custom_deposit_on_cart_and_checkout( $item_data, $cart_item ) {
//     if ( isset( $cart_item['custom_deposit'] ) ) {
//         $item_data[] = array(
//             'name' => 'Deposit Amount',
//             'value' => wc_price( $cart_item['custom_deposit'] ),
//         );
//     }
//     return $item_data;
// }

// // Adjust the cart item price to match the deposit amount
// add_action( 'woocommerce_before_calculate_totals', 'adjust_cart_item_price_to_deposit', 10, 1 );
// function adjust_cart_item_price_to_deposit( $cart ) {
//     if ( is_admin() && ! defined( 'DOING_AJAX' ) ) return;
    
//     foreach ( $cart->get_cart() as $cart_item ) {
//         if ( isset( $cart_item['custom_deposit'] ) ) {
//             // Override product price with deposit amount
//             $cart_item['data']->set_price( $cart_item['custom_deposit'] );
//         }
//     }
// }

// // Save custom deposit in the order meta
// add_action( 'woocommerce_checkout_create_order_line_item', 'save_custom_deposit_in_order_meta', 10, 4 );
// function save_custom_deposit_in_order_meta( $item, $cart_item_key, $values, $order ) {
//     if ( isset( $values['custom_deposit'] ) ) {
//         $item->add_meta_data( 'Deposit Amount', wc_price( $values['custom_deposit'] ) );
//     }
// }

// // Display custom deposit in the WooCommerce admin order view
// add_action( 'woocommerce_order_item_meta_end', 'display_custom_deposit_in_admin_order', 10, 3 );
// function display_custom_deposit_in_admin_order( $item_id, $item, $order ) {
//     $deposit = wc_get_order_item_meta( $item_id, 'Deposit Amount', true );
//     if ( $deposit ) {
//         echo '<p><strong>Deposit Amount:</strong> ' . $deposit . '</p>';
//     }
// }

// // Ensure the deposit amount is valid before adding to cart
// add_filter( 'woocommerce_add_to_cart_validation', 'validate_custom_deposit_amount', 10, 2 );
// function validate_custom_deposit_amount( $passed, $product_id ) {
//     if ( isset( $_POST['custom_deposit'] ) ) {
//         $deposit = floatval( $_POST['custom_deposit'] );
//         $product = wc_get_product( $product_id );
//         $price = floatval( $product->get_price() );

//         if ( $deposit < 0.01 ) {
//             wc_add_notice( 'The deposit amount must be greater than zero.', 'error' );
//             $passed = false;
//         } elseif ( $deposit > $price ) {
//             wc_add_notice( 'The deposit amount cannot be greater than the product price.', 'error' );
//             $passed = false;
//         }
//     }
//     return $passed;
// }

// // Add deposit amount in the order confirmation email
// add_filter( 'woocommerce_email_order_meta_fields', 'add_deposit_to_order_email', 10, 3 );
// function add_deposit_to_order_email( $fields, $sent_to_admin, $order ) {
//     foreach ( $order->get_items() as $item_id => $item ) {
//         $deposit = wc_get_order_item_meta( $item_id, 'Deposit Amount', true );
//         if ( $deposit ) {
//             $fields['custom_deposit'] = array(
//                 'label' => 'Deposit Amount',
//                 'value' => $deposit,
//             );
//         }
//     }
//     return $fields;
// }




// Add the custom deposit field on the checkout page
add_action( 'woocommerce_after_order_notes', 'add_custom_deposit_field_checkout' );
function add_custom_deposit_field_checkout( $checkout ) {
    echo '<div id="custom_deposit_field"><h3>' . __('Deposit Amount') . '</h3>';
    woocommerce_form_field( 'custom_deposit', array(
        'type'        => 'number',
        'class'       => array('form-row-wide'),
        'label'       => __('Enter Deposit Amount'),
        'required'    => true,
        'placeholder' => 'Enter Deposit Amount',
        'custom_attributes' => array(
            'min' => '0.01',
            'step' => '0.01',
        ),
    ), $checkout->get_value( 'custom_deposit' ) );
    echo '</div>';
}

// Validate deposit amount on checkout
add_action( 'woocommerce_checkout_process', 'validate_custom_deposit_checkout' );
function validate_custom_deposit_checkout() {
    if ( ! $_POST['custom_deposit'] || floatval($_POST['custom_deposit']) <= 0 ) {
        wc_add_notice( 'Please enter a valid deposit amount.', 'error' );
    }
    
    $cart_total = WC()->cart->get_cart_contents_total();
    $deposit = floatval($_POST['custom_deposit']);
    
    if ( $deposit > $cart_total ) {
        wc_add_notice( 'The deposit amount cannot be greater than the total price.', 'error' );
    }
}

// Save the deposit amount to the order meta
add_action( 'woocommerce_checkout_update_order_meta', 'save_custom_deposit_to_order_meta' );
function save_custom_deposit_to_order_meta( $order_id ) {
    if ( ! empty( $_POST['custom_deposit'] ) ) {
        update_post_meta( $order_id, 'custom_deposit', sanitize_text_field( $_POST['custom_deposit'] ) );
    }
}

// Adjust the total price on the checkout page to match the deposit
add_action( 'woocommerce_cart_calculate_fees', 'adjust_price_based_on_deposit', 10, 1 );
function adjust_price_based_on_deposit( $cart ) {
    if ( isset( $_POST['custom_deposit'] ) && floatval($_POST['custom_deposit']) > 0 ) {
        $deposit = floatval($_POST['custom_deposit']);
        $cart_total = $cart->get_cart_contents_total();
        
        if ( $deposit < $cart_total ) {
            // Add a negative fee to reduce the total price to match the deposit
            $cart->add_fee( 'Deposit', - ( $cart_total - $deposit ), true );
        }
    }
}

// Display the deposit in the order details
add_filter( 'woocommerce_get_order_item_totals', 'display_custom_deposit_in_order_totals', 10, 3 );
function display_custom_deposit_in_order_totals( $total_rows, $order, $tax_display ) {
    $deposit = get_post_meta( $order->get_id(), 'custom_deposit', true );
    
    if ( $deposit ) {
        $total_rows['deposit'] = array(
            'label' => __( 'Deposit Amount', 'woocommerce' ),
            'value' => wc_price( $deposit ),
        );
    }

    return $total_rows;
}

// Display deposit in the WooCommerce admin order view
add_action( 'woocommerce_admin_order_data_after_order_details', 'display_deposit_in_admin_order' );
function display_deposit_in_admin_order( $order ) {
    $deposit = get_post_meta( $order->get_id(), 'custom_deposit', true );
    if ( $deposit ) {
        echo '<p><strong>' . __('Deposit Amount') . ':</strong> ' . wc_price( $deposit ) . '</p>';
    }
}













add_filter( 'woocommerce_checkout_fields', 'customize_checkout_billing_fields' );
function customize_checkout_billing_fields( $fields ) {

    // Remove all unnecessary fields from billing
    unset($fields['billing']['billing_company']);
    unset($fields['billing']['billing_address_1']);
    unset($fields['billing']['billing_address_2']);
    unset($fields['billing']['billing_city']);
    unset($fields['billing']['billing_postcode']);
    unset($fields['billing']['billing_country']);
    unset($fields['billing']['billing_state']);
    // unset($fields['billing']['billing_email']); // If you want to keep email, remove this line
    unset($fields['billing']['billing_last_name']);
    // unset($fields['shipping']);  // Remove shipping fields
    // unset($fields['order']['order_comments']);    // Remove additional fields (like order notes)

    // Optionally rename the billing_first_name to 'Full Name'
    $fields['billing']['billing_first_name']['label'] = 'Full Name';
    $fields['billing']['billing_first_name']['placeholder'] = 'Enter your full name';
    
    // Keep the phone number field
    $fields['billing']['billing_phone']['required'] = true; // Make sure phone is required

    return $fields;
}

add_filter( 'woocommerce_cart_needs_shipping', '__return_false' );


$fields['billing']['billing_first_name']['priority'] = 10; // Full Name
$fields['billing']['billing_phone']['priority'] = 20;      // Phone Number


?>