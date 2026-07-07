<?php
header('Content-Type: application/json');
session_start();
// Database connection parameters
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pcbyte";
// Create connection

if (isset($_GET["action"])) {
    if ($_GET["action"] == 'getAccount') {
        header('Content-Type: application/json');
        $conn = new mysqli($servername, $username, $password, $dbname);
    
            if (!$conn) {
                die(json_encode(["error" => "Connection failed: " . mysqli_connect_error()]));
            }
            $user = strrev($_POST['user']);
            $pass = strrev($_POST['pass']);
    
            $sql = "SELECT clientID from client where username = '$user' and password = '$pass'
            union select 0 from admin where username = '$user' and password = '$pass';";
            $result = mysqli_query($conn, $sql);
    
            $exists = false;
            $clientID = 0;
    
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $exists = true;
                    $clientID = $row['clientID'];
                }
            }
    
            mysqli_close($conn);
            echo json_encode([
                "exists" => $exists,
                "clientID" => $clientID
            ]);
    }

}