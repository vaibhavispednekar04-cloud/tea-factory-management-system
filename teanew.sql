

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


USE teanew;

DELIMITER $$

CREATE DEFINER=`root`@`localhost` PROCEDURE ingredient(
    INOUT p_ingredientid INT,
    IN p_ingredient VARCHAR(255),
    IN p_description VARCHAR(255),
    IN p_adduserdate DATETIME,
    IN p_mode TINYINT
)
BEGIN

    IF p_mode = 1 THEN

        INSERT INTO tbl_ingredient
        (ingredient, description, adduserdate)

        VALUES
        (p_ingredient, p_description, p_adduserdate);

        SET p_ingredientid = LAST_INSERT_ID();

    ELSEIF p_mode = 2 THEN

        UPDATE tbl_ingredient
        SET ingredient = p_ingredient,
            description = p_description,
            adduserdate = p_adduserdate

        WHERE ingredientid = p_ingredientid;

    ELSEIF p_mode = 3 THEN

        DELETE FROM tbl_ingredient

        WHERE ingredientid = p_ingredientid;

    END IF;

END$$


CREATE DEFINER=`root`@`localhost` PROCEDURE `manage_customer` (INOUT `p_customerid` INT, IN `p_name` VARCHAR(255), IN `p_email` VARCHAR(255), IN `p_phone` VARCHAR(20), IN `p_customertype` VARCHAR(100), IN `p_address` VARCHAR(255), IN `p_pincode` VARCHAR(10), IN `p_adduserdate` DATETIME, IN `p_mode` TINYINT)   BEGIN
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
    END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `manage_employee` (INOUT `p_empid` INT, IN `p_name` VARCHAR(255), IN `p_address` VARCHAR(255), IN `p_phone` VARCHAR(20), IN `p_email` VARCHAR(255), IN `p_jobrole` VARCHAR(100), IN `p_salary` FLOAT, IN `p_adduserdate` DATETIME, IN `p_mode` TINYINT)   BEGIN
        -- Insert Mode
        IF p_mode = 1 THEN
            INSERT INTO tbl_employee (name, address, phone, email, jobrole, salary, adduserdate)
            VALUES (p_name, p_address, p_phone, p_email, p_jobrole, p_salary, p_adduserdate);
            SET p_empid = LAST_INSERT_ID();

        -- Update Mode
        ELSEIF p_mode = 2 THEN
            UPDATE tbl_employee 
            SET name = p_name, 
                address = p_address,
                phone = p_phone,
                email = p_email,
                jobrole = p_jobrole,
                salary = p_salary,
                adduserdate = adduserdate
            WHERE empid = p_empid;

        -- Delete Mode
        ELSEIF p_mode = 3 THEN
            DELETE FROM tbl_employee WHERE empid = p_empid;
        END IF;
    END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `manage_fermentation` (INOUT `p_fermentationid` INT, IN `p_rollingid` INT, IN `p_rolledweight` DECIMAL(12,2), IN `p_ingredientid` INT, IN `p_ingredientweight` DECIMAL(12,2), IN `p_finalweight` DECIMAL(12,2), IN `p_colorchange` VARCHAR(100), IN `p_empid` INT, IN `p_adduserdate` DATETIME, IN `p_mode` TINYINT)   BEGIN
    -- Insert Mode
    IF p_mode = 1 THEN
        INSERT INTO tbl_fermentation (rollingid, rolledweight, ingredientid, ingredientweight, finalweight, colorchange, empid, adduserdate)
        VALUES (p_rollingid, p_rolledweight, p_ingredientid, p_ingredientweight, p_finalweight, p_colorchange, p_empid, p_adduserdate);
        SET p_fermentationid = LAST_INSERT_ID();

    -- Delete Mode
    ELSEIF p_mode = 2 THEN
        DELETE FROM tbl_fermentation WHERE fermentationid = p_fermentationid;
    END IF;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `manage_ingredientsupplier` (INOUT `p_additiveid` INT, IN `p_name` VARCHAR(255), IN `p_address` VARCHAR(255), IN `p_phone` VARCHAR(20), IN `p_ingredientid` INT, IN `p_quantity` FLOAT, IN `p_unit` VARCHAR(50), IN `p_priceperkg` FLOAT, IN `p_totalprice` FLOAT, IN `p_adduserdate` DATETIME, IN `p_mode` TINYINT)   BEGIN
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
    END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `manage_order` (INOUT `p_orderid` INT, IN `p_customerid` INT, IN `p_sortingid` INT, IN `p_quantity` INT, IN `p_unit` VARCHAR(20), IN `p_priceperkg` DECIMAL(12,2), IN `p_gst` DECIMAL(12,2), IN `p_totalprice` DECIMAL(12,2), IN `p_paymentstatus` VARCHAR(100), IN `p_adduserdate` DATETIME, IN `p_mode` TINYINT)   BEGIN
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
    END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `manage_rolling` (INOUT `p_rollingid` INT, IN `p_witheringid` INT, IN `p_initialweight` DECIMAL(12,2), IN `p_ingredientid` INT, IN `p_ingredientweight` DECIMAL(12,2), IN `p_finalweight` DECIMAL(12,2), IN `p_rollingpressure` VARCHAR(255), IN `p_empid` VARCHAR(255), IN `p_adduserdate` DATETIME, IN `p_mode` TINYINT)   BEGIN
    -- Insert Mode
    IF p_mode = 1 THEN
        INSERT INTO tbl_rolling (witheringid, initialweight, ingredientid, ingredientweight, finalweight, rollingpressure, empid, adduserdate)
        VALUES (p_witheringid, p_initialweight, p_ingredientid, p_ingredientweight, p_finalweight, p_rollingpressure, p_empid, p_adduserdate);
        SET p_rollingid = LAST_INSERT_ID();

    -- Delete Mode
    ELSEIF p_mode = 2 THEN
        DELETE FROM tbl_rolling WHERE rollingid = p_rollingid;
    END IF;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `manage_sorting` (INOUT `p_sortingid` INT, IN `p_fermentationid` INT, IN `p_empid` INT, IN `p_leaveid` INT, IN `p_grade` VARCHAR(50), IN `p_sortedweight` DECIMAL(12,2), IN `p_adduserdate` DATETIME, IN `p_mode` TINYINT)   BEGIN
    -- Insert Mode
    IF p_mode = 1 THEN
        INSERT INTO tbl_sorting (fermentationid, empid, leaveid, grade, sortedweight, adduserdate)
        VALUES (p_fermentationid, p_empid, p_leaveid, p_grade, p_sortedweight, p_adduserdate);
        SET p_sortingid = LAST_INSERT_ID();

    -- Delete Mode
    ELSEIF p_mode = 2 THEN
        DELETE FROM tbl_sorting WHERE sortingid = p_sortingid;
    END IF;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `manage_teasupplier` (INOUT `p_batchid` INT, IN `p_name` VARCHAR(255), IN `p_address` VARCHAR(255), IN `p_phone` VARCHAR(20), IN `p_leaveid` INT, IN `p_quantity` FLOAT, IN `p_unit` VARCHAR(50), IN `p_priceperkg` FLOAT, IN `p_gst` FLOAT, IN `p_totalprice` FLOAT, IN `p_adduserdate` DATETIME, IN `p_mode` TINYINT)   BEGIN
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
    END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `manage_withering` (INOUT `p_witheringid` INT, IN `p_batchid` INT, IN `p_initialweight` DECIMAL(12,2), IN `p_ingredientid` INT, IN `p_ingredientweight` DECIMAL(12,2), IN `p_finalweight` DECIMAL(12,2), IN `p_witheringmethod` VARCHAR(255), IN `p_empid` VARCHAR(255), IN `p_adduserdate` DATETIME, IN `p_mode` TINYINT)   BEGIN
    -- Insert Mode
    IF p_mode = 1 THEN
        INSERT INTO tbl_withering (batchid, initialweight, ingredientid, ingredientweight, finalweight, witheringmethod, empid)
        VALUES (p_batchid, p_initialweight, p_ingredientid, p_ingredientweight, p_finalweight, p_witheringmethod, p_empid);
        SET p_witheringid = LAST_INSERT_ID();

    -- Delete Mode
    ELSEIF p_mode = 2 THEN
        DELETE FROM tbl_withering WHERE witheringid = p_witheringid;
    END IF;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `tealeave` (INOUT `p_leave_id` INT, IN `p_leavetype` VARCHAR(255), IN `p_description` VARCHAR(255), IN `p_adduserdate` DATETIME, IN `p_mode` TINYINT)   BEGIN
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
    END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_customer`
--

CREATE TABLE `tbl_customer` (
  `customerid` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` int(11) NOT NULL,
  `customertype` varchar(100) NOT NULL,
  `address` varchar(100) NOT NULL,
  `pincode` int(11) NOT NULL,
  `adduserdate` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_customer`
--

INSERT INTO `tbl_customer` (`customerid`, `name`, `email`, `phone`, `customertype`, `address`, `pincode`, `adduserdate`) VALUES
(1, 'smita', 'smita@gmail.com', 2147483647, 'Wholesale', 'nagpur', 123443, '2025-03-29 00:00:00'),
(2, 'mohan traders', 'moh@gmail.com', 2147483647, 'Regular', 'Satara', 666666, '2025-03-29 00:00:00'),
(3, 'raj traders', 'raj@gmail.com', 2147483647, 'Regular', 'Nagpur', 999999, '2025-03-29 00:00:00'),
(4, 'shailesh narvekar', 'shasj@gmail.com', 2147483647, 'Wholesale', 'Hydrabad', 999988, '2025-03-29 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_employee`
--

