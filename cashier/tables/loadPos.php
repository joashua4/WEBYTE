<?php
include '../../database.php';
session_start();
$idd = $_SESSION['cashierID'];


if ($_GET["action"] == 'getProducts') {
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
    if (isset ($_POST["categorySort"])){
        $category = $_POST["categorySort"];
        if ($category == "") {
            $sql = "SELECT product.productID, productName, category, getTotalStock(product.productID) AS 'totalStock', retailPrice, sellingPrice,status FROM product left join stock on product.productID = stock.productID group by product.productID";
            
        } else {
            $sql = "SELECT productID, productName, category, COALESCE(getTotalStock(productID), 0) AS 'totalStock', retailPrice, sellingPrice, status FROM product WHERE category = '$category'";
        }
    }
    else{
        $sql = "SELECT productID, productName, category, COALESCE(getTotalStock(productID), 0) AS 'totalStock', retailPrice, sellingPrice,status FROM product";
    }
    $data = [];
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $row['totalStock'] = number_format($row['totalStock']);
            $row['retailPrice'] = number_format($row['retailPrice'], 2, '.', ',');
            $row['sellingPrice'] = number_format($row['sellingPrice'], 2, '.', ',');
            $data[] = $row;
        }
    }
    mysqli_close($conn);
    header('Content-Type: application/json');
    echo json_encode([
        "data" => $data
    ]);
}


if ($_GET["action"] == 'getInventory') {
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
    $category = $_POST["categorySort"];
    $sql = "SELECT product.productID, 'not' as 'type', productName, category, COALESCE(getStockPerClient(product.productID, '$idd'), 0) AS 'totalStock', retailPrice, sellingPrice,status FROM product  left join stock on product.productID = stock.productID"; 
    
    if ($category != "") {
        $sql .=  " WHERE category = '$category'";
        
    }
    $sql .= "  group by product.productID";
    
    $data = [];
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $row['totalStock'] = number_format($row['totalStock']);
            $row['retailPrice'] = number_format($row['retailPrice'], 2, '.', ',');
            $row['sellingPrice'] = number_format($row['sellingPrice'], 2, '.', ',');
            $data[] = $row;
        }
    }
    mysqli_close($conn);
    header('Content-Type: application/json');
    echo json_encode([
        "data" => $data
    ]);
}


if ($_GET["action"] == "getInventoryData") {
    $clientID = $_POST['clientID'];
    $prodID  = $_POST['prodID'];
    header('Content-Type: application/json');
        $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);

        if (!$conn) {
            die(json_encode(["error" => "Connection failed: " . mysqli_connect_error()]));
        }

        $sql = "SELECT productID, productName, category, getStockPerClient($prodID, '$clientID') AS 'totalStock', '$clientID' as 'clientID' FROM product where productID = '$prodID'";
        $result = mysqli_query($conn, $sql);

        $productData = [];

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $productData[] = [
                    "id" => $row['productID'],
                    "name" => $row['productName'],
                    "category" => $row["category"],
                    "stock" => $row['totalStock'],
                    "clientID" => $row['clientID']
                ];
            }
        }

        mysqli_close($conn);
        echo json_encode($productData);
}

if ($_GET["action"] == "checkCart") {
    $prodID  = $_POST['prodID'];
    header('Content-Type: application/json');
        $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);

        if (!$conn) {
            die(json_encode(["error" => "Connection failed: " . mysqli_connect_error()]));
        }

        $sql = "SELECT getStockPerClient('$prodID', '$idd') as 'stocks', productName, sellingPrice from product where productID = '$prodID'";
        $result = mysqli_query($conn, $sql);


        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $stock = $row['stocks'];
                $name = $row['productName'];
                $price = $row['sellingPrice'];
            }
        }

        $response = array(
            'stock' => $stock,
            'name' => $name,
            'price' => $price
            // Add more data as needed
        );
        header('Content-Type: application/json');
  
        mysqli_close($conn);
        echo json_encode($response);
}


