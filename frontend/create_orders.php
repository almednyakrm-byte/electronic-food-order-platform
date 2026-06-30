**create_orders.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Include header
include_once 'header.php';

// Include navigation
include_once 'navigation.php';

// Include form
include_once 'create_orders_form.php';

// Include footer
include_once 'footer.php';
?>


**create_orders_form.php**

<?php
// Define form fields
$form_fields = array(
    'customer_name' => array(
        'label' => 'Customer Name',
        'type' => 'text',
        'placeholder' => 'Enter customer name',
        'required' => true
    ),
    'order_date' => array(
        'label' => 'Order Date',
        'type' => 'date',
        'required' => true
    ),
    'order_total' => array(
        'label' => 'Order Total',
        'type' => 'number',
        'placeholder' => 'Enter order total',
        'required' => true
    ),
    'status' => array(
        'label' => 'Status',
        'type' => 'select',
        'options' => array(
            'pending' => 'Pending',
            'shipped' => 'Shipped',
            'delivered' => 'Delivered'
        ),
        'required' => true
    )
);

// Define form action and method
$form_action = '../backend/orders.php';
$form_method = 'POST';

// Define form fields HTML
$form_html = '<form id="create-order-form" action="' . $form_action . '" method="' . $form_method . '">';

// Loop through form fields and generate HTML
foreach ($form_fields as $field => $properties) {
    $form_html .= '<div class="mb-4">';
    $form_html .= '<label class="block text-sm font-medium text-gray-700" for="' . $field . '">' . $properties['label'] . '</label>';
    $form_html .= '<input class="mt-1 focus:ring-emerald-600 focus:border-emerald-600 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md" type="' . $properties['type'] . '" id="' . $field . '" name="' . $field . '" placeholder="' . $properties['placeholder'] . '" required>';

    if ($properties['type'] == 'select') {
        $form_html .= '<select class="mt-1 focus:ring-emerald-600 focus:border-emerald-600 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md" id="' . $field . '" name="' . $field . '" required>';
        foreach ($properties['options'] as $option => $label) {
            $form_html .= '<option value="' . $option . '">' . $label . '</option>';
        }
        $form_html .= '</select>';
    }

    $form_html .= '</div>';
}

// Add submit button
$form_html .= '<button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">Create Order</button>';

// Close form
$form_html .= '</form>';

// Output form HTML
echo $form_html;
?>

<script>
    // Get form element
    var form = document.getElementById('create-order-form');

    // Add event listener to form submit
    form.addEventListener('submit', function(event) {
        // Prevent default form submission
        event.preventDefault();

        // Get form data
        var formData = new FormData(form);

        // Send AJAX request to server
        fetch(form.action, {
            method: form.method,
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            // Redirect to list page on success
            window.location.href = 'list_orders.php';
        })
        .catch(error => console.error(error));
    });
</script>


**header.php**

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Order</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <?php include_once 'navigation.php'; ?>
    <div class="container mx-auto p-4">
        <?php echo $content; ?>
    </div>
</body>
</html>


**navigation.php**

<nav class="bg-teal-500 py-2">
    <div class="container mx-auto p-4 flex justify-between">
        <a href="index.php" class="text-white hover:text-teal-700">Home</a>
        <a href="list_orders.php" class="text-white hover:text-teal-700">Orders</a>
        <a href="logout.php" class="text-white hover:text-teal-700">Logout</a>
    </div>
</nav>


**footer.php**

<footer class="bg-gray-200 py-4">
    <div class="container mx-auto p-4 text-center text-gray-600">
        &copy; 2023 Example Inc.
    </div>
</footer>