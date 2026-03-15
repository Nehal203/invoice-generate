<?php ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pantaloons POS System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script
        src="https://www.paypal.com/sdk/js?client-id=ATWC1tIXgeKAsppDGs5mFkXn90NYYCPZ5RoB7Ml_RDf3q2tSZ6__ZtJ25nThBl5Xm3OihNo_G8B65C1M&currency=INR&components=buttons,funding-eligibility&enable-funding=venmo,paylater,card"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .payment-method-btn {
            transition: all 0.3s ease;
        }

        #paypal-button-container {
            min-height: 55px;
            width: 100%;
        }

        #paypal-button-container iframe {
            border-radius: 12px !important;
        }

        #cash-amount-display {
            font-family: 'Courier New', monospace;
            letter-spacing: 2px;
        }

        #change-amount {
            font-family: 'Courier New', monospace;
        }

        #discount-modal>div {
            box-shadow: 0 -10px 25px rgba(0, 0, 0, 0.1);
        }

        #discount-percent-input::-webkit-inner-spin-button,
        #discount-percent-input::-webkit-outer-spin-button,
        #discount-amount-input::-webkit-inner-spin-button,
        #discount-amount-input::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        #discount-percent-input,
        #discount-amount-input {
            -moz-appearance: textfield;
        }

        .border-b-2 {
            border-bottom-width: 2px;
        }

        .discount-badge {
            font-size: 8px;
            padding: 2px 6px;
            border-radius: 10px;
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            font-weight: bold;
            display: inline-block;
            margin-left: 4px;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }

            100% {
                transform: scale(1);
            }
        }

        .discount-price {
            text-decoration: line-through;
            color: #9ca3af;
            font-size: 0.9em;
            margin-right: 4px;
        }

        .discounted-price {
            color: #ef4444;
            font-weight: bold;
        }

        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: scale(0.95) translateY(-10px);
            }

            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .animate-fade-in {
            animation: modalFadeIn 0.3s ease-out;
        }

        #invoice-content::-webkit-scrollbar {
            width: 6px !important;
        }

        #invoice-content::-webkit-scrollbar-thumb {
            background: #f97316 !important;
            border-radius: 10px !important;
        }

        #invoice-content::-webkit-scrollbar-track {
            background: #f1f5f9 !important;
            border-radius: 10px !important;
        }

        .wp-badge {
            font-size: 8px;
            padding: 2px 4px;
            border-radius: 4px;
            background: #3b82f6;
            color: white;
            font-weight: bold;
            position: absolute;
            top: -5px;
            right: -5px;
        }

        .pos-badge {
            font-size: 8px;
            padding: 2px 4px;
            border-radius: 4px;
            background: #f97316;
            color: white;
            font-weight: bold;
            position: absolute;
            top: -5px;
            right: -5px;
        }

        select#category-filter {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%239ca3af'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 1em;
            padding-right: 2.5rem;
        }

        .category-badge {
            font-size: 9px;
            padding: 2px 8px;
            border-radius: 12px;
            background: #f3f4f6;
            color: #6b7280;
            font-weight: bold;
            text-transform: uppercase;
            display: inline-block;
            margin-top: 4px;
        }

        #category-filter {
            display: block;
        }

        .dynamic-content-container {
            height: calc(100vh - 80px);
            overflow-y: auto;
        }

        .cart-container {
            height: calc(100vh - 420px);
            overflow-y: auto;
        }

        .nav-link.active {
            background: #fff7ed;
            color: #f97316;
            border-right: 4px solid #f97316;
        }

        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-thumb {
            background: #f97316;
            border-radius: 10px;
        }

        .animate-fade-in {
            animation: fadeIn 0.3s ease-in;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media print {
            body * {
                visibility: hidden;
            }

            #order-details-panel,
            #order-details-panel * {
                visibility: visible;
            }

            #order-details-panel {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                padding: 20px;
                background: white !important;
            }

            button {
                display: none !important;
            }
        }
    </style>
    </style>
    <!-- <script src="https://www.paypal.com/sdk/js?client-id=YOUR_SANDBOX_CLIENT_ID&currency=INR"></script> -->


</head>

