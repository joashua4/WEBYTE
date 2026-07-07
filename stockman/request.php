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
  <title>Requests</title>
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
  <style>
    table.dataTable tbody tr.status-pending td {
      background-color: #fbffd1 !important;
    }

    table.dataTable tbody tr.status-approved td {
      background-color: #b0d4dc !important;
      color: black !important;
      /* To ensure text is readable */
    }

    table.dataTable tbody tr.status-delivered td {
      background-color: #d1ffdc !important;
      color: black !important;
      /* To ensure text is readable */
    }

    table.dataTable tbody tr.status-denied td {
      background-color: #ffd1d1 !important;
      color: black !important;
      /* To ensure text is readable */
    }
  </style>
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

            <li class="nav-item">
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
            <li class="nav-item ">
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


            <!-- Request Table Start -->
            <div class="col-md-12">
              <div class="card">
                <div class="card-header">
                  <div class="d-flex align-items-center">
                    <h4 class="card-title">Requests Received</h4>
                  </div>
                </div>

                <div class="card-body" style="overflow: scroll;">
                  <!-- Deny Modal -->
                  <form action="request.php" method="post" id="denyForm">
                    <input type="hidden" id="denyRequestID" name="denyRequestID">
                  </form>
                  <div class="table-responsive">
                    <table id="received-row" class="display table table-striped table-hover">
                      <thead>
                        <tr>
                          <th>Request ID</th>
                          <th>Request From</th>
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
            <!-- Request Table End -->

            <!-- Request Table Start -->
            <div class="col-md-12">
              <div class="card">
                <div class="card-header">
                  <div class="d-flex align-items-center">
                    <h4 class="card-title">Requests Sent</h4>
                  </div>
                </div>

                <div class="card-body" style="overflow: scroll;">
                  <!-- Deny Modal -->
                  <form action="request.php" method="post" id="denyForm">
                    <input type="hidden" id="denyRequestID" name="denyRequestID">
                  </form>
                  <div class="table-responsive">
                    <table id="sent-row" class="display table table-striped table-hover">
                      <thead>
                        <tr>
                          <th>Request ID</th>
                          <th>Requested To</th>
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
            <!-- Request Table End -->

            <!-- Returns Table Start -->
            <div class="col-md-12">
              <div class="card">
                <div class="card-header">
                  <div class="d-flex align-items-center">
                    <h4 class="card-title">Returned Items</h4>
                  </div>
                </div>

                <div class="card-body" style="overflow: scroll;">

                  <!-- Update Modal -->
                  <div class="modal fade" id="updateRowModal" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                      <div class="modal-content">
                        <div class="modal-header border-0">
                          <h5 class="modal-title">
                            <span class="fw-mediumbold"> Update Return </span>
                          </h5>
                          <button type="button" class="close" id="updateexit" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                          </button>
                        </div>
                        <div class="modal-body">
                          <p class="small">
                            Update Stock Return.
                          </p>
                          <form action="request.php" method="post" id="returnForm">
                            <input type="hidden" id="returnID" name="returnID">
                            <div class="row">
                              <div class="col-sm-12">
                                <label style="font-weight: bold;">Product ID:</label>
                                <input id="returnProdID" name="returnProdID" type="text" style="margin-left: 1%; border: none; margin-bottom: 2%; width: 30%;" readonly />
                              </div>

                              <div class="col-sm-12">
                                <label style="font-weight: bold;">Product Name:</label>
                                <input id="returnName" name="returnName" type="text" style="margin-left: 1%; border: none; margin-bottom: 2%; width: 20%;" readonly />
                              </div>

                              <div class="col-sm-12">
                                <label style="font-weight: bold;">Category:</label>
                                <input id="returnCat" name="returnCat" type="text" style="margin-left: 1%; border: none; margin-bottom: 2%; width: 30%;" readonly />
                              </div>

                              <div class="col-sm-12">
                                <label style="font-weight: bold;">Quantity:</label>
                                <input id="returnQty" name="returnQty" type="text" style="margin-left: 1%; border: none; margin-bottom: 2%; width: 20%;" readonly />
                              </div>
                              <div class="col-sm-12">
                                <label style="font-weight: bold;">Time Returned:</label>
                                <input id="returnTime" name="returnTime" type="text" style="margin-left: 1%; border: none; margin-bottom: 2%; width: 50%;" readonly />
                              </div>
                              <div class="col-sm-12">
                                <label style="font-weight: bold;">Quantity Delivered:</label>
                                <input id="returnDelivered" name="returnDelivered" oninput="validateInput(event)" type="number" style="margin-left: 1%; margin-bottom: 2%; width: 20%;" />
                              </div>
                            </div>
                          </form>
                        </div>
                        <div class="modal-footer border-0">
                          <button type="button" id="updateButton" class="btn btn-primary" onclick="deliverItem()">
                            Set to Delivered
                          </button>
                          <button type="button" id="updatecancel" class="btn btn-danger">
                            Cancel
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="table-responsive">
                    <table id="return-row" class="display table table-striped table-hover">
                      <thead>
                        <tr>
                          <th>Product ID</th>
                          <th>Product Name</th>
                          <th>Supplier</th>
                          <th>Returned Qty.</th>
                          <th>Received Qty.</th>
                          <th>Time Returned</th>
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
            <!-- Returns Table End -->



            <!-- Remove Table Start -->
            <div class="col-md-12">
              <div class="card">
                <div class="card-header">
                  <div class="d-flex align-items-center">
                    <h4 class="card-title">Removed Items</h4>
                  </div>
                </div>

                <div class="card-body" style="overflow: scroll;">
                  <div class="table-responsive">
                    <table id="removed-row" class="display table table-striped table-hover">
                      <thead>
                        <tr>
                          <th>Request ID</th>
                          <th>Time</th>
                          <th>Status</th>
                          <th>Note</th>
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


    </div>

  </div>

  <div class="modal fade" id="viewReceivedModal" tabindex="-1" role="dialog" aria-labelledby="customerModalLabel" aria-hidden="true">
    <div class="modal-dialog" style="max-width: 90%;" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="customerModalLabel">Request</h5>
          <button type="button" id="recViewExit" class="close" data-dismiss="modal" aria-label="Close">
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

                  <table id="VrequestDetailsTable" class="table mt-3">
                    <thead>
                      <tr>
                        <th scope="col">Product ID</th>
                        <th scope="col">Product Name</th>
                        <th scope="col">Category</th>
                        <th scope="col">Qty Requested</th>
                        <th scope="col">QTY Given</th>
                      </tr>
                    </thead>
                    <tbody>
                    </tbody>
                  </table>
                </div>
                <div class="card-footer">
                  <div class="col-md-12">
                    <label for="VrecID">
                      <h5>Request ID:</h5>
                    </label>
                    <input id="VrecID" name="recID" type="text" style="margin-left: 1%; border: none; width: 25%; margin-bottom: 2%;" readonly />
                  </div>
                  <div class="col-md-12">
                    <label for="VrecName">
                      <h5>Requester Name:</h5>
                    </label>
                    <input id="VrecName" name="recName" type="text" style="margin-left: 1%; border: none; width: 25%; margin-bottom: 2%;" readonly />
                  </div>
                  <div class="col-md-12">
                    <label for="VrecTime">
                      <h5>Request Time:</h5>
                    </label>
                    <input id="VrecTime" name="recTime" type="text" style="margin-left: 1%; border: none; width: 25%; margin-bottom: 2%;" readonly />
                  </div>
                  <div class="col-md-12">
                    <label for="VrecStatus">
                      <h5>Status:</h5>
                    </label>
                    <input id="VrecStatus" name="VrecStatus" type="text" style="margin-left: 1%; border: none; width: 25%; margin-bottom: 2%;" readonly />
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" id="recViewCancel" data-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary" onclick="printRequest()">Print</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="viewSentModal" tabindex="-1" role="dialog" aria-labelledby="customerModalLabel" aria-hidden="true">
    <div class="modal-dialog" style="max-width: 90%;" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="customerModalLabel">Request</h5>
          <button type="button" id="sentViewExit" class="close" data-dismiss="modal" aria-label="Close">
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

          <button type="button" class="btn btn-secondary" id="sentViewCancel" data-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary" onclick="printSent()">Print</button>
        </div>
      </div>
    </div>
  </div>


  <div class="modal fade" id="receivedModal" tabindex="-1" role="dialog" aria-labelledby="posModalLabel" aria-hidden="true">
    <div class="modal-dialog" style="max-width: 90%;" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="posModalLabel">Request Details</h5>
          <button type="button" id="requestExit" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6 ">
              <div class="card" style="max-height: 20vw; overflow-y:scroll">
                <div class="card-header">
                  <div class="card-title">Requested Items</div>
                </div>
                <div class="card-body">
                  <div class="table-responsive" style="max-height: 25vw; height: 25vw;">
                    <table id="requestDetailsTable" class="table mt-3">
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
                  <div class="card-title">Given Items</div>
                </div>
                <div class="card-body">
                  <div class="table-responsive" style="max-height: 25vw; height: 25vw;">
                    <table id="requestGivenTable" class="table mt-3">
                      <thead>
                        <tr>
                          <th scope="col">ID</th>
                          <th scope="col">Name</th>
                          <th scope="col">Category</th>
                          <th scope="col">Qty</th>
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
          <div class="col-md-12">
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

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" id="requestCancel" data-dismiss="modal">Close</button>
          <button type="button" class="btn btn-danger" data-dismiss="modal" onclick="deny()">Deny</button>
          <button type="button" class="btn btn-primary" data-dismiss="modal" onclick="approveRec()">Give</button>
        </div>
      </div>
    </div>
  </div>
  <input id="recID" name="recID" type="hidden" style="margin-left: 1%; border: none; width: 25%; margin-bottom: 2%;" readonly />


  <div class="modal fade" id="sentModal" tabindex="-1" role="dialog" aria-labelledby="customerModalLabel" aria-hidden="true">
    <div class="modal-dialog" style="max-width: 90%;" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="customerModalLabel">Request</h5>
          <button type="button" id="sentExit" class="close" data-dismiss="modal" aria-label="Close">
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

                  <table id="sentDetailsTable" class="table mt-3">
                    <thead>
                      <tr>
                        <th scope="col">Product ID</th>
                        <th scope="col">Product Name</th>
                        <th scope="col">Category</th>
                        <th scope="col">Qty Requested</th>
                        <th scope="col">Qty Given</th>
                      </tr>
                    </thead>
                    <tbody>
                    </tbody>
                  </table>
                </div>
                <div class="card-footer">
                  <div class="col-md-12">
                    <label for="sentID">
                      <h5>Request ID:</h5>
                    </label>
                    <input id="sentID" name="sentID" type="text" style="margin-left: 1%; border: none; width: 25%; margin-bottom: 2%;" readonly />
                  </div>
                  <div class="col-md-12">
                    <label for="sentName">
                      <h5>Giver Name:</h5>
                    </label>
                    <input id="sentName" name="sentName" type="text" style="margin-left: 1%; border: none; width: 25%; margin-bottom: 2%;" readonly />
                  </div>
                  <div class="col-md-12">
                    <label for="sentTime">
                      <h5>Request Time:</h5>
                    </label>
                    <input id="sentTime" name="sentTime" type="text" style="margin-left: 1%; border: none; width: 25%; margin-bottom: 2%;" readonly />
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" id="sentCancel" data-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary" data-dismiss="modal" onclick="confirmSent()">Confirm</button>
        </div>
      </div>
    </div>
  </div>


  <div class="modal fade" id="removedModal" tabindex="-1" role="dialog" aria-labelledby="customerModalLabel" aria-hidden="true">
    <div class="modal-dialog" style="max-width: 90%;" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="customerModalLabel">Request</h5>
          <button type="button" id="removeExit" class="close" data-dismiss="modal" aria-label="Close">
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

                  <table id="removedTable" class="table mt-3">
                    <thead>
                      <tr>
                        <th scope="col">Product ID</th>
                        <th scope="col">Product Name</th>
                        <th scope="col">Category</th>
                        <th scope="col">D.R. Number</th>
                        <th scope="col">Supplier</th>
                        <th scope="col">Qty Requested</th>
                        <th scope="col">Qty Removed</th>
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

          <button type="button" class="btn btn-secondary" id="removeCancel" data-dismiss="modal">Close</button>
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
  <script src="js/requests.js">

  </script>
</body>

</html>
<?php

if (isset($_POST['returnID'])) {
  $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
  $retID = $_POST['returnID'];
  $prodID = $_POST['returnProdID'];
  $qty = $_POST['returnQty'];
  $delivered = $_POST['returnDelivered'];
  // echo "<script>alert('$idd')</script>";
  // echo "<script>alert('$prodID')</script>";
  // echo "<script>alert('$delivered')</script>";

  $sql = "UPDATE returnitem set timeDelivered = NOW() + INTERVAL 8 HOUR, status = 'Delivered', qtyDelivered = '$delivered' where returnID = '$retID'";
  mysqli_query($conn, $sql);

  mysqli_query($conn, "INSERT into logs values ('$delivered stocks for Product ID $prodID Successfully Delivered','supplier' ,'$idd',NOW() + INTERVAL 8 HOUR)");

  mysqli_query($conn, "CALL UpdateOrInsertStockk('$idd', '$prodID', '$delivered')");


  mysqli_close($conn);
  echo "<script>window.location.href = 'request.php'</script>";
}

?>