<?php include "../database.php";
session_start();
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
            max-width: 1000px;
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

        .details,
        .items,
        .total {
            margin-bottom: 20px;
        }

        .details p,
        .total p {
            margin: 5px 0;
        }

        .items table {
            width: 100%;
            border-collapse: collapse;
        }

        .items table,
        .items th,
        .items td {
            border: 1px solid #ddd;
        }

        .items th,
        .items td {
            padding: 8px;
            text-align: left;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <img src="../assets/img/logo.png" alt="PcByte Logo" style="min-width: 8vw; max-height: 8vh;">
            <h1>PCByte Inventory</h1>
        </div>
        <div class="details">
            <p><strong>Date:</strong><?php echo date("Y/m/d"); ?></p>
        </div>
        <div class="items">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Item</th>
                        <th>Category</th>
                        <th>Supplier</th>
                        <th>Total Stock</th>
                        <th>Retail Price</th>
                        <th>Selling Price</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
                    $sql = "SELECT product.productID, productName, category, COALESCE(getTotalStock(product.productID), 0) AS 'totalStock', supplier, retailPrice, sellingPrice FROM product  left join stock on product.productID = stock.productID group by product.productID";
                    $result = mysqli_query($conn, $sql);

                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            if ($_GET['onhand'] == "true") {
                                if (number_format($row['totalStock']) > 0) {
                                    $productID = $row['productID'];
                                    $productName = $row['productName'];
                                    $category = $row['category'];
                                    $supplier = $row['supplier'];
                                    $totalStock = number_format($row['totalStock']);
                                    $retailPrice = number_format($row['retailPrice'], 2, '.', ',');
                                    $sellingPrice = number_format($row['sellingPrice'], 2, '.', ',');
                                    echo "<tr>
                                    <td>$productID</td>
                                    <td>$productName</td>
                                    <td>$category</td>
                                    <td>$supplier</td>
                                    <td>$totalStock</td>
                                    <td>$retailPrice</td>
                                    <td>$sellingPrice</td>
                                </tr>";
                                }
                            } else {

                                $productID = $row['productID'];
                                $productName = $row['productName'];
                                $category = $row['category'];
                                $supplier = $row['supplier'];
                                $totalStock = number_format($row['totalStock']);
                                $retailPrice = number_format($row['retailPrice'], 2, '.', ',');
                                $sellingPrice = number_format($row['sellingPrice'], 2, '.', ',');
                                echo "<tr>
                                    <td>$productID</td>
                                    <td>$productName</td>
                                    <td>$category</td>
                                    <td>$supplier</td>
                                    <td>$totalStock</td>
                                    <td>$retailPrice</td>
                                    <td>$sellingPrice</td>
                                </tr>";
                            }
                        }
                    }
                    mysqli_close($conn);
                    ?>

                </tbody>
            </table>
        </div>
    </div>
</body>

</html>