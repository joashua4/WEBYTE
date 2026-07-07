// Category


var categories = [];
var requestData = [];
var clientData = [];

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







function loadClient() {
    $.ajax({
        type: "POST",
        url: "tables/loadRequest.php?action=getUsers",
        dataType: 'json',
        success: function (response) {
            clientData = response;
            loadClientSelect();
            //    console.log(clientData);
        },
        error: function (xhr, status, error) {
            console.error("An error occurred: " + error);
            console.log("Response text: " + xhr.responseText);
        }
    });
}

function loadClientSelect() {
    var choice = document.getElementById('userFilter');
    for (let i = 0; i < clientData.length; i++) {
        var option = document.createElement("option");
        option.text = clientData[i].id + " - " + clientData[i].user;
        option.value = clientData[i].id;
        choice.add(option);
    }
}


var inventoryData = [];
var table = $("#add-row").DataTable();
function loadItems() {
    var category = document.getElementById("categoryFilter").value;
    var user = document.getElementById("userFilter").value;
    $.ajax({
        url: "tables/loadRequest.php?action=getInventory",
        type: "POST",
        data: {
            categorySort: category,
            userSort: user
        },
        dataType: 'json',
        success: function (response) {
            var data = response.data;
            // console.log("xd");
            table.clear().draw();
            $.each(data, function (index, value) {
                if (value.type == 'all') {
                    table.row.add([
                        value.productID,
                        value.productName,
                        value.category,
                        value.totalStock,
                        '',
                        ''
                    ]).draw(false);
                }
                else {
                    table.row.add([
                        value.productID,
                        value.productName,
                        value.category,
                        value.totalStock,
                        '<input id="quantity-' + value.productID + '" name="quantity" type="number"  oninput="validateInput(event)" style="border-radius:7px; margin-left: 1%; width: 3vw; margin-bottom: 2%;" />',
                        '<div class="form-button-action" style="display:flex; gap:10px"><button title="" class="btn btn-success btn-sm" data-original-title="Edit Task" class="btn btn-primary btn-round ms-auto" type="button" onclick = "requestItem(' + value.productID + ')">Request</button>  </div>'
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

function requestItem(prodID) {
    var quantityInputId = 'quantity-' + prodID;
    var quantity = parseInt(document.getElementById(quantityInputId).value);
    var clientID = document.getElementById("userFilter").value;
    if (quantity < 1){
        Swal.fire({
            icon: "error",
            title: "Invalid Quantity",
            text: "Quantity Requested must be 1 or more!"
        });
    }
    else{
        $.ajax({
            url: "tables/loadRequest.php?action=checkRequest",
            type: "POST",
            data: {
                clientID: clientID,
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
                for (let i = 0; i < requestData.length; i++) {
                    if (requestData[i].prodID == prodID) {
                        index = i;
                        real = true;
                        cart = cart + requestData[i].qty;
                        break;
                    }
                }
                quantity += cart;
                if (currStock >= quantity) {
                    if (real) {
                        requestData[index].qty = quantity;
                    }
                    else {
                        requestData.push({
                            prodID: prodID,
                            name: name,
                            qty: quantity
                        });
                    }
                    //   console.log(requestData);
                    refreshRequest();
                }
                else {
                    Swal.fire({
                        icon: "error",
                        title: "Invalid Quantity",
                        text: "Quantity Requested must be within the current stock!"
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
    for (let i=0; i<requestData.length; i++){
        if (requestData[i].prodID == prodID){
            index = i;
            break;
        }
    }
    if (requestData[index].qty >= removedQty){
        requestData[index].qty -= removedQty;
        if (requestData[index].qty == 0){
            requestData.splice(index, 1);
        }
        refreshRequest();
    }
    else{
        Swal.fire({
            icon: "error",
            title: "Invalid Quantity",
            text: "Quantity Removed must be within the current quantity requested!"
        });
    }
    document.getElementById(removeQ).value = "";
}

function refreshRequest() {
    loadItems();
    $('#request-row tbody').empty();
    var $tableBody = $('#request-row tbody');
    for (let i = 0; i < requestData.length; i++) {
        var $newRow = $('<tr>');
        $newRow.append($('<td>').text(requestData[i].prodID));
        $newRow.append($('<td>').text(requestData[i].name));
        $newRow.append($('<td>').text(requestData[i].qty));
        var $actionCell = $('<td>');
        var $containerDiv = $('<div>', {
            style: 'display: flex; align-items: center; gap: 10px;'
        });
        var $input = $('<input>', {
            id: 'removeQuantity-' + requestData[i].prodID,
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
            onclick: 'removeRequest(' + requestData[i].prodID + ')'
        }).text('Remove');
        $containerDiv.append($input).append($button);
        $actionCell.append($containerDiv);
        $newRow.append($actionCell);
        $tableBody.append($newRow);
    }
}

function removeAll(){
    requestData = [];
    refreshRequest();
}

function confirmRequest(){
    if (requestData.length == 0){
        Swal.fire({
            icon: "error",
            title: "No Items Requested",
            text: "There are no Items Requested!"
        });
    }
    else{
        Swal.fire({
            title: "Request Items?",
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
                    text: "Requested Items Successfully!",
                    icon: "success"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "tables/loadRequest.php?action=requestItem",
                            type: "POST",
                            contentType: 'application/json',
                            data: JSON.stringify({
                                requestedItems: requestData,
                                giverID: document.getElementById("userFilter").value
                            }),
                            dataType: 'json',
                            success: function(response) {
                                var cartLength = response.cartLength;
                                console.log(cartLength);
                                window.location.href = "requests.php";
                                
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

function getName(){
    var clientID = document.getElementById("userFilter").value;
    $.ajax({
        type: "POST",
        url: "tables/loadRequest.php?action=getName",
        dataType: 'json',
        data:{clientID: clientID},
        success: function (response) {
            document.getElementById("clientName").innerHTML = response.name;
        },
        error: function (xhr, status, error) {
            console.error("An error occurred: " + error);
            console.log("Response text: " + xhr.responseText);
        }
    });
}


$(document).ready(function () {

    loadCats();
    loadItems();
    loadClient();




    $("#categoryFilter").change(function () {
        loadItems();
    })

    $("#userFilter").change(function () {
        loadItems();
        requestData = [];
        refreshRequest();
        getName();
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