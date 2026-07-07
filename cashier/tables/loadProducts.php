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


    if ($_GET['action'] == "getProds"){

        header('Content-Type: application/json');
        $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);

        if (!$conn) {
            die(json_encode(["error" => "Connection failed: " . mysqli_connect_error()]));
        }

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

?>