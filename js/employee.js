function validatename() {
    let name = document.getElementById("name").value;
    let regex = /^[A-Za-z\s]+$/; 
    if (!regex.test(name)) {
        alert("Name should contain only alphabets.");
        document.getElementById("name").value = "";
        document.getElementById("name").focus();
    }
}

function validateaddress() {
    let address = document.getElementById("address").value;
    let regex = /^[A-Za-z0-9\s,.-]+$/; 
    if (!regex.test(address)) {
        alert("Address should contain letters, digits, spaces, and special characters (.,-)");
        document.getElementById("address").value = "";
        document.getElementById("address").focus();
    }
}

function validatephone() {
    let phone = document.getElementById("phone").value;
    let regex = /^[0-9]+$/;
    if (!regex.test(phone)) {
        alert("Phone number must be exactly 10 digits.");
        document.getElementById("phone").value = "";
        document.getElementById("phone").focus();
    }
}

function validatejobrole() {
    let jobrole = document.getElementById("jobrole").value;
    let regex = /^[A-Za-z\s]+$/;
    if (!regex.test(jobrole)) {
        alert("Job Role should contain only alphabets.");
        document.getElementById("jobrole").value = "";
        document.getElementById("jobrole").focus();
    }
}

function validateemail() {
    let email = document.getElementById("email").value;
    let regex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/; // Allows any valid email

    if (!regex.test(email)) {
        alert("Please enter a valid email address (e.g., example@domain.com).");
        document.getElementById("email").value = "";
        document.getElementById("email").focus();
    }
}

function validatesalary() {
    let salary = document.getElementById("salary").value;
    let regex = /^[1-9]\d*(\.\d{1,2})?$/; 
    
    if (!regex.test(salary) || parseFloat(salary) <= 0) {
        alert("Please enter a valid salary (positive number).");
        document.getElementById("salary").value = "";
        document.getElementById("salary").focus();
    }
}


$(document).ready(function () {
    $("#tbl_employee").DataTable();
    fetchemployee();
});

function fetchemployee() {
    $.ajax({
        type: "POST",
        url: "dal/dal_employee.php",
        data: { fetch_employee: 'fetch_employee' },
        success: function (response) {
            alert(response);
            var employee = JSON.parse(response);
            var table = $("#tbl_employee").DataTable();
            table.clear().draw();

            employee.forEach(function (employee) {
                var row = $(`<tr data-id="${employee.empid}">
                    <td>${employee.empid}</td>
                    <td class="name">${employee.name}</td>
                    <td class="address">${employee.address}</td>
                    <td class="phone">${employee.phone}</td>
                    <td class="leavetype">${employee.email}</td> 
                    <td class="quantity">${employee.jobrole}</td>
                    <td class="unit">${employee.salary}</td>
                    <td>
                        <button type="button" class="w3-button w3-blue w3-small w3-round edit-btn" onclick="editemployee(this)">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button type="button" class="w3-button w3-red w3-small w3-round delete-btn" onclick="deleteemployee(this)">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>`);

                table.row.add(row).draw(false);
            });
        },
        error: function () {
            alert('Failed to load supplier data!');
        }
    });
}

function addemployee() {
    var name = document.getElementById("name").value;
    var address = document.getElementById("address").value;
    var phone = document.getElementById("phone").value;
    var email = document.getElementById("email").value;
    var jobrole = document.getElementById("jobrole").value;
    var salary = document.getElementById("salary").value;
    
    if (!name || !address || !phone || !email || !jobrole || !salary ) {
        alert("Please fill all required fields.");
        return;
    }
    
    $.ajax({
        type: "POST",
        url: "dal/dal_employee.php",
        data: {
            add_employee: 'add_employee',
            name: name,
            address: address,
            phone: phone,
            email: email,
            jobrole: jobrole,
            salary: salary,
        },
        success: function (response) {
            if (response > 0) {
                alert('Employee added successfully!');
                fetchemployee(); 
                document.getElementById("employeeform").reset();
            } else if (response == -1) {
                alert('Employee already exists!');
            } else {
                alert('Invalid employee data!');
            }
        },
        error: function () {
            alert('Failed to add employee!');
        }
    });
}

function editemployee(button) {
    var row = $(button).closest("tr");
    
    row.find("td").each(function (index) {
        var text = $(this).text().trim();
        var className = "";

        switch (index) {
            case 1: className = "edit-name"; break;
            case 2: className = "edit-address"; break;
            case 3: className = "edit-phone"; break;
            case 4: className = "edit-email"; break;
            case 5: className = "edit-jobrole"; break;
            case 6: className = "edit-salary"; break;
        }

        if (className) {
            $(this).attr("data-original-value", text);
            $(this).html(`<input type='text' class='edit-input ${className}' value='${text}'>`);
        }
    });

    $(button).removeClass("edit-btn w3-blue").addClass("save-btn w3-green")
        .html("<i class='fas fa-save'></i>")
        .attr("onclick", "saveemployee(this)");

    row.find(".delete-btn").removeClass("w3-red").addClass("w3-gray cancel-btn")
        .html("<i class='fas fa-times'></i>")
        .attr("onclick", "canceledit(this)");
}

function canceledit(button) {
    var row = $(button).closest("tr");
    
    row.find("td").each(function () {
        var originalvalue = $(this).attr("data-original-value");
        if (originalvalue !== undefined) {
            $(this).text(originalvalue);
        }
    });

    row.find(".save-btn").removeClass("save-btn w3-green").addClass("edit-btn w3-blue")
        .html("<i class='fas fa-edit'></i>")
        .attr("onclick", "editemployee(this)");

    row.find(".cancel-btn").removeClass("w3-gray cancel-btn").addClass("w3-red delete-btn")
        .html("<i class='fas fa-trash'></i>")
        .attr("onclick", "deleteemployee(this)");
}

function saveemployee(button) {
    var row = $(button).closest("tr");
    var empid = row.attr("data-id");
    var name = row.find(".edit-name").val();
    var address = row.find(".edit-address").val();
    var phone = row.find(".edit-phone").val();
    var email = row.find(".edit-email").val();
    var jobrole = row.find(".edit-jobrole").val();
    var salary = row.find(".edit-salary").val();
    
    if (!name || !address || !phone || !email || !jobrole || !salary) {
        alert("Please fill all required fields.");
        return;
    }

    $.ajax({
        type: "POST",
        url: "dal/dal_employee.php",
        data: {
            update_employee: 'update_employee',
            empid: empid,
            name: name,
            address: address,
            phone: phone,
            email: email,
            jobrole: jobrole,
            salary: salary
        },
        success: function (response) {
            if (response > 0) {
                alert("Employee details updated successfully!");
                fetchemployee();
            } else {
                alert("Failed to update employee details!");
            }
        },
        error: function () {
            alert("Failed to process request.");
        }
    });
}

function deleteemployee(button) {
    var row = $(button).closest("tr");
    var empid = row.attr("data-id");

    if (!confirm("Are you sure you want to delete this employee?")) return;

    $.ajax({
        type: "POST",
        url: "dal/dal_employee.php",
        data: { delete_employee: 'delete_employee', empid: empid },
        success: function (response) {
            if (response > 0) {
                alert('Employee deleted successfully!');
                fetchEmployees();
            } else {
                alert('Failed to delete employee.');
            }
        },
        error: function () {
            alert('Failed to delete employee.');
        }
    });
}
