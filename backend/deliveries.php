<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $pdo->prepare('SELECT * FROM deliveries');
    $stmt->execute();
    $deliveries = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($deliveries);
    exit;
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate input data
    if (!isset($input['customer_name']) || !isset($input['order_id']) || !isset($input['delivery_date'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Sanitize input data
    $customer_name = filter_var($input['customer_name'], FILTER_SANITIZE_STRING);
    $order_id = filter_var($input['order_id'], FILTER_SANITIZE_NUMBER_INT);
    $delivery_date = filter_var($input['delivery_date'], FILTER_SANITIZE_STRING);

    // Check if user is admin
    if ($_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Insert data into database
    $stmt = $pdo->prepare('INSERT INTO deliveries (customer_name, order_id, delivery_date) VALUES (:customer_name, :order_id, :delivery_date)');
    $stmt->bindParam(':customer_name', $customer_name);
    $stmt->bindParam(':order_id', $order_id);
    $stmt->bindParam(':delivery_date', $delivery_date);
    $stmt->execute();

    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Delivery created successfully']);
    exit;
}

// Handle PUT request
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Validate input data
    if (!isset($input['id']) || !isset($input['customer_name']) || !isset($input['order_id']) || !isset($input['delivery_date'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Sanitize input data
    $id = filter_var($input['id'], FILTER_SANITIZE_NUMBER_INT);
    $customer_name = filter_var($input['customer_name'], FILTER_SANITIZE_STRING);
    $order_id = filter_var($input['order_id'], FILTER_SANITIZE_NUMBER_INT);
    $delivery_date = filter_var($input['delivery_date'], FILTER_SANITIZE_STRING);

    // Check if user is admin
    if ($_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Update data in database
    $stmt = $pdo->prepare('UPDATE deliveries SET customer_name = :customer_name, order_id = :order_id, delivery_date = :delivery_date WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':customer_name', $customer_name);
    $stmt->bindParam(':order_id', $order_id);
    $stmt->bindParam(':delivery_date', $delivery_date);
    $stmt->execute();

    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Delivery updated successfully']);
    exit;
}

// Handle DELETE request
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Validate input data
    if (!isset($input['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Sanitize input data
    $id = filter_var($input['id'], FILTER_SANITIZE_NUMBER_INT);

    // Check if user is admin
    if ($_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Delete data from database
    $stmt = $pdo->prepare('DELETE FROM deliveries WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Delivery deleted successfully']);
    exit;
}