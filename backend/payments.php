<?php

// Include database connection settings
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get user role
$user_role = $_SESSION['user_role'];

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

// Handle GET request
if ($method === 'GET') {
    // Validate user role for admin-only access
    if ($user_role !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Get payment ID from URL parameter
    $payment_id = $_GET['id'] ?? null;

    // Validate payment ID
    if (!$payment_id) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid payment ID'));
        exit;
    }

    try {
        // Prepare SQL query to select payment by ID
        $stmt = $pdo->prepare('SELECT * FROM payments WHERE id = :id');
        $stmt->bindParam(':id', $payment_id);
        $stmt->execute();

        // Fetch payment data
        $payment = $stmt->fetch();

        // Check if payment exists
        if (!$payment) {
            http_response_code(404);
            echo json_encode(array('error' => 'Payment not found'));
            exit;
        }

        // Return payment data as JSON
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($payment);

    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Database error'));
        exit;
    }
}

// Handle POST request
if ($method === 'POST') {
    // Get payment data from request body
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate payment data
    if (!isset($data['amount']) || !isset($data['description'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid payment data'));
        exit;
    }

    // Sanitize payment data
    $amount = filter_var($data['amount'], FILTER_SANITIZE_NUMBER_INT);
    $description = filter_var($data['description'], FILTER_SANITIZE_STRING);

    try {
        // Prepare SQL query to insert payment
        $stmt = $pdo->prepare('INSERT INTO payments (amount, description) VALUES (:amount, :description)');
        $stmt->bindParam(':amount', $amount);
        $stmt->bindParam(':description', $description);
        $stmt->execute();

        // Get inserted payment ID
        $payment_id = $pdo->lastInsertId();

        // Return payment ID as JSON
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(array('id' => $payment_id));

    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Database error'));
        exit;
    }
}

// Handle PUT request
if ($method === 'PUT') {
    // Validate user role for admin-only access
    if ($user_role !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Get payment ID from URL parameter
    $payment_id = $_GET['id'] ?? null;

    // Validate payment ID
    if (!$payment_id) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid payment ID'));
        exit;
    }

    // Get payment data from request body
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate payment data
    if (!isset($data['amount']) || !isset($data['description'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid payment data'));
        exit;
    }

    // Sanitize payment data
    $amount = filter_var($data['amount'], FILTER_SANITIZE_NUMBER_INT);
    $description = filter_var($data['description'], FILTER_SANITIZE_STRING);

    try {
        // Prepare SQL query to update payment
        $stmt = $pdo->prepare('UPDATE payments SET amount = :amount, description = :description WHERE id = :id');
        $stmt->bindParam(':amount', $amount);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':id', $payment_id);
        $stmt->execute();

        // Check if payment was updated
        if ($stmt->rowCount() === 0) {
            http_response_code(404);
            echo json_encode(array('error' => 'Payment not found'));
            exit;
        }

        // Return payment ID as JSON
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('id' => $payment_id));

    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Database error'));
        exit;
    }
}

// Handle DELETE request
if ($method === 'DELETE') {
    // Validate user role for admin-only access
    if ($user_role !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Get payment ID from URL parameter
    $payment_id = $_GET['id'] ?? null;

    // Validate payment ID
    if (!$payment_id) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid payment ID'));
        exit;
    }

    try {
        // Prepare SQL query to delete payment
        $stmt = $pdo->prepare('DELETE FROM payments WHERE id = :id');
        $stmt->bindParam(':id', $payment_id);
        $stmt->execute();

        // Check if payment was deleted
        if ($stmt->rowCount() === 0) {
            http_response_code(404);
            echo json_encode(array('error' => 'Payment not found'));
            exit;
        }

        // Return payment ID as JSON
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('id' => $payment_id));

    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Database error'));
        exit;
    }
}