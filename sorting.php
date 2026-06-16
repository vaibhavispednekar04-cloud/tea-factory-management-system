<?php 
    include ('dal/dal_db.php'); 
    include ('dal/dal_load_data.php'); 
?>

<!DOCTYPE html>
<html>

<head>
    <title>Sorting Process</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="js/sorting.js"></script>
    <style>
    body {
        font-family: 'Roboto', sans-serif;
    }

    .w3-input,
    .w3-button,
    .w3-table th,
    .w3-table td,
    label {
        font-family: 'Roboto', sans-serif;
    }

    .w3-select {
        height: 38px !important;
        padding: 5px 10px !important;
    }
    </style>
</head>

<body>
    <div class="w3-container">
        <h3 class="w3-green w3-padding">Sorting Process</h3>
        <form id="sortingForm" class="w3-container">
            <div class="w3-row-padding">
                <div class="w3-quarter">
                    <label>Fermentation ID</label>
                    <select class="w3-select w3-border w3-round" id="fermentationid" name="fermentationid" autofocus>
                        <option value="" disabled selected>Choose fermentation batch</option>
                        <?php 
                            $fermentationList = get_data("fermentationid", "tbl_fermentation");
                            while ($row = mysqli_fetch_array($fermentationList)) {
                                echo "<option value='" . $row['fermentationid'] . "'>Fermentation_" . $row['fermentationid'] . "</option>";
                            }
                        ?>
                    </select>
                </div>
                <div class="w3-quarter">
                    <label>Employee</label>
                    <select class="w3-select w3-border w3-round" id="empid" name="empid">
                        <option value="" disabled selected>Choose employee</option>
                        <?php 
                        $employeeList = get_data("empid, name", "tbl_employee");
                        while ($row = mysqli_fetch_array($employeeList)) {
                            echo "<option value='" . $row['empid'] . "'>" . $row['name'] . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="w3-quarter">
                    <label>Tea Type</label>
                    <select class="w3-select w3-border w3-round" id="leaveid" name="leaveid">
                        <option value="" disabled selected>Choose a leave type</option>
                        <?php 
                        $leavetypelist = get_data("leaveid,descriptions", "tbl_tealeave");
                        if ($leavetypelist) {
                            while ($row = mysqli_fetch_array($leavetypelist)) {
                                echo "<option value='" . $row['leaveid'] . "'>" . $row['descriptions'] . "</option>";
                            }
                        }
                        ?>
                    </select>
                </div>
                <div class="w3-quarter">
                    <label>Grade</label>
                    <select class="w3-select w3-border w3-round" id="grade" name="grade">
                        <option value="" disabled selected>Choose grade</option>
                        <option value="Whole Leaf">Whole Leaf</option>
                        <option value="Broken Leaf">Broken Leaf</option>
                        <option value="Dust">Dust</option>
                    </select>
                </div>
            </div>
            <div class="w3-row-padding w3-margin-top">
                <div class="w3-quarter">
                    <label>Sorted Weight (kg)</label>
                    <input class="w3-input w3-border w3-round" type="text" id="sortedweight" name="sortedweight"
                        onchange="validatesortedweight()">
                </div>
                <div class="w3-quarter">
                    <label>&nbsp;</label>
                    <button type="button" class="w3-button w3-white w3-text-blue w3-margin-left w3-xxlarge"
                        onclick="addsorting()"
                        style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;">
                        <i class="fa fa-plus"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
    <div class="w3-container w3-margin-top">
        <div class="w3-responsive">
            <table id="tbl_sorting" class="w3-table w3-bordered">
                <thead>
                    <tr class="w3-green">
                        <th>Sorting ID</th>
                        <th>Fermentation ID</th>
                        <th>Employee</th>
                        <th>Tea Type</th>
                        <th>Grade</th>
                        <th>Sorted Weight</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Data will be loaded here dynamically -->
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>