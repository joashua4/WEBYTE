<?php
session_start();
include "../../database.php";

if ($_GET["action"] == "getRemoved") {
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
    $sql = "SELECT client.name, removeID, time, note, removal.status from removal inner join client on removal.requesterID = client.clientID group by removeID";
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

if ($_GET["action"] == "getRemove") {
    $removeID = $_POST['removeID'];
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
    $sql = "SELECT product.productID, productName, category, drNum, supplier, qtyReq, qtyRemoved from removal inner join product on removal.productID = product.productID where removeID = '$removeID'";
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

if ($_GET['action'] == "denyRemoval"){
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
    $removeID = $_POST['removeID'];
    mysqli_query($conn, "UPDATE removal set status = 'Denied' where removeID = '$removeID'");
    mysqli_query($conn, "INSERT into logs values ('Admin Denied Removal Request ID: $removeID','request','0',NOW() + INTERVAL 8 HOUR)");
    echo json_encode([
        "cartLength" => 'asd'
    ]);
    mysqli_close($conn);
}

if ($_GET['action'] == "approveRemoval"){
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
    $removeID = $_POST['removeID'];

    $sql = "SELECT productID, qtyReq, requesterID from removal where removeID = '$removeID'";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $productID = $row['productID'];
            $qty = $row['qtyReq'];
            $idd = $row['requesterID'];
            mysqli_query($conn, "UPDATE stock set stocks = stocks - $qty where productID = '$productID' and clientID = '$idd'");
            mysqli_query($conn, "UPDATE removal set qtyRemoved = $qty where productID = '$productID' and removeID = '$removeID'");
            checkStock($conn, $productID, $idd, $qty, $removeID);
        }
    }
    mysqli_query($conn, "UPDATE removal set status = 'Approved' where removeID = '$removeID'");
    mysqli_query($conn, "INSERT into logs values ('Admin Confirmed Removal Request ID: $removeID','request','0',NOW() + INTERVAL 8 HOUR)");
    echo json_encode([
        "cartLength" => 'asd'
    ]);
    mysqli_close($conn);
}
function checkStock($conn, $productID, $idd, $qty, $removeID){
    $sql = "SELECT stocks from stock where productID = '$productID' and clientID = '$idd'";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $currStock = $row['stocks'];
            
            if ($currStock < 0){
                $removed = $qty + $currStock;
                mysqli_query($conn, "UPDATE stock set stocks = 0 where productID = '$productID' and clientID = '$idd'");
                mysqli_query($conn, "UPDATE removal set qtyRemoved = $removed where productID = '$productID' and removeID = '$removeID'");
            }
        }
    }
}


if ($_GET['action'] == "getReturns"){
    header('Content-Type: application/json');
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
      $sql = "SELECT returnID, product.productID, product.productName, product.category, quantity, timeReturned from returnitem inner join product on returnitem.productID = product.productID where clientID = '$idd'";
      $returnID = $_POST['returnID'];
      $result = mysqli_query($conn, $sql);

      $returnData = [];
      if (mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
              $returnData[] = [
                "retID" => $row["returnID"],
                "prodID" => $row["productID"],
                "prodName" => $row["productName"],
                "cat" => $row["category"],
                "qty" => $row["quantity"],
                "time" => $row['timeReturned']
            ];
          }
      } 
      mysqli_close($conn);
      echo json_encode($returnData);
}


?>