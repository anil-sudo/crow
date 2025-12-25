<?php
include 'phpconnection.php';

if(isset($_GET['id'])){
    $id = $_GET['id'];

    // Fetch current user data
    $sql = "SELECT * FROM student WHERE id=$id";
    $result = $conn->query($sql);

    if(isset($_POST['update'])){
        $name = $_POST['name'];
        $lname = $_POST['lname'];
        $address = $_POST['address'];

        $update_sql = "UPDATE student SET name='$name', lname='$lname', address='$address' WHERE id=$id";
        if($conn->query($update_sql)){
            header("Location: admin.php"); // redirect back to list
            exit();
        } else {
            echo "Failed to update data";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Update User</title>
<style>
body { font-family: Arial; display: flex; justify-content: center; align-items: center; height: 100vh; }
form { width: 320px; border: 1px solid #ccc; padding: 20px; border-radius: 6px; }
h2 { text-align: center; margin-bottom: 15px; }
input { width: 100%; padding: 8px; margin: 8px 0; }
button { width: 100%; padding: 10px; background-color: #198754; color: white; border: none; border-radius: 5px; cursor: pointer; }
.back { margin-top: 10px; text-align: center; }
.back a { text-decoration: none; color: #0d6efd; }
</style>
</head>
<body>

<?php if($result->num_rows > 0): 
      $row = $result->fetch_assoc(); ?>
<form method="post" action="update.php?id=<?php echo $id; ?>">
    <h2>Update User</h2>
    <input type="text" value="<?php echo $row['name']; ?>" name="name">
    <input type="text" value="<?php echo $row['lname']; ?>" name="lname">
    <input type="text" value="<?php echo $row['address']; ?>" name="address">

    <button name="update">Update</button>

    <div class="back">
        <a href="admin.php">← Back</a>
    </div>
</form>
<?php endif; ?>

</body>
</html>
