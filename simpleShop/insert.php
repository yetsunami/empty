<?php
include 'config.php';

if(isset($_POST['submit'])){
    $name   = $_POST['name'];
    $price   = $_POST['price'];
    $img    = $_FILES['image'];


    $image_location = $_FILES['image']['tmp_name'];

    $img_name= $_FILES['image']['name'];

    $img_up  = "images/" .$img_name;

    $insertt    = "INSERT INTO products(name,price,image) VALUES('$name','$price','$img_up')";
    mysqli_query($conn,$insertt);

    if(move_uploaded_file($image_location,'images/'.$img_name));
       echo  "<script>alert('done')</script>";


}

else{
           echo  "<script>alert('nooooo')</script>";

}
