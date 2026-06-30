**list_payments.php**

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
    <title>Payments</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .emerald-600 {
            color: #008E73;
        }
        .teal-500 {
            color: #0097A7;
        }
    </style>
</head>
<body class="bg-gray-100">
    <header class="bg-white shadow-md p-4">
        <nav class="flex justify-between">
            <a href="index.php" class="text-lg font-bold">Home</a>
            <div class="flex items-center">
                <p class="mr-2">Welcome, <?= $_SESSION['username'] ?></p>
                <a href="logout.php" class="text-red-600 hover:text-red-800">Logout</a>
            </div>
        </nav>
    </header>
    <main class="max-w-7xl mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">Payments</h1>
        <button class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_payments.php'">Add New Item</button>
        <div class="flex justify-between mt-4">
            <input type="search" class="w-full p-2 pl-10 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-600" placeholder="Search..." id="search">
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="searchPayments()">Search</button>
        </div>
        <table class="w-full mt-4">
            <thead>
                <tr>
                    <th class="px-4 py-2">ID</th>
                    <th class="px-4 py-2">Name</th>
                    <th class="px-4 py-2">Amount</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody id="payments-list">
                <?php
                // Fetch payments list from backend
                $response = file_get_contents('../backend/payments.php');
                $payments = json_decode($response, true);
                foreach ($payments as $payment) {
                    ?>
                    <tr>
                        <td class="px-4 py-2"><?= $payment['id'] ?></td>
                        <td class="px-4 py-2"><?= $payment['name'] ?></td>
                        <td class="px-4 py-2"><?= $payment['amount'] ?></td>
                        <td class="px-4 py-2">
                            <a href="edit_payments.php?id=<?= $payment['id'] ?>" class="text-blue-600 hover:text-blue-800">Edit</a>
                            <button class="text-red-600 hover:text-red-800" onclick="deletePayment(<?= $payment['id'] ?>)">Delete</button>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </main>

    <script>
        function searchPayments() {
            const searchInput = document.getElementById('search');
            const searchValue = searchInput.value.trim();
            if (searchValue) {
                fetch('../backend/payments.php?search=' + searchValue)
                    .then(response => response.json())
                    .then(payments => {
                        const paymentsList = document.getElementById('payments-list');
                        paymentsList.innerHTML = '';
                        payments.forEach(payment => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td class="px-4 py-2">${payment.id}</td>
                                <td class="px-4 py-2">${payment.name}</td>
                                <td class="px-4 py-2">${payment.amount}</td>
                                <td class="px-4 py-2">
                                    <a href="edit_payments.php?id=${payment.id}" class="text-blue-600 hover:text-blue-800">Edit</a>
                                    <button class="text-red-600 hover:text-red-800" onclick="deletePayment(${payment.id})">Delete</button>
                                </td>
                            `;
                            paymentsList.appendChild(row);
                        });
                    });
            } else {
                fetch('../backend/payments.php')
                    .then(response => response.json())
                    .then(payments => {
                        const paymentsList = document.getElementById('payments-list');
                        paymentsList.innerHTML = '';
                        payments.forEach(payment => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td class="px-4 py-2">${payment.id}</td>
                                <td class="px-4 py-2">${payment.name}</td>
                                <td class="px-4 py-2">${payment.amount}</td>
                                <td class="px-4 py-2">
                                    <a href="edit_payments.php?id=${payment.id}" class="text-blue-600 hover:text-blue-800">Edit</a>
                                    <button class="text-red-600 hover:text-red-800" onclick="deletePayment(${payment.id})">Delete</button>
                                </td>
                            `;
                            paymentsList.appendChild(row);
                        });
                    });
            }
        }

        function deletePayment(id) {
            if (confirm('Are you sure you want to delete this payment?')) {
                fetch('../backend/payments.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Payment deleted successfully!');
                        location.reload();
                    } else {
                        alert('Error deleting payment!');
                    }
                })
                .catch(error => console.error(error));
            }
        }
    </script>
</body>
</html>

**Note:** This code assumes that you have a backend PHP file (`payments.php`) that handles GET and DELETE requests for the payments list. The `payments.php` file should return a JSON response with the list of payments.