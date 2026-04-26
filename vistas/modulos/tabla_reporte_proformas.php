<?php
session_start();
$fechaIni = $_GET['fini'] . ' 00:00:00';
$fechaFin = $_GET['ffin'] . ' 23:59:00';
$idalmacen = $_GET['idalmacen'];

// echo $fechaFin;
$_SESSION["frchaini"] = $fechaIni;
$_SESSION["fechafin"] = $fechaFin;
$_SESSION["idalmacen"] = $idalmacen;
include_once("../../modelos/empleado.modelo.php");
include_once("../../modelos/almacen.modelo.php");
include_once("../../modelos/venta.modelo.php");
include_once("../../modelos/cuotaVenta.modelo.php");
include_once("../../modelos/proforma.modelo.php");

if ($idalmacen == 0) {
  $nombreVendedor = 'Todos';
} else {

  $objemep = new Almacen();
  $resultEmp = $objemep->mostarUnAlmacen($idalmacen);
  $filaemp = mysqli_fetch_object($resultEmp);
  $nombreEmp = $filaemp->nombre_almacen;
  $nombreVendedor = $nombreEmp;
}
?>
<!-- <label>Almacen seleccionado: <?php echo $nombreVendedor; ?> </label> -->
<table class="table table-bordered table-striped ">
  <thead>
    <tr>

      <th>Cod proforma</th>
      <th>Fecha</th>
      <th>Valido Hasta</th>
      <th>Cliente</th>
      <th>Monto Proforma</th>

      <!-- <th>Saldo</th> -->
      <th>Borrar</th>
    </tr>
  </thead>

  <tbody>
    <?php

    $contador = 1;
    $ganacia = 0;
    $sub_costo = 0;
    $GananciasTotales = 0;
    $totalMontoVentas = 0;
    $alertaColorfila = '';
    $colorTexto = '';
    $sumatodasVentas = 0;
    $montoaunenInversion = 0;
    $sumaMontoaunenInversion = 0;
    $saldoPorCancelar =0;
    $sumaCuotaVenta=0;
    $obj = new Proforma();
  
    $resultado = $obj->ReporteProformasActivas($fechaIni, $fechaFin);
    
    while ($fila = mysqli_fetch_object($resultado)) {
 
    ?>
      <tr>

        <td><a target="_blank" href="impresiones/tcpdf/pdf/proforma.php?codproforma=<?php echo $fila->idproforma; ?>"> <?php echo $fila->idproforma; ?></a></td>
        <td><?php echo $fila->fecha_proforma; ?></td>
        <td><?php echo $fila->fecha_valido_hasta; ?></td>
        

        <td><?php echo $fila->cliente; ?></td>
        <td><?php echo $fila->monto_proforma; ?></td>

        <td>
          <div class="btn-group">
            <button class="btn btn-danger" data-toggle="modal" data-target="#modalElimVenta" onclick="CargarinfoProformaElim('<?php echo $fila->idproforma; ?>')"><i class="fa fa-times"></i></button>
          </div>
        </td>


      </tr>
    <?php
      // $contador++; SUMA DE TOTALES
      //  $totalMontoVentas=$totalMontoVentas+$fila->subtotal_venta;
      // $GananciasTotales=$GananciasTotales+$ganacia;
      $sumatodasVentas = $sumatodasVentas + $fila->monto_proforma;
      
    }
    ?>
  </tbody>
  <tfoot>
    <tr>
      <td colspan="4" style="text-align: center;"><b>Totales</b> </td>
      <td><b><?php echo number_format((float)$sumatodasVentas, 2, '.', ''); ?></b></td>
    </tr>
  </tfoot>
</table>

<script type="text/javascript">
  /*========================CARGAMOS LOS DATOS PARA ELIMINAR=========================*/
  function CargarinfoProformaElim(idProforma) {
    $('#idproforma').val(idProforma);
    $('#labelcodigoelim').text(idProforma);

  }
</script>