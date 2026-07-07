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
            <li class="nav-item">
              <a href="sales.php">
                <i class="fas fa-chart-bar"></i>
                <p>Sales</p>

              </a>

            </li>
            <li class="nav-item active">
                <a href="pos.php">
                  <i class="fas fa-check-square"></i>
                  <p>POS</p>
                
                </a>
                
              </li>
              <li class="nav-item ">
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
              <h2></h2>

              <span class="profile-username">
                <span class="op-7">Hi,</span>
                <span class="fw-bold"><?php echo $_SESSION['cashierName']; ?></span>
              </span>

            </ul>
          </div>
        </nav>
        <!-- End Navbar -->
      </div>

      <div class="container">
        <div class="page-inner">
          <div class="row">
            <!-- Inventory Table Start -->
            <div class="col-md-7">
              <div class="card">

                <div class="card-body" style="overflow: scroll;">
                  <!-- Category Filter Dropdown -->
                  <div class="mb-3">
                    <label for="categoryFilter" class="form-label">Filter by Category:</label>
                    <select id="categoryFilter" class="form-select" style="width: 30%;">
                      <option value="">All</option>
                    </select>
                  </div>

                  <div class="table-responsive">
                    <table id="add-row" class="display table table-striped table-hover">
                      <thead>
                        <tr>
                          <th>ID</th>
                          <th>Item</th>
                          <th>Category</th>
                          <th>Stock</th>
                          <th>Price</th>
                          <th>QTY</th>
                          <th>Act</th>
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
            <div class="col-md-5">
              <div class="card">
              <div class="card-header">
                  <div class="d-flex align-items-center" style="display: flex; justify-content:space-between">
                    <h4 class="card-title">Cart</h4>
                    <button title="" class="btn btn-danger btn-sm"  type="button" onclick = "removeAll()">Remove All</button>
                  </div>
                </div>
                <div class="card-body" style="overflow: scroll;">

                  <div class="table-responsive"  style="max-height: 27vw; height: 27vw;">
                    <table id="cart-row" class="display table table-striped table-hover">
                      <thead>
                        <tr>
                          <th>ID</th>
                          <th>Name</th>
                          <th>qty</th>
                          <th>Price</th>
                          <th>Act</th>
                        </tr>
                      </thead>

                      <tbody id="inventoryTable">

                      </tbody>
                    </table>
                  </div>
                  <div class="card-footer">
                  <div class=" align-items-center" >
                    <div style="display: flex;">
                      <div>
                      <div style="display: flex; gap:10px">
                        <h5>Customer Name: </h5>
                        <input type="text" id="cusName" style="height: 1.5vw;border-radius:7px;width: 7vw;">
                      </div>
                      <div style="display: flex; gap:10px">
                        <h5>Total:&nbsp;₱</h5>
                        <input type="text" id="total" style="height: 1.5vw; border:none; font-size:1vw" readonly value="0.00">
                      </div>
                      </div>
                      <div>
                      <div style="display: flex; gap:10px">
                        <h5>Payment:&nbsp;₱</h5>
                        <input type="number" oninput="validatePay(event)" id="payment" style="height: 1.5vw; width: 5vw; border-radius:7px; font-size:1vw">
                      </div>
                      <div class=" align-items-center" style="display: flex; justify-content:space-between">
                      <div style="display: flex; gap:10px">
                        <h5>Change:&nbsp;₱</h5>
                        <input type="text" id="change" style="height: 1.5vw;width: 5vw; border:none; font-size:1vw" readonly value="0.00">
                      </div>
                      </div>
                    </div>
                    </div>
                    <button title="" class="btn btn-success btn-sm" style="height: 2vw; font-size:0.7vw; border:1vw" type="button" onclick = "confirmpos()">Finish Purchase</button>
                  </div>
                </div>
                </div>
              </div>
            </div>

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
  <script src="js/pos.js">

  </script>
</body>

</html>