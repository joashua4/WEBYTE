<?php
    include "../../database.php";
    session_start();


    if ($_GET["action"] == "getLogs") {
        $date = $_POST['date'];
        $idd = $_SESSION['cashierID'];
        $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
        $sql = "select action, actionMade from logs where clientID = '$idd' and DATE(actionMade) = '$date' GROUP BY logs.clientID, action, actionMade order by actionMade desc";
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


?>