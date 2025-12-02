<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "periodtrackerdb";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['Order_No']) && isset($_POST['Status'])) {
    $k_id = $_POST['Order_No'];
    $status = $_POST['Status'];

    $stmt = $conn->prepare("UPDATE kits SET Status = ? WHERE Ord_No = ?");
    $stmt->bind_param("si", $status, $k_id);
    $sts = $stmt->execute();
    if($status == "approved" && isset($_POST['Kit_S_Type'])) {
        $kit_s_type = $_POST['Kit_S_Type'];
        $stmt = $conn->prepare("UPDATE inventory_items SET stock = stock - 1 WHERE category = ? AND stock > 0");
        $stmt->bind_param("s", $kit_s_type);
        $sts = $stmt->execute();
    }

    if ($sts()) {
        echo "success";
    } else {
        echo "error";
    }


    $stmt->close();
    $conn->close();
} else {
    echo "invalid";
}
?>