<body class="bg-gray-100 h-screen overflow-hidden font-sans">

    <div class="flex h-full">
        <div class="w-20 bg-white border-r flex flex-col items-center py-6 gap-10 shadow-lg z-10">
            <div class="w-12 h-12 bg-orange-500 rounded-xl flex items-center justify-center text-white text-2xl font-black shadow-lg cursor-pointer"
                onclick="navigateTo('products')">P</div>
            <nav class="flex flex-col gap-4 w-full">
                <div onclick="navigateTo('products')" id="nav-products"
                    class="nav-link py-4 flex justify-center text-gray-400 cursor-pointer transition-all">
                    <i class="fa fa-home text-xl"></i>
                </div>
                <div onclick="navigateTo('customers')" id="nav-customers"
                    class="nav-link py-4 flex justify-center text-gray-400 cursor-pointer hover:text-orange-400 transition-all">
                    <i class="fa fa-users text-xl"></i>
                </div>
                <div onclick="navigateTo('orders')" id="nav-orders"
                    class="nav-link py-4 flex justify-center text-gray-400 cursor-pointer hover:text-orange-400 transition-all">
                    <i class="fa fa-shopping-bag text-xl"></i>
                </div>

            </nav>
        </div>

        <div class="flex-1 flex flex-col">
            <div class="p-4 bg-white shadow-sm flex items-center gap-6 px-8">
                <div class="relative flex-1">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400">
                        <i class="fa fa-search"></i>
                    </span>
                    <input type="text" id="pos-search" onkeyup="handleSearch()" placeholder="Search..."
                        class="pl-12 pr-4 py-3 w-full border-2 border-gray-50 rounded-2xl outline-none focus:border-orange-300 transition-all font-bold shadow-sm">
                </div>

                <div class="relative">
                    <select id="category-filter" onchange="filterByCategory()"
                        class="appearance-none bg-gray-50 border-2 border-gray-100 rounded-2xl pl-10 pr-8 py-3 text-sm font-bold text-gray-700 outline-none focus:border-orange-300 transition-all cursor-pointer w-48">
                        <option value="all">All Categories</option>
                        <?php
                        $product_categories = get_terms(array(
                            'taxonomy' => 'product_cat',
                            'hide_empty' => true,
                            'orderby' => 'name',
                            'order' => 'ASC'
                        ));

                        if ($product_categories && !is_wp_error($product_categories)) {
                            foreach ($product_categories as $category) {
                                echo '<option value="' . $category->term_id . '">' . $category->name . '</option>';
                            }
                        }
                        ?>
                    </select>
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400">
                        <i class="fa fa-filter"></i>
                    </span>
                    <span class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 pointer-events-none">
                        <i class="fa fa-chevron-down text-xs"></i>
                    </span>
                </div>
                <div onclick="navigateTo('customers')"
                    class="flex items-center gap-4 bg-orange-50 px-5 py-2 rounded-2xl border-2 border-orange-100 cursor-pointer hover:border-orange-400 transition-all">
                    <div class="text-right">
                        <p id="active-customer-name" class="text-xs font-black text-gray-800 uppercase">Guest Customer
                        </p>
                        <p id="active-customer-phone" class="text-[10px] font-bold text-orange-500">Change Customer</p>
                    </div>
                    <div class="w-10 h-10 bg-orange-500 rounded-full flex items-center justify-center text-white"><i
                            class="fa fa-user"></i></div>
                </div>
            </div>

            <div id="main-content-area" class="p-6 dynamic-content-container"></div>
        </div>

        <!-- इसको replace करें: -->
        <div class="w-96 bg-white border-l shadow-2xl flex flex-col">

            <!-- इससे: -->
            <div class="w-96 bg-white border-l shadow-2xl flex flex-col h-screen">

                <!-- Main scrollable content -->
                <div class="flex-1 overflow-y-auto">
                    <div class="p-6 border-b flex justify-between items-center bg-gray-50/50">
                        <h2 class="font-black text-xl text-gray-800 uppercase tracking-tighter">Order Details</h2>
                        <button onclick="clearCart()"
                            class="text-[10px] bg-red-100 text-red-600 px-3 py-1 rounded-lg font-black uppercase hover:bg-red-200 transition">Reset</button>
                    </div>

                    <div class="px-6 py-4 border-b bg-white">
                        <div class="relative group">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-orange-500">
                                <i class="fa fa-barcode text-lg"></i>
                            </span>
                            <input type="text" id="barcode-input" placeholder="SCAN BARCODE..."
                                class="w-full pl-12 pr-4 py-3 bg-gray-50 border-2 border-transparent rounded-2xl outline-none focus:border-orange-400 focus:bg-white transition-all font-bold text-sm shadow-inner uppercase"
                                autofocus>
                        </div>
                        <p class="text-[10px] text-gray-400 mt-2 ml-1 font-bold uppercase tracking-widest">Ready to scan
                            product...</p>
                    </div>

                    <!-- Cart items section with padding -->
                    <div id="cart-items" class="p-4 min-h-[200px]">
                        <!-- Cart items will be inserted here -->
                    </div>
                </div>

                <div class="p-6 bg-white border-t space-y-3 shadow-inner flex-shrink-0">
                    <div class="flex justify-between text-gray-400 font-bold text-sm uppercase">
                        <span>Subtotal</span>
                        <span id="sub-total">₹0.00</span>
                    </div>

                    <div id="discount-row"
                        class="hidden flex justify-between text-green-600 font-bold text-sm uppercase">
                        <span>Discount</span>
                        <span id="discount-amount">-₹0.00</span>
                    </div>

                    <div class="flex justify-between text-gray-400 font-bold text-sm uppercase">
                        <span>GST</span>
                        <span id="tax-total">₹0.00</span>
                    </div>

                    <button onclick="applyManualDiscount()"
                        class="w-full bg-blue-100 text-blue-600 py-3 rounded-xl font-bold text-sm hover:bg-blue-200 transition-all flex items-center justify-center gap-2">
                        <i class="fa fa-tag"></i> Apply Manual Discount
                    </button>

                    <div class="flex justify-between items-center pt-4 border-t-2 border-dashed">
                        <span class="text-2xl font-black text-gray-800 uppercase">Total</span>
                        <span id="grand-total" class="text-3xl font-black text-orange-600">₹0.00</span>
                    </div>

                    <button onclick="openPayment()"
                        class="w-full bg-green-600 hover:bg-green-700 text-white py-5 rounded-3xl mt-4 font-black text-xl shadow-lg transition-all uppercase tracking-widest active:scale-95">
                        Proceed to Pay
                    </button>
                </div>
            </div>
        </div>

        <div id="product-data-store" class="hidden">
            <?php
            $args = array(
                'post_type' => 'product',
                'posts_per_page' => -1,
                'meta_query' => array(
                    array(
                        'key' => '_thumbnail_id',
                        'compare' => 'EXISTS'
                    )
                )
            );
            $products = new WP_Query($args);

            echo "<!-- DEBUG: Total Products Found: " . $products->found_posts . " -->";

            while ($products->have_posts()):
                $products->the_post();
                global $product;

                $has_thumbnail = has_post_thumbnail();
                $img = wp_get_attachment_image_src(get_post_thumbnail_id(), 'thumbnail');

                echo "<!-- DEBUG: Product ID: " . get_the_ID() . " -->";
                echo "<!-- DEBUG: Title: " . get_the_title() . " -->";
                echo "<!-- DEBUG: Has Thumbnail: " . ($has_thumbnail ? 'YES' : 'NO') . " -->";
                echo "<!-- DEBUG: Image URL: " . ($img ? $img[0] : 'NO IMAGE') . " -->";

                $barcode = $product->get_sku() ? $product->get_sku() : get_the_ID();

                $cats = wp_get_post_terms(get_the_ID(), 'product_cat', array('fields' => 'names'));
                $cat_list = implode(',', $cats);

                $cat_ids = wp_get_post_terms(get_the_ID(), 'product_cat', array('fields' => 'ids'));
                $cat_id_list = implode(',', $cat_ids);

                $regular_price = $product->get_regular_price();
                $sale_price = $product->get_sale_price();
                $discount_percentage = 0;

                if ($sale_price && $regular_price) {
                    $discount_percentage = round((($regular_price - $sale_price) / $regular_price) * 100);
                }

                $current_price = $sale_price ? $sale_price : $regular_price;
                $tax_status = $product->get_tax_status();
                $tax_class = $product->get_tax_class();

                $image_url = $img ? $img[0] : 'https://via.placeholder.com/300x300/f97316/ffffff?text=' . urlencode(get_the_title());

                echo '<div class="raw-prod" 
            data-barcode="' . esc_attr($barcode) . '" 
            data-id="' . esc_attr(get_the_ID()) . '" 
            data-title="' . esc_attr(get_the_title()) . '" 
            data-price="' . esc_attr($current_price) . '" 
            data-regular-price="' . esc_attr($regular_price) . '"
            data-sale-price="' . esc_attr($sale_price) . '"
            data-discount="' . esc_attr($discount_percentage) . '"
            data-tax-class="' . esc_attr($tax_class) . '" 
            data-tax-status="' . esc_attr($tax_status) . '"
            data-img="' . esc_url($image_url) . '" 
            data-categories="' . esc_attr($cat_list) . '"
            data-category-ids="' . esc_attr($cat_id_list) . '">
        </div>';
            endwhile;

            if ($products->found_posts == 0) {
                echo '<!-- DEBUG: NO PRODUCTS WITH IMAGES FOUND -->';

                $args2 = array('post_type' => 'product', 'posts_per_page' => -1);
                $all_products = new WP_Query($args2);

                echo "<!-- DEBUG: All Products (including without images): " . $all_products->found_posts . " -->";
            }

            wp_reset_postdata();
            ?>
        </div>
        <div id="payment-modal"
            class="fixed inset-0 bg-black/60 backdrop-blur-sm hidden flex items-center justify-center z-50">
            <div class="bg-white w-[600px] rounded-[3rem] p-10 shadow-2xl animate-fade-in">
                <div class="flex justify-between items-center mb-8">
                    <h2 class="text-3xl font-black text-gray-800 uppercase">Checkout</h2><button
                        onclick="closePayment()" class="text-3xl text-gray-400">&times;</button>
                </div>
                <div class="grid grid-cols-2 gap-8">
                    <div class="bg-orange-50 p-8 rounded-[2rem] border-2 border-orange-100">
                        <p class="text-orange-400 text-xs font-black uppercase mb-1">Payable</p>
                        <div id="modal-total" class="text-4xl font-black text-orange-600">₹0.00</div>
                        <p id="modal-cust-name" class="mt-4 text-sm font-bold text-gray-700 border-t pt-4 italic">
                            Customer
                            Name</p>
                    </div>
                    <div class="space-y-4">
                        <label class="text-xs font-black text-gray-400 uppercase">Cash Received</label>
                        <input type="number" id="cash-given" oninput="calculateChange()"
                            class="w-full text-3xl p-5 bg-gray-50 border-2 border-gray-100 rounded-2xl font-black text-green-700 outline-none focus:border-green-500 shadow-inner">
                        <div class="p-4 bg-green-50 rounded-2xl border border-green-100">
                            <p class="text-green-600 text-[10px] font-black uppercase">Change</p>
                            <div id="balance-change" class="text-2xl font-black text-green-700">₹0.00</div>
                        </div>
                    </div>
                </div>
                <button onclick="confirmOrder()"
                    class="w-full bg-orange-500 text-white py-6 rounded-[2rem] mt-8 font-black text-2xl uppercase tracking-widest hover:bg-orange-600 transition-all shadow-xl">Confirm
                    & Print</button>
            </div>
        </div>

        <script>
            let cart = [];
            let customers = JSON.parse(localStorage.getItem('pos_customers')) || [];
            let currentView = 'products';
            let selectedCustomer = { id: 0, name: "Guest Customer", phone: "No Phone" };
            let editCustomerId = null;
            let allOrders = JSON.parse(localStorage.getItem('pos_orders')) || [];

            function navigateTo(view, id = null) {
                currentView = view;
                editCustomerId = id;

                document.querySelectorAll('.nav-link').forEach(el => el.classList.remove('active'));

                if (view === 'products') {
                    document.getElementById('nav-products').classList.add('active');
                }

                if (view === 'customers' || view === 'add-customer') {
                    document.getElementById('nav-customers').classList.add('active');
                }

                if (view === 'orders') {
                    document.getElementById('nav-orders').classList.add('active');
                }

                const categoryFilter = document.getElementById('category-filter');
                if (categoryFilter) {
                    if (view === 'products') {
                        categoryFilter.style.display = 'block';
                    } else {
                        categoryFilter.style.display = 'none';
                    }
                }

                const searchBar = document.getElementById('pos-search').parentElement;
                searchBar.style.display = (view === 'payment') ? 'none' : 'block';

                renderContent();
            }


            document.getElementById('barcode-input')?.addEventListener('input', function (e) {
                const val = e.target.value.trim().toLowerCase();
                if (val.length >= 3) {
                    let found = false;
                    document.querySelectorAll('.raw-prod').forEach(rp => {
                        if (rp.dataset.barcode.toLowerCase() === val) {
                            addToCart(rp.dataset.id, rp.dataset.title, rp.dataset.price);
                            found = true;
                        }
                    });
                    if (found) e.target.value = '';
                }
            });



            function playScanSuccessSound() {
                try {
                    const audioContext = new (window.AudioContext || window.webkitAudioContext)();
                    const oscillator = audioContext.createOscillator();
                    const gainNode = audioContext.createGain();

                    oscillator.connect(gainNode);
                    gainNode.connect(audioContext.destination);

                    oscillator.frequency.value = 800;
                    oscillator.type = 'sine';

                    gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
                    gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.1);

                    oscillator.start(audioContext.currentTime);
                    oscillator.stop(audioContext.currentTime + 0.1);
                } catch (e) {
                    console.log("Audio not supported");
                }
            }

            document.addEventListener('keypress', function (e) {
                if (e.target.id === 'barcode-input' && e.key === 'Enter') {
                    const val = e.target.value.trim();

                    if (val) {
                        let found = false;

                        document.querySelectorAll('.raw-prod').forEach(rp => {
                            if (rp.dataset.barcode === val) {
                                addToCart(rp.dataset.id, rp.dataset.title, rp.dataset.price);
                                found = true;
                            }
                        });

                        if (!found) {
                            document.querySelectorAll('.raw-prod').forEach(rp => {
                                if (rp.dataset.id.toString() === val) {
                                    addToCart(rp.dataset.id, rp.dataset.title, rp.dataset.price);
                                    found = true;
                                }
                            });
                        }

                        if (!found && val.length >= 3) {
                            const matches = [];
                            document.querySelectorAll('.raw-prod').forEach(rp => {
                                if (rp.dataset.title.toLowerCase().includes(val.toLowerCase())) {
                                    matches.push(rp);
                                }
                            });

                            if (matches.length === 1) {
                                addToCart(matches[0].dataset.id, matches[0].dataset.title, matches[0].dataset.price);
                                found = true;
                            } else if (matches.length > 1) {
                                showProductSelection(matches, val);
                            }
                        }

                        if (found) {
                            e.target.value = '';
                        } else {
                            e.target.style.borderColor = '#ef4444';
                            setTimeout(() => {
                                e.target.style.borderColor = '';
                            }, 500);
                        }

                        e.preventDefault();
                    }
                }
            });

            function showProductSelection(products, searchTerm) {
                const modalHTML = `
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
            <div class="bg-white w-1/2 rounded-2xl p-6">
                <h3 class="text-lg font-bold mb-4">Multiple products found for "${searchTerm}"</h3>
                <div class="max-h-60 overflow-y-auto">
                    ${products.map((rp, index) => `
                        <div onclick="selectProductFromSearch('${rp.dataset.id}')" 
                             class="p-3 border-b hover:bg-gray-50 cursor-pointer">
                            ${rp.dataset.title} - ₹${rp.dataset.price}
                        </div>
                    `).join('')}
                </div>
                <button onclick="closeProductSelection()" class="mt-4 bg-gray-200 px-4 py-2 rounded">Cancel</button>
            </div>
        </div>
    `;

                document.body.insertAdjacentHTML('beforeend', modalHTML);
            }

            function selectProductFromSearch(productId) {
                document.querySelectorAll('.raw-prod').forEach(rp => {
                    if (rp.dataset.id === productId) {
                        addToCart(productId, rp.dataset.title, rp.dataset.price);
                    }
                });
                closeProductSelection();
            }

            function closeProductSelection() {
                document.querySelector('.fixed.inset-0.bg-black\\/50')?.remove();
            }
            // 3. Auto-Focus: Screen pe kahi bhi click ho, focus box pe rahega
            // document.addEventListener('click', function () {
            //     const barInput = document.getElementById('barcode-input');
            //     if (barInput && currentView === 'products') {
            //         barInput.focus();
            //     }
            // });
            document.addEventListener('click', function (e) {
                const barInput = document.getElementById('barcode-input');

                if (currentView !== 'products') return;

                if (e.target.closest('#pos-search') ||
                    e.target.closest('.relative.flex-1')) {
                    document.getElementById('pos-search').focus();
                    return;
                }

                if (e.target.closest('#category-filter') ||
                    e.target.closest('select') ||
                    e.target.closest('.fa-filter')) {
                    document.getElementById('category-filter').focus();
                    return;
                }

                if (e.target.closest('.bg-white.p-3.rounded-3xl') ||
                    e.target.closest('.grid.grid-cols-2')) {
                    return;
                }

                if (e.target.closest('#barcode-input') ||
                    e.target.closest('.relative.group')) {
                    if (barInput) {
                        barInput.focus();
                    }
                    return;
                }
            });

            let currentCategoryFilter = 'all';

            function filterByCategory() {
                const categoryFilter = document.getElementById('category-filter');
                currentCategoryFilter = categoryFilter.value;

                if (currentView === 'customers' || currentView === 'add-customer') {
                    categoryFilter.style.display = 'none';
                } else {
                    categoryFilter.style.display = 'block';
                }

                renderContent();
            }

            function renderContent() {
                const container = document.getElementById('main-content-area');
                const searchVal = document.getElementById('pos-search').value.toLowerCase();
                const categoryFilter = document.getElementById('category-filter');

                container.innerHTML = '';

                if (categoryFilter) {
                    if (currentView === 'products') {
                        categoryFilter.style.display = 'block';
                    } else {
                        categoryFilter.style.display = 'none';
                    }
                }

                if (currentView === 'products') {
                    const grid = document.createElement('div');
                    grid.className = "grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6 animate-fade-in";

                    let productCount = 0;
                    let noProductsMessage = '';

                    document.querySelectorAll('.raw-prod').forEach(rp => {
                        const matchesSearch = rp.dataset.title.toLowerCase().includes(searchVal);

                        let matchesCategory = true;
                        if (currentCategoryFilter !== 'all') {
                            const categoryIds = rp.dataset.categoryIds ? rp.dataset.categoryIds.split(',') : [];
                            matchesCategory = categoryIds.includes(currentCategoryFilter);
                        }

                        if (matchesSearch && matchesCategory) {
                            productCount++;

                            const hasDiscount = parseFloat(rp.dataset.discount) > 0;
                            const currentPrice = parseFloat(rp.dataset.price);
                            const regularPrice = parseFloat(rp.dataset.regularPrice);

                            grid.innerHTML += `
            <div onclick="addToCart('${rp.dataset.id}', '${rp.dataset.title}', ${currentPrice})" 
                class="bg-white p-3 rounded-3xl shadow-sm hover:shadow-xl border-2 border-transparent hover:border-orange-400 cursor-pointer transition-all">
                ${hasDiscount ? `
                <div class="absolute top-2 right-2">
                    <span class="discount-badge">${rp.dataset.discount}% OFF</span>
                </div>` : ''}
                
                <img src="${rp.dataset.img || 'https://via.placeholder.com/150'}" 
                    class="w-full h-32 object-cover rounded-2xl mb-3">
                
                <h3 class="font-bold text-gray-800 text-[11px] h-8 overflow-hidden uppercase tracking-tight">
                    ${rp.dataset.title}
                </h3>
                
                <div class="flex items-center gap-1">
                    ${hasDiscount ? `
                    <span class="discount-price text-gray-400 text-[10px] line-through">
                        ₹${regularPrice}
                    </span>` : ''}
                    
                    <span class="text-orange-600 font-black ${hasDiscount ? 'discounted-price' : ''}">
                        ₹${currentPrice}
                    </span>
                </div>
                
                <!-- Category badge -->
                ${rp.dataset.categories && rp.dataset.categories !== '' ? `
                <div class="mt-1">
                    <span class="inline-block bg-gray-100 text-gray-600 text-[8px] px-2 py-0.5 rounded-full font-bold uppercase">
                        ${rp.dataset.categories.split(',')[0]}
                    </span>
                </div>` : ''}
            </div>`;
                        }
                    });

                    if (productCount === 0) {
                        const categoryName = getCategoryName(currentCategoryFilter);
                        noProductsMessage = `
            <div class="col-span-full py-20 text-center">
                <i class="fa fa-box-open text-4xl text-gray-300 mb-4"></i>
                <p class="text-gray-400 font-bold italic">
                    ${searchVal ? 'No products found matching your search' :
                                currentCategoryFilter !== 'all' ? `No products in "${categoryName}" category` :
                                    'No products available'}
                </p>
                ${currentCategoryFilter !== 'all' ?
                                `<button onclick="resetCategoryFilter()" class="mt-4 bg-orange-100 text-orange-600 px-4 py-2 rounded-xl text-sm font-bold hover:bg-orange-200 transition-all">
                    Show All Products
                </button>` : ''}
            </div>`;
                        grid.innerHTML = noProductsMessage;
                    }

                    container.appendChild(grid);
                }
                else if (currentView === 'customers') {
                    container.innerHTML = `
    <div class="flex justify-between items-center mb-8">
        <h2 class="text-2xl font-black text-gray-800 uppercase">Customers List</h2>
        <div class="flex gap-4">
            <button onclick="fetchWordPressCustomers()" 
                class="bg-blue-500 text-white px-4 py-2 rounded-xl font-bold text-sm hover:bg-blue-600 transition-all flex items-center gap-2">
                <i class="fa fa-sync-alt"></i> Sync WordPress
            </button>
            <button onclick="navigateTo('add-customer')" 
                class="bg-orange-500 text-white px-6 py-3 rounded-2xl font-black shadow-lg hover:bg-orange-600 transition-all uppercase">
                + Add New Customer
            </button>
        </div>
    </div>
    <div id="customer-grid" class="grid grid-cols-1 md:grid-cols-2 gap-4 max-w-5xl animate-fade-in"></div>`;

                    const grid = document.getElementById('customer-grid');
                    const filtered = customers.filter(c => c.name.toLowerCase().includes(searchVal) || c.phone.includes(searchVal));

                    if (filtered.length === 0) {
                        grid.innerHTML = `
        <div class="col-span-full py-20 text-center text-gray-400 font-bold italic border-2 border-dashed rounded-[2rem]">
            No customers found.
            <br>
            <button onclick="fetchWordPressCustomers()" class="mt-4 bg-blue-100 text-blue-600 px-4 py-2 rounded-xl text-sm font-bold hover:bg-blue-200 transition-all">
                Sync WordPress Customers
            </button>
        </div>`;
                    } else {
                        grid.innerHTML = filtered.map(c => `
            <div class="p-6 bg-white border-2 border-gray-50 rounded-[2rem] flex justify-between items-center group transition-all">
                <div class="flex items-center gap-4 cursor-pointer flex-1" onclick="selectCustomer(${c.id})">
                    <div class="relative">
                        <div class="w-14 h-14 bg-gray-100 rounded-full flex items-center justify-center font-black text-gray-400 group-hover:bg-orange-500 group-hover:text-white transition-all text-xl">
                            ${c.name.charAt(0)}
                        </div>
                        ${c.source === 'wordpress' ?
                                '<span class="absolute -top-1 -right-1 bg-blue-500 text-white text-[8px] px-1 py-0.5 rounded-full font-bold">WP</span>' :
                                '<span class="absolute -top-1 -right-1 bg-orange-500 text-white text-[8px] px-1 py-0.5 rounded-full font-bold">POS</span>'}
                    </div>
                    <div>
                        <p class="font-black text-lg text-gray-700 uppercase tracking-tighter">${c.name}</p>
                        <p class="text-xs font-bold text-gray-400">${c.phone}</p>
                        ${c.email ? `<p class="text-[10px] text-gray-500">${c.email}</p>` : ''}
                    </div>
                </div>
                <div class="flex gap-2">
                    <button onclick="navigateTo('add-customer', ${c.id})" class="p-3 bg-blue-50 text-blue-500 rounded-xl hover:bg-blue-500 hover:text-white transition-all"><i class="fa fa-edit"></i></button>
                    ${c.source !== 'wordpress' ?
                                `<button onclick="deleteCustomer(${c.id})" class="p-3 bg-red-50 text-red-500 rounded-xl hover:bg-red-500 hover:text-white transition-all"><i class="fa fa-trash"></i></button>` :
                                `<button onclick="alert('WordPress customers cannot be deleted from POS')" class="p-3 bg-gray-100 text-gray-400 rounded-xl cursor-not-allowed"><i class="fa fa-trash"></i></button>`}
                </div>
            </div>`).join('');
                    }
                }

                else if (currentView === 'add-customer') {
                    const editData = editCustomerId ? customers.find(c => c.id === editCustomerId) : { name: '', phone: '', email: '' };
                    container.innerHTML = `
                <div class="max-w-2xl mx-auto bg-white p-10 rounded-[3rem] shadow-2xl animate-fade-in border-2 border-orange-50">
                    <div class="flex items-center gap-4 mb-10">
                        <button onclick="navigateTo('customers')" class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center text-gray-400 hover:bg-orange-500 hover:text-white transition-all">
                            <i class="fa fa-arrow-left"></i>
                        </button>
                        <h2 class="text-3xl font-black text-gray-800 uppercase tracking-tighter">${editCustomerId ? 'Edit' : 'Registration'}</h2>
                    </div>
                    
                    <form onsubmit="saveCustomer(event)" class="space-y-6">
                        <div class="grid grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-xs font-black text-gray-400 uppercase ml-2">Full Name</label>
                                <input type="text" id="cust-name" value="${editData.name}" required class="w-full p-5 bg-gray-50 border-none rounded-2xl outline-none focus:ring-2 focus:ring-orange-300 font-bold text-gray-700 shadow-inner" placeholder="Enter name...">
                            </div>
                            <div class="space-y-2">
                                <label class="text-xs font-black text-gray-400 uppercase ml-2">Phone Number</label>
                                <input type="number" id="cust-phone" value="${editData.phone}" required class="w-full p-5 bg-gray-50 border-none rounded-2xl outline-none focus:ring-2 focus:ring-orange-300 font-bold text-gray-700 shadow-inner" placeholder="10-digit number">
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-black text-gray-400 uppercase ml-2">Email (Optional)</label>
                            <input type="email" id="cust-email" value="${editData.email}" class="w-full p-5 bg-gray-50 border-none rounded-2xl outline-none focus:ring-2 focus:ring-orange-300 font-bold text-gray-700 shadow-inner" placeholder="name@mail.com">
                        </div>
                        <div class="pt-4">
                            <button type="submit" class="w-full bg-orange-500 text-white py-6 rounded-[2rem] font-black text-2xl shadow-xl hover:bg-orange-600 transition-all uppercase tracking-widest active:scale-95">
                                ${editCustomerId ? 'Update Customer' : 'Save & Select'}
                            </button>
                        </div>
                    </form>
                </div>`;
                }

                else if (currentView === 'payment') {
                    const totalVal = document.getElementById('grand-total').innerText;
                    const numericTotal = parseFloat(totalVal.replace('₹', ''));

                    container.innerHTML = `
    <div class="flex h-full gap-6 animate-fade-in">
        <!-- Left Panel - Order Summary -->
        <div class="w-1/3 bg-white p-8 rounded-[3rem] shadow-xl border border-gray-100 flex flex-col">
            <div class="flex-1">
                <button onclick="navigateTo('products')" 
                        class="mb-6 text-gray-400 hover:text-orange-500 flex items-center gap-2 font-bold uppercase text-xs">
                    <i class="fa fa-arrow-left"></i> Back to POS
                </button>
                
                <h2 class="text-2xl font-black text-gray-800 uppercase mb-6 tracking-tighter">Payable Amount</h2>
                
                <div class="bg-gradient-to-r from-orange-500 to-orange-600 p-6 rounded-3xl text-center mb-6">
                    <span class="text-4xl font-black text-white">${totalVal}</span>
                </div>
                
                <!-- Customer Details -->
                <div class="mb-6 p-4 bg-gray-50 rounded-2xl">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center">
                            <i class="fa fa-user text-orange-500"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-gray-500">Customer</p>
                            <p class="font-black text-gray-800">${selectedCustomer.name}</p>
                        </div>
                    </div>
                    
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Subtotal:</span>
                            <span class="font-bold">${document.getElementById('sub-total').innerText}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">GST:</span>
                            <span class="font-bold">${document.getElementById('tax-total').innerText}</span>
                        </div>
                        ${document.getElementById('discount-row') && !document.getElementById('discount-row').classList.contains('hidden') ?
                            `<div class="flex justify-between text-green-600">
                                <span>Discount:</span>
                                <span class="font-bold">${document.getElementById('discount-amount').innerText}</span>
                            </div>` : ''}
                    </div>
                </div>
                
                <!-- Payment Method Selection -->
                <div class="mb-6">
                    <h3 class="text-sm font-black uppercase text-gray-400 mb-3">Payment Method</h3>
                    
                    <div class="grid grid-cols-1 gap-3">
                        <button id="pay-cash-btn"
                                onclick="selectPaymentMethod('cash')"
                                class="payment-method-btn bg-gradient-to-r from-green-500 to-green-600 text-white py-4 rounded-2xl font-black uppercase text-lg hover:from-green-600 hover:to-green-700 transition-all flex items-center justify-center gap-3 border-2 border-green-600">
                            <i class="fa fa-money-bill-wave text-xl"></i> Cash Payment
                        </button>
                        
                        <button id="pay-paypal-btn"
                                onclick="selectPaymentMethod('paypal')"
                                class="payment-method-btn bg-gradient-to-r from-blue-500 to-blue-600 text-white py-4 rounded-2xl font-black uppercase text-lg hover:from-blue-600 hover:to-blue-700 transition-all flex items-center justify-center gap-3">
                            <i class="fab fa-paypal text-xl"></i> PayPal / Card
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Process Order Button -->
            <button onclick="processOrderPayment()" 
                    id="process-order-btn"
                    class="w-full bg-gradient-to-r from-orange-500 to-orange-600 text-white py-5 rounded-3xl font-black text-xl uppercase hover:from-orange-600 hover:to-orange-700 transition-all shadow-lg disabled:opacity-50 disabled:cursor-not-allowed"
                    disabled>
                <i class="fa fa-lock mr-2"></i> Complete Payment
            </button>
        </div>

        <!-- Right Panel - Payment Details -->
        <div class="flex-1 bg-white p-8 rounded-[3rem] shadow-xl border border-gray-100">
            <div id="payment-details-container">
                <!-- Default: Cash Payment Interface -->
                <div class="h-full">
                    <h3 class="text-2xl font-black text-gray-800 mb-8 flex items-center gap-3">
                        <i class="fa fa-money-bill-wave text-green-500"></i>
                        <span>Cash Payment</span>
                    </h3>
                    
                    <!-- Amount Display -->
                    <div class="bg-gray-50 rounded-3xl p-6 mb-8 border-2 border-dashed border-gray-200">
                        <div class="text-center mb-2">
                            <div class="text-gray-500 text-sm font-bold uppercase">Cash Received</div>
                            <div id="cash-amount-display" class="text-6xl font-black text-gray-800 mt-2">₹0</div>
                        </div>
                    </div>
                    
                    <!-- Numeric Keypad -->
                    <div class="grid grid-cols-3 gap-4">
                        ${[1, 2, 3, 4, 5, 6, 7, 8, 9, 'C', 0, '⌫'].map(key => `
                            <button onclick="handleCashKey('${key}')" 
                                    class="h-20 bg-gray-50 hover:bg-green-500 hover:text-white rounded-2xl text-2xl font-black transition-all active:scale-95 shadow-sm ${key === 'C' ? 'bg-red-50 text-red-500 hover:bg-red-500' : ''}">
                                ${key === '⌫' ? '<i class="fa fa-backspace"></i>' : key}
                            </button>
                        `).join('')}
                    </div>
                    
                    <!-- Quick Amount Buttons -->
                    <div class="grid grid-cols-4 gap-3 mt-6">
                        <button onclick="quickCashAmount(100)" 
                                class="py-3 bg-gray-800 text-white rounded-xl font-bold hover:bg-green-600 transition">+ ₹100</button>
                        <button onclick="quickCashAmount(500)" 
                                class="py-3 bg-gray-800 text-white rounded-xl font-bold hover:bg-green-600 transition">+ ₹500</button>
                        <button onclick="quickCashAmount(1000)" 
                                class="py-3 bg-gray-800 text-white rounded-xl font-bold hover:bg-green-600 transition">+ ₹1000</button>
                        <button onclick="exactCashAmount(${numericTotal})" 
                                class="py-3 bg-green-600 text-white rounded-xl font-bold hover:bg-green-700 transition">Exact</button>
                    </div>
                    
                    <!-- Change Calculation -->
                    <div class="mt-8 p-6 bg-gradient-to-r from-green-50 to-emerald-50 rounded-3xl border border-green-100">
                        <div class="grid grid-cols-2 gap-6">
                            <div class="text-center">
                                <div class="text-green-600 text-xs font-black uppercase mb-2">Amount Due</div>
                                <div class="text-3xl font-black text-green-700">${totalVal}</div>
                            </div>
                            <div class="text-center">
                                <div class="text-green-600 text-xs font-black uppercase mb-2">Change</div>
                                <div id="change-amount" class="text-3xl font-black text-green-700">₹0.00</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>`;

                    selectPaymentMethod('cash');
                }

                else if (currentView === 'orders') {
                    const searchVal = document.getElementById('pos-search').value.toLowerCase();
                    let ordersToDisplay = allOrders;

                    if (searchVal.trim() !== '') {
                        ordersToDisplay = allOrders.filter(order => {
                            return (
                                (order.id && order.id.toLowerCase().includes(searchVal)) ||
                                (order.customer && order.customer.toLowerCase().includes(searchVal)) ||
                                (order.customer_phone && order.customer_phone.includes(searchVal)) ||
                                (order.total && order.total.toLowerCase().includes(searchVal))
                            );
                        });
                    }

                    container.innerHTML = `
        <div class="h-full animate-fade-in">
            <!-- Header with search results info -->
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-3xl font-black text-gray-800 uppercase tracking-tighter">Order History</h2>
                    ${searchVal.trim() !== '' ?
                            `<p class="text-orange-600 text-sm font-bold mt-1">
                            <i class="fa fa-search"></i> ${ordersToDisplay.length} orders found for "${searchVal}"
                            <button onclick="document.getElementById('pos-search').value=''; handleSearch();" 
                                    class="ml-3 text-orange-400 hover:text-orange-600 text-xs font-bold underline">
                                Clear search
                            </button>
                        </p>` :
                            `<p class="text-gray-400 text-sm font-bold mt-1">Total ${allOrders.length} orders</p>`
                        }
                </div>
                
                <!-- Export/Print Button (Optional) -->
                
            </div>
            
            <!-- Orders Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6 overflow-y-auto pr-2" style="max-height: calc(100vh - 180px);">
                ${ordersToDisplay.length === 0 ?
                            `<div class="col-span-full text-center py-20">
                        <div class="bg-white border-2 border-dashed border-gray-200 rounded-3xl p-10 max-w-md mx-auto">
                            <i class="fa ${searchVal.trim() !== '' ? 'fa-search' : 'fa-receipt'} text-5xl text-gray-300 mb-4"></i>
                            <h3 class="text-xl font-black text-gray-400 mb-2">
                                ${searchVal.trim() !== '' ? 'No Orders Found' : 'No Orders Yet'}
                            </h3>
                            <p class="text-gray-500 mb-6">
                                ${searchVal.trim() !== '' ?
                                'Try searching with different keywords' :
                                'Start selling to see orders here'
                            }
                            </p>
                            ${searchVal.trim() !== '' ?
                                `<button onclick="clearOrderSearch()" 
                                        class="bg-orange-500 text-white px-6 py-3 rounded-xl font-bold hover:bg-orange-600 transition-all">
                                    Clear Search
                                </button>` :
                                `<button onclick="navigateTo('products')" 
                                        class="bg-orange-500 text-white px-6 py-3 rounded-xl font-bold hover:bg-orange-600 transition-all">
                                    Go to POS
                                </button>`
                            }
                        </div>
                    </div>` :
                            ordersToDisplay.map(order => `
                        <div onclick="showOrderDetails('${order.id}')" 
                             class="bg-white rounded-3xl shadow-lg border-2 border-transparent hover:border-orange-400 cursor-pointer transition-all overflow-hidden group animate-fade-in">
                            <!-- Order Header -->
                            <div class="bg-gradient-to-r from-orange-500 to-orange-600 p-6 text-white">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h3 class="text-2xl font-black tracking-tight">${order.id}</h3>
                                        <p class="text-orange-100 text-sm font-bold mt-1">${order.date}</p>
                                    </div>
                                    <div class="bg-white/20 p-2 rounded-xl backdrop-blur-sm">
                                        <i class="fa fa-receipt text-xl"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Order Details -->
                            <div class="p-6">
                                <div class="flex justify-between items-center mb-4">
                                    <div>
                                        <p class="text-gray-500 text-xs font-bold uppercase">Customer</p>
                                        <p class="font-black text-gray-800">${order.customer}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-gray-500 text-xs font-bold uppercase">Payment</p>
                                        <span class="text-[10px] ${order.payment_method === 'Cash' ? 'bg-green-100 text-green-600' : 'bg-blue-100 text-blue-600'} px-3 py-1 rounded-full font-bold uppercase">
                                            ${order.payment_method || 'Cash'}
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="mb-4">
                                    <p class="text-gray-500 text-xs font-bold uppercase">Items</p>
                                    <p class="font-bold text-gray-700">
                                        ${order.items ? order.items.length : 0} items
                                    </p>
                                </div>
                                
                                <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                                    <span class="text-gray-400 font-bold uppercase text-sm">Total</span>
                                    <span class="text-3xl font-black text-orange-600">${order.total}</span>
                                </div>
                                
                                <button onclick="event.stopPropagation(); showOrderDetails('${order.id}')"
                                        class="w-full mt-6 bg-orange-50 text-orange-600 py-3 rounded-xl font-bold text-sm hover:bg-orange-100 transition-all flex items-center justify-center gap-2 group-hover:bg-orange-500 group-hover:text-white">
                                    <i class="fa fa-eye"></i> View Invoice
                                </button>
                            </div>
                        </div>
                    `).join('')
                        }
            </div>
        </div>`;
                }
            }
            let selectedPaymentMethod = 'cash';
            let cashAmount = 0;
            let paypalOrderId = null;

            function selectPaymentMethod(method) {
                selectedPaymentMethod = method;

                document.getElementById('pay-cash-btn').className =
                    method === 'cash'
                        ? 'payment-method-btn bg-gradient-to-r from-green-500 to-green-600 text-white py-4 rounded-2xl font-black uppercase text-lg hover:from-green-600 hover:to-green-700 transition-all flex items-center justify-center gap-3 border-2 border-green-600'
                        : 'payment-method-btn bg-gray-200 text-gray-700 py-4 rounded-2xl font-black uppercase text-lg hover:bg-gray-300 transition-all flex items-center justify-center gap-3';

                document.getElementById('pay-paypal-btn').className =
                    method === 'paypal'
                        ? 'payment-method-btn bg-gradient-to-r from-blue-500 to-blue-600 text-white py-4 rounded-2xl font-black uppercase text-lg hover:from-blue-600 hover:to-blue-700 transition-all flex items-center justify-center gap-3 border-2 border-blue-600'
                        : 'payment-method-btn bg-gray-200 text-gray-700 py-4 rounded-2xl font-black uppercase text-lg hover:bg-gray-300 transition-all flex items-center justify-center gap-3';

                updatePaymentInterface();
            }

            function updatePaymentInterface() {
                const container = document.getElementById('payment-details-container');
                const totalVal = document.getElementById('grand-total').innerText;
                const numericTotal = parseFloat(totalVal.replace('₹', ''));

                if (selectedPaymentMethod === 'cash') {
                    container.innerHTML = `
            <div class="h-full">
                <h3 class="text-2xl font-black text-gray-800 mb-8 flex items-center gap-3">
                    <i class="fa fa-money-bill-wave text-green-500"></i>
                    <span>Cash Payment</span>
                </h3>
                
                <!-- Amount Display -->
                <div class="bg-gray-50 rounded-3xl p-6 mb-8 border-2 border-dashed border-gray-200">
                    <div class="text-center mb-2">
                        <div class="text-gray-500 text-sm font-bold uppercase">Cash Received</div>
                        <div id="cash-amount-display" class="text-6xl font-black text-gray-800 mt-2">₹${cashAmount.toLocaleString()}</div>
                    </div>
                </div>
                
                <!-- Numeric Keypad -->
                <div class="grid grid-cols-3 gap-4">
                    ${[1, 2, 3, 4, 5, 6, 7, 8, 9, 'C', 0, '⌫'].map(key => `
                        <button onclick="handleCashKey('${key}')" 
                                class="h-20 bg-gray-50 hover:bg-green-500 hover:text-white rounded-2xl text-2xl font-black transition-all active:scale-95 shadow-sm ${key === 'C' ? 'bg-red-50 text-red-500 hover:bg-red-500' : ''}">
                            ${key === '⌫' ? '<i class="fa fa-backspace"></i>' : key}
                        </button>
                    `).join('')}
                </div>
                
                <!-- Quick Amount Buttons -->
                <div class="grid grid-cols-4 gap-3 mt-6">
                    <button onclick="quickCashAmount(100)" 
                            class="py-3 bg-gray-800 text-white rounded-xl font-bold hover:bg-green-600 transition">+ ₹100</button>
                    <button onclick="quickCashAmount(500)" 
                            class="py-3 bg-gray-800 text-white rounded-xl font-bold hover:bg-green-600 transition">+ ₹500</button>
                    <button onclick="quickCashAmount(1000)" 
                            class="py-3 bg-gray-800 text-white rounded-xl font-bold hover:bg-green-600 transition">+ ₹1000</button>
                    <button onclick="exactCashAmount(${numericTotal})" 
                            class="py-3 bg-green-600 text-white rounded-xl font-bold hover:bg-green-700 transition">Exact</button>
                </div>
                
                <!-- Change Calculation -->
                <div class="mt-8 p-6 bg-gradient-to-r from-green-50 to-emerald-50 rounded-3xl border border-green-100">
                    <div class="grid grid-cols-2 gap-6">
                        <div class="text-center">
                            <div class="text-green-600 text-xs font-black uppercase mb-2">Amount Due</div>
                            <div class="text-3xl font-black text-green-700">${totalVal}</div>
                        </div>
                        <div class="text-center">
                            <div class="text-green-600 text-xs font-black uppercase mb-2">Change</div>
                            <div id="change-amount" class="text-3xl font-black text-green-700">₹${(cashAmount - numericTotal >= 0 ? (cashAmount - numericTotal).toFixed(2) : '0.00')}</div>
                        </div>
                    </div>
                </div>
            </div>`;

                    updateProcessButton();

                } else if (selectedPaymentMethod === 'paypal') {
                    container.innerHTML = `
            <div class="h-full">
                <h3 class="text-2xl font-black text-gray-800 mb-8 flex items-center gap-3">
                    <i class="fab fa-paypal text-blue-500"></i>
                    <span>PayPal Payment</span>
                </h3>
                
                <!-- PayPal Info -->
                <div class="text-center mb-8">
                    <div class="w-32 h-32 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fab fa-paypal text-6xl text-blue-600"></i>
                    </div>
                    <h4 class="text-3xl font-black text-gray-800 mb-2">Secure Online Payment</h4>
                    <p class="text-gray-600 mb-6">Pay with PayPal, Credit Card, or Debit Card</p>
                    
                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 p-8 rounded-3xl border border-blue-100 max-w-md mx-auto">
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-lg font-bold text-gray-700">Total Amount:</span>
                            <span class="text-4xl font-black text-orange-600">${totalVal}</span>
                        </div>
                        
                        <div class="text-sm text-gray-500 text-center mt-4">
                            <i class="fa fa-lock mr-2"></i> 100% Secure Payment
                        </div>
                    </div>
                </div>
                
                <!-- PayPal Button Container -->
                <div id="paypal-button-container" class="mt-8 max-w-md mx-auto"></div>
                
                <!-- Test Mode Notice -->
                <div class="mt-8 p-4 bg-yellow-50 border border-yellow-200 rounded-2xl text-center">
                    <p class="text-yellow-700 text-sm font-bold">
                        <i class="fa fa-info-circle mr-2"></i>
                        TEST MODE: Use PayPal Sandbox credentials
                    </p>
                    <p class="text-yellow-600 text-xs mt-1">
                        Email: sb-duzh249105939@business.example.com
                    </p>
                </div>
            </div>`;

                    initializePayPalButtons(numericTotal);
                    updateProcessButton();
                }
            }

            function handleCashKey(key) {
                if (key === 'C') {
                    cashAmount = 0;
                } else if (key === '⌫') {
                    cashAmount = Math.floor(cashAmount / 10);
                } else {
                    cashAmount = (cashAmount * 10) + parseInt(key);
                }
                updatePaymentInterface();
            }

            function quickCashAmount(amount) {
                cashAmount += amount;
                updatePaymentInterface();
            }

            function exactCashAmount(total) {
                cashAmount = total;
                updatePaymentInterface();
            }

            function showPaymentError(message) {
                const container = document.getElementById('payment-details-container');
                if (!container) {
                    alert(message);
                    return;
                }

                container.innerHTML = `
        <div class="flex flex-col items-center justify-center h-full p-8">
            <div class="text-center max-w-md">
                <div class="w-24 h-24 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fa fa-exclamation-triangle text-4xl text-red-500"></i>
                </div>
                
                <h3 class="text-2xl font-black text-gray-800 mb-3">Payment Error</h3>
                <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6 text-left">
                    <p class="text-red-700 whitespace-pre-line">${message}</p>
                </div>
                
                <div class="space-y-3">
                    <button onclick="selectPaymentMethod('cash')" 
                            class="w-full bg-green-600 text-white py-4 rounded-2xl font-bold hover:bg-green-700 transition flex items-center justify-center gap-2">
                        <i class="fa fa-money-bill-wave"></i> Switch to Cash Payment
                    </button>
                    
                    <button onclick="location.reload()" 
                            class="w-full bg-gray-600 text-white py-3 rounded-xl font-bold hover:bg-gray-700 transition">
                        <i class="fa fa-refresh mr-2"></i> Refresh Page
                    </button>
                </div>
                
                <!-- Test Mode Notice -->
                ${window.location.hostname.includes('localhost') ? `
                <div class="mt-6 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <p class="text-yellow-700 text-sm">
                        <i class="fa fa-info-circle mr-2"></i>
                        <strong>TEST MODE:</strong> Use PayPal Sandbox
                    </p>
                    <p class="text-yellow-600 text-xs mt-1">
                        Email: sb-duzh249105939@business.example.com
                    </p>
                </div>
                ` : ''}
            </div>
        </div>
    `;
            }

            function initializePayPalButtons(totalAmount) {
                const container = document.getElementById('paypal-button-container');
                if (!container) return;

                container.innerHTML = '<div class="text-center py-4 text-gray-400">Loading PayPal...</div>';

                console.log('PayPal Environment:',
                    window.location.hostname.includes('localhost') ||
                        window.location.hostname.includes('127.0.0.1') ?
                        'SANDBOX (Testing)' : 'LIVE (Production)'
                );

                if (window.location.hostname.includes('localhost') ||
                    window.location.hostname.includes('127.0.0.1')) {
                    console.log('Running in development mode - using PayPal Sandbox');
                    console.log('Test Email: sb-duzh249105939@business.example.com');
                }

                console.log('PayPal SDK available:', typeof paypal !== 'undefined');
                console.log('PayPal Buttons available:', typeof paypal?.Buttons !== 'undefined');

                if (typeof paypal === 'undefined') {
                    console.error('PayPal SDK not loaded!');
                    showPaymentError('PayPal payment system is not available. Please use cash payment.');
                    return;
                }

                if (!paypal || !paypal.Buttons) {
                    console.error('PayPal Buttons not available!');
                    showPaymentError('PayPal buttons cannot be loaded. Please refresh the page or use cash payment.');
                    return;
                }

                console.log('Creating PayPal order for amount:', totalAmount);
                console.log('Customer:', selectedCustomer.name);
                console.log('Cart items:', cart.length);

                container.innerHTML = '';

                try {
                    paypal.Buttons({
                        style: {
                            layout: 'vertical',
                            color: 'blue',
                            shape: 'rect',
                            label: 'paypal',
                            height: 55,
                            tagline: false
                        },

                        createOrder: function (data, actions) {
                            console.log('Creating PayPal order...');

                            const includeItems = cart.length <= 10;

                            let purchaseUnit = {
                                amount: {
                                    value: totalAmount.toFixed(2),
                                    currency_code: "INR"
                                },
                                description: `POS Sale - ${selectedCustomer.name} (${cart.length} items)`,
                                invoice_id: 'POS-' + Date.now()
                            };

                            if (includeItems && cart.length > 0) {
                                let itemTotal = 0;
                                let taxTotal = 0;

                                cart.forEach(item => {
                                    itemTotal += item.price * item.qty;
                                    if (item.taxRate && item.taxRate > 0) {
                                        taxTotal += (item.price * item.qty * item.taxRate) / 100;
                                    }
                                });

                                purchaseUnit.amount.breakdown = {
                                    item_total: {
                                        value: itemTotal.toFixed(2),
                                        currency_code: "INR"
                                    },
                                    tax_total: {
                                        value: taxTotal.toFixed(2),
                                        currency_code: "INR"
                                    }
                                };

                                purchaseUnit.items = cart.map(item => ({
                                    name: item.title.substring(0, 127),
                                    unit_amount: {
                                        value: item.price.toFixed(2),
                                        currency_code: "INR"
                                    },
                                    quantity: item.qty.toString(),
                                    category: 'PHYSICAL_GOODS'
                                }));
                            }

                            console.log('Purchase Unit:', purchaseUnit);

                            return actions.order.create({
                                purchase_units: [purchaseUnit],
                                application_context: {
                                    shipping_preference: 'NO_SHIPPING'
                                }
                            }).then(function (orderId) {
                                console.log('✅ PayPal Order Created:', orderId);
                                return orderId;
                            });
                        },

                        onApprove: function (data, actions) {
                            console.log('✅ PayPal Payment Approved:', data);
                            return actions.order.capture().then(function (details) {
                                console.log('✅ PayPal Payment Complete:', details);

                                paypalOrderId = data.orderID;

                                updateProcessButton();

                                showPaymentSuccess('PayPal', details.payer.email_address);

                                console.log('💰 Payment successful! Order ID:', paypalOrderId);
                                console.log('👤 Payer:', details.payer);
                                console.log('💳 Amount:', details.purchase_units[0].amount);
                            }).catch(function (err) {
                                console.error('❌ PayPal Capture Error:', err);
                                showPaymentError('Payment capture failed: ' + (err.message || 'Unknown error'));
                            });
                        },

                        onError: function (err) {
                            console.error('❌ PayPal Detailed Error:', err);
                            console.error('Error Stack:', err?.stack);

                            let errorMsg = '❌ Payment failed. ';

                            if (err && err.message) {
                                errorMsg += 'Reason: ' + err.message;

                                if (err.message.includes('client-id')) {
                                    errorMsg += '\n\n⚠️ PayPal Client ID may be incorrect.';
                                    errorMsg += '\nCurrent Client ID: ' +
                                        (window.location.href.includes('ATWC1tIXgeKAsppDGs5mFkXn90NYYCPZ5RoB7Ml_RDf3q2tSZ6__ZtJ25nThBl5Xm3OihNo_G8B65C1M') ?
                                            'ATWC1...C1M (Sandbox)' : 'Check client ID');
                                }
                                if (err.message.includes('sandbox') || err.message.includes('test')) {
                                    errorMsg += '\n\nℹ️ Using PayPal Sandbox. Test with sandbox credentials.';
                                    errorMsg += '\nTest Email: sb-duzh249105939@business.example.com';
                                }
                                if (err.message.includes('INR')) {
                                    errorMsg += '\n\n⚠️ INR (Indian Rupees) may not be supported in your region.';
                                }
                            } else {
                                errorMsg += 'Please try again or use cash payment.';
                            }

                            showPaymentError(errorMsg);

                            setTimeout(() => {
                                const retryBtn = document.createElement('button');
                                retryBtn.className = 'mt-4 bg-blue-600 text-white px-4 py-2 rounded-lg font-bold';
                                retryBtn.innerHTML = '<i class="fab fa-paypal mr-2"></i> Retry PayPal';
                                retryBtn.onclick = function () {
                                    initializePayPalButtons(totalAmount);
                                };
                                container.appendChild(retryBtn);
                            }, 1000);
                        },

                        onCancel: function (data) {
                            console.log('Payment cancelled by user', data);
                            container.innerHTML = `
                    <div class="text-center p-4 bg-yellow-50 rounded-xl border border-yellow-200">
                        <i class="fa fa-times-circle text-yellow-500 text-2xl mb-2"></i>
                        <p class="text-yellow-700 font-bold">Payment Cancelled</p>
                        <p class="text-yellow-600 text-sm">You can try again or use cash payment.</p>
                        <button onclick="initializePayPalButtons(${totalAmount})" 
                                class="mt-3 bg-blue-500 text-white px-4 py-2 rounded-lg text-sm font-bold">
                            Try Again
                        </button>
                    </div>
                `;
                        }

                    }).render('#paypal-button-container').then(() => {
                        console.log('✅ PayPal buttons rendered successfully');
                    }).catch(err => {
                        console.error('❌ Failed to render PayPal buttons:', err);
                        showPaymentError('Failed to load payment buttons. Please refresh or use cash.');
                    });

                } catch (error) {
                    console.error('❌ Error initializing PayPal:', error);
                    showPaymentError('Payment system error: ' + error.message);
                }
            }

            function updateProcessButton() {
                const btn = document.getElementById('process-order-btn');
                if (!btn) return;

                const total = parseFloat(document.getElementById('grand-total').innerText.replace('₹', ''));

                if (selectedPaymentMethod === 'cash') {
                    if (cashAmount >= total) {
                        btn.disabled = false;
                        btn.innerHTML = `<i class="fa fa-check mr-2"></i> Complete Cash Order (₹${(cashAmount - total).toFixed(2)} change)`;
                    } else {
                        btn.disabled = true;
                        btn.innerHTML = `<i class="fa fa-lock mr-2"></i> Enter Cash Amount`;
                    }
                } else if (selectedPaymentMethod === 'paypal') {
                    if (paypalOrderId) {
                        btn.disabled = false;
                        btn.innerHTML = `<i class="fab fa-paypal mr-2"></i> Complete PayPal Order`;
                    } else {
                        btn.disabled = true;
                        btn.innerHTML = `<i class="fa fa-lock mr-2"></i> Complete PayPal Payment First`;
                    }
                }
            }

            function showPaymentSuccess(method, details = '') {
                const container = document.getElementById('payment-details-container');
                const totalVal = document.getElementById('grand-total').innerText;

                container.innerHTML = `
        <div class="flex flex-col items-center justify-center h-full">
            <div class="text-center">
                <div class="w-32 h-32 bg-gradient-to-br from-green-50 to-emerald-50 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fa fa-check-circle text-6xl text-green-500"></i>
                </div>
                
                <h3 class="text-3xl font-black text-gray-800 mb-3">Payment Successful!</h3>
                <p class="text-gray-600 mb-2">${method} payment completed</p>
                <p class="text-gray-500 text-sm mb-6">${details}</p>
                
                <div class="bg-gradient-to-r from-green-50 to-emerald-50 p-6 rounded-3xl border border-green-100 max-w-md mx-auto">
                    <div class="flex justify-between items-center">
                        <span class="text-lg font-bold text-gray-700">Amount Paid:</span>
                        <span class="text-3xl font-black text-green-600">${totalVal}</span>
                    </div>
                    <p class="text-green-600 text-sm mt-2">
                        <i class="fa fa-clock mr-1"></i> ${new Date().toLocaleTimeString()}
                    </p>
                </div>
                
                <button onclick="processOrderPayment()" 
                        class="mt-8 bg-gradient-to-r from-orange-500 to-orange-600 text-white py-4 px-8 rounded-2xl font-black text-lg uppercase hover:from-orange-600 hover:to-orange-700 transition-all shadow-lg">
                    <i class="fa fa-receipt mr-2"></i> Complete Order & Generate Invoice
                </button>
                
                <p class="text-gray-400 text-xs mt-4">
                    Order will be processed automatically...
                </p>
            </div>
        </div>
    `;
            }

            function processOrderPayment() {
                const total = parseFloat(document.getElementById('grand-total').innerText.replace('₹', ''));

                const orderData = {
                    payment_method: selectedPaymentMethod,
                    payment_details: selectedPaymentMethod === 'cash' ? {
                        cash_received: cashAmount,
                        cash_change: cashAmount - total,
                        change_given: cashAmount - total
                    } : {
                        paypal_order_id: paypalOrderId,
                        method: 'PayPal'
                    }
                };

                confirmOrderWithPayment(orderData);
            }

            function confirmOrderWithPayment(paymentData) {
                const total = parseFloat(document.getElementById('grand-total').innerText.replace('₹', ''));
                const orderId = "ORD-" + Math.floor(100000 + Math.random() * 900000);

                const orderItems = cart.map(item => ({
                    name: item.title,
                    id: item.id,
                    quantity: item.qty,
                    price: item.price,
                    total: item.price * item.qty
                }));

                const orderData = {
                    id: orderId,
                    date: new Date().toLocaleString('en-IN'),
                    customer: selectedCustomer.name,
                    customer_email: selectedCustomer.email || '',
                    customer_phone: selectedCustomer.phone || '',
                    total: `₹${total.toFixed(2)}`,
                    items: orderItems,
                    cart: cart,
                    status: "Completed",
                    payment_method: paymentData.payment_method === 'cash' ? "Cash" : "PayPal",
                    payment_details: paymentData.payment_details,
                    subtotal: document.getElementById('sub-total').innerText,
                    tax: document.getElementById('tax-total').innerText,
                    timestamp: new Date().toISOString()
                };

                console.log("✅ Order Created:", orderData);

                if (!allOrders) {
                    allOrders = [];
                }

                allOrders.unshift(orderData);
                localStorage.setItem('pos_orders', JSON.stringify(allOrders));

                const payload = {
                    action: 'create_pos_order',
                    order_id: orderId,
                    customer: selectedCustomer.name,
                    customer_email: selectedCustomer.email || '',
                    customer_phone: selectedCustomer.phone || '',
                    total: total,
                    items: orderItems,
                    payment_method: paymentData.payment_method,
                    payment_details: JSON.stringify(paymentData.payment_details)
                };

                fetch("<?php echo admin_url('admin-ajax.php'); ?>", {
                    method: "POST",
                    headers: { "Content-Type": "application/x-www-form-urlencoded" },
                    body: new URLSearchParams(payload)
                })
                    .then(res => res.json())
                    .then(res => {
                        if (res.success) {
                            console.log("✅ WooCommerce order created:", res.order_id);
                        }
                    })
                    .catch(err => {
                        console.log("⚠️ WooCommerce sync failed, local order saved");
                    });

                cart = [];
                updateCartUI();

                let successMsg = `✅ Order #${orderId} created successfully!\n`;
                successMsg += `Total: ₹${total.toFixed(2)}\n`;
                successMsg += `Payment: ${paymentData.payment_method === 'cash' ? 'Cash' : 'PayPal'}\n`;

                if (paymentData.payment_method === 'cash' && paymentData.payment_details.cash_change > 0) {
                    successMsg += `Change Given: ₹${paymentData.payment_details.cash_change.toFixed(2)}\n`;
                }

                successMsg += `Items: ${orderItems.length}\n`;
                successMsg += `Customer: ${selectedCustomer.name}`;

                alert(successMsg);

                navigateTo('orders');

                setTimeout(() => {
                    showOrderDetails(orderId);
                }, 1000);
            }


            function clearOrderSearch() {
                document.getElementById('pos-search').value = '';
                handleSearch();
            }


            function renderPayPalButton(totalAmount) {
                document.getElementById('paypal-button-container').innerHTML = '';

                paypal.Buttons({
                    createOrder: function (data, actions) {
                        return actions.order.create({
                            purchase_units: [{
                                amount: {
                                    value: totalAmount
                                }
                            }]
                        });
                    },
                    onApprove: function (data, actions) {
                        return actions.order.capture().then(function (details) {
                            alert('Payment completed by ' + details.payer.name.given_name);

                            const orderData = {
                                id: orderId,
                                date: new Date().toLocaleString('en-IN'),
                                customer: selectedCustomer.name,
                                customer_email: selectedCustomer.email || '',
                                customer_phone: selectedCustomer.phone || '',
                                total: totalAmount,
                                items: orderItems,
                                cart: cart,
                                status: "Paid via PayPal",
                                payment_method: "Online",
                                subtotal: document.getElementById('sub-total').innerText,
                                tax: document.getElementById('tax-total').innerText
                            };

                            console.log('Order Data:', orderData);
                            alert('Order #' + orderId + ' saved successfully!');
                        });
                    }
                }).render('#paypal-button-container');
            }



            function saveCustomer(e) {
                e.preventDefault();

                const name = document.getElementById('cust-name').value.trim();
                const phone = document.getElementById('cust-phone').value.trim();
                const email = document.getElementById('cust-email').value.trim();

                const duplicate = customers.find(c =>
                    c.phone === phone ||
                    (email && c.email && c.email === email) ||
                    (c.wp_id && c.phone === phone)
                );

                if (duplicate) {
                    alert("⚠️ Same phone number or email already exists!\nCustomer: " + duplicate.name);

                    if (confirm("Do you want to select the existing customer?")) {
                        selectCustomer(duplicate.id);
                    }
                    return;
                }

                saveCustomerToWordPress(name, phone, email);

                if (editCustomerId) {
                    const idx = customers.findIndex(c => c.id === editCustomerId);
                    if (idx !== -1) {
                        customers[idx] = { ...customers[idx], name, phone, email };
                        selectCustomer(customers[idx].id);
                    }
                    editCustomerId = null;
                } else {
                    const newCust = {
                        id: Date.now(),
                        name,
                        phone,
                        email,
                        source: 'pos'
                    };
                    customers.push(newCust);
                    selectCustomer(newCust.id);
                }

                localStorage.setItem('pos_customers', JSON.stringify(customers));
                navigateTo('customers');
            }

            function deleteCustomer(id) {
                const customer = customers.find(c => c.id === id);

                if (customer && customer.source === 'wordpress') {
                    alert("⚠️ This customer was imported from WordPress. Please delete from WordPress admin.");
                    return;
                }

                if (confirm("Delete this customer?")) {
                    customers = customers.filter(c => c.id !== id);
                    if (selectedCustomer.id === id) {
                        selectedCustomer = { id: 0, name: "Guest Customer", phone: "No Phone" };
                        document.getElementById('active-customer-name').innerText = "Guest Customer";
                        document.getElementById('active-customer-phone').innerText = "Change Customer";
                    }
                    localStorage.setItem('pos_customers', JSON.stringify(customers));
                    renderContent();
                }
            }
            function selectCustomer(id) {
                const c = customers.find(item => item.id === id);
                selectedCustomer = c;
                document.getElementById('active-customer-name').innerText = c.name;
                document.getElementById('active-customer-phone').innerText = c.phone;
                navigateTo('products');
            }

            function addToCart(id, title, price) {
                let productData = null;

                document.querySelectorAll('.raw-prod').forEach(rp => {
                    if (rp.dataset.id === id) {
                        console.log('=== ADDING TO CART DEBUG ===');
                        console.log('Product:', rp.dataset.title);
                        console.log('Tax Class:', rp.dataset.taxClass);
                        console.log('Tax Status:', rp.dataset.taxStatus);
                        console.log('Calculated Tax Rate:', getTaxRateForItem(id) + '%');
                        console.log('===========================');

                        productData = rp.dataset;
                    }
                });

                const existing = cart.find(item => item.id === id);
                if (existing) {
                    existing.qty++;
                } else {
                    const cartItem = {
                        id,
                        title,
                        price: parseFloat(price),
                        qty: 1,
                        taxRate: getTaxRateForItem(id) 
                    };

                    if (productData) {
                        if (productData.discount && parseFloat(productData.discount) > 0) {
                            cartItem.discount = parseFloat(productData.discount);
                            cartItem.originalPrice = parseFloat(productData.regularPrice) || parseFloat(price);
                        }
                    }

                    cart.push(cartItem);
                }

                updateCartUI();
            }

            let discountType = 'percent';

            function selectDiscountType(type) {
                discountType = type;

                const percentBtn = document.getElementById('discount-percent-btn');
                const amountBtn = document.getElementById('discount-amount-btn');
                const label = document.getElementById('discount-label');
                const input = document.getElementById('discount-input');

                if (type === 'percent') {
                    percentBtn.className = 'flex-1 bg-orange-500 text-white py-3 rounded-xl font-bold transition-all';
                    amountBtn.className = 'flex-1 bg-gray-100 text-gray-700 py-3 rounded-xl font-bold hover:bg-gray-200 transition-all';
                    label.innerText = 'Discount Percentage';
                    input.placeholder = '10';
                } else {
                    percentBtn.className = 'flex-1 bg-gray-100 text-gray-700 py-3 rounded-xl font-bold hover:bg-gray-200 transition-all';
                    amountBtn.className = 'flex-1 bg-orange-500 text-white py-3 rounded-xl font-bold transition-all';
                    label.innerText = 'Discount Amount (₹)';
                    input.placeholder = '100';
                }

                updateDiscountPreview();
            }

            function quickDiscount(value) {
                const input = document.getElementById('discount-input');
                input.value = value;
                discountType = 'percent';
                selectDiscountType('percent');
                updateDiscountPreview();
            }

            function applyManualDiscount() {
                openDiscountModal();
            }

            function openDiscountModal() {
                const modalHTML = `
        <div id="discount-modal" class="fixed inset-0 bg-black/20 flex items-end justify-end z-40">
            <div class="bg-white w-96 rounded-t-3xl rounded-l-3xl shadow-2xl animate-slide-up">
                <div class="p-6 border-b border-gray-100">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-black text-gray-800">Apply Discount</h3>
                        <button onclick="closeDiscountModal()" class="text-gray-400 hover:text-gray-700 text-xl">&times;</button>
                    </div>
                </div>
                
                <div class="p-6 space-y-4">
                    <!-- Discount Type Tabs -->
                    <div class="flex border-b border-gray-200">
                        <button id="tab-percent" onclick="switchDiscountTab('percent')" 
                            class="flex-1 py-3 text-center font-bold border-b-2 border-orange-500 text-orange-600">
                            Percentage (%)
                        </button>
                        <button id="tab-amount" onclick="switchDiscountTab('amount')" 
                            class="flex-1 py-3 text-center font-bold text-gray-500 hover:text-gray-700">
                            Amount (₹)
                        </button>
                    </div>
                    
                    <!-- Input Section -->
                    <div id="percent-section" class="space-y-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-600 mb-2">Discount Percentage</label>
                            <div class="relative">
                                <input type="number" id="discount-percent-input" value="10" min="0" max="100" step="1"
                                    class="w-full p-4 bg-gray-50 border border-gray-300 rounded-xl text-2xl font-black text-center outline-none focus:border-orange-400 focus:bg-white">
                                <span class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-500 text-lg">%</span>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-3 gap-2">
                            <button onclick="setDiscountPercent(5)" class="py-3 bg-blue-50 text-blue-600 rounded-lg font-bold hover:bg-blue-100">5%</button>
                            <button onclick="setDiscountPercent(10)" class="py-3 bg-blue-50 text-blue-600 rounded-lg font-bold hover:bg-blue-100">10%</button>
                            <button onclick="setDiscountPercent(20)" class="py-3 bg-blue-50 text-blue-600 rounded-lg font-bold hover:bg-blue-100">20%</button>
                        </div>
                    </div>
                    
                    <div id="amount-section" class="space-y-4 hidden">
                        <div>
                            <label class="block text-sm font-bold text-gray-600 mb-2">Discount Amount</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-500 text-lg">₹</span>
                                <input type="number" id="discount-amount-input" value="0" min="0" step="1"
                                    class="w-full pl-12 pr-4 p-4 bg-gray-50 border border-gray-300 rounded-xl text-2xl font-black text-center outline-none focus:border-orange-400 focus:bg-white">
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-3 gap-2">
                            <button onclick="setDiscountAmount(50)" class="py-3 bg-blue-50 text-blue-600 rounded-lg font-bold hover:bg-blue-100">₹50</button>
                            <button onclick="setDiscountAmount(100)" class="py-3 bg-blue-50 text-blue-600 rounded-lg font-bold hover:bg-blue-100">₹100</button>
                            <button onclick="setDiscountAmount(200)" class="py-3 bg-blue-50 text-blue-600 rounded-lg font-bold hover:bg-blue-100">₹200</button>
                        </div>
                    </div>
                    
                    <!-- Preview -->
                    <div class="bg-gray-50 p-4 rounded-xl border border-gray-200">
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-600">Subtotal:</span>
                            <span class="font-bold" id="current-subtotal">₹0.00</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Discount:</span>
                            <span class="font-bold text-green-600" id="discount-preview">-₹0.00</span>
                        </div>
                        <div class="flex justify-between text-lg font-black mt-2 pt-2 border-t border-gray-300">
                            <span>New Total:</span>
                            <span class="text-orange-600" id="new-total-preview">₹0.00</span>
                        </div>
                    </div>
                    
                    <!-- Buttons -->
                    <div class="flex gap-3 pt-2">
                        <button onclick="closeDiscountModal()" 
                            class="flex-1 py-3 bg-gray-100 text-gray-700 rounded-xl font-bold hover:bg-gray-200 transition">
                            Cancel
                        </button>
                        <button onclick="applyDiscountNow()" 
                            class="flex-1 py-3 bg-orange-500 text-white rounded-xl font-bold hover:bg-orange-600 transition">
                            Apply Discount
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;

                const existingModal = document.getElementById('discount-modal');
                if (existingModal) existingModal.remove();

                document.body.insertAdjacentHTML('beforeend', modalHTML);

                updateCurrentValues();
                switchDiscountTab('percent');
                updateDiscountPreview();

                setTimeout(() => {
                    document.getElementById('discount-percent-input').focus();
                    document.getElementById('discount-percent-input').select();
                }, 100);
            }

            function closeDiscountModal() {
                const modal = document.getElementById('discount-modal');
                if (modal) modal.remove();
            }

            function switchDiscountTab(tab) {
                const percentTab = document.getElementById('tab-percent');
                const amountTab = document.getElementById('tab-amount');
                const percentSection = document.getElementById('percent-section');
                const amountSection = document.getElementById('amount-section');

                if (tab === 'percent') {
                    percentTab.className = 'flex-1 py-3 text-center font-bold border-b-2 border-orange-500 text-orange-600';
                    amountTab.className = 'flex-1 py-3 text-center font-bold text-gray-500 hover:text-gray-700';
                    percentSection.classList.remove('hidden');
                    amountSection.classList.add('hidden');

                    setTimeout(() => {
                        document.getElementById('discount-percent-input').focus();
                        document.getElementById('discount-percent-input').select();
                    }, 50);
                } else {
                    percentTab.className = 'flex-1 py-3 text-center font-bold text-gray-500 hover:text-gray-700';
                    amountTab.className = 'flex-1 py-3 text-center font-bold border-b-2 border-orange-500 text-orange-600';
                    percentSection.classList.add('hidden');
                    amountSection.classList.remove('hidden');

                    setTimeout(() => {
                        document.getElementById('discount-amount-input').focus();
                        document.getElementById('discount-amount-input').select();
                    }, 50);
                }
            }

            function setDiscountPercent(value) {
                const input = document.getElementById('discount-percent-input');
                input.value = value;
                switchDiscountTab('percent');
                updateDiscountPreview();
            }

            function setDiscountAmount(value) {
                const input = document.getElementById('discount-amount-input');
                input.value = value;
                switchDiscountTab('amount');
                updateDiscountPreview();
            }

            function updateCurrentValues() {
                const subtotal = parseFloat(document.getElementById('sub-total').innerText.replace('₹', '')) || 0;
                const grandTotal = parseFloat(document.getElementById('grand-total').innerText.replace('₹', '')) || 0;

                document.getElementById('current-subtotal').innerText = '₹' + subtotal.toFixed(2);

                const amountInput = document.getElementById('discount-amount-input');
                if (amountInput) {
                    amountInput.max = subtotal;
                }
            }

            function updateDiscountPreview() {
                const subtotal = parseFloat(document.getElementById('sub-total').innerText.replace('₹', '')) || 0;
                let discountAmount = 0;

                const percentSection = document.getElementById('percent-section');
                if (percentSection && !percentSection.classList.contains('hidden')) {
                    const percentInput = document.getElementById('discount-percent-input');
                    const percent = parseFloat(percentInput.value) || 0;

                    if (percent > 100) percentInput.value = 100;
                    if (percent < 0) percentInput.value = 0;

                    discountAmount = (subtotal * Math.min(percent, 100)) / 100;
                } else {
                    const amountInput = document.getElementById('discount-amount-input');
                    let amount = parseFloat(amountInput.value) || 0;

                    if (amount > subtotal) {
                        amountInput.value = subtotal;
                        amount = subtotal;
                    }
                    if (amount < 0) {
                        amountInput.value = 0;
                        amount = 0;
                    }

                    discountAmount = amount;
                }

                const newTotal = subtotal - discountAmount;

                document.getElementById('discount-preview').innerText = '-₹' + discountAmount.toFixed(2);
                document.getElementById('new-total-preview').innerText = '₹' + newTotal.toFixed(2);
            }

            function applyDiscountNow() {
                const subtotal = parseFloat(document.getElementById('sub-total').innerText.replace('₹', '')) || 0;
                let discountAmount = 0;

                const percentSection = document.getElementById('percent-section');
                if (percentSection && !percentSection.classList.contains('hidden')) {
                    const percentInput = document.getElementById('discount-percent-input');
                    const percent = parseFloat(percentInput.value) || 0;
                    discountAmount = (subtotal * Math.min(percent, 100)) / 100;
                } else {
                    const amountInput = document.getElementById('discount-amount-input');
                    discountAmount = parseFloat(amountInput.value) || 0;
                }

                if (discountAmount <= 0) {
                    alert("Please enter a valid discount amount!");
                    return;
                }

                if (discountAmount > subtotal) {
                    alert("Discount cannot be more than subtotal!");
                    return;
                }

                const grandTotal = subtotal - discountAmount;
                document.getElementById('grand-total').innerText = '₹' + grandTotal.toFixed(2);

                const discountRow = document.getElementById('discount-row');
                if (discountRow) {
                    discountRow.classList.remove('hidden');
                    document.getElementById('discount-amount').innerText = '-₹' + discountAmount.toFixed(2);
                } else {
                    const totalsDiv = document.querySelector('.p-6.bg-white.border-t.space-y-3');
                    const newDiscountRow = document.createElement('div');
                    newDiscountRow.id = 'discount-row';
                    newDiscountRow.className = 'flex justify-between text-green-600 font-bold text-sm uppercase';
                    newDiscountRow.innerHTML = `<span>Discount</span><span id="discount-amount">-₹${discountAmount.toFixed(2)}</span>`;

                    const gstRow = totalsDiv.querySelector('.flex.justify-between.text-gray-400');
                    totalsDiv.insertBefore(newDiscountRow, gstRow);
                }

                closeDiscountModal();
            }

            document.addEventListener('input', function (e) {
                if (e.target && (
                    e.target.id === 'discount-percent-input' ||
                    e.target.id === 'discount-amount-input'
                )) {
                    updateDiscountPreview();
                }
            });

            document.addEventListener('keydown', function (e) {
                if ((e.ctrlKey || e.metaKey) && e.key === 'd') {
                    e.preventDefault();
                    applyManualDiscount();
                }

                if (e.key === 'Escape') {
                    const modal = document.getElementById('discount-modal');
                    if (modal) {
                        closeDiscountModal();
                    }
                }
            });

            const style = document.createElement('style');
            style.textContent = `
    @keyframes slideUp {
        from {
            transform: translateY(100%);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }
    
    .animate-slide-up {
        animation: slideUp 0.3s ease-out;
    }
    
    #discount-modal {
        z-index: 9999;
    }
    
    #discount-modal > div {
            box-shadow: 0 -10px 25px rgba(0, 0, 0, 0.1);

    }
