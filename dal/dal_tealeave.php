<?php 
    include("dal_db.php");
    include("dal_load_data.php");

    $procedure = "
    DROP PROCEDURE IF EXISTS tealeave;
    CREATE PROCEDURE tealeave(
        INOUT p_leave_id INT,
        IN p_leavetype VARCHAR(255),  
        IN p_description VARCHAR(255), 
        IN p_adduserdate DATETIME, 
        IN p_mode TINYINT
    )
    BEGIN
        -- Insert Mode
        IF p_mode = 1 THEN
            INSERT INTO tbl_tealeave (leavetype, descriptions, adduserdate)
            VALUES (p_leavetype, p_description, p_adduserdate);
            SET p_leave_id = LAST_INSERT_ID(); -- Get the inserted ID

        -- Update Mode
        ELSEIF p_mode = 2 THEN
            UPDATE tbl_tealeave 
            SET leavetype = p_leavetype, 
                descriptions = p_description, 
                adduserdate = p_adduserdate
            WHERE leaveid = p_leave_id;

        -- Delete Mode
        ELSEIF p_mode = 3 THEN
            DELETE FROM tbl_tealeave WHERE leaveid = p_leave_id;
        END IF;
    END;
    ";

// Execute Procedure Creation (Use multi_query)
if ($con->multi_query($procedure)) {
    do {
        // Flush multi-query results
    } while ($con->next_result());
} else {
    die("Error creating procedure: " . $con->error);
}

    date_default_timezone_set("Asia/Calcutta");
    $currentDate = date("Y-m-d H:i:s");
    if(isset($_POST["add_leavetype"]))
    {
        mysqli_query($con, "set @id=0");
        $result = mysqli_query($con,"call tealeave(@id,'".$_POST['leavetype']."','".$_POST['descriptions']."','".$currentDate."',1)");
        //echo "set @id=0; call tealeave(@id,'".$_POST['leavetype']."','".$_POST['descriptions']."','".$currentDate."',1)";
        $rs2 = mysqli_query($con,"SELECT @id");
        $row = mysqli_fetch_assoc($rs2);
        echo $row['@id'];
    } 
    
    if(isset($_POST["update_leavetype"]))
    {
        $leaveid = intval($_POST["leaveid"]);

        mysqli_query($con, "set @id=".$leaveid);
        $result = mysqli_query($con,"call tealeave(@id,'".$_POST['leavetype']."','".$_POST['descriptions']."','".$currentDate."',2)");
        //echo "set @id=0; call tealeave(@id,'".$_POST['leavetype']."','".$_POST['descriptions']."','".$currentDate."',1)";
        $rs2 = mysqli_query($con,"SELECT @id");
        $row = mysqli_fetch_assoc($rs2);
        echo $row['@id'];
    } 

    if(isset($_POST["delete_leavetype"]))
    {
        $leaveid = intval($_POST["leaveid"]);

        mysqli_query($con, "set @id=".$leaveid);
        $result = mysqli_query($con,"call tealeave(@id,'-','-','".$currentDate."',3)");
        //echo "set @id=0; call tealeave(@id,'".$_POST['leavetype']."','".$_POST['descriptions']."','".$currentDate."',1)";
        $rs2 = mysqli_query($con,"SELECT @id");
        $row = mysqli_fetch_assoc($rs2);
        echo $row['@id'];
    } 

    if(isset($_POST["fetch_leavetypes"]))
    {
        $getdata=get_data("leaveid,leavetype,descriptions","tbl_tealeave");
                    
        while($row=mysqli_fetch_assoc($getdata))
        {
            $tealeave[]=$row;
        }
        echo json_encode($tealeave);
    } 
?>