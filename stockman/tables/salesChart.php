<?php
header('Content-Type: application/json');

// Database connection parameters
$host = 'localhost';
$db = 'u970468223_pcbyte';
$user = 'u970468223_root';
$pass = '129784090327jJ!';
$charset = 'utf8mb4';

// Data source name
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}

// Fetch data for 2022
$stmt = $pdo->query('WITH calendar AS (
        SELECT 
            DISTINCT EXTRACT(YEAR FROM purchaseTime) AS year, 
            EXTRACT(MONTH FROM purchaseTime) AS month
        FROM 
            totalsale
        UNION
        SELECT 
            2022 AS year, 
            n AS month
        FROM 
            (SELECT 1 AS n UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 
             UNION SELECT 7 UNION SELECT 8 UNION SELECT 9 UNION SELECT 10 UNION SELECT 11 UNION SELECT 12) AS months
    )
    SELECT 
        COALESCE(SUM(s.profit), 0) AS monthlyTotalSales
    FROM 
        calendar c
    LEFT JOIN 
        totalsale s 
        ON c.year = EXTRACT(YEAR FROM s.purchaseTime) 
        AND c.month = EXTRACT(MONTH FROM s.purchaseTime)
    WHERE c.year = 2022
    GROUP BY 
        c.year, c.month
    ORDER BY 
        c.year, c.month;');
$data2022 = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Fetch data for 2023
$stmt = $pdo->query('WITH calendar AS (
        SELECT 
            DISTINCT EXTRACT(YEAR FROM purchaseTime) AS year, 
            EXTRACT(MONTH FROM purchaseTime) AS month
        FROM 
            totalsale
        UNION
        SELECT 
            2023 AS year, 
            n AS month
        FROM 
            (SELECT 1 AS n UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 
             UNION SELECT 7 UNION SELECT 8 UNION SELECT 9 UNION SELECT 10 UNION SELECT 11 UNION SELECT 12) AS months
    )
    SELECT 
        COALESCE(SUM(s.profit), 0) AS monthlyTotalSales
    FROM 
        calendar c
    LEFT JOIN 
        totalsale s 
        ON c.year = EXTRACT(YEAR FROM s.purchaseTime) 
        AND c.month = EXTRACT(MONTH FROM s.purchaseTime)
    WHERE c.year = 2023
    GROUP BY 
        c.year, c.month
    ORDER BY 
        c.year, c.month;');
$data2023 = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Fetch data for 2024
$stmt = $pdo->query('WITH calendar AS (
        SELECT 
            DISTINCT EXTRACT(YEAR FROM purchaseTime) AS year, 
            EXTRACT(MONTH FROM purchaseTime) AS month
        FROM 
            totalsale
        UNION
        SELECT 
            2024 AS year, 
            n AS month
        FROM 
            (SELECT 1 AS n UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 
             UNION SELECT 7 UNION SELECT 8 UNION SELECT 9 UNION SELECT 10 UNION SELECT 11 UNION SELECT 12) AS months
    )
    SELECT 
        COALESCE(SUM(s.profit), 0) AS monthlyTotalSales
    FROM 
        calendar c
    LEFT JOIN 
        totalsale s 
        ON c.year = EXTRACT(YEAR FROM s.purchaseTime) 
        AND c.month = EXTRACT(MONTH FROM s.purchaseTime)
    WHERE c.year = 2024
    GROUP BY 
        c.year, c.month
    ORDER BY 
        c.year, c.month;');
$data2024 = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Output the data as JSON
echo json_encode([
    'data2022' => $data2022,
    'data2023' => $data2023,
    'data2024' => $data2024,
]);
