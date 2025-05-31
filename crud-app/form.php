<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel='stylesheet' href='css/style.css'>
    <title>Crud app</title>
    <style>
body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background-color: #f4f6f8;
  margin: 0;
  padding: 2rem;
}

.form-wrapp {
  max-width: 500px;
  margin: auto;
  padding: 2rem;
  background-color: white;
  border-radius: 10px;
  box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
}


form h1 {
  text-align: center;
  color: #333;
  margin-bottom: 1.5rem;
}

.form-group {
  margin-bottom: 1.2rem;
}


label {
  display: block;
  font-weight: 600;
  margin-bottom: 0.5rem;
  color: #333;
}

input[type="text"],
input[type="number"],
input[type="email"] {
  width: 100%;
  padding: 0.6rem;
  border: 1px solid #ccc;
  border-radius: 5px;
  transition: 0.3s ease;
}

input[type="text"]:focus,
input[type="number"]:focus,
input[type="email"]:focus {
  border-color: #007bff;
  outline: none;
}
input[type="radio"] {
  margin-right: 0.4rem;
  margin-left: 1rem;
}

/* Submit Button */
.btn input[type="submit"] {
  width: 100%;
  background-color: #007bff;
  color: white;
  padding: 0.7rem;
  font-size: 1rem;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  transition: background 0.3s ease;
}

.btn input[type="submit"]:hover {
  background-color: #0056b3;
}

    
    </style>
</head>
<body>
  <div class="form-wrapp">
    <form action="formhandle.php" method="POST">
        <h1> Student Form</h1>

        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" name="name" placeholder="Enter your name"/>
        </div>

        <div class="form-group">
          <label for="age">Age</label>
          <input type="number" name="age" placeholder="Enter your age"/>
        </div>

        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" name="email" placeholder="Enter your email"/>
        </div>

        <div class="form-group">
          
          <label>Gender</label>
          <input type="radio" name="gender" value="male"/>Male
          <input type="radio" name="gender" value="female"/>Female
        </div>

        <div class="form-group">
          <label for="address">Addres</label>
          <input type="text" name="address" placeholder="Enter your Address"/>
        </div>

        <div class="btn">
            <input type="submit"/>
        </div>
    </form>

    </div>
</body>
</html>