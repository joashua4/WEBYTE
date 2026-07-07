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
  <title>Dashboard</title>
  <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
 <link rel="icon" href="../assets/img/logo.ico" type="image/x-icon" />
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script src="
https://cdn.jsdelivr.net/npm/sweetalert2@11.12.0/dist/sweetalert2.all.min.js
"></script>
  <link href="
https://cdn.jsdelivr.net/npm/sweetalert2@11.12.0/dist/sweetalert2.min.css
" rel="stylesheet">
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
  <style>
    .notification {
      background-color: limegreen;
      color: white;
      text-decoration: none;
      padding: 10px;
      position: relative;
      border-radius: 10px;
      display: inline-block;
    }

    .notification .badge {
      position: absolute;
      top: -10px;
      right: -10px;
      padding: 5px 10px;
      border-radius: 50%;
      background: red;
      color: white;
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
            <li class="nav-item active">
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
          
          <div class="container-fluid" style="display: flex; justify-content:flex-end; gap: 3vw">
          <a href="inventory.php" class="notification">
              <span>Stocks</span>
              <span class="badge" id="inventoryNotif"></span>
            </a>
            <a href="request.php" class="notification">
              <span>Requests</span>
              <span class="badge" id="notifCount"></span>
            </a>

             
              <span class="profile-username">
                <span class="op-7">Hi,</span>
                <span class="fw-bold"><?php echo $_SESSION['stockmanName']; ?>!</span>
              </span>

          </div>
        </nav>
        <!-- End Navbar -->
      </div>

      <div class="container">
        <div class="page-inner" id="dashboard-content">
          <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
            <div>
              <h3 class="fw-bold mb-3">Dashboard</h3>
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
                                      s.productID = p.productID;";
                          $result = mysqli_query($conn, $sql);
                          if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                              $totalRetail = $row["totalRetail"];
                            }
                          }
                          $sql = "SELECT COALESCE(SUM(s.qty * p.retailPrice),0) as 'totalRetail'  from sales s JOIN product p on s.productID = p.productID";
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
                                        s.productID = p.productID;";
                            $result = mysqli_query($conn, $sql);
                            if (mysqli_num_rows($result) > 0) {
                              while ($row = mysqli_fetch_assoc($result)) {
                                $totalRetail = $row["totalRetail"];
                              }
                            }
                            $sql = "SELECT COALESCE(SUM(s.qty * p.retailPrice),0) as 'totalRetail'  from sales s JOIN product p on s.productID = p.productID";
                            $result = mysqli_query($conn, $sql);
                            if (mysqli_num_rows($result) > 0) {
                              while ($row = mysqli_fetch_assoc($result)) {
                                $totalRetail = $totalRetail + $row["totalRetail"];

                              }
                            }
                          $sql = "select COALESCE(COALESCE(SUM(profit),0) - $totalRetail,'0.00') as 'totalProfit'  from totalsale";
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
                        <p class="card-category">Sales (<?php echo date('F'); ?>)</p>
                        <h4 class="card-title">
                          <?php
                          $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
                          $sql = "select COALESCE(SUM(profit),'0.00') AS 'total' FROM totalsale WHERE MONTH(purchaseTime) = MONTH(CURDATE())
                                    AND YEAR(purchaseTime) = YEAR(CURDATE())";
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


          <div class="row">
            <div class="col-md-6">
              <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                  <div class="card-title" id="sellable">Most Sellable Product</div>
                  <div class="dropdown">
                    <button class="btn btn-sm dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="background-color: #1572e8; color: white;">
                      Filter
                    </button>
                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                      <button class="dropdown-item" id="weekly">Weekly</button>
                      <button class="dropdown-item" id="monthly">Monthly</button>
                      <button class="dropdown-item" id="yearly">Yearly</button>
                      <button class="dropdown-item" id="allTime">All Time</button>
                    </div>
                  </div>
                </div>
                <div class="card-body">
                  <div class="chart-container">
                    <canvas id="pieChart" style="width: 50%; height: 50%"></canvas>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="card card-round" style="background-color: white; color: #1572e8;">
                <div class="card-header">
                  <div class="card-head-row">
                    <div class="card-title">Stock Watch</div>
                    <div class="card-tools">
                      <div class="dropdown">
                        <button class="btn btn-sm dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="background-color: #1572e8; color: white;">
                          Stock Level
                        </button>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                          <button class="dropdown-item" id="highStock">Full Stock</button>
                          <button class="dropdown-item" id="lowStock">Low Stock</button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="card-body" style="max-height: 461px; overflow-y: auto;">
                  <table class="table table-hover">
                    <thead style="background-color: #1572e8; color: white;">
                      <tr>
                        <th scope="col">Prod. ID</th>
                        <th scope="col">Prod. Name</th>
                        <th scope="col">Stocks</th>
                      </tr>
                    </thead>
                    <tbody id="stockWatch">

                    </tbody>
                  </table>
                </div>
              </div>
            </div>


            <div class="col-md-12">
              <div class="card card-round">
                <div class="card-header">
                  <div class="card-head-row">
                    <div class="card-title" id="yearlySales">Yearly Sales</div>
                    <div class="card-tools d-flex align-items-center">
                      <div class="dropdown me-2">
                        <button class="btn btn-sm dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="background-color: #1572e8; color: white;">
                          Year
                        </button>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                          <button class="dropdown-item" id="2024S">2024</button>
                          <button class="dropdown-item" id="2023S">2023</button>
                        </div>
                      </div>
                      <button type="button" onclick="exportToPDF()" class="btn btn-label-success btn-round btn-sm me-2">
                        <span class="btn-label">
                          <i class="fa fa-pencil"></i>
                        </span>
                        Export
                      </button>
                    </div>
                  </div>
                </div>

                <div class="card-body">
                  <div class="chart-container" style="min-height: 375px">
                    <canvas id="statisticsChart"></canvas>
                  </div>
                  <div id="myChartLegend"></div>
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

  <script>

    function exportToPDF() {
      const element = document.getElementById('dashboard-content');

      html2canvas(element).then(canvas => {
        const imgData = canvas.toDataURL('image/png');
        const {
          jsPDF
        } = window.jspdf;
        const pdf = new jsPDF({
          orientation: 'landscape'
        });

        const imgProps = pdf.getImageProperties(imgData);
        const pdfWidth = pdf.internal.pageSize.getWidth();
        const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;

        pdf.addImage(imgData, 'PNG', 0, 0, pdfWidth, pdfHeight);
        pdf.save('dashboard.pdf');
      });
    }

    function PrintImage() {
      const canvas = document.getElementById('statisticsChart').toDataURL('image/png');
      const capital = document.getElementById('capital').outerHTML;
      const netProfit = document.getElementById('netProfit').outerHTML;

      const printWindow = window.open('', '_blank');
      printWindow.document.write('<html><head><title>Print Sections</title></head><body>');
      printWindow.document.write(capital);
      printWindow.document.write(netProfit);
      printWindow.document.write('<img src="' + canvas + '" />');
      printWindow.document.write('</body></html>');
      printWindow.document.close();
      printWindow.print();
    }

    function logout() {
      Swal.fire({
        title: "Log out?",
        text: "Do you want to log out?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes!"
      }).then((result) => {
        if (result.isConfirmed) {
          Swal.fire({
            title: "Logged Out!",
            text: "You have successfully logged out!",
            icon: "success"
          }).then((result) => {
            if (result.isConfirmed) {
              window.location.href = "../logout.php";
            }
          });
        }
      });
    }

    var statisticsChart;

    function getNotifs(){
      $.ajax({
        url: "tables/tables.php?action=getNotifs",
        type: "POST",
        dataType: 'json',
        success: function (response) {
            var request = response.request;
            var inventory = response.inventory;
            document.getElementById("notifCount").innerHTML = request;
            
            document.getElementById("inventoryNotif").innerHTML = inventory;
        },
        error: function (xhr, status, error) {
            console.error("AJAX error: " + status + " - " + error);
            console.log("Response text: " + xhr.responseText);
        }
    });
    }



    $(document).ready(function() {


      var salesData = [];
      var ctx = document.getElementById('statisticsChart').getContext('2d');
      var currYear;
      var stockLevel = 1;

      function createChart() {

        if (statisticsChart) {
          statisticsChart.destroy();
        }
        statisticsChart = new Chart(ctx, {
          type: 'line',
          data: {
            labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
            datasets: [{
              label: "Sales",
              borderColor: '#f3545d',
              pointBackgroundColor: 'rgba(243, 84, 93, 0.6)',
              pointRadius: 0,
              backgroundColor: 'rgba(243, 84, 93, 0.4)',
              legendColor: '#f3545d',
              fill: true,
              borderWidth: 2,
              data: salesData
            }]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            legend: {
              display: false
            },
            tooltips: {
              bodySpacing: 4,
              mode: "nearest",
              intersect: 0,
              position: "nearest",
              xPadding: 10,
              yPadding: 10,
              caretPadding: 10
            },
            layout: {
              padding: {
                left: 5,
                right: 5,
                top: 15,
                bottom: 15
              }
            },
            scales: {
              yAxes: [{
                ticks: {
                  fontStyle: "500",
                  beginAtZero: false,
                  maxTicksLimit: 5,
                  padding: 10
                },
                gridLines: {
                  drawTicks: false,
                  display: false
                }
              }],
              xAxes: [{
                gridLines: {
                  zeroLineColor: "transparent"
                },
                ticks: {
                  padding: 10,
                  fontStyle: "500"
                }
              }]
            },
            legendCallback: function(chart) {
              var text = [];
              text.push('<ul class="' + chart.id + '-legend html-legend">');
              for (var i = 0; i < chart.data.datasets.length; i++) {
                text.push('<li><span style="background-color:' + chart.data.datasets[i].legendColor + '"></span>');
                if (chart.data.datasets[i].label) {
                  text.push(chart.data.datasets[i].label);
                }
                text.push('</li>');
              }
              text.push('</ul>');
              return text.join('');
            }
          }
        });
      }


      function fetchChartData(year) {
        $.ajax({
          url: 'tables/tables.php',
          method: 'GET',
          data: {
            year: year
          },
          dataType: 'json',
          success: function(response) {
            salesData = response.data;
            createChart();
            currYear = year;
          },
          error: function(xhr, status, error) {
            console.error("AJAX error: " + status + " - " + error);
            console.log("Response text: " + xhr.responseText);
          }
        });
      }


      $('#2024S').click(function() {
        currYear = 2024;
        fetchChartData(currYear);
        document.getElementById("yearlySales").innerHTML = "2024 Yearly Sales";
      });
      $('#2023S').click(function() {
        currYear = 2023;
        fetchChartData(currYear);
        document.getElementById("yearlySales").innerHTML = "2023 Yearly Sales";
      });

      currentYear = new Date().getFullYear();
      document.getElementById("yearlySales").innerHTML = currentYear + " Yearly Sales";
      fetchChartData(currentYear);


      loadItems();

      function loadItems() {
        $("#stockWatch").load("tables/tables.php", {
          level: stockLevel
        });
      }


      $('#highStock').click(function() {
        stockLevel = 1;
        loadItems();
      });
      $('#lowStock').click(function() {
        stockLevel = 0;
        loadItems();
      });


    });



    var time = "all";


    $("#pieChart").sparkline([20, 50, 30], {
      type: "pie",
      height: "100",
    });

    function getRandomColor() {
      var letters = '0123456789ABCDEF';
      var color = '#';
      for (var i = 0; i < 6; i++) {
        color += letters[Math.floor(Math.random() * 16)];
      }
      return color;
    }


    function fetchPieData(time) {
      $.ajax({
        url: 'tables/tables.php?action=getPie', 
        method: 'GET',
        data: {
          time: time
        },
        success: function(response) {
          var labels = [];
          var data = [];
          var backgroundColor = [];

          response.forEach(function(item) {
            labels.push(item.productName);
            data.push(item.qty);
            backgroundColor.push(getRandomColor());
          });

          var ctx = document.getElementById('pieChart').getContext('2d');
          var myPieChart = new Chart(ctx, {
            type: 'pie',
            data: {
              datasets: [{
                data: data,
                backgroundColor: backgroundColor,
                borderWidth: 0,
              }],
              labels: labels,
            },
            options: {
              responsive: true,
              maintainAspectRatio: false,
              legend: {
                display: false 
              },
              pieceLabel: {
                render: 'percentage',
                fontColor: 'white',
                fontSize: 14,
              },
              tooltips:{
                enabled: true,
                callbacks: {
                  label: function(tooltipItem, data) {
                    var label = data.labels[tooltipItem.index] || '';
                    var value = data.datasets[0].data[tooltipItem.index] || 0;
                    return label + ': ' + value;
                  }
                }
              },
              layout: {
                padding: {
                  left: 20,
                  right: 20,
                  top: 20,
                  bottom: 20,
                },
              },
            },
          });
        },
        error: function(xhr, status, error) {
          console.error("AJAX error: " + status + " - " + error);
          console.log("Response text: " + xhr.responseText);
        }
      });
    }




    $(document).ready(function() {
      getNotifs();
      fetchPieData(time);
      setInterval(getNotifs, 5000);

      $('#weekly').click(function() {
        time = "week";
        fetchPieData(time);
        document.getElementById("sellable").innerHTML = "Most Sellable Products (Weekly)";
      });

      $('#monthly').click(function() {
        time = "month";
        fetchPieData(time);
        document.getElementById("sellable").innerHTML = "Most Sellable Products (Monthly)";
      });
      $('#yearly').click(function() {
        time = "year";
        fetchPieData(time);
        document.getElementById("sellable").innerHTML = "Most Sellable Products (Yearly)";
      });
      $('#allTime').click(function() {
        time = "all";
        fetchPieData(time);
        document.getElementById("sellable").innerHTML = "Most Sellable Products (All Time)";
      });
    });
  </script>
</body>

</html>