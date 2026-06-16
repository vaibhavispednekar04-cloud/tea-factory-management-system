function redirecttoreport() {
    var reportType = $("#selectreport").val();
    if (reportType === "teasupplier") {
        $.ajax({
            url: "dal/dal_teasupplier.php",
            type: "POST",
            data: {
                fetch_teasuppliers: 'fetch_teasuppliers'
            },
            success: function (response) {
                var data = JSON.parse(response);
                var tableHTML = '<table id="reportTable" class="w3-table-all">';
                tableHTML += '<thead><tr><th>Batch ID</th><th>Name</th><th>Address</th><th>Phone</th><th>Leave Type</th><th>Quantity</th><th>Unit</th><th>Price</th><th>Purchased Date</th></tr></thead><tbody>';

                data.forEach(row => {
                    let formattedDate = new Date(row.adduserdate).toISOString().split('T')[0]; 

                    tableHTML += `<tr>
                        <td>${row.batchid}</td>
                        <td>${row.name}</td>
                        <td>${row.address}</td>
                        <td>${row.phone}</td>
                        <td>${row.leavetype}</td>
                        <td>${row.quantity}</td>
                        <td>${row.unit}</td>
                        <td>${row.totalprice}</td>
                        <td>${formattedDate}</td> 
                    </tr>`;
                });

                tableHTML += '</tbody></table>';
                $("#reportContainer").html(tableHTML);
                $("#reportTable").DataTable();
            },
            error: function () {
                $("#reportContainer").html("<p class='w3-text-red'>Failed to load data.</p>");
            }
        });
    }
    else if (reportType === "ingredientsupplier") {
        $.ajax({
            url: "dal/dal_ingredientsupplier.php",
            type: "POST",
            data: {
                fetch_supplier: 'fetch_supplier'
            },
            success: function (response) {
                alert(response);
                var data = JSON.parse(response);
                var tableHTML = '<table id="reportTable" class="w3-table-all">';
                tableHTML += '<thead><tr><th>Additive ID</th><th>Name</th><th>Address</th><th>Phone</th><th>Ingredient</th><th>Quantity</th><th>Price</th><th>Purchased Date</th></tr></thead><tbody>';

                data.forEach(row => {
                    let formattedDate = new Date(row.adduserdate).toISOString().split('T')[0]; 

                    tableHTML += `<tr>
                        <td>${row.additiveid}</td>
                        <td>${row.name}</td>
                        <td>${row.address}</td>
                        <td>${row.phone}</td>
                        <td>${row.ingredient}</td>
                        <td>${row.quantity}</td>
                        <td>${row.totalprice}</td>
                        <td>${formattedDate}</td> 
                    </tr>`;
                });

                tableHTML += '</tbody></table>';
                $("#reportContainer").html(tableHTML);
                $("#reportTable").DataTable();
            },
            error: function () {
                $("#reportContainer").html("<p class='w3-text-red'>Failed to load data.</p>");
            }
        });
    }
    else if (reportType === "employee") {
        $.ajax({
            url: "dal/dal_employee.php",
            type: "POST",
            data: {
                fetch_employee_report: 'fetch_employee_report'
            },
            success: function (response) {
                alert(response);
                var data = JSON.parse(response);
                var tableHTML = '<table id="reportTable" class="w3-table-all">';
                tableHTML += '<thead><tr><th>Employee ID</th><th>Name</th><th>Address</th><th>Phone</th><th>Phases Worked In</th></tr></thead><tbody>';

                data.forEach(row => {
                    tableHTML += `<tr>
                        <td>${row.empid}</td>
                        <td>${row.name}</td>
                        <td>${row.address}</td>
                        <td>${row.phone}</td>
                        <td>${row.phases}</td>
                    </tr>`;
                });

                tableHTML += '</tbody></table>';
                $("#reportContainer").html(tableHTML);
                $("#reportTable").DataTable();
            },
            error: function () {
                $("#reportContainer").html("<p class='w3-text-red'>Failed to load data.</p>");
            }
        });
    }
    else if (reportType === "product") {
        $.ajax({
            url: "dal/dal_sorting.php",
            type: "POST",
            data: {
                fetch_sorting: 'fetch_sorting'
            },
            success: function (response) {
                alert(response);
                var data = JSON.parse(response);
                var tableHTML = '<table id="reportTable" class="w3-table-all">';
                tableHTML += '<thead><tr><th>Tea Power ID</th><th>Employee Name</th><th>Tea powder</th><th>Grade</th><th>Sorted Weight</th><th>Date</th></tr></thead><tbody>';

                data.forEach(row => {
                    let formattedDate = new Date(row.adduserdate).toISOString().split('T')[0]; 
                    tableHTML += `<tr>
                        <td>${row.sortingid}</td>
                        <td>${row.name}</td>
                        <td>${row.descriptions}</td>
                        <td>${row.grade}</td>
                        <td>${row.sortedweight}</td>
                        <td>${formattedDate}</td> 
                    </tr>`;
                });

                tableHTML += '</tbody></table>';
                $("#reportContainer").html(tableHTML);
                $("#reportTable").DataTable();
            },
            error: function () {
                $("#reportContainer").html("<p class='w3-text-red'>Failed to load data.</p>");
            }
        });
    }
    else if (reportType === "customer") {
        $("#customerTypeContainer").remove();

        var customerTypeHTML = `
            <div class="w3-third" id="customerTypeContainer">
                <h4>Select Customer Type</h4>
                <select class="w3-select w3-border w3-round" id="selectCustomerType" onchange="fetchCustomerReport()">
                    <option value="">Select Custemer Type</option>    
                    <option value="Regular">Regular</option>
                    <option value="Wholesale">Wholesale</option>
                </select>
            </div>`;

        // Insert the dropdown after the report selection
        $("#selectreport").parent().after(customerTypeHTML);

        // Function to fetch and display customer report
        function fetchCustomerReport() {
            var customerType = $("#selectCustomerType").val(); 

            $.ajax({
                url: "dal/dal_customer.php",
                type: "POST",
                data: {
                    fetch_customertype_report: 'fetch_customertype_report',
                    customerType: customerType 
                },
                success: function (response) {
                    alert(response)
                    var data = JSON.parse(response);
                    var tableHTML = '<table id="reportTable" class="w3-table-all">';
                    tableHTML += '<thead><tr><th>Customer ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Customer Type</th><th>Address</th><th>Pincode</th><th>Date</th></tr></thead><tbody>';

                    data.forEach(row => {
                        let formattedDate = new Date(row.adduserdate).toISOString().split('T')[0]; 
                        tableHTML += `<tr>
                            <td>${row.customerid}</td>
                            <td>${row.name}</td>
                            <td>${row.email}</td>
                            <td>${row.phone}</td>
                            <td>${row.address}</td>
                            <td>${row.pincode}</td>
                            <td>${formattedDate}</td> 
                        </tr>`;
                    });

                    tableHTML += '</tbody></table>';
                    $("#reportContainer").html(tableHTML);
                    $("#reportTable").DataTable();
                },
                error: function () {
                    $("#reportContainer").html("<p class='w3-text-red'>Failed to load data.</p>");
                }
            });
        }

        fetchCustomerReport();

        $("#selectCustomerType").change(function () {
            fetchCustomerReport();
        });
    }
    else if (reportType === "order") {
        $.ajax({
            url: "dal/dal_order.php",
            type: "POST",
            data: {
                fetch_order: 'fetch_order'
            },
            success: function (response) {
                alert(response);
                var data = JSON.parse(response);
                var tableHTML = '<table id="reportTable" class="w3-table-all">';
                tableHTML += '<thead><tr><th>Order ID</th><th>Customer Name</th><th>Tea Powder</th><th>Quantity</th><th>Total Price</th><th>Payment Status</th><th>Date</th></tr></thead><tbody>';
    
                data.forEach(row => {
                    let formattedDate = new Date(row.adduserdate).toISOString().split('T')[0]; // Format date
                    tableHTML += `<tr>
                        <td>${row.orderid}</td>
                        <td>${row.name}</td> 
                        <td>${row.descriptions}</td> 
                        <td>${row.quantity}</td>
                        <td>${row.totalprice}</td>
                        <td>${row.paymentstatus}</td>
                        <td>${formattedDate}</td> 
                    </tr>`;
                });
    
                tableHTML += '</tbody></table>';
                $("#reportContainer").html(tableHTML);
                $("#reportTable").DataTable();
            },
            error: function () {
                $("#reportContainer").html("<p class='w3-text-red'>Failed to load data.</p>");
            }
        });
    }
    
    else if (reportType === "payment") {
        $("#paymentStatusContainer").remove(); // Remove existing dropdown if present
    
        var paymentStatusHTML = `
            <div class="w3-third" id="paymentStatusContainer">
                <h4>Select Payment Status</h4>
                <select class="w3-select w3-border w3-round" id="selectPaymentStatus" onchange="fetchPaymentReport()">
                    <option value="">Select Payment Status</option>    
                    <option value="Paid">Paid</option>
                    <option value="Pending">Pending</option>
                </select>
            </div>`;
    
        // Insert the dropdown after the report selection
        $("#selectreport").parent().after(paymentStatusHTML);
    
        // Function to fetch and display payment report
        function fetchPaymentReport() {
            var paymentStatus = $("#selectPaymentStatus").val(); 
    
            $.ajax({
                url: "dal/dal_order.php",
                type: "POST",
                data: {
                    fetch_payment_report: 'fetch_payment_report',
                    paymentStatus: paymentStatus 
                },
                success: function (response) {
                    alert(response);
                    var data = JSON.parse(response);
                    var tableHTML = '<table id="reportTable" class="w3-table-all">';
                    tableHTML += '<thead><tr><th>Order ID</th><th>Customer Name</th><th>Tea Powder</th><th>Quantity</th><th>Total Price</th><th>Payment Status</th><th>Date</th></tr></thead><tbody>';
    
                    data.forEach(row => {
                        let formattedDate = new Date(row.adduserdate).toISOString().split('T')[0]; 
                        tableHTML += `<tr>
                            <td>${row.orderid}</td>
                            <td>${row.customer_name}</td>
                            <td>${row.leave_description}</td>
                            <td>${row.quantity}</td>
                            <td>${row.totalprice}</td>
                            <td>${row.paymentstatus}</td>
                            <td>${formattedDate}</td> 
                        </tr>`;
                    });
    
                    tableHTML += '</tbody></table>';
                    $("#reportContainer").html(tableHTML);
                    $("#reportTable").DataTable();
                },
                error: function () {
                    $("#reportContainer").html("<p class='w3-text-red'>Failed to load data.</p>");
                }
            });
        }
    
        fetchPaymentReport();
    
        $("#selectPaymentStatus").change(function () {
            fetchPaymentReport();
        });
    }
    
    else {
        $("#reportContainer").html("");
    }
}
