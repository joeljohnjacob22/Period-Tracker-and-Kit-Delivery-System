<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "periodtrackerdb";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form submitted
    $ordlist = $_POST['order'];
    $orddata = json_decode($ordlist, true);
    $ordergood = 1;
    $outoforder = [];
    $instock = [];
    foreach ($orddata as $ord){
        $stmt = $conn->prepare("SELECT * FROM inventory_items WHERE name = ? AND stock >= ?");
        $stmt->bind_param("si", $ord['name'], $ord['quantity']);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
        } else {
            $ordergood = 0;
            $outoforder[] = $ord['name'];
            $stmt = $conn->prepare("SELECT stock FROM inventory_items WHERE name = ?");
            $stmt->bind_param("s", $ord['name']);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $instock[] = $row['stock'];
            }
        }
        $stmt->close();
        }
    if($ordergood == 1){
        echo "Order successful";
    }
    else{
        echo "Out of stock: \n";
        for ($i=0; $i<sizeof($outoforder); $i++){
            echo $outoforder[$i] . ": " . $instock[$i] . "\n";
        }
    }
$conn->close();
?>
