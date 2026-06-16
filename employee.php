<!DOCTYPE html>
<html>

<head>
    <title>Employee Management</title>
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
    </style>
    <script src="js/employee.js"></script>
</head>

<body>
    <div class="w3-container">
        <h3 class="w3-green w3-padding">Employee Information</h3>
        <form id="employeeForm" class="w3-container">
            <div class="w3-row-padding">
                <div class="w3-third">
                    <label>Name</label>
                    <input class="w3-input w3-border w3-round" type="text" id="name"  autofocu onchange="validatename()" autofocus>
                </div>
                <div class="w3-third">
                    <label>Address</label>
                    <input class="w3-input w3-border w3-round" type="text" id="address"  onchange="validateaddress()">
                </div>
                <div class="w3-third">
                    <label>Contact</label>
                    <input class="w3-input w3-border w3-round" type="text" id="phone" maxlength="10" onchange="validatephone()">
                </div>
            </div>
            <div class="w3-row-padding">
                <div class="w3-third">
                    <label>Email</label>
                    <input class="w3-input w3-border w3-round" type="email" id="email" onchange="validateemail()">
                </div>
                <div class="w3-third">
                    <label>Job Role</label>
                    <input class="w3-input w3-border w3-round" type="text" id="jobrole" onchange="validatejobrole()">
                </div>
                <div class="w3-third">
                    <label>Salary</label>
                    <div class="w3-row" style="display: flex; align-items: center;">
                        <input class="w3-input w3-border w3-round" type="text" id="salary" onchange="validatesalary()">
                        <button type="button" class="w3-button w3-white w3-text-blue w3-margin-left w3-xxlarge"
                            onclick="addemployee()"
                            style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;">
                            <i class="fa fa-plus"></i>
                        </button>
                    </div>
                </div>
            </div>
            <br>
            
        </form>
        <table id="tbl_employee" class="w3-table w3-bordered">
                <thead class="w3-green">
                    <tr>
                        <th>Employee ID</th>
                        <th>Name</th>
                        <th>Address</th>
                        <th>Contact</th>
                        <th>Email</th>
                        <th>Job Role</th>
                        <th>Salary</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Data will be inserted here -->
                </tbody>
            </table>
    </div>
</body>

</html>
