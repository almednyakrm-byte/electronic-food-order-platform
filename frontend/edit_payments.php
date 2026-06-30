**edit_payments.php**

<?php
// Session validation
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get payment ID from URL
$id = $_GET['id'];

// Fetch existing record details via GET
$payment = json_decode(file_get_contents('../backend/payments.php?id=' . $id), true);

// Check if payment ID exists
if (empty($payment)) {
    echo 'Payment not found.';
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Payment</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">Edit Payment</h1>
        <form id="edit-payment-form">
            <div class="mb-4">
                <label for="amount" class="block text-gray-700 text-sm font-bold mb-2">Amount:</label>
                <input type="number" id="amount" name="amount" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="<?= $payment['amount'] ?>">
            </div>
            <div class="mb-4">
                <label for="date" class="block text-gray-700 text-sm font-bold mb-2">Date:</label>
                <input type="date" id="date" name="date" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="<?= $payment['date'] ?>">
            </div>
            <div class="mb-4">
                <label for="description" class="block text-gray-700 text-sm font-bold mb-2">Description:</label>
                <textarea id="description" name="description" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"><?= $payment['description'] ?></textarea>
            </div>
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded">Update Payment</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#edit-payment-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/payments.php',
                    data: formData,
                    success: function(response) {
                        if (response.success) {
                            window.location.href = 'list_payments.php';
                        } else {
                            alert('Error updating payment.');
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>


**backend/payments.php**

<?php
// Check if payment ID exists
if (empty($_GET['id'])) {
    echo json_encode(array('error' => 'Payment ID not provided.'));
    exit;
}

// Get payment ID
$id = $_GET['id'];

// Connect to database
$conn = new mysqli('your_host', 'your_username', 'your_password', 'your_database');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to fetch existing record details
$query = "SELECT * FROM payments WHERE id = '$id'";
$result = $conn->query($query);

// Check if record exists
if ($result->num_rows > 0) {
    // Fetch record details
    $payment = $result->fetch_assoc();
    echo json_encode($payment);
} else {
    echo json_encode(array('error' => 'Payment not found.'));
}

// Close database connection
$conn->close();
?>


**backend/payments.php (update)**

<?php
// Check if payment ID exists
if (empty($_GET['id'])) {
    echo json_encode(array('error' => 'Payment ID not provided.'));
    exit;
}

// Get payment ID
$id = $_GET['id'];

// Get form data
$amount = $_POST['amount'];
$date = $_POST['date'];
$description = $_POST['description'];

// Connect to database
$conn = new mysqli('your_host', 'your_username', 'your_password', 'your_database');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to update existing record
$query = "UPDATE payments SET amount = '$amount', date = '$date', description = '$description' WHERE id = '$id'";
$conn->query($query);

// Check if update was successful
if ($conn->affected_rows > 0) {
    echo json_encode(array('success' => true));
} else {
    echo json_encode(array('error' => 'Error updating payment.'));
}

// Close database connection
$conn->close();
?>