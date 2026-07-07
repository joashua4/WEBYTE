
var returnData = [];


function getReturns(returnID) {
  $.ajax({
    url: "tables/requestData.php?action=getReturns",
    type: "POST",
    dataType: 'json',
    data: { returnID: returnID },
    success: function (response) {
      returnData = response;
      updateItem(returnID);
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

//deny

function denyItem(id) {
  Swal.fire({
    title: "Deny Request?",
    text: "You won't be able to retrieve this",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Yes, deny it!"
  }).then((result) => {
    if (result.isConfirmed) {
      Swal.fire({
        title: "Success!",
        text: "Stock request has been denied!",
        icon: "success"
      }).then((result) => {
        if (result.isConfirmed) {
          document.getElementById("denyRequestID").value = id;
          document.getElementById("denyForm").submit();
        }
      });
    }
  });
}


function updateItem(id) {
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

function deliverItem() {
  var qty = parseInt(document.getElementById("returnQty").value);
  var delivered = parseInt(document.getElementById("returnDelivered").value);
  if (Number.isNaN(delivered) || delivered < 1) {
    Swal.fire({
      icon: "error",
      title: "Invalid Quantity",
      text: "Quantity returned must not be empty!"
    });
  }
  else {
    if (delivered > qty) {
      Swal.fire({
        icon: "error",
        title: "Invalid Quantity",
        text: "Quantities delivered must be within the quantity returned!"
      });
    }
    else {
      Swal.fire({
        title: "Set Return Status to Delivered?",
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
            text: delivered + " stocks for " + document.getElementById('returnName').value + " has been added!",
            icon: "success"
          }).then((result) => {
            if (result.isConfirmed) {
              document.getElementById("returnForm").submit();
            }
          });
        }
      });
    }
  }


}

var sentData = [];
var receivedData = [];
var givenData = [];

function viewSent(requestID) {
  sentData = [];
  var requestDetailsTable = $("#VSentDetailsTable").DataTable();
  $.ajax({
    url: "tables/requestData.php?action=getSentData",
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

function viewReceived(requestID) {
  var requestDetailsTable = $("#VrequestDetailsTable").DataTable();
  $.ajax({
    url: "tables/requestData.php?action=getReceivedData",
    type: "POST",
    dataType: 'json',
    data: { requestID: requestID },
    success: function (response) {
      var name = response.name;
      var time = response.time;
      var reqID = response.id;
      var status = response.status;
      document.getElementById("VrecName").value = name;
      document.getElementById("VrecTime").value = time;
      document.getElementById("VrecID").value = reqID;
      document.getElementById("VrecStatus").value = status;
      var data = response.data;
      requestDetailsTable.clear().draw();
      $.each(data, function (index, value) {
        requestDetailsTable.row.add([
          value.productID,
          value.productName,
          value.category,
          value.qtyReq,
          value.qtyGiven,
          value.qtyReceived
        ]).draw(false);
      });
    },
    error: function (xhr, status, error) {
      console.error("AJAX error: " + status + " - " + error);
      console.log("Response text: " + xhr.responseText);
    }
  });
}


function editReceived(requestID) {
  givenData = [];
  receivedData = [];
  document.getElementById("recID").value = requestID;
  $.ajax({
    url: "tables/requestData.php?action=getReceivedData",
    type: "POST",
    dataType: 'json',
    data: { requestID: requestID },
    success: function (response) {
      receivedData = response.receivedData;
      givenData = response.receivedData;
      // console.log(receivedData);
      loadReceivedData();
      loadGivenData();
      loadCatalog();
    },
    error: function (xhr, status, error) {
      console.error("AJAX error: " + status + " - " + error);
      console.log("Response text: " + xhr.responseText);
    }
  });
}

function loadReceivedData() {
  $('#requestDetailsTable tbody').empty();
  var $tableBody = $('#requestDetailsTable tbody');
  for (let i = 0; i < receivedData.length; i++) {
    var $newRow = $('<tr>');
    $newRow.append($('<td>').text(receivedData[i].id));
    $newRow.append($('<td>').text(receivedData[i].name));
    $newRow.append($('<td>').text(receivedData[i].cat));
    $newRow.append($('<td>').text(receivedData[i].qtyReq));
    $tableBody.append($newRow);
  }
}

function loadGivenData() {
  $('#requestGivenTable tbody').empty();
  // console.log(givenData)
  var $tableBody = $('#requestGivenTable tbody');
  for (let i = 0; i < givenData.length; i++) {
    var $newRow = $('<tr>');
    $newRow.append($('<td>').text(givenData[i].id));
    $newRow.append($('<td>').text(givenData[i].name));
    $newRow.append($('<td>').text(givenData[i].cat));
    $newRow.append($('<td>').text(givenData[i].qtyReq).attr('id', 'recGiveID-'+givenData[i].id));
    var $actionCell = $('<td>');
    var $containerDiv = $('<div>', {
      style: 'display: flex; align-items: center; gap: 10px;'
    });
    var $input = $('<input>', {
      id: 'removeQuantity-' + givenData[i].id,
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
      onclick: 'removeRequest(' + givenData[i].id + ')'
    }).text('Remove');
    $containerDiv.append($input).append($button);
    $actionCell.append($containerDiv);
    $newRow.append($actionCell);
    $tableBody.append($newRow);
  }
}

function removeRequest(prodID) {
  var quantityInputId = 'removeQuantity-' + prodID;
  var quantity = parseInt(document.getElementById(quantityInputId).value);
  // console.log(quantity);
  var index = 0;
  for (let i=0; i<givenData.length; i++){
    if (givenData[i].id == prodID){
      index = i;
      break;
    }
  }
  if (givenData[index].qtyReq > quantity){
    givenData[index].qtyReq -= quantity;
  }
  else if (givenData[index].qtyReq == quantity){
    givenData.splice(index, 1);
  }
  else{
    Swal.fire({
      icon: "error",
      title: "Invalid Quantity",
      text: "Quantity Removed must be within the current quantity added!"
    });
  }
  loadGivenData();
  loadCatalog();
  document.getElementById(quantityInputId).value = "";
}

function addGiven(prodID) {
  var quantityInputId = 'catID-' + prodID;
  var quantity = parseInt(document.getElementById(quantityInputId).value);
  var totalQty = quantity;
  var index = 0;
  var real = false;
  for (let i=0; i<givenData.length; i++){
    if (givenData[i].id == prodID){
      real = true;
      index = i;
      totalQty += parseInt(givenData[i].qtyReq);
    }
  }
  $.ajax({
    url: "tables/requestData.php?action=checkGiven",
    type: "POST",
    dataType: 'json',
    data: {
      prodID: prodID
    },
    success: function (response) {
      var stocks = response.stock;
      var name = response.name;
      var cat = response.cat;
      if (stocks < totalQty){
        Swal.fire({
            icon: "error",
            title: "Invalid Quantity",
            text: "Quantity Given must be within the current stock!"
        });
      }
      else{
        if (real){
          givenData[index].qtyReq = totalQty;
        }
        else{
          givenData.push({
            id: prodID,
            name: name,
            cat: cat,
            qtyReq: totalQty
        });
        }
        loadGivenData();
        loadCatalog();
      }
      document.getElementById(quantityInputId).value = "";
    },
    error: function (xhr, status, error) {
      console.error("AJAX error: " + status + " - " + error);
      console.log("Response text: " + xhr.responseText);
    }
  });
}


function loadCatalog() {
  var posTable = $("#pos-row").DataTable();
  $.ajax({
    url: "tables/requestData.php?action=getCatalog",
    type: "POST",
    dataType: 'json',
    success: function (response) {
      var data = response.data;
      posTable.clear().draw();
      $.each(data, function (index, value) {
        posTable.row.add([
          value.productID,
          value.productName,
          value.category,
          value.sellingPrice,
          value.totalStock,
          '<input id="catID-' + value.productID + '" name="quantity" type="number"  oninput="validateInput(event)" style="border-radius:7px; margin-left: 1%; width: 3vw; margin-bottom: 2%;" />',
          '<div class="form-button-action" style="display:flex; gap:10px"><button title="" class="btn btn-success btn-sm" type="button" onclick = "addGiven(' + value.productID + ')">Add</button></div>'
        ]).draw(false);

      });
    },
    error: function (xhr, status, error) {
      console.error("AJAX error: " + status + " - " + error);
      console.log("Response text: " + xhr.responseText);
    }
  });
}


function approveRec() {
  // // var requestID = document.getElementById("recID").value;
  // console.log(requestID);
  var valid = true;

  // Third validation: Check stock availability with AJAX requests
  let ajaxCallsRemaining = givenData.length;

  for (let i = 0; i < givenData.length; i++) {
    $.ajax({
      url: "tables/requestData.php?action=checkStock",
      type: "POST",
      dataType: 'json',
      data: { productID: givenData[i].id },
      success: function (response) {
        var currStock = parseInt(response.stocks);
        console.log(givenData);
        // console.log(givenData[i].id+". "+currStock);
        // console.log(givenData[i].id+". "+givenData[i].qtyReq);
        if (currStock < givenData[i].qtyReq) {
          valid = false;
        }
        ajaxCallsRemaining--;
        if (ajaxCallsRemaining === 0) {
          finalizeApproval(valid);
        }
      },
      error: function (xhr, status, error) {
        console.error("AJAX error: " + status + " - " + error);
        console.log("Response text: " + xhr.responseText);
        ajaxCallsRemaining--;
        if (ajaxCallsRemaining === 0) {
          finalizeApproval(valid);
        }
      }
    });
  }
}

function finalizeApproval(valid) {
  if (!valid) {
    Swal.fire({
      icon: "error",
      title: "Invalid Quantity",
      text: "Quantities given must be within the current stocks!"
    });
    loadCatalog();
    return;
  }

  Swal.fire({
    title: "Approve and Give Items?",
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
          var requestID = document.getElementById("recID").value;
          $.ajax({
            url: "tables/requestData.php?action=approveReceived",
            type: "POST",
            contentType: 'application/json',
            data: JSON.stringify({
              givenData: givenData,
              requestID: requestID
            }),
            dataType: 'json',
            success: function (response) {
              var cartLength = response.cartLength;
              window.location.href = "request.php";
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

function validateInput(event) {
  const input = event.target;
  input.value = input.value.replace(/[^0-9]/g, '');
}

function printRequest() {
  var requestID = document.getElementById("VrecID").value;
  window.open("approveReq.php?reqID=" + requestID, '_blank').focus();
}

function printSent() {
  var requestID = document.getElementById("VsentID").value;
  window.open("approveReq.php?reqID=" + requestID, '_blank').focus();
}

function printRemoval(removeID){
  window.open("rma.php?remID=" + removeID, '_blank').focus();
}



function deny() {
  Swal.fire({
    title: "Deny Request?",
    text: "You won't be able to revert this?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Yes!"
  }).then((result) => {
    if (result.isConfirmed) {
      Swal.fire({
        title: "Denied!",
        text: "You have successfully denied the request!",
        icon: "success"
      }).then((result) => {
        if (result.isConfirmed) {
          var requestID = document.getElementById("recID").value;
          $.ajax({
            url: "tables/requestData.php?action=denyReceived",
            type: "POST",
            data: { requestID: requestID },
            success: function () {
              console.log("asd");
              window.location.href = "request.php";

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

function editSent(requestID) {
  var requestDetailsTable = $("#sentDetailsTable").DataTable();

  sentData = [];
  $.ajax({
    url: "tables/requestData.php?action=getSentData",
    type: "POST",
    dataType: 'json',
    data: { requestID: requestID },
    success: function (response) {
      var name = response.name;
      var time = response.time;
      var reqID = response.id;
      document.getElementById("sentName").value = name;
      document.getElementById("sentTime").value = time;
      document.getElementById("sentID").value = reqID;
      var data = response.data;
      sentData = response.sentData;
      // console.log(sentData);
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

function confirmSent() {
    Swal.fire({
      title: "Confirm and Finish Request?",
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
          text: "Request has been confirmed!",
          icon: "success"
        }).then((result) => {
          if (result.isConfirmed) {
            var requestID = document.getElementById("sentID").value;
            $.ajax({
              url: "tables/requestData.php?action=confirmSent",
              type: "POST",
              data: {requestID: requestID},
              dataType: 'json',
              success: function (response) {
                // var cartLength = response.cartLength;
                // console.log(cartLength);
                window.location.href = "request.php";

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

function viewRemoved(removeID){
  var removeTable = $("#removedTable").DataTable();
  $.ajax({
    url: "tables/requestData.php?action=getRemove",
    type: "POST",
    dataType: 'json',
    data: {removeID: removeID},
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


$(document).ready(function () {

  function reverseString(str) {
    return str.split("").reverse().join("");
}
  var returnTable = $("#return-row").DataTable({
    "order": [[4, "desc"]] // Sort by the third column (index 2) in descending order
  });
  var receivedTable = $("#received-row").DataTable({
    "order": [[2, "desc"]] // Sort by the third column (index 2) in descending order
  });
  var sentTable = $("#sent-row").DataTable({
    "order": [[2, "desc"]] // Sort by the third column (index 2) in descending order
  });
  var removedTable = $("#removed-row").DataTable({
    "order": [[1, "desc"]] // Sort by the third column (index 2) in descending order
  });
//  setInterval(loadReceived, 5000);
//  setInterval(loadSent, 5000);
//  setInterval(loadReturn, 5000);
//  setInterval(loadRemoved, 5000);

  loadReceived();
  loadSent();
  loadReturn();
  loadRemoved();



  function loadReceived() {
    $.ajax({
        url: "tables/requestData.php?action=getReceived",
        type: "POST",
        dataType: 'json',
        success: function (response) {
            var data = response.data;
            receivedTable.clear().draw();
            $.each(data, function (index, value) {
                var rowNode = receivedTable.row.add([
                    value.requestID,
                    reverseString(value.username),
                    value.time,
                    value.status,
                    '<div class="form-button-action" style="display:flex; gap:10px">' + 
                    (value.status != 'Pending' ? 
                        '<button title="" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#viewReceivedModal" type="button" onclick="viewReceived(' + value.requestID + ')">View</button>' :
                        '<button title="" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#receivedModal" type="button" onclick="editReceived(' + value.requestID + ')">Edit</button>') + 
                    '</div>'
                ]).draw(false).node();

                if (value.status === 'Pending') {
                  $(rowNode).addClass('status-pending');
              } else if (value.status === 'Approved') {
                  $(rowNode).addClass('status-approved');
              } else if (value.status === 'Delivered') {
                  $(rowNode).addClass('status-delivered');
              }else if (value.status === 'Denied') {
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
  function loadSent() {
    $.ajax({
        url: "tables/requestData.php?action=getSent",
        type: "POST",
        dataType: 'json',
        success: function (response) {
            var data = response.data;
            sentTable.clear().draw();
            $.each(data, function (index, value) {
                var rowNode = sentTable.row.add([
                    value.requestID,
                    reverseString(value.username),
                    value.time,
                    value.status,
                    '<div class="form-button-action" style="display:flex; gap:10px">' +
                    (value.status == 'Approved' ? 
                        '<button title="" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#sentModal" type="button" onclick="editSent(' + value.requestID + ')">View</button>' :
                        '<button title="" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#viewSentModal" type="button" onclick="viewSent(' + value.requestID + ')">View</button>') + 
                    '</div>'
                ]).draw(false).node();
  
                // Add class based on status
                if (value.status === 'Pending') {
                    $(rowNode).addClass('status-pending');
                } else if (value.status === 'Approved') {
                    $(rowNode).addClass('status-approved');
                } else if (value.status === 'Delivered') {
                    $(rowNode).addClass('status-delivered');
                }
                else if (value.status === 'Denied') {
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

  function loadReturn() {
    $.ajax({
      url: "tables/requestData.php?action=getReturn",
      type: "POST",
      dataType: 'json',
      success: function (response) {
        var data = response.data;
        returnTable.clear().draw();
        $.each(data, function (index, value) {
          if (value.status == "Returned"){
            var rowNode = returnTable.row.add([
              value.productID,
              value.productName,
              value.supplier,
              value.quantity,
              value.qtyDelivered,
              value.timeReturned,
              value.status,
              '<div class="form-button-action" style="display:flex; gap:10px"><button title="" class="btn btn-warning btn-sm" data-original-title="Edit Task" class="btn btn-primary btn-round ms-auto" data-bs-toggle="modal"  data-bs-target="#updateRowModal" type="button" onclick = "getReturns(' + value.returnID + ')">Update</button></div>'
            ]).draw(false).node();
            if (value.status === 'Returned') {
              $(rowNode).addClass('status-pending');
            } else if (value.status === 'Delivered') {
                $(rowNode).addClass('status-delivered');
            }
          }
          else{
            var rowNode = returnTable.row.add([
              value.productID,
              value.productName,
              value.supplier,
              value.quantity,
              value.qtyDelivered,
              value.timeReturned,
              value.status,
              ''
            ]).draw(false).node();
            if (value.status === 'Returned') {
              $(rowNode).addClass('status-pending');
            } else if (value.status === 'Delivered') {
                $(rowNode).addClass('status-delivered');
            }
          }
          
         
        });
      },
      error: function (xhr, status, error) {
        console.error("AJAX error: " + status + " - " + error);
        console.log("Response text: " + xhr.responseText);
      }
    });
  }

  function loadRemoved() {
    $.ajax({
      url: "tables/requestData.php?action=getRemoved",
      type: "POST",
      dataType: 'json',
      success: function (response) {
        var data = response.data;
        removedTable.clear().draw();
        $.each(data, function (index, value) {
          if (value.status != 'Approved'){
            var rowNode = removedTable.row.add([
              value.removeID,
              value.time,
              value.status,
              value.note,
              '<div class="form-button-action" style="display:flex; gap:10px"><button title="" class="btn btn-warning btn-sm" data-original-title="Edit Task" class="btn btn-primary btn-round ms-auto" data-bs-toggle="modal"  data-bs-target="#removedModal" type="button" onclick = "viewRemoved(' + value.removeID + ')">View</button></div>'
            ]).draw(false).node();
            if (value.status === 'Pending') {
              $(rowNode).addClass('status-pending');
            }else if (value.status === 'Denied') {
              $(rowNode).addClass('status-denied');
          }
          }
          else{
            var rowNode = removedTable.row.add([
              value.removeID,
              value.time,
              value.status,
              value.note,
              '<div class="form-button-action" style="display:flex; gap:10px">'+
              '<button title="" class="btn btn-info btn-sm" data-original-title="Edit Task" class="btn btn-primary btn-round ms-auto" data-bs-toggle="modal"  data-bs-target="#removedModal" type="button" onclick = "viewRemoved(' + value.removeID + ')">View</button>'+
              '<button title="" class="btn btn-success btn-sm" type="button" onclick = "printRemoval(' + value.removeID + ')">Print</button>'+
              '</div>'
            ]).draw(false).node();
             if (value.status === 'Approved') {
                $(rowNode).addClass('status-delivered');
            }
          }
            
        });
      },
      error: function (xhr, status, error) {
        console.error("AJAX error: " + status + " - " + error);
        console.log("Response text: " + xhr.responseText);
      }
    });
  }



  // Approve




  $("#requestCancel").click(function (e) {
    swal("", {
      buttons: false,
      timer: 100,
    }).then(() => {
      $("#receivedModal").modal('hide');
    });
  });

  $("#recViewCancel").click(function (e) {
    swal("", {
      buttons: false,
      timer: 100,
    }).then(() => {
      $("#viewReceivedModal").modal('hide');
    });
  });
  $("#recViewExit").click(function (e) {
    swal("", {
      buttons: false,
      timer: 100,
    }).then(() => {
      $("#viewReceivedModal").modal('hide');
    });
  });

  $("#sentViewCancel").click(function (e) {
    swal("", {
      buttons: false,
      timer: 100,
    }).then(() => {
      $("#viewSentModal").modal('hide');
    });
  });
  $("#sentViewExit").click(function (e) {
    swal("", {
      buttons: false,
      timer: 100,
    }).then(() => {
      $("#viewSentModal").modal('hide');
    });
  });

  $("#sentCancel").click(function (e) {
    swal("", {
      buttons: false,
      timer: 100,
    }).then(() => {
      $("#sentModal").modal('hide');
    });
  });
  $("#sentExit").click(function (e) {
    swal("", {
      buttons: false,
      timer: 100,
    }).then(() => {
      $("#sentModal").modal('hide');
    });
  });

  $("#requestExit").click(function (e) {
    swal("", {
      buttons: false,
      timer: 100,
    }).then(() => {
      $("#receivedModal").modal('hide');
    });
  });

  // Update

  $("#updatecancel").click(function (e) {
    swal("", {
      buttons: false,
      timer: 100,
    }).then(() => {
      $("#updateRowModal").modal('hide');
    });
  });

  $("#updateexit").click(function (e) {
    swal("", {
      buttons: false,
      timer: 100,
    }).then(() => {
      $("#updateRowModal").modal('hide');
    });
  });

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

  //end update Modal
});