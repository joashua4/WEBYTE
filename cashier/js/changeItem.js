var saleeID = 0;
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

//deny


function updateArea(id) {
    for (let i = 0; i < returnData.length; i++) {
        if (returnData[i].retID == id) {
            document.getElementById('returnID').value = returnData[i].retID;
            document.getElementById('returnProdID').value = returnData[i].prodID;
            document.getElementById('returnName').value = returnData[i].prodName;
            document.getElementById('returnCat').value = returnData[i].cat;
            document.getElementById('returnQty').value = returnData[i].qty;
            document.getElementById('returnTime').value = returnData[i].time;
        }
    }
}


function editReturn(saleID) {
    saleeID = saleID;
    returnedItems = [];
    
    refreshRequest();
    loadPos();
    var purchaseTable = $("#purchasesMade").DataTable();
    $.ajax({
        url: "tables/tables.php?action=getPurchaseHistory",
        type: "POST",
        dataType: 'json',
        data: { saleID: saleID },
        success: function (response) {
            var name = response.name;
            var time = response.time;
            document.getElementById("returnName").value = name;
            document.getElementById("returnDate").value = time;
            var data = response.data;
            purchaseTable.clear().draw();
            $.each(data, function (index, value) {
                purchaseTable.row.add([
                    value.productID,
                    value.productName,
                    value.category,
                    value.qty,
                    value.totalSales,
                    '<div style="display:flex; gap:1vw;"><input id="returnID-' + value.productID + '" name="quantity" type="number"  oninput="validateInput(event)" style="border-radius:7px; margin-left: 1%; width: 3vw; margin-bottom: 2%;" />' +
                    '<button title="" class="btn btn-success btn-sm" type="button" onclick = "returnItem(' + value.productID + ')">Return</button></div>'
                ]).draw(false);
            });
        },
        error: function (xhr, status, error) {
            console.error("AJAX error: " + status + " - " + error);
            console.log("Response text: " + xhr.responseText);
        }
    });
}


var returnedItems = [];
function returnItem(prodID) {
    var quantityInputId = 'returnID-' + prodID;
    var quantity = parseInt(document.getElementById(quantityInputId).value);
    if (Number.isNaN(quantity)) {
        Swal.fire({
            icon: "error",
            title: "Invalid Quantity",
            text: "Enter a Quantity to Return!"
        });
    }
    else {
        $.ajax({
            url: "tables/tables.php?action=checkReturn",
            type: "POST",
            dataType: 'json',
            data: { saleID: saleeID, prodID: prodID },
            success: function (response) {
                var name = response.name;
                var category = response.category;
                var price = response.price;
                var qtyPurchased = response.qty;
                var index = 0;
                var returned = 0;
                var real = false;
                for (let i = 0; i < returnedItems.length; i++) {
                    if (returnedItems[i].prodID == prodID) {
                        real = true;
                        returned += returnedItems[i].qty;
                        index = i;
                    }
                }
                quantity += returned;
                if (qtyPurchased >= quantity) {
                    if (real) {
                        returnedItems[index].qty = quantity;
                    }
                    else {
                        returnedItems.push({
                            prodID: prodID,
                            name: name,
                            category: category,
                            price: price,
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
                        text: "Quantity must be within the purchased quantity!"
                    });
                }
            },
            error: function (xhr, status, error) {
                console.error("AJAX error: " + status + " - " + error);
                console.log("Response text: " + xhr.responseText);
            }
        });
        document.getElementById(quantityInputId).value = "";
    }


}

function refreshRequest() {
    $('#returnedItemsTable tbody').empty();
    var $tableBody = $('#returnedItemsTable tbody');
    var total = 0;
    for (let i = 0; i < returnedItems.length; i++) {
        let price = returnedItems[i].price * returnedItems[i].qty;
        total += price;
        var $newRow = $('<tr>');
        $newRow.append($('<td>').text(returnedItems[i].prodID));
        $newRow.append($('<td>').text(returnedItems[i].name));
        $newRow.append($('<td>').text(returnedItems[i].category));
        $newRow.append($('<td>').text(returnedItems[i].qty));
        $tableBody.append($newRow);
    }
    document.getElementById("totalPriceReturned").value = parseFloat(total).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2});;
}

function loadPos(){
    cart = [];
    loadCatalog();
    refreshCart();
    $('#posReturnedItems tbody').empty();
    var $tableBody = $('#posReturnedItems tbody');
    for (let i = 0; i < returnedItems.length; i++) {
        var $newRow = $('<tr>');
        $newRow.append($('<td>').text(returnedItems[i].prodID));
        $newRow.append($('<td>').text(returnedItems[i].name));
        $newRow.append($('<td>').text(returnedItems[i].category));
        $newRow.append($('<td>').text(returnedItems[i].qty));
        $tableBody.append($newRow);
    }
}

function validateInput(event) {
    const input = event.target;
    input.value = input.value.replace(/[^0-9]/g, '');
}

