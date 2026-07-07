<?php
$db_server = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "pcbyte";
try {
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
    
} catch (mysqli_sql_exception) {
    echo "Could not Connect!";
}

mysqli_close($conn);
