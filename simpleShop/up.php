<?php
include 'config.php';
if (isset($_POST['submit'])) {
    $id = $_POST["id"];
    $name   = $_POST['name'];
    $price   = $_POST['price'];
    $oldimg = $_POST['oldimage'];

    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $img    = $_FILES['image'];
        $image_location = $_FILES['image']['tmp_name'];

        $img_name = $_FILES['image']['name'];

        $img_up  = "images/" . $img_name;

    
    } else {
        $img_up  =$oldimg ;
    }
    $sql = "UPDATE PRODUCTS SET name='$name',price='$price',image='$img_up'  WHERe id ='$id'";

    if(mysqli_query($conn,$sql)){
               echo  "<script>alert('Item data updated')</script>";

    }
    header("location:products.php");
}
