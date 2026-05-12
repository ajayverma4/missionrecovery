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








// Validate registration fields
add_action('woocommerce_registration_errors', 'custom_registration_errors', 10, 3);
function custom_registration_errors($errors, $username, $email) {
    if (empty($_POST['first_name'])) {
        $errors->add('first_name_error', __('First name is required.', 'woocommerce'));
    }
    if (empty($_POST['last_name'])) {
        $errors->add('last_name_error', __('Last name is required.', 'woocommerce'));
    }
    if ($_POST['password'] !== $_POST['confirm_password']) {
        $errors->add('password_mismatch', __('Passwords do not match.', 'woocommerce'));
    }
    return $errors;
}

// Save registration data
add_action('woocommerce_created_customer', 'custom_save_registration_fields');
function custom_save_registration_fields($customer_id) {
    if (isset($_POST['first_name'])) {
        update_user_meta($customer_id, 'first_name', sanitize_text_field($_POST['first_name']));
    }
    if (isset($_POST['last_name'])) {
        update_user_meta($customer_id, 'last_name', sanitize_text_field($_POST['last_name']));
    }
}




add_action('woocommerce_register_post', 'custom_woocommerce_registration_errors', 10, 3);
function custom_woocommerce_registration_errors($username, $email, $validation_errors) {
    // Add custom validation errors if needed
}

add_action('woocommerce_created_customer', 'custom_woocommerce_created_customer');
function custom_woocommerce_created_customer($user_id) {
    // Additional actions after user creation
}






// Add filter to use custom template
add_filter( 'woocommerce_locate_template', function( $template, $template_name, $template_path ) {
    if ( 'myaccount/form-login.php' === $template_name ) {
        $template = get_stylesheet_directory() . '/woocommerce/form-login.php';
    }
    return $template;
}, 10, 3 );
?>

