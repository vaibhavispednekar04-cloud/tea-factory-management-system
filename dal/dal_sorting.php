<?php 
include("dal_db.php");  // Database connection
include("dal_load_data.php"); // Load required data

// Create the stored procedure
$procedure = "
DROP PROCEDURE IF EXISTS manage_sorting;
CREATE PROCEDURE manage_sorting(
    INOUT p_sortingid INT,
    IN p_fermentationid INT,
    IN p_empid INT,
    IN p_leaveid INT,
    IN p_grade VARCHAR(50),
    IN p_sortedweight DECIMAL(12,2),
    IN p_adduserdate DATETIME,
    IN p_mode TINYINT
)
BEGIN
    -- Insert Mode
    IF p_mode = 1 THEN
        INSERT INTO tbl_sorting (fermentationid, empid, leaveid, grade, sortedweight, adduserdate)
        VALUES (p_fermentationid, p_empid, p_leaveid, p_grade, p_sortedweight, p_adduserdate);
        SET p_sortingid = LAST_INSERT_ID();

    -- Delete Mode
    ELSEIF p_mode = 2 THEN
        DELETE FROM tbl_sorting WHERE sortingid = p_sortingid;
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

// Insert Sorting Record
if (isset($_POST["add_sorting"])) {
    mysqli_query($con, "SET @id = 0");
    $query = "CALL manage_sorting(@id, '" . $_POST['fermentationid'] . "', '" . $_POST['empid'] . "', '" . $_POST['leaveid'] . "', '" . $_POST['grade'] . "', '" . $_POST['sortedweight'] . "', '$currentDate', 1)";
    
    $result = mysqli_query($con, $query);
    $rs2 = mysqli_query($con, "SELECT @id");
    $row = mysqli_fetch_assoc($rs2);
    echo $row['@id'];
}

// Delete Sorting Record
if (isset($_POST["delete_sorting"])) {
    $sortingid = intval($_POST["sortingid"]);

    mysqli_query($con, "SET @id = " . $sortingid);
    $query = "CALL manage_sorting(@id, 0, 0, 0, '', 0, '$currentDate', 2)";
    
    $result = mysqli_query($con, $query);
    $rs2 = mysqli_query($con, "SELECT @id");
    $row = mysqli_fetch_assoc($rs2);
    echo $row['@id'];
}

// Fetch Sorting Records
// Fetch Sorting Records
if (isset($_POST["fetch_sorting"])) {
    $query = "SELECT 
                s.sortingid, 
                s.fermentationid, 
                s.empid, 
                e.name, 
                s.leaveid, 
                t.descriptions,
                s.grade, 
                s.sortedweight, 
                s.adduserdate  
              FROM tbl_sorting s
              LEFT JOIN tbl_fermentation f ON s.fermentationid = f.fermentationid
              LEFT JOIN tbl_employee e ON s.empid = e.empid
              LEFT JOIN tbl_tealeave t ON s.leaveid = t.leaveid"; 
    $result = mysqli_query($con, $query);
    $sortingData = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $sortingData[] = $row;
    }

    echo json_encode($sortingData);
}


?>
