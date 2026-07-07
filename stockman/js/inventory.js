var inventoryData = [];

var categories = [];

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

function loadCatSelect(){
    var catSelect = document.getElementById('categoryFilter');
    for (var i = 0; i < categories.length; i++) {
    var option = document.createElement("option");
    option.text = categories[i].cat;
    option.value = categories[i].cat;
    catSelect.add(option);
}
}

function returnItem(id) {
    for (let i = 0; i < inventoryData.length; i++) {
        if (inventoryData[i].id == id) {
            document.getElementById("returnID").value = inventoryData[i].id;
            document.getElementById("returnName").value = inventoryData[i].name;
            document.getElementById("returnCat").value = inventoryData[i].category;
            document.getElementById("returnStock").value = inventoryData[i].stock;

        }
    }
}



function printInventory(onhandOnly){
  window.open(`printInventory.php?onhand=${onhandOnly}`, '_blank').focus();
}


function returnCheck() {
    var amount = parseInt(document.getElementById('returnAmount').value);
    var oldAmount = parseInt(document.getElementById("returnStock").value);
    // console.log((amount+oldAmount));
    if (amount < 1) {
        Swal.fire({
            icon: "error",
            title: "Invalid Quantity",
            text: "Quantity must be 1 or more!"
        });
    } else {
        if (amount > oldAmount) {
            Swal.fire({
                icon: "error",
                title: "Invalid Quantity",
                text: "Quantity must be within the current Stock!"
            });
        } else {
            Swal.fire({
                title: "Return Stocks?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, return it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: "Returned Item!",
                        text: amount + " stocks has been returned!",
                        icon: "success"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            document.getElementById("returnStockForm").submit();
                        }
                    });
                }
            });
        }

    }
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
                        document.getElementById('editType').value = "add";
                        document.getElementById("editStockForm").submit();
                    }
                });
            }
        });
    }

}

function removeStock() {
    var amount = parseInt(document.getElementById('editAmount').value);
    var oldAmount = parseInt(document.getElementById("editStock").value);
    if (amount < 1) {
        Swal.fire({
            icon: "error",
            title: "Invalid Quantity",
            text: "Quantity must be 1 or more!"
        });
    } else {
        if (amount > oldAmount) {
            Swal.fire({
                icon: "error",
                title: "Invalid Quantity",
                text: "Quantity must be within the current Stock!"
            });
        } else {
            Swal.fire({
                title: "Remove Stocks?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, remove it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: "Removed!",
                        text: amount + " stocks has ben removed!",
                        icon: "success"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            document.getElementById('editType').value = "remove";
                            document.getElementById("editStockForm").submit();
                        }
                    });
                }
            });
        }

    }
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
$(document).ready(function () {
    var table = $("#add-row").DataTable();
    loadCats();
    loadItems();
    fetchProductData();
    setInterval(fetchProductData, 5000);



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
                    table.row.add([
                        value.productID,
                        value.productName,
                        value.category,
                        value.supplier,
                        value.totalStock,
                        value.retailPrice,
                        value.sellingPrice,
                        '<div class="form-button-action" style="display:flex; gap:10px"><button title="" class="btn btn-info btn-sm" data-original-title="Edit Task" class="btn btn-primary btn-round ms-auto" data-bs-toggle="modal" data-bs-target="#returnRowModal" type="button" onclick="returnItem(' + value.productID + ')"> Edit   </button></div>'
                    ]).draw(false);
                });
            },
            error: function (xhr, status, error) {
                console.error("AJAX error: " + status + " - " + error);
                console.log("Response text: " + xhr.responseText);
            }
        });
    }


    $("#categoryFilter").change(function () {
        loadItems();
    })




    $("#returncancel").click(function (e) {
        swal("", {
            buttons: false,
            timer: 100,
        }).then(() => {
            $("#returnRowModal").modal('hide');
        });
    });

    $("#returnexit").click(function (e) {
        swal("", {
            buttons: false,
            timer: 100,
        }).then(() => {
            $("#returnRowModal").modal('hide');
        });
    });
    //end Return Modal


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

