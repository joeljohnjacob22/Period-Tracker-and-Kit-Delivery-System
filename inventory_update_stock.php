<?php
$servername = "localhost"; 
$username = "root"; 
$password = ""; 
$dbname = "periodtrackerdb"; 

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if(!isset($_POST['itemid'])&&!isset($_POST['quantity'])){
    echo "Post request are not specified";
    exit();
}

$itemid = $_POST['itemid'];
$quantity = $_POST['quantity'];

$stmt = $conn->prepare("UPDATE inventory_items SET stocks=? where=?");
$stmt->bind_param("ii",$quantity,$itemid);

if ($stmt->execute()) {
    echo "Stock Updated";
    header("Location: inventory_management.html");
} else {
    echo "⚠️ Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
