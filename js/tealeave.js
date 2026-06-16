function validateleavetype() {
    let leavetype = document.getElementById("leavetype").value.trim();
    if (!leavetype.match(/^[a-zA-Z\s]+$/)) {
        alert("Leave Type must contain only letters and spaces.");
        document.getElementById("leavetype").value = "";
        document.getElementById("leavetype").focus();
    }
}

function validatedescriptions() {
    let descriptions = document.getElementById("descriptions").value.trim();
    if (!descriptions.match(/^[a-zA-Z\s]+$/)) {
        alert("Description must contain only letters and spaces.");
        document.getElementById("descriptions").value = "";
        document.getElementById("descriptions").focus();
    }
}

$(document).ready(function () {
    $("#tbl_tealeave").DataTable();
    fetchleavetypes();
});


function fetchleavetypes() {
    $.ajax({
        type: "POST",
        url: "dal/dal_tealeave.php",
        data: { fetch_leavetypes: 'fetch_leavetypes' },
        success: function (response) {
            var leavetypes = JSON.parse(response);
            var table = $("#tbl_tealeave").DataTable();
            table.clear().draw();

            leavetypes.forEach(function (type) {
                var row = $(`<tr data-leaveid="${type.leaveid}">
                    <td>${type.leaveid}</td>
                    <td class="leavetype">${type.leavetype}</td>
                    <td class="descriptions">${type.descriptions}</td>
                    <td>
                        <button type="button" class="w3-button w3-blue w3-small w3-round edit-btn" onclick="editleavetype(this)">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button type="button" class="w3-button w3-red w3-small w3-round delete-btn" onclick="deleteleavetype(this)">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>`);
                table.row.add(row).draw(false);
            });
        },
        error: function () {
            alert('Failed to load data!');
        }
    });
}

function addleavetype() {
    var leavetype = $("#leavetype").val().trim();
    var descriptions = $("#descriptions").val().trim();

    if (!leavetype.match(/^[a-zA-Z\s]+$/) || !descriptions.match(/^[a-zA-Z\s]+$/)) {
        alert("Only letters and spaces are allowed.");
        return;
    }

    $.ajax({
        type: "POST",
        url: "dal/dal_tealeave.php",
        data: { add_leavetype: 'add_leavetype', leavetype: leavetype, descriptions: descriptions },
        success: function (response) {
            if (response > 0) {
                alert('Type added successfully!');
                fetchleavetypes();
                $("#leavetype, #descriptions").val("");
            } else if (response == -1) {
                alert('Type name already exists!');
            } else {
                alert('Invalid type name!');
            }
        },
        error: function () {
            alert('Failed to add type!');
        }
    });
}

function editleavetype(button) {
    var row = $(button).closest("tr");
    var leaveid = row.attr("data-leaveid"); 
    var leavetype = row.find(".leavetype").text().trim();
    var descriptions = row.find(".descriptions").text().trim();

    row.data("original-leavetype", leavetype);
    row.data("original-descriptions", descriptions);

    row.find(".leavetype").html(`<input type="text" class="edit-leavetype" value="${leavetype}">`);
    row.find(".descriptions").html(`<input type="text" class="edit-descriptions" value="${descriptions}">`);

    $(button).removeClass("w3-blue edit-btn").addClass("w3-green save-btn")
        .html('<i class="fas fa-save"></i>')
        .attr("onclick", "savetype(this)");

    row.find(".delete-btn").removeClass("w3-red delete-btn").addClass("w3-gray cancel-btn")
        .html('<i class="fas fa-times"></i>')
        .attr("onclick", "canceledit(this)");
}

function savetype(button) {
    var row = $(button).closest("tr");
    var leaveid = row.attr("data-leaveid");
    var leavetype = row.find(".edit-leavetype").val().trim();
    var descriptions = row.find(".edit-descriptions").val().trim();

    if (!leavetype.match(/^[a-zA-Z\s]+$/) || !descriptions.match(/^[a-zA-Z\s]+$/)) {
        alert("Only letters and spaces are allowed.");
        return;
    }

    $.ajax({
        type: "POST",
        url: "dal/dal_tealeave.php",
        data: { update_leavetype: 'update_leavetype', leaveid: leaveid, leavetype: leavetype, descriptions: descriptions },
        success: function (response) {
            if (response > 0) {
                alert("Data saved successfully!");
                fetchleavetypes();
            } else {
                alert("Failed to save data!");
            }
        },
        error: function () {
            alert("Failed to process request.");
        }
    });
}

function canceledit(button) {
    var row = $(button).closest("tr");
    row.find(".leavetype").text(row.data("original-leavetype"));
    row.find(".descriptions").text(row.data("original-descriptions"));
    resetrow(row);
}

function deleteleavetype(button) {
    var row = $(button).closest("tr");
    var leaveid = row.attr("data-leaveid");

    if (!confirm("Are you sure you want to delete this type?")) return;

    $.ajax({
        type: "POST",
        url: "dal/dal_tealeave.php",
        data: { delete_leavetype: 'delete_leavetype', leaveid: leaveid },
        success: function (response) {
            if (response > 0) {
                alert('Type deleted successfully!');
                fetchleavetypes();
            } else {
                alert('Failed to delete type.');
            }
        },
        error: function () {
            alert('Failed to delete type.');
        }
    });
}

function resetrow(row) {
    row.find(".save-btn").removeClass("w3-green save-btn").addClass("w3-blue edit-btn")
        .html('<i class="fas fa-edit"></i>')
        .attr("onclick", "editleavetype(this)");

    row.find(".cancel-btn").removeClass("w3-gray cancel-btn").addClass("w3-red delete-btn")
        .html('<i class="fas fa-trash"></i>')
        .attr("onclick", "deleteleavetype(this)");
}
