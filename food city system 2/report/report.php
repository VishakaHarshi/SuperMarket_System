<?php
include 'conect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>excel sheet</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
</head>
<body>


<div class="container-fluid">
    <div class="card mt-2 mb-2">
        <div class="card-header text-center">
            <h4>Report Data</h4>
            <form action="process.php" method="post">
                <button type="submit" name="submit" class="btn btn-primary float-right">Download</button>
            </form>
        </div>
        <div class="card-body">
        <table class="table table-striped table-hover">
  <thead>
    <tr class="table-primary">
      <th scope="col">id</th>
      <th scope="col">img</th>
      <th scope="col">price</th>
      <th scope="col">name</th>
    </tr>
  </thead>
  <tbody >
    <?php
    $sql = "SELECT * FROM `product`";
    $res = mysqli_query($link, $sql);
    if (mysqli_num_rows($res) > 0){
        $i = 1;
        while($row=mysqli_fetch_array($res)){

    ?>
    <tr class="table-success">
      <td><?php echo $row['id'];?></td>
      <td><?php echo $row['img'];?></td>
      <td><?php echo $row['price'];?></td>
      <td><?php echo $row['name'];?></td>
    </tr>
    <?php
    }
}else{
    echo 'no data found';
}
    ?>
   <!-- <tr class="table-danger">
      <th scope="row">2</th>
      <td>Jacob</td>
      <td>Thornton</td>
      <td>@fat</td>
    </tr>
    <tr class="table-warning">
      <th scope="row">3</th>
      <td colspan="2">Larry the Bird</td>
      <td>@twitter</td>
    </tr>-->
  
  </tbody>
</table>

        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>