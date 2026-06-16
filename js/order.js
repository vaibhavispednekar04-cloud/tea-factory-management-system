function calculatetotalprice() {
    let quantity = parseFloat($("#quantity").val());
    let priceperkg = parseFloat($("#priceperkg").val());
    let gst = parseFloat($("#gst").val());

    if (!isNaN(quantity) && quantity > 0 &&
        !isNaN(priceperkg) && priceperkg > 0 &&
        !isNaN(gst) && gst >= 0) {
        
        let totalprice = quantity * priceperkg; // calculate base price
        let gstamount = (totalprice * gst) / 100; // calculate gst amount
        totalprice += gstamount; // add gst to total price

        $("#totalprice").val(totalprice.toFixed(2)); // set total price with two decimal places
    } else {
        $("#totalprice").val(''); // clear total price if any input is invalid
    }
}

function validatequantity() {
    let quantity = parseFloat($("#quantity").val());
    if (isNaN(quantity) || quantity <= 0) {
        alert("quantity must be a positive number.");
        $("#quantity").val('');
        return false;
    }
    calculatetotalpriceifvalid(); // execute only if all fields are valid
    return true;
}

function validatepriceperkg() {
    let priceperkg = parseFloat($("#priceperkg").val());
    if (isNaN(priceperkg) || priceperkg <= 0) {
        alert("price per kg must be a positive number.");
        $("#priceperkg").val('');
        return false;
    }
    calculatetotalpriceifvalid(); // execute only if all fields are valid
    return true;
}

function validategst() {
    let gst = parseFloat($("#gst").val());
    if (isNaN(gst) || gst < 0) {
        alert("gst must be a non-negative number.");
        $("#gst").val('');
        return false;
    }
    calculatetotalpriceifvalid(); // execute only if all fields are valid
    return true;
}

// helper function to check if all fields are valid before calculating the total price
function calculatetotalpriceifvalid() {
    let quantity = parseFloat($("#quantity").val());
    let priceperkg = parseFloat($("#priceperkg").val());
    let gst = parseFloat($("#gst").val());

    if (!isNaN(quantity) && quantity > 0 &&
        !isNaN(priceperkg) && priceperkg > 0 &&
        !isNaN(gst) && gst >= 0) {
        calculatetotalprice();
    } else {
        $("#totalprice").val(''); // clear total price if any input is invalid
    }
}

$(document).ready(function () {
    $("#quantity").on("input", validatequantity);
    $("#priceperkg").on("input", validatepriceperkg);
    $("#gst").on("input", validategst);
});



$(document).ready(function () {
    $("#tbl_orders").DataTable();
    fetchorder();
});

function fetchorder() {
    $.ajax({
        type: "POST",
        url: "dal/dal_order.php",
        data: { fetch_order: 'fetch_order' },
        success: function (response) {
            alert(response);
            var orders = JSON.parse(response);
            var table = $("#tbl_orders").DataTable();
            table.clear().draw();

            orders.forEach(function (order) {
                var row = $(`<tr data-id="${order.orderid}">
                    <td>${order.orderid}</td>
                    <td class="customerid">${order.name}</td>
                    <td class="teapowder">${order.descriptions}</td>
                    <td class="quantity">${order.quantity}</td>
                    <td class="unit">${order.unit}</td>
                    <td class="priceperkg">${order.priceperkg}</td>
                    <td class="totalprice">${order.totalprice}</td>
                    <td class="paymentstatus">${order.paymentstatus}</td>
                    <td>
                        <button type="button" class="w3-button w3-blue w3-small w3-round edit-btn" onclick="editorder(this)">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button type="button" class="w3-button w3-red w3-small w3-round delete-btn" onclick="deleteorder(this)">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>`);

                table.row.add(row).draw(false);
            });
        },
        error: function () {
            alert('Failed to load order data!');
        }
    });
}

