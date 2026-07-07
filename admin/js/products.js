
// Categories    

var categories = [];
var dr = [];

function loadCatSelect() {
  var catSelect = document.getElementById('categoryFilter');
  for (var i = 0; i < categories.length; i++) {
    var option = document.createElement("option");
    option.text = categories[i].cat;
    option.value = categories[i].cat;
    catSelect.add(option);
  }
  var addCate = document.getElementById('addCategory');
  for (var i = 0; i < categories.length; i++) {
    var option = document.createElement("option");
    option.text = categories[i].cat;
    option.value = categories[i].cat;
    addCate.add(option);
  }
  var editCate = document.getElementById('editCategory');
  for (var i = 0; i < categories.length; i++) {
    var option = document.createElement("option");
    option.text = categories[i].cat;
    option.value = categories[i].cat;
    editCate.add(option);
  }
}

function loadDrSelect() {
  var addDr = document.getElementById('addNum');
  for (var i = 0; i < dr.length; i++) {
    var option = document.createElement("option");
    option.text = dr[i].dr;
    option.value = dr[i].dr;
    addDr.add(option);
  }
  // var editCate = document.getElementById('editCategory');
  // for (var i = 0; i < categories.length; i++) {
  //   var option = document.createElement("option");
  //   option.text = categories[i].cat;
  //   option.value = categories[i].cat;
  //   editCate.add(option);
  // }
}

