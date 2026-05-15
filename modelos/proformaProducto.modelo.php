 <?php
	include_once('conexion.php');
	class ProformaProducto extends Conexion
	{
		private $id_proforma_producto;
		private $subtotal_proforma;
		private $cantidad_prod;
		private $id_compra_producto;
		private $id_proforma;
        private $precio_compra_prod;
        private $precio_venta_escogido;
		private $precio_venta_facturado;
		private $precio_unitario_venta;
		private $precio_descuento; //V=Precio venta normal, F=precio facturado, D= descuento
		private $estado;
		private $porcentaje_descuento;
		private $precio_con_descuento;


		public function VentaProducto()
		{
			parent::Conexion();
			$this->id_proforma_producto = 0;
			$this->subtotal_proforma = "";
			$this->cantidad_prod = "";
			$this->id_compra_producto = 0;
			$this->id_proforma = 0;
            $this->precio_compra_prod = 0;
            $this->precio_venta_escogido = 0;
			$this->precio_venta_facturado = 0;
			$this->precio_unitario_venta = 0;
			$this->precio_descuento = 0;
			$this->estado = "";
			$this->porcentaje_descuento = 0;
			$this->precio_con_descuento = 0;
		}

		public function setid_proformaProducto($valor)
		{
			$this->id_proforma_producto = $valor;
		}
		public function getid_proformaProducto()
		{
			return $this->id_proforma_producto;
		}
		
		public function set_subtotal($valor)
		{
			$this->subtotal_proforma = $valor;
		}
		public function get_subtotal()
		{
			return $this->subtotal_proforma;
		}

		public function set_cantidadProd($valor)
		{
			$this->cantidad_prod = $valor;
		}
		public function get_cantidadProd()
		{
			return $this->cantidad_prod;
		}

		public function set_idCompraProducto($valor)
		{
			$this->id_compra_producto = $valor;
		}
		public function get_idCompraProducto()
		{
			return $this->id_compra_producto;
		}

		public function set_idProforma($valor)
		{
			$this->id_proforma = $valor;
		}
		public function get_idProforma()
		{
			return $this->id_proforma;
		}

        public function set_PrecioCompraProd($valor)
		{
			$this->precio_compra_prod = $valor;
		}
		public function get_PrecioCompraProd()
		{
			return $this->precio_compra_prod;
		}

        public function set_PrecioVentaEscogido($valor)
		{
			$this->precio_venta_escogido  = $valor;
		}
		public function get_PrecioVentaEscogido()
		{
			return $this->precio_venta_escogido;
		}

        public function set_PrecioVentaFacturado($valor)
		{
			$this->precio_venta_facturado  = $valor;
		}
		public function get_PrecioVentaFacturado()
		{
			return $this->precio_venta_facturado ;
		}

		public function set_PrecioUniTarioVenta($valor)
		{
			$this->precio_unitario_venta = $valor;
		}
		public function get_PrecioUnitarioVenta()
		{
			return $this->precio_unitario_venta;
		}
		

		public function set_PrecioDescuento($valor)
		{
			$this->precio_descuento  = $valor;
		}
		public function get_PrecioDescuento()
		{
			return $this->precio_descuento ;
		}

		public function set_estado($valor)
		{
			$this->estado = $valor;
		}
		public function get_estado()
		{
			return $this->estado;
		}
		public function set_porcentajeDescuento($valor)
		{
			$this->porcentaje_descuento = $valor;
		}
		public function get_porcentajeDescuento()
		{
			return $this->porcentaje_descuento;
		}
		public function set_precioConDescuento($valor)
		{
			$this->precio_con_descuento = $valor;
		}
		public function get_precioConDescuento()
		{
			return $this->precio_con_descuento;
		}
		
		public function guardarProformaProducto()
		{
			$sql = "INSERT INTO tb_proforma_producto(subtotal_proforma,
												  cantidad_prod,
												  id_compra_producto,
												  id_proforma,
												  precio_compra_prod,
                                                  precio_venta_escogido,
												  precio_venta_facturado,
												  precio_unitario_venta,
												  precio_descuento,
												  estado,
												  porcentaje_descuento,
												  precio_con_descuento
												  ) VALUES('$this->subtotal_proforma',
																 '$this->cantidad_prod',
																 '$this->id_compra_producto',
																 '$this->id_proforma',
																 '$this->precio_compra_prod',
                                                                 '$this->precio_venta_escogido',
																 '$this->precio_venta_facturado',
																 '$this->precio_unitario_venta',
																 '$this->precio_descuento',
																 '$this->estado',
																 '$this->porcentaje_descuento',
																 '$this->precio_con_descuento')";
			if (parent::ejecutar($sql))
				return true;
			else
				return false;
		}

		public function mostrarPrecioVentadeProducto($idprod)
		{
			$sql = "SELECT stok_facturado,stock_simple,precio_venta,precio_compra,precio_facturado  FROM tb_producto WHERE id_compra_producto=$idprod";
			return parent::ejecutar($sql);
		}

		public function verificadorCompraFacturada($idcompraProd)
		{
			$sql = "SELECT (tb_compra.compra_facturada)as switFacturado 
		        FROM tb_compra,tb_compra_producto 
		       WHERE tb_compra.id_compra=tb_compra_producto.id_compra 
		        AND tb_compra_producto.id_compra_producto=$idcompraProd
		        AND tb_compra_producto.estado='Activo' ";
			return parent::ejecutar($sql);
		}

		public function mostrarDetallesDeCompraProducto($idcompraProd)
		{
			$sql = "SELECT precio_unit_compra,
		             precio_unit_compraFacturado,
		             stock_actual,
		             precio_venta_prod,
		             precio_venta_prod_Fact,
                     precio_tope
		        FROM tb_compra_producto 
		       WHERE tb_compra_producto.id_compra_producto=$idcompraProd
		         and tb_compra_producto.estado='Activo'";
			return parent::ejecutar($sql);
		}
		/*MUESTRA LA CANTIDAD DE ITEM DE UNA VENTA*/
		public function cantidadItemVenta($idventa)
		{
			$sql = "SELECT COUNT(id_venta_producto)as cantidad 
		        FROM tb_venta_producto 
		       WHERE id_venta=$idventa 
		         and estado='Activo'";
			return parent::ejecutar($sql);
		}
		/*LISTA TODOS LOS ITEM DE VENTA PRODUCTO DE UNA VENTA*/
		public function listarVentaProdDeVenta($idventa)
		{
			$sql = "SELECT id_venta_producto,
                     id_compra_producto,
                     cantidad_prod 
                FROM tb_venta_producto 
               WHERE id_venta=$idventa
                 and estado='Activo' ";
			return parent::ejecutar($sql);
		}
		/*DA DE BAJA UN REGISTRO DE VENTA PRODUCTO*/
		public function darBajaVentaProducto($id_venta_producto)
		{
			$sql = "UPDATE tb_venta_producto 
		         set estado='Inactivo'
		       WHERE id_venta_producto=$id_venta_producto
		         and estado='Activo' ";
			if (parent::ejecutar($sql))
				return true;
			else
				return false;
		}

		public function mostrarCantidadVentasDeCodCompra($idcompraProd)
		{
			$sql = "SELECT COUNT(id_venta_producto) as cantidad_ventas 
   	        FROM tb_venta_producto 
   	       WHERE id_compra_producto=$idcompraProd
   	         and estado='Activo'";
			return parent::ejecutar($sql);
		}

		public function mostrarVentaQueEstaEncierre($idventa)
		{
			$sql = "SELECT count(a.id_venta) as id_venta 
            FROM tb_venta as a
      inner join tb_cierre_caja_venta as b 
              on a.id_venta=b.id_venta
             and b.estado='Activo'
           WHERE a.estado='Activo'
             and a.id_venta=$idventa";
			return parent::ejecutar($sql);
		}
		public function sumatoriaDeProdVendidosDeCompra($idCompra)
		{
			$sql = "SELECT COUNT(v.id_compra_producto) AS total_ventas
                      FROM tb_compra_producto c
                      JOIN tb_venta_producto v ON c.id_compra_producto = v.id_compra_producto
                     WHERE v.estado='Activo'
					  AND c.id_compra = $idCompra;";
			return parent::ejecutar($sql);
		}
	}
	?>