`;
            document.head.appendChild(style);


            function applyDiscount() {
                const input = document.getElementById('discount-input');
                const value = parseFloat(input.value) || 0;
                const subtotal = parseFloat(document.getElementById('sub-total').innerText.replace('₹', ''));

                let discountAmount = 0;

                if (discountType === 'percent') {
                    discountAmount = (subtotal * value) / 100;
                } else {
                    discountAmount = value;
                    if (discountAmount > subtotal) {
                        alert("Discount cannot be more than subtotal!");
                        return;
                    }
                }

                if (discountAmount > 0) {
                    const grandTotal = subtotal - discountAmount;
                    document.getElementById('grand-total').innerText = '₹' + grandTotal.toFixed(2);

                    document.getElementById('discount-row').classList.remove('hidden');
                    document.getElementById('discount-amount').innerText = '-₹' + discountAmount.toFixed(2);

                    if (window.cart && window.cart.length > 0) {
                    }

                    closeDiscountModal();
                } else {
                    alert("Please enter a valid discount amount!");
                }
            }


            function updateCartUI() {
                const container = document.getElementById('cart-items');
                if (cart.length === 0) {
                    container.innerHTML = `<div class="flex flex-col items-center justify-center h-full text-gray-300 italic"><i class="fa fa-shopping-basket text-4xl mb-2 opacity-20"></i><p class="text-sm font-bold opacity-50 uppercase">Empty Cart</p></div>`;
                    updateTotals(0);
                    return;
                }

                let html = '', subtotal = 0, totalDiscount = 0;

                cart.forEach((item, index) => {
                    const itemTotal = item.price * item.qty;
                    subtotal += itemTotal;

                    if (item.originalPrice && item.originalPrice > item.price) {
                        const discountAmount = (item.originalPrice - item.price) * item.qty;
                        totalDiscount += discountAmount;
                    }

                    html += `
