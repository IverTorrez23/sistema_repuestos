 <?php  
include_once('conexion.php');
class TablaConfig extends Conexion{
	private $id_tabla_config;
	private $cambio_dolar;
	private $telefono;
	private $correo;

	public function Sucursal()
	{
		parent::Conexion();
		$this->id_tabla_config=0;
		$this->cambio_dolar=0;
		$this->telefono="";
		$this->correo="";
	}

	public function setid_tablaConfig($valor)
	{
		$this->id_tabla_config=$valor;
	}
	public function getid_tablaConfig()
	{
		return $this->id_tabla_config;
	}
	public function set_cambioDolar($valor)
	{
		$this->cambio_dolar=$valor;
	}
	public function get_cambioDolar()
	{
		return $this->cambio_dolar;
	}
	public function set_telefono($valor)
	{
		$this->telefono=$valor;
	}
	public function get_telefono()
	{
		return $this->telefono;
	}

	public function set_Correo($valor)
	{
		$this->correo=$valor;
	}
	public function get_correo()
	{
		return $this->correo;
	}

	
	public function guardartablaConfig()
	{
		$sql="INSERT INTO tb_tabla_config(cambio_dolar,
                                      telefono,
                                      correo) 
                               VALUES('$this->cambio_dolar',
                                      '$this->telefono',
                                      '$this->correo')";
		if (parent::ejecutar($sql)) 
			return true;
		else
			return false;
	}

    public function actualizarSucursal($idconfig)
    {
    	$sql="UPDATE tb_tabla_config 
                 SET cambio_dolar='$this->cambio_dolar', 
                     telefono='$this->telefono',
                     correo='$this->correo' 
               WHERE id_tabla_config=$idconfig ";
    	if (parent::ejecutar($sql)) 
			return true;
		else
			return false;
    }
    
    public function obtenerDatosConfig($idconfig)
    {
    	$sql="SELECT id_tabla_config,
                     cambio_dolar,
                     telefono,
                     correo 
                FROM tb_tabla_config 
               WHERE id_tabla_config=$idconfig";
    	return parent::ejecutar($sql);
    }

    public function listDatosConfig()
    {
    	$sql="SELECT id_tabla_config,
                     cambio_dolar,
                     telefono,
                     correo 
                FROM tb_tabla_config";
    	return parent::ejecutar($sql);
    }
	

}
?>