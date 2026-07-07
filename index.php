<?php include "database.php";
date_default_timezone_set('Asia/Hong_Kong');
session_start();

if (isset($_SESSION['adminLog'])) {
    echo "<script>window.location.href = 'admin/dashboard.php'</script>";
} else if (isset($_SESSION['cashierID'])) {
    echo "<script>window.location.href = 'cashier/dashboard.php'</script>";
} else if (isset($_SESSION['stockmanID'])) {
    echo "<script>window.location.href = 'stockman/dashboard.php'</script>";
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>PcByte Inventory</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!--===============================================================================================-->
    <link rel="icon" type="image/png" href="assets/img/logo.ico" />
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="login/vendor/bootstrap/css/bootstrap.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="login/fonts/font-awesome-4.7.0/css/font-awesome.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="login/fonts/iconic/css/material-design-iconic-font.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="login/vendor/animate/animate.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="login/vendor/css-hamburgers/hamburgers.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="login/vendor/animsition/css/animsition.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="login/vendor/select2/select2.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="login/vendor/daterangepicker/daterangepicker.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="login/css/util.css">
    <link rel="stylesheet" type="text/css" href="login/css/main.css">
    <!--===============================================================================================-->
    <style>
        body {
            background-image: url('drop.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center center;
            background-attachment: fixed;
        }
    </style>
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

<body style="background-image: url('drop.jpg'); background-size: cover; background-repeat: no-repeat; background-position: center center; background-attachment: fixed;">

    <div class="limiter">
        <div class="container-login100">
            <div class="wrap-login100">
                <form action="index.php" method="post" id="loginForm">
                    <span class="login100-form-title p-b-26">
                        Welcome
                    </span>

                    <img src="login/logo.png" alt="PcByte Logo" style="min-width: 10vw; max-height: 10vh; margin-left: 55px;">
                    <br>
                    <br>

                    <div class="wrap-input100 validate-input">
                        <input class="input100" type="text" name="user" id="user">
                        <span class="focus-input100" data-placeholder="Username"></span>
                    </div>

                    <div class="wrap-input100 validate-input" data-validate="Enter password">
                        <span class="btn-show-pass">
                            <i class="zmdi zmdi-eye"></i>
                        </span>
                        <input class="input100" type="password" name="pass" id="pass">
                        <span class="focus-input100" data-placeholder="Password"></span>
                    </div>

                    <div class="container-login100-form-btn">
                        <div class="wrap-login100-form-btn">
                            <div class="login100-form-bgbtn"></div>
                            <button class="login100-form-btn" type="button" id="loginBtn" name="submitBtn" onclick="validate()">
                                Login
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!--===============================================================================================-->
    <script src="login/vendor/jquery/jquery-3.2.1.min.js"></script>
    <!--===============================================================================================-->
    <script src="login/vendor/animsition/js/animsition.min.js"></script>
    <!--===============================================================================================-->
    <script src="login/vendor/bootstrap/js/popper.js"></script>
    <script src="login/vendor/bootstrap/js/bootstrap.min.js"></script>
    <!--===============================================================================================-->
    <script src="login/js/main.js"></script>
    <script>

        function validate() {
            var real = false;
            var clientID = 0;
            var user = document.getElementById("user").value;
            var pass = document.getElementById("pass").value;
            console.log(user);
            console.log(pass);
            $.ajax({
                type: "POST",
                url: "ajax.php?action=getAccount",
                data:{
                    user: user,
                    pass: pass
                },
                dataType: 'json',
                success: function (response) {
                    real = response.exists;
                    clientID = response.clientID;
                    if (real) {
                        Swal.fire("Login Success!", "", "success").then((result) => {
                            if (result.isConfirmed) {
                                document.getElementById("loginForm").submit();
                            }
                        });
                    } else {
                    
                        Swal.fire({
                            icon: "error",
                            title: "Wrong Username or Password",
                            text: "The Username or Password you've entered doesn't exist!"
                        });
                        return false;
                    }
                },
                error: function (xhr, status, error) {
                    console.error("An error occurred: " + error);
                    console.log("Response text: " + xhr.responseText);
                }
            }); 

        }
    </script>


</body>

</html>

<?php
if (isset($_POST['user']) && isset($_POST['pass'])) {
    $user = $_POST['user'];
    $pass = $_POST['pass'];
    $user = strrev($user);
    $pass = strrev($pass);
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
    $sql = "SELECT username,password from admin where username = '$user' and password = '$pass' union select username, password from client where accountType = 'Admin'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $sql = "INSERT into logs values ('Admin Logged In', 'login', '0', NOW() + INTERVAL 8 HOUR)";
        mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_assoc($result)) {
            $_SESSION['adminLog'] = 1;
            echo "<script>window.location.href = 'admin/dashboard.php'</script>";
        }
    } else {
        $sql = "SELECT clientID, accountType, name, username,password,stock from client where username = '$user' and password = '$pass'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                if ($row['accountType'] == "Cashier") {
                    $name = strrev($row['username']);
                    $idd = $row['clientID'];
                    $sql = "INSERT into logs values ('Cashier Logged In: $name', 'login', '$idd', NOW() + INTERVAL 8 HOUR)";
                    mysqli_query($conn, $sql);
                    $_SESSION['cashierName'] = $row['name'];
                    $_SESSION["cashierID"] = $row["clientID"];
                    $_SESSION["cashierUser"] = $row["username"];
                    $_SESSION["stockPermission"] = $row['stock'];

                    echo "<script>window.location.href = 'cashier/dashboard.php'</script>";
                }
                if ($row['accountType'] == "Viewer") {
                    $name = strrev($row['username']);
                    $sql = "INSERT into logs values ('Viewer Logged In', 'login', '0', NOW() + INTERVAL 8 HOUR)";
                    mysqli_query($conn, $sql);
                    $_SESSION['viewerLog'] = 1;
                    echo "<script>window.location.href = 'viewer/dashboard.php'</script>";
                } else {
                    $name = strrev($row['username']);
                    $idd = $row['clientID'];
                    $sql = "INSERT into logs values ('Stockman Logged In: $name', 'login', '$idd', NOW() + INTERVAL 8 HOUR)";
                    mysqli_query($conn, $sql);
                    $_SESSION['stockmanName'] = $row['name'];
                    $_SESSION["stockmanID"] = $row["clientID"];
                    $_SESSION["stockmanUser"] = $row["username"];

                    echo "<script>window.location.href = 'stockman/dashboard.php'</script>";
                }
            }
        }
    }
    mysqli_close($conn);
}

?>