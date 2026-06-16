function validatename() {
    let name = document.getElementById("name").value;
    let regex = /^[A-Za-z\s]+$/; // Only letters and spaces
    if (!regex.test(name)) {
        alert("Name should contain only alphabets.");
        document.getElementById("name").value = "";
        document.getElementById("name").focus();
    }
}

function validateaddress() {
    let address = document.getElementById("address").value;
    let regex = /^[A-Za-z0-9\s,.-]+$/; // Letters, digits, spaces, comma, dot, hyphen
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

function validatequantity() {
    let quantity = document.getElementById("quantity").value;
    let regex = /^[0-9]*\.?[0-9]+$/; // Integer or floating-point number
    if (!regex.test(quantity)) {
        alert("Quantity should be a valid number (integer or floating point).");
        document.getElementById("quantity").value = "";
        document.getElementById("quantity").focus();
        return;
    }
    checkandcalculate();
}

function validateprice() {
    let price = document.getElementById("priceperkg").value;
    let regex = /^[0-9]*\.?[0-9]+$/; // Integer or floating-point number
    if (!regex.test(price)) {
        alert("Price should be a valid number (integer or floating point).");
        document.getElementById("priceperkg").value = "";
        document.getElementById("priceperkg").focus();
        return;
    }
    checkandcalculate();
}

function validategst() {
    let gst = document.getElementById("gst").value;
    let regex = /^[0-9]+$/; // Only digits
    if (!regex.test(gst)) {
        alert("GST should contain digits only.");
        document.getElementById("gst").value = "";
        document.getElementById("gst").focus();
        return;
    }
    checkandcalculate();
}

function checkandcalculate() {
    let quantity = document.getElementById("quantity").value;
    let priceperkg = document.getElementById("priceperkg").value;
    let gst = document.getElementById("gst").value;

    if (quantity !== "" && priceperkg !== "" && gst !== "") {
        calculatetotalprice();
    }
}

function calculatetotalprice() {
    let quantity = parseFloat(document.getElementById("quantity").value);
    let priceperkg = parseFloat(document.getElementById("priceperkg").value);
    let gst = parseFloat(document.getElementById("gst").value);

    let baseprice = quantity * priceperkg;
    let gstamount = (gst * baseprice) / 100;
    let totalprice = baseprice + gstamount;

    document.getElementById("totalprice").value = totalprice.toFixed(2);
}


$(document).ready(function () {
    $("#tbl_supplier").DataTable();
    fetchsuppliers();
});

function fetchsuppliers() {
    $.ajax({
        type: "POST",
        url: "dal/dal_teasupplier.php",
        data: { fetch_teasuppliers: 'fetch_teasuppliers' },
        success: function (response) {
            alert(response);
            var suppliers = JSON.parse(response);
            var table = $("#tbl_teasupplier").DataTable();
            table.clear().draw();
            suppliers.forEach(function (supplier) {
                var row = $(`<tr data-id="${supplier.batchid}">
                    <td>${supplier.batchid}</td>
                    <td class="name">${supplier.name}</td>
                    <td class="address">${supplier.address}</td>
                    <td class="phone">${supplier.phone}</td>
                    <td class="leaveid w3-hide">${supplier.leaveid}</td> <!-- Now displaying the actual leave id -->
                    <td class="leavetype">${supplier.leavetype}</td> <!-- Now displaying the actual leave type name -->
                    <td class="quantity">${supplier.quantity}</td>
                    <td class="unit">${supplier.unit}</td>
                    <td class="priceperkg">${supplier.priceperkg}</td>
                    <td class="gst">${supplier.gst}</td>
                    <td class="totalprice">${supplier.totalprice}</td>
                    <td>
                        <button type="button" class="w3-button w3-blue w3-small w3-round edit-btn" onclick="editsupplier(this)">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button type="button" class="w3-button w3-red w3-small w3-round delete-btn" onclick="deletesupplier(this)">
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




function addsupplier() {
    var name = document.getElementById("name").value;
    var address = document.getElementById("address").value;
    var phone = document.getElementById("phone").value;
    var leaveid = document.getElementById("leavetype").value;
    var quantity = document.getElementById("quantity").value;
    var unit = document.getElementById("unit").value;
    var priceperkg = document.getElementById("priceperkg").value;
    var gst = document.getElementById("gst").value;
    var totalprice = document.getElementById("totalprice").value;
    if (!name || !address || !phone || !quantity || !leavetype || !priceperkg || !gst || !totalprice) {
        alert("Please fill all required fields.");
        return;
    }

    $.ajax({
        type: "POST",
        url: "dal/dal_teasupplier.php",
        data: {
            add_teasupplier: 'add_teasupplier',
            name: name,
            address: address,
            phone: phone,
            leaveid: leaveid,
            quantity: quantity,
            unit: unit,
            priceperkg: priceperkg,
            gst: gst,
            totalprice: totalprice
        },
        success: function (response) {
            console.log(response);
            if (response > 0) {
                alert('Supplier added successfully!');
                fetchsuppliers();  // Function to refresh supplier list
                document.getElementById("supplierform").reset();
            } else if (response == -1) {
                alert('Supplier already exists!');
            } else {
                alert('Invalid supplier data!');
            }
        },
        error: function () {
            alert('Failed to add supplier!');
        }
    });
}


function editsupplier(button) {
    var row = $(button).closest("tr");

    row.find("td").each(function (index) {
        var text = $(this).text().trim();
        var className = "";
        var readonlyAttr = ""; // Default: editable

        switch (index) {
            case 1: className = "edit-name"; break;
            case 2: className = "edit-address"; break;
            case 3: className = "edit-phone"; break;
            case 6: className = "edit-quantity"; break;
            case 8: className = "edit-priceperkg"; break;
            case 9: className = "edit-gst"; break;
            case 10: 
                className = "edit-totalprice"; 
                readonlyAttr = "readonly"; // Make total price field read-only
                break;
        }

        if (className) {
            // Store the original value as a data attribute
            $(this).attr("data-original-value", text);
            $(this).html(`<input type='text' class='edit-input ${className}' value='${text}' ${readonlyAttr}>`);
        }
    });

    $(button).removeClass("edit-btn w3-blue").addClass("save-btn w3-green")
        .html("<i class='fas fa-save'></i>")
        .attr("onclick", "savesupplier(this)");

    row.find(".delete-btn").removeClass("w3-red").addClass("w3-gray cancel-btn")
        .html("<i class='fas fa-times'></i>")
        .attr("onclick", "canceledit(this)");

    // Attach event listener for real-time price calculation
    row.find(".edit-quantity, .edit-priceperkg, .edit-gst").on("input", function () {
        calculatenewtotalprice(row);
    });
}


function canceledit(button) {
    var row = $(button).closest("tr");

    row.find("td").each(function () {
        var originalValue = $(this).attr("data-original-value");
        if (originalValue !== undefined) {
            $(this).text(originalValue);
        }
    });

    // Reset buttons
    row.find(".save-btn").removeClass("save-btn w3-green").addClass("edit-btn w3-blue")
        .html("<i class='fas fa-edit'></i>")
        .attr("onclick", "editsupplier(this)");

    row.find(".cancel-btn").removeClass("w3-gray cancel-btn").addClass("w3-red delete-btn")
        .html("<i class='fas fa-trash'></i>")
        .attr("onclick", "deletesupplier(this)");
}


function calculatenewtotalprice(row) {
    let quantity = parseFloat(row.find(".edit-quantity").val()) || 0;
    let priceperkg = parseFloat(row.find(".edit-priceperkg").val()) || 0;
    let gst = parseFloat(row.find(".edit-gst").val()) || 0;

    let baseprice = quantity * priceperkg;
    let gstamount = (gst * baseprice) / 100;
    let totalprice = baseprice + gstamount;

    row.find(".edit-totalprice").val(totalprice.toFixed(2));
}

function savesupplier(button) {
    var row = $(button).closest("tr");
    var batchid = row.attr("data-id");

    // Get updated values from input fields
    var name = row.find(".edit-name").val();
    var address = row.find(".edit-address").val();
    var phone = row.find(".edit-phone").val();
    var leaveid = row.find("td:eq(4)").text().trim(); // Leave type remains unchanged
    var quantity = row.find(".edit-quantity").val();
    var priceperkg = row.find(".edit-priceperkg").val();
    var gst = row.find(".edit-gst").val();
    var totalprice = row.find(".edit-totalprice").val();
    var unit = row.find("td:eq(7)").text().trim(); // Unit remains unchanged

    if (!name || !address || !phone || !quantity || !priceperkg || !gst || !totalprice) {
        alert("Please fill all required fields.");
        return;
    }

    $.ajax({
        type: "POST",
        url: "dal/dal_teasupplier.php",
        data: { 
            update_teasupplier: 'update_teasupplier', 
            batchid: batchid, 
            name: name, 
            address: address, 
            phone: phone, 
            leaveid: leaveid,
            quantity: quantity, 
            unit: unit, 
            priceperkg: priceperkg, 
            gst: gst, 
            totalprice: totalprice 
        },
        success: function (response) {
            if (response > 0) {
                alert("Supplier details updated successfully!");
                fetchsuppliers();
            } else {
                alert("Failed to update supplier details!");
            }
        },
        error: function () {
            alert("Failed to process request.");
        }
    });
}


function deletesupplier(button) {
    var row = $(button).closest("tr");
    var batchid = row.attr("data-id");
    //alert(batchid);
    if (!confirm("Are you sure you want to delete this supplier?")) return;

    $.ajax({
        type: "POST",
        url: "dal/dal_teasupplier.php",
        data: { delete_teasupplier: 'delete_teasupplier', batchid: batchid },
        success: function (response) {
            alert(response);
            if (response > 0) {
                alert('Supplier deleted successfully!');
                fetchsuppliers();
            } else {
                alert('Failed to delete supplier.');
            }
        },
        error: function () {
            alert('Failed to delete supplier.');
        }
    });
}


