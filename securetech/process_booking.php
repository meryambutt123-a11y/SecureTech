<?php
header('Content-Type: application/json');
require 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Get simple text fields
    $category = $_POST['service_category'] ?? '';
    $name = $_POST['full_name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';
    
    // Handle combined fields
    $vehicle_info = "";
    if ($category === 'automotive') {
        $year = $_POST['year'] ?? '';
        $make = $_POST['make'] ?? '';
        $model = $_POST['model'] ?? '';
        $vehicle_info = "$year $make $model";
    }

    $company_name = "";
    if ($category === 'commercial') {
        $company_name = $_POST['company_name'] ?? '';
    }

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO bookings (service_category, vehicle_details, company_name, full_name, phone_number, address) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $category, $vehicle_info, $company_name, $name, $phone, $address);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error", "message" => $stmt->error]);
    }

    $stmt->close();
    $conn->close();
}
?>