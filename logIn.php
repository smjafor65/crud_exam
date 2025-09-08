<?php
session_start();

include_once "db.config.php";

if(isset($_POST['login_btn'])){
    $name=$_POST['name'];
    $password=$_POST['password'];
    $messages=[];

    $statement=$db->query("select roles.name ,roles.password, products.name AS product_name from roles ,products where roles.name='$name' and roles.password='$password' and products.role_id=roles.id");

    $data=$statement->fetch_assoc();
    if ($data) {
        $message= ["login"=>"Welcome {$data['name']}"];
       $_SESSION["name"]=$data['name'];
       header("location:product.php");
    }else{
                $message= ["login"=>"Incorect Username or password. Please enter valid name and passwoed"];

    }

    echo $message["login"];
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style> 
        body{
            display: flex;
            place-content: center;
            height: 100vh;
        }
    </style>
</head>
<body>
    <form action="logIn.php" method="post">
        <label for="">Username or Password:
            <input type="text" name="name">
        </label><br>
        <label for="">Password:
            <input type="text" name="password">
        </label><br>
        <input type="submit" name="login_btn">
    </form>
</body>
</html>