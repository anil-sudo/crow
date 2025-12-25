<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add User</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        form {
            width: 300px;
            border: 1px solid #ccc;
            padding: 20px;
            border-radius: 6px;
        }

        h2 {
            text-align: center;
            margin-bottom: 15px;
        }

        input {
            width: 100%;
            padding: 8px;
            margin: 8px 0;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #0d6efd;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .back {
            margin-top: 10px;
            text-align: center;
        }

        .back a {
            text-decoration: none;
            color: #0d6efd;
        }
    </style>
</head>
<body>

   <?php

      include 'phpconnection.php';
      if(isset($_POST["add"])){

        $name = $_POST["name"];
        $lname = $_POST["lname"];
        $address = $_POST["address"];
        
        $sql = "INSERT INTO student(name, lname, address) VALUES(?,?,?)";
        $stmt = $conn->prepare($sql);

        $stmt->bind_param("sss", $name, $lname, $address);
        if($stmt->execute()){
            header("location:admin.php");
            exit();
            
        }
        else {
            echo "failed to insert data into the database";
        }

      }
      


   ?>

    <form method = "post" action= "add.php">
        <h2>Add User</h2>

   

        <input type="text" placeholder="Name" name = "name"> 
        <input type="text" placeholder="Last Name" name = "lname">
        <input type="text" placeholder="Address" name = "address">

        <button name = "add">Add</button>

        <div class="back">
            <a href="admin.php">← Back</a>
        </div>
    </form>

</body>
</html>
