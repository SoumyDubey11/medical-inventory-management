<?php
$host = "localhost";
$uname = "root";
$pwd = "";
$dbname = "medical_inventory";

error_reporting(E_ERROR | E_PARSE);
$conn = mysqli_connect($host, $uname, $pwd, $dbname);

if ($conn) {
    echo "connect";
} else {
    echo "not connect";
}

$id = "";
$supplier_name = "";
$phone = "";
$email = "";

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $edit_query = "SELECT * FROM formsupplier WHERE id = $id";
    $edit_data = mysqli_query($conn, $edit_query);
    $row = mysqli_fetch_assoc($edit_data);

    $supplier_name = $row['supplier_name'];
    $phone = $row['phone'];
    $email = $row['email'];
}

if(isset($_POST['submit'])){

$supplier_name = $_POST["supplier_name"];
$phone = $_POST["phone"];
$email = $_POST["email"];

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $sql = "UPDATE formsupplier SET 
            supplier_name='$supplier_name',
            phone='$phone',
            email='$email'
            WHERE id=$id";
}else{
    $sql = "INSERT INTO formsupplier
            (supplier_name, phone, email) 
            VALUES 
            ('$supplier_name', '$phone', '$email')";
}

$result = mysqli_query($conn, $sql);

if($result){
    header("Location: supplier.php");
    exit();
}else{
    echo "Error saving data";
}
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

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
    box-shadow: 0 6px 15px rgba(0,0,0,0.15);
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

.logout-btn:hover {
    background: #e6f2f1;
}

/* Sidebar */
.sidebar {
height: 100vh;
 background: linear-gradient(to bottom, #2c5352, #3f6f73);
position: relative;
 padding-top: 20px;
}

.sidebar::after {
    content: "";
    position: absolute;
    top: 0;
    right: 0;
    width: 2px;
    height: 100%;
    background: linear-gradient(to bottom, transparent, rgba(255,255,255,0.4), transparent);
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
    background: rgba(255,255,255,0.18);
    color: white;
    border-left: 4px solid #a7ffeb;
}

.content-area {
    padding: 30px;
}

.custom-card {
    background: rgba(255, 255, 255, 0.92);
    border-radius: 16px;
    padding: 28px;
    border: 1px solid rgba(44, 83, 82, 0.25);
    box-shadow:
        0 12px 30px rgba(0,0,0,0.08),
        inset 0 1px 0 rgba(255,255,255,0.6);
    backdrop-filter: blur(8px);
}

a{
    color: #2c5352;
    text-decoration: none;
}

/* Main content background */
.main-content {
    background-color: #f4f6f9;
    min-height: 100vh;
}

/* Card Styling */
.supplier-card {
    border-radius: 10px;
    background: #fff;
}

/* Input Styling */
.custom-input {
    height: 45px;
    padding-left: 40px;
    border-radius: 6px;
}

/* Icon Styling */
.input-icon {
    position: absolute;
    top: 38px;
    left: 12px;
    color: #9aa0a6;
    font-size: 16px;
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
            <button class="logout-btn ms-3"> <a href="loginpg.php">Logout</a></button>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">

            <div class="col-md-2 sidebar p-0">
                
            <a href="medicine.php" class="active"><i class="bi bi-capsule me-2"></i> Medicines</a>
            <a href="supplier.php"><i class="bi bi-truck me-2"></i>Suppliers</a> 
            <a href="stock-in.php"><i class="bi bi-box-arrow-in-down me-2"></i> Stock In</a>
            <a href="Sales.php"><i class="bi bi-cart me-2"></i> Sales</a>
            <a href="View-stock.php"><i class="bi bi-box-seam me-2"></i> View Stock</a>
            </div>

         <!-- Supplier Management Section -->
<div class="col-md-10 p-4 main-content">

  <h3 class="mb-4 fw-semibold">Supplier Management</h3>

  <div class="card shadow-sm p-4 supplier-card">
    <h5 class="mb-4 fw-semibold">Add Supplier</h5>

<form method="POST">

  <!-- Supplier Name -->
  <div class="mb-3 position-relative">
    <label class="form-label fw-semibold">Supplier Name</label>
    <i class="bi bi-person input-icon"></i>
    <input type="text" name="supplier_name" 
class="form-control custom-input" 
value="<?php echo $supplier_name; ?>" required>
  </div>

  <!-- Phone -->
  <div class="mb-3 position-relative">
    <label class="form-label fw-semibold">Phone</label>
    <i class="bi bi-telephone input-icon"></i>
    <input type="text" name="phone" 
class="form-control custom-input" 
value="<?php echo $phone; ?>" required>
  </div>

  <!-- Email -->
  <div class="mb-4 position-relative">
    <label class="form-label fw-semibold">Email</label>
    <i class="bi bi-envelope input-icon"></i>
   <input type="email" name="email" 
class="form-control custom-input" 
value="<?php echo $email; ?>" required>
  </div>

  <!-- Save Button -->
  <button type="submit" name="submit" 
          class="btn btn-primary px-4" 
          style="background-color: #2c5352;border: none;">
      Save
  </button>

</form>
  </div>
</div>


</body>
</html>