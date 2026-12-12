<?php
session_start();
require_once '../config/Database.php';
require_once '../models/ContractInfo.php';
require_once '../models/ContractInfoArchive.php';
$database = new Database();
$db = $database->connect($database);
$contractRec = new ContractInfo($db);
$contractRecArch = new ContractInfoArchive($db);
$allContracts = $_SESSION['allContracts'];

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
  $cnsbareaID = "cnsbarea".$contract['id'];
  $cnctnmID = "cnctnm".$contract['id'];
//  update
  if (isset($_POST["$cnUpdateChk"])) {
    $contractRec->id = $contract['id'];
    $contractRec->read_single();

    $contractRec->firstname = $_POST["$cnfnamID"];
    $contractRec->lastname = $_POST["$cnlnamID"];
    $contractRec->email = $_POST["$cnemailID"];
    $contractRec->cellphone = $_POST["$cnphoneID"];
    $contractRec->rentstart = $_POST["$cnrstartID"];
    $contractRec->rentend = $_POST["$cnrendID"];
    $contractRec->rentaladdr = $_POST["$cnaddrID"];
    $contractRec->saddlebrookearea = $_POST["$cnsbareaID"];
    $contractRec->saddlebrookearea = $_POST["$cnsbareaID"];
    $contractRec->cartnum = $_POST["$cnctnmID"];
    $contractRec->update();
  }
// archive

    if (isset($_POST["$cnArchiveChk"])) {
     $contractRec->id = $contract['id'];
    $contractRec->read_single();

    $contractRecArch->firstname = $contractRec->firstname;
    $contractRecArch->lastname = $contractRec->lastname;
    $contractRecArch->email = $contractRec->email;
    $contractRecArch->cellphone = $contractRec->cellphone;
    $contractRecArch->rentstart = $contractRec->rentstart;
    $contractRecArch->rentend = $contractRec->rentend;
    $contractRecArch->rentaladdr = $contractRec->rentaladdr;
      $contractRecArch->dateentered = $contractRec->dateentered;
    $contractRecArch->saddlebrookearea = $contractRec->saddlebrookearea;
    $contractRecArch->dlnum  = $contractRec->dlnum ;
    $contractRecArch->dlstate  = $contractRec->dlstate ;
     $contractRecArch->dlexp  = $contractRec->dlexp ;
      $contractRecArch->cartnum  = $contractRec->cartnum ;
   $contractRecArch->cartyear  = $contractRec->cartyear ;
     $contractRecArch->cartcolor = $contractRec->cartcolor ;

    $contractRecArch->create();
  }
  //  delete
    if (isset($_POST["$cnArchiveChk"])) {
     $contractRec->id = $contract['id'];
    $contractRec->delete();
  }
}
var_dump($_SESSION['adminurl']);
  $redirect = "Location: ".$_SESSION['adminurl'];
   header($redirect); 
   exit;
?>