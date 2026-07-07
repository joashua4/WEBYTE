<?php include "../database.php";
session_start();
$idd = $_SESSION['cashierID'];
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
            max-width: 60vw;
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
            <h1>PCByte Sales</h1>
        </div>
        <div class="details">
            <p><strong>Date:</strong><?php echo date("Y/m/d"); ?></p>
        </div>
        <div class="items">
            <table>
                <thead>
                    <tr>
                        <th>Cashier Name</th>
                        <th>Customer Name</th>
                        <th>Qty</th>
                        <th>Product Name</th>
                        <th>Date and Time</th>
                        <th>Total Amount</th>
                     
                    </tr>
                </thead>
                <tbody>
                    <?php
                         $user = $_GET['user'];
                        $date = $_GET['date'];
                        $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
                        $sql = "SELECT saleID, totalsale.clientID, client.name, customerName, purchaseTime, totalAmount, vat, netAmount, profit, discount from totalsale inner join client on totalsale.clientID = client.clientID where totalsale.clientID = '$idd' ";
                        if ($user != ""){
                            $sql .= " AND totalsale.clientID = '$user' ";
                        }
                        if ($date != ""){
                            $sql .= " AND DATE(totalsale.purchaseTime) = '$date' ";
                        }
                        $sql .= " order by purchaseTime desc";
                        $result = mysqli_query($conn, $sql);
                        $totalIncome = 0;
                        $totallAmount = 0;
                        $totalVat = 0;
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $clientID = $row['clientID'];
                                $name = $row['name'];
                                $customerName = $row['customerName'];
                                $purchaseTime = $row['purchaseTime'];
                                $totalAmount = number_format($row['totalAmount'], 2, '.', ',');
                                $vat = number_format($row['vat'], 2, '.', ',');
                                $netAmount = number_format($row['netAmount'], 2, '.', ',');
                                $profit = number_format($row['profit'], 2, '.', ',');
                                $discount = number_format($row['discount'], 2, '.', ',');
                                $net = $row['netAmount'];
                                $tot = $row['totalAmount'];
                                $saleID = $row['saleID'];
                                $va = $row['vat'];
                                $totalIncome += $net;
                                $totallAmount += $tot;
                                $totalVat += $va;
                                    $span = 1;
                                    $con = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
                                    $ql = "SELECT COUNT(*) as 'asd' from sales where saleID = $saleID and clientID = '$idd'";
                                    $resut = mysqli_query($con, $ql);
                                    if (mysqli_num_rows($resut) > 0) {
                                        while ($row = mysqli_fetch_assoc($resut)) {
                                            $span = $row['asd'];
                                        }
                                    }
                                    
                                    // Fetch product names and quantities
                                    $con = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
                                    $ql = "SELECT product.productName, sales.qty FROM sales 
                                            INNER JOIN product ON sales.productID = product.productID 
                                            WHERE saleID = $saleID and clientID = '$idd'";
                                    $resut = mysqli_query($con, $ql);
                                    $productList = []; // Store the product names and quantities
                                    if (mysqli_num_rows($resut) > 0) {
                                        while ($row = mysqli_fetch_assoc($resut)) {
                                            $productList[] = [
                                                'name' => $row['productName'],
                                                'quantity' => $row['qty']
                                            ];
                                        }
                                    }
                                    
                                    // Check if there are any products
                                    if (count($productList) > 0) {
                                        // Print the first row with rowspans for other columns and add the quantity first
                                        echo "<tr>
                                            <td rowspan='$span'>$name</td>
                                            <td rowspan='$span'>$customerName</td>
                                            <td>{$productList[0]['quantity']}</td> <!-- First product quantity -->
                                            <td>{$productList[0]['name']}</td> <!-- First product name -->
                                            <td rowspan='$span'>$purchaseTime</td>
                                            <td style='text-align: right;' rowspan='$span'>$totalAmount</td>
                                        </tr>";
                                    
                                        // Print the rest of the product names and quantities in separate rows
                                        for ($i = 1; $i < count($productList); $i++) {
                                            echo "<tr>
                                                <td>{$productList[$i]['quantity']}</td> <!-- Next product quantities -->
                                                <td>{$productList[$i]['name']}</td> <!-- Next product names -->
                                            </tr>";
                                        }
                                    }
                            }
                        } 
                        mysqli_close($conn);
                        $totallAmount = number_format($totallAmount, 2, '.', ',');
                        $totalVat = number_format($totalVat, 2, '.', ',');
                        $totalIncome = number_format($totalIncome, 2, '.', ',');
                    ?>
                    
                </tbody>
            </table>
            <div style = 'display:flex; justify-content: flex-end'>
                <div>
                       <p><strong>Total Sales:</strong> ₱ <?php echo $totallAmount; ?></p>
            <p><strong>Total Vat:</strong> ₱ <?php echo $totalVat; ?></p>
            <p><strong>Net Sales:</strong> ₱ <?php echo $totalIncome; ?></p>
                </div>
                 
            </div>
        
        </div>
    </div>
</body>
</html>