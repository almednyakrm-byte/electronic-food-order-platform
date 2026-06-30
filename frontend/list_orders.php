**list_orders.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .emerald-600 {
            color: #008E77;
        }
        .teal-500 {
            color: #0097A7;
        }
    </style>
</head>
<body class="bg-gray-100">
    <header class="bg-white shadow-md p-4">
        <nav class="flex justify-between items-center">
            <a href="index.php" class="text-lg font-bold">Home</a>
            <div class="flex items-center">
                <p class="mr-2">Welcome, <?= $_SESSION['username'] ?></p>
                <a href="logout.php" class="text-red-600 hover:text-red-800">Logout</a>
            </div>
        </nav>
    </header>
    <main class="max-w-7xl mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">Orders</h1>
        <div class="flex justify-between items-center mb-4">
            <button class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_orders.php'">Add New Item</button>
            <input type="search" class="w-full p-2 pl-10 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-600" placeholder="Search orders" id="search-orders">
        </div>
        <table class="w-full table-auto border-collapse border border-gray-300">
            <thead>
                <tr>
                    <th class="px-4 py-2">Order ID</th>
                    <th class="px-4 py-2">Customer Name</th>
                    <th class="px-4 py-2">Order Date</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody id="orders-table">
                <!-- Table rows will be populated dynamically -->
            </tbody>
        </table>
    </main>

    <script>
        // Search bar filtering
        const searchOrdersInput = document.getElementById('search-orders');
        const ordersTable = document.getElementById('orders-table');

        searchOrdersInput.addEventListener('input', (e) => {
            const searchTerm = e.target.value.toLowerCase();
            const tableRows = ordersTable.getElementsByTagName('tr');

            for (let i = 0; i < tableRows.length; i++) {
                const row = tableRows[i];
                const orderID = row.cells[0].textContent.toLowerCase();
                const customerName = row.cells[1].textContent.toLowerCase();

                if (orderID.includes(searchTerm) || customerName.includes(searchTerm)) {
                    row.style.display = 'table-row';
                } else {
                    row.style.display = 'none';
                }
            }
        });

        // Fetch orders data from backend
        fetch('../backend/orders.php')
            .then(response => response.json())
            .then(data => {
                data.forEach(order => {
                    const tableRow = document.createElement('tr');
                    tableRow.innerHTML = `
                        <td>${order.order_id}</td>
                        <td>${order.customer_name}</td>
                        <td>${order.order_date}</td>
                        <td>
                            <a href="edit_orders.php?id=${order.order_id}" class="text-teal-500 hover:text-teal-700">Edit</a>
                            <button class="text-red-600 hover:text-red-800" onclick="deleteOrder(${order.order_id})">Delete</button>
                        </td>
                    `;
                    ordersTable.appendChild(tableRow);
                });
            })
            .catch(error => console.error('Error fetching orders:', error));

        // Delete order using AJAX
        function deleteOrder(orderID) {
            if (confirm(`Are you sure you want to delete order #${orderID}?`)) {
                fetch('../backend/orders.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ orderID })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(`Order #${orderID} deleted successfully.`);
                        window.location.reload();
                    } else {
                        alert(`Error deleting order #${orderID}: ${data.message}`);
                    }
                })
                .catch(error => console.error('Error deleting order:', error));
            }
        }
    </script>
</body>
</html>

**orders.php (backend)**

<?php
// Database connection settings
$host = 'localhost';
$dbname = 'orders_db';
$username = 'root';
$password = '';

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve orders data
$query = "SELECT * FROM orders";
$result = $conn->query($query);

$orders = array();
while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}

// Close connection
$conn->close();

// Output orders data in JSON format
header('Content-Type: application/json');
echo json_encode($orders);
?>

**Note:** This is a basic implementation and you should adapt it to your specific needs and database schema. Additionally, you should ensure that the backend PHP script is secure and follows best practices for database interactions.