if ($_GET["action"] == "getName") {
    $clientID = $_POST['clientID'];
    header('Content-Type: application/json');
        $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);

        if (!$conn) {
            die(json_encode(["error" => "Connection failed: " . mysqli_connect_error()]));
        }

        $sql = "SELECT name from client where clientID = '$clientID'";
        $result = mysqli_query($conn, $sql);


        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $name = $row['name'];
            }
        }

        $response = array(
            'name' => $name
            // Add more data as needed
        );
        header('Content-Type: application/json');
  
        mysqli_close($conn);
        echo json_encode($response);
}
if ($_GET['action'] == "checkout") {

    // 1. Connect with error check
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
    if (!$conn) {
        die(json_encode(["error" => "Database connection failed: " . mysqli_connect_error()]));
    }

    $idd = $_SESSION['cashierID'];

    // 3. Read and parse JSON input
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);
    if (!$data) {
        die(json_encode(["error" => "Invalid JSON input."]));
    }

    $cart = $data['cart'];
    $customer = mysqli_real_escape_string($conn, $data['customer']);
    $total = (float)$data['total'];
    $payment = (float)$data['payment'];
    $change = (float)$data['change'];

    // 4. Financial calculations
    $netAmount = $total / 1.12;
    $vat = $total - $netAmount;
    $profit = $netAmount;
    $discount = 0;
    $discounted = 0;

    if ($payment < $total) {
        $discounted = 1;
        $discount = $total - $payment;
        $profit = $payment - $vat;
        $change = 0;
    }

    // Round to 2 decimals
    $netAmount = number_format($netAmount, 2, '.', '');
    $vat = number_format($vat, 2, '.', '');
    $discount = number_format($discount, 2, '.', '');
    $profit = number_format($profit, 2, '.', '');
    $total = number_format($total, 2, '.', '');
    $payment = number_format($payment, 2, '.', '');
    $change = number_format($change, 2, '.', '');

    // 5. Get next saleID
    $saleID = 1;
    $result = mysqli_query($conn, "SELECT saleID FROM sales WHERE clientID = '$idd' ORDER BY saleID DESC LIMIT 1");
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $saleID = $row['saleID'] + 1;
    }

    // 6. Start transaction
    mysqli_begin_transaction($conn);

    try {
        // 7. Insert sales details & update stock
        foreach ($cart as $item) {
            $qty = (int)$item['qty'];
            $productID = mysqli_real_escape_string($conn, $item['prodID']);
            $price = (float)$item['price'];
            $totalPrice = number_format($qty * $price, 2, '.', '');

            $insertSales = "INSERT INTO sales (saleID, clientID, productID, qty, totalSales, returned) VALUES ('$saleID', '$idd', '$productID', '$qty', '$totalPrice', '0')";
            if (!mysqli_query($conn, $insertSales)) {
                throw new Exception("Error inserting into sales: " . mysqli_error($conn));
            }

            $updateStock = "UPDATE stock SET stocks = stocks - $qty WHERE clientID = '$idd' AND productID = '$productID'";
            if (!mysqli_query($conn, $updateStock)) {
                throw new Exception("Error updating stock: " . mysqli_error($conn));
            }
        }

        // 8. Insert into totalsale (prepared statement for safety)
        $stmt = mysqli_prepare($conn, "INSERT INTO totalsale (saleID, customerName, clientID, totalAmount, vat, netAmount, cash, changee, profit, purchaseTime, discount) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW() + INTERVAL 8 HOUR, ?)");
        if (!$stmt) {
            throw new Exception("Prepare failed: " . mysqli_error($conn));
        }

        mysqli_stmt_bind_param($stmt, 'issdddddds',
            $saleID, $customer, $idd,
            $total, $vat, $netAmount, $payment, $change, $profit, $discount
        );

        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception("Error inserting into totalsale: " . mysqli_error($conn));
        }
        mysqli_stmt_close($stmt);

        // 9. Insert log
        $logDesc = mysqli_real_escape_string($conn, "Customer Name: $customer Purchased Items, Total Sales (VAT Excluded): $profit, Discount: $discount");
        $logQuery = "INSERT INTO logs (action, actionType, clientID, actionMade) VALUES ('$logDesc', 'pos', '$idd', NOW() + INTERVAL 8 HOUR)";
        if (!mysqli_query($conn, $logQuery)) {
            throw new Exception("Error inserting into logs: " . mysqli_error($conn));
        }

        // 10. Commit transaction
        mysqli_commit($conn);

        echo json_encode([
            "cusID" => $saleID
        ]);
    } catch (Exception $e) {
        mysqli_rollback($conn);
        http_response_code(500);
        echo json_encode(["error" => $e->getMessage()]);
    }

    mysqli_close($conn);
}

?>
