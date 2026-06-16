<?php 
    include("dal_db.php");
    include("dal_load_data.php");

    $procedure = "
    DROP PROCEDURE IF EXISTS manage_ingredientsupplier;
    CREATE PROCEDURE manage_ingredientsupplier(
        INOUT p_additiveid INT,
        IN p_name VARCHAR(255),
        IN p_address VARCHAR(255),
        IN p_phone VARCHAR(20),
        IN p_ingredientid INT,
        IN p_quantity FLOAT,
        IN p_unit VARCHAR(50),
        IN p_priceperkg FLOAT,
        IN p_totalprice FLOAT,
        IN p_adduserdate DATETIME,
        IN p_mode TINYINT
    )
    BEGIN
        -- Insert Mode
        IF p_mode = 1 THEN
            INSERT INTO tbl_ingredientsupplier (name, address, phone, ingredientid, quantity, unit, priceperkg, totalprice, adduserdate)
            VALUES (p_name, p_address, p_phone, p_ingredientid, p_quantity, p_unit, p_priceperkg, p_totalprice, p_adduserdate);
            SET p_additiveid = LAST_INSERT_ID();

        -- Update Mode
        ELSEIF p_mode = 2 THEN
            UPDATE tbl_ingredientsupplier 
            SET name = p_name, 
                address = p_address,
                phone = p_phone,
                ingredientid = p_ingredientid,
                quantity = p_quantity,
                unit = p_unit,
                priceperkg = p_priceperkg,
                totalprice = p_totalprice,
                adduserdate = p_adduserdate
            WHERE additiveid = p_additiveid;

        -- Delete Mode
        ELSEIF p_mode = 3 THEN
            DELETE FROM tbl_ingredientsupplier WHERE additiveid = p_additiveid;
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

    if(isset($_POST["add_supplier"]))
    {
        mysqli_query($con, "set @id=0");
        $result = mysqli_query($con,"call manage_ingredientsupplier(@id,'".$_POST['name']."','".$_POST['address']."','".$_POST['phone']."','".$_POST['ingredientid']."','".$_POST['quantity']."','".$_POST['unit']."','".$_POST['priceperkg']."','".$_POST['totalprice']."','".$currentDate."',1)");
        $rs2 = mysqli_query($con,"SELECT @id");
        $row = mysqli_fetch_assoc($rs2);
        echo $row['@id'];
    } 
    
    if(isset($_POST["update_supplier"]))
    {
        $additiveid = intval($_POST["additiveid"]);

        mysqli_query($con, "set @id=".$additiveid);
        $result = mysqli_query($con,"call manage_ingredientsupplier(@id,'".$_POST['name']."','".$_POST['address']."','".$_POST['phone']."','".$_POST['ingredientid']."','".$_POST['quantity']."','".$_POST['unit']."','".$_POST['priceperkg']."','".$_POST['totalprice']."','".$currentDate."',2)");
        $rs2 = mysqli_query($con,"SELECT @id");
        $row = mysqli_fetch_assoc($rs2);
        echo $row['@id'];
    } 

    if(isset($_POST["delete_supplier"]))
    {
        $additiveid = intval($_POST["additiveid"]);

        mysqli_query($con, "set @id=".$additiveid);
        $result = mysqli_query($con,"call manage_ingredientsupplier(@id,'-','-','-','0','0','-','0','0','".$currentDate."',3)");
        $rs2 = mysqli_query($con,"SELECT @id");
        $row = mysqli_fetch_assoc($rs2);
        echo $row['@id'];
    } 

    if (isset($_POST["fetch_supplier"])) {
        $query = "SELECT s.additiveid, s.name, s.address, s.phone, s.ingredientid AS ingredientid, i.ingredientid, i.ingredient, 
                         s.quantity, s.unit, s.priceperkg, s.totalprice, s.adduserdate
                  FROM tbl_ingredientsupplier s
                  LEFT JOIN tbl_ingredient i ON s.ingredientid = i.ingredientid"; // Joining to get leavetype name
    
        $result = mysqli_query($con, $query);
        $suppliers = [];
    
        while ($row = mysqli_fetch_assoc($result)) {
            $suppliers[] = $row;
        }
    
        echo json_encode($suppliers);
    }
    
?>
