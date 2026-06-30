**list_restaurants.php**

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
    <title>Restaurants</title>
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
        <nav class="flex justify-between items-center">
            <a href="index.php" class="text-lg font-bold">Home</a>
            <div class="flex items-center">
                <p class="mr-4">Welcome, <?php echo $_SESSION['username']; ?></p>
                <a href="logout.php" class="text-red-600 hover:text-red-800">Logout</a>
            </div>
        </nav>
    </header>
    <main class="max-w-7xl mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">Restaurants</h1>
        <button class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_restaurants.php'">Add New Item</button>
        <div class="flex justify-between items-center mb-4">
            <input type="search" id="search" class="w-full p-2 pl-10 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-600" placeholder="Search...">
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="searchRestaurants()">Search</button>
        </div>
        <table class="w-full table-auto">
            <thead class="bg-gray-200">
                <tr>
                    <th class="px-4 py-2">Name</th>
                    <th class="px-4 py-2">Address</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody id="restaurants-list">
                <?php
                // Fetch list records from backend
                $response = file_get_contents('../backend/restaurants.php');
                $restaurants = json_decode($response, true);
                foreach ($restaurants as $restaurant) {
                    ?>
                    <tr>
                        <td class="px-4 py-2"><?php echo $restaurant['name']; ?></td>
                        <td class="px-4 py-2"><?php echo $restaurant['address']; ?></td>
                        <td class="px-4 py-2 flex justify-between items-center">
                            <a href="edit_restaurants.php?id=<?php echo $restaurant['id']; ?>" class="text-blue-600 hover:text-blue-800">Edit</a>
                            <button class="text-red-600 hover:text-red-800" onclick="deleteRestaurant(<?php echo $restaurant['id']; ?>)">Delete</button>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </main>
    <script>
        function searchRestaurants() {
            const searchInput = document.getElementById('search');
            const searchValue = searchInput.value.trim();
            if (searchValue) {
                fetch('../backend/restaurants.php?search=' + searchValue)
                    .then(response => response.json())
                    .then(data => {
                        const restaurantsList = document.getElementById('restaurants-list');
                        restaurantsList.innerHTML = '';
                        data.forEach(restaurant => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td class="px-4 py-2">${restaurant.name}</td>
                                <td class="px-4 py-2">${restaurant.address}</td>
                                <td class="px-4 py-2 flex justify-between items-center">
                                    <a href="edit_restaurants.php?id=${restaurant.id}" class="text-blue-600 hover:text-blue-800">Edit</a>
                                    <button class="text-red-600 hover:text-red-800" onclick="deleteRestaurant(${restaurant.id})">Delete</button>
                                </td>
                            `;
                            restaurantsList.appendChild(row);
                        });
                    });
            } else {
                fetch('../backend/restaurants.php')
                    .then(response => response.json())
                    .then(data => {
                        const restaurantsList = document.getElementById('restaurants-list');
                        restaurantsList.innerHTML = '';
                        data.forEach(restaurant => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td class="px-4 py-2">${restaurant.name}</td>
                                <td class="px-4 py-2">${restaurant.address}</td>
                                <td class="px-4 py-2 flex justify-between items-center">
                                    <a href="edit_restaurants.php?id=${restaurant.id}" class="text-blue-600 hover:text-blue-800">Edit</a>
                                    <button class="text-red-600 hover:text-red-800" onclick="deleteRestaurant(${restaurant.id})">Delete</button>
                                </td>
                            `;
                            restaurantsList.appendChild(row);
                        });
                    });
            }
        }

        function deleteRestaurant(id) {
            if (confirm('Are you sure you want to delete this restaurant?')) {
                fetch('../backend/restaurants.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Restaurant deleted successfully!');
                        searchRestaurants();
                    } else {
                        alert('Error deleting restaurant!');
                    }
                })
                .catch(error => console.error(error));
            }
        }
    </script>
</body>
</html>

**Note:** This code assumes that the `restaurants.php` file in the `../backend` directory returns a JSON response with the list of restaurants. The `create_restaurants.php` and `edit_restaurants.php` files are not included in this code snippet.