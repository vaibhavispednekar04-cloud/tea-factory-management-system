<?php 
    include("dal_db.php");
    include("dal_load_data.php");

    // Stored Procedure for Managing Orders
    $procedure = "
    DROP PROCEDURE IF EXISTS manage_order;
    CREATE PROCEDURE manage_order(
        INOUT p_orderid INT,
        IN p_customerid INT,
        IN p_sortingid INT,
        IN p_quantity INT,
        IN p_unit VARCHAR(20),
        IN p_priceperkg DECIMAL(12,2),
        IN p_gst DECIMAL(12,2),
        IN p_totalprice DECIMAL(12,2),
        IN p_paymentstatus VARCHAR(100),
        IN p_adduserdate DATETIME,
        IN p_mode TINYINT
    )
    BEGIN
        -- Insert Mode
        IF p_mode = 1 THEN
            INSERT INTO tbl_order (customerid, sortingid, quantity, unit, priceperkg, gst, totalprice, paymentstatus, adduserdate)
            VALUES (p_customerid, p_sortingid, p_quantity, p_unit, p_priceperkg, p_gst, p_totalprice, p_paymentstatus, p_adduserdate);
            SET p_orderid = LAST_INSERT_ID();

        -- Update Mode
        ELSEIF p_mode = 2 THEN
            UPDATE tbl_order 
            SET customerid = p_customerid, 
                sortingid = p_sortingid,
                quantity = p_quantity,
                unit = p_unit,
                priceperkg = p_priceperkg,
                gst = p_gst,
                totalprice = p_totalprice,
                paymentstatus = p_paymentstatus,
                adduserdate = p_adduserdate
            WHERE orderid = p_orderid;

        -- Delete Mode
        ELSEIF p_mode = 3 THEN
            DELETE FROM tbl_order WHERE orderid = p_orderid;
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

    // Add Order
    if(isset($_POST["add_order"]))
    {
        mysqli_query($con, "set @id=0");
        $result = mysqli_query($con,"call manage_order(@id,'".$_POST['customerid']."','".$_POST['sortingid']."','".$_POST['quantity']."','".$_POST['unit']."','".$_POST['priceperkg']."','".$_POST['gst']."','".$_POST['totalprice']."','".$_POST['paymentstatus']."','".$currentDate."',1)");
        $rs2 = mysqli_query($con,"SELECT @id");
        $row = mysqli_fetch_assoc($rs2);
        echo $row['@id'];
    } 
    
    // Update Order
    if(isset($_POST["update_order"]))
    {
        $orderid = intval($_POST["orderid"]);

        mysqli_query($con, "set @id=".$orderid);
        $result = mysqli_query($con,"call manage_order(@id,'".$_POST['customerid']."','".$_POST['sortingid']."','".$_POST['quantity']."','".$_POST['unit']."','".$_POST['priceperkg']."','".$_POST['gst']."','".$_POST['totalprice']."','".$_POST['paymentstatus']."','".$currentDate."',2)");
        $rs2 = mysqli_query($con,"SELECT @id");
        $row = mysqli_fetch_assoc($rs2);
        echo $row['@id'];
    } 

    // Delete Order
    if(isset($_POST["delete_order"]))
    {
        $orderid = intval($_POST["orderid"]);

        mysqli_query($con, "set @id=".$orderid);
        $result = mysqli_query($con,"call manage_order(@id,0,0,0,'-',0,0,0,'-','".$currentDate."',3)");
        $rs2 = mysqli_query($con,"SELECT @id");
        $row = mysqli_fetch_assoc($rs2);
        echo $row['@id'];
    } 

   // Fetch Orders with Customer Name and Sorting Description
if (isset($_POST["fetch_order"])) {
    $query = "SELECT 
                o.orderid, 
                o.customerid, 
                c.name , 
                o.sortingid, 
                t.descriptions, 
                o.quantity, 
                o.unit, 
                o.priceperkg, 
                o.gst, 
                o.totalprice, 
                o.paymentstatus, 
                o.adduserdate
              FROM tbl_order o
              LEFT JOIN tbl_customer c ON o.customerid = c.customerid
              LEFT JOIN tbl_sorting s ON o.sortingid = s.sortingid
              LEFT JOIN tbl_tealeave t ON s.leaveid = t.leaveid"; 
    
    $result = mysqli_query($con, $query);
    $orders = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $orders[] = $row;
    }

    echo json_encode($orders);
}

if (isset($_POST["fetch_payment_report"])) {
    $paymentStatus = $_POST["paymentStatus"];

    $query = "SELECT 
                o.orderid, 
                c.name AS customer_name, 
                t.descriptions AS leave_description, 
                o.quantity, 
                o.totalprice, 
                o.paymentstatus, 
                o.adduserdate
              FROM tbl_order o
              JOIN tbl_customer c ON o.customerid = c.customerid
              JOIN tbl_sorting s ON o.sortingid = s.sortingid
              JOIN tbl_tealeave t ON s.leaveid = t.leaveid
              WHERE o.paymentstatus = '$paymentStatus'";

    $result = mysqli_query($con, $query);
    $orders = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $orders[] = $row;
    }

    echo json_encode($orders);
}
?>

