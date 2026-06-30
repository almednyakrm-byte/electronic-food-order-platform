**edit_orders.php**

<?php
// Session validation
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get order ID from URL
$id = $_GET['id'];

// Fetch existing record details via GET
$url = '../backend/orders.php?id=' . $id;
$response = file_get_contents($url);
$data = json_decode($response, true);

// Check if data exists
if ($data) {
    // Populate form fields
    $order_id = $data['id'];
    $customer_name = $data['customer_name'];
    $order_date = $data['order_date'];
    $total = $data['total'];
} else {
    echo "Error: Order not found.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Order</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">Edit Order</h1>
        <form id="edit-order-form">
            <div class="mb-4">
                <label for="order_id" class="block text-gray-700 text-sm font-bold mb-2">Order ID:</label>
                <input type="text" id="order_id" name="order_id" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="<?php echo $order_id; ?>" disabled>
            </div>
            <div class="mb-4">
                <label for="customer_name" class="block text-gray-700 text-sm font-bold mb-2">Customer Name:</label>
                <input type="text" id="customer_name" name="customer_name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="<?php echo $customer_name; ?>">
            </div>
            <div class="mb-4">
                <label for="order_date" class="block text-gray-700 text-sm font-bold mb-2">Order Date:</label>
                <input type="date" id="order_date" name="order_date" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="<?php echo $order_date; ?>">
            </div>
            <div class="mb-4">
                <label for="total" class="block text-gray-700 text-sm font-bold mb-2">Total:</label>
                <input type="number" id="total" name="total" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="<?php echo $total; ?>">
            </div>
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Update Order</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#edit-order-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/orders.php',
                    data: formData,
                    success: function(response) {
                        if (response === 'success') {
                            window.location.href = 'list_orders.php';
                        } else {
                            alert('Error updating order.');
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>


**orders.php (backend)**

<?php
// Check if ID is set
if (!isset($_GET['id'])) {
    echo json_encode(array('error' => 'ID not set'));
    exit;
}

// Get order ID
$id = $_GET['id'];

// Connect to database
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to fetch order details
$query = "SELECT * FROM orders WHERE id = '$id'";
$result = $conn->query($query);

// Check if order exists
if ($result->num_rows > 0) {
    // Fetch order details
    $row = $result->fetch_assoc();
    echo json_encode($row);
} else {
    echo json_encode(array('error' => 'Order not found'));
}

// Close connection
$conn->close();
?>


**orders.php (PUT request)**

<?php
// Check if ID is set
if (!isset($_GET['id'])) {
    echo 'ID not set';
    exit;
}

// Get order ID
$id = $_GET['id'];

// Connect to database
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$customer_name = $_POST['customer_name'];
$order_date = $_POST['order_date'];
$total = $_POST['total'];

// Update order
$query = "UPDATE orders SET customer_name = '$customer_name', order_date = '$order_date', total = '$total' WHERE id = '$id'";
$conn->query($query);

// Check if update was successful
if ($conn->affected_rows > 0) {
    echo 'success';
} else {
    echo 'Error updating order.';
}

// Close connection
$conn->close();
?>