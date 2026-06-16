<?php 
include("dal_db.php");  // Database connection
include("dal_load_data.php"); // Load required data

// Create the stored procedure
$procedure = "
DROP PROCEDURE IF EXISTS manage_fermentation;
CREATE PROCEDURE manage_fermentation(
    INOUT p_fermentationid INT,
    IN p_rollingid INT,
    IN p_rolledweight DECIMAL(12,2),
    IN p_ingredientid INT,
    IN p_ingredientweight DECIMAL(12,2),
    IN p_finalweight DECIMAL(12,2),
    IN p_colorchange VARCHAR(100),
    IN p_empid INT,
    IN p_adduserdate DATETIME,
    IN p_mode TINYINT
)
BEGIN
    -- Insert Mode
    IF p_mode = 1 THEN
        INSERT INTO tbl_fermentation (rollingid, rolledweight, ingredientid, ingredientweight, finalweight, colorchange, empid, adduserdate)
        VALUES (p_rollingid, p_rolledweight, p_ingredientid, p_ingredientweight, p_finalweight, p_colorchange, p_empid, p_adduserdate);
        SET p_fermentationid = LAST_INSERT_ID();

    -- Delete Mode
    ELSEIF p_mode = 2 THEN
        DELETE FROM tbl_fermentation WHERE fermentationid = p_fermentationid;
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

// Insert Fermentation Record
if (isset($_POST["add_fermentation"])) {
    mysqli_query($con, "SET @id = 0");
    $query = "CALL manage_fermentation(@id, '" . $_POST['rollingid'] . "', '" . $_POST['rolledweight'] . "', '" . $_POST['ingredientid'] . "', '" . $_POST['ingredientweight'] . "', '" . $_POST['finalweight'] . "', '" . $_POST['colorchange'] . "', '" . $_POST['empid'] . "', '$currentDate', 1)";
    
    $result = mysqli_query($con, $query);
    $rs2 = mysqli_query($con, "SELECT @id");
    $row = mysqli_fetch_assoc($rs2);
    echo $row['@id'];
}

// Delete Fermentation Record
if (isset($_POST["delete_fermentation"])) {
    $fermentationid = intval($_POST["fermentationid"]);

    mysqli_query($con, "SET @id = " . $fermentationid);
    $query = "CALL manage_fermentation(@id, 0, 0, 0, 0, 0, '', 0, '$currentDate', 2)";
    
    $result = mysqli_query($con, $query);
    $rs2 = mysqli_query($con, "SELECT @id");
    $row = mysqli_fetch_assoc($rs2);
    echo $row['@id'];
}

// Fetch Fermentation Records
if (isset($_POST["fetch_fermentation"])) {
    $query = "SELECT 
                f.fermentationid, 
                f.rollingid, 
                f.rolledweight, 
                f.ingredientid, 
                i.ingredient, 
                f.ingredientweight, 
                f.finalweight, 
                f.colorchange,
                f.empid, 
                e.name,
                f.adduserdate  
              FROM tbl_fermentation f
              LEFT JOIN tbl_rolling r ON f.rollingid = r.rollingid
              LEFT JOIN tbl_ingredient i ON f.ingredientid = i.ingredientid
              LEFT JOIN tbl_employee e ON f.empid = e.empid"; 
    
    $result = mysqli_query($con, $query);
    $fermentationData = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $fermentationData[] = $row;
    }

    echo json_encode($fermentationData);
}

?>
