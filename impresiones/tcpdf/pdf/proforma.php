<?php
error_reporting(E_ERROR);
session_start();
$idproforma = $_GET["codproforma"];

require_once('tcpdf_include.php');

include_once('../../../modelos/proforma.modelo.php');
class PDF extends TCPDF
{
  //Cabecera de página
  function Header()
  {
     $this->Image('images/logo-sinbordes.jpeg',5,5, 63, 43, '', '', '', false, 300, '', false, false, 0, false,false,false);
     $this->SetFont('','B',12);
     //$this->Cell(30,10,'Title',1,0,'C');
  }

  function Footer()
  {
    $this->SetY(-30);

    $this->SetFont('', 'I', 10);
    $this->Cell(0, 0, 'Recibí Conforme: ', 0, 1, 'L');
    $this->Cell(0, 0, 'Fecha:         /           / ', 0, 1, 'L');
    $this->Cell(0, 0, 'C.I.:  ', 0, 1, 'L');
    $this->Cell(0, 0, 'Telf.:  ', 0, 1, 'L');
    $this->Cell(0, 0, 'Observaciones.:  ', 0, 1, 'L');
    // $this->Image('images/footer3.png',120,200,'', 10, '', '', '', false, 300, '', false, false, 0, false,false,false);
    //$this->Cell(0, 10, 'GRACIAS POR SU PREFERENCIA ', 0, 0, 'L');
  }
}

$pdf = new PDF('H', 'mm', 'A4', true, 'UTF-8', false);/*PARA HOJA TAMAÑO LEGAL SE PONE LEGAL EN MAYUSCULA*/


$pdf->startPageGroup();
$pdf->AddPage();
$pdf->SetFont('', '', 10);
#Establecemos los márgenes izquierda, arriba y derecha:
$pdf->SetMargins(3, 30, 2.5);
#Establecemos el margen inferior:
$pdf->SetAutoPageBreak(true, 20);



$pdf->SetFont('', 'B');
$pdf->Cell(0, 0, '                                                                                 SERVICIOS DE REPARACION DE MAQUINARIA AGRICOLA', 0, 6, 'L', 0, '', 10);
$pdf->Cell(0, 0, '                                                                                 VENTA DE REPUESTOS E IMPLEMENTOS AGRICOLAS', 0, 6, 'L', 0, '', 10);
$pdf->Cell(0, 0, '                                                                                 MANTENIMIENTO PARA MAQUINARIA AGRICOLA', 0, 6, 'L', 0, '', 10);
//$pdf->SetFont('', '');
/*===============================================================
TAMAÑO TOTAL DE LA HOJA OFICIO ECHADA(ORIZONTAL)=905px DISPONIBLE PARA OCUPAR CON DATOS, RESPETANDO LOSMARGENES ESTABLECIDOS POR CODIGO EN LA FUNCION ->SetMargins(34, 30 ,2.5)
/*===============================================================*/

$obj2 = new Proforma();
$resultado2 = $obj2->mostrarDatosDeProforma($idproforma);
$fila1 = mysqli_fetch_object($resultado2);
if ($fila1->cliente == NULL) {
  $cliente = "Sin cliente";
  $numeroCiente="";
  $direccionCliente="";
  $correoCliente="";
  $ciNit="";
} else {
  $cliente = $fila1->cliente;
  $numeroCiente=$fila1->telefono_cliente;
  $direccionCliente=$fila1->direccion;
  $correoCliente=$fila1->correo;
  $ciNit=$fila1->ci_nit;
}

$tipoVenta = '';

$fecha_proforma = $fila1->fecha_proforma;
$fecha_validoHasta = $fila1->fecha_valido_hasta;
$vendedor = '';
$fechaComoEntero = strtotime($fecha_proforma);
$soloFecha = date("Y-m-d", strtotime($fecha_proforma));
$soloFechaHasta = date("Y-m-d", strtotime($fecha_validoHasta));
$formatoNumeroNota = "Nº " . str_pad($idproforma, 6, "0", STR_PAD_LEFT);
$pdf->Ln(0);
$pdf->Cell(0, 0, '                                                                                       PROFORMA', 0, 6, 'C', 0, '', 10);
$pdf->SetTextColor(255, 0, 0);
$pdf->Cell(0, 0, '                                                                                       ' . $formatoNumeroNota, 0, 6, 'C', 0, '', 10);
$pdf->SetTextColor(0, 0, 0);
$pdf->Ln(1);
// $pdf->Cell(0, 0, 'TEST CELL STRETCH: force scaling', 1, 1, 'R', 0, '', 2);   
$pdf->SetFont('', '', 8);
$pdf->Cell(0, 0, '                                                                                 Telefonos: (+591) 77315624', 0, 6, 'L', 0, '', 10);
$pdf->Cell(0, 0, '                                                                                 Correo: mecanizada1982@gmail.com', 0, 6, 'L', 0, '', 10);
$pdf->Cell(0, 0, '                                                                                 Montero - Bolivia', 0, 6, 'L', 0, '', 10);


