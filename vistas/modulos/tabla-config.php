<?php
include_once("modelos/marca.modelo.php");
include_once("modelos/tablaConfig.modelo.php");
if ($_SESSION["tipo_user"]!="admin")
{
  echo '<script>
        window.location="inicio";
      </script>';
}
?>
<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Administrar Datos de configuracion
        <small>Panel de control</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Inicio</a></li>
        <!-- <li><a href="#">Examples</a></li> -->
        <li class="active">Administrar Marcas</li>
      </ol>
    </section>


    <!-- Main content -->
    <section class="content">

         <!-- Default box -->
      <div class="box">
        <div class="box-header with-border">
          
        </div>

        <div class="box-body">
          <table class="table table-bordered table-striped tablas">
             <thead>
                <tr>
                  <th style="width: 10px;">#</th>
                  <th>Cambio Dolar</th>
                  
                  <th>Acciones</th>
                  

                </tr>
             </thead>

             <tbody>
               <?php
                $contador=1;
                $objmar=new TablaConfig();
                $resultado=$objmar->listDatosConfig();
                while ($fila=mysqli_fetch_object($resultado)) 
                {
                  $datosMarca=$fila->id_tabla_config."||".
                                     $fila->cambio_dolar."||".
                                     $fila->telefono;
                  
              ?>
               <tr>
                 <td><?php echo $contador; ?></td>
                 <td><?php echo $fila->cambio_dolar; ?></td>
                 
                 
                 <td>
                   <div class="btn-group">
                      <button class="btn btn-warning" data-toggle="modal" data-target="#modalEditMarca" onclick="CargarinfoMarcaEnModal('<?php echo $datosMarca ?>')"><i class="fa fa-pencil"></i></button>
                   </div>
                 </td>
               </tr>
               <?php
               $contador++;
                }
               ?>
             </tbody>
          </table>
        </div>

        <!-- /.box-body -->
        <div class="box-footer">
          Footer
        </div>
        <!-- /.box-footer-->
      </div>
      <!-- /.box -->

    </section>
    <!-- /.content -->


    
  </div>
  <!-- /.content-wrapper -->

   <!--MODAL PARA AGREGAR CATEGORIA -->
   <!-- Modal -->

 <!-- Modal para editar categoria-->
<div id="modalEditMarca" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">

      
      <div class="modal-header" style="background: #f39c12; color:white;">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Actualizar Datos</h4>
      </div>
      <div class="modal-body">
         <div class="box-body">

            <div class="form-group">
              <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-user"></i></span>
                  <input type="hidden" name="idconfig" id="idconfig" placeholder="id config">
                 <input type="text" class="form-control input-lg" name="editCambio" id="editCambio" placeholder="Ingresar tipo de cambio" required="" style="text-transform:uppercase;"  onkeyup="javascript:this.value=this.value.toUpperCase();">
              </div>  
            </div>


         </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Salir</button>

        <button type="submit" class="btn btn-primary" name="btneditConfig" id="btneditConfig">Actualizar</button>
      </div>
     
    </div>

  </div>
</div>

        <!-- /.modal -->


        <!-- /.modal --> 


<script type="text/javascript">

/*========================CARGAMOS LOS DATOS PARA ACTUALIZAR=========================*/
function CargarinfoMarcaEnModal(datosMarca) 
  {    
    f=datosMarca.split('||');
    $('#idconfig').val(f[0]);
     $('#editCambio').val(f[1]);       
          // $('#textidalim').text(f[0]);
  }


/*FUNCION QUE ACTUALIZA LA CATEGORIA*/
   $(document).ready(function() { 
   $("#btneditConfig").on('click', function() {
  
   var formDataEditMarca = new FormData(); 
   var idconfig=$('#idconfig').val();
   var editCambio=$('#editCambio').val();
   var btneditConfig=$('#btneditConfig').val();
   
   
  
   if ( (editCambio=='') ) 
   {
     setTimeout(function(){  }, 2000); swal('ATENCION','Deve de completar todos los campos','warning'); 
     
     
   }
   else
   {
     /*cargamos las nueva variables a a los parametros que se enviara al archivo php que registra*/
     formDataEditMarca.append('idconfig',idconfig);
     formDataEditMarca.append('editCambio',editCambio);
     formDataEditMarca.append('btneditConfig',btneditConfig);
     
     
      $.ajax({ url: 'controladores/tablaConfig.controlador.php', 
               type: 'post', 
               data: formDataEditMarca, 
               contentType: false, 
               processData: false, 
               success: function(response) { 
                console.info(response);
                //    var posOk=response[1];
                //    var posIdpregunta=response[4];
                //    console.info(posIdpregunta);
                  if (response==1) 
                  {
                    
                    setTimeout(function(){ location.href='tabla-config'; }, 2000); swal('EXELENTE','','success'); 
                     
                  }
                  else
                  {
                    setTimeout(function(){  }, 2000); swal('ERROR','Intente nuevamente','error');
                                       
                  } 
                }
            }); 

      }/*FIN DEL ELSE QUE SE EJECTUTA AL CONFIRMAR QUE TODOS LOS CAMPOS FUERON LLENADOS*/
        return false;


    }); 
  });


/*========================CARGAMOS LOS DATOS PARA ELIMINAR=========================*/
function CargarinfoMarcaEnModalElim(datosMarca) 
  {    
    f=datosMarca.split('||');
    $('#idMarcaelim').val(f[0]);
    // $('#editNombre').val(f[1]);       
          // $('#textidalim').text(f[0]);
  }


/*FUNCION QUE ELIMINA LA CATEGORIA*/
   $(document).ready(function() { 
   $("#btnelimMarca").on('click', function() {
  
   var formDataElimMarca = new FormData(); 
   var idMarcaelim=$('#idMarcaelim').val();
   var btnelimMarca=$('#btnelimMarca').val();
   
   
  
   if ( (idMarcaelim=='') ) 
   {
     setTimeout(function(){  }, 2000); swal('ATENCION','Deve de completar todos los campos','warning'); 
     
     
   }
   else
   {
     /*cargamos las nueva variables a a los parametros que se enviara al archivo php que registra*/
     formDataElimMarca.append('idMarcaelim',idMarcaelim);
     formDataElimMarca.append('btnelimMarca',btnelimMarca);
     
     
      $.ajax({ url: 'controladores/marca.controlador.php', 
               type: 'post', 
               data: formDataElimMarca, 
               contentType: false, 
               processData: false, 
               success: function(response) { 
                console.info(response);
                //    var posOk=response[1];
                //    var posIdpregunta=response[4];
                //    console.info(posIdpregunta);
                  if (response==1) 
                  {
                    
                    setTimeout(function(){ location.href='marcas'; }, 2000); swal('EXELENTE','','success'); 
                     
                  }
                  else
                  {
                    setTimeout(function(){  }, 2000); swal('ERROR','Intente nuevamente','error');
                                       
                  } 
                }
            }); 

      }/*FIN DEL ELSE QUE SE EJECTUTA AL CONFIRMAR QUE TODOS LOS CAMPOS FUERON LLENADOS*/
        return false;


    }); 
  });

</script>
