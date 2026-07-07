<?php
include "../database.php";
session_start();
if (!isset($_SESSION["stockmanID"])) {
  header("Location: ../index.php");
}
$idd = $_SESSION['stockmanID'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <title>Products</title>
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
            <li class="nav-item active">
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
                <div class="card-header">
                  <div class="d-flex align-items-center" style="display: flex; justify-content:space-between">
                    <h4 class="card-title">Products</h4>
                    <div>
                
                      <button class="btn btn-primary btn-round ms-auto" data-bs-toggle="modal" data-bs-target="#addRowModal">
                        <i class="fa fa-plus"></i>
                        Add Product
                      </button>
                    </div>

                  </div>
                </div>

                <div class="card-body" style="overflow: scroll;">
                  <!-- Category Filter Dropdown -->
                  <div class="mb-3">
                    <label for="categoryFilter" class="form-label">Filter by Category:</label>
                    <select id="categoryFilter" class="form-select" style="width: 30%;">
                      <option value="">All</option>
                    </select>
                  </div>
                  <!-- Add Row Modal -->
                  <div class="modal fade" id="addRowModal" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                      <div class="modal-content">
                        <div class="modal-header border-0">
                          <h5 class="modal-title">
                            <span class="fw-mediumbold"> New </span>
                            <span class="fw-light"> Product </span>
                          </h5>
                          <button type="button" class="close" id="exit" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                          </button>
                        </div>
                        <div class="modal-body">
                          <p class="small">
                            Add a new product. Please fill out necessary forms.
                          </p>
                          <form action="products.php" method="post" id="addItemForm">
                            <div class="row">
                              <div class="col-sm-12">
                                <div class="form-group form-group-default">
                                  <label>Product Name</label>
                                  <input id="addName" name="addName" type="text" class="form-control" placeholder="product name" />
                                </div>
                              </div>
                              <div class="col-sm-12">
                                <div class="form-group form-group-default">
                                  <label for="addCategory" class="form-label">Category:</label>
                                  <select id="addCategory" class="form-select" name="addCategory">
                                    <option value="">All</option>
                                  </select>
                                </div>
                              </div>
                              <div class="col-md-6 pe-0">
                                <div class="form-group form-group-default">
                                  <label>Retail Price</label>
                                  <input id="addRetail" name="addRetail" type="number" class="form-control" placeholder="retail" min="1" />
                                </div>
                              </div>
                              <div class="col-md-6">
                                <div class="form-group form-group-default">
                                  <label>Price</label>
                                  <input id="addPrice" name="addPrice" type="number" class="form-control" placeholder="fill price" min="1" />
                                </div>
                              </div>
                              <div class="col-md-6">
                                <div class="form-group form-group-default">
                                  <label>Supplier</label>
                                  <input id="addSupplier" name="addSupplier" type="text" class="form-control" placeholder="Supplier" min="1" />
                                </div>
                              </div>
                              <div class="col-sm-12">
                                <div class="form-group form-group-default">
                                  <label for="addStock" class="form-label">Quantity:</label>
                                  <input id="addStock" name="addStock" type="number" class="form-control" placeholder="stock" min="1" />
                                </div>
                              </div>
                            </div>
                          </form>
                        </div>
                        <div class="modal-footer border-0">
                          <button type="button" id="addRowButton" class="btn btn-primary" onclick="checkAdd()">
                            Add
                          </button>
                          <button type="button" id="close" class="btn btn-danger">
                            Close
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>

                  <form action="products.php" method="post" id="changeStatusForm">
                    <input type="hidden" id="changeStatus" name="changeStatus">
                    <input type="hidden" id="changeStatusID" name="changeStatusID">
                  </form>
                  <!-- Edit RowModal -->
                  <div class="modal fade" id="editRowModal" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                      <div class="modal-content">
                        <div class="modal-header border-0">
                          <h5 class="modal-title">
                            <span class="fw-mediumbold"> Edit </span>
                            <span class="fw-light"> Product </span>
                          </h5>
                          <button type="button" class="close" id="editexit" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                          </button>
                        </div>
                        <div class="modal-body">
                          <p class="small" id="editIDText">
                            Edit a product.
                          </p>
                          <form action="products.php" method="post" id="editItemForm">
                            <input type="hidden" id="editID" name="editID">
                            <div class="row">
                              <div class="col-sm-12">
                                <div class="form-group form-group-default">
                                  <label>Product Name</label>
                                  <input id="editName" name="editName" type="text" class="form-control" />
                                </div>
                              </div>
                              <div class="col-sm-12">
                                <div class="form-group form-group-default">
                                  <label for="editCategory" class="form-label">Category:</label>
                                  <select id="editCategory" class="form-select" name="editCategory">
                                    <option value="" disabled="" selected="" hidden="">Category</option>
                                  </select>
                                </div>
                              </div>
                              <div class="col-md-6 pe-0">
                                <div class="form-group form-group-default">
                                  <label>Retail</label>
                                  <input id="editRetail" name="editRetail" type="number" class="form-control" />
                                </div>
                              </div>
                              <div class="col-md-6">
                                <div class="form-group form-group-default">
                                  <label>Price</label>
                                  <input id="editPrice" name="editPrice" type="number" class="form-control" />
                                </div>
                              </div>
                              <div class="col-md-6">
                                <div class="form-group form-group-default">
                                  <label>Supplier</label>
                                  <input id="editSupplier" name="editSupplier" type="text" class="form-control" placeholder="Supplier" min="1" />
                                </div>
                              </div>
                              <div class="col-sm-12">
                                <div class="form-group form-group-default">
                                  <label for="editStock" class="form-label">Add Stock:</label>
                                  <input id="editStock" name="editStock" type="number" class="form-control" placeholder="Add Stock" min="1" />
                                </div>
                              </div>
                            </div>
                          </form>
                        </div>
                        <div class="modal-footer border-0">
                          <button type="button" id="editButton" class="btn btn-info" onclick="checkEdit()">
                            Edit
                          </button>
                          <button type="button" id="editclose" class="btn btn-danger">
                            Close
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


            <!-- Category Table Start -->
            <div class="col-md-12">
              <div class="card">
                <div class="card-header">
                  <div class="d-flex align-items-center">
                    <h4 class="card-title">Category</h4>
                    <button class="btn btn-primary btn-round ms-auto" data-bs-toggle="modal" data-bs-target="#addcategoryModal">
                      <i class="fa fa-plus"></i>
                      Add Category
                    </button>
                  </div>
                </div>

                <div class="card-body" style="overflow: scroll;">
                  <!-- Add Row Modal -->
                  <div class="modal fade" id="addcategoryModal" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                      <div class="modal-content">
                        <div class="modal-header border-0">
                          <h5 class="modal-title">
                            <span class="fw-mediumbold"> New Category</span>
                          </h5>
                          <button type="button" class="close" id="addCatExit" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                          </button>
                        </div>
                        <div class="modal-body">
                          <p class="small">
                            Add a new Category.
                          </p>
                          <form action="products.php" method="post" id="addCatForm">
                            <div class="row">
                              <div class="col-sm-12">
                                <div class="form-group form-group-default">
                                  <label>Category Name</label>
                                  <input id="addCatName" name="addCatName" type="text" class="form-control" placeholder="Category Name" />
                                </div>
                              </div>
                            </div>
                          </form>
                        </div>
                        <div class="modal-footer border-0">
                          <button type="button" id="addCategoryButton" class="btn btn-primary" onclick="addCat()">
                            Add
                          </button>
                          <button type="button" id="addCatClose" class="btn btn-danger">
                            Close
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="modal fade" id="updateCategoryModal" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                      <div class="modal-content">
                        <div class="modal-header border-0">
                          <h5 class="modal-title">
                            <span class="fw-mediumbold"> New Category</span>
                          </h5>
                          <button type="button" class="close" id="categoryexit" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                          </button>
                        </div>
                        <div class="modal-body">
                          <p class="small">
                          Update Category.
                          </p>
                          <form action="products.php" method="post" id="editCatForm">
                          <input type="hidden" name="editCatID" id="editCatID">
                          <input type="hidden" name="editOldCat" id="editOldCat">
                            <div class="row">
                              <div class="col-sm-12">
                                <div class="form-group form-group-default">
                                  <label>Category Name</label>
                                  <input id="editCatName" name="editCatName" type="text" class="form-control" placeholder="Category Name" />
                                </div>
                              </div>
                            </div>
                          </form>
                        </div>
                        <div class="modal-footer border-0">
                          <button type="button" id="updateCategoryButton" class="btn btn-primary" onclick="saveCatEdit()">
                          Save
                          </button>
                          <button type="button" id="updateCategorycancel" class="btn btn-danger">
                            Close
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="table-responsive">
                    <table id="cat-row" class="display table table-striped table-hover">
                      <thead>
                        <tr>
                          <th>Category Name</th>
                          <th>Action</th>
                        </tr>
                      </thead>

                      <tbody>

                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
              <form action="products.php" method="post" id="deleteCatForm">
                <input type="hidden" id="deleteCatID" name="deleteCatID">
              </form>
            </div>
            <!-- Category Table End -->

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
  <script src="js/products.js">
  
 


$(document).ready(function() {
  loadProductHistory();
});






  </script>
</body>

</html>

<?php

if (isset($_POST['addName']) && isset($_POST['addCategory']) && isset($_POST['addRetail']) && isset($_POST['addPrice'])) {

  $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
  $name = $_POST['addName'];
  $category = $_POST['addCategory'];
  $retail = $_POST['addRetail'];
  $price = $_POST['addPrice'];
  $supplier = $_POST['addSupplier'];
  $stock = $_POST['addStock'];
  if ($stock < 0){
    $stock = 0;
  }
  $sql = "INSERT into product values (NULL, '$name','$category','$supplier','$retail','$price', CURDATE(), 1)";
  mysqli_query($conn, $sql);
  $sql = "SELECT LAST_INSERT_ID() as 'id';";
  $result = mysqli_query($conn, $sql);
  if (mysqli_num_rows($result) > 0) {
      while ($row = mysqli_fetch_assoc($result)) {
          $prodID = $row['id'];
      }
  }
  $sql = "INSERT into stock values (NULL, '$prodID','$stock', $idd)";
  mysqli_query($conn, $sql);
  mysqli_close($conn);
  echo "<script>window.location.href = 'products.php'</script>";
}


if (isset($_POST['editID']) && isset($_POST['editName']) && isset($_POST['editCategory']) && isset($_POST['editRetail']) && isset($_POST["editPrice"])) {

  $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
  $id = $_POST['editID'];
  $name = $_POST['editName'];
  $category = $_POST['editCategory'];
  $retail = $_POST['editRetail'];
  $price = $_POST['editPrice'];
  $supplier = $_POST['editSupplier'];
  $stock = $_POST['editStock'];
  $sql = "UPDATE product set productName = '$name', category = '$category', retailPrice = '$retail', sellingPrice = '$price', supplier = '$supplier' where productID = '$id'";
  mysqli_query($conn, $sql);
  mysqli_query($conn, "CALL UpdateOrInsertStockk('$idd', '$id', '$stock')");
  mysqli_query($conn, "INSERT into logs values ('Updated product ID $id','product','$idd',NOW() + INTERVAL 8 HOUR)");
  if ($stock > 0){
        mysqli_query($conn, "INSERT into logs values ('Added stocks to product ID $id: $stock','product','$idd',NOW() + INTERVAL 8 HOUR)");
  }
  mysqli_close($conn);
  echo "<script>window.location.href = 'products.php'</script>";
}

if (isset($_POST["changeStatus"]) && isset($_POST["changeStatusID"])) {
  $id = $_POST["changeStatusID"];
  $status = $_POST["changeStatus"];
  $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
  mysqli_query($conn, "UPDATE product SET status = '$status' where productID = '$id'");
  if ($status == 1){
    mysqli_query($conn, "INSERT into logs values ('Enabled product ID $id','product','$idd',NOW() + INTERVAL 8 HOUR)");
  }
  else{
    mysqli_query($conn, "INSERT into logs values ('Disabled product ID $id','product','$idd',NOW() + INTERVAL 8 HOUR)");
  }
  mysqli_close($conn);
  echo "<script>window.location.href = 'products.php'</script>";
}

if (isset($_POST['editCatID'])){
  $id = $_POST["editCatID"];
  $cat = $_POST["editCatName"];
  $oldCat = $_POST['editOldCat'];
  $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
  mysqli_query($conn, "UPDATE category SET category = '$cat' where catID = '$id'");
  mysqli_query($conn, "UPDATE product SET category = '$cat' where category = '$oldCat'");
  mysqli_query($conn, "INSERT into logs values ('Category ID $id Updated','product','$idd',NOW() + INTERVAL 8 HOUR)");
  mysqli_close($conn);
  echo "<script>window.location.href = 'products.php'</script>";
}

if (isset($_POST['addCatName'])){
  $cat = $_POST["addCatName"];
  $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
  mysqli_query($conn, "INSERT into category (category) values ('$cat')");
  mysqli_query($conn, "INSERT into logs values ('Added $cat Category', 'product','$idd',NOW() + INTERVAL 8 HOUR)");

  mysqli_close($conn);
  echo "<script>window.location.href = 'products.php'</script>";
}

if (isset($_POST['deleteCatID'])){
  $id = $_POST["deleteCatID"];
  $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
  mysqli_query($conn, "DELETE from category where catID = '$id'");
  mysqli_query($conn, "INSERT into logs values ('Deleted Category $cat', 'product', '$idd',NOW() + INTERVAL 8 HOUR)");
  mysqli_close($conn);
  echo "<script>window.location.href = 'products.php'</script>";
}



?>