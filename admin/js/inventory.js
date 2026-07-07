// Category


var categories = [];


function loadCatSelect(){
    var catSelect = document.getElementById('categoryFilter');
    for (var i = 0; i < categories.length; i++) {
        var option = document.createElement("option");
        option.text = categories[i].cat;
        option.value = categories[i].cat;
        catSelect.add(option);
    }
}


function loadCats(){
    $.ajax({
        type: "POST",
        url: "ajax/loadProducts.php?action=getCats",
          dataType: 'json',
        success: function(response) {
          categories = response;
          loadCatSelect();
        //   console.log(categories);
        },
        error: function(xhr, status, error) {
          console.error("An error occurred: " + error);
          console.log("Response text: " + xhr.responseText);
        }
      });
}




var clientData = [];


function loadClient(){
    $.ajax({
        type: "POST",
        url: "ajax/loadInventory.php?action=getUsers",
          dataType: 'json',
        success: function(response) {
            clientData = response;
            loadClientSelect();
           console.log(clientData);
        },
        error: function(xhr, status, error) {
          console.error("An error occurred: " + error);
          console.log("Response text: " + xhr.responseText);
        }
      });
}

function loadClientSelect(){
    var choice = document.getElementById('userFilter');
    for (let i = 0; i < clientData.length; i++) {
        var option = document.createElement("option");
        option.text = clientData[i].id + " - " + clientData[i].user;
        option.value = clientData[i].id;
        choice.add(option);
    }
}


var inventoryData = [];

function fetchProductData(prodID, userID) {
    $.ajax({
        type: "POST",
        url: "ajax/loadInventory.php?action=getInventoryData",
        data: {
            clientID: userID,
            prodID: prodID
        }, dataType: 'json',
        success: function (response) {

            inventoryData = response;
            console.log(inventoryData);
            editStock(prodID, userID);
        },
        error: function (xhr, status, error) {
            console.error("An error occurred: " + error);
            console.log("Response text: " + xhr.responseText);
        }
    });
}



function editStock(prodID, userID) {
    console.log(inventoryData);
    console.log(prodID + " " + userID);
    for (let i = 0; i < inventoryData.length; i++) {

        if (inventoryData[i].id == prodID && inventoryData[i].clientID == userID) {

            document.getElementById("editID").value = inventoryData[i].id;
            document.getElementById("editName").value = inventoryData[i].name;
            document.getElementById("editCat").value = inventoryData[i].category;
            document.getElementById("editStock").value = inventoryData[i].stock;
            document.getElementById('editCliID').value = inventoryData[i].clientID;
        }
    }

}

function addStock() {
    var amount = parseInt(document.getElementById('editAmount').value);
    if (Number.isNaN(amount)) {
        Swal.fire({
            icon: "error",
            title: "Invalid Quantity",
            text: "Enter the Quantity to Continue!"
        });
    }
    else {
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

}

function removeStock() {
    var amount = parseInt(document.getElementById('editAmount').value);
    var oldAmount = parseInt(document.getElementById("editStock").value);
    if (Number.isNaN(amount)) {
        Swal.fire({
            icon: "error",
            title: "Invalid Quantity",
            text: "Enter the Quantity to Continue!"
        });
    }
    else {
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


function printInventory(){
    window.open("printInventory.php", '_blank').focus();
}

$(document).ready(function () {
    var table = $("#add-row").DataTable();
    loadCats();
    loadItems();
    loadClient();


    function loadItems() {
        var category = document.getElementById("categoryFilter").value;
        var user = document.getElementById("userFilter").value;
        $.ajax({
            url: "ajax/loadInventory.php?action=getInventory",
            type: "POST",
            data: {
                categorySort: category,
                userSort: user
            },
            dataType: 'json',
            success: function (response) {
                var data = response.data;
                table.clear().draw();
                $.each(data, function (index, value) {
                    let retail = parseFloat(value.retailPrice);
                    let selling = parseFloat(value.sellingPrice);
                    let stock = parseInt(value.totalStock);
                    if (value.type == 'all') {
                        table.row.add([
                            value.productID,
                            value.productName,
                            value.category,
                            stock.toLocaleString('en-US', { minimumFractionDigits: 0, maximumFractionDigits: 0 }),
                            retail.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }),
                            selling.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }),
                            ''
                        ]).draw(false);
                    }
                    else {
                        table.row.add([
                            value.productID,
                            value.productName,
                            value.category,
                            stock.toLocaleString('en-US', { minimumFractionDigits: 0, maximumFractionDigits: 0 }),
                            retail.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }),
                            selling.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }),
                            '<div class="form-button-action" style="display:flex; gap:10px"><button title="" class="btn btn-success btn-sm" data-original-title="Edit Task" class="btn btn-primary btn-round ms-auto" data-bs-toggle="modal" data-bs-target="#editStockModal" type="button" onclick = "fetchProductData(' + value.productID + ', ' + user + ')">Edit</button>  </div>'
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


    $("#categoryFilter").change(function () {
        loadItems();
    })

    $("#userFilter").change(function () {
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