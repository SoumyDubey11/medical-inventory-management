<?php
$conn = mysqli_connect("localhost","root","","medical_inventory");

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}

if(isset($_GET['delete'])){
    $delete_id = $_GET['delete'];

    $delete_query = "DELETE FROM med_form WHERE id = $delete_id";
    $delete_data = mysqli_query($conn, $delete_query);

    if($delete_data){
        header("Location: medicine.php");
        exit();
    } else {
        echo "Delete Failed: " . mysqli_error($conn);
    }
}



$query = "SELECT * FROM med_form";
$data = mysqli_query($conn, $query);

if(!$data){
    die("Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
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
.btn-gg{
     background-color: #2c5352;
     color:white;
}
.btn-edit{
     background-color: #2c5352;
     color:white;
}
.btn-delete{
    background-color: red;
    color:white
}
</style>
</head>

<body>

<div class="top-border"></div>

<div class="top-navbar d-flex justify-content-between">
<div><i class="bi bi-hospital"></i> Medical Inventory Management</div>
<div> <button class="logout-btn ms-3"> <a href="loginpg.php" style="color:#2c5352;">Logout</a></button></div>
</div>

<div class="container-fluid">
<div class="row">

<!-- Sidebar -->
<div class="col-md-2 sidebar">
<a href="medicine.php" class="active"><i class="bi bi-capsule me-2"></i> Medicines</a>
<a href="supplier.php"><i class="bi bi-truck me-2"></i> Suppliers</a>
<a href="stock-in.php"><i class="bi bi-box-arrow-in-down me-2"></i> Stock In</a>
<a href="Sales.php"><i class="bi bi-cart me-2"></i> Sales</a>
<a href="View-stock.php"><i class="bi bi-box-seam me-2"></i> View Stock</a>
</div>

<!-- Content -->
<div class="col-md-10 content-area">

<a href="med_form.php" class=" btn btn-gg mb-3">
<i class="bi bi-plus-lg"></i> Add Medicine
</a>

<div class="custom-card">
<h4 class="mb-3">Medicine List</h4>

<div class="table-responsive">
<table class="table table-bordered text-center align-middle">
<thead class="table-light">
<tr>
<th>ID</th>
<th>Name</th>
<th>Category</th>
<th>Purchase</th>
<th>Selling</th>
<th>Quantity</th>
<th>Expiry</th>
<th>Edit</th>
<th>Delete</th>
</tr>
</thead>

<tbody>

<?php
if(mysqli_num_rows($data) > 0){
while($row = mysqli_fetch_assoc($data)){
?>

<tr>
<td><?= $row['id']; ?></td>
<td><?= $row['medicine_name']; ?></td>
<td><?= $row['category']; ?></td>
<td><?= $row['purchase_price']; ?></td>
<td><?= $row['selling_price']; ?></td>
<td><?= $row['quantity']; ?></td>
<td><?= $row['expiry_date']; ?></td>

<td>
<a href="med_form.php?id=<?= $row['id']; ?>"
class="btn btn-sm btn-edit">
Edit
</a>
</td>
<td>
<a href="medicine.php?delete=<?= $row['id']; ?>" 
class="btn btn-delete theme-btn"
onclick="return confirm('Are you sure you want to delete this medicine?');">
Delete
</a>
</td>

</tr>

<?php
}
}else{
echo "<tr><td colspan='8'>No Data Found</td></tr>";
}
?>

</tbody>
</table>
</div>
</div>

</div>
</div>
</div>

</body>
</html>