<?php 
    include("dal_db.php");
    include("dal_load_data.php");

    $procedure = "
    DROP PROCEDURE IF EXISTS manage_customer;
    CREATE PROCEDURE manage_customer(
        INOUT p_customerid INT,
        IN p_name VARCHAR(255),
        IN p_email VARCHAR(255),
        IN p_phone VARCHAR(20),
        IN p_customertype VARCHAR(100),
        IN p_address VARCHAR(255),
        IN p_pincode VARCHAR(10),
        IN p_adduserdate DATETIME,
        IN p_mode TINYINT
    )
    BEGIN
        -- Insert Mode
        IF p_mode = 1 THEN
            INSERT INTO tbl_customer (name, email, phone, customertype, address, pincode, adduserdate)
            VALUES (p_name, p_email, p_phone, p_customertype, p_address, p_pincode, p_adduserdate);
            SET p_customerid = LAST_INSERT_ID();

        -- Update Mode
        ELSEIF p_mode = 2 THEN
            UPDATE tbl_customer 
            SET name = p_name, 
                email = p_email,
                phone = p_phone,
                customertype = p_customertype,
                address = p_address,
                pincode = p_pincode,
                adduserdate = p_adduserdate
            WHERE customerid = p_customerid;

        -- Delete Mode
        ELSEIF p_mode = 3 THEN
            DELETE FROM tbl_customer WHERE customerid = p_customerid;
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

    if(isset($_POST["add_customer"]))
    {
        mysqli_query($con, "set @id=0");
        $result = mysqli_query($con,"call manage_customer(@id,'".$_POST['name']."','".$_POST['email']."','".$_POST['phone']."','".$_POST['customertype']."','".$_POST['address']."','".$_POST['pincode']."','".$currentDate."',1)");
        $rs2 = mysqli_query($con,"SELECT @id");
        $row = mysqli_fetch_assoc($rs2);
        echo $row['@id'];
    } 
    
    if(isset($_POST["update_customer"]))
    {
        $customerid = intval($_POST["customerid"]);

        mysqli_query($con, "set @id=".$customerid);
        $result = mysqli_query($con,"call manage_customer(@id,'".$_POST['name']."','".$_POST['email']."','".$_POST['phone']."','".$_POST['customertype']."','".$_POST['address']."','".$_POST['pincode']."','".$currentDate."',2)");
        $rs2 = mysqli_query($con,"SELECT @id");
        $row = mysqli_fetch_assoc($rs2);
        echo $row['@id'];
    } 

    if(isset($_POST["delete_customer"]))
    {
        $customerid = intval($_POST["customerid"]);

        mysqli_query($con, "set @id=".$customerid);
        $result = mysqli_query($con,"call manage_customer(@id,'-','-','-','-','-','-','".$currentDate."',3)");
        $rs2 = mysqli_query($con,"SELECT @id");
        $row = mysqli_fetch_assoc($rs2);
        echo $row['@id'];
    } 

    if (isset($_POST["fetch_customer"])) {
        $query = "SELECT customerid, name, email, phone, customertype, address, pincode FROM tbl_customer";
    
        $result = mysqli_query($con, $query);
        $customers = [];
    
        while ($row = mysqli_fetch_assoc($result)) {
            $customers[] = $row;
        }
    
        echo json_encode($customers);
    }
    
    if (isset($_POST["fetch_customertype_report"])) 
    {
        $customertype = $_POST["customerType"];

    if ($customertype == "Regular" || $customertype == "Wholesale") {
        $query = "SELECT customerid, name, email, phone, address, pincode, adduserdate 
                  FROM tbl_customer WHERE customertype = '$customertype'";

        $result = mysqli_query($con, $query);
        $customers = [];

        while ($row = mysqli_fetch_assoc($result)) {
            $customers[] = $row;
        }

        echo json_encode($customers);
    }
}
    
?>