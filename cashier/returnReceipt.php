<?php include "../database.php";
session_start();
if (!isset($_SESSION["cashierID"]) && !isset($_GET["cusID"])) {
header("Location: ../index.php");
}

$idd = $_SESSION['cashierID'];
$customerID = $_GET['cusID'];

$conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
$sql = "SELECT * from totalsale where clientID = '$idd' and saleID = '$customerID'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $time = $row['purchaseTime'];
        $name = $row['customerName'];
        $amount = $row['totalAmount'];
        $vat = $row['vat'];
        $net = $row['netAmount'];
        $pay = $row['cash'];
        $change = $row['changee'];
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
            <h1>Receipt</h1>
            <p>Thank you for your purchase!</p>
        </div>
        <div class="details">
            <p><strong>Date:</strong><?php echo $time ?></p>
            <p><strong>Customer:</strong> <?php echo $name ?></p>
        </div>
        <div class="items">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Item</th>
                        <th>Quantity</th>
                        <th>Returned</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
                        $sql = "SELECT product.productID, product.productName, qty, returned, totalSales from sales inner join product on sales.productID = product.productID where clientID = '$idd' and saleID = '$customerID'";
                        $result = mysqli_query($conn, $sql);

                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $productID = $row['productID'];
                                $productName = $row['productName'];
                                $qty = $row['qty'];
                                $returned = $row['returned'];
                                $totalSales = $row['totalSales'];
                                echo "<tr>
                                    <td>$productID</td>
                                    <td>$productName</td>
                                    <td>$qty</td>
                                    <td>$returned</td>
                                    <td>$totalSales</td>
                                </tr>";
                            }
                        } 
                        mysqli_close($conn);
                    ?>
                    
                </tbody>
            </table>
        </div>
        <div class="total">
            <p><strong>Net Amount:</strong>₱<?php echo $net ?></p>
            <br>
            <p><strong>VAT (12%):</strong>₱<?php echo $vat ?></p>
            <br>
            <p><strong>Total Amount:</strong>₱<?php echo $amount ?></p>
            <br>
            <p><strong>Paid Amount:</strong>₱<?php echo $pay ?></p>
            <br>
            <p><strong>Change:</strong>₱<?php echo $vat ?></p>
            <br>
        </div>
    </div>
</body>
</html>