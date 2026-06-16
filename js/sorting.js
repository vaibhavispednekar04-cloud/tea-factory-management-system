$(document).ready(function () {
    $("#tbl_sorting").DataTable();
    fetchsortingdata();
});

function validatesortedweight() {
    let sortedweight = document.getElementById("sortedweight").value;
    let regex = /^[0-9]+(\.[0-9]+)?$/;

    if (!regex.test(sortedweight) || parseFloat(sortedweight) <= 0) {
        alert("Please enter a valid sorted weight.");
        document.getElementById("sortedweight").value = "";
        document.getElementById("sortedweight").focus();
    }
}

function fetchsortingdata() {
    $.ajax({
        type: "POST",
        url: "dal/dal_sorting.php",
        data: { fetch_sorting: 'fetch_sorting' },
        success: function (response) {
            alert(response);
            try {
                var data = JSON.parse(response);
                var table = $("#tbl_sorting").DataTable();
                table.clear();

                data.forEach(function (item) {
                    var row = $(`<tr data-sortingid="${item.sortingid}">
                        <td>${item.sortingid}</td>
                        <td>${item.fermentationid}</td>
                        <td>${item.name}</td>
                        <td>${item.descriptions}</td>
                        <td>${item.grade}</td>
                        <td>${item.sortedweight}</td>
                        <td>
                            <button type="button" class="w3-button w3-red w3-small w3-round deletebtn" onclick="deletesorting(this)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>`);

                    table.row.add($(row)).draw(false);
                });
            } catch (error) {
                console.error("Error parsing JSON:", error);
                alert("Error processing sorting data. Check console for details.");
            }
        },
        error: function (xhr, status, error) {
            console.error("AJAX Error:", status, error);
            alert("Failed to load sorting data! Please try again.");
        }
    });
}

function addsorting() {
    var fermentationid = document.getElementById("fermentationid").value.trim();
    var empid = document.getElementById("empid").value.trim();
    var leaveid = document.getElementById("leaveid").value.trim();
    var grade = document.getElementById("grade").value.trim();
    var sortedweight = document.getElementById("sortedweight").value.trim();

    if (!fermentationid || !empid || !leaveid || !grade || !sortedweight) {
        alert("Please fill in all required fields.");
        return;
    }

    $.ajax({
        type: "POST",
        url: "dal/dal_sorting.php",
        data: {
            add_sorting: 'add_sorting',
            fermentationid: fermentationid,
            empid: empid,
            leaveid: leaveid,
            grade: grade,
            sortedweight: sortedweight
        },
        success: function (response) {
            alert(response);
            if (response > 0) {
                alert("Sorting process added successfully!");
                fetchsortingdata();
            } else {
                alert("Error adding sorting process: " + response);
            }
        },
        error: function (xhr, status, error) {
            console.error("AJAX Error:", status, error);
            alert("Failed to add sorting process! Please try again.");
        }
    });
}

function deletesorting(element) {
    var sortingid = $(element).closest("tr").data("sortingid");

    if (!confirm("Are you sure you want to delete this record?")) {
        return;
    }

    $.ajax({
        type: "POST",
        url: "dal/dal_sorting.php",
        data: { delete_sorting: 'delete_sorting', sortingid: sortingid },
        success: function (response) {
            if (response > 0) {
                alert("Sorting process deleted successfully!");
                fetchsortingdata();
            } else {
                alert("Error deleting sorting process: " + response);
            }
        },
        error: function (xhr, status, error) {
            console.error("AJAX Error:", status, error);
            alert("Failed to delete sorting process! Please try again.");
        }
    });
}
