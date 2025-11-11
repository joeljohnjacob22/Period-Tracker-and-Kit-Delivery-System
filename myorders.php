<?php
session_start();
// Database connection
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

$sql = "SELECT u.*, k.*, DATE(k.ExpDelivery + INTERVAL 3 DAY) AS delivery, (SELECT SUM(price) FROM inventory_items WHERE category = k.TYPE) AS TotalCost FROM user u INNER JOIN kits k ON k.U_ID = u.U_ID WHERE k.U_ID = ?;";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION["U_ID"]);
$stmt->execute();
$result = $stmt->get_result();

$items = [];
while ($row = $result->fetch_assoc()) {
    $items[] = $row;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f6f7fb;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #d63384;
            color: white;
            text-align: center;
            padding: 20px 0;
            font-size: 1.5em;
            font-weight: 600;
        }

        .container {
            max-width: 900px;
            margin: 30px auto;
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 12px 10px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f0f0f0;
            color: #444;
        }

        tr:hover {
            background-color: #f9f9f9;
        }

        .status {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: bold;
        }

        .delivered {
            background-color: #d4edda;
            color: #155724;
        }

        .pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .cancelled {
            background-color: #f8d7da;
            color: #721c24;
        }

        .btn {
            display: inline-block;
            padding: 8px 15px;
            background-color: #d63384;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 0.9em;
        }

        .btn:hover {
            background-color: #b92d6f;
        }

        @media (max-width: 600px) {
            table, thead, tbody, th, td, tr {
                display: block;
            }
            tr {
                margin-bottom: 15px;
            }
            th {
                display: none;
            }
            td {
                text-align: right;
                padding-left: 50%;
                position: relative;
            }
            td::before {
                content: attr(data-label);
                position: absolute;
                left: 10px;
                width: 45%;
                text-align: left;
                font-weight: bold;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Date</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($items as $i){ ?>
                <tr>
                    <td data-label="Order ID"><?= $i["Ord_No"] ?></td>
                    <td data-label="Date"><?= $i["ExpDelivery"] ?></td>
                    <td data-label="Items"><?= $i["TYPE"] ?></td>
                    <td data-label="Total"><?= $i["TotalCost"] ?></td>
                    <td data-label="Status">
                        <?= $i["status"] ?>
                        <?php
                            if($i["status"] == "ordered"){
                                echo ' - Expected by ' . $i["delivery"];
                            }
                        ?>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</body>
</html>
                                            