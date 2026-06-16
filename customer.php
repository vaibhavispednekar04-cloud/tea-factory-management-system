<?php 
    include ('dal/dal_db.php'); 
    include ('dal/dal_load_data.php'); 
?>

<!DOCTYPE html>
<html>

<head>
    <title>Customer Information</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

    <script src="js/customer.js"></script>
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

    .add-button {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    </style>
</head>

<body>
    <div class="w3-container">
        <h3 class="w3-green w3-padding">Customer Information</h3>
        <form id="customerForm" class="w3-container">
            <div class="w3-row-padding">
                <div class="w3-third">
                    <label>Full Name</label>
                    <input class="w3-input w3-border w3-round" type="text" id="name" name="name"
                        onchange="validatename()">
                </div>
                <div class="w3-third">
                    <label>Email</label>
                    <input class="w3-input w3-border w3-round" type="email" id="email" name="email"
                        onchange="validateemail()">
                </div>
                <div class="w3-third">
                    <label>Phone Number</label>
                    <input class="w3-input w3-border w3-round" type="text" id="phone" name="phone"
                        onchange="validatephone()" maxlength="10">
                </div>
            </div>

            <div class="w3-row-padding w3-margin-top">
                <div class="w3-quarter">
                    <label>Customer Type</label>
                    <select class="w3-select w3-border w3-round" id="customertype" name="customertype">
                        <option value="" disabled selected>Choose Customer Type</option>
                        <option value="Regular">Regular</option>
                        <option value="Wholesale">Wholesale</option>
                    </select>
                </div>
                <div class="w3-quarter">
                    <label>Address</label>
                    <input class="w3-input w3-border w3-round" type="text" id="address" name="address"
                        onchange="validateaddress()">
                </div>
                <div class="w3-quarter">
                    <label>Pin Code</label>
                    <input class="w3-input w3-border w3-round" type="text" id="pincode" name="pincode"
                        onchange="validatepincode()">
                </div>
                <div class="w3-quarter w3-center w3-margin-top">
                    <button type="button" class="w3-button w3-white w3-text-blue w3-margin-left w3-xxlarge"
                        onclick="addcustomer()"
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
            <table id="tbl_customer" class="w3-table w3-bordered">
                <thead>
                    <tr class="w3-green">
                        <th>Customer Id</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone Number</th>
                        <th>Customer Type</th>
                        <th>Address</th>
                        <th>Postal Code</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
    </div>


</body>

</html>