CREATE TABLE `tbl_employee` (
  `empid` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `address` varchar(100) NOT NULL,
  `phone` int(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `jobrole` varchar(100) NOT NULL,
  `salary` int(11) NOT NULL,
  `adduserdate` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_employee`
--

INSERT INTO `tbl_employee` (`empid`, `name`, `address`, `phone`, `email`, `jobrole`, `salary`, `adduserdate`) VALUES
(1, 'mohan ', 'aasam', 999999999, 'mohan@gmail.com', 'worker', 12000, '2025-03-29 00:00:00'),
(2, 'vaibhavi', 'aasam', 888888888, 'vaibhavi@gmail.com', 'inspector', 15000, '2025-03-29 00:00:00'),
(3, 'vaishnavi', 'kerala', 777777777, 'vaishnavi@gmail.com', 'worker', 15000, '2025-03-29 00:00:00'),
(4, 'rahul', 'kerala', 2147483647, 'rahul@gmail.com', 'worker', 18000, '2025-03-29 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_fermentation`
--

CREATE TABLE `tbl_fermentation` (
  `fermentationid` int(11) NOT NULL,
  `rollingid` int(11) NOT NULL,
  `rolledweight` decimal(12,2) NOT NULL,
  `ingredientid` int(11) NOT NULL,
  `ingredientweight` decimal(12,2) NOT NULL,
  `finalweight` decimal(12,2) NOT NULL,
  `colorchange` varchar(100) NOT NULL,
  `empid` int(11) NOT NULL,
  `adduserdate` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_fermentation`
--

INSERT INTO `tbl_fermentation` (`fermentationid`, `rollingid`, `rolledweight`, `ingredientid`, `ingredientweight`, `finalweight`, `colorchange`, `empid`, `adduserdate`) VALUES
(1, 1, 10.50, 3, 0.50, 10.00, 'dark brown to light', 2, '2025-03-29 13:46:26'),
(2, 2, 11.00, 1, 0.50, 10.50, 'brown to light', 2, '2025-03-29 22:12:14'),
(3, 3, 11.00, 1, 0.50, 10.50, 'brown to black', 2, '2025-03-29 22:12:32');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_ingredient`
--

CREATE TABLE `tbl_ingredient` (
  `ingredientid` int(11) NOT NULL,
  `ingredient` varchar(100) NOT NULL,
  `description` varchar(100) NOT NULL,
  `adduserdate` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_ingredient`
--

INSERT INTO `tbl_ingredient` (`ingredientid`, `ingredient`, `description`, `adduserdate`) VALUES
(1, 'honey powder', 'for green tea', '2025-03-29 12:29:48'),
(2, 'sugar', 'for Black Tea', '2025-03-29 12:30:18'),
(3, 'cardamom', 'for masala tea', '2025-03-29 12:30:48'),
(4, 'Jasmine flowers', 'for Jasmine tea', '2025-03-29 12:31:05');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_ingredientsupplier`
--

CREATE TABLE `tbl_ingredientsupplier` (
  `additiveid` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `address` varchar(100) NOT NULL,
  `phone` int(11) NOT NULL,
  `ingredientid` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit` varchar(100) NOT NULL,
  `priceperkg` decimal(12,2) NOT NULL,
  `totalprice` decimal(12,2) NOT NULL,
  `adduserdate` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_ingredientsupplier`
--

INSERT INTO `tbl_ingredientsupplier` (`additiveid`, `name`, `address`, `phone`, `ingredientid`, `quantity`, `unit`, `priceperkg`, `totalprice`, `adduserdate`) VALUES
(1, 'sita suppliers', 'sangli', 2147483647, 2, 10, 'Kg', 60.00, 600.00, '2025-03-29 12:36:06'),
(2, 'mahesh SUPPLIER', 'kolhapur', 2147483647, 1, 10, 'Kg', 600.00, 6000.00, '2025-03-29 12:36:33'),
(3, 'sandhya', 'satara', 2147483647, 3, 5, 'Kg', 700.00, 3500.00, '2025-03-29 12:37:01'),
(4, 'sanika supillers', 'pune', 2147483647, 4, 10, 'Kg', 700.00, 7000.00, '2025-03-29 12:37:40');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_order`
--

CREATE TABLE `tbl_order` (
  `orderid` int(11) NOT NULL,
  `customerid` int(11) NOT NULL,
  `sortingid` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit` varchar(100) NOT NULL,
  `priceperkg` decimal(12,2) NOT NULL,
  `gst` decimal(12,2) NOT NULL,
  `totalprice` decimal(12,2) NOT NULL,
  `paymentstatus` varchar(100) NOT NULL,
  `adduserdate` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_order`
--

INSERT INTO `tbl_order` (`orderid`, `customerid`, `sortingid`, `quantity`, `unit`, `priceperkg`, `gst`, `totalprice`, `paymentstatus`, `adduserdate`) VALUES
(1, 1, 1, 2, 'kg', 150.00, 1.00, 303.00, 'Pending', '2025-03-29 00:00:00'),
(2, 2, 3, 6, 'kg', 90.00, 1.00, 545.40, 'Paid', '2025-03-29 00:00:00'),
(3, 3, 4, 5, 'kg', 120.00, 0.50, 603.00, 'Paid', '2025-03-29 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_rolling`
--

CREATE TABLE `tbl_rolling` (
  `rollingid` int(11) NOT NULL,
  `witheringid` int(11) NOT NULL,
  `initialweight` decimal(12,2) NOT NULL,
  `ingredientid` int(11) NOT NULL,
  `ingredientweight` decimal(12,2) NOT NULL,
  `finalweight` decimal(12,2) NOT NULL,
  `rollingpressure` varchar(100) NOT NULL,
  `empid` int(11) NOT NULL,
  `adduserdate` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_rolling`
--

INSERT INTO `tbl_rolling` (`rollingid`, `witheringid`, `initialweight`, `ingredientid`, `ingredientweight`, `finalweight`, `rollingpressure`, `empid`, `adduserdate`) VALUES
(1, 1, 10.00, 2, 1.00, 10.50, 'low', 1, '2025-03-29 13:45:25'),
(2, 2, 10.50, 3, 1.00, 10.50, 'low', 2, '2025-03-29 22:10:42'),
(3, 3, 11.00, 4, 1.00, 11.00, 'high', 3, '2025-03-29 22:11:09');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_sorting`
--

CREATE TABLE `tbl_sorting` (
  `sortingid` int(11) NOT NULL,
  `fermentationid` int(11) NOT NULL,
  `empid` int(11) NOT NULL,
  `leaveid` int(11) NOT NULL,
  `grade` varchar(100) NOT NULL,
  `sortedweight` decimal(12,2) NOT NULL,
  `adduserdate` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_sorting`
--

INSERT INTO `tbl_sorting` (`sortingid`, `fermentationid`, `empid`, `leaveid`, `grade`, `sortedweight`, `adduserdate`) VALUES
(1, 1, 2, 2, 'Broken Leaf', 10.00, '2025-03-29 13:47:02'),
(3, 2, 2, 4, 'Dust', 10.00, '2025-03-29 22:13:04'),
(4, 2, 4, 5, 'Whole Leaf', 11.00, '2025-03-29 22:13:23'),
(5, 3, 4, 5, 'Dust', 11.00, '2025-03-29 22:13:38');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_tealeave`
--

CREATE TABLE `tbl_tealeave` (
  `leaveid` int(11) NOT NULL,
  `leavetype` varchar(100) NOT NULL,
  `descriptions` varchar(100) NOT NULL,
  `adduserdate` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_tealeave`
--

INSERT INTO `tbl_tealeave` (`leaveid`, `leavetype`, `descriptions`, `adduserdate`) VALUES
(1, 'Camellia sinensis leaves', 'Green Tea', '2025-03-29 12:23:35'),
(2, 'Camellia sinensis leaves Darjeeling', 'Black Tea', '2025-03-29 12:25:42'),
(3, 'Young Camellia sinensis buds', 'White Tea', '2025-03-29 12:26:18'),
(4, 'Strong black tea leaves', 'Masala tea', '2025-03-29 12:27:27'),
(5, 'Camellia sinensis leaves with Jasmine', 'Jasmine Tea', '2025-03-29 12:28:24');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_teasupplier`
--

CREATE TABLE `tbl_teasupplier` (
  `batchid` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `address` varchar(100) NOT NULL,
  `phone` int(11) NOT NULL,
  `leaveid` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit` varchar(100) NOT NULL,
  `priceperkg` int(11) NOT NULL,
  `gst` decimal(12,2) NOT NULL,
  `totalprice` decimal(12,2) NOT NULL,
  `adduserdate` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_teasupplier`
--

INSERT INTO `tbl_teasupplier` (`batchid`, `name`, `address`, `phone`, `leaveid`, `quantity`, `unit`, `priceperkg`, `gst`, `totalprice`, `adduserdate`) VALUES
(1, 'sakshi tea traders', 'aasam', 2147483647, 2, 50, 'Kg', 1000, 1.00, 50500.00, '2025-03-29 12:32:59'),
(2, 'sandeep tea traders', 'kerala', 2147483647, 3, 20, 'Kg', 1500, 2.00, 30600.00, '2025-03-29 12:33:11'),
(3, 'krishna tea traders', 'kerala', 2147483647, 5, 20, 'Kg', 1000, 1.00, 20200.00, '2025-03-29 12:33:49');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_withering`
--

CREATE TABLE `tbl_withering` (
  `witheringid` int(11) NOT NULL,
  `batchid` int(11) NOT NULL,
  `initialweight` decimal(12,2) NOT NULL,
  `ingredientid` int(11) NOT NULL,
  `ingredientweight` decimal(12,2) NOT NULL,
  `finalweight` decimal(12,2) NOT NULL,
  `witheringmethod` varchar(100) NOT NULL,
  `empid` int(11) NOT NULL,
  `adduserdate` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_withering`
--

INSERT INTO `tbl_withering` (`witheringid`, `batchid`, `initialweight`, `ingredientid`, `ingredientweight`, `finalweight`, `witheringmethod`, `empid`, `adduserdate`) VALUES
(1, 1, 10.00, 1, 0.50, 10.00, 'natural', 1, '2025-03-29 13:44:53'),
(2, 2, 10.00, 3, 1.00, 10.50, 'Natural', 3, '2025-03-29 22:09:52'),
(3, 3, 10.00, 4, 1.50, 10.50, 'Natural', 4, '2025-03-29 22:10:10');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`username`, `password`) VALUES
('vaibhavi', 'vai@123'),
('vaibhavi', 'vai@123');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_customer`
--
ALTER TABLE `tbl_customer`
  ADD PRIMARY KEY (`customerid`);

--
-- Indexes for table `tbl_employee`
--
ALTER TABLE `tbl_employee`
  ADD PRIMARY KEY (`empid`);

--
-- Indexes for table `tbl_fermentation`
--
ALTER TABLE `tbl_fermentation`
  ADD PRIMARY KEY (`fermentationid`),
  ADD KEY `empid` (`empid`),
  ADD KEY `ingredientid` (`ingredientid`),
  ADD KEY `rollingid` (`rollingid`);

--
-- Indexes for table `tbl_ingredient`
--
ALTER TABLE `tbl_ingredient`
  ADD PRIMARY KEY (`ingredientid`);

--
-- Indexes for table `tbl_ingredientsupplier`
--
ALTER TABLE `tbl_ingredientsupplier`
  ADD PRIMARY KEY (`additiveid`),
  ADD KEY `ingredientid` (`ingredientid`);

--
-- Indexes for table `tbl_order`
--
ALTER TABLE `tbl_order`
  ADD PRIMARY KEY (`orderid`),
  ADD KEY `customerid` (`customerid`),
  ADD KEY `sortingid` (`sortingid`);

--
-- Indexes for table `tbl_rolling`
--
ALTER TABLE `tbl_rolling`
  ADD PRIMARY KEY (`rollingid`),
  ADD KEY `empid` (`empid`),
  ADD KEY `ingredientid` (`ingredientid`),
  ADD KEY `witheringid` (`witheringid`);

--
-- Indexes for table `tbl_sorting`
--
ALTER TABLE `tbl_sorting`
  ADD PRIMARY KEY (`sortingid`),
  ADD KEY `empid` (`empid`),
  ADD KEY `fermentationid` (`fermentationid`),
  ADD KEY `leaveid` (`leaveid`);

--
-- Indexes for table `tbl_tealeave`
--
ALTER TABLE `tbl_tealeave`
  ADD PRIMARY KEY (`leaveid`);

--
-- Indexes for table `tbl_teasupplier`
--
ALTER TABLE `tbl_teasupplier`
  ADD PRIMARY KEY (`batchid`),
  ADD KEY `leaveid` (`leaveid`);

--
-- Indexes for table `tbl_withering`
--
ALTER TABLE `tbl_withering`
  ADD PRIMARY KEY (`witheringid`),
  ADD KEY `empid` (`empid`),
  ADD KEY `ingredientid` (`ingredientid`),
  ADD KEY `batchid` (`batchid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_customer`
--
ALTER TABLE `tbl_customer`
  MODIFY `customerid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_employee`
--
ALTER TABLE `tbl_employee`
  MODIFY `empid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_fermentation`
--
ALTER TABLE `tbl_fermentation`
  MODIFY `fermentationid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_ingredient`
--
ALTER TABLE `tbl_ingredient`
  MODIFY `ingredientid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_ingredientsupplier`
--
ALTER TABLE `tbl_ingredientsupplier`
  MODIFY `additiveid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_order`
--
ALTER TABLE `tbl_order`
  MODIFY `orderid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_rolling`
--
ALTER TABLE `tbl_rolling`
  MODIFY `rollingid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_sorting`
--
ALTER TABLE `tbl_sorting`
  MODIFY `sortingid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_tealeave`
--
ALTER TABLE `tbl_tealeave`
  MODIFY `leaveid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_teasupplier`
--
ALTER TABLE `tbl_teasupplier`
  MODIFY `batchid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_withering`
--
ALTER TABLE `tbl_withering`
  MODIFY `witheringid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tbl_fermentation`
--
ALTER TABLE `tbl_fermentation`
  ADD CONSTRAINT `tbl_fermentation_ibfk_1` FOREIGN KEY (`empid`) REFERENCES `tbl_employee` (`empid`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tbl_fermentation_ibfk_2` FOREIGN KEY (`ingredientid`) REFERENCES `tbl_ingredient` (`ingredientid`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tbl_fermentation_ibfk_3` FOREIGN KEY (`rollingid`) REFERENCES `tbl_rolling` (`rollingid`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tbl_ingredientsupplier`
--
ALTER TABLE `tbl_ingredientsupplier`
  ADD CONSTRAINT `tbl_ingredientsupplier_ibfk_1` FOREIGN KEY (`ingredientid`) REFERENCES `tbl_ingredient` (`ingredientid`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tbl_order`
--
ALTER TABLE `tbl_order`
  ADD CONSTRAINT `tbl_order_ibfk_1` FOREIGN KEY (`customerid`) REFERENCES `tbl_customer` (`customerid`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tbl_order_ibfk_2` FOREIGN KEY (`sortingid`) REFERENCES `tbl_sorting` (`sortingid`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tbl_rolling`
--
ALTER TABLE `tbl_rolling`
  ADD CONSTRAINT `tbl_rolling_ibfk_1` FOREIGN KEY (`empid`) REFERENCES `tbl_employee` (`empid`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tbl_rolling_ibfk_2` FOREIGN KEY (`ingredientid`) REFERENCES `tbl_ingredient` (`ingredientid`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tbl_rolling_ibfk_3` FOREIGN KEY (`witheringid`) REFERENCES `tbl_withering` (`witheringid`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tbl_sorting`
--
ALTER TABLE `tbl_sorting`
  ADD CONSTRAINT `tbl_sorting_ibfk_1` FOREIGN KEY (`empid`) REFERENCES `tbl_employee` (`empid`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tbl_sorting_ibfk_2` FOREIGN KEY (`fermentationid`) REFERENCES `tbl_fermentation` (`fermentationid`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tbl_sorting_ibfk_3` FOREIGN KEY (`leaveid`) REFERENCES `tbl_tealeave` (`leaveid`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tbl_teasupplier`
--
ALTER TABLE `tbl_teasupplier`
  ADD CONSTRAINT `tbl_teasupplier_ibfk_1` FOREIGN KEY (`leaveid`) REFERENCES `tbl_tealeave` (`leaveid`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tbl_withering`
--
ALTER TABLE `tbl_withering`
  ADD CONSTRAINT `tbl_withering_ibfk_1` FOREIGN KEY (`empid`) REFERENCES `tbl_employee` (`empid`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tbl_withering_ibfk_2` FOREIGN KEY (`ingredientid`) REFERENCES `tbl_ingredient` (`ingredientid`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tbl_withering_ibfk_3` FOREIGN KEY (`batchid`) REFERENCES `tbl_teasupplier` (`batchid`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

