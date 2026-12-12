<?php
session_start();
if (!isset($_SESSION['username']) || ($_SESSION['username'] == '')) {
    $redirect = "Location: ".$_SESSION['homeurl'];
   header($redirect); 
   exit;
}
require_once '../config/Database.php';
require_once '../models/ContractInfoArchive.php';
$database = new Database();
$db = $database->connect($database);
$contract = new ContractInfoArchive($db);
$allArchContracts = [];
$num_contracts = 0;
$result = $contract->read();

$rowCount = $result->rowCount();

$num_contracts = $rowCount;

$_SESSION['allArchContracts'] = [];
if ($rowCount > 0) {

    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
        extract($row);
 
        $contract_item = array(
            'id' => $id,
            'firstname' => $firstname,
            'lastname' => $lastname,
            'email' => $email,
            'cellphone' => $cellphone,
            'rentaladdr' => $rentaladdr,
            'sbarea' => $saddlebrookearea,
            'dateentered' => $dateentered,
            'datearchived' => $datearchived,
            'dlnum' => $dlnum,
            'dlstate' => $dlstate,
            'dlexp' => $dlexp,
            'rentstart' => $rentstart,
             'cartnum' => $cartnum,
            'rentend' => $rentend 
        );
        array_push($allArchContracts, $contract_item);

    }
    $_SESSION['allArchContracts'] = $allArchContracts;

} 

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../css/style.css?v=1">
    <title>SaddleBrooke Golf Cart Rentals Archives - ADMINISTRATION</title>
 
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
<fieldset
<legend>Archived Contracts</legend>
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
        <th>Date Entered</th>
         <th>Date Archived</th>
        </tr>
      </thead>
      <tbody>
        <?php
        foreach($allArchContracts as $contract) {

          echo '<tr>';
          echo "<td>".$contract['firstname']."</td>";
          echo "<td>".$contract['lastname']."</td>";
          echo "<td>".$contract['cellphone']."</td>";
          echo "<td>".$contract['email']."</td>";
           echo "<td>".$contract['rentstart']."</td>";
          echo "<td>".$contract['rentend']."</td>";
          echo "<td>".$contract['rentaladdr']."</td>";
          echo "<td>".$contract['sbarea']."</td>";
          echo "<td>".substr($contract['dateentered'],0,10)."</td>";
          echo "<td>".substr($contract['datearchived'],0,10)."</td>";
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