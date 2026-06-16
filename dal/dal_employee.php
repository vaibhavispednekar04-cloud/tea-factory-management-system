<?php 
    include("dal_db.php");
    include("dal_load_data.php");

    $procedure = "
    DROP PROCEDURE IF EXISTS manage_employee;
    CREATE PROCEDURE manage_employee(
        INOUT p_empid INT,
        IN p_name VARCHAR(255),
        IN p_address VARCHAR(255),
        IN p_phone VARCHAR(20),
        IN p_email VARCHAR(255),
        IN p_jobrole VARCHAR(100),
        IN p_salary FLOAT,
        IN p_adduserdate DATETIME,
        IN p_mode TINYINT
    )
    BEGIN
        -- Insert Mode
        IF p_mode = 1 THEN
            INSERT INTO tbl_employee (name, address, phone, email, jobrole, salary, adduserdate)
            VALUES (p_name, p_address, p_phone, p_email, p_jobrole, p_salary, p_adduserdate);
            SET p_empid = LAST_INSERT_ID();

        -- Update Mode
        ELSEIF p_mode = 2 THEN
            UPDATE tbl_employee 
            SET name = p_name, 
                address = p_address,
                phone = p_phone,
                email = p_email,
                jobrole = p_jobrole,
                salary = p_salary,
                adduserdate = adduserdate
            WHERE empid = p_empid;

        -- Delete Mode
        ELSEIF p_mode = 3 THEN
            DELETE FROM tbl_employee WHERE empid = p_empid;
        END IF;
    END;
    ";

    if ($con->multi_query($procedure)) {
        do {
            
        } while ($con->next_result());
    } else {
        die("Error creating procedure: " . $con->error);
    }

    date_default_timezone_set("Asia/Calcutta");
    $currentDate = date("Y-m-d");

    if(isset($_POST["add_employee"]))
    {
        mysqli_query($con, "set @id=0");
        $result = mysqli_query($con,"call manage_employee(@id,'".$_POST['name']."','".$_POST['address']."','".$_POST['phone']."','".$_POST['email']."','".$_POST['jobrole']."','".$_POST['salary']."','".$currentDate."',1)");
        $rs2 = mysqli_query($con,"SELECT @id");
        $row = mysqli_fetch_assoc($rs2);
        echo $row['@id'];
    } 
    
    if(isset($_POST["update_employee"]))
    {
        $empid = intval($_POST["empid"]);

        mysqli_query($con, "set @id=".$empid);
        $result = mysqli_query($con,"call manage_employee(@id,'".$_POST['name']."','".$_POST['address']."','".$_POST['phone']."','".$_POST['email']."','".$_POST['jobrole']."','".$_POST['salary']."','".$currentDate."',2)");
        $rs2 = mysqli_query($con,"SELECT @id");
        $row = mysqli_fetch_assoc($rs2);
        echo $row['@id'];
    } 

    if(isset($_POST["delete_employee"]))
    {
        $empid = intval($_POST["empid"]);

        mysqli_query($con, "set @id=".$empid);
        $result = mysqli_query($con,"call manage_employee(@id,'-','-','-','-','-',0,'".$currentDate."',3)");
        $rs2 = mysqli_query($con,"SELECT @id");
        $row = mysqli_fetch_assoc($rs2);
        echo $row['@id'];
    } 

    if (isset($_POST["fetch_employee"])) {
        $query = "SELECT empid, name, address, phone, email, jobrole, salary FROM tbl_employee";
    
        $result = mysqli_query($con, $query);
        $employees = [];
    
        while ($row = mysqli_fetch_assoc($result)) {
            $employees[] = $row;
        }
    
        echo json_encode($employees);
    }

if (isset($_POST['fetch_employee_report'])) {
    $sql = "SELECT e.empid, e.name, e.address, e.phone, 
            GROUP_CONCAT(DISTINCT CASE WHEN w.empid IS NOT NULL THEN 'Withering' END SEPARATOR ', ') AS withering,
            GROUP_CONCAT(DISTINCT CASE WHEN r.empid IS NOT NULL THEN 'Rolling' END SEPARATOR ', ') AS rolling,
            GROUP_CONCAT(DISTINCT CASE WHEN f.empid IS NOT NULL THEN 'Fermentation' END SEPARATOR ', ') AS fermentation,
            GROUP_CONCAT(DISTINCT CASE WHEN s.empid IS NOT NULL THEN 'Sorting' END SEPARATOR ', ') AS sorting
            FROM tbl_employee e
            LEFT JOIN tbl_withering w ON e.empid = w.empid
            LEFT JOIN tbl_rolling r ON e.empid = r.empid
            LEFT JOIN tbl_fermentation f ON e.empid = f.empid
            LEFT JOIN tbl_sorting s ON e.empid = s.empid
            GROUP BY e.empid";

    $result = $con->query($sql);
    $data = array();

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            // Combine all phases into one column
            $phases = array_filter([$row['withering'], $row['rolling'], $row['fermentation'], $row['sorting']]);
            $row['phases'] = implode(', ', $phases);
            unset($row['withering'], $row['rolling'], $row['fermentation'], $row['sorting']); // Remove individual phase columns
            $data[] = $row;
        }
    }
    echo json_encode($data);
}

?>