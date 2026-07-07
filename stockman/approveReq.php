<?php
include "../database.php";
session_start();
if (!isset($_SESSION["stockmanID"]) && !isset($_GET["reqID"])) {
    header("Location: ../index.php");
    exit();
}

$idd = $_SESSION['stockmanID'];
$reqID = $_GET['reqID'];

$conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);

// Fetch time
$sql = "SELECT time FROM request WHERE requestID = '$reqID'";
$result = mysqli_query($conn, $sql);
if ($row = mysqli_fetch_assoc($result)) {
    $time = $row['time'];
}
mysqli_close($conn);

// Fetch receiver details
$conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
$sql = "SELECT client.clientID, client.name FROM request INNER JOIN client ON request.requesterID = client.clientID WHERE requestID = '$reqID' LIMIT 1";
$result = mysqli_query($conn, $sql);
if ($row = mysqli_fetch_assoc($result)) {
    $receiverID = $row['clientID'];
    $receiver = $row['name'];
}
mysqli_close($conn);

// Fetch giver details
$conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
$sql = "SELECT client.clientID, client.name FROM request INNER JOIN client ON request.giverID = client.clientID WHERE requestID = '$reqID' LIMIT 1";
$result = mysqli_query($conn, $sql);
if ($row = mysqli_fetch_assoc($result)) {
    $releaserID = $row['clientID'];
    $releaser = $row['name'];
}
mysqli_close($conn);

// Fetch items
$conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
$sql = "SELECT product.productName, request.qtyGiven, product.sellingPrice FROM request INNER JOIN product ON request.productID = product.productID WHERE requestID = '$reqID' AND qtyGiven > 0";
$result = mysqli_query($conn, $sql);

$items = [];
$totalAmount = 0;
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $productName = $row['productName'];
        $qtyGiven = $row['qtyGiven'];
        $price = $row['sellingPrice'];
        $amount = $qtyGiven * $price;
        $totalAmount += $amount;
        $items[] = [
            'productName' => $productName,
            'qtyGiven' => $qtyGiven,
            'price' => $price,
            'amount' => $amount
        ];
    }
}
mysqli_close($conn);

function renderPage($pageItems, $time, $reqID, $receiverID, $receiver, $releaserID, $releaser, $pageTotal, $totalAmount, $pageNumber, $totalPages, &$itemCount) {
    echo '<div class="page">';
    echo '<div class="header">';
    echo '<img src="../assets/img/logo.png" alt="PcByte Logo" style="min-width: 8vw; max-height: 8vh;">';
    echo '<h2>Delivery Receipt</h2>';
    echo '</div>';
    echo '<div class="details" style="display: flex; justify-content: space-between;">';
    echo '<div>';
    echo "<p><strong>Date:&nbsp;</strong>$time</p>";
    echo "<p><strong>Delivery ID:</strong>$reqID</p>";
    echo '</div>';
    echo '<div>';
    echo "<p><strong>Receiver Name:</strong>$receiverID - $receiver</p>";
    echo "<p><strong>Giver Name:</strong>$releaserID - $releaser</p>";
    echo '</div>';
    echo '</div>';
    echo '<div class="items">';
    echo '<table style="font-size: 10px;">';
    echo '<thead>';
    echo '<tr>';
    echo '<th>No.</th>';
    echo '<th>Item</th>';
    echo '<th>Quantity</th>';
    echo '<th>Unit Price</th>';
    echo '<th>Amount</th>';
    echo '</tr>';
    echo '</thead>';
    echo '<tbody>';

    foreach ($pageItems as $index => $item) {
        echo '<tr>';
        echo '<td>' . $itemCount . '</td>';
        echo '<td>' . $item['productName'] . '</td>';
        echo '<td>' . $item['qtyGiven'] . '</td>';
        echo '<td>' . number_format($item['price'], 2) . '</td>';
        echo '<td>' . number_format($item['amount'], 2) . '</td>';
        echo '</tr>';
        $itemCount++;
    }

    echo '<tr>';
    echo '<td colspan="3"></td>';
    echo '<td>Subtotal</td>';
    echo '<td>' . number_format($pageTotal, 2) . '</td>';
    echo '</tr>';

    if ($pageNumber == $totalPages) {
        echo '<tr>';
        echo '<td colspan="3"></td>';
        echo '<td>Overall Total</td>';
        echo '<td>' . number_format($totalAmount, 2) . '</td>';
        echo '</tr>';
    }

    echo '<tr>';
    echo '<td colspan="4">Released by:</td>';
    echo '<td></td>';
    echo '</tr>';
    echo '<tr>';
    echo '<td colspan="4">Signature:</td>';
    echo '</tr>';
    echo '<tr>';
    echo '<td colspan="4">Received by:</td>';
    echo '<td></td>';
    echo '</tr>';
    echo '<tr>';
    echo '<td colspan="4">Signature:</td>';
    echo '</tr>';

    echo '</tbody>';
    echo '</table>';
    echo '</div>';
    echo '<div class="footer">';
    echo "<p>Page $pageNumber of $totalPages</p>";
    echo '</div>';
    echo '</div>';
}

$itemsPerPage = 20;
$totalPages = ceil(count($items) / $itemsPerPage);
$itemCount = 1;

echo '<!DOCTYPE html>';
echo '<html lang="en">';
echo '<head>';
echo '<meta charset="UTF-8">';
echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
echo '<title>Receipt</title>';
echo '<style>';
echo 'body { font-family: Arial, sans-serif; }';
echo '.container { max-width: 600px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }';
echo '.header, .footer { text-align: center; margin-bottom: 20px; }';
echo '.header h2, .footer p { margin: 0; }';
echo '.details, .items, .total { margin-bottom: 20px; }';
echo '.details p, .total p { margin: 5px 0; }';
echo '.items table { width: 100%; border-collapse: collapse; }';
echo '.items table, .items th, .items td { border: 1px solid #ddd; }';
echo '.items th, .items td { padding: 8px; text-align: left; }';
echo '.page { page-break-after: always; }';
echo '</style>';
echo '</head>';
echo '<body>';
echo '<div class="container">';

foreach (array_chunk($items, $itemsPerPage) as $pageIndex => $pageItems) {
    $pageTotal = array_sum(array_column($pageItems, 'amount'));
    renderPage($pageItems, $time, $reqID, $receiverID, $receiver, $releaserID, $releaser, $pageTotal, $totalAmount, $pageIndex + 1, $totalPages, $itemCount);
}

echo '</div>';
echo '</body>';
echo '</html>';
?>
