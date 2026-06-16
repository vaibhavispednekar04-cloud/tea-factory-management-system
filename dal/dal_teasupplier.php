<?php 
    include("dal_db.php");
    include("dal_load_data.php");

    $procedure = "
    DROP PROCEDURE IF EXISTS manage_teasupplier;
    CREATE PROCEDURE manage_teasupplier(
        INOUT p_batchid INT,
        IN p_name VARCHAR(255),
        IN p_address VARCHAR(255),
        IN p_phone VARCHAR(20),
        IN p_leaveid INT,
        IN p_quantity FLOAT,
        IN p_unit VARCHAR(50),
        IN p_priceperkg FLOAT,
        IN p_gst FLOAT,
        IN p_totalprice FLOAT,
        IN p_adduserdate DATETIME,
        IN p_mode TINYINT
    )
    BEGIN
        -- Insert Mode
        IF p_mode = 1 THEN
            INSERT INTO tbl_teasupplier (name, address, phone, leaveid, quantity, unit, priceperkg, gst, totalprice, adduserdate)
            VALUES (p_name, p_address, p_phone, p_leaveid, p_quantity, p_unit, p_priceperkg, p_gst, p_totalprice, p_adduserdate);
            SET p_batchid = LAST_INSERT_ID();

        -- Update Mode
        ELSEIF p_mode = 2 THEN
            UPDATE tbl_teasupplier 
            SET name = p_name, 
                address = p_address,
                phone = p_phone,
                leaveid = p_leaveid,
                quantity = p_quantity,
                unit = p_unit,
                priceperkg = p_priceperkg,
                gst = p_gst,
                totalprice = p_totalprice,
                adduserdate = p_adduserdate
            WHERE batchid = p_batchid;

        -- Delete Mode
        ELSEIF p_mode = 3 THEN
            DELETE FROM tbl_teasupplier WHERE batchid = p_batchid;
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
    $currentDate = date("Y-m-d H:i:s");

    if(isset($_POST["add_teasupplier"]))
    {
        mysqli_query($con, "set @id=0");
        $result = mysqli_query($con,"call manage_teasupplier(@id,'".$_POST['name']."','".$_POST['address']."','".$_POST['phone']."','".$_POST['leaveid']."','".$_POST['quantity']."','".$_POST['unit']."','".$_POST['priceperkg']."','".$_POST['gst']."','".$_POST['totalprice']."','".$currentDate."',1)");
        $rs2 = mysqli_query($con,"SELECT @id");
        $row = mysqli_fetch_assoc($rs2);
        echo $row['@id'];
    } 
    
    if(isset($_POST["update_teasupplier"]))
    {
        $batchid = intval($_POST["batchid"]);

        mysqli_query($con, "set @id=".$batchid);
        $result = mysqli_query($con,"call manage_teasupplier(@id,'".$_POST['name']."','".$_POST['address']."','".$_POST['phone']."','".$_POST['leaveid']."','".$_POST['quantity']."','".$_POST['unit']."','".$_POST['priceperkg']."','".$_POST['gst']."','".$_POST['totalprice']."','".$currentDate."',2)");
        $rs2 = mysqli_query($con,"SELECT @id");
        $row = mysqli_fetch_assoc($rs2);
        echo $row['@id'];
    } 

    if(isset($_POST["delete_teasupplier"]))
    {
        $batchid = intval($_POST["batchid"]);

        mysqli_query($con, "set @id=".$batchid);
        $result = mysqli_query($con,"call manage_teasupplier(@id,'-','-','-','-','0','-','0','0','0','".$currentDate."',3)");
        $rs2 = mysqli_query($con,"SELECT @id");
        $row = mysqli_fetch_assoc($rs2);
        echo $row['@id'];
    } 

    if (isset($_POST["fetch_teasuppliers"])) {
        $query = "SELECT s.batchid, s.name, s.address, s.phone, s.leaveid AS leaveid, t.leaveid, t.leavetype, 
                         s.quantity, s.unit, s.priceperkg, s.gst, s.totalprice, s.adduserdate
                  FROM tbl_teasupplier s
                  LEFT JOIN tbl_tealeave t ON s.leaveid = t.leaveid"; // Joining to get leavetype name
    
        $result = mysqli_query($con, $query);
        $suppliers = [];
    
        while ($row = mysqli_fetch_assoc($result)) {
            $suppliers[] = $row;
        }
        echo json_encode($suppliers);
    }
    
?>