$(document).ready(function () {

    const today = new Date().toISOString().split("T")[0];
        
    document.getElementById("specDate").value = today;




    $("#customerExit").click(function (e) {
        swal("", {
            buttons: false,
            timer: 100,
        }).then(() => {
            $("#customerModal").modal('hide');
        });
    });
    $("#changeItem").click(function (e) {
        if (returnedItems.length == 0) {
            Swal.fire({
                icon: "error",
                title: "Can't Change Item",
                text: "You Must Return at least 1 Item to Change!"
            });
        }
        else {
            swal("", {
                buttons: false,
                timer: 100,
            }).then(() => {
                $("#customerModal").modal('hide');
                $("#posModal").modal('show');
                loadPos();
            });
        }

    });

    $("#customerClose").click(function (e) {
        swal("", {
            buttons: false,
            timer: 100,
        }).then(() => {
            $("#customerModal").modal('hide');
        });
    });

    $("#posClose").click(function (e) {
        swal("", {
            buttons: false,
            timer: 100,
        }).then(() => {
            $("#posModal").modal('hide');
        });
    });
    $("#posExit").click(function (e) {
        swal("", {
            buttons: false,
            timer: 100,
        }).then(() => {
            $("#posModal").modal('hide');
        });
    });

    //end update Modal
});


loadHistory();

$("#specDate").change(function (e) {
    loadHistory();
     date = document.getElementById("specDate").value;
});

var historyTable = $("#historyTable").DataTable({
    "order": [[1, "desc"]] // Sort by the third column (index 2) in descending order
});
function loadHistory() {
    var date = document.getElementById('specDate').value;
        if (date == ""){
          var today = new Date();
        var yyyy = today.getFullYear();
        var mm = String(today.getMonth() + 1).padStart(2, '0');
        var dd = String(today.getDate()).padStart(2, '0');
        date = yyyy + '-' + mm + '-' + dd;
    }
    $.ajax({
        url: "tables/tables.php?action=getHistory",
        type: "POST",
        dataType: 'json',
        data: { date: date },
        success: function (response) {
            var data = response.data;
            historyTable.clear().draw();
            $.each(data, function (index, value) {
                historyTable.row.add([
                    value.customerName,
                    value.purchaseTime,
                    value.profit,
                    '<div class="form-button-action" style="display:flex; gap:10px"><button title="" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#customerModal" type="button" onclick = "editReturn(' + value.saleID + ')">View</button>'
                    +'<button title="" class="btn btn-warning btn-sm" type="button" onclick = "printReceipt(' + value.saleID + ')">Print</button></div>'
                ]).draw(false);

            });
        },
        error: function (xhr, status, error) {
            console.error("AJAX error: " + status + " - " + error);
            console.log("Response text: " + xhr.responseText);
        }
    });
}

function changeChange(event){
    const input = event.target;
    if ((input.value.match(/\./g) || []).length > 1) {
        input.value = input.value.replace(/\.+$/, "");
    }
    calculateTotal();
}

function calculateTotal(){
    var totalPrice = 0;
    for (let i=0; i<cart.length; i++){
        totalPrice += cart[i].total;
    }
    var budget = 0;
    for (let i = 0; i < returnedItems.length; i++) {
        let price = returnedItems[i].price * returnedItems[i].qty;
        budget += price;
    }
    document.getElementById("totalBudget").value = budget.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2});;
    document.getElementById("posDeetsBudget").value = budget.toFixed(2);

    document.getElementById("posDeetsTotPrice").value = totalPrice.toFixed(2);
    document.getElementById("totalPricePos").value = totalPrice.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2});
    var remaining = totalPrice - budget;
    document.getElementById("posDeetsRemaining").value = remaining.toFixed(2);

    var payment = parseFloat(document.getElementById("posDeetsPayment").value);
    if (Number.isNaN(payment)){
        payment = 0;
    }
    var change = payment - remaining;
    document.getElementById("posDeetsChange").value = change.toFixed(2);
}

function loadCatalog(){
    var posTable = $("#pos-row").DataTable();
    $.ajax({
        url: "tables/tables.php?action=getPos",
        type: "POST",
        dataType: 'json',
        data: {saleID: saleeID},
        success: function (response) {
            var name = response.name;
            document.getElementById("posDeetsCusName").value = name;
            var data = response.data;
            posTable.clear().draw();
            $.each(data, function (index, value) {
                posTable.row.add([
                    value.productID,
                    value.productName,
                    value.category,
                    value.sellingPrice,
                    value.totalStock,
                    '<input id="posId-' + value.productID + '" name="quantity" type="number"  oninput="validateInput(event)" style="border-radius:7px; margin-left: 1%; width: 3vw; margin-bottom: 2%;" />',
                    '<div class="form-button-action" style="display:flex; gap:10px"><button title="" class="btn btn-success btn-sm" type="button" onclick = "addToCart(' + value.productID + ')">Add</button></div>'
                ]).draw(false);

            });
        },
        error: function (xhr, status, error) {
            console.error("AJAX error: " + status + " - " + error);
            console.log("Response text: " + xhr.responseText);
        }
    });
}

