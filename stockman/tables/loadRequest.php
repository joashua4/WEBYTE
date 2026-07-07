<?php
include '../../database.php';
session_start();
$idd = $_SESSION['stockmanID'];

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
                    "user" => strrev($row['username'])
                ];
            }
        }

        mysqli_close($conn);
        echo json_encode($userData);
}

if ($_GET["action"] == 'getUserss') {
    header('Content-Type: application/json');
        $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);

        if (!$conn) {
            die(json_encode(["error" => "Connection failed: " . mysqli_connect_error()]));
        }

        $sql = "SELECT clientID, username from client where status = 1";
        $result = mysqli_query($conn, $sql);

        $userData = [];

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $userData[] = [
                    "id" => $row['clientID'],
                    "user" => strrev($row['username'])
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
    if (isset($_POST['userSort']) && isset ($_POST["categorySort"])){
        $user = $_POST['userSort'];
        $category = $_POST["categorySort"];
        if ($user == ""){
            $sql = "SELECT product.productID, 'all' as 'type', productName, category, COALESCE(getTotalStock(product.productID), 0) AS 'totalStock', retailPrice, sellingPrice,status FROM product  left join stock on product.productID = stock.productID";
        }
        else{
            $sql = "SELECT product.productID, 'not' as 'type', productName, category, COALESCE(getStockPerClient(product.productID, '$user'), 0) AS 'totalStock', retailPrice, sellingPrice,status FROM product  left join stock on product.productID = stock.productID"; 
        }
        
        if ($category != "") {
            $sql .=  " WHERE category = '$category'";
            
        }
        $sql .= "  group by product.productID";
    }
    else{
        $sql = "SELECT product.productID, 'all' as 'type', productName, category, COALESCE(getTotalStock(productID), 0) AS 'totalStock', retailPrice, sellingPrice,status FROM product  left join stock on product.productID = stock.productID group by product.productID";
    }
    $data = [];
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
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

if ($_GET["action"] == "checkRequest") {
    $clientID = $_POST['clientID'];
    $prodID  = $_POST['prodID'];
    header('Content-Type: application/json');
        $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);

        if (!$conn) {
            die(json_encode(["error" => "Connection failed: " . mysqli_connect_error()]));
        }

        $sql = "SELECT getStockPerClient('$prodID', '$clientID') as 'stocks', productName from product where productID = '$prodID'";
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

if ($_GET['action'] == "requestItem"){
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
    $idd = $_SESSION['stockmanID'];
   
    $json = file_get_contents('php://input');

    $data = json_decode($json, true);

    $requestedItems = $data['requestedItems'];
    $giverID = $data['giverID'];

    $sql = "SELECT requestID from request order by requestID desc LIMIT 1";
    $result = mysqli_query($conn, $sql);
    $reqID = 1;

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
           $reqID = $row['requestID'] + 1;
        }
    }

    for ($i=0; $i<count($requestedItems); $i++){
        $qty = $requestedItems[$i]['qty'];
        $productID = $requestedItems[$i]['prodID'];
        
        mysqli_query($conn, "INSERT into request values ('$reqID','$productID','$qty','0','$idd','$giverID',NOW() + INTERVAL 8 HOUR,'Pending')");
    }

    echo json_encode([
        "cartLength" => count($requestedItems)
    ]);
    mysqli_close($conn);
}
?>