<div class="bg-gray-50 p-4 rounded-3xl mb-4 border border-gray-100 shadow-sm animate-fade-in flex justify-between items-center">
    <div class="w-1/2">
        <p class="font-black text-[10px] text-gray-700 uppercase leading-tight mb-1">${item.title}</p>
        <div class="flex items-center gap-1">
            ${item.originalPrice && item.originalPrice > item.price ? `
            <span class="discount-price text-gray-400 text-[9px] line-through">
                ₹${item.originalPrice}
            </span>` : ''}
            
            <span class="text-orange-600 font-black text-xs ${item.originalPrice && item.originalPrice > item.price ? 'discounted-price' : ''}">
                ₹${item.price}
            </span>
            
            ${item.discount && item.discount > 0 ? `
            <span class="discount-badge text-[8px]">
                -${item.discount}%
            </span>` : ''}
            
            <!-- ✅ Tax rate display करें -->
            ${item.taxRate && item.taxRate > 0 ? `
            <span class="text-[8px] bg-blue-100 text-blue-600 px-2 py-1 rounded-full font-bold">
                GST ${item.taxRate}%
            </span>` : `
            <span class="text-[8px] bg-gray-100 text-gray-500 px-2 py-1 rounded-full font-bold">
                No Tax
            </span>`}
        </div>
    </div>
    
    <div class="flex items-center gap-3 bg-white px-3 py-1 rounded-2xl border border-gray-200 shadow-sm">
        <button onclick="changeQty(${index}, -1)" class="w-6 h-6 flex items-center justify-center text-orange-500 hover:bg-orange-50 rounded-full transition-all">
            <i class="fa fa-minus text-[10px]"></i>
        </button>
        <span class="font-black text-gray-800 text-sm w-4 text-center">${item.qty}</span>
        <button onclick="changeQty(${index}, 1)" class="w-6 h-6 flex items-center justify-center text-orange-500 hover:bg-orange-50 rounded-full transition-all">
            <i class="fa fa-plus text-[10px]"></i>
        </button>
    </div>

    <button onclick="removeItem(${index})" class="text-red-300 hover:text-red-500 transition-all ml-2">
        <i class="fa fa-trash-can text-lg"></i>
    </button>
