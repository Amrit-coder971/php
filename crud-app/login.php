<?php
 $correct_username="root";
 $correct_password="1234";
 $error="";

 if($_SERVER['REQUEST_METHOD']=='POST')
 {
    $input_name=$_POST['username'];
    $input_password=$_POST['password'];

    if($input_name==$correct_username && $input_password==$correct_password)
    {
        //login sucessful
        session_start();
        $_SESSION['isLoggedIn']=true;

        header("Location: index.php");
    }else
    {
        $error="Username and password donot match try again ";
    }
 }
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login Form</title>
  <style>
    body {
  margin: 0;
  padding: 0;
  font-family: Arial, sans-serif;
  background: #f0f2f5;
  height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
}

.login-container {
  background: #fff;
  padding: 40px 30px;
  border-radius: 10px;
  box-shadow: 0px 0px 10px 0px #00000020;
  width: 300px;
}

h2 {
  text-align: center;
  margin-bottom: 20px;
  color: #333;
}

.input-group {
  margin-bottom: 15px;
  display: flex;
  flex-direction: column;
}

.input-group label {
  margin-bottom: 5px;
  font-size: 14px;
  color: #555;
}

.input-group input {
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 5px;
  font-size: 14px;
}

button {
  width: 100%;
  padding: 10px;
  background-color:rgb(76, 111, 175);
  border: none;
  border-radius: 5px;
  color: white;
  font-size: 16px;
  cursor: pointer;
  margin-top: 10px;
}

button:hover {
  background-color:rgb(76, 69, 160);
}

  </style>
</head>
<body>

<div class="login-container">
  <h2>Login</h2>
  <form method="POST">
    <div class="input-group">
      <label for="username">Username</label>
      <input type="text" id="username" placeholder="Enter username" name="username" required>
    </div>

    <div class="input-group">
      <label for="password">Password</label>
      <input type="password" id="password" placeholder="Enter password" name="password" required>
    </div>
    <div class="from-group">
      <input type='checkbox' name='remember'> Remember me!
    </div>
    <button type="submit">Login</button>

    <?php
    if(isset($error) && $error!="")
     echo '<div class="error" style="color:red;">'.$error.'</div>';
    ?>

  </form>
</div>

</body>
</html>