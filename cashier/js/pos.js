// Category


var categories = [];
var posData = [];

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
        url: "tables/loadPos.php?action=getInventory",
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
                        value.sellingPrice,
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
            url: "tables/loadPos.php?action=checkCart",
            type: "POST",
            data: {
                prodID: prodID
            },
            dataType: 'json',
            success: function (response) {
                var currStock = response.stock;
                var name = response.name;
                var price = response.price;
                // console.log(name);
                // console.log(currStock);
                var cart = 0;
                var real = false;
                var index = 0;
                for (let i = 0; i < posData.length; i++) {
                    if (posData[i].prodID == prodID) {
                        index = i;
                        real = true;
                        cart = cart + posData[i].qty;
                        break;
                    }
                }
                quantity += cart;
                if (currStock >= quantity) {
                    if (real) {
                        posData[index].qty = quantity;
                    }
                    else {
                        posData.push({
                            prodID: prodID,
                            name: name,
                            qty: quantity,
                            price: price
                        });
                    }
                    
                    //   console.log(posData);
                    refreshpos();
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


function removepos(prodID){
    var removeQ = 'removeQuantity-' + prodID;
    var removedQty = parseInt(document.getElementById(removeQ).value);
    let index = 0;
    for (let i=0; i<posData.length; i++){
        if (posData[i].prodID == prodID){
            index = i;
            break;
        }
    }
    if (posData[index].qty >= removedQty){
        posData[index].qty -= removedQty;
        if (posData[index].qty == 0){
            posData.splice(index, 1);
        }
        refreshpos();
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

function refreshpos() {
    loadItems();
    $('#cart-row tbody').empty();
    var $tableBody = $('#cart-row tbody');
    var total = 0;
    for (let i = 0; i < posData.length; i++) {
        var price = (posData[i].price * posData[i].qty).toFixed(2);
        total += posData[i].price * posData[i].qty;
        
        var $newRow = $('<tr>');
        $newRow.append($('<td>').text(i+1));
        $newRow.append($('<td>').text(posData[i].name));
        $newRow.append($('<td>').text(posData[i].qty));
        $newRow.append($('<td>').text(parseFloat(price).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2})));
        var $actionCell = $('<td>');
        var $containerDiv = $('<div>', {
            style: 'display: flex; align-items: center; gap: 10px;'
        });
        var $input = $('<input>', {
            id: 'removeQuantity-' + posData[i].prodID,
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
            onclick: 'removepos(' + posData[i].prodID + ')'
        }).text('Remove');
        $containerDiv.append($input).append($button);
        $actionCell.append($containerDiv);
        $newRow.append($actionCell);
        $tableBody.append($newRow);
    }
    document.getElementById("total").value = total.toFixed(2);
    checkCheck();
}

function validatePay(event) {
    const input = event.target;
    if ((input.value.match(/\./g) || []).length > 1) {
        input.value = input.value.replace(/\.+$/, "");
    }
    checkCheck();
}

function checkCheck(){
    var payment = parseFloat(document.getElementById("payment").value);
    // console.log(payment);
    var change = document.getElementById("change");
    var total = parseFloat(document.getElementById("total").value);
    if (Number.isNaN(payment)){
        payment = 0;
    }
    change.value = (payment - total).toFixed(2);

}

function removeAll(){
    posData = [];
    refreshpos();
}

function confirmpos(){
    var customer = document.getElementById("cusName").value;
    if (posData.length == 0){
        Swal.fire({
            icon: "error",
            title: "No Items In Cart",
            text: "There are no Items Added to Cart!"
        });
    }
    else{
        if (customer == ""){
            Swal.fire({
                icon: "error",
                title: "Enter Name",
                text: "Enter the Customer name to proceed!"
            });
        }
        else{
            var total = parseFloat(document.getElementById("total").value);
            var payment = parseFloat(document.getElementById("payment").value);
            var change = document.getElementById("change").value;
            if (payment < 1){
                Swal.fire({
                    icon: "error",
                    title: "Invalid Payment"
                });
            }
            else{
                if (payment < total){
                    Swal.fire({
                        title: "Insufficient Payment, Continue Purchase as Discount?",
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
                                text: "Items Successfully Purchased!",
                                icon: "success"
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    $.ajax({
                                        url: "tables/loadPos.php?action=checkout",
                                        type: "POST",
                                        contentType: 'application/json',
                                        data: JSON.stringify({
                                            cart: posData,
                                            customer: customer,
                                            total: total,
                                            payment:payment,
                                            change: change
                                        }),
                                        dataType: 'json',
                                        success: function(response) {
                                            var cusID = response.cusID;
                                            printReceipt(cusID);
                                            window.location.href = "pos.php";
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
                else{
                    Swal.fire({
                        title: "Finalize Purchase?",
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
                                text: "Items Successfully Purchased!",
                                icon: "success"
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    $.ajax({
                                        url: "tables/loadPos.php?action=checkout",
                                        type: "POST",
                                        contentType: 'application/json',
                                        data: JSON.stringify({
                                            cart: posData,
                                            customer: customer,
                                            total: total,
                                            payment:payment,
                                            change: change
                                        }),
                                        dataType: 'json',
                                        success: function(response) {
                                            var cusID = response.cusID;
                                            printReceipt(cusID);
                                            // console.log(cartLength);
                                            window.location.href = "pos.php";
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
      
    }
}

function printReceipt(id){
    window.open("receipt.php?cusID=" + id, '_blank').focus();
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