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
    <title>SaddleBrooke Golf Cart Rentals - ADMINISTRATION - Edit Contract Data</title>
 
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
     <div class="form-container">
     <form method="POST" action="addcontract.php">

         <button class="lst-Btn" type="submit"> Add a new Contract Manually</button>

     </form>  
   <fieldset>
      <legend> To Manage Contract Information - Click on Update, Archive, or Delete and then on the Update Button</legend>

    <?php
      
  
     foreach($allContracts as $contract) {
                 
       $cnUpdateChk = "cnupdate".$contract['id'];

        $cnDeleteChk = "cndelete".$contract['id'];
         $cnArchiveChk = "cnarchive".$contract['id'];
       $cnlnamID = "cnlnam".$contract['id'];
        $cnfnamID = "cnfnam".$contract['id'];
        $cnemailID = "cnemail".$contract['id'];
        $cnphoneID = "cnphone".$contract['id'];
        $cnrstartID = "cnrstart".$contract['id'];
        $cnrendID = "cnrend".$contract['id'];
        $cnaddrID = "cnaddr".$contract['id'];
        $cnctnmID = "cnctnm".$contract['id'];
         $cnsbareaID = "cnsbarea".$contract['id'];

       echo '<div class="form-grid">';

       echo '<div class="form-item">';
       echo "<h4 class='form-item-title'>Update?</h4>";
          echo "<input type='checkbox' name='".$cnUpdateChk."' title='Check this box to update'>";
          echo '</div>';
                    echo '<div class="form-item">';
            echo "<h4 class='form-item-title'>Archive?</h4>";
          echo "<input type='checkbox' name='".$cnArchiveChk."' title='Check this box to archive this contract'>";
          echo '</div>';
             echo '<div class="form-item">';
            echo "<h4 class='form-item-title'>Delete?</h4>";
          echo "<input type='checkbox' name='".$cnDeleteChk."' title='Check this box to delete this contract'>";
          echo '</div>';
              echo '<div class="form-item">';
          echo "<h4 class='form-item-title'>First Name<h4>";
          echo "<input type='text' name='".$cnfnamID."' value='".$contract['firstname']."' 
                title='Enter Contract First Name'>";
          echo '</div>';
           echo '<div class="form-item">';
          echo "<h4 class='form-item-title'>Last Name<h4>";
          echo "<input type='text' name='".$cnlnamID."' value='".$contract['lastname']."' 
                title='Enter Contract Last Name'>";
          echo '</div>';
          echo '<div class="form-item">';
          echo "<h4 class='form-item-title'>Email<h4>";
          echo "<input type='email' name='".$cnemailID."' value='".$contract['email']."' 
                title='Enter Contract Email'>";
          echo '</div>';
             echo '<div class="form-item">';
          echo "<h4 class='form-item-title'>Cell Phone<h4>";
          echo "<input type='tel' name='".$cnphoneID."' pattern='[0-9]{3}-[0-9]{3}-[0-9]{4}' value='".$contract['cellphone']."' 
                title='Enter Contract Phone'>";
          echo '</div>';
          echo '<div class="form-item">';
          echo "<h4 class='form-item-title'>Rental Start<h4>";
          echo "<input type='date' name='".$cnrstartID."' value='".$contract['rentstart']."' 
                title='Enter Contract Rental Start Date'>";
          echo '</div>';
           echo '<div class="form-item">';
          echo "<h4 class='form-item-title'>Rental End<h4>";
          echo "<input type='date' name='".$cnrendID."' value='".$contract['rentend']."' 
                title='Enter Contract Rental Start Date'>";
          echo '</div>';
               echo '<div class="form-item">';
          echo "<h4 class='form-item-title'>Rental Address<h4>";
          echo "<input type='text' name='".$cnaddrID."' value='".$contract['rentaladdr']."' 
                title='Enter Contract Rental Address'>";
          echo '</div>';
         echo '<div class="form-item">';
       
                echo '<h4 class="input-form-item-title">SaddleBrooke Area</h4>';
        
                  if ($contract['sbarea'] === 'HOA-1') {
                     echo "<input type='radio' name='".$cnsbareaID."' value='HOA-1' checked>";
                  } else {
                      echo "<input type='radio' name='".$cnsbareaID."' value='HOA-1' required>";
                  }
                 
                echo '<label for="HOA1">HOA 1</label>';
    
                    if ($contract['sbarea'] === 'HOA-2') {
                        echo "<input type='radio' name='".$cnsbareaID."' value='HOA-2' checked>";
                    } else {
                        echo "<input type='radio' name='".$cnsbareaID."' value='HOA-2' required>";
                    }

                echo '<label for="HOA2">HOA 2</label>';

                 if ($contract['sbarea'] === 'RANCH') {
                    echo "<input type='radio' name='".$cnsbareaID."' value='RANCH' checked>";
                 } else {
                    echo "<input type='radio' name='".$cnsbareaID."' value='RANCH' required>";
                 }
                
                echo '<label for="RANCH">Ranch</label>';
                echo '</div> ';
               echo '<div class="form-item">';
                echo "<h4 class='form-item-title'>Cart Number<h4>";
                echo "<input type='number' name='".$cnctnmID."' value='".$contract['cartnum']."' min='0'
                        title='Enter Cart Number assigned to this contract'>";
                echo '</div>';
                echo '<div class="form-item">';
                  echo "<button type='submit' name='submitUpdateContract'>Update</button>";
                echo '</div>';
      echo '</div>';
     }
  
    ?>

</form>
</fieldset>
  </div>
</section>

</body>
<?php
  require '../footer.php';
?>
</html>