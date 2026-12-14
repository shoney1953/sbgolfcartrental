<?php
session_start();
require('../includes/fpdf.php');
if (!isset($_SESSION['username']) || ($_SESSION['username'] == '')) {
    $redirect = "Location: ".$_SESSION['homeurl'];
   header($redirect); 
   exit;
}
$today = date("m-d-Y");
$allContracts = $_SESSION['allContracts'];

    if (isset($_POST['SubmitReportRentals'])) {
     
         createContractReport($allContracts);
      
      
    }
    function createContractReport(array $allContracts) {
    
      class PDF extends FPDF
{
    function Header() {
    
        // Logo
        $today = date("m-d-Y");
        $this->SetFont('Arial','B',12);
        $this->Cell( 10, 8, 'Saddlebrooke Golf Cart Rentals, LLC  Contract Report as of '.$today, 0, 1 );     
        
    }

}
$today = date("m-d-Y");




    $pdf = new PDF();
    $pdf->SetTopMargin(5);
 
    $pdf->AliasNbPages();
    $pdf->SetTextColor(26, 22, 22);

    $pdf->addPage('L');
       $pdf->SetFont('Arial', 'BI', 8);
  
   
            $pdf->Cell(30,8,"FIRST NAME",1,0,"L"); 
            $pdf->Cell(35,8,"LAST NAME",1,0,"L");  
            $pdf->Cell(25,8,"PHONE",1,0,"L"); 
            $pdf->Cell(45,8,"EMAIL",1,0,"L");  
            $pdf->Cell(20,8,"START",1,0,"L");
            $pdf->Cell(20,8,"END",1,0,"L");
            $pdf->Cell(50,8,"ADDRESS",1,0,"L");
             $pdf->Cell(20,8,"SB AREA",1,0,"L");
            $pdf->Cell(20,8,"ENTERED",1,0,"L");
            $pdf->Cell(10,8,"CART #",1,1,"L");
      foreach($allContracts as $contract) {
           $pdf->Cell(30,8,$contract['firstname'],1,0,"L"); 
            $pdf->Cell(35,8,$contract['lastname'],1,0,"L");  
            $pdf->Cell(25,8,$contract['cellphone'],1,0,"L"); 
            $pdf->Cell(45,8,$contract['email'],1,0,"L");  
            $pdf->Cell(20,8,$contract['rentstart'],1,0,"L");
            $pdf->Cell(20,8,$contract['rentend'],1,0,"L");
            $pdf->Cell(50,8,$contract['rentaladdr'],1,0,"L");
             $pdf->Cell(20,8,$contract['sbarea'],1,0,"L");
            $pdf->Cell(20,8,substr($contract['dateentered'],0,10),1,0,"L");
        
            if ($contract['cartnum'] !== NULL) {
                $pdf->Cell(10,8,substr($contract['cartnum'],0,10),1,1,"L");
            } else {
                 $pdf->Cell(10,8,"NONE",1,1,"L");
            }
             
      }
 
$pdf->Output("I", "RentalContractReport".$today.".PDF");

    }

?>