$pdf->Ln(7);

$pdf->SetFont('', 'B', 12);

#Establecemos el margen inferior:
$pdf->Cell(65, 0, 'PROFORMA', 1, 0, 'C');
$pdf->Cell(20.5, 0, '', 1, 1, 'R'); 
$pdf->SetFont('', '', 8); 
$bloqueInfoEmpresa = <<<EOF
<table   border="0.1px">
  <thead>
   <tr >
      <th style="text-align:center; width: 10%; font-weight: bold;">Fecha:</th>
      <th style="text-align:center; width: 40%;">$soloFecha</th>
      <th style="text-align:center; width: 10%; font-weight: bold;">Valido Hasta:</th>
      <th style="text-align:center; width: 40%;">$soloFechaHasta</th>                             
    </tr>
    <tr >
      <th style="text-align:center; width: 100%; font-weight: bold;" >DATOS DEL CLIENTE </th>
                                 
    </tr>
<tr >
      <th style="text-align:center; width: 10%; font-weight: bold;">Nombre:</th>
      <th style="text-align:center; width: 40%;">$cliente</th>
      <th style="text-align:center; width: 10%; font-weight: bold;">Dirección:</th>
      <th style="text-align:center; width: 40%;">$direccionCliente</th>                             
    </tr>
    <tr >
      <th style="text-align:center; width: 10%; font-weight: bold;">Telefono:</th>
      <th style="text-align:center; width: 23%;">$numeroCiente</th>
      <th style="text-align:center; width: 10%; font-weight: bold;">NIT/CI:</th>
      <th style="text-align:center; width: 23%;">$ciNit</th> 
      <th style="text-align:center; width: 10%; font-weight: bold;">Correo:</th>
      <th style="text-align:center; width: 24%;">$correoCliente</th>                            
    </tr>
  </thead>
</table>
EOF;
$pdf->writeHTML($bloqueInfoEmpresa, false, false, false, false, '');


$pdf->Ln(1);

$anio = date("Y", $fechaComoEntero);
$mes = date("m", $fechaComoEntero);
$dia = date("d", $fechaComoEntero);

$pdf->Ln(2);
$pdf->Ln(2);
// --- INICIO MARCA DE AGUA ---
// Guardamos el estado actual del PDF
$pdf->StartTransform();

// Establecemos la transparencia (0.1 es muy suave, 1.0 es sólido)
$pdf->SetAlpha(0.1); 

// Insertamos la imagen. 
// Ajusta los valores: 50 (X), 100 (Y), 100 (Ancho), 100 (Alto) según tu necesidad
$pdf->Image('images/logo-marca-agua.png', 30, 75, 180, 150, '', '', '', false, 300, '', false, false, 0);

// Restauramos la opacidad a 1 para que el texto se vea normal
$pdf->SetAlpha(1);
$pdf->StopTransform();
// --- FIN MARCA DE AGUA ---
$pdf->SetFont('', 'B',10);

$pdf->Cell(0, 0, 'DETALLE ', 0, 1, 'C');
$pdf->SetFont('', '',8);
$bloqueCabeceraDetalle = <<<EOF

<table border="0.1px">
  <thead>
     <tr id="fila1" style="background-color:#e8e8e8;">
                  <th style="text-align:center;width: 5%; ">N°</th>
                  <th style="text-align:center;width: 10%; ">Código</th>
                  <th style="text-align:center;width: 32%; ">Descripción</th>
                  <th style="text-align:center;width: 10%; ">Cantidad</th>
                  <th style="text-align:center;width: 10%; ">P. Unit.</th>
                  <th style="text-align:center;width: 10%; ">Desc. %</th>
                  <th style="text-align:center;width: 10%; ">P.U. c/Desc.</th>
                  <th style="text-align:center;width: 13%; ">Total</th>              
    </tr>

  </thead>
