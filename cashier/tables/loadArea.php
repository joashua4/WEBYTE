<?php
include '../../database.php';
session_start();
$idd = $_SESSION['cashierID'];

if ($_GET["action"] == 'getUsers') {
    header('Content-Type: application/json');
        $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);

        if (!$conn) {
            die(json_encode(["error" => "Connection failed: " . mysqli_connect_error()]));
        }

        $sql = "SELECT clientID, username from client where status = 1 and clientID != $idd";
        $result = mysqli_query($conn, $sql);

        $userData = [];

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $userData[] = [
                    "id" => $row['clientID'],
                    "user" => $row['username']
                ];
            }
        }

        mysqli_close($conn);
        echo json_encode($userData);
}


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
    $sql = "SELECT product.productID, productName, category, COALESCE(getStockPerClient(product.productID, '$idd'), 0) AS 'totalStock', retailPrice, sellingPrice,status FROM product  left join stock on product.productID = stock.productID"; 
    
    if ($category != "") {
        $sql .=  " WHERE category = '$category'";
    }
    $sql .= "  group by product.productID";
    
    $data = [];
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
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

        $sql = "SELECT getStockPerClient('$prodID', '$idd') as 'stocks', productName from product where productID = '$prodID'";
        $result = mysqli_query($conn, $sql);


        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $stock = $row['stocks'];
                $name = $row['productName'];
            }
        }

        $response = array(
            'stock' => $stock,
            'name' => $name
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

if ($_GET['action'] == "checkout"){
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
    $idd = $_SESSION['cashierID'];
   
    $json = file_get_contents('php://input');

    $data = json_decode($json, true);

    $cart = $data['cart'];
    $employee = $data['employee'];

    $sql = "SELECT areaID from area where clientID = '$idd' order by areaID desc LIMIT 1";
    $result = mysqli_query($conn, $sql);
    $areaID = 1;

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
           $areaID = $row['areaID'] + 1;
        }
    }

    for ($i=0; $i<count($cart); $i++){
        $qty = $cart[$i]['qty'];
        $productID = $cart[$i]['prodID'];
        
        mysqli_query($conn, "INSERT into area values ('$areaID','$idd','$employee','$productID','$qty','0','Dispatched',NOW() + INTERVAL 8 HOUR)");
        mysqli_query($conn, "UPDATE stock set stocks = stocks - $qty WHERE clientID = '$idd' and productID = '$productID'");
    }

    mysqli_query($conn, "INSERT into logs values ('Client ID: $idd dispatched Items to Area. Employee Name: $employee','area','$idd',NOW() + INTERVAL 8 HOUR)");
    echo json_encode([
        "cartLength" => count($cart)
    ]);
    mysqli_close($conn);
}
?>
