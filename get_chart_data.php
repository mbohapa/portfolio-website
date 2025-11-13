<?php
include("config.php");

header('Content-Type: application/json');

$query = "SELECT Nama, Jumlah FROM cobracorps.grafik";
$result = $conn->query($query);

$labels = [];
$data = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $labels[] = $row['Nama'];
        $data[] = $row['Jumlah'];
    }
}

echo json_encode([
    "labels" => $labels,
    "data" => $data
]);

$conn->close();
?>
