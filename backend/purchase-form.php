<?php
$host = "localhost";
$uname = "root";
$pwd = "";
$dbname = "medical_inventory";

$conn = mysqli_connect($host, $uname, $pwd, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$id = "";
$medicine_name = "";
$supplier = "";
$expirydate = "";
$quantity = "";
$purchaseprice = "";
$batchno = "";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $edit_query = "SELECT * FROM purchaseform WHERE id = $id";
    $edit_data = mysqli_query($conn, $edit_query);
    $row = mysqli_fetch_assoc($edit_data);

    $medicine_name = $row['medicine_name'];
    $supplier = $row['supplier'];
    $expirydate = $row['expirydate'];
    $quantity = $row['quantity'];
    $purchaseprice = $row['purchaseprice'];
    $batchno = $row['batchno'];
}




















/* ===== AUTO BATCH GENERATE ===== */
$batch_query = "SELECT MAX(id) as last_id FROM purchaseform";
$result = mysqli_query($conn, $batch_query);
$row = mysqli_fetch_assoc($result);

$last_id = $row['last_id'] ?? 0;
$next_id = $last_id + 1;

$auto_batch = "BATCH-" . str_pad($next_id, 3, "0", STR_PAD_LEFT);


/* ===== INSERT DATA ===== */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $medicine_name = $_POST["medicine_name"];
    $supplier = $_POST["supplier"];
    $expirydate = $_POST["expirydate"];
    $quantity = $_POST["quantity"];
    $purchaseprice = $_POST["purchaseprice"];

    if (isset($_GET['id'])) {

        $id = $_GET['id'];

        $sql = "UPDATE purchaseform SET
                medicine_name='$medicine_name',
                supplier='$supplier',
                expirydate='$expirydate',
                quantity='$quantity',
                purchaseprice='$purchaseprice'
                WHERE id=$id";
    } else {

        $batchno = $auto_batch;

        $sql = "INSERT INTO purchaseform
                (medicine_name, supplier, batchno, expirydate, purchaseprice, quantity)
                VALUES
                ('$medicine_name', '$supplier', '$batchno', '$expirydate', '$purchaseprice', '$quantity')";
    }

    if (mysqli_query($conn, $sql)) {
        header("Location: stock-in.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Purchase</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #e0f7f6, #f4f9f9);
        }

        .top-border {
            height: 6px;
            background: linear-gradient(to right, #2c5352, #497379, #6fb1a0);
        }

        .top-navbar {
            background: linear-gradient(to right, #2c5352, #497379);
            color: white;
            padding: 15px 25px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
        }

        .top-navbar .brand {
            font-weight: 600;
            font-size: 20px;
        }

        .logout-btn {
            background: white;
            color: #2c5352;
            border-radius: 8px;
            border: none;
            padding: 6px 14px;
            font-weight: 500;
        }

        .sidebar {
            height: 100vh;
            background: linear-gradient(to bottom, #2c5352, #3f6f73);
            padding-top: 20px;
        }

        .sidebar a {
            color: #e0f2f1;
            padding: 12px 20px;
            display: block;
            text-decoration: none;
            transition: 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(255, 255, 255, 0.18);
            color: white;
            border-left: 4px solid #a7ffeb;
        }

        .content-area {
            padding: 30px;
        }

        .custom-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 16px;
            padding: 28px;
            border: 1px solid rgba(44, 83, 82, 0.25);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
        }

        .head {
            color: #2c5352;
        }

        .btn-primary {
            background: linear-gradient(to right, #2c5352, #497379);
            border: none;
        }
    </style>
</head>

<body>

    <div class="top-border"></div>

    <div class="top-navbar d-flex justify-content-between align-items-center">
        <div class="brand">
            <i class="bi bi-hospital"></i> Medical Inventory Management System
        </div>
        <div>
            Welcome, Admin
            <button class="logout-btn ms-3">
                <a href="loginpg.php" style="text-decoration:none;color:#2c5352;">Logout</a>
            </button>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">

            <!-- Sidebar -->
            <div class="col-md-2 sidebar p-0">
                <a href="medicine.php"><i class="bi bi-capsule me-2"></i>Medicines</a>
                <a href="supplier.php"><i class="bi bi-truck me-2"></i>Suppliers</a>
                <a href="stock-in.php" class="active"><i class="bi bi-box-arrow-in-down me-2"></i>Stock In</a>
                <a href="Sales.php"><i class="bi bi-cart me-2"></i>Sales</a>
                <a href="View-stock.php"><i class="bi bi-box-seam me-2"></i>View Stock</a>
            </div>

            <!-- Content -->
            <div class="col-md-10 content-area">

                <h3 class="head mb-4">Add New Purchase</h3>

                <div class="custom-card">
                    <form id="purchaseForm" action="purchase-form.php" method="POST">

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Medicine Name</label>
                                <input type="text" class="form-control"
                                    name="medicine_name"
                                    value="<?php echo $medicine_name; ?>" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Supplier</label>
                                <input type="text" class="form-control"
                                    name="supplier"
                                    value="<?php echo $supplier; ?>" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Batch Number</label>
                                <input type="text" class="form-control"
                                    name="batchno"
                                    value="<?php echo isset($batchno) && $batchno != '' ? $batchno : $auto_batch; ?>"
                                    readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Expiry Date</label>
                                <input type="date" class="form-control"
                                    name="expirydate"
                                    value="<?php echo $expirydate; ?>" required>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Quantity</label>
                                <input type="number" class="form-control"
                                    name="quantity"
                                    value="<?php echo $quantity; ?>" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Purchase Price</label>
                                <input type="number" class="form-control"
                                    name="purchaseprice"
                                    value="<?php echo $purchaseprice; ?>" required>
                            </div>
                        </div>

                        <!-- Corrected Submit Button -->
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Save Purchase
                        </button>

                        <a href="stock-in.php" class="btn btn-secondary ms-2">
                            Cancel
                        </a>

                    </form>
                </div>

            </div>
        </div>
    </div>


</body>

</html>