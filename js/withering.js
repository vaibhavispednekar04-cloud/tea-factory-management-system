function validateinitialweight() {
    let initialweight = document.getElementById("initialweight").value;
    let regex = /^[0-9]+(\.[0-9]+)?$/; 
    if (!regex.test(initialweight) || parseFloat(initialweight) <= 0) {
        alert("Please enter a valid initial weight");
        document.getElementById("initialweight").value = "";
        document.getElementById("initialweight").focus();
    }
}

function validateingredientweight() {
    let ingredientweight = document.getElementById("ingredientweight").value;
    let regex = /^[0-9]+(\.[0-9]+)?$/; 

    if (!regex.test(ingredientweight) || parseFloat(ingredientweight) <= 0) {
        alert("Please enter a valid ingredient weight (positive decimal number).");
        document.getElementById("ingredientweight").value = "";
        document.getElementById("ingredientweight").focus();
    }
}

function validatefinalweight() {
    let initialweight = parseFloat(document.getElementById("initialweight").value) || 0;
    let ingredientweight = parseFloat(document.getElementById("ingredientweight").value) || 0;
    let finalweight = document.getElementById("finalweight").value;
    let regex = /^[0-9]+(\.[0-9]+)?$/; 

    if (!regex.test(finalweight) || parseFloat(finalweight) <= 0) {
        alert("Please enter a valid final weight (positive decimal number).");
        document.getElementById("finalweight").value = "";
        document.getElementById("finalweight").focus();
        return;
    }

    if (parseFloat(finalweight) >= (initialweight + ingredientweight)) {
        alert("Final weight should be less than Initial Weight + Ingredient Weight.");
        document.getElementById("finalweight").value = "";
        document.getElementById("finalweight").focus();
    }
}

function validatewitheringmethod() {
    let witheringmethod = document.getElementById("witheringmethod").value;
    let regex = /^[A-Za-z\s]+$/;

    if (!regex.test(witheringmethod)) {
        alert("Withering method should contain only letters.");
        document.getElementById("witheringmethod").value = "";
        document.getElementById("witheringmethod").focus();
    }
}

$(document).ready(function () {
    $("#tbl_withering").DataTable();
    fetchwithering();
});

function fetchwithering() {
    $.ajax({
        type: "POST",
        url: "dal/dal_withering.php",
        data: { fetch_withering: true },
        success: function (response) {
            try {
                var data = JSON.parse(response);
                var table = $("#tbl_withering").DataTable();
                table.clear(); 

                data.forEach(function (item) {
                    var row = $(`<tr data-witheringid="${item.witheringid}">
                        <td>${item.witheringid}</td>
                        <td class="leavetype">${item.leavetype}</td>
                        <td class="initialweight">${item.initialweight}</td>
                        <td class="ingredient">${item.ingredient}</td>
                        <td class="ingredientweight">${item.ingredientweight}</td>
                        <td class="finalweight">${item.finalweight}</td>
                        <td class="witheringmethod">${item.witheringmethod}</td>
                        <td class="employee">${item.name}</td> <!-- Employee name -->
                        <td>
                            <button type="button" class="w3-button w3-red w3-small w3-round delete-btn" onclick="deletewithering(this)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>`);

                    table.row.add($(row)).draw(false);
                });

            } catch (error) {
                console.error("Error parsing JSON:", error);
                alert("Error processing data. Check console for details.");
            }
        },
        error: function (xhr, status, error) {
            console.error("AJAX Error:", status, error);
            alert("Failed to load withering data! Please try again.");
        }
    });
}

function addwithering() {
    var batchid = document.getElementById("batchid").value.trim();
    var initialweight = document.getElementById("initialweight").value.trim();
    var ingredientid = document.getElementById("ingredientid").value.trim();
    var ingredientweight = document.getElementById("ingredientweight").value.trim();
    var finalweight = document.getElementById("finalweight").value.trim();
    var witheringmethod = document.getElementById("witheringmethod").value.trim();
    var empid = document.getElementById("empid").value.trim();

    if (!batchid || !initialweight || !ingredientid || !ingredientweight || !finalweight || !witheringmethod || !empid) {
        alert("Please fill in all required fields.");
        return;
    }

    $.ajax({
        type: "POST",
        url: "dal/dal_withering.php",
        data: {
            add_withering: 'add_withering',
            batchid: batchid,
            initialweight: initialweight,
            ingredientid: ingredientid,
            ingredientweight: ingredientweight,
            finalweight: finalweight,
            witheringmethod: witheringmethod,
            empid: empid
        },
        success: function (response) {
            console.log(response);
            if (response > 0) {
                alert('Withering record added successfully!');
                fetchwithering();
                document.getElementById("witheringform").reset();
            } else {
                alert('Failed to add withering record.');
            }
        },
        error: function (xhr, status, error) {
            console.error("AJAX Error:", status, error);
            alert('Failed to process request.');
        }
    });
}

function deletewithering(button) {
    var row = $(button).closest("tr");
    var witheringid = row.attr("data-witheringid");

    if (!confirm("Are you sure you want to delete this type?")) return;

    $.ajax({
        type: "POST",
        url: "dal/dal_withering.php",
        data: { delete_withering: 'delete_withering', witheringid: witheringid },
        success: function (response) {
            alert(response);
            if (response > 0) {
                alert('Type deleted successfully!');
                fetchwithering();
            } else {
                alert('Failed to delete type.');
            }
        },
        error: function () {
            alert('Failed to delete type.');
        }
    });
}