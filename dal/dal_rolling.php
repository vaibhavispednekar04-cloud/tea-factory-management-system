<?php 
include("dal_db.php");  // Database connection
include("dal_load_data.php"); // Load required data

// Create the stored procedure
$procedure = "
DROP PROCEDURE IF EXISTS manage_rolling;
CREATE PROCEDURE manage_rolling(
    INOUT p_rollingid INT,
    IN p_witheringid INT,
    IN p_initialweight DECIMAL(12,2),
    IN p_ingredientid INT,
    IN p_ingredientweight DECIMAL(12,2),
    IN p_finalweight DECIMAL(12,2),
    IN p_rollingpressure VARCHAR(255),
    IN p_empid VARCHAR(255),
    IN p_adduserdate DATETIME,
    IN p_mode TINYINT
)
BEGIN
    -- Insert Mode
    IF p_mode = 1 THEN
        INSERT INTO tbl_rolling (witheringid, initialweight, ingredientid, ingredientweight, finalweight, rollingpressure, empid, adduserdate)
        VALUES (p_witheringid, p_initialweight, p_ingredientid, p_ingredientweight, p_finalweight, p_rollingpressure, p_empid, p_adduserdate);
        SET p_rollingid = LAST_INSERT_ID();

    -- Delete Mode
    ELSEIF p_mode = 2 THEN
        DELETE FROM tbl_rolling WHERE rollingid = p_rollingid;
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

// Insert Rolling Record
if (isset($_POST["add_rolling"])) {
    mysqli_query($con, "SET @id = 0");
    $query = "CALL manage_rolling(@id, '" . $_POST['witheringid'] . "', '" . $_POST['initialweight'] . "', '" . $_POST['ingredientid'] . "', '" . $_POST['ingredientweight'] . "', '" . $_POST['finalweight'] . "','" . $_POST['rollingpressure'] . "', '" . $_POST['empid'] . "', '$currentDate', 1)";
    
    $result = mysqli_query($con, $query);
    $rs2 = mysqli_query($con, "SELECT @id");
    $row = mysqli_fetch_assoc($rs2);
    echo $row['@id'];
}

// Delete Rolling Record
if (isset($_POST["delete_rolling"])) {
    $rollingid = intval($_POST["rollingid"]);

    mysqli_query($con, "SET @id = " . $rollingid);
    $query = "CALL manage_rolling(@id, 0, 0, 0, 0, ,0, 0, '', '$currentDate', 2)";
    
    $result = mysqli_query($con, $query);
    $rs2 = mysqli_query($con, "SELECT @id");
    $row = mysqli_fetch_assoc($rs2);
    echo $row['@id'];
}

// Fetch Rolling Records
if (isset($_POST["fetch_rolling"])) {
    $query = "SELECT 
                r.rollingid, 
                w.witheringid, 
                r.initialweight, 
                r.ingredientid, 
                i.ingredient, 
                r.ingredientweight, 
                r.finalweight, 
                r.rollingpressure,
                r.empid, 
                e.name  
              FROM tbl_rolling r
              LEFT JOIN tbl_withering w ON r.witheringid = w.witheringid
              LEFT JOIN tbl_ingredient i ON r.ingredientid = i.ingredientid
              LEFT JOIN tbl_employee e ON r.empid = e.empid"; 
    
    $result = mysqli_query($con, $query);
    $rollingData = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $rollingData[] = $row;
    }

    echo json_encode($rollingData);
}

?>
