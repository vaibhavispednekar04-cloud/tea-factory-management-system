<!DOCTYPE html>
<html lang="en">

<head>
    <title>Select Report</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="js/report.js"></script>

    <style>
    body {
        font-family: 'Roboto', sans-serif;
        font-weight: 400;
    }

    .w3-container {
        margin: auto;
    }

    .form-group {
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .w3-select,
    .w3-input {
        flex: 1;
        height: 38px !important;
        padding: 5px 10px !important;
    }
    </style>
</head>

<body>
    <div class="w3-container">
        <h3 class="w3-green w3-padding">Reports</h3>
        <div class="w3-row-padding">
            <div class="w3-third">
                <h4>Select a Report</h4>
                <select class="w3-select w3-border w3-round" id="selectreport" name="selectreport"
                    onchange="redirecttoreport()">
                    <option value="">Select a Report</option>
                    <option value="teasupplier">Tea Supplier Report</option>
                    <option value="ingredientsupplier">Ingredient Supplier Report</option>
                    <option value="employee">Employee Report</option>
                    <option value="product">Product Report</option>
                    <option value="customer">customer Type Report</option>
                    <option value="order">Order Report</option>
                    <option value="payment">Payment Report</option>
                </select>
            </div>
        </div>
        <div id="reportContainer" class="w3-responsive w3-padding">

        </div>
    </div>
</body>

</html>