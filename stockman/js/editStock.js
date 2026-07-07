
var categories = [];
var removedData = [];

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
        url: "tables/edit.php?action=getInventory",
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
                '<div class="form-button-action" style="display:flex; gap:10px"><button title="" class="btn btn-success btn-sm" data-original-title="Edit Task" class="btn btn-primary btn-round ms-auto" type="button" onclick = "removeItem(' + value.productID + ')">Remove</button>  </div>'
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

function removeItem(prodID) {
    var quantityInputId = 'quantity-' + prodID;
    var quantity = parseInt(document.getElementById(quantityInputId).value);
    console.log(quantity);
    if (quantity < 1){
        Swal.fire({
            icon: "error",
            title: "Invalid Quantity",
            text: "Quantity Removed must be 1 or more!"
        });
    }
    else{
        $.ajax({
            url: "tables/edit.php?action=checkRemoval",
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
                for (let i = 0; i < removedData.length; i++) {
                    if (removedData[i].prodID == prodID) {
                        index = i;
                        real = true;
                        cart = cart + removedData[i].qty;
                        break;
                    }
                }
                quantity += cart;
                if (currStock >= quantity) {
                    if (real) {
                        removedData[index].qty = quantity;
                    }
                    else {
                        removedData.push({
                            prodID: prodID,
                            name: name,
                            qty: quantity
                        });
                    }
                    //   console.log(removedData);
                    refreshRequest();
                }
                else {
                    Swal.fire({
                        icon: "error",
                        title: "Invalid Quantity",
                        text: "Quantity Removed must be within the current stock!"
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


function removeRequest(prodID){
    var removeQ = 'removeQuantity-' + prodID;
    var removedQty = parseInt(document.getElementById(removeQ).value);
    let index = 0;
    for (let i=0; i<removedData.length; i++){
        if (removedData[i].prodID == prodID){
            index = i;
            break;
        }
    }
    if (removedData[index].qty >= removedQty){
        removedData[index].qty -= removedQty;
        if (removedData[index].qty == 0){
            removedData.splice(index, 1);
        }
        refreshRequest();
    }
    else{
        Swal.fire({
            icon: "error",
            title: "Invalid Quantity",
            text: "Quantity Removed must be within the current quantity!"
        });
    }
    document.getElementById(removeQ).value = "";
}

function refreshRequest() {
    loadItems();
    $('#request-row tbody').empty();
    var $tableBody = $('#request-row tbody');
    for (let i = 0; i < removedData.length; i++) {
        var $newRow = $('<tr>');
        $newRow.append($('<td>').text(removedData[i].prodID));
        $newRow.append($('<td>').text(removedData[i].name));
        $newRow.append($('<td>').text(removedData[i].qty));
        var $actionCell = $('<td>');
        var $containerDiv = $('<div>', {
            style: 'display: flex; align-items: center; gap: 10px;'
        });
        var $input = $('<input>', {
            id: 'removeQuantity-' + removedData[i].prodID,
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
            onclick: 'removeRequest(' + removedData[i].prodID + ')'
        }).text('Remove');
        $containerDiv.append($input).append($button);
        $actionCell.append($containerDiv);
        $newRow.append($actionCell);
        $tableBody.append($newRow);
    }
}

function removeAll(){
    removedData = [];
    refreshRequest();
}

function confirmRequest(){
    var note = document.getElementById("note").value;

    if (removedData.length == 0){
        Swal.fire({
            icon: "error",
            title: "No Items Removed",
            text: "There are no Items Removed!"
        });
    }
    else{
        Swal.fire({
            title: "Remove Items?",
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
                    text: "Sent Removal Request To Admin!",
                    icon: "success"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "tables/edit.php?action=removeItem",
                            type: "POST",
                            contentType: 'application/json',
                            data: JSON.stringify({
                                removedData: removedData,
                                note: note
                            }),
                            dataType: 'json',
                            success: function(response) {
                                var cartLength = response.cartLength;
                                console.log(cartLength);
                                window.location.href = "editStock.php";
                                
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



$(document).ready(function () {
    loadCats();
    loadItems();
    $("#categoryFilter").change(function () {
        loadItems();
    })
});