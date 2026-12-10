<?php
session_start();
if (isset($_SESSION['username'])) {
  unset($_SESSION['username']);
      $redirect = "Location: ".$_SESSION['homeurl'];
   header($redirect); 
   exit;
}
?>