</table>
EOF;
$pdf->writeHTML($bloqueCabeceraDetalle, false, false, false, false, '');


$contador = 1;
$totalVenta = 0;
$totalProformaUsd=0;
$obj = new Proforma();
$resultado = $obj->nota_proforma($idproforma);
while ($fila = mysqli_fetch_object($resultado)) {
  $totalVenta = $fila->monto_proforma;
  $totalProformaUsd = $fila->monto_dolar;
  $bloqueDatosDetalle = <<<EOF
                                  <table border="0.1px" cellpadding="1">
                                  <thead>
                                  <tr style="page-break-inside: avoid; " nobr="true">
                                  <th style="text-align:center; width: 5%;">$contador</th>
                                  <th style="text-align:right; width: 10%;">$fila->codigo_producto</th>
                                     <th style="text-align:left; width: 32%;">$fila->nombre_producto - $fila->descripcion</th>
                                     
                                     <th style="text-align:right; width: 10%;">$fila->cantidad_prod</th>
                                     <th style="text-align:right; width: 10%;">$fila->precio_venta_escogido</th>
                                     <th style="text-align:right; width: 10%;">$fila->porcentaje_descuento</th>
                                     <th style="text-align:right; width: 10%;">$fila->precio_con_descuento</th>
                                     <th style="text-align:right;width: 13%; ">$fila->subtotal_proforma</th>                                
                                  </tr>
                                  </thead>
                                  </table>
                                  EOF;

  $pdf->writeHTML($bloqueDatosDetalle, false, false, false, false, '');
  $pdf->SetMargins(34, 30, 2.5);


  $contador++;
}

// $bloqueTotal = <<<EOF
// <table border="0.1px" cellpadding="1" >
// <tr style="page-break-inside: avoid;" nobr="true">
//    <td style="text-align:center; width:77%;">TOTAL</td>
//    <td style="text-align:center; width:10%;">Bs</td>
//    <td style="text-align:right; width:13%;">$totalVenta</td>

// </tr>

// </table>
// EOF;

//$pdf->writeHTML($bloqueTotal, false, false, false, false, '');
$pdf->Ln(0);

//$pdf->SetX(181.1); // 170mm de inicio + 30mm de celda = 200mm total

//$pdf->Cell(26.5, 0, 'PROFORMA', 1, 1, 'R');


$anchoTotal = 47; // 30 de la primera celda + 30 de la segunda

// 1. Movemos el cursor a la derecha (Ancho de página - margen derecho - ancho de las dos celdas)
$pdf->SetX($pdf->getPageWidth() - $pdf->getMargins()['right'] - $anchoTotal);

// 2. Primera celda: usamos '0' para que la siguiente aparezca al lado
$pdf->Cell(20.5, 0, 'Total Bs', 1, 0, 'R'); 

// 3. Segunda celda: usamos '1' para que, después de esta, el cursor sí baje a la siguiente línea
$pdf->Cell(26.5, 0, $totalVenta, 1, 1, 'R');
$pdf->Ln(0);
$anchoTotal = 47; // 30 de la primera celda + 30 de la segunda

// 1. Movemos el cursor a la derecha (Ancho de página - margen derecho - ancho de las dos celdas)
$pdf->SetX($pdf->getPageWidth() - $pdf->getMargins()['right'] - $anchoTotal);

// 2. Primera celda: usamos '0' para que la siguiente aparezca al lado
$pdf->Cell(20.5, 0, 'Total $us', 1, 0, 'R'); 

// 3. Segunda celda: usamos '1' para que, después de esta, el cursor sí baje a la siguiente línea
$pdf->Cell(26.5, 0, $totalProformaUsd, 1, 1, 'R');
/*****************LISTADO DE CUOTAS******************** */

$pdf->SetMargins(3, 30, 2.5);
$pdf->Ln(5);

$pdf->Ln(20); // Espacio para que firmen

$nameFile = 'proforma.pdf';
ob_end_clean(); //LIMPIA ESPACIOS EN BLANCO PARA NO GENERAR ERROREA
$pdf->Output($nameFile);
