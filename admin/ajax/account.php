<?php
include '../../database.php';

if ($_GET["action"] == "getAdminPass") {
      $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);

      $sql = "SELECT password from admin";
      $result = mysqli_query($conn, $sql);

      if (mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
            $pass = $row['password'];
            $pass = strrev($pass);
          }
      }
      $response = array(
          'pass' => $pass
      );
      header('Content-Type: application/json');

      mysqli_close($conn);
      echo json_encode($response);
}

if ($_GET["action"] == "getUsers") {
    header('Content-Type: application/json');
        $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);

        if (!$conn) {
            die(json_encode(["error" => "Connection failed: " . mysqli_connect_error()]));
        }

        $sql = "SELECT clientID, accountType, name, username, password, stock, status from client union select 'admin', 'admin', 'admin', username,password,1,1 from admin";
        $result = mysqli_query($conn, $sql);

        $productData = [];

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $productData[] = [
                    "id" => $row['clientID'],
                    "type" => $row['accountType'],
                    "name" => $row["name"],
                    "user" => strrev($row["username"]),
                    "pass" => strrev($row["password"]),
                    "stock" => $row['stock'],
                    "status" => $row['status']
                ];
            }
        }

        mysqli_close($conn);
        echo json_encode($productData);
}

if ($_GET["action"] == 'getAccounts') {
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);

    $sql = "SELECT * from client";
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
