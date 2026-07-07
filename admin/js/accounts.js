
var currPass;

function getAdminPass() {
    $.ajax({
      type: "POST",
      url: "ajax/account.php?action=getAdminPass",
        dataType: 'json',
      success: function(response) {
        currPass = response.pass;
        // console.log(currPass);
      },
      error: function(xhr, status, error) {
        console.error("An error occurred: " + error);
        console.log("Response text: " + xhr.responseText);
      }
    });
  }


function changeAdmin(){
const editName = document.getElementById('adminName').value;
const editNewPass = document.getElementById('adminNewPass').value;
const editOldPass = document.getElementById('adminOldPass').value;

if (editName == "" || editNewPass == "" || editOldPass == "") {
    Swal.fire({
        icon: "error",
        title: "Fill up all the Inputs",
        text: "Enter all the Fields to Edit!"
    });
} else {
    if (editOldPass == currPass){
        var real = false;
        for (let i = 0; i < accountData.length; i++) {
            if (accountData[i].user == editName && accountData[i].id != "admin") {
                real = true;
            }
        }
        if (real) {
            Swal.fire({
                icon: "error",
                title: "Existing Username",
                text: "The Username you've entered already exists!"
            });
        } else {
            Swal.fire("Admin Account Edited!", "", "success").then((result) => {
                if (result.isConfirmed) {
                    document.getElementById("updateAdminForm").submit();
                }
            });
        }
    }
    else{
        
            Swal.fire({
            icon: "error",
            title: "Wrong Password",
            text: "The password you've entered is incorrect!"
        });
    }
   
}
}

function checkType(){
const addType = document.getElementById('addType').value;
if (addType == "Cashier"){
document.getElementById("permissionCheck").style.display = "block";
}
else{
document.getElementById("permissionCheck").style.display = "none";
}
}
function permissionCheckE(){
const type = document.getElementById('editType').value;
if (type == "Cashier"){
document.getElementById("permissionsE").style.display = "block";
}
else{
document.getElementById("permissionsE").style.display = "none";
}
}


$("#close").click(function(e) {
swal("", {
buttons: false,
timer: 100,
}).then(() => {
$("#addAccountModal").modal('hide');
});
});
$("#editClose").click(function(e) {
swal("", {
buttons: false,
timer: 100,
}).then(() => {
$("#editAccountModal").modal('hide');
});
});

