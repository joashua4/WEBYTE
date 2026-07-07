<?php include "../database.php";
session_start();
if (!isset($_SESSION["stockmanID"])) {
  header("Location: ../index.php");
}
$idd = $_SESSION["stockmanID"];
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <title>Inventory</title>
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
  <script src="
https://cdn.jsdelivr.net/npm/sweetalert2@11.12.0/dist/sweetalert2.all.min.js
"></script>
  <link href="
https://cdn.jsdelivr.net/npm/sweetalert2@11.12.0/dist/sweetalert2.min.css
" rel="stylesheet">
  <script>
    if (window.history.replaceState) {
      window.history.replaceState(null, null, window.location.href);
    }
  </script>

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
            <li class="nav-item ">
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
              <a href="products.php">
                <i class="fas fa-tag"></i>
                <p>Products</p>

              </a>

            </li>

            <li class="nav-item active">
              <a href="inventory.php">
                <i class="fas fa-th-list"></i>
                <p>Inventory</p>

              </a>

            </li>
            <li class="nav-item">
              <a href="editStock.php">
                <i class="fas fa-minus"></i>
                <p>Remove Stocks</p>

              </a>

            </li>
            <li class="nav-item">
              <a href="requests.php">
                <i class="fas fa-plus"></i>
                <p>Request Stocks</p>

              </a>

            </li>
            <li class="nav-item">
              <a href="sales.php">
                <i class="fas fa-chart-bar"></i>
                <p>Sales</p>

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
                <span class="fw-bold"><?php echo $_SESSION['stockmanName']; ?>!</span>
              </span>
              </a>

            </ul>
          </div>
        </nav>
        <!-- End Navbar -->
      </div>

      <div class="container">
        <div class="page-inner">
          <div class="row">
            <!-- Inventory Table Start -->
            <div class="col-md-12">
              <div class="card">

                <div class="card-body" style="overflow: scroll;">
                  <!-- Category Filter Dropdown -->
                  <div class="mb-3" style="display:flex; justify-content:space-between">
                    <div style="width: 20vw;">
                      <label for="categoryFilter" class="form-label">Filter by Category:</label>
                      <select id="categoryFilter" class="form-select">
                        <option value="">All</option>
                      </select>
                    </div>
                    <div style="display: flex;">
                      <button type="button" id="editButton" class="btn btn-info" onclick="printInventory(true)" style="height: 5vh; margin-right:5px">
                        Print Onhand Stocks
                      </button>
                      <button type="button" id="editButton" class="btn btn-info" onclick="printInventory(false)" style="height: 5vh;">
                        Print
                      </button>
                    </div>

                  </div>
                  <!-- Return Modal -->
                  <div class="modal fade" id="returnRowModal" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                      <div class="modal-content">
                        <div class="modal-header border-0">
                          <h5 class="modal-title">
                            <span class="fw-mediumbold"> Edit Item </span>
                          </h5>
                          <button type="button" class="close" id="returnexit" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                          </button>
                        </div>
                        <div class="modal-body">
                          <p class="small">
                            Edit Items
                          </p>
                          <form action="inventory.php" method="post" id="returnStockForm">
                            <div class="row">
                              <div class="col-sm-12">
                                <label style="font-weight: bold;">Product ID:</label>
                                <input id="returnID" name="returnID" type="text" style="margin-left: 1%; border: none; margin-bottom: 2%;" readonly />
                              </div>

                              <div class="col-sm-12">
                                <label style="font-weight: bold;">Product Name:</label>
                                <input id="returnName" name="returnName" type="text" style="margin-left: 1%; border: none; margin-bottom: 2%;" readonly />
                              </div>

                              <div class="col-sm-12">
                                <label style="font-weight: bold;">Category:</label>
                                <input id="returnCat" name="returnCat" name="returnCat" type="text" style="margin-left: 1%; border: none; margin-bottom: 2%;" readonly />
                              </div>

                              <div class="col-sm-12">
                                <label style="font-weight: bold;">Stock:</label>
                                <input id="returnStock" name="returnStock" type="number" style="margin-left: 1%; border: none; margin-bottom: 2%;" readonly />

                                <label style="font-weight: bold;">Qty:</label>
                                <input id="returnAmount" name="returnAmount" type="number" style="margin-left: 1%; width: 20%; margin-bottom: 2%;" />
                              </div>
                            </div>
                          </form>
                        </div>
                        <div class="modal-footer border-0">
                          <button type="button" id="returnButton" class="btn btn-success" onclick="returnCheck()">
                            Return
                          </button>
                          <button type="button" id="returncancel" class="btn btn-danger">
                            Cancel
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="table-responsive">
                    <table id="add-row" class="display table table-striped table-hover">
                      <thead>
                        <tr>
                          <th>ID</th>
                          <th>Name</th>
                          <th>Category</th>
                          <th>Supplier</th>
                          <th>Stock</th>
                          <th>Retail</th>
                          <th>Price</th>
                          <th>Action</th>
                        </tr>
                      </thead>

                      <tbody id="inventoryTable">


                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
            <!-- Inventory Table End -->


          </div>
        </div>
      </div>


    </div>

  </div>
  <!--   Core JS Files   -->
  <script src="../assets/js/core/jquery-3.7.1.min.js"></script>
  <script src="../assets/js/core/popper.min.js"></script>
  <script src="../assets/js/core/bootstrap.min.js"></script>

  <!-- Sweet Alert -->
  <script src="../assets/js/plugin/sweetalert/sweetalert.min.js"></script>

  <!-- jQuery Scrollbar -->
  <script src="../assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>
  <!-- Datatables -->
  <script src="../assets/js/plugin/datatables/datatables.min.js"></script>
  <!-- Kaiadmin JS -->
  <script src="../assets/js/kaiadmin.min.js"></script>
  <script src="js/inventory.js">

  </script>
</body>

</html>

<?php

if (isset($_POST['returnID'])) {
  $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
  $prodID = $_POST['returnID'];
  $qty = $_POST['returnAmount'];
  $cliID = $_SESSION['stockmanID'];
  $sql = "INSERT into returnitem (productID, quantity, qtyDelivered, clientID, timeReturned, status) values ('$prodID','$qty', '0','$cliID',NOW() + INTERVAL 8 HOUR, 'Returned')";
  mysqli_query($conn, $sql);
  $check = "select stocks from stock where clientID = '$cliID' AND productID = '$prodID'";
  $oldStock = 0;
  $result = mysqli_query($conn, $check);
  if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
      $oldStock = $row['stocks'];
    }
  }
  mysqli_query($conn, "INSERT into logs values ('Returned Item to Supplier: $qty x of Item ID: $prodID','supplier','$idd',NOW() + INTERVAL 8 HOUR)");
  $newStock = $oldStock - $qty;
  $insert = "UPDATE stock set stocks = '$newStock' where clientID = '$cliID' AND productID = '$prodID' ";

  mysqli_query($conn, $insert);
  mysqli_close($conn);
  echo "<script>window.location.href='inventory.php'</script>";
}
?>