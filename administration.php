
<?php 
session_start();


// require_once 'models/CartServiceRequests.php';  
$_SESSION['adminurl'] = $_SERVER['REQUEST_URI'];
require_once 'config/Database.php';
require_once 'models/ContractInfo.php';
$database = new Database();
$db = $database->connect($database);
$contract = new ContractInfo($db);
$allContracts = [];
$num_contracts = 0;
$result = $contract->read();

$rowCount = $result->rowCount();

$num_contracts = $rowCount;

$_SESSION['allContracts'] = [];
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
            'dlnum' => $dlnum,
            'dlstate' => $dlstate,
            'dlexp' => $dlexp,
            'rentstart' => $rentstart,
             'cartnum' => $cartnum,
            'rentend' => $rentend 
        );
        array_push($allContracts, $contract_item);

    }
    $_SESSION['allContracts'] = $allContracts;

} 
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="css/style.css?v=1">
    <title>SaddleBrooke Golf Cart Rentals - ADMINISTRATION</title>
 
</head>
<body>

<nav class="nav">
    <div class="container">
        <ul>
            <?php
            if (isset($_SESSION['username']) && ($_SESSION['username'] !== '')) {
      
               echo "<li>Welcome: <br>".$_SESSION['username']."</li>";
               echo '<li><a href="actions/logout.php">Logout</a></li>';
              
            }
            ?>
        <li><a href="index.php">Home</a></li>


        </ul>
    </div>
</nav>



<section id="login" class="content">
  
   <br><br><br>

  <div class="form-grid">

    </div>  
    <?php  
    if  ((!isset($_SESSION['username'])) || ($_SESSION['username'] === '')) {
        echo '<form method="POST" action="actions/logInact.php">';
               
              echo '<fieldset>';
                echo '<legend> SB GOLF CART ADMINISTRATORS Please Log in here</legend>';
                echo '<br><label for="username">User Name or Email</br>';
                echo '<input type="text" name="username" title="Enter Username or Email" required><br>';
                echo '<label for="password">Enter Password</label><br>';
                echo '<div class="form-group">';
                echo '<input type="password" name="password" id="login-form-password" title="Enter Password"  minlength="8">';

                echo '<svg onclick="togglePass()" id="Layer_1" data-name="Layer 1" width="25" xmlns="http://www.w3.org/2000/svg" 
                 viewBox="0 0 512 512"><title>eye-glyph</title><path d="M320,256a64,64,0,1,1-64-64A64.07,64.07,0,0,1,320,256Zm189.81,9.42C460.86,364.89,363.6,426.67,256,426.67S51.14,364.89,2.19,265.42a21.33,21.33,0,0,1,0-18.83C51.14,147.11,148.4,85.33,256,85.33s204.86,61.78,253.81,161.25A21.33,21.33,0,0,1,509.81,265.42ZM362.67,256A106.67,106.67,0,1,0,256,362.67,106.79,106.79,0,0,0,362.67,256Z"/></svg>';
                echo '<svg onclick="togglePass()" hidden id="Layer_2" data-name="Layer 2" width="25" xmlns="http://www.w3.org/2000/svg" 
                 viewBox="0 0 512 512"><title>eye-disabled-glyph</title><path d="M409.84,132.33l95.91-95.91A21.33,21.33,0,1,0,475.58,6.25L6.25,475.58a21.33,21.33,0,1,0,30.17,30.17L140.77,401.4A275.84,275.84,0,0,0,256,426.67c107.6,0,204.85-61.78,253.81-161.25a21.33,21.33,0,0,0,0-18.83A291,291,0,0,0,409.84,132.33ZM256,362.67a105.78,105.78,0,0,1-58.7-17.8l31.21-31.21A63.29,63.29,0,0,0,256,320a64.07,64.07,0,0,0,64-64,63.28,63.28,0,0,0-6.34-27.49l31.21-31.21A106.45,106.45,0,0,1,256,362.67ZM2.19,265.42a21.33,21.33,0,0,1,0-18.83C51.15,147.11,148.4,85.33,256,85.33a277,277,0,0,1,70.4,9.22l-55.88,55.88A105.9,105.9,0,0,0,150.44,270.52L67.88,353.08A295.2,295.2,0,0,1,2.19,265.42Z"/></svg>';
                echo '</div>';
                echo '<script>';
                echo 'function togglePass() {';
                echo 'var x = document.getElementById("login-form-password");';
                echo 'var l1 = document.getElementById("Layer_1");';
                echo 'var l2 = document.getElementById("Layer_2");';
                echo 'if (x.type === "password") {
                    x.type = "text";
                    l1.setAttribute("hidden", true);
                    l2.removeAttribute("hidden");
                } else {
                    x.type = "password";
                    l1.removeAttribute("hidden");
                    l2.setAttribute("hidden", true);
                }
                }';
                echo '</script>';
                echo '<br>';
                echo '<button type="submit" name="SubmitLogIN">Submit</button><br> ';    
               echo '</fieldset>' ;
                
        echo '</form>';
         
    }
      if (isset($_SESSION['username']) && ($_SESSION['username'] !== '')) {
        echo '<fieldset>';
        echo '<legend>Administration Contract Actions</legend>';
        echo '<form method="POST" target="_blank" action="actions/adminreports.php">';
       
        echo '<div class="form-grid">';
        echo '<div class="form-item">';
            echo '<button type="submit" name="SubmitReportRentals">REPORT CONTRACTS BY DATE</button> '; 
       

        echo '</form>';
         echo '</div>' ;
         echo '<div class="form-item">';
             echo '<form method="POST" target="_blank" action="actions/displayContracts.php">';
             echo '<button type="submit" name="SubmitDisplayRentals">DISPLAY CONTRACTS BY DATE</button> ';  
     
        echo '</form>';
         echo '</div>' ;
                echo '<div class="form-item">';
            echo '<form method="POST" target="_blank" action="actions/displayArchContracts.php">';


            echo '<button type="submit" name="SubmitDisplayArchRentals">DISPLAY ARCHIVED CONTRACTS</button> ';  
     
        echo '</form>';
        echo '</div>' ;
        echo '<div class="form-item">';
         echo '<form method="POST"  action="actions/editContracts.php">';
        echo '<button type="submit" name="SubmitEditRentals">EDIT CONTRACT DATA</button> ';  
        echo '</form>';
           echo '</div>' ;
           echo '</fieldset>';
        echo '</div>';
      }
        
            ?>


</body>
<?php
echo '<br><br>';
  require 'footer.php';
?>

</html>
