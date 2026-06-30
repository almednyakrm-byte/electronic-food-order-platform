<?php
// Start session
session_start();

// Session validation
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../backend/db.php';

// Module slug
$mod_slug = 'deliveries';

// Page title
$page_title = 'Create Delivery';

// Include header
require_once 'header.php';
?>

<main class="md:flex flex-col md:justify-center md:items-center md:h-screen">
    <div class="md:w-1/2 xl:w-1/3 p-6 rounded shadow-md bg-white">
        <h2 class="text-3xl text-emerald-600 font-bold mb-4">Create Delivery</h2>
        <form id="create-delivery-form">
            <div class="mb-4">
                <label for="delivery_date" class="block text-sm font-medium text-gray-700">Delivery Date</label>
                <input type="date" id="delivery_date" name="delivery_date" class="mt-1 focus:ring-emerald-600 focus:border-emerald-600 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
            </div>
            <div class="mb-4">
                <label for="customer_name" class="block text-sm font-medium text-gray-700">Customer Name</label>
                <input type="text" id="customer_name" name="customer_name" class="mt-1 focus:ring-emerald-600 focus:border-emerald-600 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
            </div>
            <div class="mb-4">
                <label for="customer_address" class="block text-sm font-medium text-gray-700">Customer Address</label>
                <textarea id="customer_address" name="customer_address" class="mt-1 focus:ring-emerald-600 focus:border-emerald-600 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"></textarea>
            </div>
            <div class="mb-4">
                <label for="product_name" class="block text-sm font-medium text-gray-700">Product Name</label>
                <input type="text" id="product_name" name="product_name" class="mt-1 focus:ring-emerald-600 focus:border-emerald-600 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
            </div>
            <div class="mb-4">
                <label for="quantity" class="block text-sm font-medium text-gray-700">Quantity</label>
                <input type="number" id="quantity" name="quantity" class="mt-1 focus:ring-emerald-600 focus:border-emerald-600 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
            </div>
            <button type="submit" class="py-2 px-4 bg-emerald-600 text-white rounded hover:bg-teal-500 transition duration-200">Create Delivery</button>
        </form>
    </div>
</main>

<script>
    $(document).ready(function() {
        $('#create-delivery-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: '../backend/deliveries.php',
                data: $(this).serialize(),
                success: function() {
                    window.location.href = 'list_<?php echo $mod_slug; ?>.php';
                }
            });
        });
    });
</script>