<?php
header('Content-Type: application/json');
session_start();
// Database connection parameters
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pcbyte";
$idd = $_SESSION['cashierID'];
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
            AND s.clientID = $idd  -- Replace 123 with the specific cashierID you want to filter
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
            $monthly = number_format($row['monthlyTotalSales'], 2, '.', '');
            $data[] = $monthly;   // Assuming 'sales' is the column name for sales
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
    if ($stockLevel == 1) {
        $sql = "SELECT 
        product.productID, 
        productName, 
        COALESCE(stock.stocks, 0) AS stocks
    FROM 
        product 
    LEFT JOIN 
        stock 
    ON 
        product.productID = stock.productID 
    AND 
        stock.clientID = $idd order by stocks desc;";
    } else {
        $sql = "SELECT 
        product.productID, 
        productName, 
        COALESCE(stock.stocks, 0) AS stocks
    FROM 
        product 
    LEFT JOIN 
        stock 
    ON 
        product.productID = stock.productID 
    AND 
        stock.clientID = $idd order by stocks asc;";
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
            } else if ($stocks >= 10 && $stocks <= 19) {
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

if (isset($_GET['action'])) {
    if ($_GET['action'] == "getHistory") {
        $idd = $_SESSION['cashierID'];
        $date = $_POST['date'];
        $conn = new mysqli($servername, $username, $password, $dbname);
        $sql = "SELECT saleID, customerName, purchaseTime, profit from totalsale where clientID = '$idd' and DATE(purchaseTime) = '$date'";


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

    if ($_GET['action'] == "getPos") {
        $conn = new mysqli($servername, $username, $password, $dbname);
        $saleID = $_POST['saleID'];
        $sql = "SELECT product.productID, productName, category, COALESCE(getStockPerClient(product.productID, '$idd'), 0) AS 'totalStock', retailPrice, sellingPrice,status FROM product  left join stock on product.productID = stock.productID";
        $sql .= "  group by product.productID";

        $data = [];
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $row['totalStock'] = number_format($row['totalStock']);
                $row['retailPrice'] = number_format($row['retailPrice'], 2, '.', ',');
                $row['sellingPrice'] = number_format($row['sellingPrice'], 2, '.', ',');
                $data[] = $row;
            }
        }

        $sql = "SELECT customerName from totalsale where clientID = '$idd' and saleID = '$saleID'";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $name = $row['customerName'];
            }
        }



        mysqli_close($conn);
        header('Content-Type: application/json');
        echo json_encode([
            "data" => $data,
            "name" => $name
        ]);
    }

    if ($_GET['action'] == "getPurchaseHistory") {
        $idd = $_SESSION['cashierID'];
        $saleID = $_POST['saleID'];
        $conn = new mysqli($servername, $username, $password, $dbname);

        $sql = "SELECT product.productID, product.productName, product.sellingPrice, product.category, sales.qty, sales.totalSales from sales 
        inner join product on sales.productID = product.productID where clientID = '$idd' and saleID = '$saleID' and qty > 0";

        $data = [];
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $row['totalSales'] = number_format($row['totalSales'], 2, '.', ',');
                $data[] = $row;
            }
        }
        $sql = "SELECT customerName, purchaseTime from totalsale where clientID = '$idd' and saleID = '$saleID'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $name = $row['customerName'];
                $time = $row['purchaseTime'];
            }
        }



        mysqli_close($conn);
        header('Content-Type: application/json');
        echo json_encode([
            "data" => $data,
            "name" => $name,
            "time" => $time
        ]);
    }

    if ($_GET['action'] == "getNotifs") {
        $idd = $_SESSION['cashierID'];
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
        $sql = "SELECT product.productID, COALESCE(getStockPerClient(product.productID, '$idd'), 0) AS stocks FROM product HAVING COALESCE(getStockPerClient(product.productID, '$idd'), 0) < 10";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $inventory++;
            }
        }
        mysqli_close($conn);
        header('Content-Type: application/json');
        echo json_encode([
            "request" => $request,
            "inventory" => $inventory
        ]);
    }

    if ($_GET['action'] == "checkReturn") {
        $idd = $_SESSION['cashierID'];
        $saleID = $_POST['saleID'];
        $prodID = $_POST['prodID'];
        $conn = new mysqli($servername, $username, $password, $dbname);

        $sql = "SELECT productName, category, sellingPrice, qty from sales inner join product on sales.productID = product.productID where sales.productID = '$prodID' and sales.clientID = '$idd' and saleID = '$saleID'";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $name = $row['productName'];
                $category = $row['category'];
                $price = $row['sellingPrice'];
                $qty = $row['qty'];
            }
        }
        mysqli_close($conn);
        header('Content-Type: application/json');
        echo json_encode([
            "name" => $name,
            "category" => $category,
            "price" => $price,
            "qty" => $qty
        ]);
    }

    if ($_GET['action'] == "checkCart") {
        $idd = $_SESSION['cashierID'];
        $prodID = $_POST['prodID'];
        $conn = new mysqli($servername, $username, $password, $dbname);

        $sql = "SELECT productName, COALESCE(getStockPerClient(product.productID, '$idd'), 0) AS 'totalStock', sellingPrice from product where productID = '$prodID'";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $name = $row['productName'];
                $stock = $row['totalStock'];
                $price = $row['sellingPrice'];
            }
        }


        mysqli_close($conn);
        header('Content-Type: application/json');
        echo json_encode([
            "name" => $name,
            "stock" => $stock,
            "price" => $price
        ]);
    }

    if ($_GET['action'] == "getPie") {
        $time = $_GET['time'];
        $conn = new mysqli($servername, $username, $password, $dbname);
        $sql = "SELECT product.productName, sales.qty 
        FROM sales 
        INNER JOIN product ON sales.productID = product.productID 
        INNER JOIN totalsale ON sales.saleID = totalsale.saleID where totalsale.clientID = '$idd' ";

        if ($time == "week") {
            $sql .= " AND WEEK(totalsale.purchaseTime) = WEEK(CURDATE()) ";
        } else if ($time == "month") {
            $sql .= " AND MONTH(totalsale.purchaseTime) = MONTH(CURDATE()) AND YEAR(totalsale.purchaseTime) = YEAR(CURDATE()) ";
        } else if ($time == "year") {
            $sql .= " AND YEAR(totalsale.purchaseTime) = YEAR(CURDATE()) ";
        }
        $sql .= " GROUP BY product.productID";


        $result = $conn->query($sql);

        $data = array();
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }


        header('Content-Type: application/json');
        echo json_encode($data);

        mysqli_close($conn);
    }

    
   if ($_GET['action'] == "checkout") {

        $conn = new mysqli($servername, $username, $password, $dbname);

        $idd = $_SESSION['cashierID'];



        $json = file_get_contents('php://input');



        $data = json_decode($json, true);

        $cart = $data['cart'];

        $returnedItems = $data['returnedItems'];

        $saleID = $data['saleID'];

        $payment = $data['payment'];

        $change = $data['change'];

        $remaining = $data['remaining'];





        for ($i = 0; $i < count($returnedItems); $i++) {

            $qty = $returnedItems[$i]['qty'];

            $productID = $returnedItems[$i]['prodID'];

            $price = $returnedItems[$i]['price'];

            $totalPrice = $qty * $price;

            $totalPrice = number_format($totalPrice, 2, '.', '');

            mysqli_query($conn, "UPDATE sales set qty = qty - '$qty', totalSales = totalSales - '$totalPrice', returned = returned + '$qty' where productID = '$productID' and saleID = '$saleID' and clientID = '$idd'");

            mysqli_query($conn, "UPDATE stock set stocks = stocks + $qty WHERE clientID = '$idd' and productID = '$productID'");

        }



        for ($i = 0; $i < count($cart); $i++) {

            $qty = $cart[$i]['qty'];

            $productID = $cart[$i]['prodID'];

            $total = $cart[$i]['total'];

            $total = number_format($total, 2, '.', '');

            $sql = "SELECT productID from sales where productID = '$productID' and saleID = '$saleID' and clientID = '$idd'";

            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {

                mysqli_query($conn, "UPDATE sales set qty = qty + '$qty', totalSales = totalSales + '$totalPrice' where productID = '$productID' and saleID = '$saleID' and clientID = '$idd'");

            }

            else{

                mysqli_query($conn, "INSERT INTO sales values ('$saleID', '$idd','$productID','$qty','$totalPrice','0')");

            }

           

            mysqli_query($conn, "UPDATE stock set stocks = stocks - $qty WHERE clientID = '$idd' and productID = '$productID'");

        }







        /*1500

        

        1400 old (100 discount)



        500



        1500 + 500 = 2000

        400



        2000, 1400

        net = 1800



        1800 - 100



        100 + 100



        200



        1800 - 200





        */

        $sql = "SELECT totalAmount, profit, discount, customerName from totalsale where saleID = '$saleID' and clientID = '$idd'";

        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {

            while ($row = mysqli_fetch_assoc($result)) {

                $totalAmount = ($row['totalAmount'] + $remaining);

                $oldprofit = $row['profit'];

                $olddiscount = $row['discount'];

                $customer = $row['customerName'];

            }

        }



        $netAmount = $totalAmount / 1.12;

        $vat = $totalAmount - $netAmount;

        $profit = $netAmount - $olddiscount;

        $discount = 0;



        if ($payment < $remaining) {

            $discount = $remaining - $payment;

            $discount += $olddiscount;

            $profit = $netAmount - $discount;

            $change = 0;

        }

        $discount = number_format($discount, 2, '.', '');

        $payment = number_format($payment, 2, '.', '');

        $netAmount = number_format($netAmount, 2, '.', '');

        $vat = number_format($vat, 2, '.', '');

        $totalAmount = number_format($totalAmount, 2, '.', '');

        $profit = number_format($profit, 2, '.', '');







        mysqli_query($conn, "UPDATE totalsale set totalAmount = '$totalAmount', vat = '$vat', netAmount = '$netAmount', cash = '$payment', changee = '$change', profit = '$profit', discount = '$discount' where saleID = '$saleID' and clientID = '$idd'");



        mysqli_query($conn, "INSERT into logs values ('Customer Name: $customer Changed Items, Discount: $discount','pos','$idd',NOW() + INTERVAL 8 HOUR)");

        echo json_encode([

            "cusID" => $saleID

        ]);

        mysqli_close($conn);

    }
}
