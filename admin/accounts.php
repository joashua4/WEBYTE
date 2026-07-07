<?php
include "../database.php";
session_start();
if (!isset($_SESSION["adminLog"])) {
    header("Location: ../index.php");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Accounts</title>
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

                        <li class="nav-item">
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
                        <li class="nav-item">
                            <a href="requests.php">
                                <i class="fas fa-paper-plane"></i>
                                <p>Requests</p>

                            </a>

                        </li>
                        <li class="nav-item active">
                            <a href="accounts.php">
                                <i class="fas fa-address-book"></i>
                                <p>Accounts</p>
                            </a>
                        </li>


                        <li class="nav-item">
                            <a href="logs.php">
                                <i class="fas fa-table"></i>
                                <p>Logs</p>
                            </a>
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
                                <span class="fw-bold">Admin!</span>
                            </span>
                        </ul>
                    </div>
                </nav>
                <!-- End Navbar -->
            </div>

            <div class="container">
                <div class="page-inner">
                    <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4" style="justify-content: space-between;">
                        <div>
                            <h3 class="fw-bold mb-3">Accounts</h3>
                            <h6 class="op-7 mb-2">PcByte -- Tagum Branch</h6>
                        </div>
                        <button title="" class="btn btn-info btn-sm" data-original-title="Edit Task" class="btn btn-primary btn-round ms-auto" data-bs-toggle="modal" data-bs-target="#updateAccountModal" type="button" onclick="editStock(' + value.productID + ')">Edit Admin Information</button>
                    </div>

                    <div class="col-md-13">
                        <div class="card card-round" style="max-height: 535px; overflow-y: auto;">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <div class="card-title">Accounts</div>
                                <div class="card-tools d-flex align-items-center">
                                    <button class="btn btn-label-info btn-sm me-2" data-bs-toggle="modal" data-bs-target="#addAccountModal">
                                        <span class="btn-label">
                                            <i class="fa fa-plus"></i>
                                        </span>
                                        Add Account</button>

                                </div>
                            </div>

                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <!-- Projects table -->
                                    <table id="add-row" class="table align-items-center table-flush">
                                        <thead class="thead-light">
                                            <tr>
                                                <th scope="col">Account ID</th>
                                                <th scope="col">Account Type</th>
                                                <th scope="col">Name</th>
                                                <th scope="col">Username</th>
                                                <th scope="col">Stock Permissions</th>
                                                <th scope="col">Actions</th> <!-- Added Actions column header -->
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

    <form action="accounts.php" method="post" id="changeStatusForm">
        <input type="hidden" id="changeStatus" name="changeStatus">
        <input type="hidden" id="changeStatusID" name="changeStatusID">
    </form>

    <div class="modal fade" id="addAccountModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title">
                        <span class="fw-mediumbold"> New </span>
                        <span class="fw-light"> Account </span>
                    </h5>
                    <button type="button" class="close" id="exit" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="addAccForm" action="accounts.php" method="post">
                        <label for="accountType" style="text-align: left; display: block; margin-bottom: 0.5rem;">Add Account</label>
                        <div class="col-sm-12">
                            <div class="form-group form-group-default">
                                <label for="addType" class="form-label">Account Type:</label>
                                <select id="addType" class="form-select" name="addType" onchange="checkType()">
                                    <option value="" disabled="" selected="" hidden="">Type</option>
                                    <option value="Cashier">Cashier</option>
                                    <option value="Stockman">Stockman</option>
                                    <option value="Viewer">Viewer</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group form-group-default">
                                <label for="addName" style="text-align: left; display: block; margin-bottom: 0.5rem;">Client Name</label>
                                <input id="addName" type="text" name="addName" class="form-control" placeholder="Fill name" style="width: 100%; text-align: left;" />
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group form-group-default">
                                <label for="addUser" style="text-align: left; display: block; margin-bottom: 0.5rem;">Username</label>
                                <input id="addUser" type="text" name="addUser" class="form-control" placeholder="Fill username" style="width: 100%; text-align: left;" />
                            </div>
                        </div>


                        <div class="col-sm-12">
                            <div class="form-group form-group-default">
                                <label for="addPass" style="text-align: left; display: block; margin-bottom: 0.5rem;">Password</label>
                                <input id="addPass" type="password" name="addPass" class="form-control" placeholder="Fill password" style="width: 100%; text-align: left;" />
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <input type="checkbox" id="showPassword" onclick="togglePassword()"> Show Password
                        </div>
                        <div class="col-sm-12" id="permissionCheck">
                            <label style="text-align: left; display: block; margin-bottom: 0.5rem;">Permissions</label>
                            <div class="form-group form-group-default" style="display: flex; gap:30px;">
                                <div style="display: flex; gap:10px;">
                                    <input type="checkbox" id="addStock" name="addStock">
                                    <label for="addStock">Stock</label>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" id="addRowButton" class="btn btn-primary" onclick="confirmAdd()">
                        Add
                    </button>
                    <button type="button" id="close" class="btn btn-danger">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="editAccountModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title">
                        <span class="fw-mediumbold"> New </span>
                        <span class="fw-light"> Account </span>
                    </h5>
                    <button type="button" class="close" id="exit" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editAccForm" action="accounts.php" method="post">
                        <label for="accountType" style="text-align: left; display: block; margin-bottom: 0.5rem;">Edit Account</label>
                        <h4 id="editId">Account ID:</h4>
                        <div class="col-sm-12">
                            <div class="form-group form-group-default">
                                <label for="editType" class="form-label">Account Type:</label>
                                <select id="editType" class="form-select" name="editType" onchange="permissionCheckE()">
                                    <option value="" disabled="" selected="" hidden="">Type</option>
                                    <option value="Admin">Admin</option>
                                    <option value="Cashier">Cashier</option>
                                    <option value="Stockman">Stockman</option>
                                    <option value="Viewer">Viewer</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group form-group-default">
                                <label for="editName" style="text-align: left; display: block; margin-bottom: 0.5rem;">Client Name</label>
                                <input id="editName" type="text" name="editName" class="form-control" placeholder="Fill name" style="width: 100%; text-align: left;" />
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group form-group-default">
                                <label for="editUser" style="text-align: left; display: block; margin-bottom: 0.5rem;">Username</label>
                                <input id="editUser" type="text" name="editUser" class="form-control" placeholder="Fill username" style="width: 100%; text-align: left;" />
                            </div>
                        </div>


                        <div class="col-sm-12">
                            <div class="form-group form-group-default">
                                <label for="editPass" style="text-align: left; display: block; margin-bottom: 0.5rem;">Password</label>
                                <input id="editPass" type="password" name="editPass" class="form-control" placeholder="Fill password" style="width: 100%; text-align: left;" />
                            </div>
                        </div>
                        <input type="hidden" id="editIDD" name="editID">
                        <div class="col-sm-12">
                            <input type="checkbox" id="showPassword" onclick="toggleEditPass()"> Show Password
                        </div>
                        <div class="col-sm-12" id="permissionsE">
                            <label style="text-align: left; display: block; margin-bottom: 0.5rem;">Permissions</label>
                            <div class="form-group form-group-default" style="display: flex; gap:30px;">
                                <div style="display: flex; gap:10px;">
                                    <input type="checkbox" id="editStock" name="editStock">
                                    <label for="editStock">Stock</label>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" id="addRowButton" class="btn btn-primary" onclick="confirmEdit()">
                        Save
                    </button>
                    <button type="button" id="editClose" class="btn btn-danger">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Update Modal -->
    <div class="modal fade" id="updateAccountModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title">
                        <span class="fw-mediumbold"> Edit Admin Account </span>
                    </h5>
                    <button type="button" class="close" id="accountexit" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p class="small">
                        Update Account Informations.
                    </p>
                    <form action="accounts.php" method="post" id="updateAdminForm">
                        <div class="row">
                            <div class="col-sm-12">
                                <label style="font-weight: bold;">Current Password:</label>
                                <input id="adminOldPass" name="adminOldPass" type="password" style="margin-left: 1%;  margin-bottom: 2%; width: 30%;" />
                            </div>
                            <div class="col-sm-12">
                                <label style="font-weight: bold;">Username:</label>
                                <input id="adminName" name="adminName" type="text" style="margin-left: 1%; margin-bottom: 2%; width: 30%;" />
                            </div>

                            <div class="col-sm-12">
                                <label style="font-weight: bold;">New Password:</label>
                                <input id="adminNewPass" name="adminNewPass" type="password" style="margin-left: 1%;  margin-bottom: 2%; width: 30%;" />
                            </div>
                            <div class="col-sm-12">
                                <input type="checkbox" id="showPassword" onclick="editPasss()"> Show Password
                            </div>


                        </div>
                    </form>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" id="updateAccountButton" onclick="changeAdmin()" class="btn btn-primary">
                        Save
                    </button>
                    <button type="button" id="updateAccountcancel" class="btn btn-danger">
                        Cancel
                    </button>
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

    <!-- Moment JS -->
    <script src="../assets/js/plugin/moment/moment.min.js"></script>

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

    <!-- Bootstrap Toggle -->
    <script src="../assets/js/plugin/bootstrap-toggle/bootstrap-toggle.min.js"></script>

    <!-- Sweet Alert -->
    <script src="../assets/js/plugin/sweetalert/sweetalert.min.js"></script>

    <!-- Kai Admin -->
    <script src="../assets/js/kaiadmin.min.js"></script>
    <script src="js/accounts.js">

    </script>
</body>

</html>

<?php
if (isset($_POST["addName"])) {
    $name = $_POST["addName"];
    $type = $_POST["addType"];
    $user = $_POST["addUser"];
    $pass = $_POST["addPass"];
    $user = strrev($user);
    $pass = strrev($pass);
    if ($type == "Cashier") {
        $stock = 0;
        if (isset($_POST["addStock"])) {
            $stock = 1;
        }
        $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
        mysqli_query($conn, "INSERT into client (accountType, username, password, name, stock, status) values ('$type','$user','$pass','$name','$stock', '1')");
    } else {
        $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
        mysqli_query($conn, "INSERT into client (accountType, username, password, name, stock, status) values ('$type','$user','$pass','$name','1','1')");
    }

    mysqli_query($conn, "INSERT into logs values ('Created New Client $user', 'account','0',NOW() + INTERVAL 8 HOUR)");

    mysqli_close($conn);
    echo "<script>window.location.href = 'accounts.php'</script>";
}

if (isset($_POST["editID"])) {

    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
    $id = $_POST["editID"];
    $type = $_POST["editType"];
    $name = $_POST["editName"];
    $user = $_POST["editUser"];
    $pass = $_POST["editPass"];
    $user = strrev($user);
    $pass = strrev($pass);
    $stock = 0;
    if ($type == "Cashier") {
        $stock = 0;
        if (isset($_POST["editStock"])) {
            $stock = 1;
        }
        mysqli_query($conn, "UPDATE client SET accountType = '$type', name = '$name', username = '$user', password = '$pass', stock = '$stock' where clientID = '$id'");
    } else {
        mysqli_query($conn, "UPDATE client SET accountType = '$type', name = '$name', username = '$user', password = '$pass', stock = '1' where clientID = '$id'");
    }

    mysqli_query($conn, "INSERT into logs values ('Updated Client ID $id Information', 'account' ,'0',NOW() + INTERVAL 8 HOUR)");

    mysqli_close($conn);
    echo "<script>window.location.href = 'accounts.php'</script>";
}

if (isset($_POST["changeStatus"]) && isset($_POST["changeStatusID"])) {
    $id = $_POST["changeStatusID"];
    $status = $_POST["changeStatus"];
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
    mysqli_query($conn, "UPDATE client SET status = '$status' where clientID = '$id'");

    if ($status == 1) {
        mysqli_query($conn, "INSERT into logs values ('Enabled Client ID $id', 'account','0',NOW() + INTERVAL 8 HOUR)");
    } else {
        mysqli_query($conn, "INSERT into logs values ('Disabled Client ID $id', 'account','0',NOW() + INTERVAL 8 HOUR)");
    }

    mysqli_close($conn);
    echo "<script>window.location.href = 'accounts.php'</script>";
}


if (isset($_POST["adminOldPass"]) && isset($_POST["adminNewPass"])) {
    $adminName = $_POST["adminName"];
    $adminOldPass = $_POST["adminOldPass"];
    $adminNewPass = $_POST["adminNewPass"];
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
    $adminName = strrev($adminName);
    $adminNewPass = strrev($adminNewPass);
    mysqli_query($conn, "UPDATE admin SET username = '$adminName', password = '$adminNewPass'");
    mysqli_close($conn);
    echo "<script>window.location.href = 'accounts.php'</script>";
}


?>