</div>`;
                });

                container.innerHTML = html;
                updateTotals(subtotal, totalDiscount);
            }

            function changeQty(index, delta) {
                cart[index].qty += delta;

                if (cart[index].qty <= 0) {
                    if (confirm("Do you want to remove this item?")) {
                        cart.splice(index, 1);
                    } else {
                        cart[index].qty = 1;
                    }
                }

                updateCartUI();
            }

            function removeItem(i) { cart.splice(i, 1); updateCartUI(); }
            function updateTotals(s, discount = 0) {
                let subtotal = 0;
                let totalTax = 0;

                let taxBreakdown = {};

                cart.forEach(item => {
                    const itemSubtotal = item.price * item.qty;
                    subtotal += itemSubtotal;

                    const taxRate = item.taxRate || getTaxRateForItem(item.id);
                    const itemTax = (itemSubtotal * taxRate) / 100;
                    totalTax += itemTax;

                    if (taxRate > 0) {
                        if (!taxBreakdown[taxRate]) {
                            taxBreakdown[taxRate] = 0;
                        }
                        taxBreakdown[taxRate] += itemTax;
                    }

                    item.taxRate = taxRate;
                    item.taxAmount = itemTax;
                });

                console.log('=== TAX BREAKDOWN ===');
                Object.keys(taxBreakdown).forEach(rate => {
                    console.log(`GST ${rate}%: ₹${taxBreakdown[rate].toFixed(2)}`);
                });
                console.log('Total Tax: ₹' + totalTax.toFixed(2));
                console.log('=====================');

                const grand = subtotal + totalTax - discount;

                document.getElementById('sub-total').innerText = '₹' + subtotal.toFixed(2);
                document.getElementById('tax-total').innerText = '₹' + totalTax.toFixed(2);
                document.getElementById('grand-total').innerText = '₹' + grand.toFixed(2);

                const taxLabel = document.querySelector('#tax-total').previousElementSibling;
                if (totalTax > 0) {
                    const rates = Object.keys(taxBreakdown);
                    if (rates.length === 1) {
                        taxLabel.innerHTML = `GST ${rates[0]}%`;
                    } else {
                        taxLabel.innerHTML = `GST (Multiple Rates)`;
                    }
                } else {
                    taxLabel.innerHTML = `GST`;
                }

            }

            function getTaxRateForItem(productId) {
                let taxRate = 0;

                document.querySelectorAll('.raw-prod').forEach(rp => {
                    if (rp.dataset.id === productId.toString()) {
                        const productTaxClass = rp.dataset.taxClass || '';
                        const taxStatus = rp.dataset.taxStatus || 'none';

                        console.log(`Product: ${rp.dataset.title}`);
                        console.log(`Tax Class: "${productTaxClass}"`);
                        console.log(`Tax Status: "${taxStatus}"`);

                        if (taxStatus !== 'taxable') {
                            console.log('Non-taxable product');
                            return 0;
                        }

                        const matches = productTaxClass.match(/(\d+)/);

                        if (matches && matches[1]) {
                            taxRate = parseInt(matches[1]);
                            console.log(`Extracted tax rate: ${taxRate}%`);
                        } else {
                            if (productTaxClass.toLowerCase().includes('gst')) {
                                taxRate = 18; 
                            } else {
                                taxRate = 0;
                            }
                            console.log(`No number found, using default: ${taxRate}%`);
                        }

                        return taxRate;
                    }
                });

                return taxRate;
            }

            function debugProductTax(productId) {
                document.querySelectorAll('.raw-prod').forEach(rp => {
                    if (rp.dataset.id === productId.toString()) {
                        console.log('Product Tax Debug:', {
                            id: rp.dataset.id,
                            title: rp.dataset.title,
                            taxClass: rp.dataset.taxClass,
                            taxStatus: rp.dataset.taxStatus,
                            calculatedRate: getTaxRateForItem(productId)
                        });
                    }
                });
            }


            function handleSearch() {
                const searchVal = document.getElementById('pos-search').value.toLowerCase();

                if (currentView === 'orders') {
                    filterOrders(searchVal);
                } else {
                    renderContent();
                }
            }
            function filterOrders(searchTerm) {
                const container = document.getElementById('main-content-area');
                if (currentView !== 'orders' || !container) return;

                const allOrders = JSON.parse(localStorage.getItem('pos_orders')) || [];

                let filteredOrders = allOrders;

                if (searchTerm.trim() !== '') {
                    filteredOrders = allOrders.filter(order => {
                        return (
                            (order.id && order.id.toLowerCase().includes(searchTerm)) ||
                            (order.customer && order.customer.toLowerCase().includes(searchTerm)) ||
                            (order.customer_phone && order.customer_phone.includes(searchTerm)) ||
                            (order.total && order.total.toLowerCase().includes(searchTerm))
                        );
                    });
                }

                const ordersGrid = container.querySelector('.orders-grid-container');
                if (ordersGrid) {
                    const ordersList = ordersGrid.querySelector('.space-y-3');
                    if (ordersList) {
                        if (filteredOrders.length === 0) {
                            ordersList.innerHTML = `
                    <div class="col-span-full py-20 text-center text-gray-400 font-bold italic border-2 border-dashed rounded-[2rem]">
                        <i class="fa fa-search text-3xl mb-4 opacity-20"></i>
                        <p>No orders found matching "${searchTerm}"</p>
                    </div>`;
                        } else {
                            ordersList.innerHTML = filteredOrders.map(order => `
                    <div onclick="showOrderDetails('${order.id}')" 
                         class="bg-white p-5 rounded-3xl shadow-sm border-2 border-transparent hover:border-orange-400 cursor-pointer transition-all flex justify-between items-center group">
                        <div>
                            <p class="font-black text-gray-800">${order.id}</p>
                            <p class="text-[10px] font-bold text-gray-400 uppercase">${order.date}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-black text-orange-600">${order.total}</p>
                            <span class="text-[9px] bg-green-100 text-green-600 px-2 py-0.5 rounded-full font-bold uppercase">Paid</span>
                        </div>
                    </div>
                `).join('');
                        }
                    }
                } else {
                    renderContent();
                }
            }
            function clearCart() { if (confirm("Clear current order?")) { cart = []; updateCartUI(); } }

            let p_input = "";

            function openPayment() {
                if (cart.length === 0) {
                    alert("Cart is empty! Please add some products.");
                    return;
                }

                if (selectedCustomer.id === 0) {
                    alert("Please select or add a customer before proceeding to payment!");
                    navigateTo('customers');
                    return;
                }

                p_input = "";
                navigateTo('payment');
            }

            function p_press(n) {
                p_input += n;
                p_update();
            }

            function p_clear() {
                p_input = "";
                p_update();
            }

            function p_quick(val, exact = 0) {
                if (val === 'exact') p_input = exact.toString();
                else p_input = (parseFloat(p_input || 0) + val).toString();
                p_update();
            }

            function p_update() {
                const total = parseFloat(document.getElementById('grand-total').innerText.replace('₹', ''));
                const val = parseFloat(p_input) || 0;

                document.getElementById('p-screen').innerText = "₹" + val.toLocaleString();
                document.getElementById('p-tendered').innerText = "₹" + val.toFixed(2);

                const change = val - total;
                const changeDisp = document.getElementById('p-change');
                const confirmBtn = document.getElementById('p-confirm');

                if (change >= 0) {
                    changeDisp.innerText = "₹" + change.toFixed(2);
                    confirmBtn.disabled = false;
                    confirmBtn.classList.remove('bg-gray-300', 'opacity-50', 'cursor-not-allowed');
                    confirmBtn.classList.add('bg-green-600', 'hover:bg-green-700');
                } else {
                    changeDisp.innerText = "₹0.00";
                    confirmBtn.disabled = true;
                    confirmBtn.classList.add('bg-gray-300', 'opacity-50', 'cursor-not-allowed');
                }
            }
            function closePayment() { document.getElementById('payment-modal').classList.add('hidden'); }
            function calculateChange() {
                const total = parseFloat(document.getElementById('modal-total').innerText.replace('₹', ''));
                const given = parseFloat(document.getElementById('cash-given').value) || 0;
                document.getElementById('balance-change').innerText = '₹' + (given >= total ? (given - total).toFixed(2) : '0.00');
            }
            function confirmOrder() {
                const total = parseFloat(document.getElementById('grand-total').innerText.replace('₹', ''));

                const orderId = "ORD-" + Math.floor(100000 + Math.random() * 900000);

                const orderItems = cart.map(item => ({
                    name: item.title,
                    id: item.id,
                    quantity: item.qty,
                    price: item.price,
                    total: item.price * item.qty
                }));

                const orderData = {
                    id: orderId,
                    date: new Date().toLocaleString('en-IN'),
                    customer: selectedCustomer.name,
                    customer_email: selectedCustomer.email || '',
                    customer_phone: selectedCustomer.phone || '',
                    total: document.getElementById('grand-total').innerText,
                    items: orderItems,
                    cart: cart,
                    status: paymentMethod === 'cash' ? "Completed" : "Paid via PayPal",
                    payment_method: paymentMethod === 'cash' ? "Cash" : "Online",
                    subtotal: document.getElementById('sub-total').innerText,
                    tax: document.getElementById('tax-total').innerText
                };

                console.log("📦 Order Data to be saved:", orderData);
                console.log("📊 Items count:", orderItems.length);

                const payload = {
                    customer: selectedCustomer.name,
                    items: cart.map(item => ({
                        id: item.id,
                        qty: item.qty
                    }))
                };

                fetch("<?php echo admin_url('admin-ajax.php'); ?>", {
                    method: "POST",
                    headers: { "Content-Type": "application/x-www-form-urlencoded" },
                    body: "action=create_pos_order&order=" + JSON.stringify(payload)
                })
                    .then(res => res.json())
                    .then(res => {
                        if (res.success) {
                            console.log("✅ WooCommerce order created:", res.order_id);
                        } else {
                            console.log("⚠️ WooCommerce order failed");
                        }
                    });

                if (!allOrders) {
                    allOrders = [];
                }

                allOrders.unshift(orderData);

                localStorage.setItem('pos_orders', JSON.stringify(allOrders));

                setTimeout(() => {
                    const savedOrders = JSON.parse(localStorage.getItem('pos_orders')) || [];
                    console.log("💾 Check saved orders:", savedOrders);
                    if (savedOrders.length > 0 && savedOrders[0].items) {
                        console.log("✅ Items saved successfully:", savedOrders[0].items.length);
                    } else {
                        console.log("❌ Items NOT saved properly");
                    }
                }, 100);

                cart = [];
                updateCartUI();
                alert("✅ Order #" + orderId + " created successfully!\nTotal: " + orderData.total + "\nItems: " + orderItems.length);

                navigateTo('orders');

                setTimeout(() => {
                    showOrderDetails(orderId);
                }, 1000);
            }

            function fetchWordPressCustomers() {
                fetch("<?php echo admin_url('admin-ajax.php'); ?>", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/x-www-form-urlencoded"
                    },
                    body: new URLSearchParams({
                        action: 'get_wp_customers'
                    })
                })
                    .then(res => res.json())
                    .then(res => {
                        if (res.success) {
                            const wpCustomers = res.data;
                            const localCustomers = JSON.parse(localStorage.getItem('pos_customers')) || [];

                            let mergedCustomers = [...localCustomers];

                            wpCustomers.forEach(wpCust => {
                                const exists = mergedCustomers.find(c =>
                                    c.phone === wpCust.phone ||
                                    (c.email && wpCust.email && c.email === wpCust.email) ||
                                    c.wp_id === wpCust.wp_id
                                );

                                if (!exists) {
                                    mergedCustomers.push({
                                        id: Date.now() + wpCust.wp_id,
                                        name: wpCust.name,
                                        phone: wpCust.phone,
                                        email: wpCust.email,
                                        wp_id: wpCust.wp_id,
                                        source: 'wordpress'
                                    });
                                }
                            });

                            localStorage.setItem('pos_customers', JSON.stringify(mergedCustomers));
                            customers = mergedCustomers;

                            console.log("✅ WordPress customers synced to POS");
                        }
                    })
                    .catch(err => {
                        console.error("❌ Failed to fetch WordPress customers:", err);
                    });
            }

            window.onload = () => {
                fetchWordPressCustomers();

                setTimeout(() => {
                    navigateTo('products');
                }, 500);
            };

            function saveCustomerToWordPress(name, phone, email) {
                fetch("<?php echo admin_url('admin-ajax.php'); ?>", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/x-www-form-urlencoded"
                    },
                    body: new URLSearchParams({
                        action: 'create_pos_user',
                        name: name,
                        phone: phone,
                        email: email
                    })
                })
                    .then(res => res.json())
                    .then(res => {
                        console.log(res);
                        if (res.success) {
                            console.log("✅ POS customer synced to WordPress");
                        } else {
                            console.log("⚠️", res.data);
                        }
                    });
            }

            function fixModalScroll() {
                const modal = document.getElementById('invoice-modal');
                const content = document.getElementById('invoice-content');
                console.log("Modal height:", modal?.offsetHeight);
                console.log("Content height:", content?.offsetHeight);
                console.log("Content scrollHeight:", content?.scrollHeight);
                console.log("Overflowing:", content?.scrollHeight > content?.offsetHeight);


                if (!modal || !content) return;

                modal.style.display = 'flex';
                modal.style.alignItems = 'center';
                modal.style.justifyContent = 'center';

                content.style.overflowY = 'auto';
                content.style.overflowX = 'hidden';
                content.style.maxHeight = 'calc(90vh - 140px)';
                content.style.minHeight = '1000px';

                const tables = content.querySelectorAll('table');
                tables.forEach(table => {
                    table.style.width = '100%';
                    table.style.tableLayout = 'auto';
                });
            }

            document.getElementById('invoice-modal')?.addEventListener('transitionend', function () {
                if (!this.classList.contains('hidden')) {
                    setTimeout(fixModalScroll, 100);
                }
            });

            window.addEventListener('resize', fixModalScroll);

            function showOrderDetails(orderId) {
                document.getElementById('invoice-modal').classList.remove('hidden');

                document.getElementById('invoice-content').innerHTML = `
        <div class="text-center py-20">
            <div class="w-16 h-16 border-4 border-orange-200 border-t-orange-600 rounded-full animate-spin mx-auto mb-4"></div>
            <p class="text-gray-400 font-bold">Loading invoice details...</p>
        </div>`;

                const invoiceModal = document.getElementById('invoice-modal');
                invoiceModal.style.overflow = 'hidden';

                const orderDetailsPanel = document.querySelector('.bg-white.w-full.max-w-4xl.rounded-3xl');
                orderDetailsPanel.style.maxHeight = '90vh';
                orderDetailsPanel.style.overflow = 'hidden';
                orderDetailsPanel.style.display = 'flex';
                orderDetailsPanel.style.flexDirection = 'column';

                const invoiceContent = document.getElementById('invoice-content');
                invoiceContent.style.flex = '1';
                invoiceContent.style.overflowY = 'auto';
                invoiceContent.style.maxHeight = 'calc(90vh - 140px)';
                invoiceContent.style.paddingRight = '8px';

                const localOrder = allOrders.find(o => o.id === orderId);

                if (localOrder) {
                    console.log("📦 Loading local order:", localOrder);
                    renderInvoice(localOrder);
                } else {
                    fetch("<?php echo admin_url('admin-ajax.php'); ?>", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/x-www-form-urlencoded"
                        },
                        body: new URLSearchParams({
                            action: 'get_order_details',
                            order_id: orderId
                        })
                    })
                        .then(res => res.json())
                        .then(res => {
                            if (res.success) {
                                const order = res.data;
                                renderInvoice(order);
                            } else {
                                document.getElementById('invoice-content').innerHTML = `
                        <div class="text-center py-20 text-red-400">
                            <i class="fa fa-exclamation-triangle text-4xl mb-4"></i>
                            <p class="font-bold">Order details not found</p>
                        </div>`;
                            }
                        })
                        .catch(err => {
                            console.error("❌ Error loading order:", err);
                            document.getElementById('invoice-content').innerHTML = `
                    <div class="text-center py-20 text-red-400">
                        <p class="font-bold">Failed to load order details</p>
                    </div>`;
                        });
                }
            }

            let paymentMethod = 'cash';

            function selectPayment(method) {
                paymentMethod = method;

                const cashBtn = document.getElementById('pay-cash');
                const onlineBtn = document.getElementById('pay-online');
                const finishBtn = document.getElementById('p-confirm');

                if (method === 'cash') {
                    cashBtn.className = 'bg-green-600 text-white py-4 rounded-2xl font-black uppercase';
                    onlineBtn.className = 'bg-gray-200 text-gray-700 py-4 rounded-2xl font-black uppercase';
                    finishBtn.disabled = true;
                } else {
                    onlineBtn.className = 'bg-blue-600 text-white py-4 rounded-2xl font-black uppercase';
                    cashBtn.className = 'bg-gray-200 text-gray-700 py-4 rounded-2xl font-black uppercase';
                    finishBtn.disabled = false;
                }
            }

            function renderInvoice(order) {
                const invoiceContent = document.getElementById('invoice-content');

                let itemsHTML = '';
                let subtotal = 0;
                let totalTax = 0;
                let itemWiseTax = [];
                let discountAmount = order.discountAmount || 0;

                function calculateItemTax(itemPrice, itemQty, itemId, itemName) {
                    const taxRate = getTaxRateForItem(itemId);
                    const itemTotal = itemPrice * itemQty;
                    const itemTax = (itemTotal * taxRate) / 100;

                    return {
                        taxRate: taxRate,
                        taxAmount: itemTax,
                        itemTotal: itemTotal
                    };
                }

                if (order.items && Array.isArray(order.items) && order.items.length > 0) {
                    order.items.forEach((item, index) => {
                        const itemPrice = typeof item.price === 'number' ? item.price :
                            parseFloat(item.price?.replace(/[^0-9.-]+/g, '')) || 0;
                        const itemQuantity = item.quantity || item.qty || 1;
                        const itemTotal = item.total || (itemPrice * itemQuantity);

                        const taxInfo = calculateItemTax(itemPrice, itemQuantity, item.id, item.name);

                        subtotal += typeof itemTotal === 'number' ? itemTotal :
                            parseFloat(itemTotal.toString().replace(/[^0-9.-]+/g, '')) || 0;
                        totalTax += taxInfo.taxAmount;

                        if (taxInfo.taxRate > 0) {
                            itemWiseTax.push({
                                name: item.name || 'Unknown Product',
                                taxRate: taxInfo.taxRate,
                                taxAmount: taxInfo.taxAmount
                            });
                        }

                        itemsHTML += `
            <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                <td class="py-4 px-4">
                    <p class="font-bold text-gray-800 text-sm">${index + 1}. ${item.name || 'Unknown Product'}</p>
                    ${item.id ? `<p class="text-[10px] text-gray-500 mt-1">Product ID: ${item.id}</p>` : ''}
                    ${taxInfo.taxRate > 0 ? `<p class="text-[10px] text-blue-600 font-bold mt-1">GST: ${taxInfo.taxRate}%</p>` : ''}
                </td>
                <td class="py-4 px-4 text-center">
                    <span class="bg-orange-100 text-orange-600 px-3 py-1 rounded-lg font-black text-sm min-w-[40px] inline-block">
                        ${itemQuantity}
                    </span>
                </td>
                <td class="py-4 px-4 text-right font-bold text-gray-700">
                    ₹${typeof itemPrice === 'number' ? itemPrice.toFixed(2) : itemPrice || '0.00'}
                </td>
                <td class="py-4 px-4 text-right font-black text-gray-800">
                    ₹${typeof itemTotal === 'number' ? itemTotal.toFixed(2) :
                                (item.total || (itemPrice * itemQuantity)).toFixed(2)}
                </td>
            </tr>`;
                    });
                } else if (order.cart && Array.isArray(order.cart)) {
                    order.cart.forEach((item, index) => {
                        const itemTotal = item.price * item.qty;

                        const taxInfo = calculateItemTax(item.price, item.qty, item.id, item.title);

                        subtotal += itemTotal;
                        totalTax += taxInfo.taxAmount;

                        if (taxInfo.taxRate > 0) {
                            itemWiseTax.push({
                                name: item.title,
                                taxRate: taxInfo.taxRate,
                                taxAmount: taxInfo.taxAmount
                            });
                        }

                        itemsHTML += `
            <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                <td class="py-4 px-4">
                    <p class="font-bold text-gray-800 text-sm">${index + 1}. ${item.title}</p>
                    <p class="text-[10px] text-gray-500 mt-1">ID: ${item.id}</p>
                    ${taxInfo.taxRate > 0 ? `<p class="text-[10px] text-blue-600 font-bold mt-1">GST: ${taxInfo.taxRate}%</p>` : ''}
                </td>
                <td class="py-4 px-4 text-center">
                    <span class="bg-orange-100 text-orange-600 px-3 py-1 rounded-lg font-black text-sm min-w-[40px] inline-block">
                        ${item.qty}
                    </span>
                </td>
                <td class="py-4 px-4 text-right font-bold text-gray-700">₹${item.price.toFixed(2)}</td>
                <td class="py-4 px-4 text-right font-black text-gray-800">₹${itemTotal.toFixed(2)}</td>
            </tr>`;
                    });
                } else {
                    itemsHTML = `
            <tr>
                <td colspan="4" class="py-8 text-center text-gray-400 italic">
                    <i class="fa fa-box-open text-2xl mb-2 opacity-20"></i><br>
                    No items found in this order
                </td>
            </tr>`;
                    subtotal = parseFloat(order.total?.replace(/[^0-9.-]+/g, '')) || 0;
                }

                const gstBreakdown = {};
                itemWiseTax.forEach(item => {
                    if (item.taxRate > 0) {
                        if (!gstBreakdown[item.taxRate]) {
                            gstBreakdown[item.taxRate] = {
                                rate: item.taxRate,
                                amount: 0,
                                items: []
                            };
                        }
                        gstBreakdown[item.taxRate].amount += item.taxAmount;
                        gstBreakdown[item.taxRate].items.push(item.name);
                    }
                });

                if (order.discount_amount) {
                    discountAmount = parseFloat(order.discount_amount.replace(/[^0-9.-]+/g, '')) || 0;
                }

                const grandTotalBeforeDiscount = subtotal + totalTax;
                const finalTotal = grandTotalBeforeDiscount - discountAmount;

                let gstSummaryHTML = '';
                if (totalTax > 0) {
                    gstSummaryHTML = `
        <div class="bg-blue-50 p-6 rounded-3xl border border-blue-100">
            <h3 class="text-lg font-black text-gray-800 mb-4 flex items-center gap-2">
                <i class="fa fa-percentage text-blue-500"></i> GST BREAKDOWN
            </h3>
            <div class="space-y-3">
                ${Object.values(gstBreakdown).map(gst => `
                <div class="flex justify-between items-center bg-white p-3 rounded-xl border border-blue-100">
                    <div>
                        <span class="font-bold text-blue-700">GST ${gst.rate}%</span>
                        <p class="text-xs text-gray-500">${gst.items.length} items</p>
                    </div>
                    <div class="text-right">
                        <span class="font-black text-blue-700">₹${gst.amount.toFixed(2)}</span>
                    </div>
                </div>
                `).join('')}
                <div class="flex justify-between items-center pt-3 border-t border-blue-200">
                    <span class="font-bold text-gray-700">Total GST:</span>
                    <span class="text-xl font-black text-blue-700">₹${totalTax.toFixed(2)}</span>
                </div>
            </div>
        </div>`;
                }

                const customerName = order.customer || selectedCustomer.name || 'Guest Customer';
                const customerEmail = order.customer_email || order.customer?.email || selectedCustomer.email || 'N/A';
                const customerPhone = order.customer_phone || order.customer?.phone || selectedCustomer.phone || 'N/A';

                invoiceContent.innerHTML = `
        <div class="space-y-8 min-h-full">
            <!-- Invoice Header -->
            <div class="bg-gradient-to-r from-orange-500 to-orange-600 rounded-3xl p-8 text-white mb-6">
                <div class="flex justify-between items-start">
                    <div>
                        <h1 class="text-4xl font-black uppercase mb-2">PANTA<span class="text-orange-200">LOONS</span></h1>
                        <p class="text-orange-200 text-sm font-bold">123 Fashion Street, Mumbai | Phone: +91 98765 43210</p>
                    </div>
                    <div class="text-right bg-white/10 p-4 rounded-2xl backdrop-blur-sm">
                        <p class="text-2xl font-black">INVOICE #${order.id || order.order_number || 'N/A'}</p>
                        <p class="text-orange-200 text-sm font-bold mt-1">${order.date || new Date().toLocaleString('en-IN')}</p>
                    </div>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Customer Details -->
                <div class="bg-gray-50 p-6 rounded-3xl border border-gray-100">
                    <h3 class="text-lg font-black text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fa fa-user-circle text-orange-500"></i> CUSTOMER DETAILS
                    </h3>
                    <div class="space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center">
                                <i class="fa fa-user text-orange-500"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Name</p>
                                <p class="font-black text-gray-800">${customerName}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                <i class="fa fa-phone text-blue-500"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Phone</p>
                                <p class="font-black text-gray-800">${customerPhone}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                <i class="fa fa-envelope text-green-500"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Email</p>
                                <p class="font-black text-gray-800">${customerEmail}</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Order Summary -->
                <div class="bg-orange-50 p-6 rounded-3xl border border-orange-100">
                    <h3 class="text-lg font-black text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fa fa-receipt text-orange-500"></i> ORDER SUMMARY
                    </h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600 font-bold">Order Status:</span>
                            <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-xs font-black uppercase">
                                ${order.status || 'Completed'}
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600 font-bold">Payment Method:</span>
                            <span class="font-black text-gray-800">${order.payment_method || 'POS Cash'}</span>
                        </div>
                        <div class="pt-4 border-t border-orange-200">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600 font-bold text-lg">Order Total:</span>
                                <span class="text-3xl font-black text-orange-600">₹${finalTotal.toFixed(2)}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            ${gstSummaryHTML}

            
            
            <!-- Items Table - Scrollable container -->
            <div class="bg-white rounded-3xl border border-gray-100 overflow-hidden shadow-sm">
                <div class="bg-gray-50 p-6 border-b border-gray-100 sticky top-0 z-10">
                    <h3 class="text-lg font-black text-gray-800 flex items-center gap-2">
                        <i class="fa fa-shopping-bag text-orange-500"></i> ORDER ITEMS
                        <span class="text-sm text-gray-500 font-normal ml-2">(${order.items?.length || order.cart?.length || 0} items)</span>
                    </h3>
                </div>
                
                <!-- Scrollable table container -->
                <div class="overflow-x-auto max-h-[400px] invoice-items">
                    <table class="w-full min-w-full">
                        <thead class="bg-gray-50 sticky top-0 z-10">
                            <tr>
                                <th class="text-left p-4 text-gray-500 font-black uppercase text-sm">Product Description</th>
                                <th class="text-center p-4 text-gray-500 font-black uppercase text-sm">Quantity</th>
                                <th class="text-right p-4 text-gray-500 font-black uppercase text-sm">Unit Price</th>
                                <th class="text-right p-4 text-gray-500 font-black uppercase text-sm">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${itemsHTML}
                        </tbody>
                        <tfoot class="bg-gray-50">
                            <tr>
                                <td colspan="3" class="text-right p-4 font-bold text-gray-700 border-t border-gray-200">
                                    Subtotal:
                                </td>
                                <td class="text-right p-4 border-t border-gray-200">
                                    <span class="font-bold text-gray-700">₹${subtotal.toFixed(2)}</span>
                                </td>
                            </tr>
                            ${totalTax > 0 ? `
                            <tr>
                                <td colspan="3" class="text-right p-4 font-bold text-blue-700">
                                    GST:
                                </td>
                                <td class="text-right p-4">
                                    <span class="font-bold text-blue-700">₹${totalTax.toFixed(2)}</span>
                                </td>
                            </tr>
                            ` : ''}
                            ${discountAmount > 0 ? `
                            <tr>
                                <td colspan="3" class="text-right p-4 font-bold text-green-700">
                                    Discount:
                                </td>
                                <td class="text-right p-4">
                                    <span class="font-bold text-green-700">-₹${discountAmount.toFixed(2)}</span>
                                </td>
                            </tr>
                            ` : ''}
                            <tr>
                                <td colspan="3" class="text-right p-4 font-black text-gray-700 text-lg border-t border-gray-300">
                                    GRAND TOTAL:
                                </td>
                                <td class="text-right p-4 border-t border-gray-300">
                                    <span class="text-2xl font-black text-orange-600">₹${finalTotal.toFixed(2)}</span>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            
                        <!-- Tax and Payment Summary -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-gray-50 p-6 rounded-3xl border border-gray-100">
                    <h4 class="text-sm font-black text-gray-800 mb-4 uppercase">Tax Summary</h4>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Subtotal:</span>
                            <span class="font-bold">₹${subtotal.toFixed(2)}</span>
                        </div>
                        ${totalTax > 0 ? `
                        <div class="flex justify-between text-blue-600">
                            <span>GST Total:</span>
                            <span class="font-bold">₹${totalTax.toFixed(2)}</span>
                        </div>
                        ` : ''}
                        ${discountAmount > 0 ? `
                        <div class="flex justify-between text-green-600">
                            <span>Discount:</span>
                            <span class="font-bold">-₹${discountAmount.toFixed(2)}</span>
                        </div>
                        ` : ''}
                        <div class="flex justify-between items-center pt-3 border-t border-gray-200">
                            <span class="font-bold text-gray-700">Grand Total:</span>
                            <span class="text-2xl font-black text-orange-600">₹${finalTotal.toFixed(2)}</span>
                        </div>
                    </div>
                </div>
                
                <div class="bg-orange-50 p-6 rounded-3xl border border-orange-100">
                    <h4 class="text-sm font-black text-gray-800 mb-4 uppercase">Payment Details</h4>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Payment Method:</span>
                            <span class="font-bold">${order.payment_method || 'POS Cash'}</span>
                        </div>
                        ${order.payment_details ? `
                        <div class="flex justify-between">
                            <span class="text-gray-600">Transaction ID:</span>
                            <span class="font-bold text-xs">${order.payment_details.paypal_order_id || order.payment_details.transaction_id || 'N/A'}</span>
                        </div>
                        ` : ''}
                        <div class="pt-4 border-t border-orange-200 text-center">
                            <p class="text-sm text-gray-600">Amount in Words:</p>
                            <p class="font-bold text-gray-800 text-xs mt-1">${amountInWords(finalTotal)}</p>
                        </div>
                    </div>
                </div>
            </div>
            
                                                    <tfoot class="bg-gray-50">
                            <tr>
                                <td colspan="3" class="text-right p-4 font-bold text-gray-700 border-t border-gray-200">
                                    Subtotal:
                                </td>
                                <td class="text-right p-4 border-t border-gray-200">
                                    <span class="font-bold text-gray-700">₹${subtotal.toFixed(2)}</span>
                                </td>
                            </tr>
                            ${totalTax > 0 ? `
                            <tr>
                                <td colspan="3" class="text-right p-4 font-bold text-blue-700">
                                    GST:
                                </td>
                                <td class="text-right p-4">
                                    <span class="font-bold text-blue-700">₹${totalTax.toFixed(2)}</span>
                                </td>
                            </tr>
                            ` : ''}
                            ${discountAmount > 0 ? `
                            <tr>
                                <td colspan="3" class="text-right p-4 font-bold text-green-700">
                                    Discount:
                                </td>
                                <td class="text-right p-4">
                                    <span class="font-bold text-green-700">-₹${discountAmount.toFixed(2)}</span>
                                </td>
                            </tr>
                            ` : ''}
                            <tr>
                                <td colspan="3" class="text-right p-4 font-black text-gray-700 text-lg border-t border-gray-300">
                                    GRAND TOTAL:
                                </td>
                                <td class="text-right p-4 border-t border-gray-300">
                                    <span class="text-2xl font-black text-orange-600">₹${finalTotal.toFixed(2)}</span>
                                </td>
                            </tr>
                        </tfoot>
            <!-- Footer Notes -->
            <div class="border-t border-dashed border-gray-300 pt-6 text-center">
                <p class="text-gray-400 text-sm font-bold">Thank you for shopping with Pantaloons!</p>
                <p class="text-gray-400 text-xs mt-1">This is a computer-generated invoice. No signature required.</p>
                <p class="text-gray-300 text-xs mt-2">For any queries, contact: support@pantaloons.com | +91 98765 43210</p>
            </div>
        </div>`;

                setTimeout(() => {
                    const scrollableTable = invoiceContent.querySelector('.max-h-[400px]');
                    if (scrollableTable) {
                        scrollableTable.style.maxHeight = '400px';
                        scrollableTable.style.overflowY = 'auto';

                        const style = document.createElement('style');
                        style.textContent = `
                .max-h-\\[400px\\]::-webkit-scrollbar {
                    width: 8px;
                }
                
                .max-h-\\[400px\\]::-webkit-scrollbar-track {
                    background: #f1f5f9;
                    border-radius: 10px;
                }
                
                .max-h-\\[400px\\]::-webkit-scrollbar-thumb {
                    background: #f97316;
                    border-radius: 10px;
                }
                
                .max-h-\\[400px\\]::-webkit-scrollbar-thumb:hover {
                    background: #ea580c;
                }
                
                #invoice-content::-webkit-scrollbar {
                    width: 8px;
                }
                
                #invoice-content::-webkit-scrollbar-track {
                    background: #f1f5f9;
                    border-radius: 10px;
                }
                
                #invoice-content::-webkit-scrollbar-thumb {
                    background: #f97316;
                    border-radius: 10px;
                }
                
                #invoice-content::-webkit-scrollbar-thumb:hover {
                    background: #ea580c;
                }
                
                @media print {
                    .max-h-\\[400px\\] {
                        max-height: none !important;
                        overflow: visible !important;
                    }
                    
                    .invoice-items {
                        max-height: none !important;
                        overflow: visible !important;
                    }
                    
                    table {
                        page-break-inside: auto;
                        width: 100%;
                        border-collapse: collapse;
                    }
                    
                    thead {
                        display: table-header-group;
                    }
                    
                    tfoot {
                        display: table-footer-group;
                    }
                    
                    tr {
                        page-break-inside: avoid;
                        page-break-after: auto;
                    }
                }
            `;
                        document.head.appendChild(style);
                    }
                }, 100);
            }
            function amountInWords(num) {
                const ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine'];
                const teens = ['Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
                const tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

                if (num === 0) return 'Zero Rupees';

                function convertLessThanOneThousand(n) {
                    if (n === 0) return '';

                    let result = '';

                    if (n >= 100) {
                        result += ones[Math.floor(n / 100)] + ' Hundred ';
                        n %= 100;
                    }

                    if (n >= 20) {
                        result += tens[Math.floor(n / 10)] + ' ';
                        n %= 10;
                    }

                    if (n >= 10) {
                        result += teens[n - 10] + ' ';
                        n = 0;
                    }

                    if (n > 0) {
                        result += ones[n] + ' ';
                    }

                    return result.trim();
                }

                let result = '';
                const integerPart = Math.floor(num);
                const crore = Math.floor(integerPart / 10000000);
                const lakh = Math.floor((integerPart % 10000000) / 100000);
                const thousand = Math.floor((integerPart % 100000) / 1000);
                const hundred = Math.floor((integerPart % 1000) / 100);
                const remainder = Math.floor(integerPart % 100);

                if (crore > 0) {
                    result += convertLessThanOneThousand(crore) + ' Crore ';
                }

                if (lakh > 0) {
                    result += convertLessThanOneThousand(lakh) + ' Lakh ';
                }

                if (thousand > 0) {
                    result += convertLessThanOneThousand(thousand) + ' Thousand ';
                }

                if (hundred > 0) {
                    result += convertLessThanOneThousand(hundred) + ' Hundred ';
                }

                if (remainder > 0) {
                    result += convertLessThanOneThousand(remainder);
                }

                const paise = Math.round((num % 1) * 100);

                if (result.trim() === '') {
                    result = 'Zero';
                }

                let words = result.trim() + ' Rupees';

                if (paise > 0) {
                    words += ' and ' + convertLessThanOneThousand(paise) + ' Paise';
                }

                return words + ' Only';
            }


            function closeInvoiceModal() {
                document.getElementById('invoice-modal').classList.add('hidden');
            }

            function printInvoice() {
                window.print();
            }



            document.getElementById('invoice-modal').addEventListener('click', function (e) {
                if (e.target === this) {
                    closeInvoiceModal();
                }
            });


            function getCategoryName(categoryId) {
                if (categoryId === 'all') return 'All Categories';

                const categoryFilter = document.getElementById('category-filter');
                if (categoryFilter) {
                    const selectedOption = categoryFilter.querySelector(`option[value="${categoryId}"]`);
                    return selectedOption ? selectedOption.textContent : 'Unknown Category';
                }
                return 'Category';
            }

            function resetCategoryFilter() {
                currentCategoryFilter = 'all';
                const categoryFilter = document.getElementById('category-filter');
                if (categoryFilter) {
                    categoryFilter.value = 'all';
                }
                renderContent();
            }

        </script>

        <div id="invoice-modal"
            class="fixed inset-0 bg-black/70 backdrop-blur-md hidden flex items-center justify-center z-[100] p-4">
            <div class="bg-white w-full max-w-4xl rounded-3xl shadow-2xl overflow-hidden animate-fade-in flex flex-col"
                style="max-height: 90vh; min-height: 80vh;">
                <div
                    class="flex-shrink-0 flex justify-between items-center p-6 border-b bg-gradient-to-r from-orange-50 to-white">
                    <h2 class="text-3xl font-black text-gray-800 uppercase tracking-tight">INVOICE</h2>
                    <div class="flex gap-3">
                        <button onclick="printInvoice()"
                            class="bg-orange-600 text-white px-6 py-3 rounded-2xl font-black text-sm uppercase flex items-center gap-2 hover:bg-orange-700 transition-all shadow-lg">
                            <i class="fa fa-print"></i> PRINT
                        </button>
                        <button onclick="closeInvoiceModal()"
                            class="bg-gray-800 text-white w-12 h-12 rounded-full flex items-center justify-center hover:bg-gray-900 transition-all">
                            <i class="fa fa-times text-xl"></i>
                        </button>
                    </div>
                </div>

                <div id="invoice-content" class="flex-1 overflow-y-auto p-8" style="max-height: calc(90vh - 140px);">
                    <div class="text-center py-20 text-gray-400">
                        <i class="fa fa-receipt text-5xl mb-4 opacity-20"></i>
                        <p class="font-bold uppercase text-sm tracking-widest">Loading invoice details...</p>
                    </div>
                </div>
            </div>
        </div>

        <style>
            @media print {
                body * {
                    visibility: hidden;
                }

                #invoice-modal,
                #invoice-modal * {
                    visibility: visible;
                }

                #invoice-modal {
                    position: fixed;
                    left: 0;
                    top: 0;
                    width: 100%;
                    height: 100%;
                    margin: 0;
                    padding: 0;
                    background: white !important;
                    border-radius: 0 !important;
                    overflow: visible !important;
                    max-height: 95vh !important;
                    display: flex !important;
                    flex-direction: column !important;
                }

                #invoice-modal button {
                    display: none !important;
                }

                #invoice-content th:nth-child(1) {
                    width: 50% !important;
                }

                #invoice-content th:nth-child(2) {
                    width: 15% !important;
                }

                #invoice-content th:nth-child(3) {
                    width: 15% !important;
                }

                #invoice-content th:nth-child(4) {
                    width: 20% !important;
                }

                #invoice-content th:nth-child(1) {
                    width: 50% !important;
                }

                #invoice-content th:nth-child(2) {
                    width: 15% !important;
                }

                #invoice-content th:nth-child(3) {
                    width: 15% !important;
                }

                #invoice-content th:nth-child(4) {
                    width: 20% !important;
                }

                #invoice-content th:nth-child(1) {
                    width: 50% !important;
                }

                #invoice-content th:nth-child(2) {
                    width: 15% !important;
                }

                #invoice-content th:nth-child(3) {
                    width: 15% !important;
                }

                #invoice-content th:nth-child(4) {
                    width: 20% !important;
                }

                #invoice-modal .border-b {
                    flex-shrink: 0 !important;
                }

                #invoice-modal .p-6.border-b {
                    height: auto !important;
                    min-height: 80px !important;
                    flex-shrink: 0 !important;
                }

                #invoice-content th:nth-child(1) {
                    width: 50% !important;
                }

                #invoice-content th:nth-child(2) {
                    width: 15% !important;
                }

                #invoice-content th:nth-child(3) {
                    width: 15% !important;
                }

                #invoice-content th:nth-child(4) {
                    width: 20% !important;
                }

                #invoice-content table {
                    width: 100% !important;
                    table-layout: fixed !important;
                }

                #invoice-content th,
                #invoice-content td {
                    padding: 12px 8px !important;
                }



                @media print {
                    #invoice-content {
                        max-height: none !important;
                        overflow: visible !important;
                    }

                    #invoice-modal>div {
                        max-height: none !important;
                    }
                }

                #invoice-modal>div {
                    max-height: 90vh !important;
                    min-height: 80vh !important;
                }


                #invoice-content {

                    flex: 1 !important;
                    overflow-y: auto !important;
                    overflow-x: hidden !important;
                    max-height: calc(90vh - 140px) !important;
                    min-height: 400px !important;
                    padding-right: 8px !important;
                }

                @media (max-width: 1024px) {
                    #invoice-modal>div {
                        width: 95% !important;
                        max-width: 95% !important;
                    }

                    #invoice-content {
                        padding: 15px !important;
                    }
                }


                #invoice-content th:nth-child(1) {
                    width: 50% !important;
                }

                #invoice-content th:nth-child(2) {
                    width: 15% !important;
                }

                #invoice-content th:nth-child(3) {
                    width: 15% !important;
                }

                #invoice-content th:nth-child(4) {
                    width: 20% !important;
                }
            }

            .invoice-header {
                background: linear-gradient(135deg, #f97316 0%, #fb923c 100%);
            }
        </style>



</body>

</html>