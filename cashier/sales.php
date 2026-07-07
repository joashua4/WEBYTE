<?php include "../database.php";
session_start();
if (!isset($_SESSION["cashierID"])) {
  header("Location: ../index.php");
}
$idd = $_SESSION['cashierID'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <title>Sales</title>
  <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
  <link rel="icon" href="../assets/img/logo.ico" type="image/x-icon" />

  <!-- Fonts and icons -->
  <script src="../assets/js/plugin/webfont/webfont.min.js"></script>
  <script>
    WebFont.load({
      google: {
        families: ["Public Sans:300,400,500,600,700"]
      },
      custom: {
        families: [
          "Font Awesome 5 Solid",
          "Font Awesome 5 Regular",
          "Font Awesome 5 Brands",
          "simple-line-icons",
        ],
        urls: ["../assets/css/fonts.min.css"],
      },
      active: function() {
        sessionStorage.fonts = true;
      },
    });
  </script>

  <!-- CSS Files -->
  <link rel="stylesheet" href="../assets/css/bootstrap.min.css" />
  <link rel="stylesheet" href="../assets/css/plugins.min.css" />
  <link rel="stylesheet" href="../assets/css/kaiadmin.min.css" />
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script src="
https://cdn.jsdelivr.net/npm/sweetalert2@11.12.0/dist/sweetalert2.all.min.js
"></script>
  <link href="
https://cdn.jsdelivr.net/npm/sweetalert2@11.12.0/dist/sweetalert2.min.css
" rel="stylesheet">
</head>

<body>
  <div class="wrapper">
    <!-- Sidebar -->
    <div class="sidebar" data-background-color="dark">
      <div class="sidebar-logo">
        <!-- Logo Header -->
        <div class="logo-header" data-background-color="dark">
          <a href="dashboard.php" class="logo">
            <img src="../assets/img/logo.png" alt="navbar brand" class="navbar-brand" height="40" />
          </a>
          <div class="nav-toggle">
            <button class="btn btn-toggle toggle-sidebar">
              <i class="gg-menu-right"></i>
            </button>
            <button class="btn btn-toggle sidenav-toggler">
              <i class="gg-menu-left"></i>
            </button>
          </div>
          <button class="topbar-toggler more">
            <i class="gg-more-vertical-alt"></i>
          </button>
        </div>
        <!-- End Logo Header -->
      </div>
      <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
          <ul class="nav nav-secondary">
            <li class="nav-item">
              <a href="dashboard.php">
                <i class="fas fa-home"></i>
                <p>Dashboard</p>

              </a>

            </li>

            <li class="nav-section">
              <span class="sidebar-mini-icon">
                <i class="fa fa-ellipsis-h"></i>
              </span>
              <h4 class="text-section">MENU</h4>
            </li>

            <li class="nav-item">
              <a href="inventory.php">
                <i class="fas fa-th-list"></i>
                <p>Inventory</p>

              </a>

            </li>
            <li class="nav-item">
              <a href="requests.php">
                <i class="fas fa-plus"></i>
                <p>Request Stocks</p>

              </a>

            </li>
            <li class="nav-item active">
              <a href="sales.php">
                <i class="fas fa-chart-bar"></i>
                <p>Sales</p>

              </a>

            </li>
            <li class="nav-item ">
              <a href="pos.php">
                <i class="fas fa-check-square"></i>
                <p>POS</p>

              </a>

            </li>
            <li class="nav-item">
              <a href="area.php">
                <i class="fas fa-truck"></i>
                <p>Area</p>

              </a>

            </li>
            <li class="nav-item">
              <a href="request.php">
                <i class="fas fa-paper-plane"></i>
                <p>Requests</p>
              </a>
            </li>

            <li class="nav-item">
              <a href="logs.php">
                <i class="fas fa-table"></i>
                <p>Logs</p>
              </a>

            </li>

            </li>
          </ul>

          <button class="btn btn-sm" type="button" id="dropdownMenuButton" aria-haspopup="true" aria-expanded="false" style="background-color: #1572e8; color: white; margin-left: 80px; margin-top: 250px;" onclick="logout()">
            Logout
          </button>
        </div>
      </div>
    </div>
    <!-- End Sidebar -->

    <div class="main-panel">
      <div class="main-header">
        <div class="main-header-logo">
          <!-- Logo Header -->
          <div class="logo-header" data-background-color="dark">
            <a href="dashboard.php" class="logo">
              <img src="../assets/img/logo.png" alt="navbar brand" class="navbar-brand" height="40" />
            </a>
            <div class="nav-toggle">
              <button class="btn btn-toggle toggle-sidebar">
                <i class="gg-menu-right"></i>
              </button>
              <button class="btn btn-toggle sidenav-toggler">
                <i class="gg-menu-left"></i>
              </button>
            </div>
            <button class="topbar-toggler more">
              <i class="gg-more-vertical-alt"></i>
            </button>
          </div>
          <!-- End Logo Header -->
        </div>
        <!-- Navbar Header -->
        <nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom">
          <div class="container-fluid">
            <nav class="navbar navbar-header-left navbar-expand-lg navbar-form nav-search p-0 d-none d-lg-flex">
            </nav>

            <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
              <li class="nav-item topbar-icon dropdown hidden-caret d-flex d-lg-none">
                <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false" aria-haspopup="true">
                  <i class="fa fa-search"></i>
                </a>
                <ul class="dropdown-menu dropdown-search animated fadeIn">
                  <form class="navbar-left navbar-form nav-search">
                    <div class="input-group">
                      <input type="text" placeholder="Search ..." class="form-control" />
                    </div>
                  </form>
                </ul>
              </li>

              <span class="profile-username">
                <span class="op-7">Hi,</span>
                <span class="fw-bold"><?php echo $_SESSION['cashierName']; ?>!</span>
              </span>
              </a>

            </ul>
          </div>
        </nav>
        <!-- End Navbar -->
      </div>

      <div class="container">
        <div class="page-inner" id="dashboard-content">
          <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
            <div>
              <h3 class="fw-bold mb-3">Daily Sales</h3>
              <h6 class="op-7 mb-2">PcByte -- Tagum Branch</h6>
            </div>

          </div>
          <div class="row justify-content-center">
          <div class="col-sm-6 col-md-3">
              <div class="card card-stats card-round">
                <div class="card-body">
                  <div class="row align-items-center">
                    <div class="col-icon">
                      <div class="icon-big text-center icon-primary bubble-shadow-small">
                        <i class="fas fa-copyright"></i>
                      </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                      <div class="numbers">
                        <p class="card-category">Capital</p>
                        <h4 class="card-title">
                        <?php
                          $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
                          $sql = "SELECT 
                          COALESCE(SUM(s.stocks * p.retailPrice),0) AS totalRetail
                                  FROM 
                                      stock s
                                  JOIN 
                                      product p
                                  ON 
                                      s.productID = p.productID where clientID = '$idd';";
                          $result = mysqli_query($conn, $sql);
                          if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                              $totalRetail = $row["totalRetail"];
                            }
                          }
                          $sql = "SELECT COALESCE(SUM(s.qty * p.retailPrice),0) as 'totalRetail'  from sales s JOIN product p on s.productID = p.productID  where clientID = '$idd'";
                          $result = mysqli_query($conn, $sql);
                          if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                              $totalRetail = $totalRetail + $row["totalRetail"];
                              $totalRetail = number_format($totalRetail, 2, '.', ',');

                            }
                          }
                          echo $totalRetail;
                          mysqli_close($conn);
                          
                          ?>
                        </h4>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-sm-6 col-md-3">
              <div class="card card-stats card-round">
                <div class="card-body">
                  <div class="row align-items-center">
                    <div class="col-icon">
                      <div class="icon-big text-center icon-info bubble-shadow-small">
                        <i class="fas fa-chart-line"></i>
                      </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                      <div class="numbers">
                        <p class="card-category">Net Profit</p>
                        <h4 class="card-title">
                        <?php
                          $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
                          $sql = "SELECT 
                          COALESCE(SUM(s.stocks * p.retailPrice),0) AS totalRetail
                                  FROM 
                                      stock s
                                  JOIN 
                                      product p
                                  ON 
                                      s.productID = p.productID where clientID = '$idd';";
                          $result = mysqli_query($conn, $sql);
                          if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                              $totalRetail = $row["totalRetail"];
                            }
                          }
                          $sql = "SELECT COALESCE(SUM(s.qty * p.retailPrice),0) as 'totalRetail'  from sales s JOIN product p on s.productID = p.productID  where clientID = '$idd'";
                          $result = mysqli_query($conn, $sql);
                          if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                              $totalRetail = $totalRetail + $row["totalRetail"];

                            }
                          }
                          $sql = "select COALESCE(COALESCE(SUM(netAmount),0) - $totalRetail,'0.00') as 'totalProfit'  from totalsale  where clientID = '$idd'";
                          $result = mysqli_query($conn, $sql);

                          if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                              $totalProfit = number_format($row["totalProfit"], 2, '.', ',');
                              echo $totalProfit;
                            }
                          }
                          mysqli_close($conn);
                          ?>
                        </h4>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-sm-6 col-md-3">
              <div class="card card-stats card-round">
                <div class="card-body">
                  <div class="row align-items-center">
                    <div class="col-icon">
                      <div class="icon-big text-center icon-success bubble-shadow-small">
                        <i class="fas fa-luggage-cart"></i>
                      </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                      <div class="numbers">
                        <p class="card-category">Sales (Today)</p>
                        <h4 class="card-title">
                          <?php
                          $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
                          $sql = "select COALESCE(SUM(profit),'0.00') AS 'total' FROM totalsale WHERE DATE(purchaseTime) = CURDATE()
                                    AND YEAR(purchaseTime) = YEAR(CURDATE()) and clientID = '$idd'";
                          $result = mysqli_query($conn, $sql);

                          if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                              $total = number_format($row["total"], 2, '.', ',');
                              echo $total;
                            }
                          }
                          mysqli_close($conn);
                          ?>
                        </h4>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="container" style="display: flex; justify-content:space-between">



            <div class="col-md-12" style="max-height: 100%; max-width: 100%; margin-left: 3px; position: relative;">
              <div class="card card-round" style="max-height: 100%; max-width: 100%; overflow-y: auto;">
                <div class="card-header">
                  <div class="d-flex justify-content-between align-items-center">
                    <div class="card-title">Sales History</div>
                   <div class="card-tools" style="display: flex; gap: 2vw">
                    <button type="button" id="editButton" class="btn btn-success" onclick="printSales()">
                        Print
                      </button>
                      <input type="date" id="specDate">
                    </div>
                  </div>
                </div>
                <div class="card-body p-0">
                  <div class="table-responsive">
                    <!-- Projects table -->
                    <table id="historyTable" class="table align-items-center mb-0" style="text-align:center">
                      <thead class="thead-light">
                        <tr>
                          <th scope="col">Customer Name</th>
                          <th scope="col" class="text-end">Date & Time</th>
                          <th scope="col" class="text-end">Transaction</th>
                          <th scope="col" class="text-end">Action</th>
                        </tr>
                      </thead>
                      <tbody>

                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>


          </div>
        </div>


      </div>
    </div>


  </div>



  <div class="modal fade" id="customerModal" tabindex="-1" role="dialog" aria-labelledby="customerModalLabel" aria-hidden="true">
    <div class="modal-dialog" style="max-width: 90%;" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="customerModalLabel">Change Item</h5>
          <button type="button" class="close" id="customerClose" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6">
              <div class="card" style="height: 90%;">
                <div class="card-header">
                  <div class="card-title">Customer Information</div>
                </div>
                <div class="card-body" style="margin-top: 20px;">
                  <div class="col-md-12">
                    <label for="returnName">
                      <h4>Customer Name:</h4>
                    </label>
                    <input id="returnName" name="returnName" type="text" style="margin-left: 1%; border: none; width: 25%; margin-bottom: 2%;" readonly />
                  </div>
                  <div class="col-md-12">
                    <label for="returnDate">
                      <h4>Purchase Time:</h4>
                    </label>
                    <input id="returnDate" name="returnDate" type="text" style="margin-left: 1%; border: none; width: 25%; margin-bottom: 2%;" readonly />
                  </div>
                  <div class="col-md-12">
                    <label for="returnDate">
                      <h4>Total Price Returned:</h4>
                    </label>
                    <input id="totalPriceReturned" name="totalPriceReturned" type="text" style="margin-left: 1%;font-size:1vw; border: none; width: 25%; margin-bottom: 2%;" readonly />
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-6 ">
              <div class="card" style="max-height: 20vw; overflow-y:scroll">
                <div class="card-header">
                  <div class="card-title">Returned Items</div>
                </div>
                <div class="card-body">
                  <div class="table-responsive" style="max-height: 25vw; height: 25vw;">
                    <table id="returnedItemsTable" class="table mt-3">
                      <thead>
                        <tr>
                          <th scope="col">ID</th>
                          <th scope="col">Item</th>
                          <th scope="col">Category</th>
                          <th scope="col">Qty</th>
                        </tr>
                      </thead>
                      <tbody>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-11" style="margin-left: 60px;">
              <div class="card">
                <div class="card-header">
                  <div class="card-title">Purchases</div>
                </div>
                <div class="card-body">

                  <table id="purchasesMade" class="table mt-3">
                    <thead>
                      <tr>
                        <th scope="col">Product ID</th>
                        <th scope="col">Product Name</th>
                        <th scope="col">Category</th>
                        <th scope="col">Qty</th>
                        <th scope="col">Total Sale</th>
                        <th scope="col">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal" id="customerExit">Close</button>
          <button type="button" class="btn btn-primary" data-dismiss="modal" id="changeItem">Change Item</button>
        </div>
      </div>
    </div>
  </div>

  <input type="hidden" name="proceedC" id="proceedC" value="">

  <div class="modal fade" id="posModal" tabindex="-1" role="dialog" aria-labelledby="posModalLabel" aria-hidden="true">
    <div class="modal-dialog" style="max-width: 90%;" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="posModalLabel">Change Item</h5>
          <button type="button" id="posClose" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6 ">
              <div class="card" style="max-height: 20vw; overflow-y:scroll">
                <div class="card-header">
                  <div class="card-title">Returned Items</div>
                  <div class="col-md-12">
                    <label for="returnDate">
                      <h4>Total Budget:</h4>
                    </label>
                    <input id="totalBudget" name="totalBudget" type="text" style="margin-left: 1%; border: none; font-size:1vw; width: 25%; margin-bottom: 2%;" readonly />
                  </div>
                </div>
                <div class="card-body">
                <div class="table-responsive" style="max-height: 25vw; height: 25vw;">
                  <table id="posReturnedItems" class="table mt-3">
                    <thead>
                      <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Name</th>
                        <th scope="col">Category</th>
                        <th scope="col">Qty</th>
                      </tr>
                    </thead>
                    <tbody>
                    </tbody>
                  </table>
                </div>
                </div>
              </div>
            </div>
            <div class="col-md-6 ">
              <div class="card" style="max-height: 20vw; overflow-y:scroll">
                <div class="card-header">
                  <div class="card-title">Cart</div>
                  <div class="col-md-12">
                    <label for="returnDate">
                      <h4>Total Price:</h4>
                    </label>
                    <input id="totalPricePos" name="totalPricePos" type="text" style="margin-left: 1%; border: none; font-size:1vw; width: 25%; margin-bottom: 2%;" readonly />
                  </div>
                </div>
                <div class="card-body">
                <div class="table-responsive" style="max-height: 25vw; height: 25vw;">
                  <table id="posTable" class="table mt-3">
                    <thead>
                      <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Name</th>
                        <th scope="col">Qty</th>
                        <th scope="col">Total</th>
                      </tr>
                    </thead>
                    <tbody>
                    </tbody>
                  </table>
                </div>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-11" style=" width:50%">
              <div class="card" style="max-height: 20vw; overflow-y:scroll">
                <div class="card-header">
                  <div class="card-title">Catalog</div>
                </div>
                <div class="card-body">

                  <table id="pos-row" class="table mt-3">
                    <thead>
                      <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Item</th>
                        <th scope="col">Category</th>
                        <th scope="col">Price</th>
                        <th scope="col">Stock</th>
                        <th scope="col">Qty</th>
                        <th scope="col">Act</th>
                      </tr>
                    </thead>
                    <tbody>


                    </tbody>
                  </table>
                </div>
              </div>
            </div>
            <div class="col-md-11" style="width:50%">
              <div class="card" style="max-height: 20vw; overflow-y:scroll">
                <div class="card-header">
                  <div class="card-title">Details</div>
                </div>
                <div class="card-body">
                  <input type="hidden" id="posDeetsCusID" name="posDeetsCusID">
                  <div class="col-md-12">
                    <label for="posDeetsCusName">Customer Name:</label>
                    <input id="posDeetsCusName" name="posDeetsCusName" type="text" style="margin-left: 1%; border: none; width: 25%; margin-bottom: 2%;" readonly />
                  </div>
                  <div class="col-md-12">
                    <label for="posDeetsTotPrice">Total Price:</label>
                    <input id="posDeetsTotPrice" name="posDeetsTotPrice" type="text" value="0" style="margin-left: 1%; border: none; width: 25%; margin-bottom: 2%;" readonly />
                  </div>
                  <div class="col-md-12">
                    <label for="posDeetsBudget">Budget:</label>
                    <input id="posDeetsBudget" name="posDeetsBudget" type="text" style="margin-left: 1%; border: none; width: 25%; margin-bottom: 2%;" readonly />
                  </div>
                  <div class="col-md-12">
                    <label for="posDeetsRemaining">Remaining Payment:</label>
                    <input id="posDeetsRemaining" name="posDeetsRemaining" type="number" value="0" style="margin-left: 1%; border: none; width: 25%; margin-bottom: 2%;" readonly />
                  </div>
                  <div class="col-md-12">
                    <label for="posDeetsPayment">Payment:</label>
                    <input id="posDeetsPayment" name="posDeetsPayment" type="number" oninput="changeChange(event)" style="margin-left: 1%; width: 25%; margin-bottom: 2%;" />
                  </div>
                  <div class="col-md-12">
                    <label for="posDeetsChange">Change:</label>
                    <input id="posDeetsChange" name="posDeetsChange" type="number" value="0" style="margin-left: 1%; border: none; width: 25%; margin-bottom: 2%;" readonly />
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal" id="posExit">Close</button>
          <button type="button" class="btn btn-primary" onclick="checkOut()">Finish</button>
        </div>
      </div>
    </div>
  </div>

  </div>
  <!--   Core JS Files   -->
  <script src="../assets/js/core/jquery-3.7.1.min.js"></script>
  <script src="../assets/js/core/popper.min.js"></script>
  <script src="../assets/js/core/bootstrap.min.js"></script>

  <!-- jQuery Scrollbar -->
  <script src="../assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>

  <!-- Chart JS -->
  <script src="../assets/js/plugin/chart.js/chart.min.js"></script>

  <!-- jQuery Sparkline -->
  <script src="../assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>

  <!-- Chart Circle -->
  <script src="../assets/js/plugin/chart-circle/circles.min.js"></script>

  <!-- Datatables -->
  <script src="../assets/js/plugin/datatables/datatables.min.js"></script>

  <!-- Bootstrap Notify -->
  <script src="../assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <!-- jQuery Vector Maps -->
  <script src="../assets/js/plugin/jsvectormap/jsvectormap.min.js"></script>
  <script src="../assets/js/plugin/jsvectormap/world.js"></script>

  <!-- Sweet Alert -->
  <script src="../assets/js/plugin/sweetalert/sweetalert.min.js"></script>

  <!-- Kaiadmin JS -->
  <script src="../assets/js/kaiadmin.min.js"></script>
  <script src="js/changeItem.js">

  </script>
</body>

</html>