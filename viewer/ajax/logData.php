<?php
    include "../../database.php";
    session_start();

    if ($_GET["action"] == "getLogs") {
        $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
        $user = $_POST['user'];
        $date = $_POST['date'];
        $sql = "SELECT 
                    logs.clientID, 
                    CASE 
                        WHEN logs.clientID = 0 THEN 'Admin' 
                        ELSE client.name 
                    END AS clientName, 
                    action, 
                    actionMade 
                FROM logs 
                LEFT JOIN client ON logs.clientID = client.clientID OR logs.clientID = 0 where DATE(actionMade) = '$date' GROUP BY logs.clientID, action, actionMade";
                
        if ($user != ""){
            $sql .= " and logs.clientID = '$user'";
        }
        $sql .= " ORDER BY actionMade;";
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

    if ($_GET["action"] == "getArea") {
        $date = $_POST['date'];
        $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
        $sql = "SELECT client.clientID, client.name, areaID, employeeName, time, area.status from area inner join client on area.clientID = client.clientID where DATE(time) = '$date'  group by areaID, clientID";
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

    if ($_GET['action'] == "getAreas"){
        $idd = $_POST['clientID'];
        header('Content-Type: application/json');
        $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
    
        if (!$conn) {
            die(json_encode(["error" => "Connection failed: " . mysqli_connect_error()]));
        }
        $areaID = $_POST['areaID'];
    
        $sql = "SELECT areaID, clientID, employeeName, product.productID, product.productName, product.category, qty, time, returned from area inner join product on area.productID = product.productID where clientID = '$idd' and areaID = '$areaID'";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $data[] = $row;
                $areaID = $row['areaID'];
                $employeeName = $row['employeeName'];
                $time = $row['time'];
            }
        }
    
        mysqli_close($conn);
        echo json_encode([
            "data" => $data,
            "areaID" => $areaID,
            "employeeName" => $employeeName,
            "time" => $time
        ]);
    }

    
if ($_GET["action"] == "getRequests") {
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
    $sql = "SELECT 
    r.requestID,
    r.requesterID,
    requester.name AS requesterName,
    r.giverID,
    giver.name AS giverName,
    r.time,
    r.status
    FROM 
        request r
    JOIN 
        client requester ON r.requesterID = requester.clientID
    JOIN 
        client giver ON r.giverID = giver.clientID group by requestID;";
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

if ($_GET['action'] == "getRequestData"){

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
?>