function addorder() {
    var customerid = $("#customerid").val();
    var sortingid = $("#teapowder").val();
    var quantity = $("#quantity").val();
    var unit = $("#unit").val();
    var priceperkg = $("#priceperkg").val();
    var gst = $("#gst").val(); // Added GST
    var totalprice = $("#totalprice").val();
    var paymentstatus = $("#paymentstatus").val();

    alert(customerid);

    if (!customerid || !sortingid || !quantity || !unit || !priceperkg || !gst || !totalprice || !paymentstatus) {
        alert("Please fill all required fields.");
        return;
    }

    $.ajax({
        type: "POST",
        url: "dal/dal_order.php",
        data: {
            add_order: 'add_order',
            customerid: customerid,
            sortingid: sortingid,
            quantity: quantity,
            unit: unit,
            priceperkg: priceperkg,
            gst: gst, 
            totalprice: totalprice,
            paymentstatus: paymentstatus
        },
        success: function (response) {
            alert(response);
            if (response > 0) {
                alert('Order added successfully!');
                fetchorder();
                $("#orderForm")[0].reset();
            } else {
                alert('Failed to add order!');
            }
        },
        error: function () {
            alert('Failed to add order!');
        }
    });
}

function editorder(button) {
    var row = $(button).closest("tr");

    // Store original values for all fields
    row.find("td").each(function () {
        $(this).attr("data-original-value", $(this).text().trim());
    });

    // Get the current payment status
    var paymentStatusCell = row.find(".paymentstatus");
    var currentStatus = paymentStatusCell.text().trim();

    // Replace Payment Status with a <select> dropdown
    var selectHTML = `
        <select class="edit-paymentstatus">
            <option value="Pending" ${currentStatus === "Pending" ? "selected" : ""}>Pending</option>
            <option value="Paid" ${currentStatus === "Paid" ? "selected" : ""}>Paid</option>
        </select>`;

    paymentStatusCell.html(selectHTML);

    // Change Edit button to Save
    $(button).removeClass("edit-btn w3-blue").addClass("save-btn w3-green")
        .html("<i class='fas fa-save'></i>")
        .attr("onclick", "saveorder(this)");

    // Change Delete button to Cancel
    row.find(".delete-btn").removeClass("w3-red").addClass("w3-gray cancel-btn")
        .html("<i class='fas fa-times'></i>")
        .attr("onclick", "cancelorder(this)");
}


function saveorder(button) {
    var row = $(button).closest("tr");
    var orderId = row.attr("data-id");
    
    // Collect all order details
    var name = row.find(".customerid").text().trim();
    var descriptions = row.find(".teapowder").text().trim();
    var quantity = row.find(".quantity").text().trim();
    var unit = row.find(".unit").text().trim();
    var pricePerKg = row.find(".priceperkg").text().trim();
    var gst = row.find(".gst").text().trim();
    var totalPrice = row.find(".totalprice").text().trim();
    var paymentStatus = row.find(".edit-paymentstatus").val(); // Get selected payment status

    alert(name);
    alert(descriptions);

    
    $.ajax({
        type: "POST",
        url: "dal/dal_order.php",
        data: {
            update_order: "update_order",
            orderid: orderId,
            name: name,
            descriptions: descriptions,
            quantity: quantity,
            unit: unit,
            gst:gst,
            priceperkg: pricePerKg,
            totalprice: totalPrice,
            paymentstatus: paymentStatus
        },
        success: function (response) {
            console.log(response);
            if (response > 0) {
                alert("Order updated successfully!");
                fetchorder();  // Refresh the table
            } else {
                alert("Failed to update order.");
            }
        },
        error: function () {
            alert("Error processing request.");
        }
    });
}

function cancelorder(button) {
    var row = $(button).closest("tr");

    // Restore original values for all columns
    row.find("td").each(function () {
        var originalValue = $(this).attr("data-original-value");
        if (originalValue !== undefined) {
            $(this).text(originalValue);
        }
    });

    // Change Save button back to Edit
    row.find(".save-btn").removeClass("save-btn w3-green").addClass("edit-btn w3-blue")
        .html("<i class='fas fa-edit'></i>")
        .attr("onclick", "editorder(this)");

    // Change Cancel button back to Delete
    row.find(".cancel-btn").removeClass("w3-gray cancel-btn").addClass("w3-red delete-btn")
        .html("<i class='fas fa-trash'></i>")
        .attr("onclick", "deleteorder(this)");
}


function deleteorder(button) {
    var row = $(button).closest("tr");
    var orderId = row.attr("data-id");

    if (!confirm("Are you sure you want to delete this order?")) return;

    $.ajax({
        type: "POST",
        url: "dal/dal_order.php",
        data: { delete_order: 'delete_order', orderid: orderId },
        success: function (response) {
            if (response > 0) {
                alert('Order deleted successfully!');
                fetchorder();  // Refresh table
            } else {
                alert('Failed to delete order.');
            }
        },
        error: function () {
            alert('Failed to delete order.');
        }
    });
}
