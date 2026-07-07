<?php include "../database.php";
session_start();
if (!isset($_SESSION["cashierID"]) && !isset($_GET["areaID"])) {
header("Location: ../index.php");
}

$idd = $_SESSION['cashierID'];
$areaID = $_GET['areaID'];

$conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
$sql = "SELECT time from area where areaID = '$areaID'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $time = $row['time'];
    }
} 
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt</title>
    <link rel="icon" href="../assets/img/logo.ico" type="image/x-icon" />
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .container {
            max-width: 600px;
            margin: auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
        }
        .header p {
            margin: 5px 0 0;
        }
        .details, .items, .total {
            margin-bottom: 20px;
        }
        .details p, .total p {
            margin: 5px 0;
        }
        .items table {
            width: 100%;
            border-collapse: collapse;
        }
        .items table, .items th, .items td {
            border: 1px solid #ddd;
        }
        .items th, .items td {
            padding: 8px;
            text-align: left;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="../assets/img/logo.png" alt="PcByte Logo" style="min-width: 8vw; max-height: 8vh;">
            <h1>Area Receipt</h1>
        </div>
        <div class="details">
            <p><strong>Date:&nbsp;</strong><?php echo $time ?></p>
        </div>
        <div class="items">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Item</th>
                        <th>Qty Dispatched</th>
                        <th>Qty Returned</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
                        $sql = "SELECT product.productID, product.productName, qty, returned from area inner join product on area.productID = product.productID where areaID = '$areaID' and clientID = '$idd'";
                        $result = mysqli_query($conn, $sql);

                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $productID = $row['productID'];
                                $productName = $row['productName'];
                                $qty = $row['qty'];
                                $returned = $row['returned'];
                                echo "<tr>
                                    <td>$productID</td>
                                    <td>$productName</td>
                                    <td>$qty</td>
                                    <td>$returned</td>
                                </tr>";
                            }
                        } 
                        mysqli_close($conn);
                    ?>
                    
                </tbody>
            </table>
        </div>
        <div class="total">
        <?php
            $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
            $sql = "SELECT employeeName, client.clientID, client.name from area inner join client on area.clientID = client.clientID where areaID = '$areaID' limit 1";
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $id = $row['clientID'];
                    $name = $row['name'];
                    $employeeName = $row['employeeName'];
                    echo "<p><strong>Cashier Name:</strong> $id - $name </p>";
                    echo "<p><strong>Employee Name:</strong> $employeeName </p>";
                }
            } 
            mysqli_close($conn);
        ?>
        </div>
    </div>
</body>
</html>