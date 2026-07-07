<?php
include "../../database.php";
session_start();
if ($_GET["action"] == 'getInventory') {
    $user = $_SESSION['stockmanID'];
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
    $category = $_POST["categorySort"];
    $sql = "SELECT product.productID, productName, category, COALESCE(getStockPerClient(product.productID, '$user'), 0) AS 'totalStock', retailPrice, sellingPrice,status FROM product  left join stock on product.productID = stock.productID"; 
    if ($category != "") {
        $sql .=  " WHERE category = '$category'";
        
    }
    $sql .= "  group by product.productID";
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

if ($_GET["action"] == "checkRemoval") {
    $user = $_SESSION['stockmanID'];
    $prodID  = $_POST['prodID'];
    header('Content-Type: application/json');
        $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);

        if (!$conn) {
            die(json_encode(["error" => "Connection failed: " . mysqli_connect_error()]));
        }

        $sql = "SELECT getStockPerClient('$prodID', '$user') as 'stocks', productName from product where productID = '$prodID'";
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


    if ($_GET['action'] == "removeItem"){
        $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
        $idd = $_SESSION['stockmanID'];
       
        $json = file_get_contents('php://input');
    
        $data = json_decode($json, true);
    
        $removedData = $data['removedData'];
        $note = $data['note'];
    
        $sql = "SELECT removeID from removal order by removeID desc LIMIT 1";
        $result = mysqli_query($conn, $sql);
        $reqID = 1;
    
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
               $reqID = $row['removeID'] + 1;
            }
        }
    
        for ($i=0; $i<count($removedData); $i++){
            $qty = $removedData[$i]['qty'];
            $productID = $removedData[$i]['prodID'];
            
            mysqli_query($conn, "INSERT into removal values ('$reqID','$productID','$qty','0','$idd',NOW() + INTERVAL 8 HOUR,'$note','Pending')");
        }
    
        echo json_encode([
            "cartLength" => count($removedData)
        ]);
        mysqli_close($conn);
    }
?>