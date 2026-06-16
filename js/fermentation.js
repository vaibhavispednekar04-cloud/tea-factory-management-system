function validaterolledweight() {
    let rolledweight = document.getElementById("rolledweight").value;
    let regex = /^[0-9]+(\.[0-9]+)?$/;
    
    if (!regex.test(rolledweight) || parseFloat(rolledweight) <= 0) {
        alert("Please enter a valid rolled weight.");
        document.getElementById("rolledweight").value = "";
        document.getElementById("rolledweight").focus();
    }
}

function validateingredientweight() {
    let ingredientweight = document.getElementById("ingredientweight").value;
    let regex = /^[0-9]+(\.[0-9]+)?$/;

    if (!regex.test(ingredientweight) || parseFloat(ingredientweight) <= 0) {
        alert("Please enter a valid ingredient weight.");
        document.getElementById("ingredientweight").value = "";
        document.getElementById("ingredientweight").focus();
        return;
    }
}

function validatefinalweight() {
    let finalweight = document.getElementById("finalweight").value;
    let regex = /^[0-9]+(\.[0-9]+)?$/;

    if (!regex.test(finalweight) || parseFloat(finalweight) <= 0) {
        alert("Please enter a valid final weight.");
        document.getElementById("finalweight").value = "";
        document.getElementById("finalweight").focus();
        return;
    }
}

$(document).ready(function () {
    $("#tbl_rolling").DataTable();
    fetchfermentation();
});

function fetchfermentation() {
    $.ajax({
        type: "POST",
        url: "dal/dal_fermentation.php",
        data: { fetch_fermentation: 'fetch_fermentation' },
        success: function (response) {
            alert(response);
            try {
                var data = JSON.parse(response);
                var table = $("#tbl_rolling").DataTable();
                table.clear();

                data.forEach(function (item) {
                    var row = $(`<tr data-fermentationid="${item.fermentationid}">
                        <td>${item.rollingid}</td>
                        <td>${item.rolledweight}</td>
                        <td>${item.ingredient}</td>
                        <td>${item.ingredientweight}</td>
                        <td>${item.finalweight}</td>
                        <td>${item.colorchange}</td>
                        <td>${item.name}</td>
                        <td>
                            <button type="button" class="w3-button w3-red w3-small w3-round deletebtn" onclick="deletefermentation(this)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>`);

                    table.row.add($(row)).draw(false);
                });

            } catch (error) {
                console.error("Error parsing JSON:", error);
                alert("Error processing fermentation data. Check console for details.");
            }
        },
        error: function (xhr, status, error) {
            console.error("AJAX Error:", status, error);
            alert("Failed to load fermentation data! Please try again.");
        }
    });
}

function addfermentation() {
    var rollingid = document.getElementById("rollingid").value.trim();
    var rolledweight = document.getElementById("rolledweight").value.trim();
    var ingredientid = document.getElementById("ingredientid").value.trim();
    var ingredientweight = document.getElementById("ingredientweight").value.trim();
    var finalweight = document.getElementById("finalweight").value.trim();
    var colorchange = document.getElementById("colorchange").value.trim();
    var empid = document.getElementById("empid").value.trim();
    
    if (!rollingid || !rolledweight || !ingredientid || !ingredientweight || !finalweight || !colorchange || !empid) {
        alert("Please fill in all required fields.");
        return;
    }
    
    $.ajax({
        type: "POST",
        url: "dal/dal_fermentation.php",
        data: {
            add_fermentation:'add_fermentation',
            rollingid: rollingid,
            rolledweight: rolledweight,
            ingredientid: ingredientid,
            ingredientweight: ingredientweight,
            finalweight: finalweight,
            colorchange: colorchange,
            empid: empid,
        },
        success: function (response) {
            if (response>0) {
                alert("Fermentation process added successfully!");
                fetchfermentation();
            } else {
                alert("Error adding fermentation process: " + response);
            }
        },
        error: function (xhr, status, error) {
            console.error("AJAX Error:", status, error);
            alert("Failed to add fermentation process! Please try again.");
        }
    });
}

function deletefermentation(btn) {
    var row = $(btn).closest("tr");
    var fermentationid = row.data("fermentationid");

    if (!confirm("Are you sure you want to delete this record?")) return;

    $.ajax({
        type: "POST",
        url: "dal/dal_fermentation.php",
        data: { 
            delete_fermentation: 'delete_fermentation', 
            fermentationid: fermentationid, 
            },
        success: function (response) {
            if (response>0) {
                alert("Fermentation record deleted successfully!");
                fetchfermentation();
            } else {
                alert("Error deleting fermentation record: " + response);
            }
        },
        error: function (xhr, status, error) {
            console.error("AJAX Error:", status, error);
            alert("Failed to delete fermentation record! Please try again.");
        }
    });
}