function loadCats() {
  $.ajax({
    type: "POST",
    url: "ajax/loadProducts.php?action=getCats",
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


function editCat(id) {
  for (let i = 0; i < categories.length; i++) {
    if (categories[i].id == id) {
      document.getElementById('editCatName').value = categories[i].cat;
      document.getElementById('editOldCat').value = categories[i].cat;
      document.getElementById('editCatID').value = categories[i].id;
      console.log(categories[i].id);
            console.log(categories[i].cat);

    }
  }
}

function addCat() {
  var cat = document.getElementById('addCatName').value;
  if (cat == "") {
    Swal.fire({
      icon: "error",
      title: "Fill up all the Inputs",
      text: "Enter all the Fields to Add!"
    });
  }
  var real = false;
  for (let i = 0; i < categories.length; i++) {
    if (categories[i].cat === cat) {
      real = true;
    }
  }
  if (real) {
    Swal.fire({
      icon: "error",
      title: "Duplicate Category",
      text: "The Category you've entered already exists!"
    });
  }
  else {
    Swal.fire({
      title: "Add Category?",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#3085d6",
      cancelButtonColor: "#d33",
      confirmButtonText: "Save!"
    }).then((result) => {
      if (result.isConfirmed) {
        Swal.fire("Changes Saved!", "", "success").then((result) => {
          if (result.isConfirmed) {
            document.getElementById("addCatForm").submit();
          }
        });
      }
    });
  }
}

function saveCatEdit() {
  var cat = document.getElementById('editCatName').value;
  if (cat == "") {
    Swal.fire({
      icon: "error",
      title: "Fill up all the Inputs",
      text: "Enter all the Fields to Edit!"
    });
  }
  var real = false;
  for (let i = 0; i < categories.length; i++) {
    if (categories[i].cat === cat) {
      real = true;
    }
  }
  if (real) {
    Swal.fire({
      icon: "error",
      title: "Duplicate Category",
      text: "The Category you've entered already exists!"
    });
  }
  else {
    Swal.fire({
      title: "Save Changes?",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#3085d6",
      cancelButtonColor: "#d33",
      confirmButtonText: "Save!"
    }).then((result) => {
      if (result.isConfirmed) {
        Swal.fire("Changes Saved!", "", "success").then((result) => {
          if (result.isConfirmed) {
            document.getElementById("editCatForm").submit();
          }
        });
      }
    });
  }
}


function deleteCat(id) {
  Swal.fire({
    title: "Delete Category?",
    text: "You won't be able to filter items with this category anymore, unless you add it again, proceed?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Delete!"
  }).then((result) => {
    if (result.isConfirmed) {
      Swal.fire("Category Deleted!", "", "success").then((result) => {
        if (result.isConfirmed) {
          document.getElementById("deleteCatID").value = id;
          document.getElementById("deleteCatForm").submit();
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


// Products

var productData = [];


function loadProducts() {
  $.ajax({
    type: "POST",
    url: "ajax/loadProducts.php?action=getProds",
    dataType: 'json',
    success: function (response) {
      productData = response;
      //   console.log(productData);
    },
    error: function (xhr, status, error) {
      console.error("An error occurred: " + error);
      console.log("Response text: " + xhr.responseText);
    }
  });
}


function checkAdd() {
  var name = document.getElementById("addName").value;
  var cat = document.getElementById("addCategory").value;
  var retail = document.getElementById("addRetail").value;
  var price = document.getElementById("addPrice").value;
  var supp = document.getElementById("addSupplier").value;
  if (name == "" || cat == "" || retail == "" || price == "" || supp == "") {
    Swal.fire({
      icon: "error",
      title: "Fill up all the Inputs",
      text: "Enter all the Fields to Add!"
    });
  } else {
    if (retail < 1 || price < 1) {
      Swal.fire({
        icon: "error",
        title: "Invalid Input",
        text: "Prices Must Not be 0 or less!"
      });
    } else {
        var real = false;
      for (let i=0; i<productData.length; i++){
        if (productData[i].name === name){
          real = true;
        }
      }
      if (real){
        Swal.fire({
          icon: "error",
          title: "Invalid Name",
          text: "An item with this name already exists!"
        });
      }
      else{
        Swal.fire("Item Added!", "", "success").then((result) => {
          if (result.isConfirmed) {
            document.getElementById("addItemForm").submit();
          }
        });
      }
    }

  }
}


function checkEdit() {
  var name = document.getElementById("editName").value;
  var cat = document.getElementById("editCategory").value;
  var retail = document.getElementById("editRetail").value;
  var price = document.getElementById("editPrice").value;
  if (name == "" || cat == "" || retail == "" || price == "") {
    Swal.fire({
      icon: "error",
      title: "Fill up all the Inputs",
      text: "Enter all the Fields to Add!"
    });
  } else {
    if (retail < 1 || price < 1) {
      Swal.fire({
        icon: "error",
        title: "Invalid Input",
        text: "Prices Must Not be 0 or less!"
      });
    } else {
      Swal.fire("Item Edited!", "", "success").then((result) => {
        if (result.isConfirmed) {
          document.getElementById("editItemForm").submit();
        }
      });
    }

  }
}



function editItem(id) {
  for (let i = 0; i < productData.length; i++) {
    if (productData[i].id == id) {
      document.getElementById('editIDText').innerHTML = "Product ID: " + id;
      document.getElementById('editID').value = id;
      document.getElementById('editName').value = productData[i].name;
      document.getElementById('editRetail').value = productData[i].retail;
      document.getElementById('editPrice').value = productData[i].selling;
      var category = document.getElementById('editCategory');
      for (var j = 0; j < category.length; j++) {
        if (category[j].text == productData[i].category) {
          category[j].selected = true;
          break;
        }

      }
    }
  }
}

function disableItem(id) {
  Swal.fire({
    title: "Do you want to Disable this Item? It can't be sold till you enable it again",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Yes, Disable it!"
  }).then((result) => {
    if (result.isConfirmed) {
      Swal.fire("Item Disabled!", "", "success").then((result) => {
        if (result.isConfirmed) {
          document.getElementById("changeStatusID").value = id;
          document.getElementById("changeStatus").value = 0;
          document.getElementById("changeStatusForm").submit();
        }
      });
    }
  });
}

function deleteItem(id) {
  Swal.fire({
    title: "Do you want to Delete this Item? This will also delete all the stocks, requests, and sales with this item.",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Yes, Delete it!"
  }).then((result) => {
    if (result.isConfirmed) {
      Swal.fire("Item Disabled!", "", "success").then((result) => {
        if (result.isConfirmed) {
          document.getElementById("deleteID").value = id;
          document.getElementById("deleteForm").submit();
        }
      });
    }
  });
}

function enableItem(id) {
  Swal.fire({
    title: "Do you want to Enable this Item?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Yes, Enable it!"
  }).then((result) => {
    if (result.isConfirmed) {
      Swal.fire("Item Enabled!", "", "success").then((result) => {
        if (result.isConfirmed) {
          document.getElementById("changeStatusID").value = id;
          document.getElementById("changeStatus").value = 1;
          document.getElementById("changeStatusForm").submit();
        }
      });
    }
  });
}

var table = $("#add-row").DataTable();
function loadItems() {
  var category = document.getElementById("categoryFilter").value;
  $.ajax({
    url: "ajax/loadInventory.php?action=getProducts",
    type: "POST",
    data: {
      categorySort: category
    },
    dataType: 'json',
    success: function (response) {
      var data = response.data;
      table.clear().draw();
      $.each(data, function (index, value) {
        let retail = parseFloat(value.retailPrice);
        let selling = parseFloat(value.sellingPrice);
        let stock = parseInt(value.totalStock);
        if (value.status == 1) {
          table.row.add([
            value.productID,
            value.productName,
            value.category,
            stock.toLocaleString('en-US', { minimumFractionDigits: 0, maximumFractionDigits: 0 }),
            retail.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }),
            selling.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }),
            '<div class="form-button-action" style="display: flex; margin-right: 20px;">' +
            '<button title="Edit Task" onclick="editItem(' + value.productID + ')" class="btn btn-link btn-primary btn-lg" data-original-title="Edit Task" data-bs-toggle="modal" data-bs-target="#editRowModal" type="button"><i class="fa fa-edit"></i></button>' +
            '<button type="button" class="btn btn-danger btn-sm" onclick="disableItem(' + value.productID + ')">Disable</button> <button type="button" class="btn btn-danger btn-sm" onclick="deleteItem(' + value.productID + ')">Delete</button>'
          ]).draw(false);
        } else {
          table.row.add([
            value.productID,
            value.productName,
            value.category,
            stock.toLocaleString('en-US', { minimumFractionDigits: 0, maximumFractionDigits: 0 }),
            retail.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }),
            selling.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }),
            '<div class="form-button-action" style="display: flex; margin-right: 10px;">' +
            '<button title="Edit Task" onclick="editItem(' + value.productID + ')" class="btn btn-link btn-primary btn-lg" data-original-title="Edit Task" data-bs-toggle="modal" data-bs-target="#editRowModal" type="button"><i class="fa fa-edit"></i></button>' +
            '<button type="button" class="btn btn-warning btn-sm" onclick="enableItem(' + value.productID + ')">Enable</button> <button type="button" class="btn btn-danger btn-sm" onclick="deleteItem(' + value.productID + ')">Delete</button> </div>'
          ]).draw(false);
        }

      });
    },
    error: function (xhr, status, error) {
      console.error("AJAX error: " + status + " - " + error);
    }
  });

}

var cat = $("#cat-row").DataTable();
function loadCategory() {
  $.ajax({
    url: "ajax/loadProducts.php?action=getCat",
    type: "POST",
    dataType: 'json',
    success: function (response) {
      var data = response.data;
      cat.clear().draw();
      $.each(data, function (index, value) {
        cat.row.add([
          value.category,
          '<div class="form-button-action">'+
          '<button title="Edit Task" onclick="editCat('+value.catID+')"class="btn btn-link btn-primary btn-lg" data-original-title="Edit Task" data-bs-toggle="modal" data-bs-target="#updateCategoryModal" type="button">Edit</button>'+
          '<button id="remove" type="button" data-bs-toggle="tooltip" title=""class="btn btn-link btn-danger"  onclick="deleteCat('+value.catID+')" data-original-title="Remove"><i class="fa fa-times"></i></button>'+
          '</div>'
        ]).draw(false);

      });
    },
    error: function (xhr, status, error) {
      console.error("AJAX error: " + status + " - " + error);
    }
  });

}




$(document).ready(function () {

  loadCats();
  loadItems();
  loadProducts();
  loadCategory();

  setInterval(loadProducts, 5000);
  // setInterval(loadCategory, 5000);




  $("#categoryFilter").change(function () {
    loadItems();
  })

  // Add Row

  $("#exit").click(function (e) {
    swal("", {
      buttons: false,
      timer: 100,
    }).then(() => {
      $("#addRowModal").modal('hide');
    });
  });

  $("#close").click(function (e) {
    swal("", {
      buttons: false,
      timer: 100,
    }).then(() => {
      $("#addRowModal").modal('hide');
    });
  });




  $("#editclose").click(function (e) {
    swal("", {
      buttons: false,
      timer: 100,
    }).then(() => {
      $("#editRowModal").modal('hide');
    });
  });

  $("#editexit").click(function (e) {
    swal("", {
      buttons: false,
      timer: 100,
    }).then(() => {
      $("#editRowModal").modal('hide');
    });
  });
  //end


  $("#updateCategorycancel").click(function (e) {
    swal("", {
      buttons: false,
      timer: 100,
    }).then(() => {
      $("#updateCategoryModal").modal('hide');
    });
  });

  $("#categoryexit").click(function (e) {
    swal("", {
      buttons: false,
      timer: 100,
    }).then(() => {
      $("#updateCategoryModal").modal('hide');
    });
  });



  $("#addCatExit").click(function (e) {
    swal("", {
      buttons: false,
      timer: 100,
    }).then(() => {
      $("#addcategoryModal").modal('hide');
    });
  });

  $("#addCatClose").click(function (e) {
    swal("", {
      buttons: false,
      timer: 100,
    }).then(() => {
      $("#addcategoryModal").modal('hide');
    });
  });

  $("#addDrExit").click(function (e) {
    swal("", {
      buttons: false,
      timer: 100,
    }).then(() => {
      $("#addDrModal").modal('hide');
    });
  });
  $("#addDrClose").click(function (e) {
    swal("", {
      buttons: false,
      timer: 100,
    }).then(() => {
      $("#addDrModal").modal('hide');
    });
  });

  $("#updateDrCancel").click(function (e) {
    swal("", {
      buttons: false,
      timer: 100,
    }).then(() => {
      $("#updateDrModal").modal('hide');
    });
  });

  $("#updateDrExit").click(function (e) {
    swal("", {
      buttons: false,
      timer: 100,
    }).then(() => {
      $("#updateDrModal").modal('hide');
    });
  });
});