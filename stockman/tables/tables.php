<?php
header('Content-Type: application/json');
session_start();
// Database connection parameters
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pcbyte";
// Create connection

if (isset($_GET['year'])) {
    $year = isset($_GET['year']) ? $_GET['year'] : date("Y");
    $conn = new mysqli($servername, $username, $password, $dbname);
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "WITH calendar AS (
    SELECT 
        DISTINCT EXTRACT(YEAR FROM purchaseTime) AS year, 
        EXTRACT(MONTH FROM purchaseTime) AS month
    FROM 
        totalsale
    UNION
    SELECT 
        $year AS year, 
        n AS month
    FROM 
        (SELECT 1 AS n UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 
         UNION SELECT 7 UNION SELECT 8 UNION SELECT 9 UNION SELECT 10 UNION SELECT 11 UNION SELECT 12) AS months
        )
        SELECT 
            c.year AS saleYear,
            c.month AS saleMonth,
            COALESCE(SUM(s.profit), 0) AS monthlyTotalSales
        FROM 
            calendar c
        LEFT JOIN 
            totalsale s 
            ON c.year = EXTRACT(YEAR FROM s.purchaseTime) 
            AND c.month = EXTRACT(MONTH FROM s.purchaseTime)
        WHERE 
            c.year = $year
        GROUP BY 
            c.year, c.month
        ORDER BY 
            c.year, c.month";
    $result = $conn->query($sql);
    $data = [];

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row['monthlyTotalSales'];   // Assuming 'sales' is the column name for sales
        }
    } else {
        echo json_encode(["data" => []]);
        exit;
    }

    $conn->close();

    echo json_encode(["data" => $data]);
}

if (isset($_POST["level"])) {
    $stockLevel = $_POST['level'];
    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($stockLevel == 1){
        $sql = "SELECT 
        product.productID, 
        productName, 
        COALESCE(SUM(stock.stocks), 0) AS stocks
    FROM 
        product 
    LEFT JOIN 
        stock 
    ON 
        product.productID = stock.productID  group by product.productID
       order by stocks desc;";
    }
    else{
        $sql = "SELECT 
        product.productID, 
        productName, 
        COALESCE(SUM(stock.stocks), 0) AS stocks
    FROM 
        product 
    LEFT JOIN 
        stock 
    ON 
        product.productID = stock.productID group by product.productID order by stocks asc;";
    }
    
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $id = $row["productID"];
            $name = $row["productName"];
            $stocks = $row["stocks"];
            
            // Determine the row color based on the stock levels
            if ($stocks >= 0 && $stocks <= 9) {
                $rowColor = "#ffd1d1";
            } elseif ($stocks >= 10 && $stocks <= 19) {
                $rowColor = "#fbffd1";
            } else {
                $rowColor = "#d1ffdc";
            }
            $stocks = number_format($stocks);
            echo "<tr style='background-color: $rowColor;'>
                <td style='background-color: $rowColor;'>$id</td>
                <td style='background-color: $rowColor;'>$name</td>
                <td style='background-color: $rowColor;'>$stocks</td>
            </tr>";
        }
    }
    mysqli_close($conn);
}

