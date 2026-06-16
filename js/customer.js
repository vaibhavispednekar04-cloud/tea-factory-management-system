function validatename() {
    let name = document.getElementById("name").value;
    let nameRegex = /^[A-Za-z\s]+$/;
    if (!nameRegex.test(name)) {
        alert("Full Name should contain only alphabets and spaces.");
        document.getElementById("name").value = "";
    }
}

function validateemail() {
    let email = document.getElementById("email").value;
    let emailRegex = /^[a-zA-Z0-9._%+-]+@gmail\.com$/;
    if (!emailRegex.test(email)) {
        alert("Email must be in the format example@gmail.com");
        document.getElementById("email").value = "";
    }
}

function validatephone() {
    let phone = document.getElementById("phone").value;
    let phoneRegex = /^\d{10}$/;
    if (!phoneRegex.test(phone)) {
        alert("Phone Number must be exactly 10 digits.");
        document.getElementById("phone").value = "";
    }
}

function validateaddress() {
    let address = document.getElementById("address").value;
    if (address.trim() === "") {
        alert("Address cannot be empty.");
        document.getElementById("address").value = "";
    }
}

function validatepincode() {
    let pincode = document.getElementById("pincode").value;
    let pinRegex = /^\d{6}$/;
    if (!pinRegex.test(pincode)) {
        alert("Pin Code must be exactly 6 digits.");
        document.getElementById("pincode").value = "";
    }
}

$(document).ready(function () {
    $("#tbl_customer").DataTable();
    fetchcustomer();
});

// Fetch Customer Data
function fetchcustomer() {
    $.ajax({
        type: "POST",
        url: "dal/dal_customer.php",
        data: { fetch_customer: 'fetch_customer' },
        success: function (response) {
            alert(response);
            var customers = JSON.parse(response);
            var table = $("#tbl_customer").DataTable();
            table.clear().draw();

            customers.forEach(function (customer) {
                var row = $(`<tr data-id="${customer.customerid}">
                    <td>${customer.customerid}</td>
                    <td class="name">${customer.name}</td>
                    <td class="email">${customer.email}</td>
                    <td class="phone">${customer.phone}</td>
                    <td class="customertype">${customer.customertype}</td>
                    <td class="address">${customer.address}</td>
                    <td class="pincode">${customer.pincode}</td>
                    <td>
                        <button type="button" class="w3-button w3-blue w3-small w3-round edit-btn" onclick="editcustomer(this)">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button type="button" class="w3-button w3-red w3-small w3-round delete-btn" onclick="deletecustomer(this)">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>`);

                table.row.add(row).draw(false);
            });
        },
        error: function () {
            alert('Failed to load customer data!');
        }
    });
}

// Add New Customer
function addcustomer() {
    var name = $("#name").val();
    var email = $("#email").val();
    var phone = $("#phone").val();
    var customertype = $("#customertype").val();
    var address = $("#address").val();
    var pincode = $("#pincode").val();
    
    if (!name || !email || !phone || !customertype || !address || !pincode) {
        alert("Please fill all required fields.");
        return;
    }

    $.ajax({
        type: "POST",
        url: "dal/dal_customer.php",
        data: {
            add_customer: 'add_customer',
            name: name,
            email: email,
            phone: phone,
            customertype: customertype,
            address: address,
            pincode: pincode
        },
        success: function (response) {
            if (response > 0) {
                alert('Customer added successfully!');
                fetchcustomer();
                $("#customerform")[0].reset();
            } else {
                alert('Failed to add customer!');
            }
        },
        error: function () {
            alert('Failed to add customer!');
        }
    });
}

// Edit Customer
function editcustomer(button) {
    var row = $(button).closest("tr");

    row.find("td").each(function (index) {
        var text = $(this).text().trim();
        var className = "";

        switch (index) {
            case 1: className = "edit-name"; break;
            case 2: className = "edit-email"; break;
            case 3: className = "edit-phone"; break;
            case 4: className = "edit-customertype"; break;
            case 5: className = "edit-address"; break;
            case 6: className = "edit-pincode"; break;
        }

        if (className) {
            $(this).attr("data-original-value", text);
            $(this).html(`<input type='text' class='edit-input ${className}' value='${text}'>`);
        }
    });

    $(button).removeClass("edit-btn w3-blue").addClass("save-btn w3-green")
        .html("<i class='fas fa-save'></i>")
        .attr("onclick", "saveCustomer(this)");

    row.find(".delete-btn").removeClass("w3-red").addClass("w3-gray cancel-btn")
        .html("<i class='fas fa-times'></i>")
        .attr("onclick", "cancelEdit(this)");
}

// Cancel Edit
function cancelEdit(button) {
    var row = $(button).closest("tr");

    row.find("td").each(function () {
        var originalvalue = $(this).attr("data-original-value");
        if (originalvalue !== undefined) {
            $(this).text(originalvalue);
        }
    });

    row.find(".save-btn").removeClass("save-btn w3-green").addClass("edit-btn w3-blue")
        .html("<i class='fas fa-edit'></i>")
        .attr("onclick", "editcustomer(this)");

    row.find(".cancel-btn").removeClass("w3-gray cancel-btn").addClass("w3-red delete-btn")
        .html("<i class='fas fa-trash'></i>")
        .attr("onclick", "deletecustomer(this)");
}

// Save Updated Customer
function saveCustomer(button) {
    var row = $(button).closest("tr");
    var customerid = row.attr("data-id");
    var name = row.find(".edit-name").val();
    var email = row.find(".edit-email").val();
    var phone = row.find(".edit-phone").val();
    var customertype = row.find(".edit-customertype").val();
    var address = row.find(".edit-address").val();
    var pincode = row.find(".edit-pincode").val();

    if (!name || !email || !phone || !customertype || !address || !pincode) {
        alert("Please fill all required fields.");
        return;
    }

    $.ajax({
        type: "POST",
        url: "dal/dal_customer.php",
        data: {
            update_customer: 'update_customer',
            customerid: customerid,
            name: name,
            email: email,
            phone: phone,
            customertype: customertype,
            address: address,
            pincode: pincode
        },
        success: function (response) {
            if (response > 0) {
                alert("Customer details updated successfully!");
                fetchcustomer();
            } else {
                alert("Failed to update customer details!");
            }
        },
        error: function () {
            alert("Failed to process request.");
        }
    });
}

// Delete Customer
function deletecustomer(button) {
    var row = $(button).closest("tr");
    var customerid = row.attr("data-id");

    if (!confirm("Are you sure you want to delete this customer?")) return;

    $.ajax({
        type: "POST",
        url: "dal/dal_customer.php",
        data: { delete_customer: 'delete_customer', customerid: customerid },
        success: function (response) {
            if (response > 0) {
                alert('Customer deleted successfully!');
                fetchcustomer();
            } else {
                alert('Failed to delete customer.');
            }
        },
        error: function () {
            alert('Failed to delete customer.');
        }
    });
}
