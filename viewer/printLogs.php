<?php include "../database.php";

session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <img src="../assets/img/logo.png" alt="PcByte Logo" style="min-width: 8vw; max-height: 8vh;">
    <title>Print Logs</title>
    <link rel="icon" href="../assets/img/logo.ico" type="image/x-icon" />
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .container {
            max-width: 1000px;
            margin: auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
        }
        .header p {
            margin: 5px 0 0;
        }
        .details, .items, .total {
            margin-bottom: 20px;
        }
        .details p, .total p {
            margin: 5px 0;
        }
        .items table {
            width: 100%;
            border-collapse: collapse;
        }
        .items table, .items th, .items td {
            border: 1px solid #ddd;
        }
        .items th, .items td {
            padding: 8px;
            text-align: left;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
             <img src="../assets/img/logo.png" alt="PcByte Logo" style="min-width: 8vw; max-height: 8vh;">
            <h1>PCByte Logs</h1>
        </div>
        <div class="details">
            <p><strong>Date:</strong><?php echo date("Y/m/d"); ?></p>
        </div>
        <div class="items">
            <table>
                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>Account Name</th>
                        <th>Action</th>
                        <th>Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
                                $sql = "SELECT 
                            logs.clientID, 
                            CASE 
                                WHEN logs.clientID = 0 THEN 'Admin' 
                                ELSE client.name 
                            END AS clientName, 
                            action, 
                            actionMade 
                        FROM logs 
                        INNER JOIN client ON logs.clientID = client.clientID OR logs.clientID = 0 order by actionMade desc";
                        $result = mysqli_query($conn, $sql);

                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $clientID = $row['clientID'];
                                $clientName = $row['clientName'];
                                $action = $row['action'];
                                $actionMade = $row['actionMade'];
                                echo "<tr>
                                    <td>$clientID</td>
                                    <td>$clientName</td>
                                    <td>$action</td>
                                    <td>$actionMade</td>
                                </tr>";
                            }
                        } 
                        mysqli_close($conn);
                    ?>
                    
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>