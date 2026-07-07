var removeID;
$(document).ready(function () {
    var removedTable = $("#removed-row").DataTable({
        "order": [[2, "desc"]] // Sort by the third column (index 2) in descending order
    });

    setInterval(loadRemoved, 5000);
    loadRemoved();


    function loadRemoved() {
        $.ajax({
          url: "ajax/requestData.php?action=getRemoved",
          type: "POST",
          dataType: 'json',
          success: function (response) {
            var data = response.data;
            removedTable.clear().draw();
            $.each(data, function (index, value) {
              if (value.status == 'Pending'){
                var rowNode = removedTable.row.add([
                  value.name,
                  value.removeID,
                  value.time,
                  value.status,
                  value.note,
                  '<div class="form-button-action" style="display:flex; gap:10px"><button title="" class="btn btn-warning btn-sm" data-original-title="Edit Task" class="btn btn-primary btn-round ms-auto" data-bs-toggle="modal"  data-bs-target="#removedModal" type="button" onclick = "viewRemoved(' + value.removeID + ')">View</button></div>'
                ]).draw(false).node();
                  $(rowNode).addClass('status-pending');
              }
              else if (value.status == 'Approved'){
                var rowNode = removedTable.row.add([
                  value.name,
                  value.removeID,
                  value.time,
                  value.status,
                  value.note,
                  '<div class="form-button-action" style="display:flex; gap:10px">'+
                  '<button title="" class="btn btn-info btn-sm" data-original-title="Edit Task" class="btn btn-primary btn-round ms-auto" data-bs-toggle="modal"  data-bs-target="#removedModal" type="button" onclick = "viewRemovedd(' + value.removeID + ')">View</button>'+
                  '<button title="" class="btn btn-success btn-sm" type="button" onclick = "printRemoval(' + value.removeID + ')">Print</button>'+
                  '</div>'
                ]).draw(false).node();
                $(rowNode).addClass('status-delivered');
                
              }
              else if (value.status == 'Denied'){
                var rowNode = removedTable.row.add([
                  value.name,
                  value.removeID,
                  value.time,
                  value.status,
                  value.note,
                  '<div class="form-button-action" style="display:flex; gap:10px">'+
                  '<button title="" class="btn btn-info btn-sm" data-original-title="Edit Task" class="btn btn-primary btn-round ms-auto" data-bs-toggle="modal"  data-bs-target="#removedModal" type="button" onclick = "viewRemovedd(' + value.removeID + ')">View</button>'+
                  '</div>'
                ]).draw(false).node();
                $(rowNode).addClass('status-denied');
              }
                
            });
          },
          error: function (xhr, status, error) {
            console.error("AJAX error: " + status + " - " + error);
            console.log("Response text: " + xhr.responseText);
          }
        });
      }
      $("#removeCancel").click(function (e) {
        swal("", {
          buttons: false,
          timer: 100,
        }).then(() => {
          $("#removedModal").modal('hide');
        });
      });
    
      $("#removeExit").click(function (e) {
        swal("", {
          buttons: false,
          timer: 100,
        }).then(() => {
          $("#removedModal").modal('hide');
        });
      });
})

function viewRemoved(remID){
    removeID = remID;
    document.getElementById("approveButt").style.display = "block";
    document.getElementById("denyButt").style.display = "block";
    var removeTable = $("#removedTable").DataTable();
    $.ajax({
      url: "ajax/requestData.php?action=getRemove",
      type: "POST",
      dataType: 'json',
      data: {removeID: remID},
      success: function (response) {
        var data = response.data;
        removeTable.clear().draw();
        $.each(data, function (index, value) {
          removeTable.row.add([
            value.productID,
            value.productName,
            value.category,
            value.drNum,
            value.supplier,
            value.qtyReq,
            value.qtyRemoved,
          ]).draw(false);
  
        });
      },
      error: function (xhr, status, error) {
        console.error("AJAX error: " + status + " - " + error);
        console.log("Response text: " + xhr.responseText);
      }
    });
}

function printRemoval(removeID){
  window.open("rma.php?remID=" + removeID, '_blank').focus();
}


function viewRemovedd(remID){
    removeID = remID;
    document.getElementById("approveButt").style.display = "none";
    document.getElementById("denyButt").style.display = "none";
    var removeTable = $("#removedTable").DataTable();
    $.ajax({
      url: "ajax/requestData.php?action=getRemove",
      type: "POST",
      dataType: 'json',
      data: {removeID: remID},
      success: function (response) {
        var data = response.data;
        removeTable.clear().draw();
        $.each(data, function (index, value) {
          removeTable.row.add([
            value.productID,
            value.productName,
            value.category,
            value.drNum,
            value.supplier,
            value.qtyReq,
            value.qtyRemoved,
          ]).draw(false);
  
        });
      },
      error: function (xhr, status, error) {
        console.error("AJAX error: " + status + " - " + error);
        console.log("Response text: " + xhr.responseText);
      }
    });
}

function approveRemoval(){
    Swal.fire({
        title: "Approve and Remove Items?",
        text: "You won't be able to retrieve this",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes!"
      }).then((result) => {
        if (result.isConfirmed) {
          Swal.fire({
            title: "Success!",
            text: "Request has been approved!",
            icon: "success"
          }).then((result) => {
            if (result.isConfirmed) {
              $.ajax({
                url: "ajax/requestData.php?action=approveRemoval",
                type: "POST",
                data: {removeID: removeID},
                dataType: 'json',
                success: function (response) {
                  // var cartLength = response.cartLength;
                  // console.log(cartLength);
                  window.location.href = "requests.php";
  
                },
                error: function (xhr, status, error) {
                  console.error("An error occurred: " + error);
                  console.log("Response text: " + xhr.responseText);
                }
              });
            }
          });
        }
      });
}
function denyRemoval(){
    Swal.fire({
        title: "Deny Removal Request?",
        text: "You won't be able to retrieve this",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes!"
      }).then((result) => {
        if (result.isConfirmed) {
          Swal.fire({
            title: "Success!",
            text: "Request has been denied!",
            icon: "success"
          }).then((result) => {
            if (result.isConfirmed) {
              $.ajax({
                url: "ajax/requestData.php?action=denyRemoval",
                type: "POST",
                data: {removeID: removeID},
                dataType: 'json',
                success: function (response) {
                  // var cartLength = response.cartLength;
                  // console.log(cartLength);
                  window.location.href = "requests.php";
  
                },
                error: function (xhr, status, error) {
                  console.error("An error occurred: " + error);
                  console.log("Response text: " + xhr.responseText);
                }
              });
            }
          });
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