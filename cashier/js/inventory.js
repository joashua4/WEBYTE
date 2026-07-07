var inventoryData = [];
var stockPermission;
// <?php
// $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
// $sql = "SELECT stock from client where clientID = '$idd'";
// $result = mysqli_query($conn, $sql);

// if (mysqli_num_rows($result) > 0) {
//     while ($row = mysqli_fetch_assoc($result)) {
//         $stock = $row["stock"];
//         echo $stock;
//     }
// } 
// mysqli_close($conn);
// ?>;


function fetchProductData() {

    $.ajax({
        type: "POST",
        url: "tables/inventoryData.php?action=getInventoryData",
        dataType: 'json',
        success: function (response) {
            inventoryData = response;
            // console.log(inventoryData);
        },
        error: function (xhr, status, error) {
            console.error("An error occurred: " + error);
            console.log("Response text: " + xhr.responseText);
        }
    });
}

var categories = [];

function loadCatSelect() {
    var catSelect = document.getElementById('categoryFilter');
    for (var i = 0; i < categories.length; i++) {
        var option = document.createElement("option");
        option.text = categories[i].cat;
        option.value = categories[i].cat;
        catSelect.add(option);
    }
}


function loadCats() {
    $.ajax({
        type: "POST",
        url: "tables/loadProducts.php?action=getCats",
        dataType: 'json',
        success: function (response) {
            categories = response;
            loadCatSelect();
            //   console.log(categories);
        },
        error: function (xhr, status, error) {
            console.error("An error occurred: " + error);
            console.log("Response text: " + xhr.responseText);
        }
    });
}


function getPermission() {
    $.ajax({
        type: "POST",
        url: "tables/inventoryData.php?action=getPermission",
        dataType: 'json',
        success: function (response) {
            stockPermission = response;
            // console.log(stockPermission);
            loadItems();
        },
        error: function (xhr, status, error) {
            console.error("An error occurred: " + error);
            console.log("Response text: " + xhr.responseText);
        }
    });
}



function editStock(id) {
    for (let i = 0; i < inventoryData.length; i++) {
        if (inventoryData[i].id == id) {
            document.getElementById("editID").value = inventoryData[i].id;
            document.getElementById("editName").value = inventoryData[i].name;
            document.getElementById("editCat").value = inventoryData[i].category;
            document.getElementById("editStock").value = inventoryData[i].stock;
        }
    }
}



function addStock() {
    var amount = parseInt(document.getElementById('editAmount').value);
    if (amount < 1) {
        Swal.fire({
            icon: "error",
            title: "Invalid Quantity",
            text: "Quantity must be 1 or more!"
        });
    } else {
        Swal.fire({
            title: "Add Stocks?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, add it!"
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: "Added!",
                    text: amount + " stocks has ben added!",
                    icon: "success"
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById("editStockForm").submit();
                    }
                });
            }
        });
    }

}

function printInventory(onhandOnly){
  window.open(`printInventory.php?onhand=${onhandOnly}`, '_blank').focus();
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



var table = $("#add-row").DataTable();
function loadItems() {
    var category = document.getElementById("categoryFilter").value;
    $.ajax({
        url: "tables/inventoryData.php?action=getInventory",
        type: "POST",
        data: {
            categorySort: category
        },
        dataType: 'json',
        success: function (response) {
            var data = response.data;
            // console.log(data);
            table.clear().draw();
            $.each(data, function (index, value) {
                if (stockPermission == 1) {
                    table.row.add([
                        value.productID,
                        value.productName,
                        value.category,
                        value.totalStock,
                        value.retailPrice,
                        value.sellingPrice,
                        '<div class="form-button-action" style="display:flex; gap:10px"><button title="" class="btn btn-success btn-sm" data-original-title="Edit Task" class="btn btn-primary btn-round ms-auto" data-bs-toggle="modal" data-bs-target="#editStockModal" type="button" onclick = "editStock(' + value.productID + ')">Add</button></div>'
                    ]).draw(false);
                }
                else {
                    table.row.add([
                        value.productID,
                        value.productName,
                        value.category,
                        value.totalStock,
                        value.retailPrice,
                        value.sellingPrice,
                        ''
                    ]).draw(false);
                }

            });
        },
        error: function (xhr, status, error) {
            console.error("AJAX error: " + status + " - " + error);
            console.log("Response text: " + xhr.responseText);
        }
    });
}
$(document).ready(function () {
    getPermission();
    loadCats();
    setInterval(fetchProductData, 10000);

    fetchProductData();

    loadItems();


    $("#categoryFilter").change(function () {
        loadItems();
    })


    $("#editcancel").click(function (e) {
        swal("", {
            buttons: false,
            timer: 100,
        }).then(() => {
            $("#editStockModal").modal('hide');
        });
    });

    $("#editcancel").click(function (e) {
        swal("", {
            buttons: false,
            timer: 100,
        }).then(() => {
            $("#editStockModal").modal('hide');
        });
    });


});