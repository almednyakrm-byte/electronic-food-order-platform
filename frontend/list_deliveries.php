**list_deliveries.php**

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
    <title>Deliveries</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f7f7f7;
        }
        .header {
            background-color: #2f6f7f;
            color: #fff;
            padding: 1rem;
            text-align: center;
        }
        .header a {
            color: #fff;
            text-decoration: none;
        }
        .header a:hover {
            color: #ccc;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 1rem;
            text-align: left;
        }
        .table th {
            background-color: #2f6f7f;
            color: #fff;
        }
        .search-bar {
            width: 50%;
            padding: 1rem;
            font-size: 1.5rem;
            border: 1px solid #ddd;
            border-radius: 0.5rem;
        }
        .search-bar:focus {
            outline: none;
            border-color: #2f6f7f;
        }
    </style>
</head>
<body>
    <div class="header">
        <a href="index.php">Back to Index</a>
        <span>Welcome, <?php echo $_SESSION['username']; ?></span>
        <a href="logout.php">Logout</a>
    </div>
    <div class="container mx-auto p-4">
        <div class="flex justify-between mb-4">
            <h1 class="text-3xl font-bold">Deliveries</h1>
            <a href="create_deliveries.php" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded">Add New Item</a>
        </div>
        <div class="flex justify-between mb-4">
            <input type="search" class="search-bar" id="search-input" placeholder="Search...">
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" id="search-button">Search</button>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Address</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="delivery-list">
                <!-- List of records will be rendered here -->
            </tbody>
        </table>
    </div>

    <script>
        const searchInput = document.getElementById('search-input');
        const searchButton = document.getElementById('search-button');
        const deliveryList = document.getElementById('delivery-list');

        searchButton.addEventListener('click', () => {
            const searchTerm = searchInput.value.trim();
            if (searchTerm) {
                fetch('../backend/deliveries.php?search=' + searchTerm)
                    .then(response => response.json())
                    .then(data => {
                        deliveryList.innerHTML = '';
                        data.forEach(item => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td>${item.id}</td>
                                <td>${item.name}</td>
                                <td>${item.address}</td>
                                <td>
                                    <a href="edit_deliveries.php?id=${item.id}" class="text-emerald-600 hover:text-emerald-800">Edit</a>
                                    <button class="text-teal-500 hover:text-teal-800" onclick="deleteDelivery(${item.id})">Delete</button>
                                </td>
                            `;
                            deliveryList.appendChild(row);
                        });
                    });
            } else {
                fetch('../backend/deliveries.php')
                    .then(response => response.json())
                    .then(data => {
                        deliveryList.innerHTML = '';
                        data.forEach(item => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td>${item.id}</td>
                                <td>${item.name}</td>
                                <td>${item.address}</td>
                                <td>
                                    <a href="edit_deliveries.php?id=${item.id}" class="text-emerald-600 hover:text-emerald-800">Edit</a>
                                    <button class="text-teal-500 hover:text-teal-800" onclick="deleteDelivery(${item.id})">Delete</button>
                                </td>
                            `;
                            deliveryList.appendChild(row);
                        });
                    });
            }
        });

        function deleteDelivery(id) {
            if (confirm('Are you sure you want to delete this delivery?')) {
                fetch('../backend/deliveries.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Delivery deleted successfully!');
                        window.location.reload();
                    } else {
                        alert('Error deleting delivery!');
                    }
                })
                .catch(error => console.error(error));
            }
        }
    </script>
</body>
</html>

**backend/deliveries.php**

<?php
// Database connection
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Search query
if (isset($_GET['search'])) {
    $searchTerm = $_GET['search'];
    $query = "SELECT * FROM deliveries WHERE name LIKE '%$searchTerm%' OR address LIKE '%$searchTerm%'";
} else {
    $query = "SELECT * FROM deliveries";
}

// Execute query
$result = $conn->query($query);

// Fetch data
$data = array();
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

// Close connection
$conn->close();

// Output data
echo json_encode($data);
?>

Note: This is a basic example and you should adapt it to your specific needs and database schema. Also, make sure to replace the placeholders with your actual database credentials and table names.