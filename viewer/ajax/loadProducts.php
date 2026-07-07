<?php
    include "../../database.php";

    if ($_GET['action'] == "getCats"){

        header('Content-Type: application/json');
        $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);

        if (!$conn) {
            die(json_encode(["error" => "Connection failed: " . mysqli_connect_error()]));
        }

        $sql = "select * from category";
        $result = mysqli_query($conn, $sql);

        $catData = [];

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $catData[] = [
                    "id" => $row['catID'],
                    "cat" => $row['category']
                ];
            }
        }

        mysqli_close($conn);
        echo json_encode($catData);

    }

    if ($_GET['action'] == "getDr"){

        header('Content-Type: application/json');
        $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);

        if (!$conn) {
            die(json_encode(["error" => "Connection failed: " . mysqli_connect_error()]));
        }

        $sql = "select * from drnum";
        $result = mysqli_query($conn, $sql);

        $catData = [];

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $catData[] = [
                    "id" => $row['drID'],
                    "dr" => $row['drNum']
                ];
            }
        }

        mysqli_close($conn);
        echo json_encode($catData);

    }


    if ($_GET['action'] == "getProds"){

        header('Content-Type: application/json');
        $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);

        $sql = "select productID, productName, category, COALESCE(getTotalStock(productID), 0) AS 'totalStock', retailPrice, sellingPrice from product";
        $result = mysqli_query($conn, $sql);

        $catData = [];

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $catData[] = [
                    "id" => $row['productID'],
                    "name" => $row['productName'],
                    "category" => $row['category'],
                    "stock" => $row['totalStock'],
                    "retail" => $row['retailPrice'],
                    "selling" => $row['sellingPrice']
                ];
            }
        }

        mysqli_close($conn);
        echo json_encode($catData);

    }

    if ($_GET["action"] == 'getCat') {
        $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
        $sql = "select * from category";
        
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


    if ($_GET["action"] == 'getDrs') {
        $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
        $sql = "select * from drnum";
        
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