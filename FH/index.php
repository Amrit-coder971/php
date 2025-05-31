<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formhandling</title>
    <style>
        .form-group{
            margin-bottom:2rem;
        input{
            padding:0.25rem;
        }
        }
        </style>
</head>
<body>
    
    <form action="table.php" method="POST">
    <label for="Name">Name</label>
    <input tpye="text" name="Name" placeholder="enter you name" id="Name">
    <label for="name">Age</label>
    <input tpye="number" name="Age" placeholder="enter you Age" id="age">
    <label for="name">Email</label>
    <input tpye="text" name="Email" placeholder="enter you Email" id="Email">
    <button>sumbit</button>
</form>
</body>
</html>