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
        alert("Please enter a valid final weight (positive decimal number).");
        document.getElementById("ingredientweight").value = "";
        document.getElementById("ingredientweight").focus();
        return;
    }
}

function validatefinalweight() {
    let finalweight = document.getElementById("finalweight").value;
    let regex = /^[0-9]+(\.[0-9]+)?$/; 

    if (!regex.test(finalweight) || parseFloat(finalweight) <= 0) {
        alert("Please enter a valid final weight (positive decimal number).");
        document.getElementById("finalweight").value = "";
        document.getElementById("finalweight").focus();
        return;
    }
}

$(document).ready(function () {
    $("#tbl_rolling").DataTable();
    fetchrolling();
});

function fetchrolling() {
    $.ajax({
        type: "POST",
        url: "dal/dal_rolling.php",
        data: { fetch_rolling: true },
        success: function (response) {
            alert(response);
            try {
                var data = JSON.parse(response);
                var table = $("#tbl_rolling").DataTable();
                table.clear(); 

                data.forEach(function (item) {
                    var row = $(`<tr data-rollingid="${item.rollingid}">
                        <td>${item.rollingid}</td>
                        <td class="witheringid">${item.witheringid}</td>
                        <td class="initialweight">${item.initialweight}</td>
                        <td class="ingredient">${item.ingredient}</td>
                        <td class="ingredientweight">${item.ingredientweight}</td>
                        <td class="finalweight">${item.finalweight}</td>
                        <td class="rollingpressure">${item.rollingpressure}</td>
                        <td class="empid">${item.empid}</td>
                        <td>
                            <button type="button" class="w3-button w3-red w3-small w3-round deletebtn" onclick="deleterolling(this)">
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
            alert("Failed to load rolling data! Please try again.");
        }
    });
}

function addrolling() {
    var witheringid = document.getElementById("witheringid").value.trim();
    var initialweight = document.getElementById("initialweight").value.trim();
    var ingredientid = document.getElementById("ingredientid").value.trim();
    var ingredientweight = document.getElementById("ingredientweight").value.trim();
    var finalweight = document.getElementById("finalweight").value.trim();
    var rollingpressure = document.getElementById("rollingpressure").value.trim();
    var empid = document.getElementById("empid").value.trim();
    
    if (!witheringid || !initialweight || !ingredientid || !ingredientweight || !finalweight || !rollingpressure || !empid) {
        alert("Please fill in all required fields.");
        return;
    }
    

    $.ajax({
        type: "POST",
        url: "dal/dal_rolling.php",
        data: {
            add_rolling: 'add_rolling',
            witheringid: witheringid,
            initialweight: initialweight,
            ingredientid:ingredientid,
            ingredientweight: ingredientweight,
            finalweight: finalweight,
            rollingpressure: rollingpressure,
            empid: empid
        },
        success: function (response) {
            alert(response);
            if (response > 0) {
                alert('Rolling record added successfully!');
                fetchrolling();
                document.getElementById("rollingform").reset();
            } else {
                alert('Failed to add rolling record.');
            }
        },
        error: function (xhr, status, error) {
            console.error("AJAX Error:", status, error);
            alert('Failed to process request.');
        }
    });
}

function deleterolling(button) {
    var row = $(button).closest("tr");
    var rollingid = row.attr("data-rollingid");

    if (!confirm("Are you sure you want to delete this record?")) return;

    $.ajax({
        type: "POST",
        url: "dal/dal_rolling.php",
        data: { delete_rolling: 'delete_rolling', rollingid: rollingid },
        success: function (response) {
            alert(response);
            if (response > 0) {
                alert('Record deleted successfully!');
                fetchrolling();
            } else {
                alert('Failed to delete record.');
            }
        },
        error: function () {
            alert('Failed to delete record.');
        }
    });
}
