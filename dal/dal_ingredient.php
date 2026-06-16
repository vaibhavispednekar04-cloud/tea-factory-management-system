<?php 
    include("dal_db.php");
    include("dal_load_data.php");

    $procedure = "
    DROP PROCEDURE IF EXISTS ingredient;
    CREATE PROCEDURE ingredient(
        INOUT p_ingredientid INT,
        IN p_ingredient VARCHAR(255),  
        IN p_description VARCHAR(255), 
        IN p_adduserdate DATETIME, 
        IN p_mode TINYINT
    )
    BEGIN
        -- Insert Mode
        IF p_mode = 1 THEN
            INSERT INTO tbl_ingredient (ingredient, description, adduserdate)
            VALUES (p_ingredient, p_description, p_adduserdate);
            SET p_ingredientid = LAST_INSERT_ID();

        -- Update Mode
        ELSEIF p_mode = 2 THEN
            UPDATE tbl_ingredient 
            SET ingredient = p_ingredient, 
                description = p_description, 
                adduserdate = p_adduserdate
            WHERE ingredientid = p_ingredientid;

        -- Delete Mode
        ELSEIF p_mode = 3 THEN
            DELETE FROM tbl_ingredient WHERE ingredientid = p_ingredientid;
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
    
    if(isset($_POST["add_ingredient"]))
    {
        mysqli_query($con, "set @id=0");
        $result = mysqli_query($con,"call ingredient(@id,'".$_POST['ingredient']."','".$_POST['description']."','".$currentDate."',1)");
        $rs2 = mysqli_query($con,"SELECT @id");
        $row = mysqli_fetch_assoc($rs2);
        echo $row['@id'];
    } 
    
    if(isset($_POST["update_ingredient"]))
    {
        $ingredientid = intval($_POST["ingredientid"]);

        mysqli_query($con, "set @id=".$ingredientid);
        $result = mysqli_query($con,"call ingredient(@id,'".$_POST['ingredient']."','".$_POST['description']."','".$currentDate."',2)");
        $rs2 = mysqli_query($con,"SELECT @id");
        $row = mysqli_fetch_assoc($rs2);
        echo $row['@id'];
    } 

    if(isset($_POST["delete_ingredient"]))
    {
        $ingredientid = intval($_POST["ingredientid"]);

        mysqli_query($con, "set @id=".$ingredientid);
        $result = mysqli_query($con,"call ingredient(@id,'-','-','".$currentDate."',3)");
        $rs2 = mysqli_query($con,"SELECT @id");
        $row = mysqli_fetch_assoc($rs2);
        echo $row['@id'];
    } 

    if(isset($_POST["fetch_ingredient"]))
    {
        $getdata=get_data("ingredientid, ingredient, description","tbl_ingredient");
                    
        while($row=mysqli_fetch_assoc($getdata))
        {
            $ingredients[]=$row;
        }
        echo json_encode($ingredients);
    } 
?>