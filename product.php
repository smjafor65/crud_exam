<?php
session_start();

if (!isset($_SESSION['name'])) {
     header("Location:login.php");
}

 include_once "products.class.php";

 if (isset($_POST['submit_btn'])) {
    $name=$_POST['name'];
    $price=$_POST['price'];
    $offer_price=$_POST['offer_price'];

    $fruits= new Fruit("", $name, $price, $offer_price);
    $save=$fruits->save();

    if ($save) {
        echo $save;

        unset($_POST['name']);
        unset($_POST['price']);
        unset($_POST['offer_price']);
    }

  
 }

  if (isset($_GET['deleteId'])) {
        $id=$_GET['deleteId'];

        Fruit::delete($id);
    }

     if (isset($_POST['submit_btn_update'])) {
    $id=(int)$_POST['id'];
    $name=$_POST['name'];
    $price=$_POST['price'];
    $offer_price=$_POST['offer_price'];

    $fruits= new Fruit($id, $name, $price, $offer_price);
    $update=$fruits->update();

    if ($update) {
        echo $update;

        unset($_POST['name']);
        unset($_POST['id']);
        unset($_POST['price']);
        unset($_POST['offer_price']);
    }
}

$search=null;

  if (isset($_GET['EditId'])) {
        $id=$_GET['EditId'];

      $search=  Fruit::edit($id);
  }

  if (isset($_GET['logout'])) {
       $logout=$_GET['logout'];
      if ($logout) {
        session_unset();
        session_destroy();
        header("Location:login.php");
      }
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
            gap: 20px;
        }
        table,th,td{
            border-collapse: collapse;
            border: 1px solid black;
            padding: 10px;
        }

        tr:nth-child(even){
           background-color: lightgrey;
        }
     </style>
</head>
<body>

    <?php
      echo Fruit::getAll();
    ?>
  <div>
     <form action="" method="post">
    <h1>Product Table</h1>
    <label for="n">Name:
        <input type="text" name="name">
    </label><br>
    <label for="price">Price:
        <input type="number" step="any" name="price">
    </label><br>
    <label for="offer_price">Offer Price:
        <input type="number" step="any" name="offer_price">
    </label>
    <input type="submit" name="submit_btn"> 
   </form> 
  </div>


  <div>
     <form action="" method="post">
    <h1>Update Product Table</h1>
    <label for="id">Id:
        <input type="number" name="id" value="<?php echo isset($search['id']) ? $search['id'] : ''; ?>">
    </label><br>
    <label for="n">Name:
        <input type="text" name="name" value="<?php echo ($search['name']) ?? ''; ?>">
    </label><br>
    <label for="price">Price:
        <input type="number" step="any" name="price" value="<?php echo ($search['price']) ?? ''; ?>">
    </label><br>
    <label for="offer_price">Offer Price:
        <input type="number" step="any" name="offer_price" value="<?php echo ($search['offer_price']) ?? ''; ?>">
    </label>
    <input type="submit" name="submit_btn_update" value="Update"> 
   </form> 
  </div>

  <div>
    <a href="product.php?logout=1" 
   style="padding: 10px ;
        " >
   Logout
</a>
  </div>
</body>
</html>