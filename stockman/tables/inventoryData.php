<?php
include "../../database.php";
session_start();
if ($_GET["action"] == "getInventory") {
    $idd = $_SESSION['stockmanID'];
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
    if (isset ($_POST["categorySort"])){
        $category = $_POST["categorySort"];
        if ($category == "") {
            $sql = "SELECT product.productID, productName, category, supplier, getStockPerClient(product.productID, stock.clientID) AS 'totalStock', retailPrice, sellingPrice,status FROM product left join stock on product.productID = stock.productID AND stock.clientID = '$idd' where product.status = 1";
        } else {
            $sql = "SELECT product.productID, productName, category, supplier, getStockPerClient(product.productID, stock.clientID) AS 'totalStock', retailPrice, sellingPrice, status FROM product left join stock on product.productID = stock.productID AND stock.clientID = '$idd'  WHERE category = '$category' and product.status = 1";
        }
    }
    else{
        $sql = "SELECT product.productID, productName, category, supplier, getStockPerClient(product.productID, stock.clientID) AS 'totalStock', retailPrice, sellingPrice,status FROM product left join stock on product.productID = stock.productID AND stock.clientID = '$idd'  where product.status = 1";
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



if ($_GET["action"] == "getInventoryData") {
    header('Content-Type: application/json');
    $idd = $_SESSION['stockmanID'];
        $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);

        if (!$conn) {
            die(json_encode(["error" => "Connection failed: " . mysqli_connect_error()]));
        }

        $sql = "SELECT product.productID, productName, category, getStockPerClient(product.productID, stock.clientID) AS 'totalStock', retailPrice, sellingPrice FROM product left join stock on product.productID = stock.productID AND stock.clientID = '$idd' where product.status = 1";
        $result = mysqli_query($conn, $sql);

        $productData = [];

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $productData[] = [
                    "id" => $row['productID'],
                    "name" => $row['productName'],
                    "category" => $row["category"],
                    "stock" => $row['totalStock'],
                    "retail" => $row['retailPrice'],
                    "selling" => $row['sellingPrice']
                ];
            }
        }

        mysqli_close($conn);
        echo json_encode($productData);
}

    if ($_GET["action"] == "getClientData") {
        $clientID = $_POST["clientID"];
        $productID = $_POST["productID"];
        $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);

        if (!$conn) {
            die(json_encode(["error" => "Connection failed: " . mysqli_connect_error()]));
        }

        $sql = "SELECT getStockPerClient($productID, $clientID) AS 'totalStock'";
        $result = mysqli_query($conn, $sql);

        $stockData = [];

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $stockData[] = [
                    "totalStock" => $row['totalStock']
                ];
            }
        }

        mysqli_close($conn);
        echo json_encode(["data" => $stockData]);
    }

    if ($_GET["action"] == 'getProduct') {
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
              $row['retailPrice'] = number_format($row['retailPrice'], 2, '.', ',');
              $row['sellingPrice'] = number_format($row['sellingPrice'], 2, '.', ',');
              $row['totalStock'] = number_format($row['totalStock']);
                $data[] = $row;
            }
        }
        mysqli_close($conn);
        header('Content-Type: application/json');
        echo json_encode([
            "data" => $data
        ]);
    }
?>