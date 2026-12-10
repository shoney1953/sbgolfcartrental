<?php
session_start();

require('../includes/fpdf.php');
// require_once '../config/Database.php';



class PDF extends FPDF
{
    function Header() {
        // Logo
        $today = date("m-d-Y");

        $this->SetFont('Arial','B',12);

        $this->Cell( 10, 8, 'Saddlebrooke Golf Cart Rentals, LLC ', 0, 1 );
      
            $this->Image('../img/golfcartlogo.png',150,6,30);
        
    }

}
$day = date("d");
$year = date("Y");
$today = date("m-d-Y");
$dayOfYear = date('z') + 1;

    $pdf = new PDF();
    $pdf->SetTopMargin(5);
 
    $pdf->AliasNbPages();
    $pdf->SetTextColor(26, 22, 22);

    $pdf->addPage('P');
       $pdf->SetFont('Arial', 'BI', 10);
      $pdf->Cell(100,5, '63218 E Brooke Park Dr, Tucson, AZ    Phone: 503-949-4955 ',0,1,"L"); 
      $pdf->Cell(100,5, 'Website: sbgolfcartrentals.com  ',0,1,"L"); 

        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(50,6, 'GOLF CART RENTAL AGREEMENT (Arizona)',0,1,"L"); 
     $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(50,5,"Initiation of Contract date: day ______ of year _____",0,1,"L"); 
     $pdf->Cell(18,5,"RENTER: __________________________________ EMAIL: ___________________________  CELL: _________________",0,1,"L"); 
    $pdf->Cell(35,5,"RENTAL ADDRESS: ________________________________________________ SADDLEBROOKE AREA ______________",0,1,"L"); 

    $pdf->Cell(100,5,"DRIVER'S LICENSE #: _______________________    STATE: ______   EXP: _____________________",0,1,"L"); 
    $pdf->Cell(100,5,"Have you mailed $100 to the address above? ________________",0,1,"L"); 

    $pdf->SetFont('Arial', 'BU', 10);
    $pdf->Cell(50,6,"1. Vehicle Information",0,1,"L"); 
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(100,6,"Golf Cart#: ______________  Year: __________________  Color: _____________________",0,1,"L"); 
 
    $pdf->SetFont('Arial', 'BU', 10);
    $pdf->Cell(50,5,"2. Rental Terms and Rates",0,1,"L"); 
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(50,5,"    * RENTAL START DATE: _________________________  / RENTAL RETURN DATE: _________________________",0,1,"L");  

    $pdf->Cell(100,5,"    * Monthly Rental Rate: $395 ",0,1,"L"); 
 
    $pdf->Cell(100,5,"    * Deposit $100 (yes) or (no) ",0,1,"L");   
    $pdf->Cell(100,5,"    * Security Deposit $500 (refundable upon safe return) ",0,1,"L");   
    $pdf->Cell(100,6,"    * Total Rental Amount: __________________________",0,1,"L");   
    
    $pdf->SetFont('Arial', 'BU', 10);
    $pdf->Cell(50,5,"3. Use of Golf Cart",0,1,"L"); 
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(50,5,"The Renter Agrees to: ",0,1,"L");   
    $pdf->Cell(200,5,"    * Operate the cart only on designated areas and roads where golf carts are permitted under Arizona Law.",0,1,"L"); 
    $pdf->Cell(200,5,"    * Use the cart for personal and lawful recreational purposes only.",0,1,"L"); 
    $pdf->Cell(200,5,"    * Not Operate the cart under the influence of drugs or alcohol.",0,1,"L");     
    $pdf->Cell(200,5,"    * Not allow anyone under 16 years of age or without a valid driver's license to operate the cart.",0,1,"L");   
    $pdf->Cell(200,5,"    * Not Overload the cart beyond its rated passenger capacity.",0,1,"L");  
    
    $pdf->SetFont('Arial', 'BU', 10);
    $pdf->Cell(50,5,"4. Liability & Indemnification",0,1,"L"); 
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(200,5,"    * Renter acknowledges that they are responsible for any injury, damage, or loss causes by misuse or ",0,1,"L"); 
    $pdf->Cell(200,5,"      negligence during the rental period.",0,1,"L"); 
    $pdf->Cell(200,5,"    * Renter agress to indemnify and hold harmless Saddlebrooke Golf Cart Rentals, LLC from all claims, damages, ",0,1,"L"); 
    $pdf->Cell(200,5,"      or expenses resulting from the use or operation of the golf cart, including attorney's fees.",0,1,"L"); 
    

    $pdf->SetFont('Arial', 'BU', 10);
    $pdf->Cell(50,5,"5. Condition, Maintenace & Damage",0,1,"L"); 
    $pdf->SetFont('Arial', '', 10);                
    $pdf->Cell(200,5,"    * The Renter has inspected the cart and found it in good working order.",0,1,"L");  
    $pdf->Cell(200,5,"    * Any pre-existing damage must be recorded before departure:.",0,1,"L"); 
    $pdf->Cell(200,5,"      Notes/Photos: _______________________________________________________________________________",0,1,"L"); 
    $pdf->Cell(200,5,"    * Renter will return the cart in the same condition (except for normal wear).",0,1,"L");  
    $pdf->Cell(200,5,"    * For any damage, loss, tire punctures, or theft, repair or replacement costs will be deducted from the deposit or ",0,1,"L");  
    $pdf->Cell(200,5,"      charged directly to the Renter.",0,1,"L");  

    
    $pdf->SetFont('Arial', 'BU', 10);
    $pdf->Cell(50,5,"6. Insurance",0,1,"L"); 
    $pdf->SetFont('Arial', '', 10); 
    $pdf->Cell(200,5,"    * Renter acknowledges the Saddlebrooke Golf Cart Rentals, LLC's insurance may not cover Renter Operation.",0,1,"L");  
    $pdf->Cell(200,5,"    * Renter is advised to verify personal liability coverage for operation of a rented golf cart in Arizona.",0,1,"L");  


    $pdf->SetFont('Arial', 'BU', 10);
    $pdf->Cell(50,5,"7. Termination",0,1,"L"); 
    $pdf->SetFont('Arial', '', 10); 
      $pdf->Cell(200,5,"    * Saddlebrooke Golf Cart Rentals, LLC may terminate this agreement at any time, without refund, if the Renter  ",0,1,"L");  
      $pdf->Cell(200,5,"      violates terms, or operates the cart in an unsafe manner or causes a disturbance",0,1,"L");  

  
    $pdf->SetFont('Arial', 'BU', 10);
    $pdf->Cell(50,5,"8. Governing Law",0,1,"L"); 
    $pdf->SetFont('Arial', '', 10); 
    $pdf->Cell(200,5,"    * This Agreement shall be governed by the laws of the State of Arizona, and any disputes shall be resolved ",0,1,"L");  
    $pdf->Cell(200,5,"      in the county where the rental originated.",0,1,"L");  


    $pdf->SetFont('Arial', 'BU', 10);
    $pdf->Cell(50,5,"9. Entire Agreement",0,1,"L"); 
    $pdf->SetFont('Arial', '', 10); 
    $pdf->Cell(200,5,"    * This document consitutes the entire agreement between Saddlebrooke Golf Cart Rentals, LLC and the Renter, ",0,1,"L");  
    $pdf->Cell(200,5,"      superceding prior verbal or written understandings.",0,1,"L");  
    
    $pdf->SetFont('Arial', 'BU', 12);
    $pdf->Cell(50,5,"Signatures",0,1,"L"); 
       
    $pdf->SetFont('Arial', '', 10); 
    $pdf->Cell(200,8,"Saddlebrooke Golf Cart Rentals, LLC Representative ________________________________ Date: _________________",0,1,"L");  
    
  
    $pdf->Cell(200,8,"Renter Signature _______________________________________  Date: ___________________________ ",0,1,"L");  

$pdf->Output("I", "../attachments/BlankRentalContract.PDF");
    

//    $redirect = "Location: ".$_SESSION['homeurl'];
//    header($redirect); 
//    exit;