<?php 
    include ('dal/dal_db.php'); 
    include ('dal/dal_load_data.php'); 
?>

<!DOCTYPE html>
<html>

<head>
    <title>Rolling Process</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="js/rolling.js"></script>
    <style>
    body {
        font-family: 'Roboto', sans-serif;
        font-weight: 400;
    }

    .w3-input,
    .w3-button,
    .w3-table th,
    .w3-table td,
    label {
        font-family: 'Roboto', sans-serif;
        font-weight: 400;
    }

    .w3-input,
    .w3-button {
        font-size: 15px;
    }

    .w3-table th,
    .w3-table td {
        font-size: 15px;
    }

    label {
        font-size: 15px;
    }

    .w3-select {
        height: 38px !important;
        line-height: normal !important;
        padding: 5px 10px !important;
    }
    </style>
</head>

<body>
    <div class="w3-container">
        <h3 class="w3-green w3-padding">Rolling Process</h3>
        <form id="rollingForm" class="w3-container">
            <div class="w3-row-padding">
                <div class="w3-quarter">
                    <label>Withering ID</label>
                    <select class="w3-select w3-border w3-round" id="witheringid" name="witheringid" autofocus>
                        <option value="" disabled selected>Choose withering batch</option>
                        <?php 
                            $witheringList = get_data("witheringid", "tbl_withering");
                            while ($row = mysqli_fetch_array($witheringList)) {
                            echo "<option value='" . $row['witheringid'] . "'>Withering_" . $row['witheringid'] . "</option>";
                            }
                        ?>
                    </select>

                </div>
                <div class="w3-quarter">
                    <label>Weight of Withered Leaves</label>
                    <input class="w3-input w3-border w3-round" type="text" id="initialweight" name="initialweight" onchange="validateinitialweight()">
                </div>
                <div class="w3-quarter">
                    <label>Ingredient</label>
                    <select class="w3-select w3-border w3-round" id="ingredientid" name="ingredientid">
                        <option value="" disabled selected>Choose an ingredient</option>
                        <?php 
                        $ingredientList = get_data("ingredientid, ingredient", "tbl_ingredient");
                        while ($row = mysqli_fetch_array($ingredientList)) {
                            echo "<option value='" . $row['ingredientid'] . "'>" . $row['ingredient'] . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="w3-quarter">
                    <label>Ingredient Weight</label>
                    <input class="w3-input w3-border w3-round" type="text" id="ingredientweight"
                        name="ingredientweight" onchange="validateingredientweight()">
                </div>
            </div>
            <div class="w3-row-padding w3-margin-top">
                <div class="w3-quarter">
                    <label>Final Weight</label>
                    <input class="w3-input w3-border w3-round" type="text" id="finalweight" name="finalweight" onchange="validatefinalweight()">
                </div>
                <div class="w3-quarter">
                    <label>Rolling Pressure</label>
                    <select class="w3-select w3-border w3-round" id="rollingpressure" name="rollingpressure">
                        <option value="" disabled selected>Select pressure level</option>
                        <option value="low">Low</option>
                        <option value="medium">Medium</option>
                        <option value="high">High</option>
                    </select>
                </div>
                <div class="w3-quarter">
                    <label>Employee</label>
                    <select class="w3-select w3-border w3-round" id="empid" name="empid">
                        <option value="" disabled selected>Choose employee</option>
                        <?php 
                        $operatorList = get_data("empid, name", "tbl_employee");
                        while ($row = mysqli_fetch_array($operatorList)) {
                            echo "<option value='" . $row['empid'] . "'>" . $row['name'] . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="w3-quarter">
                    <label>&nbsp;</label>
                    <button type="button" class="w3-button w3-white w3-text-blue w3-margin-left w3-xxlarge"
                            onclick="addrolling()"
                            style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;">
                            <i class="fa fa-plus"></i>
                        </button>
                </div>
            </div>
        </form>
    </div>
    <div class="w3-container w3-margin-top">
        <div class="w3-responsive">
            <table id="tbl_rolling" class="w3-table w3-bordered">
                <thead>
                    <tr class="w3-green">
                        <th>Rolling ID</th>
                        <th>Withering ID</th>
                        <th>Weight of Withered Leaves</th>
                        <th>Ingredient</th>
                        <th>Ingredient Weight</th>
                        <th>Final Weight</th>
                        <th>Rolling Pressure</th>
                        <th>Employee</th>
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