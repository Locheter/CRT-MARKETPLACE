<?php
include('connect.php');

if (!isset($_GET['id'])) {
    die("Listing ID not provided.");
}
$id = intval($_GET['id']);

// Delete listing
$stmt = $conn->prepare("DELETE FROM listings WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: index.php?deleted=1");
    exit();
} else {
    header("Location: index.php?error=1");
    exit();
}
?>
