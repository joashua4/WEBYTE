<?php
session_start();
include "../../database.php";
if ($_GET["action"] == "getReceived") {
    $idd = $_SESSION['stockmanID'];
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
    $sql = "SELECT requestID, client.clientID, client.username, time, request.status from request inner join client on request.requesterID = client.clientID where giverID = '$idd' group by requestID";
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

if ($_GET["action"] == "getSent") {
    $idd = $_SESSION['stockmanID'];
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
    $sql = "SELECT requestID, client.clientID, client.username, time, request.status from request inner join client on request.giverID = client.clientID where requesterID = '$idd' group by requestID";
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

if ($_GET["action"] == "getReturn") {
    $idd = $_SESSION['stockmanID'];
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
    $sql = "SELECT returnitem.*, product.productName, product.supplier from returnitem inner join product on returnitem.productID = product.productID  where clientID = '$idd'";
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

if ($_GET["action"] == "getRemoved") {
    $idd = $_SESSION['stockmanID'];
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
    $sql = "SELECT removeID, time, note, status from removal where requesterID = '$idd' group by removeID";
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
    $idd = $_SESSION['stockmanID'];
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

if ($_GET['action'] == "getReceivedData"){

    header('Content-Type: application/json');
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);

    if (!$conn) {
        die(json_encode(["error" => "Connection failed: " . mysqli_connect_error()]));
    }
    $requestID = $_POST['requestID'];

    $sql = "SELECT requestID, product.productID, productName, category, qtyReq, qtyGiven, time, request.status, client.name from request inner join product on request.productID = product.productID inner join client on request.requesterID = client.clientID where requestID = '$requestID'";
    $result = mysqli_query($conn, $sql);

    $receivedData = [];
    
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
            $name = $row['name'];
            $id = $row['requestID'];
            $time = $row['time'];
            $status = $row['status'];
            $receivedData[] = [
                "id" => $row['productID'],
                "name" => $row['productName'],
                "cat" => $row['category'],
                "qtyReq" => $row['qtyReq'],
            ];
        }
    }

    mysqli_close($conn);
    echo json_encode([
        "data" => $data,
        "name" => $name,
        "id" => $id,
        "time" => $time,
        "receivedData" => $receivedData,
        "status" => $status
    ]);

}

if ($_GET['action'] == "getCatalog"){
    $idd = $_SESSION['stockmanID'];
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
    $sql = "SELECT product.productID, productName, category, COALESCE(getStockPerClient(product.productID, '$idd'), 0) AS 'totalStock', retailPrice, sellingPrice,status FROM product  left join stock on product.productID = stock.productID"; 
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


if ($_GET["action"] == "checkGiven") {
    $idd = $_SESSION['stockmanID'];
    $prodID  = $_POST['prodID'];
    header('Content-Type: application/json');
        $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);

        if (!$conn) {
            die(json_encode(["error" => "Connection failed: " . mysqli_connect_error()]));
        }

        $sql = "SELECT getStockPerClient('$prodID', '$idd') as 'stocks', productName, category from product where productID = '$prodID'";
        $result = mysqli_query($conn, $sql);


        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $stock = $row['stocks'];
                $name = $row['productName'];
                $cat = $row['category'];
            }
        }

        $response = array(
            'stock' => $stock,
            'name' => $name,
            'cat' => $cat
        );
        header('Content-Type: application/json');
  
        mysqli_close($conn);
        echo json_encode($response);
}

if ($_GET['action'] == "approveReceived"){
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
    $idd = $_SESSION['stockmanID'];
   
    $json = file_get_contents('php://input');

    $data = json_decode($json, true);

    $givenData = $data['givenData'];
    $requestID = $data['requestID'];

    $sql = "SELECT requesterID from request where requestID = '$requestID'";
    $result = mysqli_query($conn, $sql);


    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $requester = $row['requesterID'];
        }
    }

    for ($i=0; $i<count($givenData); $i++){
        $qtyGiven = $givenData[$i]['qtyReq'];
        $productID = $givenData[$i]['id'];

        mysqli_query($conn, "CALL approveReq('$requestID','$productID','$qtyGiven','$requester', '$idd', 'Approved')");
        mysqli_query($conn, "UPDATE stock set stocks = stocks - '$qtyGiven' where productID = '$productID' and clientID = '$idd'");
       
    }
    mysqli_query($conn, "INSERT into logs values ('Client ID $idd Approved Request ID: $requestID','request','$idd',NOW() + INTERVAL 8 HOUR)");
    echo json_encode([
        "cartLength" => count($givenData)
    ]);
    mysqli_close($conn);
}

if ($_GET['action'] == "denyReceived"){
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
    $requestID = $_POST['requestID'];
    mysqli_query($conn, "UPDATE request set status = 'Denied' where requestID = '$requestID'");
    mysqli_query($conn, "INSERT into logs values ('$idd Denied Request ID: $requestID','request','$idd',NOW() + INTERVAL 8 HOUR)");
    mysqli_close($conn);
}

if ($_GET['action'] == "getSentData"){

    header('Content-Type: application/json');
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);

    if (!$conn) {
        die(json_encode(["error" => "Connection failed: " . mysqli_connect_error()]));
    }
    $requestID = $_POST['requestID'];

    $sql = "SELECT requestID, product.productID, productName, category, qtyReq, qtyGiven, time, request.status, client.name from request inner join product on request.productID = product.productID inner join client on request.giverID = client.clientID where requestID = '$requestID'";
    $result = mysqli_query($conn, $sql);

    $sentData = [];
    
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
            $name = $row['name'];
            $id = $row['requestID'];
            $time = $row['time'];
            $status = $row['status'];
            $sentData[] = [
                "id" => $row['productID'],
                "qtyReq" => $row['qtyReq'],
                "qtyGiven" => $row['qtyGiven'],
                "qtyReceived" => 0
            ];
        }
    }

    mysqli_close($conn);
    echo json_encode([
        "data" => $data,
        "name" => $name,
        "id" => $id,
        "time" => $time,
        "sentData" => $sentData,
        "status" => $status
    ]);

}

if ($_GET['action'] == "confirmSent"){
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
    $idd = $_SESSION['stockmanID'];
    $reqID = $_POST['requestID'];

    $sql = "SELECT productID, qtyGiven from request where requestID = '$reqID'";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $productID = $row['productID'];
            $qty = $row['qtyGiven'];
            mysqli_query($conn, "CALL UpdateOrInsertStockk('$idd', '$productID', '$qty')");
        }
    }
    mysqli_query($conn, "UPDATE request set status = 'Delivered' where requestID = '$reqID'");
    mysqli_query($conn, "INSERT into logs values ('Client ID $idd Confirmed Request ID: $reqID','request','$idd',NOW() + INTERVAL 8 HOUR)");
    echo json_encode([
        "cartLength" => 'asd'
    ]);
    mysqli_close($conn);
}

if ($_GET['action'] == "getReturns"){
    $idd = $_SESSION['stockmanID'];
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


if ($_GET['action'] == "checkStock"){
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
    $idd = $_SESSION['stockmanID'];
    $prodID = $_POST['productID'];
     
    $sql = "SELECT getStockPerClient($prodID, $idd) as 'stocks'";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $stocks = $row['stocks'];
            
        }
    }
    echo json_encode([
        "stocks" => $stocks
    ]);
    mysqli_close($conn);
}

?>