var cart = [];
function addToCart(prodID) {
    var quantityInputId = 'posId-' + prodID;
    var quantity = parseInt(document.getElementById(quantityInputId).value);
    // console.log(quantity)
    if (Number.isNaN(quantity)) {
        Swal.fire({
            icon: "error",
            title: "Invalid Quantity",
            text: "Enter a Quantity to Cart!"
        });
    }
    else {
        $.ajax({
            url: "tables/tables.php?action=checkCart",
            type: "POST",
            dataType: 'json',
            data: {prodID: prodID },
            success: function (response) {
                var name = response.name;
                var price = response.price;
                var currStock = response.stock;
                var index = 0;
                var totalCart = 0;
                var real = false;
                for (let i = 0; i < cart.length; i++) {
                    if (cart[i].prodID == prodID) {
                        real = true;
                        totalCart += cart[i].qty
                        index = i;
                    }
                }
                quantity += totalCart;
                if (currStock >= quantity) {
                    let totalPrice = price * quantity;
                    if (real) {
                        cart[index].qty = quantity;
                        cart[index].total = totalPrice;
                    }
                    else {
                        cart.push({
                            prodID: prodID,
                            name: name,
                            total: totalPrice,
                            qty: quantity
                        });
                    }
                    //   console.log(requestData);
                    refreshCart();
                }
                else {
                    Swal.fire({
                        icon: "error",
                        title: "Invalid Quantity",
                        text: "Quantity must be within the current Stock!"
                    });
                }
            },
            error: function (xhr, status, error) {
                console.error("AJAX error: " + status + " - " + error);
                console.log("Response text: " + xhr.responseText);
            }
        });
        document.getElementById(quantityInputId).value = "";
    }
}

function refreshCart(){
    console.log(cart);
    loadCatalog();
    calculateTotal();
    $('#posTable tbody').empty();
    var $tableBody = $('#posTable tbody');
    for (let i = 0; i < cart.length; i++) {
        var $newRow = $('<tr>');
        $newRow.append($('<td>').text(cart[i].prodID));
        $newRow.append($('<td>').text(cart[i].name));
        $newRow.append($('<td>').text(cart[i].qty));
        $newRow.append($('<td>').text(cart[i].total));
        $tableBody.append($newRow);
    }
}

function checkOut(){
    var remaining = parseFloat(document.getElementById("posDeetsRemaining").value);
    if (cart.length == 0){
        Swal.fire({
            icon: "error",
            title: "No Items In Cart",
            text: "There are no Items in Cart!"
        });
    }
    else{
        if (remaining < 0){
            Swal.fire({
                icon: "error",
                title: "Cannot return Item",
                text: "The Total Price must be equal or greater than the Budget!"
            });
        }
        else{
            var payment = parseFloat(document.getElementById("posDeetsPayment").value);
            if (Number.isNaN(payment)){
                Swal.fire({
                    icon: "error",
                    title: "Invalid Payment",
                    text: "Enter Payment to Proceed!"
                }); 
            }
            else{
                if (payment < 0){
                    Swal.fire({
                        icon: "error",
                        title: "Invalid Payment",
                        text: "Payment Must not be 1 or more!"
                    });
                }
                else{
                    var remaining = parseFloat(document.getElementById("posDeetsRemaining").value);
                    var change = document.getElementById("posDeetsChange").value;
                    if (payment < remaining){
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
                                        console.log(cart);
                                        $.ajax({
                                            url: "tables/tables.php?action=checkout",
                                            type: "POST",
                                            contentType: 'application/json',
                                            data: JSON.stringify({
                                                cart: cart,
                                                returnedItems: returnedItems,
                                                saleID: saleeID,
                                                payment: payment,
                                                change: change,
                                                remaining: remaining
                                            }),
                                            dataType: 'json',
                                            success: function(response) {
                                                var cusID = response.cusID;
                                                // window.location.href = "sales.php";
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
                                        console.log(cart);
                                        $.ajax({
                                            url: "tables/tables.php?action=checkout",
                                            type: "POST",
                                            contentType: 'application/json',
                                            data: JSON.stringify({
                                                cart: cart,
                                                returnedItems: returnedItems,
                                                saleID: saleeID,
                                                payment: payment,
                                                change: change,
                                                remaining: remaining
                                            }),
                                            dataType: 'json',
                                            success: function(response) {
                                                var cusID = response.cusID;
                                                // console.log(cartLength);
                                                window.location.href = "sales.php";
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
  
}
var date = "";
function printSales(){
    window.open("printSales.php?date="+date).focus();
}
function printReceipt(id){
    window.open("returnReceipt.php?cusID=" + id, '_blank').focus();
}