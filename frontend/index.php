<?php
session_start();

// Check if user is authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة إلكترونية لاستقبال طلبات الطعام</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="flex justify-between items-center bg-emerald-600 text-white p-4">
        <h1 class="text-3xl font-bold">منصة إلكترونية لاستقبال طلبات الطعام</h1>
        <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
    </div>
    <div class="glassmorphism mx-auto w-1/2 p-4 mt-4">
        <h2 class="text-2xl font-bold mb-4">مرحباً <?php echo $_SESSION['username']; ?></h2>
        <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded mb-4" onclick="location.href='restaurants.php'">إدارة المطاعم</button>
        <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded mb-4" onclick="location.href='orders.php'">إدارة الطلبات</button>
        <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded mb-4" onclick="location.href='payments.php'">إدارة الدفع</button>
        <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded mb-4" onclick="location.href='deliveries.php'">إدارة التوصيل</button>
    </div>
    <div class="glassmorphism mx-auto w-1/2 p-4 mt-4">
        <h2 class="text-2xl font-bold mb-4">إحصائيات</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div class="bg-white rounded-lg shadow-md p-4">
                <h3 class="text-lg font-bold mb-2">عدد المطاعم</h3>
                <p id="restaurants-count" class="text-3xl font-bold"></p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4">
                <h3 class="text-lg font-bold mb-2">عدد الطلبات</h3>
                <p id="orders-count" class="text-3xl font-bold"></p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4">
                <h3 class="text-lg font-bold mb-2">إجمالي الدفع</h3>
                <p id="payments-total" class="text-3xl font-bold"></p>
            </div>
        </div>
    </div>

    <script>
        fetch('/api/stats')
            .then(response => response.json())
            .then(data => {
                document.getElementById('restaurants-count').textContent = data.restaurants_count;
                document.getElementById('orders-count').textContent = data.orders_count;
                document.getElementById('payments-total').textContent = data.payments_total;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code uses Tailwind CSS for styling and fetches stats dynamically via a JavaScript API call to the backend. The stats are displayed in a grid layout with a glassmorphism effect. The user is redirected to the login page if they are not authenticated.