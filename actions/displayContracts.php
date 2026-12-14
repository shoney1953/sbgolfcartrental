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
           <li><a href="../administration.php">Administration</a></li>


        </ul>
    </div>
</nav>



<section  class="content">
  
   <br><br>

    <fieldset>
   <legend>List of Contracts in the Database</legend>
    <table>
      <thead>
        <tr>
        <th>First Name</th>
        <th>Last Name</th>
        <th>Phone</th>
        <th>Email</th>
        <th>Rental Start</th>
        <th>Rental End</th>
        <th>Address</th>
        <th>SB Area</th>
        <th>Cart #</th>
        <th>Date Entered</th>
        </tr>
      </thead>
      <tbody>
        <?php
        foreach($allContracts as $contract) {
          echo '<tr>';
          echo "<td>".$contract['firstname']."</td>";
          echo "<td>".$contract['lastname']."</td>";
          echo "<td>".$contract['cellphone']."</td>";
          echo "<td>".$contract['email']."</td>";
           echo "<td>".$contract['rentstart']."</td>";
          echo "<td>".$contract['rentend']."</td>";
          echo "<td>".$contract['rentaladdr']."</td>";
          echo "<td>".$contract['sbarea']."</td>";
            echo "<td>".$contract['cartnum']."</td>";
          echo "<td>".substr($contract['dateentered'],0,10)."</td>";
          echo '<tr>';
        }
        ?>
      </tbody>

    </table>
    </fieldset>


  
   

 </section>
   

</div>

<?php
echo '<br><br>';
  require '../footer.php';
?>
</div>
</body>
</html>
