<?php

	# Incluyendo librerias necesarias #
	require "./code128.php";

	$pdf = new PDF_Code128('P','mm','Letter');
	$pdf->SetMargins(17,17,17);
	$pdf->AddPage();

	# Logo de la empresa formato png #
	$pdf->Image('./img/Logo Dual.png',165,12,35,35,'PNG');

	# Encabezado y datos de la empresa #
	$pdf->SetFont('Arial','B',16);
	$pdf->SetTextColor(0,250,0);
	$pdf->Cell(150,10,utf8_decode(strtoupper("Modelo Dual")),0,0,'L');

	$pdf->Ln(9);
	require 'cn.php';
	$consulta = "SELECT * fROM reportes ";
	$resultado = $mysqli->query($consulta);
while($row = $resultado->fetch_assoc()){
	$pdf->SetFont('Arial','',10);
	$pdf->SetTextColor(39,39,51);
	$pdf->Cell(35,9,utf8_decode("Instructor empresarial:"),0,0,'L');
	$pdf->Cell(10,9,utf8_decode($row['empresa']),0,0,'L');


	$pdf->Ln(5);

	$pdf->Cell(33,9,utf8_decode("Docente académico:"),0,0,'L');
	$pdf->Cell(10,9,utf8_decode($row['docente']),0,0,'L');


	$pdf->Ln(5);

	$pdf->Cell(25,9,utf8_decode("Fecha Inicio: "),0,0,'L');
	$pdf->Cell(10,9,utf8_decode($row['f_Inicio']),0,0,'L');

	
	$pdf->Ln(5);

	$pdf->Cell(20,9,utf8_decode("Fecha Fin: "),0,0,'L');
	$pdf->Cell(10,9,utf8_decode($row['f_Fin']),0,0,'L');


	$pdf->Ln(10);

	$pdf->SetFont('Arial','B',10);
	$pdf->SetTextColor(39,39,51);
	$pdf->Cell(35,7,utf8_decode(strtoupper("No. Reporte: ")),0,0,'C');
	$pdf->Cell(55,7,$row['idReporte'],0,0,'L');

	$pdf->Ln(4);

	$pdf->Ln(10);

	$pdf->SetFont('Arial','',10);
	$pdf->SetTextColor(39,39,51);
	$pdf->Cell(17,7,utf8_decode("Matricula:"),0,0);
	$pdf->SetTextColor(97,97,97);
	$pdf->Cell(30,7,$row['matricula'],0,0,'L');

	$pdf->SetTextColor(39,39,51);
	$pdf->Cell(15,7,utf8_decode("Apellidos: "),0,0,'L');
	$pdf->SetTextColor(97,97,97);
	$pdf->Cell(25,7,utf8_decode($row['apellidos']),0,0,'L');

	$pdf->SetTextColor(39,39,51);
	$pdf->Cell(15,7,utf8_decode("Nombre: "),0,0,'L');
	$pdf->SetTextColor(97,97,97);
	$pdf->Cell(15,7,utf8_decode($row['nombre']),0,0,'L');


	$pdf->Ln(5);

	$pdf->SetTextColor(39,39,51);
	$pdf->Cell(22,7,utf8_decode("Especialidad:"),0,0,'C');

	$pdf->Cell(55,7,utf8_decode($row['carrera']),0,0,'L');

	$pdf->SetTextColor(97,97,97);

	##
	$pdf->SetTextColor(39,39,51);

	$pdf->Ln(7);

	$pdf->SetTextColor(39,39,51);
	$pdf->Cell(25,7,utf8_decode("Grado y grupo:"),0,0);
	$pdf->Cell(55,7,$row['grado_y_grupo'],0,0,'L');
	$pdf->SetTextColor(97,97,97);
	##

	$pdf->Ln(9);



	
	

	# Tabla de dia lunes #
	$pdf->SetFont('Arial','',12);
	$pdf->SetFillColor(76, 254, 3);
	$pdf->SetDrawColor(76, 254, 3);
	$pdf->SetTextColor(255,255,255);
	$pdf->Cell(181,8,utf8_decode("Lunes"),1,0,'C',true);

	$pdf->Ln(8);
	$pdf->SetTextColor(39,39,51);
	/*----------  Detalles de la tabla  ----------*/
	$pdf->Ln(7);
	$pdf->SetFillColor(76, 254, 3);
	$pdf->SetDrawColor(76, 254, 3);
	$pdf->SetTextColor(255,255,255);
	$pdf->Cell(181,30,$row['resumen_L'],1,1,'L',true);
	
	$pdf->Ln(20);

	# Tabla de dia martes #
	$pdf->SetFont('Arial','',12);
	$pdf->SetFillColor(84, 227, 26 );
	$pdf->SetDrawColor(84, 227, 26 );
	$pdf->SetTextColor(255,255,255);
	$pdf->Cell(181,8,utf8_decode("Martes"),1,0,'C',true);
	$pdf->Ln(8);
	$pdf->SetTextColor(39,39,51);
	/*----------  Detalles de la tabla  ----------*/
	$pdf->Ln(7);

	$pdf->SetFont('Arial','',12);
	$pdf->SetFillColor(84, 227, 26 );
	$pdf->SetDrawColor(84, 227, 26 );
	$pdf->SetTextColor(255,255,255);
	$pdf->Cell(181,30,$row['resumen_M'],1,1,'L',true);

	$pdf->Ln(20);

	# Tabla de dia miercoles #
	$pdf->SetFont('Arial','',12);
	$pdf->SetFillColor(90, 213, 41 );
	$pdf->SetDrawColor(90, 213, 41 );
	$pdf->SetTextColor(255,255,255);
	$pdf->Cell(181,8,utf8_decode("Miercoles"),1,0,'C',true);
	$pdf->Ln(8);
	$pdf->SetTextColor(39,39,51);
	/*----------  Detalles de la tabla  ----------*/
	$pdf->Ln(7);

	$pdf->SetFont('Arial', '', 12);
$pdf->SetFillColor(83, 184, 43);
$pdf->SetDrawColor(83, 184, 43);
$pdf->SetTextColor(255, 255, 255);

$texto = $row['resumen_Mi'];

// Dividir el texto en párrafos
$parrafos = explode("\n", $texto);

// Imprimir cada párrafo en una celda separada
foreach ($parrafos as $parrafo) {
  $pdf->MultiCell(181, 10, $parrafo, 1, 'L', true);
}

$pdf->Ln(20);

	/* $pdf->SetFont('Arial','',12);
	$pdf->SetFillColor(90, 213, 41 );
	$pdf->SetDrawColor(90, 213, 41 );
	$pdf->SetTextColor(255,255,255);
	$pdf->Cell(181,30,$row['Miercoles'],1,1,'L',true);

	$pdf->Ln(20); */

	# Tabla de dia jueves #
	$pdf->SetFont('Arial','',12);
	$pdf->SetFillColor(83, 184, 43);
	$pdf->SetDrawColor(83, 184, 43 );
	$pdf->SetTextColor(255,255,255);
	$pdf->Cell(181,8,utf8_decode("Jueves"),1,0,'C',true);

	$pdf->Ln(8);
	$pdf->SetTextColor(39,39,51);
	/*----------  Detalles de la tabla  ----------*/
	$pdf->Ln(7);

	$pdf->SetFont('Arial','',12);
	$pdf->SetFillColor(83, 184, 43);
	$pdf->SetDrawColor(83, 184, 43);
	$pdf->SetTextColor(255,255,255);
	$pdf->Cell(181,30,$row['resumen_J'],1,1,'L',true);

	$pdf->Ln(20);

	# Tabla de dia viernes #
	$pdf->SetFont('Arial','',12);
	$pdf->SetFillColor(74, 156, 40);
	$pdf->SetDrawColor(74, 156, 40);
	$pdf->SetTextColor(255,255,255);
	$pdf->Cell(181,8,utf8_decode("Viernes"),1,0,'C',true);
	$pdf->Ln(8);
	$pdf->SetTextColor(39,39,51);
	/*----------  Detalles de la tabla  ----------*/
	$pdf->Ln(7);

	$pdf->SetFont('Arial', '', 12);
$pdf->SetFillColor(83, 184, 43);
$pdf->SetDrawColor(83, 184, 43);
$pdf->SetTextColor(255, 255, 255);

$texto = $row['resumen_V'];

// Dividir el texto en párrafos
$parrafos = explode("\n", $texto);

// Imprimir cada párrafo en una celda separada
foreach ($parrafos as $parrafo) {
  $pdf->MultiCell(181, 10, $parrafo, 1, 'L', true);
}

$pdf->Ln(20);

	/*
	$pdf->SetFont('Arial','',12);
	$pdf->SetFillColor(74, 156, 40);
	$pdf->SetDrawColor(74, 156, 40);
	$pdf->SetTextColor(255,255,255);
	$pdf->Cell(181,30,$row['Viernes'],1,1,'L',true);

	$pdf->Ln(20);
*/
}	
/*
	# Tabla de las evidencia #
	$pdf->SetFont('Arial','',12);
	$pdf->SetFillColor(91, 167, 31 );
	$pdf->SetDrawColor(91, 167, 31 );
	$pdf->SetTextColor(255,255,255);
	$pdf->Cell(181,8,utf8_decode("Evidencias"),1,0,'C',true);
	$pdf->Ln(8);
	*/
	/*----------  Detalles de la tabla  ----------*/
	/*
	$pdf->SetFont('Arial','',12);
	$pdf->SetFillColor(255,255,255);
	$pdf->SetDrawColor(91, 167, 31 );
	$pdf->SetTextColor(39,39,51);
	$pdf->Cell(181,90,utf8_decode("Imagenes y capturas que se agregaran en el reporte "),1,1,'C',true);

	$pdf->Ln(20);

	$pdf->SetFont('Arial','',12);
	$pdf->SetFillColor(91, 167, 31 );
	$pdf->SetDrawColor(91, 167, 31 );
	$pdf->SetTextColor(255,255,255);
	$pdf->Cell(181,8,utf8_decode("Resultados"),1,0,'C',true);
	$pdf->Ln(8);
	*/
	/*----------  Detalles de la tabla  ----------*/
	/*
	$pdf->SetFont('Arial','',12);
	$pdf->SetFillColor(255,255,255);
	$pdf->SetDrawColor(91, 167, 31 );
	$pdf->SetTextColor(39,39,51);
	$pdf->Cell(181,160,utf8_decode("Esta Informacion solo se mostrara una vez evaluando el asesor y el docente"),1,1,'C',true);
*/
	/*----------  Fin Detalles de la tabla  ----------*/

	# Nombre del archivo PDF #
	$pdf->Output("I","Reporte Semanal.pdf",true);