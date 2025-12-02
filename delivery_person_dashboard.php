<?php
session_start();
// Database connection parameters
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "periodtrackerdb";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}

$sql = "SELECT k.Ord_No, k.TYPE, u.address, k.status FROM order_details o LEFT JOIN kits k ON k.Ord_No = o.K_ID LEFT JOIN user u ON k.U_ID = u.U_ID WHERE o.DP_ID = ?;";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['U_ID']);
$stmt->execute();
$result = $stmt->get_result();
$deliveries = [];
if ($result->num_rows > 0) {
    // Fetch data and store in array
    while($row = $result->fetch_assoc()) {
        $deliveries[] = [
            "delivery_id" => $row["Ord_No"],
            "kit_items" => $row["TYPE"],
            "address" => $row["address"],
            "status" => $row["status"]
        ];
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    updateStatus($conn);
}

// Function to update delivery status
function updateStatus($conn) {
    // Get POST data
    $delivery_id = isset($_POST['delivery_id']) ? $_POST['delivery_id'] : null;
    $status = isset($_POST['status']) ? $_POST['status'] : null;

    // Validate input
    if (!$delivery_id || !$status) {
        echo "Error: Missing delivery ID or status";
        exit;
    }

    // Sanitize input to prevent SQL injection
    $delivery_id = $conn->real_escape_string($delivery_id);
    $status = $conn->real_escape_string($status);

    // Update the status in the database
    $sql = "UPDATE kits SET status = '$status' WHERE Ord_No = '$delivery_id'";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert(\"Status updated successfully\"); location.replace(window.location.pathname);</script>";
    } else {
        echo "<script>alert(\"Error updating status.\"); location.replace(window.location.pathname);</script>";
    }
}

// Close connection
$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            text-align: center;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #ff4081;
            color: white;
            padding: 15px;
            position: relative;
        }

        h1 {
            margin: 0;
        }

        .logout-btn {
            position: absolute;
            top: 15px;
            right: 20px;
            background-color: white;
            color: #ff4081;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
        }

        h2 {
            margin-top: 20px;
            color: #333;
        }

        table {
            width: 90%;
            margin: auto;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background-color: #ff4081;
            color: white;
        }

        select {
            padding: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .status-pending {
            color: red;
            font-weight: bold;
        }

        .status-delivered {
            color: green;
            font-weight: bold;
        }

        #statusModal {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
            z-index: 1000;
        }
    </style>
</head>
<body>

<header>
    <h1>Delivery Dashboard</h1>
    <button class="logout-btn" onclick="logout()">Logout</button>
</header>

<main>
    <h2>Assigned Deliveries</h2>
    <table>
        <thead>
            <tr>
                <th>Delivery ID</th>
                <th>Kit Items</th>
                <th>Delivery Address</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="deliveryList">
            <?php foreach ($deliveries as $delivery){ ?>
            <tr>
                <td><?php echo $delivery['delivery_id']; ?></td>
                <td><?php echo $delivery['kit_items']; ?></td>
                <td><?php echo $delivery['address']; ?></td>
                <td><?php echo $delivery['status']; ?></td>
                <td><button onclick="showStatusOptions(<?php echo $delivery['delivery_id']; ?>)">Set Status</button></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</main>
<div id="statusModal"></div>

<script>

function showStatusOptions(deliveryId) {
    const statusCell = document.getElementById(`statusModal`);
    statusCell.innerHTML = `
        <h2>Update Status for Delivery ID: ${deliveryId}</h2>
        <form method="POST" action="delivery_person_dashboard.php">
        <select name="status" id="statusSelect-${deliveryId}">
            <option value="In Transit">In Transit</option>
            <option value="Out for Delivery">Out for Delivery</option>
            <option value="Delivered">Delivered</option>
            <option value="Unable to Deliver">Unable to Deliver</option>
        </select>
        <input type="hidden" name="delivery_id" value="${deliveryId}">
        <input type="submit" value="Update Status">
        </form>
    `;
    statusCell.style.display = 'block';
}

function logout() {
    window.location.href = "index.html";
}
</script>

</body>
</html>
