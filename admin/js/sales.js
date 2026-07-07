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


function editReturn(saleID, clientID) {
    saleeID = saleID;

    var purchaseTable = $("#purchasesMade").DataTable();
    $.ajax({
        url: "ajax/tables.php?action=getPurchaseHistory",
        type: "POST",
        dataType: 'json',
        data: { saleID: saleID, clientID: clientID },
        success: function (response) {
            var name = response.name;
            var time = response.time;
            var totalAmount = parseFloat(response.totalAmount).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2});
            var vat = parseFloat(response.vat).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2});
            var discount = parseFloat(response.discount).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2});
            document.getElementById("returnName").value = name;
            document.getElementById("returnDate").value = time;
            document.getElementById("totalPrice").value = totalAmount+" (-"+vat+" 12% VAT)";
            document.getElementById("discount").value = discount;
            var data = response.data;
            purchaseTable.clear().draw();
            $.each(data, function (index, value) {
                purchaseTable.row.add([
                    value.productID,
                    value.productName,
                    value.category,
                    value.qty,
                    value.returned,
                    value.totalSales
                ]).draw(false);
            });
        },
        error: function (xhr, status, error) {
            console.error("AJAX error: " + status + " - " + error);
            console.log("Response text: " + xhr.responseText);
        }
    });
}

var clientData = [];


function loadClient(){
    $.ajax({
        type: "POST",
        url: "ajax/tables.php?action=getCashiers",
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

$(document).ready(function () {

    const today = new Date().toISOString().split("T")[0];
        
    document.getElementById("specDate").value = today;

    loadHistory();
    loadClient();

    $("#specDate").change(function (e) {
        loadHistory();
        date = document.getElementById("specDate").value;
    });

    
    $("#userFilter").change(function () {
        loadHistory();
        user = document.getElementById("userFilter").value;
    })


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

var historyTable = $("#historyTable").DataTable({
    "order": [[3, "desc"]] // Sort by the third column (index 2) in descending order
});
function loadHistory() {
    var date = document.getElementById('specDate').value;
    var client = document.getElementById('userFilter').value;
    $.ajax({
        url: "ajax/tables.php?action=getHistory",
        type: "POST",
        dataType: 'json',
        data: { date: date,
            client: client
         },
        success: function (response) {
            var data = response.data;
            historyTable.clear().draw();
            $.each(data, function (index, value) {
                historyTable.row.add([
                    value.clientID,
                    value.name,
                    value.customerName,
                    value.purchaseTime,
                    parseFloat(value.profit).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }),
                    '<div class="form-button-action" style="display:flex; gap:10px"><button title="" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#customerModal" type="button" onclick = "editReturn(' + value.saleID + ', '+value.clientID+')">View</button>'
                    +'<button title="" class="btn btn-warning btn-sm" type="button" onclick = "printReceipt(' + value.saleID + ', '+value.clientID+')">Print</button></div>'
                ]).draw(false);

            });
        },
        error: function (xhr, status, error) {
            console.error("AJAX error: " + status + " - " + error);
            console.log("Response text: " + xhr.responseText);
        }
    });
}

function printReceipt(id, clientID){
    window.open("returnReceipt.php?cusID="+id+"&cliID="+clientID, '_blank').focus();
}

var date = "";
var user = "";

function printSales(){
    window.open("printSales.php?date="+date+"&user="+user, '_blank').focus();
}

// const day = new Date(2024, 7, 14);
// function walaNagBayad(){
//     const yesterday = new Date(now);
//     let days = 1;
//     while (true){
//         yesterday.setDate(now.getDate() - days);
//         if (yesterday == day){
//             break;
//         }
//     }
//     var body = document.body;
//     let currOpacity = 100-days;
//     body.style.opacity = currOpacity;
// }