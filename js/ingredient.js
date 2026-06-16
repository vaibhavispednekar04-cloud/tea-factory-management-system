function validateingredient() {
    let ingredient = document.getElementById("ingredient").value.trim();
    if (!ingredient.match(/^[a-zA-Z\s]+$/)) {
        alert("Ingredient name must contain only letters and spaces.");
        document.getElementById("ingredientname").value = "";
        document.getElementById("ingredientname").focus();
    }
}

function validatedescription() {
    let description = document.getElementById("description").value.trim();
    if (!description.match(/^[a-zA-Z\s]+$/)) {
        alert("Description must contain only letters and spaces.");
        document.getElementById("description").value = "";
        document.getElementById("description").focus();
    }
}

$(document).ready(function () {
    $("#tbl_ingredient").DataTable();
    fetchingredient();
});

function fetchingredient() {
    $.ajax({
        type: "POST",
        url: "dal/dal_ingredient.php",
        data: { fetch_ingredient: 'fetch_ingredient' },
        success: function (response) {
            var ingredients = JSON.parse(response);
            var table = $("#tbl_ingredient").DataTable();
            table.clear().draw();

            ingredients.forEach(function (item) {
                var row = $(`<tr data-id="${item.ingredientid}">  <!-- Make sure id is assigned properly -->
                    <td>${item.ingredientid}</td>
                    <td class="ingredient">${item.ingredient}</td>
                    <td class="description">${item.description}</td>
                    <td>
                        <button type="button" class="w3-button w3-blue w3-small w3-round edit" onclick="editingredient(this)">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button type="button" class="w3-button w3-red w3-small w3-round delete" onclick="deleteingredient(this)">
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


function addingredient() {
    var ingredient = $("#ingredient").val().trim();
    var description = $("#description").val().trim();

    if (!ingredient.match(/^[a-zA-Z\s]+$/) || !description.match(/^[a-zA-Z\s]+$/)) {
        alert("Only letters and spaces are allowed.");
        return;
    }

    $.ajax({
        type: "POST",
        url: "dal/dal_ingredient.php",
        data: { add_ingredient: 'add_ingredient', ingredient: ingredient, description: description },
        success: function (response) {
            alert(response)
            if (response > 0) {
                alert('Ingredient added successfully!');
                fetchingredient();
                $("#ingredient, #description").val("");
            } else if (response == -1) {
                alert('Ingredient name already exists!');
            } else {
                alert('Invalid ingredient name!');
            }
        },
        error: function () {
            alert('Failed to add ingredient!');
        }
    });
}

function editingredient(button) {
    var row = $(button).closest("tr");
    var ingredientid = row.attr("data-id");
    var ingredient = row.find(".ingredient").text().trim();
    var description = row.find(".description").text().trim();

    row.data("original-ingredient", ingredient);
    row.data("original-description", description);

    row.find(".ingredient").html(`<input type="text" class="edit-ingredient" value="${ingredient}">`);
    row.find(".description").html(`<input type="text" class="edit-description" value="${description}">`);

    $(button).removeClass("w3-blue edit").addClass("w3-green save")
        .html('<i class="fas fa-save"></i>')
        .attr("onclick", "saveingredient(this)");

    row.find(".delete").removeClass("w3-red delete").addClass("w3-gray cancel")
        .html('<i class="fas fa-times"></i>')
        .attr("onclick", "canceledit(this)");
}

function saveingredient(button) {
    var row = $(button).closest("tr");
    var ingredientid = row.attr("data-id");
    var ingredient = row.find(".edit-ingredient").val().trim();
    var description = row.find(".edit-description").val().trim();

    // Debugging logs
    console.log("Saving Ingredient:", ingredientid, ingredient, description);

    if (!ingredient.match(/^[a-zA-Z\s]+$/) || !description.match(/^[a-zA-Z\s]+$/)) {
        alert("Only letters and spaces are allowed.");
        return;
    }

    $.ajax({
        type: "POST",
        url: "dal/dal_ingredient.php",
        data: { update_ingredient: 'update_ingredient', ingredientid: ingredientid, ingredient: ingredient, description: description },
        success: function (response) {
            console.log("Response from server:", response);
            if (response > 0) {
                alert("Data saved successfully!");
                fetchingredient();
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
    row.find(".ingredient").text(row.data("original-ingredient"));
    row.find(".description").text(row.data("original-description"));
    resetrow(row);
}

function deleteingredient(button) {
    var row = $(button).closest("tr");
    var ingredientid = row.attr("data-id");

    if (!confirm("Are you sure you want to delete this ingredient?")) return;

    $.ajax({
        type: "POST",
        url: "dal/dal_ingredient.php",
        data: { delete_ingredient: 'delete_ingredient', ingredientid: ingredientid },
        success: function (response) {
            alert(response)
            if (response > 0) {
                alert('Ingredient deleted successfully!');
                fetchingredient();
            } else {
                alert('Failed to delete ingredient.');
            }
        },
        error: function () {
            alert('Failed to delete ingredient.');
        }
    });
}

function resetrow(row) {
    row.find(".save").removeClass("w3-green save").addClass("w3-blue edit")
        .html('<i class="fas fa-edit"></i>')
        .attr("onclick", "editingredient(this)");

    row.find(".cancel").removeClass("w3-gray cancel").addClass("w3-red delete")
        .html('<i class="fas fa-trash"></i>')
        .attr("onclick", "deleteingredient(this)");
}
