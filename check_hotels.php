<?php
require_once 'config/config.php';

$query = "SELECT COUNT(*) as total FROM hotels WHERE is_active = 1";
$result = $conn->query($query);
$row = $result->fetch_assoc();
echo "Total active hotels: " . $row['total'] . "\n";

$query2 = "SELECT COUNT(*) as total FROM hotels";
$result2 = $conn->query($query2);
$row2 = $result2->fetch_assoc();
echo "Total hotels: " . $row2['total'] . "\n";

// Also show the hotels
$query3 = "SELECT hotel_id, hotel_name, is_active, rating FROM hotels ORDER BY rating DESC";
$result3 = $conn->query($query3);
echo "\nHotel details:\n";
while($hotel = $result3->fetch_assoc()) {
    echo "ID: {$hotel['hotel_id']}, Name: {$hotel['hotel_name']}, Active: {$hotel['is_active']}, Rating: {$hotel['rating']}\n";
}
?>
