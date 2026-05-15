<?php
include_once("../modelos/venta.modelo.php");
include_once("../modelos/ventaCliente.modelo.php");
include_once("../modelos/ventaProducto.modelo.php");
include_once("../modelos/compraProducto.modelo.php");
include_once("../modelos/cuotaVenta.modelo.php");
include_once("../modelos/proforma.modelo.php");

if (isset($_POST["btnguardarventa"])) {
	ctrlguardarProforma();
}
if (isset($_POST["btnelimproforma"])) {
	ctrlElimProforma();
}
// if (isset($_POST["btnelimMarca"])) 
// {
// 	ctrlDarBajaMarca();
// }


function ctrlguardarProforma()
{
	#verificamos si la venta es facturada
	if ($_POST["checkfact"] == "true") {
		$sw_facura = "si";
	} else {
		if ($_POST["checkfact"] == "null") {
			$sw_facura = "no";
		}
	}

	ini_set('date.timezone', 'America/La_Paz');
	$fecha = date("Y-m-d");
	$hora = date("H:i");
	$fechaHora = $fecha . ' ' . $hora;

	$esCancelado = 0;
	if ($_POST["switchCredit"] == 1) {
		$esCancelado = 0;
	} else {
		$esCancelado = 1;
	}

	$objventa = new Proforma();
	$objventa->set_fechaproforma($_POST['fechaVenta']);
	$objventa->set_fehcaValidoHasta($_POST['fechaValidoHasta']);
	$objventa->set_montoProforma($_POST['montoventatotal']);
	$objventa->set_idCliente($_POST['slectcli']);
	$objventa->set_idempleado($_POST['texttipouser']);/*QUE TIPO DE USUARIO HIZO LA VENTA*/
	$objventa->set_estadoProforma('Activo');
	$objventa->set_usuarioBaja(0);
	$objventa->set_fechBaja('');
    $objventa->set_fechaRegistro($fechaHora);
	$objventa->set_montoDolar($_POST['montoTotalUsd']);
	if ($objventa->guardarProforma()) {
		/*preguntamos si hay cliente seleccionado*/
		$resultultventa = $objventa->mostrarUltimaProforma();
		$filult = mysqli_fetch_object($resultultventa);
	
		echo $filult->ultProforma;/*devuelve el codigo de la venta para registrar el detalle*/
	} else {
		echo 0;
	}
}



/*DAR BAJA UNA VENTA*/
function ctrlElimProforma()
{

		/*damos de baja la venta*/
		ini_set('date.timezone', 'America/La_Paz');
		$fecha = date("Y-m-d");
		$hora = date("H:i");
		$fechaHora = $fecha . ' ' . $hora;
		$objventa = new Proforma();
		$objventa->set_usuarioBaja($_POST['idusuario_1']);
		$objventa->set_fechBaja($fechaHora);
		if ($objventa->darBajaProforma($_POST['idproforma'])) {
			/*obtenemos la cantidad de items de una venta*/
			echo 1;
			
		}/*fin del if que da de baja una venta*/ else {
			echo 9;/*no se pudo dar de baja una venta*/
		}
	
} //fin de la funcion 


function guardarCuotaVenta($idVenta)
{
	ini_set('date.timezone', 'America/La_Paz');
	$fecha = date("Y-m-d");
	$hora = date("H:i");
	$fechaHora = $fecha . ' ' . $hora;
	$objcuota = new CuotaVenta();
	$objcuota->set_fechaCuota($fechaHora);
	$objcuota->set_montoCuota($_POST["cuotaVenta"]);
	$objcuota->set_idVenta($idVenta);
	$objcuota->set_idAdmin($_POST["textiduser"]);
	$objcuota->set_estadoCoutaVenta("Activo");
	$objcuota->set_tipoReg($_POST["texttipouser"]);
	//$objcuota->set_usuarioBaja();
	//$objcuota->set_fechaBaja();
	$objcuota->guardarCuotaVenta();
}