if (isset($_GET["action"])) {
    if ($_GET['action'] == "getPie"){
        $time = $_GET['time'];
        $conn = new mysqli($servername, $username, $password, $dbname);
        $sql = "SELECT product.productName, sales.qty 
        FROM sales 
        INNER JOIN product ON sales.productID = product.productID 
        INNER JOIN totalsale ON sales.saleID = totalsale.saleID ";

        if ($time == "week"){
            $sql .= " WHERE WEEK(totalsale.purchaseTime) = WEEK(CURDATE()) ";
        }
        else if ($time == "month"){
            $sql .= " WHERE MONTH(totalsale.purchaseTime) = MONTH(CURDATE()) AND YEAR(totalsale.purchaseTime) = YEAR(CURDATE()) ";
        }
        else if ($time == "year"){
            $sql .= " WHERE YEAR(totalsale.purchaseTime) = YEAR(CURDATE()) ";
        }
        $sql .= " GROUP BY product.productID";
        

        $result = $conn->query($sql);

        $data = array();
        while($row = $result->fetch_assoc()) {
            $data[] = $row;
        }


        header('Content-Type: application/json');
        echo json_encode($data);

        mysqli_close($conn);
    }

     if ($_GET['action'] == "getHistory"){
        $date = $_POST['date'];
        $client = $_POST['client'];
        $conn = new mysqli($servername, $username, $password, $dbname);
        $sql = "SELECT totalsale.clientID, client.name, saleID, customerName, purchaseTime, profit from totalsale inner join client on totalsale.clientID = client.clientID where  DATE(purchaseTime) = '$date' ";
        if ($client != ""){
            $sql .= " and totalsale.clientID = '$client'";
        }

        $data = [];
        $result = mysqli_query($conn, $sql);
      
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $row['profit'] = number_format($row['profit'], 2, '.', ',');
                $data[] = $row;
            }
        }
        mysqli_close($conn);
        header('Content-Type: application/json');
        echo json_encode([
            "data" => $data
        ]);
    }
    if ($_GET['action'] == "getPurchaseHistory"){
        $idd = $_POST['clientID'];
        $saleID = $_POST['saleID'];
        $conn = new mysqli($servername, $username, $password, $dbname);
    
        $sql = "SELECT product.productID, product.productName, product.sellingPrice, product.category, sales.qty, sales.totalSales, sales.returned from sales 
        inner join product on sales.productID = product.productID where clientID = '$idd' and saleID = '$saleID'";
    
        $data = [];
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $row['qty'] = number_format($row['qty']);
                $row['returned'] = number_format($row['returned']);
                $row['totalSales'] = number_format($row['totalSales'], 2, '.', ',');
                $data[] = $row;
            }
        }
        $sql = "SELECT customerName, purchaseTime, totalAmount, vat, discount  from totalsale where clientID = '$idd' and saleID = '$saleID'";
        $result = mysqli_query($conn, $sql);
      
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $name = $row['customerName'];
                $time = $row['purchaseTime'];
                $totalAmount = $row['totalAmount'];
                $vat = $row['vat'];
                $discount = $row['discount'];
            }
        }



        mysqli_close($conn);
        header('Content-Type: application/json');
        echo json_encode([
            "data" => $data,
            "name" => $name,
            "time" => $time,
            "totalAmount" => $totalAmount,
            "vat" => $vat,
            "discount" => $discount
        ]);
    }

    if ($_GET['action'] == "getNotifs"){
        $idd = $_SESSION['stockmanID'];
        $conn = new mysqli($servername, $username, $password, $dbname);

        $sql = "SELECT COUNT(DISTINCT requestID) as 'notifs' from request where status = 'Pending' and giverID = '$idd'";
        $result = mysqli_query($conn, $sql);
        $request = 0;
        $inventory = 0;
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $request = $row['notifs'];
            }
        }
        $sql = "SELECT COUNT(DISTINCT requestID) as 'notifs' from request where status = 'Approved' and requesterID = '$idd'";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $request += $row['notifs'];
            }
        }
        $sql = "SELECT product.productID,COALESCE(SUM(stock.stocks), 0) AS stocks FROM product LEFT JOIN stock ON product.productID = stock.productID GROUP BY product.productID HAVING COALESCE(SUM(stock.stocks), 0) < 10";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $inventory ++;
            }
        }
        mysqli_close($conn);
        header('Content-Type: application/json');
        echo json_encode([
            "request" => $request,
            "inventory" => $inventory
        ]);
    }

    if ($_GET["action"] == 'getCashiers') {
        header('Content-Type: application/json');
        $conn = new mysqli($servername, $username, $password, $dbname);
    
            if (!$conn) {
                die(json_encode(["error" => "Connection failed: " . mysqli_connect_error()]));
            }
    
            $sql = "SELECT clientID, username from client where status = 1 and accountType = 'Cashier'";
            $result = mysqli_query($conn, $sql);
    
            $userData = [];
    
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $userData[] = [
                        "id" => $row['clientID'],
                        "user" => strrev($row['username'])
                    ];
                }
            }
    
            mysqli_close($conn);
            echo json_encode($userData);
    }
}