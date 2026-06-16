<?php 
include("dal_db.php");
include("dal_load_data.php");

$procedure = "
DROP PROCEDURE IF EXISTS manage_withering;
CREATE PROCEDURE manage_withering(
    INOUT p_witheringid INT,
    IN p_batchid INT,
    IN p_initialweight DECIMAL(12,2),
    IN p_ingredientid INT,
    IN p_ingredientweight DECIMAL(12,2),
    IN p_finalweight DECIMAL(12,2),
    IN p_witheringmethod VARCHAR(255),
    IN p_empid VARCHAR(255),
    IN p_adduserdate DATETIME,
    IN p_mode TINYINT
)
BEGIN
    -- Insert Mode
    IF p_mode = 1 THEN
        INSERT INTO tbl_withering (batchid, initialweight, ingredientid, ingredientweight, finalweight, witheringmethod, empid)
        VALUES (p_batchid, p_initialweight, p_ingredientid, p_ingredientweight, p_finalweight, p_witheringmethod, p_empid);
        SET p_witheringid = LAST_INSERT_ID();

    -- Delete Mode
    ELSEIF p_mode = 2 THEN
        DELETE FROM tbl_withering WHERE witheringid = p_witheringid;
    END IF;
END;
";

if ($con->multi_query($procedure)) {
    do {} while ($con->next_result());
} else {
    die("Error creating procedure: " . $con->error);
}

date_default_timezone_set("Asia/Calcutta");
$currentDate = date("Y-m-d H:i:s");

// Insert Withering Record
if (isset($_POST["add_withering"])) {
    mysqli_query($con, "SET @id = 0");
    $query = "CALL manage_withering(@id, '".$_POST['batchid']."', '".$_POST['initialweight']."', '".$_POST['ingredientid']."', '".$_POST['ingredientweight']."', '".$_POST['finalweight']."', '".$_POST['witheringmethod']."', '".$_POST['empid']."', '$currentDate', 1)";
    
    $result = mysqli_query($con, $query);
    $rs2 = mysqli_query($con, "SELECT @id");
    $row = mysqli_fetch_assoc($rs2);
    echo $row['@id'];
}


// Delete Withering Record
if (isset($_POST["delete_withering"])) {
    $witheringid = intval($_POST["witheringid"]);

    mysqli_query($con, "SET @id = ".$witheringid);
    $query = "CALL manage_withering(@id, 0, 0, 0, 0, 0, 0, 0, '$currentDate', 2)";
    
    $result = mysqli_query($con, $query);
    $rs2 = mysqli_query($con, "SELECT @id");
    $row = mysqli_fetch_assoc($rs2);
    echo $row['@id'];
}

// Fetch Withering Records
if (isset($_POST["fetch_withering"])) {
    $query = "SELECT 
                w.witheringid, 
                s.batchid, 
                t.leavetype, 
                w.initialweight, 
                w.ingredientid, 
                i.ingredient, 
                w.ingredientweight, 
                w.finalweight, 
                w.witheringmethod, 
                w.empid, 
                e.name  
              FROM tbl_withering w
              LEFT JOIN tbl_teasupplier s ON w.batchid = s.batchid
              LEFT JOIN tbl_tealeave t ON s.leaveid = t.leaveid
              LEFT JOIN tbl_ingredient i ON w.ingredientid = i.ingredientid
              LEFT JOIN tbl_employee e ON w.empid = e.empid"; 
    
    $result = mysqli_query($con, $query);
    $witheringData = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $witheringData[] = $row;
    }

    echo json_encode($witheringData);
}


?>
