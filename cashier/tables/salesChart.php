<?php
header('Content-Type: application/json');
session_start();

// Database connection parameters
$host = 'localhost';
$db = 'pcbyte';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

// Create connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset
$conn->set_charset($charset);

// Function to fetch data for a specific year
function fetchData($conn, $year) {
    $idd = $_SESSION['cashierID'];
    $query = "WITH calendar AS (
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
                COALESCE(SUM(s.totalVat), 0) AS monthlyTotalSales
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
    $result = $conn->query($query);
    $data = [];
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row['monthlyTotalSales'];
        }
    }
    
    return $data;
}

// Fetch data for 2022, 2023, 2024
$data2022 = fetchData($conn, 2022);
$data2023 = fetchData($conn, 2023);
$data2024 = fetchData($conn, 2024);

// Output the data as JSON
echo json_encode([
    'data2022' => $data2022,
    'data2023' => $data2023,
    'data2024' => $data2024,
]);

// Close connection
$conn->close();
?>