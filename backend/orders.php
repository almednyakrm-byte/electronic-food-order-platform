<?php
require_once 'db.php';

// Get user role and ID from session
$userRole = $_SESSION['userRole'];
$userID = $_SESSION['userID'];

// Check if user is logged in
if (!$userID) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $pdo->prepare('SELECT * FROM orders');
    $stmt->execute();
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($orders);
    exit;
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    // Validate input
    if (!isset($input['customerID']) || !isset($input['orderDate']) || !isset($input['total'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input'));
        exit;
    }
    
    // Sanitize input
    $customerID = (int) $input['customerID'];
    $orderDate = date('Y-m-d', strtotime($input['orderDate']));
    $total = (float) $input['total'];
    
    // Prepare INSERT statement
    $stmt = $pdo->prepare('INSERT INTO orders (customerID, orderDate, total) VALUES (:customerID, :orderDate, :total)');
    $stmt->bindParam(':customerID', $customerID);
    $stmt->bindParam(':orderDate', $orderDate);
    $stmt->bindParam(':total', $total);
    
    // Execute INSERT statement
    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode(array('message' => 'Order created successfully'));
    } else {
        http_response_code(500);
        echo json_encode(array('error' => 'Failed to create order'));
    }
    exit;
}

// Handle PUT request
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $input = json_decode(file_get_contents('php://input'), true);
    // Validate input
    if (!isset($input['orderID']) || !isset($input['customerID']) || !isset($input['orderDate']) || !isset($input['total'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input'));
        exit;
    }
    
    // Sanitize input
    $orderID = (int) $input['orderID'];
    $customerID = (int) $input['customerID'];
    $orderDate = date('Y-m-d', strtotime($input['orderDate']));
    $total = (float) $input['total'];
    
    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    
    // Prepare UPDATE statement
    $stmt = $pdo->prepare('UPDATE orders SET customerID = :customerID, orderDate = :orderDate, total = :total WHERE orderID = :orderID');
    $stmt->bindParam(':orderID', $orderID);
    $stmt->bindParam(':customerID', $customerID);
    $stmt->bindParam(':orderDate', $orderDate);
    $stmt->bindParam(':total', $total);
    
    // Execute UPDATE statement
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(array('message' => 'Order updated successfully'));
    } else {
        http_response_code(500);
        echo json_encode(array('error' => 'Failed to update order'));
    }
    exit;
}

// Handle DELETE request
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $input = json_decode(file_get_contents('php://input'), true);
    // Validate input
    if (!isset($input['orderID'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input'));
        exit;
    }
    
    // Sanitize input
    $orderID = (int) $input['orderID'];
    
    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    
    // Prepare DELETE statement
    $stmt = $pdo->prepare('DELETE FROM orders WHERE orderID = :orderID');
    $stmt->bindParam(':orderID', $orderID);
    
    // Execute DELETE statement
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(array('message' => 'Order deleted successfully'));
    } else {
        http_response_code(500);
        echo json_encode(array('error' => 'Failed to delete order'));
    }
    exit;
}