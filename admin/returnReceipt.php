<?php include "../database.php";
session_start();
if (!isset($_GET["cliID"]) && !isset($_GET["cusID"])) {
header("Location: ../index.php");
}

$idd = $_GET['cliID'];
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
             <img src="../assets/img/logo.png" alt="PcByte Logo" style="min-width: 8vw; max-height: 8vh;">
            <h1>Receipt</h1>
            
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
                                $qty = number_format($row['qty']);
                                $returned = number_format($row['returned']);
                                $totalSales = number_format($row['totalSales'], 2, '.', ',');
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
            <p><strong>Net Amount:</strong>₱<?php echo number_format($net, 2, '.', ','); ?></p>
            <br>
            <p><strong>VAT (12%):</strong>₱<?php echo number_format($vat, 2, '.', ','); ?></p>
            <br>
            <p><strong>Total Amount:</strong>₱<?php echo number_format($amount, 2, '.', ','); ?></p>
            <br>
            <p><strong>Paid Amount:</strong>₱<?php echo number_format($pay, 2, '.', ','); ?></p>
            <br>
            <p><strong>Change:</strong>₱<?php echo number_format($change, 2, '.', ','); ?></p>
            <br>
        </div>
        <p>Thank you for your purchase!</p>
    </div>
</body>
</html>