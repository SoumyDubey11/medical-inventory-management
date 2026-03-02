<?php
$conn = mysqli_connect("localhost","root","","medical_inventory");

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

$edit = false;

if(isset($_GET['id'])){
    $edit = true;
    $id = $_GET['id'];

    $result = mysqli_query($conn,"SELECT * FROM med_form WHERE id=$id");
    $row = mysqli_fetch_assoc($result);
}

if(isset($_POST['submit'])){

    $medicine_name  = $_POST['medicine_name'];
    $category       = $_POST['category'];
    $purchase_price = $_POST['purchase_price'];
    $selling_price  = $_POST['selling_price'];
    $quantity       = $_POST['quantity'];
    $expiry_date    = $_POST['expiry_date'];

    if(isset($_POST['id'])){

        $id = $_POST['id'];

        $sql = "UPDATE med_form SET
                medicine_name='$medicine_name',
                category='$category',
                purchase_price='$purchase_price',
                selling_price='$selling_price',
                quantity='$quantity',
                expiry_date='$expiry_date'
                WHERE id=$id";

    } else {

        $sql = "INSERT INTO med_form
                (medicine_name, category, purchase_price, selling_price, quantity, expiry_date)
                VALUES
                ('$medicine_name','$category','$purchase_price','$selling_price','$quantity','$expiry_date')";
    }

    $result = mysqli_query($conn,$sql);

    if($result){
        header("Location: medicine.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title><?php echo $edit ? "Edit Medicine" : "Add Medicine"; ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>
    .btn-update{
    background-color: #2c5352;
     color:white;
}
</style>

<body class="container mt-5">

<h3><?php echo $edit ? "Edit Medicine" : "Add Medicine"; ?></h3>

<form method="POST">

<?php if($edit){ ?>
<input type="hidden" name="id" value="<?= $row['id']; ?>">
<?php } ?>

<div class="mb-3">
<label>Medicine Name</label>
<input type="text" name="medicine_name" class="form-control"
value="<?= $edit ? $row['medicine_name'] : '' ?>" required>
</div>

<div class="mb-3">
<label>Category</label>
<input type="text" name="category" class="form-control"
value="<?= $edit ? $row['category'] : '' ?>" required>
</div>

<div class="mb-3">
<label>Purchase Price</label>
<input type="number" name="purchase_price" class="form-control"
value="<?= $edit ? $row['purchase_price'] : '' ?>" required>
</div>

<div class="mb-3">
<label>Selling Price</label>
<input type="number" name="selling_price" class="form-control"
value="<?= $edit ? $row['selling_price'] : '' ?>" required>
</div>

<div class="mb-3">
<label>Quantity</label>
<input type="number" name="quantity" class="form-control"
value="<?= $edit ? $row['quantity'] : '' ?>" required>
</div>

<div class="mb-3">
<label>Expiry Date</label>
<input type="date" name="expiry_date" class="form-control"
value="<?= $edit ? $row['expiry_date'] : '' ?>" required>
</div>

<button type="submit" name="submit" class="btn btn-update">
<?php echo $edit ? "Update Medicine" : "Save Medicine"; ?>
</button>

<a href="medicine.php" class="btn btn-secondary">Cancel</a>

</form>

</body>
</html>