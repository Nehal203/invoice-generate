<?php
function pos_theme_setup() {
    add_theme_support('post-thumbnails');
    add_theme_support('woocommerce'); 
}
add_action('after_setup_theme', 'pos_theme_setup');

function pos_enqueue_scripts() {
    wp_enqueue_script('jquery'); 
}
add_action('wp_enqueue_scripts', 'pos_enqueue_scripts');



add_action('wp_ajax_create_pos_order', 'create_pos_order');
add_action('wp_ajax_nopriv_create_pos_order', 'create_pos_order');

function create_pos_order() {

    if (!class_exists('WC_Order')) {
        wp_send_json_error('WooCommerce not active');
    }

    $data = json_decode(stripslashes($_POST['order']), true);

    $order = wc_create_order();

    foreach ($data['items'] as $item) {
        $product = wc_get_product($item['id']);
        if ($product) {
            $order->add_product($product, $item['qty']);
        }
    }

    $order->set_address([
        'first_name' => $data['customer'],
    ], 'billing');

    $order->set_payment_method('pos_cash');
    $order->set_payment_method_title('POS Cash');
    $order->set_status('completed');
    $order->calculate_totals();
    $order->save();

    wp_send_json_success([
        'order_id' => $order->get_id()
    ]);
}




add_action('wp_ajax_create_pos_user', 'create_pos_user');
add_action('wp_ajax_nopriv_create_pos_user', 'create_pos_user');

function create_pos_user() {


    $name  = sanitize_text_field($_POST['name']);
    $phone = sanitize_text_field($_POST['phone']);
    $email = sanitize_email($_POST['email']);

    if (empty($phone)) {
        wp_send_json_error('Phone is required');
    }

    if (empty($email)) {
        $email = $phone . '@posuser.com';
    }

    if (username_exists($phone) || email_exists($email)) {
        wp_send_json_error('User already exists');
    }

    $user_id = wp_create_user(
        $phone,
        wp_generate_password(),
        $email
    );

    if (is_wp_error($user_id)) {
        wp_send_json_error($user_id->get_error_message());
    }

    wp_update_user([
        'ID'           => $user_id,
        'display_name' => $name,
        'first_name'   => $name,
        'role'         => 'customer'
    ]);

    update_user_meta($user_id, 'billing_phone', $phone);

    wp_send_json_success('User created successfully');
}


add_action('wp_ajax_get_wp_customers', 'get_wp_customers');
add_action('wp_ajax_nopriv_get_wp_customers', 'get_wp_customers');

function get_wp_customers() {
    $customers = [];
    
    $users = get_users(array(
        'role' => 'customer',
        'orderby' => 'display_name',
        'order' => 'ASC'
    ));
    
    foreach ($users as $user) {
        $phone = get_user_meta($user->ID, 'billing_phone', true);
        if (empty($phone)) {
            $phone = $user->user_login;
        }
        
        $customers[] = array(
            'id' => $user->ID,
            'name' => $user->display_name,
            'phone' => $phone,
            'email' => $user->user_email,
            'wp_id' => $user->ID,
            'source' => 'wordpress'
        );
    }
    
    wp_send_json_success($customers);
}

add_action('wp_ajax_get_order_details', 'get_order_details');
add_action('wp_ajax_nopriv_get_order_details', 'get_order_details');

function get_order_details() {
    if (!isset($_POST['order_id'])) {
        wp_send_json_error('Order ID required');
    }
    
    $order_id = intval($_POST['order_id']);
    
    if (strpos($order_id, 'ORD-') === false) {
        $order = wc_get_order($order_id);
        
        if (!$order) {
            wp_send_json_error('Order not found in WooCommerce');
        }
        
        $order_data = array(
            'id' => $order->get_id(),
            'order_number' => $order->get_order_number(),
            'date' => $order->get_date_created()->date('d-m-Y h:i A'),
            'status' => $order->get_status(),
            'total' => wc_price($order->get_total()),
            'payment_method' => $order->get_payment_method_title(),
            'customer' => array(
                'name' => $order->get_billing_first_name() . ' ' . $order->get_billing_last_name(),
                'email' => $order->get_billing_email(),
                'phone' => $order->get_billing_phone(),
                'address' => $order->get_formatted_billing_address()
            ),
            'items' => array(),
            'taxes' => array()
        );
        
        foreach ($order->get_items() as $item_id => $item) {
            $product = $item->get_product();
            $order_data['items'][] = array(
                'name' => $item->get_name(),
                'quantity' => $item->get_quantity(),
                'price' => wc_price($item->get_subtotal() / $item->get_quantity()),
                'total' => wc_price($item->get_total()),
                'sku' => $product ? $product->get_sku() : 'N/A'
            );
        }
        
        wp_send_json_success($order_data);
    } else {
        wp_send_json_error('Local POS order - fetch from localStorage');
    }
}

add_action('wp_ajax_sync_pos_order_to_local', 'sync_pos_order_to_local');
add_action('wp_ajax_nopriv_sync_pos_order_to_local', 'sync_pos_order_to_local');

function sync_pos_order_to_local() {
    $order_data = json_decode(stripslashes($_POST['order_data']), true);
    
    
    wp_send_json_success([
        'message' => 'Order synced to local storage',
        'order_data' => $order_data
    ]);
}
?>




