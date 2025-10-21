<?php
 require('fpdf/fpdf.php');
  if (isset($_POST['imprimer'])) {
  	// code...
 
	$pdf = new FPDF('P','mm','A4');
	//Ajoute page
	$pdf-> AddPage();
	//change la couleur da toute la page
	$pdf->SetFillColor(240,255,240);
	// un grand rectangla
	$pdf->Rect(0,0,297,297,'F');
	//Logo cie(image)
	//1er ligne
	$pdf->Image("http://localhost/CIE/téléchargement.jpeg",0,0,40,40);
    $pdf->SetFont('arial' , 'B',25);
    $pdf->Cell(190,10,'FACTURE CIE',0,1,'R');
    $pdf->Ln(14);
    // $pdf->SetFillColor(60,200,100);
    //Ligne 2
    $pdf->SetFont('helvetica','B',16);
    $pdf->Cell(100,10,$_POST['nom'],0,0,'L');
    $pdf->SetFont('helvetica','B',12);
    $pdf->Cell(90,10,'DATE D EMISSION',0,1,'R');
    $pdf->Ln(1);
    // 3 ieme ligne
    $pdf->SetFont('helvetica','B',16);
    $pdf->Cell(100,10,$_POST['adresse'],0,0,);
    $pdf->SetFont('helvetica','B',12);
    $pdf->Cell(90,10,$_POST['date'],0,1,'R');
    $pdf->Ln(1);
    //4ime ligne
    $pdf->SetFont('helvetica','B',16);
    $pdf->Cell(100,10,$_POST['code'],0,0);
    $pdf->SetFont('helvetica','B',12);
    $pdf->Cell(90,10,"N'DE FACTURE",0,1,'R');
    $pdf->Ln(1);
    //5ieme ligne
    $pdf->SetFont('helvetica','B',16);
    $pdf->Cell(100,10,'',0,0);
    $pdf->SetFont('helvetica','B',12);
    $pdf->Cell(90,10,$_POST['numero'],0,1,'R');
    $pdf->Ln(4);
    // $pdf->Cell(90,10,)
    //6ieme ligne
    $pdf->SetFont('helvetica','B',16);
    $pdf->Cell(100,10,'PERIODE DE FACTURATION',1,0);
    $pdf->SetFont('helvetica','B',12);
    $pdf->Cell(90,10,'MONTANT DES SERVICE',1,1,'R');
    //7ieme ligne
    $pdf->SetFont('helvetica','B',16);
    $pdf->Cell(100,10,''.$_POST['date_debut'].'-'.$_POST['date_fin'],1,0,'C');
    $pdf->SetFont('helvetica','B',12);
    $pdf->Cell(90,10,''.$_POST['service'],1,1,'R');
    $pdf->Ln(3);
    //8ieme ligne
    $pdf->SetFont('helvetica','',16);
    $pdf->Cell(100,10,'DESCRIPTION',1,0,'L');
    $pdf->Cell(90,10,'MONTANT',1,1,'R');
    // $pdf->Ln(3);
     //9ieme ligne
    $pdf->SetFont('helvetica','',16);
    $pdf->Cell(100,10,'CONSOMATION',1,0,'L');
    $pdf->Cell(90,10,$_POST['conso'],1,1,'R');
    // $pdf->Ln(1);
     //10ieme ligne
    $pdf->SetFont('helvetica','',16);
    $pdf->Cell(100,10,'ABONNEMENT',1,0,'L');
    $pdf->Cell(90,10,$_POST['abonne'],1,1,'R');
    // $pdf->Ln(1);
    //11ieme ligne
    $pdf->SetFont('helvetica','',16);
    $pdf->Cell(100,10,'TAXES',1,0,'L');
    $pdf->Cell(90,10,$_POST['taxe'],1,1,'R');
    // $pdf->Ln(1);
     //12ieme ligne
    $pdf->SetFont('helvetica','',16);
    $pdf->Cell(100,10,'TOTAL',1,0,'L');
    $pdf->Cell(90,10,$_POST['abonne']+$_POST['taxe']+$_POST['conso'],1,1,'R');
    $pdf->Ln(1);
	$pdf->Output();

 }
?>



<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Le FPDF</title>
</head>
<body>
	<form method="POST">
			<fieldset>
				<table>
					<tr>
						<td>Entre le nom du client</td>
						<td><input type="text" name="nom"></td>
					</tr>
					<tr>
						<td>Adresse du client</td>
						<td><input type="texe" name="adresse"></td>
					</tr>
					<tr>
						<td>La date d'emission</td>
						<td><input type="date" name="date"></td>
					</tr>
					<tr>
						<td>Code client</td>
						<td><input type="texe" name="code"></td>
					</tr>
					<tr>
						<td>Numero de la facture</td>
						<td><input type="number" name="numero"></td>
					</tr>
					<tr>
						<td>Entre la periode de facturation</td>
						<td><input type="date" name="date_debut"></td>
						<td><input type="date" name="date_fin"></td>
					</tr>
					<tr>
						<td>Entre le montant des service</td>
						<td><input type="number" name="service"></td>
					</tr>
					<tr>
						<td>Entre le montant de la consomation</td>
						<td><input type="number" name="conso"></td>
					</tr>
					<tr>
						<td>Entre le montant de l'abonnement</td>
						<td><input type="number" name="abonne"></td>
					</tr>
					<tr>
						<td>Entre le montant des taxes</td>
						<td><input type="number" name="taxe"></td>
					</tr>
				</table>
			</fieldset>
      <button name="imprimer">IMPRIMER</button>
	</form>
</body>
</html>