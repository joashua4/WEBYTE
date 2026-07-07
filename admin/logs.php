<?php
include "../database.php";
session_start();
if (!isset($_SESSION["adminLog"])) {
  header("Location: ../index.php");
}
$idd = $_SESSION["adminLog"];
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <title>Logs</title>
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
              <a href="products.php">
                <i class="fas fa-tag"></i>
                <p>Products</p>

              </a>

            </li>

            <li class="nav-item ">
              <a href="inventory.php">
                <i class="fas fa-th-list"></i>
                <p>Inventory</p>

              </a>

            </li>
            <li class="nav-item">
              <a href="sales.php">
                <i class="fas fa-chart-bar"></i>
                <p>Sales</p>

              </a>

            </li>
            <li class="nav-item ">
              <a href="requests.php">
                <i class="fas fa-paper-plane"></i>
                <p>Requests</p>

              </a>

            </li>
            <li class="nav-item ">
              <a href="accounts.php">
                <i class="fas fa-address-book"></i>
                <p>Accounts</p>

              </a>

            </li>



            <li class="nav-item active">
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
                <span class="fw-bold">Admin!</span>
              </span>
              </a>

            </ul>
          </div>
        </nav>
        <!-- End Navbar -->
      </div>

      <div class="container">
        <div class="page-inner">
          <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
            <div>
              <h3 class="fw-bold mb-3">Logs</h3>
              <h6 class="op-7 mb-2">PcByte -- Tagum Branch</h6>
            </div>
          </div>

          <!-- Logs Table Start -->
          <div class="col-md-12">
            <div class="card">
              <div style="display: flex; justify-content:space-between; align-items:center;">
                <div class="card-header" style="display: flex; gap: 2vw;">
                  <div class="d-flex align-items-center">
                    <h4 class="card-title">Log History</h4>
                  </div>
                  <div style="display: flex; width: 15vw;">
                    <label for="userFilter" class="form-label">Filter by User:</label>
                    <select id="userFilter" class="form-select">
                      <option value="">All</option>
                      <option value="0">Admin</option>
                    </select>

                  </div>
                </div>
                <div style="margin-right: 10px; display:flex; gap: 2vw">
                  <div style="width: 15vw;">
                    <label for="specDate" class="form-label">Date:</label>
                    <input type="date" id="specDate" class="form-control">
                  </div>

                  <button class="btn btn-success ms-auto" type="button" onclick="printLogs()">
                    Print
                  </button>
                </div>
              </div>

              <div class="card-body" style="overflow: scroll;">
                <div class="table-responsive">
                  <table id="log-row" class="display table table-striped table-hover">
                    <thead>
                      <tr>
                        <th>Account Name</th>
                        <th>Time</th>
                        <th>Action</th>

                      </tr>
                    </thead>
                    <tbody>


                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
          <!-- Logs Table End -->
          <!-- Returns Table Start -->
          <div class="col-md-12">
            <div class="card">
              <div class="card-header" style="display: flex; gap: 2vw;">
                <div class="d-flex align-items-center">
                  <h4 class="card-title">Area History</h4>
                </div>
                <div style="display: flex; width: 15vw;">
                  <label for="dateFilter" class="form-label">Filter by Date:</label>
                  <input type="date" id="dateFilter" class="form-control">

                </div>
              </div>
              <div class="card-body" style="overflow: scroll;">
                <div class="table-responsive">
                  <table id="area-row" class="display table table-striped table-hover">
                    <thead>
                      <tr>
                        <th>Client ID</th>
                        <th>Client Name</th>
                        <th>Employee Name</th>
                        <th>Time Dispatched</th>
                        <th>Status</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>


                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>

          <!-- Returns Table Start -->
          <div class="col-md-12">
            <div class="card">
              <div class="card-header">
                <div class="d-flex align-items-center">
                  <h4 class="card-title">Stock Requests History</h4>
                </div>
              </div>

              <div class="card-body" style="overflow: scroll;">
                <div class="table-responsive">
                  <table id="request-row" class="display table table-striped table-hover">
                    <thead>
                      <tr>
                        <th>Request ID</th>
                        <th>Requester Name</th>
                        <th>Giver Name</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Action</th>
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

    <div class="modal fade" id="requestModal" tabindex="-1" role="dialog" aria-labelledby="customerModalLabel" aria-hidden="true">
      <div class="modal-dialog" style="max-width: 90%;" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="customerModalLabel">Request</h5>
            <button type="button" id="requestExit" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-md-11" style="margin-left: 60px;">
                <div class="card">
                  <div class="card-header">
                    <div class="card-title">Request</div>
                  </div>
                  <div class="card-body">

                    <table id="VSentDetailsTable" class="table mt-3">
                      <thead>
                        <tr>
                          <th scope="col">Product ID</th>
                          <th scope="col">Product Name</th>
                          <th scope="col">Category</th>
                          <th scope="col">Qty</th>
                        </tr>
                      </thead>
                      <tbody>
                      </tbody>
                    </table>
                  </div>
                  <div class="card-footer">
                    <div class="col-md-12">
                      <label for="VsentID">
                        <h5>Request ID:</h5>
                      </label>
                      <input id="VsentID" name="VsentID" type="text" style="margin-left: 1%; border: none; width: 25%; margin-bottom: 2%;" readonly />
                    </div>
                    <div class="col-md-12">
                      <label for="VsentName">
                        <h5>Giver Name:</h5>
                      </label>
                      <input id="VsentName" name="VsentName" type="text" style="margin-left: 1%; border: none; width: 25%; margin-bottom: 2%;" readonly />
                    </div>
                    <div class="col-md-12">
                      <label for="VsentTime">
                        <h5>Request Time:</h5>
                      </label>
                      <input id="VsentTime" name="VsentTime" type="text" style="margin-left: 1%; border: none; width: 25%; margin-bottom: 2%;" readonly />
                    </div>
                    <div class="col-md-12">
                      <label for="VsentStatus">
                        <h5>Status:</h5>
                      </label>
                      <input id="VsentStatus" name="VsentStatus" type="text" style="margin-left: 1%; border: none; width: 25%; margin-bottom: 2%;" readonly />
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="modal-footer">

            <button type="button" class="btn btn-secondary" id="requestCancel" data-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>

    <div class="modal fade" id="updateRowModal" tabindex="-1" role="dialog" aria-labelledby="customerModalLabel" aria-hidden="true">
      <div class="modal-dialog" style="max-width: 90%;" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="customerModalLabel">Area</h5>
            <button type="button" id="areaExit" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-md-11" style="margin-left: 60px;">
                <div class="card">
                  <div class="card-header">
                    <div class="card-title">Area</div>
                  </div>
                  <div class="card-body">

                    <table id="areaDetailsTable" class="table mt-3">
                      <thead>
                        <tr>
                          <th scope="col">Product ID</th>
                          <th scope="col">Product Name</th>
                          <th scope="col">Category</th>
                          <th scope="col">Qty</th>
                          <th scope="col">QTY Returned</th>
                        </tr>
                      </thead>
                      <tbody>
                      </tbody>
                    </table>
                  </div>
                  <div class="card-footer">
                    <div class="col-md-12">
                      <label for="areaID">
                        <h5>Area ID:</h5>
                      </label>
                      <input id="areaID" name="areaID" type="text" style="margin-left: 1%; border: none; width: 25%; margin-bottom: 2%;" readonly />
                    </div>
                    <div class="col-md-12">
                      <label for="areaName">
                        <h5>Employee Name:</h5>
                      </label>
                      <input id="areaName" name="areaName" type="text" style="margin-left: 1%; border: none; width: 25%; margin-bottom: 2%;" readonly />
                    </div>
                    <div class="col-md-12">
                      <label for="areaTime">
                        <h5>Dispatch Time:</h5>
                      </label>
                      <input id="areaTime" name="areaTime" type="text" style="margin-left: 1%; border: none; width: 25%; margin-bottom: 2%;" readonly />
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" id="areaCancel" data-dismiss="modal">Close</button>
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

  <!-- jQuery Vector Maps -->
  <script src="../assets/js/plugin/jsvectormap/jsvectormap.min.js"></script>
  <script src="../assets/js/plugin/jsvectormap/world.js"></script>

  <!-- Sweet Alert -->
  <script src="../assets/js/plugin/sweetalert/sweetalert.min.js"></script>

  <!-- Kaiadmin JS -->
  <script src="../assets/js/kaiadmin.min.js"></script>

  <script src="js/logs.js">

  </script>
</body>

</html>