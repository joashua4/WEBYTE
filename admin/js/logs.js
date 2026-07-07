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

var clientData = [];


function loadClient() {
    $.ajax({
        type: "POST",
        url: "ajax/loadInventory.php?action=getUsers",
        dataType: 'json',
        success: function (response) {
            clientData = response;
            loadClientSelect();
            console.log(clientData);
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


function viewArea(areaID, clientID) {
    var areaTablee = $("#areaDetailsTable").DataTable();

    $.ajax({
        url: "ajax/logData.php?action=getAreas",
        type: "POST",
        dataType: 'json',
        data: {
            areaID: areaID,
            clientID: clientID
        },
        success: function (response) {
            var name = response.employeeName;
            var time = response.time;
            var areaId = response.areaID;
            document.getElementById("areaID").value = areaId;
            document.getElementById("areaName").value = name;
            document.getElementById("areaTime").value = time;
            // console.log(areaData);
            // updateArea(areaID);

            var data = response.data;
            areaTablee.clear().draw();
            $.each(data, function (index, value) {
                areaTablee.row.add([
                    value.productID,
                    value.productName,
                    value.category,
                    value.qty,
                    value.returned
                ]).draw(false);
            });
        },
        error: function (xhr, status, error) {
            console.error("AJAX error: " + status + " - " + error);
            console.log("Response text: " + xhr.responseText);
        }
    });
}

function printArea(id, clientID) {
    window.open("printArea.php?areaID=" + id + "&clientID=" + clientID, '_blank').focus();
}

function viewRequest(requestID) {
    var requestDetailsTable = $("#VSentDetailsTable").DataTable();
    $.ajax({
        url: "ajax/logData.php?action=getRequestData",
        type: "POST",
        dataType: 'json',
        data: { requestID: requestID },
        success: function (response) {
            var name = response.name;
            var time = response.time;
            var reqID = response.id;
            var status = response.status;
            document.getElementById("VsentName").value = name;
            document.getElementById("VsentTime").value = time;
            document.getElementById("VsentID").value = reqID;
            document.getElementById("VsentStatus").value = status;
            var data = response.data;
            requestDetailsTable.clear().draw();
            $.each(data, function (index, value) {
                requestDetailsTable.row.add([
                    value.productID,
                    value.productName,
                    value.category,
                    value.qtyReq,
                    value.qtyGiven
                ]).draw(false);
            });
        },
        error: function (xhr, status, error) {
            console.error("AJAX error: " + status + " - " + error);
            console.log("Response text: " + xhr.responseText);
        }
    });
}

function printReq(reqID) {
    window.open("approveReq.php?reqID=" + reqID, '_blank').focus();

}

function printLogs() {
    window.open("printLogs.php", '_blank').focus();

}

$(document).ready(function () {
    const today = new Date().toISOString().split("T")[0];

    document.getElementById("specDate").value = today;
    document.getElementById("dateFilter").value = today;
    var areaTable = $("#area-row").DataTable({
        "order": [
            [3, "desc"],
        ],
        "lengthMenu": [[5, 10, 25, 50, 100], [5, 10, 25, 50, 100]] // Sort by the third column (index 2) in descending order
    });
    var logTable = $("#log-row").DataTable({
        "order": [
            [1, "desc"]
        ],
        "lengthMenu": [[5, 10, 25, 50, 100], [5, 10, 25, 50, 100]]
    }

    );
    var requestTable = $("#request-row").DataTable({
        "order": [
            [3, "desc"]
        ],
        "lengthMenu": [[5, 10, 25, 50, 100], [5, 10, 25, 50, 100]]
    }

    );

    loadLog();
    loadArea();
    loadRequests();
    loadClient();

    function loadArea() {
        var date = document.getElementById("dateFilter").value;
        $.ajax({
            url: "ajax/logData.php?action=getArea",
            type: "POST",
            dataType: 'json',
            data:{
                date: date
            },
            success: function (response) {
                var data = response.data;
                areaTable.clear().draw();
                $.each(data, function (index, value) {
                    areaTable.row.add([
                        value.clientID,
                        value.name,
                        value.employeeName,
                        value.time,
                        value.status,
                        '<div style="display:flex; gap: 0.5vw;"><div class="form-button-action" style="display:flex; gap:10px"><button title="" class="btn btn-warning btn-sm" data-original-title="Edit Task" class="btn btn-primary btn-round ms-auto" data-bs-toggle="modal"  data-bs-target="#updateRowModal" type="button" onclick = "viewArea(' + value.areaID + ', ' + value.clientID + ')">View</button></div>' +
                        '<div class="form-button-action" style="display:flex; gap:10px"><button title="" class="btn btn-success btn-sm" data-original-title="Edit Task" class="btn btn-primary btn-round ms-auto" type="button" onclick = "printArea(' + value.areaID + ', ' + value.clientID + ')">Print</button></div></div>'
                    ]).draw(false);
                });
            },
            error: function (xhr, status, error) {
                console.error("AJAX error: " + status + " - " + error);
                console.log("Response text: " + xhr.responseText);
            }
        });
    }



    $("#specDate").change(function (e) {
        loadLog();
    });

    $("#dateFilter").change(function (e) {
        loadArea();
    });

    function loadLog() {
        var user = document.getElementById("userFilter").value;
        var date = document.getElementById("specDate").value;
        $.ajax({
            url: "ajax/logData.php?action=getLogs",
            type: "POST",
            dataType: 'json',
            data: {
                user: user,
                date: date
            },
            success: function (response) {
                var data = response.data;
                // console.log(data);
                logTable.clear().draw();
                $.each(data, function (index, value) {

                    logTable.row.add([
                        value.clientName,
                        value.actionMade,
                        value.action,

                    ]).draw(false);


                });
            },
            error: function (xhr, status, error) {
                console.error("AJAX error: " + status + " - " + error);
                console.log("Response text: " + xhr.responseText);
            }
        });
    }

    $("#userFilter").change(function () {
        loadLog();
    })

    function loadRequests() {
        $.ajax({
            url: "ajax/logData.php?action=getRequests",
            type: "POST",
            dataType: 'json',
            success: function (response) {
                var data = response.data;
                // console.log(data);
                requestTable.clear().draw();
                $.each(data, function (index, value) {
                    if (value.status != 'Pending') {
                        requestTable.row.add([
                            value.requestID,
                            value.requesterName,
                            value.giverName,
                            value.time,
                            value.status,
                            '<div style="display:flex; gap: 0.5vw;"><div class="form-button-action" style="display:flex; gap:10px"><button title="" class="btn btn-warning btn-sm" data-original-title="Edit Task" class="btn btn-primary btn-round ms-auto" data-bs-toggle="modal"  data-bs-target="#requestModal" type="button" onclick = "viewRequest(' + value.requestID + ')">View</button></div>' +
                            '<div class="form-button-action" style="display:flex; gap:10px"><button title="" class="btn btn-success btn-sm" data-original-title="Edit Task" class="btn btn-primary btn-round ms-auto" type="button" onclick = "printReq(' + value.requestID + ')">Print</button></div></div>'


                        ]).draw(false);
                    }
                    else {
                        requestTable.row.add([
                            value.requestID,
                            value.requesterName,
                            value.giverName,
                            value.time,
                            value.status,
                            '<div style="display:flex; gap: 0.5vw;"><div class="form-button-action" style="display:flex; gap:10px"><button title="" class="btn btn-warning btn-sm" data-original-title="Edit Task" class="btn btn-primary btn-round ms-auto" data-bs-toggle="modal"  data-bs-target="#requestModal" type="button" onclick = "viewRequest(' + value.requestID + ')">View</button></div></div>'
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



    $("#areaCancel").click(function (e) {
        swal("", {
            buttons: false,
            timer: 100,
        }).then(() => {
            $("#updateRowModal").modal('hide');
        });
    });
    $("#areaExit").click(function (e) {
        swal("", {
            buttons: false,
            timer: 100,
        }).then(() => {
            $("#updateRowModal").modal('hide');
        });
    });
    $("#requestCancel").click(function (e) {
        swal("", {
            buttons: false,
            timer: 100,
        }).then(() => {
            $("#requestModal").modal('hide');
        });
    });
    $("#requestExit").click(function (e) {
        swal("", {
            buttons: false,
            timer: 100,
        }).then(() => {
            $("#requestModal").modal('hide');
        });
    });
});