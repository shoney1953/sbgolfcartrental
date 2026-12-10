<?php
session_start();
if (!isset($_SESSION['username']) || ($_SESSION['username'] == '')) {
    $redirect = "Location: ".$_SESSION['homeurl'];
   header($redirect); 
   exit;
}
$allContracts = $_SESSION['allContracts'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../css/style.css?v=1">
    <title>SaddleBrooke Golf Cart Rentals - ADMINISTRATION</title>
 
</head>
<body>

<nav class="nav">
    <div class="container">
        <ul>

        <li><a href="../index.php">Home</a></li>
     


        </ul>
    </div>
</nav>



<section  class="content">
  
   <br><br>

  <div class="form-grid">
  </div>
</section>

</body>
<?php
  require '../footer.php';
?>
</html>