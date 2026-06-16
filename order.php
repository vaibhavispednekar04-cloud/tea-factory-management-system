<?php 
    include ('dal/dal_db.php'); 
    include ('dal/dal_load_data.php'); 
?>

<!DOCTYPE html>
<html>

<head>
    <title>Order Management</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="js/order.js"></script>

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
        text-align: right;
    }
    </style>
</head>

<body>

    <div class="w3-container">
        <h3 class="w3-green w3-padding">Order Management</h3>
        <form id="orderForm" class="w3-container">
            <div class="w3-row-padding">
                <div class="w3-quarter">
                    <label>Customer</label>
                    <select class="w3-select w3-border w3-round" id="customerid" name="customerid" autofocus>
                        <option value="" disabled selected>Select Customer</option>
                        <?php 
                        $customerlist = get_data("customerid, name", "tbl_customer ");
                        if ($customerlist) {
                            while ($row = mysqli_fetch_array($customerlist)) {
                                echo "<option value='" . $row['customerid'] . "'>" . $row['name'] . "</option>";
                            }
                        }
                        ?>
                    </select>
                </div>

                <div class="w3-quarter">
                    <label>Tea Powder</label>
                    <select class="w3-select w3-border w3-round" id="teapowder" name="teapowder">
                        <option value="" disabled selected>Select Tea Powder</option>
                        <?php 
        // Fetch sortingid from tbl_sorting and descriptions from tbl_tealeave
        $leavelist = get_data("s.sortingid, t.descriptions  ,s.leaveid , t.leaveid","tbl_sorting s INNER JOIN tbl_tealeave t ON s.leaveid = t.leaveid");
        
        if ($leavelist) {
            while ($row = mysqli_fetch_array($leavelist)) {
                echo "<option value='" . $row['sortingid'] . "'>" . $row['descriptions'] . "</option>";
            }
        } else {
            echo "<option disabled>No data found</option>";
        }
        ?>
                    </select>
                </div>
                <div class="w3-quarter">
                    <label>Quantity</label>
                    <input class="w3-input w3-border w3-round" type="text" id="quantity" name="quantity"
                        onchage="validatequantity()">
                </div>
                <div class="w3-quarter">
                    <label>Unit</label>
                    <select class="w3-select w3-border w3-round" id="unit" name="unit">
                        <option value="" disabled selected>Choose unit</option>
                        <option value="kg">kg</option>
                        <option value="gm">gm</option>
                    </select>
                </div>

            </div>

            <div class="w3-row-padding w3-margin-top">
                <div class="w3-quarter">
                    <label>Price per KG</label>
                    <input class="w3-input w3-border w3-round" type="text" id="priceperkg" name="priceperkg"
                        onchange="validatepriceperkg()">
                </div>
                <div class="w3-quarter">
                    <label>GST (%)</label>
                    <input class="w3-input w3-border w3-round" type="text" id="gst" name="gst"
                        onchange="validategst()" placeholder="Enter GST Percentage">
                </div>
                <div class="w3-quarter">
                    <label>Total Price</label>
                    <input class="w3-input w3-border w3-round" type="text" id="totalprice" name="totalprice" readonly>
                </div>

                <div class="w3-quarter">
                    <label>Payment Status</label>
                    <select class="w3-select w3-border w3-round" id="paymentstatus" name="paymentstatus">
                        <option value="" disabled selected>Choose Payment Status</option>
                        <option value="Pending">Pending</option>
                        <option value="Paid">Paid</option>
                    </select>
                </div>
                <div class="w3-right">
                    <label>&nbsp;</label>
                    <button type="button" class="w3-button w3-white w3-text-blue w3-xxlarge" onclick="addorder()"
                        style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;">
                        <i class="fa fa-plus"></i>
                    </button>
                </div>

            </div>
        </form>
    </div>

    <div class="w3-container w3-margin-top">
        <table id="tbl_orders" class="w3-table w3-bordered">
            <thead>
                <tr class="w3-green">
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Tea Powder</th>
                    <th>Quantity</th>
                    <th>Unit</th>
                    <th>Price per KG</th>
                    <th>Total Price</th>
                    <th>Payment Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>

</body>

</html>