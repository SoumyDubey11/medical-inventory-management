<?php
$conn = mysqli_connect("localhost","root","","medical_inventory");

if(!$conn){
    die("Connection failed");
}

if(!isset($_GET['invoice'])){
    die("Invoice not provided");
}

$invoice = $_GET['invoice'];

// Saare medicines fetch karo iss invoice ke
$query = "SELECT * FROM formsale WHERE invoiceno='$invoice'";
$data = mysqli_query($conn,$query);

if(mysqli_num_rows($data) == 0){
    die("Invoice not found");
}

// First row header ke liye
$first_row = mysqli_fetch_assoc($data);

// Grand total calculate karne ke liye
$total_query = "SELECT SUM(total) as grand_total FROM formsale WHERE invoiceno='$invoice'";
$total_data = mysqli_query($conn,$total_query);
$total_row = mysqli_fetch_assoc($total_data);
$grand_total = $total_row['grand_total'];
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Invoice</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background:#f4f9f9;
    padding:40px;
}

.invoice-box {
    background:white;
    padding:30px;
    border-radius:12px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

.invoice-header {
    display:flex;
    justify-content:space-between;
    margin-bottom:30px;
}

@media print {
    .print-btn {
        display:none;
    }
    body {
        background:white;
        padding:0;
    }
}
</style>
</head>

<body>

<div class="container">
<div class="invoice-box">

<div class="invoice-header">
    <div>
        <h4>Medical Store</h4>
        <p>123 Main Street<br>City, India</p>
    </div>
    <div>
        <h5>Invoice</h5>
        <p>
Invoice No: <?php echo $invoice; ?><br>
Date: <?php echo date("d-m-Y", strtotime($first_row['saledate'])); ?>
</p>
    </div>
</div>

<hr>

<h6>Customer: <?php echo $first_row['customername']; ?></h6>

<table class="table table-bordered mt-3">
<thead>
<tr>
    <th>Medicine</th>
    <th>Qty</th>
    <th>Price</th>
    <th>Total</th>
</tr>
</thead>
<tbody>

<tr>
    <td><?php echo $first_row['medicinename']; ?></td>
    <td><?php echo $first_row['quantity']; ?></td>
    <td><?php echo $first_row['price']; ?></td>
    <td><?php echo $first_row['total']; ?></td>
</tr>

<?php
while($row = mysqli_fetch_assoc($data)){
?>

<tr>
    <td><?php echo $row['medicinename']; ?></td>
    <td><?php echo $row['quantity']; ?></td>
    <td><?php echo $row['price']; ?></td>
    <td><?php echo $row['total']; ?></td>
</tr>

<?php } ?>

</tbody>
</table>

<div class="text-end">
   <h5>Grand Total: ₹<?php echo $grand_total; ?></h5>
</div>

<div class="text-center mt-4">
    <button onclick="window.print()" class="btn btn-success print-btn">
        Print / Download PDF
    </button>
</div>

</div>
</div>

</body>
</html>