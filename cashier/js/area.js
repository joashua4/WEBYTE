// Category


var categories = [];
var areaData = [];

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


var inventoryData = [];
var table = $("#add-row").DataTable();
function loadItems() {
    var category = document.getElementById("categoryFilter").value;
    $.ajax({
        url: "tables/loadArea.php?action=getInventory",
        type: "POST",
        data: {
            categorySort: category
        },
        dataType: 'json',
        success: function (response) {
            var data = response.data;
            // console.log("xd");
            table.clear().draw();
            $.each(data, function (index, value) {
                    table.row.add([
                        value.productID,
                        value.productName,
                        value.category,
                        value.totalStock,
                        '<input id="quantity-' + value.productID + '" name="quantity" type="number"  oninput="validateInput(event)" style="border-radius:7px; margin-left: 1%; width: 3vw; margin-bottom: 2%;" />',
                        '<div class="form-button-action" style="display:flex; gap:10px"><button title="" class="btn btn-success btn-sm" data-original-title="Edit Task" class="btn btn-primary btn-round ms-auto" type="button" onclick = "addToCart(' + value.productID + ')">Add</button>  </div>'
                    ]).draw(false);
            });
        },
        error: function (xhr, status, error) {
            console.error("AJAX error: " + status + " - " + error);
            console.log("Response text: " + xhr.responseText);
        }
    });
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

function validateInput(event) {
    const input = event.target;
    input.value = input.value.replace(/[^0-9]/g, '');
}

function addToCart(prodID) {
    var quantityInputId = 'quantity-' + prodID;
    var quantity = parseInt(document.getElementById(quantityInputId).value);
    if (quantity < 1){
        Swal.fire({
            icon: "error",
            title: "Invalid Quantity",
            text: "Quantity added must be 1 or more!"
        });
    }
    else{
        $.ajax({
            url: "tables/loadArea.php?action=checkCart",
            type: "POST",
            data: {
                prodID: prodID
            },
            dataType: 'json',
            success: function (response) {
                var currStock = response.stock;
                var name = response.name;
                // console.log(name);
                // console.log(currStock);
                var cart = 0;
                var real = false;
                var index = 0;
                for (let i = 0; i < areaData.length; i++) {
                    if (areaData[i].prodID == prodID) {
                        index = i;
                        real = true;
                        cart = cart + areaData[i].qty;
                        break;
                    }
                }
                quantity += cart;
                if (currStock >= quantity) {
                    if (real) {
                        areaData[index].qty = quantity;
                    }
                    else {
                        areaData.push({
                            prodID: prodID,
                            name: name,
                            qty: quantity
                        });
                    }
                    //   console.log(areaData);
                    refresharea();
                }
                else {
                    Swal.fire({
                        icon: "error",
                        title: "Invalid Quantity",
                        text: "Quantity added must be within the current stock!"
                    });
                }
                document.getElementById(quantityInputId).value = "";
            },
            error: function (xhr, status, error) {
                console.error("AJAX error: " + status + " - " + error);
                console.log("Response text: " + xhr.responseText);
            }
        });
    
    }
    
}


function removearea(prodID){
    var removeQ = 'removeQuantity-' + prodID;
    var removedQty = parseInt(document.getElementById(removeQ).value);
    let index = 0;
    for (let i=0; i<areaData.length; i++){
        if (areaData[i].prodID == prodID){
            index = i;
            break;
        }
    }
    if (areaData[index].qty >= removedQty){
        areaData[index].qty -= removedQty;
        if (areaData[index].qty == 0){
            areaData.splice(index, 1);
        }
        refresharea();
    }
    else{
        Swal.fire({
            icon: "error",
            title: "Invalid Quantity",
            text: "Quantity Removed must be within the current quantity added!"
        });
    }
    document.getElementById(removeQ).value = "";
}

function refresharea() {
    loadItems();
    $('#area-row tbody').empty();
    var $tableBody = $('#area-row tbody');
    for (let i = 0; i < areaData.length; i++) {
        var $newRow = $('<tr>');
        $newRow.append($('<td>').text(areaData[i].prodID));
        $newRow.append($('<td>').text(areaData[i].name));
        $newRow.append($('<td>').text(areaData[i].qty));
        var $actionCell = $('<td>');
        var $containerDiv = $('<div>', {
            style: 'display: flex; align-items: center; gap: 10px;'
        });
        var $input = $('<input>', {
            id: 'removeQuantity-' + areaData[i].prodID,
            name: 'quantity',
            type: 'number',
            oninput: 'validateInput(event)',
            style: 'border-radius: 7px; width: 3vw;'
        });
        var $button = $('<button>', {
            title: '',
            class: 'btn btn-danger btn-sm',
            'data-original-title': 'Edit Task',
            type: 'button',
            onclick: 'removearea(' + areaData[i].prodID + ')'
        }).text('Remove');
        $containerDiv.append($input).append($button);
        $actionCell.append($containerDiv);
        $newRow.append($actionCell);
        $tableBody.append($newRow);
    }
}

function removeAll(){
    areaData = [];
    refresharea();
}

function confirmarea(){
    var employee = document.getElementById("empName").value;
    if (areaData.length == 0){
        Swal.fire({
            icon: "error",
            title: "No Items In Cart",
            text: "There are no Items Added to Cart!"
        });
    }
    else{
        if (employee == ""){
            Swal.fire({
                icon: "error",
                title: "Enter Name",
                text: "Enter the Employee name to proceed!"
            });
        }
        else{
            Swal.fire({
                title: "Dispatch Items To Area?",
                text: "Are you sure",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes!"
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: "Success!",
                        text: "Successfully Dispatched Area!",
                        icon: "success"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            
                            $.ajax({
                                url: "tables/loadArea.php?action=checkout",
                                type: "POST",
                                contentType: 'application/json',
                                data: JSON.stringify({
                                    cart: areaData,
                                    employee: employee
                                }),
                                dataType: 'json',
                                success: function(response) {
                                    var cartLength = response.cartLength;
                                    console.log(cartLength);
                                    window.location.href = "area.php";
                                    
                                },
                                error: function(xhr, status, error) {
                                    console.error("An error occurred: " + error);
                                    console.log("Response text: " + xhr.responseText);
                                }
                            });
                        }
                    });
                }
            });
        }
      
    }
}


$(document).ready(function () {

    loadCats();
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