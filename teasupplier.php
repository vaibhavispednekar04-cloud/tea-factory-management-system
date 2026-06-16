<?php 
    include ('dal/dal_db.php'); 
    include ('dal/dal_load_data.php'); 
?>

<!DOCTYPE html>
<html>

<head>
    <title>Tea Supplier</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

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
    <script src="js/teasupplier.js"></script>
</head>

<body>
    <div class="w3-container">
        <h3 class="w3-green w3-padding">Tea Supplier Information</h3>
        <form id="supplierform" class="w3-container">
            <div class="w3-row-padding">
                <div class="w3-third">
                    <label>Name</label>
                    <input class="w3-input w3-border w3-round" type="text" id="name" onchange="validatename()"
                        autofocus>
                </div>
                <div class="w3-third">
                    <label>Address</label>
                    <input class="w3-input w3-border w3-round" type="text" id="address" onchange="validateaddress()"
                        >
                </div>
                <div class="w3-third">
                    <label>Phone</label>
                    <input class="w3-input w3-border w3-round" type="text" id="phone" onchange="validatephone()"
                        maxlength="10" >
                </div>
            </div>
            <div class="w3-row-padding">
                <div class="w3-third">
                    <label>Leave Type</label>
                    <select class="w3-select w3-border w3-round" id="leavetype" name="leavetype" onchange="">
                        <option value="" disabled selected>Choose a leave type</option>
                        <?php 
                        $leavetypelist = get_data("leaveid,leavetype", "tbl_tealeave");
                        if ($leavetypelist) {
                            while ($row = mysqli_fetch_array($leavetypelist)) {
                                echo "<option value='" . $row['leaveid'] . "'>" . $row['leavetype'] . "</option>";
                            }
                        }
                        ?>
                    </select>
                </div>
                <div class="w3-third">
                    <label>Quantity</label>
                    <input class="w3-input w3-border w3-round" type="text" id="quantity" onchange="validatequantity()">
                </div>
                <div class="w3-third">
                    <label>Unit</label>
                    <select class="w3-select w3-border w3-round" id="unit">
                        <option value="" disabled selected>Select Unit</option>
                        <option value="Kg">Kg</option>
                        <option value="Gram">Gram</option>
                    </select>
                </div>
            </div>
            <div class="w3-row-padding">
                <div class="w3-quarter">
                    <label>Price per KG</label>
                    <input class="w3-input w3-border w3-round" type="text" id="priceperkg" onchange="validateprice()">
                </div>
                <div class="w3-quarter">
                    <label>GST (%)</label>
                    <input class="w3-input w3-border w3-round" type="text" id="gst" onchange="validategst()">
                </div>
                <div class="w3-quarter">
                    <label>Total Price</label>
                    <div class="w3-row" style="display: flex; align-items: center;">
                        <input class="w3-input w3-border w3-round" type="text" id="totalprice" >
                        <button type="button" class="w3-button w3-white w3-text-blue w3-margin-left w3-xxlarge"
                            onclick="addsupplier()"
                            style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;">
                            <i class="fa fa-plus"></i>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <div class="w3-container w3-margin-top">
        <div class="w3-responsive">
            <table id="tbl_teasupplier" class="w3-table w3-bordered">
                <thead>
                    <tr class="w3-green">
                        <th>Batch ID</th>
                        <th>Name</th>
                        <th>Address</th>
                        <th>Phone</th>
                        <th class="w3-hide">Type Id</th>
                        <th>Type</th>
                        <th>Quantity</th>
                        <th>Unit</th>
                        <th>Price per KG</th>
                        <th>GST</th>
                        <th>Total Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Data will be inserted here -->
                </tbody>
            </table>
        </div>
    </div>

</body>

</html>