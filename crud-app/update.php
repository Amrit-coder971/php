<?php

    include"dbConnection.php";
  $id =$_GET["id"];
function findById($id){
    global $conn;
    $query=" SELECT * FROM student WHERE id='$id' ";
    $result=$conn->query($query);
    $row=$result->fetch_assoc();
    return $row;
}
$currentRecord= findById($id);

if ($_SERVER["REQUEST_METHOD"]=="POST"){
    updateRecord();
}

    function updateRecord(){
        global $conn;
        global $id;
        $name = $_POST["name"];
        $age = $_POST["age"];
        $email = $_POST["email"];
        $gender = isset($_POST['gender']) ? $_POST['gender'] : '';
        $address = $_POST["address"];
        $query="UPDATE student SET id='$id',Name='$name',Age='$age',Email='$email',Gender='$gender',Address='$address' WHERE id='$id' ";
        if($conn->query($query)==TRUE){
            header("locating:index.php");
        }else{
            echo "something want wrong".$conn->error;
        }

    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crud app</title>
    <style>
      <style>
      body {
      font-family: Arial, sans-serif;
      background-color: #f9f9f9;
      padding: 2rem;
    }

    form {
      max-width: 500px;
      margin: auto;
      padding: 1.5rem;
      background-color: #fff;
      border: 1px solid #ccc;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    h1 {
      text-align: center;
      color: #333;
      margin-bottom: 1.5rem;
    }

    .form-group {
      margin-bottom: 1.2rem;
    }

    label {
      display: block;
      margin-bottom: 0.4rem;
      font-weight: bold;
    }

    input[type="text"],
    input[type="number"],
    input[type="email"] {
      width: 100%;
      padding: 0.6rem;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    .form-group input[type="radio"] {
      margin-right: 0.5rem;
      margin-left: 1rem;
    }

    input[type="submit"] {
      background-color: #007bff;
      color: white;
      padding: 0.6rem 1.2rem;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      width: 100%;
      font-size: 1rem;
    }

    input[type="submit"]:hover {
      background-color: #0056b3;
    }
</style>

    </style>
</head>
<body>
<form method="POST">
    <h1>Student Update Form</h1>

    <div class="form-group">
        <label for="name">Name</label>
        <input type="text" name="name" placeholder="Enter your name"
        value="<?php echo $currentRecord['name'] ?? ''; ?>" />
    </div>

    <div class="form-group">
        <label for="age">Age</label>
        <input type="number" name="age" placeholder="Enter your age"
        value="<?php echo $currentRecord['age'] ?? ''; ?>" />
    </div>

    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" name="email" placeholder="Enter your email"
        value="<?php echo $currentRecord['email'] ?? ''; ?>" />
    </div>

    <div class="form-group">
        <label>Gender</label>
        <input type="radio" name="gender" value="male"
        <?php echo (isset($currentRecord["gender"]) && $currentRecord["gender"] === "male") ? "checked" : ""; ?> /> Male
        <input type="radio" name="gender" value="female"
        <?php echo (isset($currentRecord["gender"]) && $currentRecord["gender"] === "female") ? "checked" : ""; ?> /> Female
    </div>

    <div class="form-group">
        <label for="address">Address</label>
        <input type="text" name="address" placeholder="Enter your Address"
        value="<?php echo $currentRecord['address'] ?? ''; ?>" />
    </div>

    <div class="btn">
        <input type="submit" name="update" value="Update" />
    </div>
</form>
    </body>
    </html>
