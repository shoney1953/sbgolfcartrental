<?php
session_start();
$_SESSION['username'] = '';
$_SESSION['userrole'] = '';
require_once '../config/Database.php';
require_once '../models/GolfCartAdmin.php';
$database = new Database();
$db = $database->connect($database);
$admin = new GolfCartAdmin($db);
$user = '';

if (isset($_POST['SubmitLogIN'])) {
  if (isset($_POST['username'])) {
    $user = $_POST['username'];

     if ($admin->read_single($user)) {
   
      $_SESSION['username'] = $admin->username;
      $_SESSION['userrole'] = $admin->role;
      if ($_POST['password'] === $admin->password) {
         $redirect = "Location: ".$_SESSION['adminurl'];
        header($redirect); 
        exit;
            }    else {
              unset($_SESSION['username']);
              unset($_SESSION['userrole']);
                    $redirect = "Location: ".$_SESSION['homeurl'];
        header($redirect); 
        exit;
          }

     } else {
         unset($_SESSION['username']);
         unset($_SESSION['userrole']);
               $redirect = "Location: ".$_SESSION['homeurl'];
   header($redirect); 
   exit;
     }

  }

}
?>