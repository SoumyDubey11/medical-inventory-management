<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";
$username = "root";
$password = "";
$database = "medical_inventory";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

/* =========================
   DASHBOARD COUNTS
========================= */

// Total Medicines
$total_medicines = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(DISTINCT medicine_name) AS total FROM med_form")
)['total'] ?? 0;

// Total Purchase Quantity
$total_purchase = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT SUM(quantity) AS total FROM purchaseform")
)['total'] ?? 0;

// Total Sales Quantity
$total_sales = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT SUM(quantity) AS total FROM formsale")
)['total'] ?? 0;

// Current Stock
$in_stock = $total_purchase - $total_sales;

// Expired Medicines
$expired = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM purchaseform WHERE expirydate < CURDATE()")
)['total'] ?? 0;

// Low Stock (quantity < 5)
$low_stock = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM purchaseform WHERE quantity < 5")
)['total'] ?? 0;


/* =========================
   CATEGORY WISE STOCK
========================= */

$category_query = mysqli_query($conn, "
    SELECT category, SUM(quantity) as total_qty
    FROM med_form
    GROUP BY category
");

$categories = [];
$category_data = [];

while($row = mysqli_fetch_assoc($category_query)){
    $categories[] = $row['category'];
    $category_data[] = $row['total_qty'];
}


?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Medical Inventory Dashboard</title>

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
}
.sidebar a:hover,
.sidebar a.active {
    background: rgba(255,255,255,0.18);
    color: white;
}
.content-area {
    padding: 30px;
}
.custom-card {
    background: white;
    border-radius: 12px;
    padding: 25px;
}
.logout-btn {
    background: white;
    color: #2c5352;
    border-radius: 8px;
    border: none;
    padding: 6px 14px;
    font-weight: 500;

}

.logout-btn:hover {
    background: #e6f2f1;
}



.dashboard-card{
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 4px 15px rgba(0,0,0,0.08);
    display:flex;
    justify-content:space-between;
    align-items:center;
}
canvas{
    max-width:300px;
    margin:auto;
}
</style>
</head>

<body>

<div class="container-fluid">
<div class="row">

<!-- Sidebar -->
<div class="col-md-2 sidebar p-0">
    
            <a href="medicine.php" class="active"><i class="bi bi-capsule me-2"></i> Medicines</a>
            <a href="supplier.php"><i class="bi bi-truck me-2"></i>Suppliers</a> 
            <a href="stock-in.php"><i class="bi bi-box-arrow-in-down me-2"></i> Stock In</a>
            <a href="Sales.php"><i class="bi bi-cart me-2"></i> Sales</a>
            <a href="View-stock.php"><i class="bi bi-box-seam me-2"></i> View Stock</a>
</div>

<div class="col-md-10 p-4">

<h2 class="mb-4">Dashboard</h2>

<div class="row g-4 mb-4">

<div class="col-md-4">
<div class="dashboard-card">
<div>
<h6>Total Medicines</h6>
<h3 class="text-primary"><?php echo $total_medicines; ?></h3>
</div>
<i class="bi bi-capsule fs-2 text-primary"></i>
</div>
</div>

<div class="col-md-4">
<div class="dashboard-card">
<div>
<h6>Total Purchase</h6>
<h3 class="text-secondary"><?php echo $total_purchase; ?></h3>
</div>
<i class="bi bi-box-seam fs-2 text-secondary"></i>
</div>
</div>

<div class="col-md-4">
<div class="dashboard-card">
<div>
<h6>Total Sales</h6>
<h3 class="text-warning"><?php echo $total_sales; ?></h3>
</div>
<i class="bi bi-cart fs-2 text-warning"></i>
</div>
</div>

</div>

<div class="row g-4 mb-4">

<div class="col-md-4">
<div class="dashboard-card">
<div>
<h6>Current Stock</h6>
<h3 class="text-success"><?php echo $in_stock; ?></h3>
</div>
<i class="bi bi-check-circle fs-2 text-success"></i>
</div>
</div>

<div class="col-md-4">
<div class="dashboard-card">
<div>
<h6>Expired Medicines</h6>
<h3 class="text-danger"><?php echo $expired; ?></h3>
</div>
<i class="bi bi-x-circle fs-2 text-danger"></i>
</div>
</div>

<div class="col-md-4">
<div class="dashboard-card">
<div>
<h6>Low Stock</h6>
<h3 class="text-warning"><?php echo $low_stock; ?></h3>
</div>
<i class="bi bi-exclamation-triangle fs-2 text-warning"></i>
</div>
</div>

</div>

<div class="row g-4">

<div class="col-md-6">
<div class="card p-3 text-center">
<h5>Category Stock Overview</h5>
<canvas id="pieChart1"></canvas>
</div>
</div>

<div class="col-md-6">
<div class="card p-3 text-center">
<h5>Stock Status</h5>
<canvas id="pieChart2"></canvas>
</div>
</div>

</div>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

// Category Pie Chart
new Chart(document.getElementById('pieChart1'),{
    type:'pie',
    data:{
        labels: <?php echo json_encode($categories); ?>,
        datasets:[{
            data: <?php echo json_encode($category_data); ?>,
            backgroundColor:['#0d6efd','#ffc107','#198754','#dc3545','#6f42c1','#20c997']
        }]
    }
});

// Stock Status Chart
new Chart(document.getElementById('pieChart2'),{
    type:'doughnut',
    data:{
        labels:['In Stock','Expired','Low Stock'],
        datasets:[{
            data:[
                <?php echo $in_stock; ?>,
                <?php echo $expired; ?>,
                <?php echo $low_stock; ?>
            ],
            backgroundColor:['#198754','#dc3545','#ffc107']
        }]
    }
});

</script>

</body>
</html>