function logout(){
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
var accountData = [];


function confirmAdd() {
    const addName = document.getElementById('addName').value;
    const addUser = document.getElementById('addUser').value;
    const addType = document.getElementById('addType').value;
    const addPass = document.getElementById('addPass').value;
    const addStock = document.getElementById('addStock');

    if (addName == "" || addUser == "" || addPass == "" || addType == "") {
        Swal.fire({
            icon: "error",
            title: "Fill up all the Inputs",
            text: "Enter all the Fields to Add!"
        });
    } else {
        var real = false;
        for (let i = 0; i < accountData.length; i++) {
            if (accountData[i].user == addUser) {
                real = true;
            }
        }
        if (real) {
            Swal.fire({
                icon: "error",
                title: "Existing Username",
                text: "The Username you've entered already exists!"
            });
        } else {
            Swal.fire("Account Added!", "", "success").then((result) => {
                if (result.isConfirmed) {
                    document.getElementById("addAccForm").submit();
                }
            });
        }

    }

}

function editAccount(id) {
    const ID = document.getElementById('editIDD');
    const editID = document.getElementById('editId');
    const editName = document.getElementById('editName');
    const editType = document.getElementById('editType');
    const editUser = document.getElementById('editUser');
    const editPass = document.getElementById('editPass');
    const editStock = document.getElementById('editStock');
    for (let i = 0; i < accountData.length; i++) {
        if (accountData[i].id == id) {
            ID.value = accountData[i].id;
            editID.innerHTML = "Account ID: " + accountData[i].id;
            editName.value = accountData[i].name;
            editUser.value = accountData[i].user;
            editPass.value = accountData[i].pass;
            if (accountData[i].stock == 1) {
                editStock.checked = true;
            } else {
                editStock.checked = false;
            }
            for (var j = 0; j<editType.length; j++){
            if (editType[j].text == accountData[i].type){
                editType[j].selected = true;
                break;
            }                    
            }
            if (accountData[i].type == "Cashier"){
                document.getElementById("permissionsE").style.display = "block";
            }
            else{
                document.getElementById("permissionsE").style.display = "none";
            }
        }
    }
}

function confirmEdit() {
    const editID = document.getElementById('editIDD').value;
    const editName = document.getElementById('editName').value;
    const editUser = document.getElementById('editUser').value;
    const editPass = document.getElementById('editPass').value;
    const editStock = document.getElementById('editStock');

    if (editName == "" || editUser == "" || editPass == "") {
        Swal.fire({
            icon: "error",
            title: "Fill up all the Inputs",
            text: "Enter all the Fields to Edit!"
        });
    } else {
        var real = false;
        for (let i = 0; i < accountData.length; i++) {
            if (accountData[i].user == editUser && accountData[i].id != editID) {
                real = true;
            }
        }
        if (real) {
            Swal.fire({
                icon: "error",
                title: "Existing Username",
                text: "The Username you've entered already exists!"
            });
        } else {
            Swal.fire("Account Edited!", "", "success").then((result) => {
                if (result.isConfirmed) {
                    document.getElementById("editAccForm").submit();
                }
            });
        }

    }

}

function cancelEdit() {
    const modal = document.getElementById('editAccountModal');
    modal.style.display = 'none';
}



function disableAccount(id) {
Swal.fire({
    title: "Do you want to Disable this Account?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Yes, Disable it!"
}).then((result) => {
    if (result.isConfirmed) {
        Swal.fire("Account Disabled!", "", "success").then((result) => {
            if (result.isConfirmed) {
                document.getElementById("changeStatusID").value = id;
                document.getElementById("changeStatus").value = 0;
                document.getElementById("changeStatusForm").submit();
            }
        });
    }
});
}

$("#updateAccountcancel").click(function (e) {
swal("", {
buttons: false,
timer: 100,
}).then(() => {
$("#updateAccountModal").modal('hide');
});
});

$("#accountexit").click(function (e) {
swal("", {
buttons: false,
timer: 100,
}).then(() => {
$("#updateAccountModal").modal('hide');
});
});

function enableAccount(id) {
Swal.fire({
    title: "Do you want to Enable this Account?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Yes, Enable it!"
}).then((result) => {
    if (result.isConfirmed) {
        Swal.fire("Account Enabled!", "", "success").then((result) => {
            if (result.isConfirmed) {
                document.getElementById("changeStatusID").value = id;
                document.getElementById("changeStatus").value = 1;
                document.getElementById("changeStatusForm").submit();
            }
        });
    }
});
}

function searchAcc() {
var search = document.getElementById("searchValue").value;
window.location.href = "accounts.php?id=" + search;
}

function loadAccs() {
    $.ajax({
      type: "POST",
      url: "ajax/account.php?action=getUsers",
        dataType: 'json',
      success: function(response) {
        accountData = response;
        // console.log(accountData);
      },
      error: function(xhr, status, error) {
        console.error("An error occurred: " + error);
        console.log("Response text: " + xhr.responseText);
      }
    });
  }

  function reverseString(str) {
    return str.split("").reverse().join("");
}

var table = $("#add-row").DataTable();
function loadTable() {
    $.ajax({
      url: "ajax/account.php?action=getAccounts",
      type: "POST",
      dataType: 'json',
      success: function(response) {
        var data = response.data;
        table.clear().draw();
        $.each(data, function(index, value) {
            let stock = "No";
            if (value.stock == 1){
                stock = "Yes";
            }
            if (value.status == 1){
                table.row.add([
                    value.clientID,
                    value.accountType,
                    value.name,
                    reverseString(value.username),
                    stock,
                    ' <button type="button"  style="padding:5px" class="btn btn-info btn-sm mr-2"   data-bs-toggle="modal" data-bs-target="#editAccountModal" onclick = "editAccount('+value.clientID+')">Edit</button>'+
                    ' <button type="button"  style="padding:5px" class="btn btn-danger btn-sm" onclick="disableAccount('+value.clientID+')">Disable</button>'
                  ]).draw(false);
            }
            else{
                table.row.add([
                    value.clientID,
                    value.accountType,
                    value.name,
                    value.username,
                    stock,
                    ' <button type="button"   style="padding:5px" class="btn btn-info btn-sm mr-2"   data-bs-toggle="modal" data-bs-target="#editAccountModal" onclick = "editAccount('+value.clientID+')">Edit</button>'+
                    ' <button type="button"  style="padding:5px" class="btn btn-warning btn-sm" onclick="enableAccount('+value.clientID+')">Enable</button>'
                  ]).draw(false);
            }
          

        });
      },
      error: function(xhr, status, error) {
        console.error("AJAX error: " + status + " - " + error);
        console.log("Response text: " + xhr.responseText);
      }
    });
}
function togglePassword() {
    var passwordField = document.getElementById("addPass");
    if (passwordField.type === "password") {
        passwordField.type = "text";
    } else {
        passwordField.type = "password";
    }
}
function toggleEditPass() {
    var passwordField = document.getElementById("editPass");
    if (passwordField.type === "password") {
        passwordField.type = "text";
    } else {
        passwordField.type = "password";
    }
}
function editPasss() {
    
    var passwordField1 = document.getElementById("adminOldPass");
    var passwordField2 = document.getElementById("adminNewPass");

    if (passwordField1.type === "password") {
        passwordField1.type = "text";
        passwordField2.type = "text";
    } else {
        passwordField1.type = "password";
        passwordField2.type = "password";
    }
}
$(document).ready(function() {

    loadAccs();
    loadTable();
    getAdminPass();

});