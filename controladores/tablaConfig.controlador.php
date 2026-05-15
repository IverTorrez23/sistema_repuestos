<?php
include_once("../modelos/tablaConfig.modelo.php");


if (isset($_POST["btneditConfig"])) 
{

	ctrlActuslizarConfig();

}

	function ctrlActuslizarConfig()
	{
		$obj=new TablaConfig();
		$obj->set_cambioDolar($_POST["editCambio"]);
		$obj->set_telefono("");
	    $obj->set_Correo("");
		
		if ($obj->actualizarSucursal($_POST["idconfig"])) 
			{
				echo 1;
			}else
			{
				echo 0;
			}	
	}

?>