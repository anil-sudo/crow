<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User List</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        /* Add button */
        .top-bar {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 20px;
        }

        .add-btn {
            padding: 10px 16px;
            background-color: #0d6efd;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 12px;
            text-align: center;
        }

        th {
            background-color: #f5f5f5;
        }

        .update {
            background-color: #198754;
            color: white;
            padding: 6px 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .delete {
            background-color: #dc3545;
            color: white;
            padding: 6px 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        a {
            text-decoration: none;
        }
    </style>
</head>
<body>


<?php 
include 'phpconnection.php';

$sql = "SELECT * FROM student ";

$result = $conn->query($sql);

 


?>

    <!-- ADD BUTTON -->
    <div class="top-bar">
        <a href="add.php">
            <button class="add-btn">Add</button>
        </a>
    </div>

    <!-- LIST -->
    <table>
        <tr>
            <th>id</th>
            <th>Name</th>
            <th>Last Name</th>
            <th>Address</th>
            <th>Update</th>
            <th>Delete</th>
        </tr>
        <?php

        if($result->num_rows>0){
    while($row = $result->fetch_assoc()){
?>



        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['lname']; ?></td>
            <td> <?php echo $row['address']; ?></td>
            <td>
                <!-- UPDATE -->
                <a href="update.php?id=<?php echo $row['id']; ?> ">
                    <button class="update" name = "update">Update</button>
                </a>
            </td>
            <td>

                <!-- DELETE -->
                 <a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this user?');">
                 <button class="delete">Delete</button>
                </a>

            </td>
        </tr>
<?php
            }
}
?>

    </table>

</body>
</html>
