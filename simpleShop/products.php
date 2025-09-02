  <!DOCTYPE html>
  <html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap.css">
    <title>Document</title>
  </head>
  <body>
    <center>
        <?php
        include 'config.php';

        $result = mysqli_query($conn,'SELECT * FROM products');

        while($row = mysqli_fetch_array($result)): ?>
            <center>
                <main>
                    <div class="card" style="width: 10rem;">
                        <img src="<?=$row['image'] ?>" class="card-img-top" alt="xxx">
                        <div class="card-body" >
                            <h5 class="card-title"><?php echo $row['name'] ?></h5>
                            <p></p>
                            <a href="delete.php ? id=<?php echo $row['id'] ?>" class="btn btn-danger">delete</a>
                            <a href="update.php ? id=<?php echo $row['id'] ?>"  class="btn btn-primary">edit</a>
                        </div>
                    </div>
                </main>
            </center>


        <?php endwhile;  ?>
    </center>
  </body>
  </html>