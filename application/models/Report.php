<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
* Name:  Ion Auth Model
*
* Version: 2.5.2
*
* Author:  Ben Edmunds
* 		   ben.edmunds@gmail.com
*	  	   @benedmunds
*
* Added Awesomeness: Phil Sturgeon
*
* Location: http://github.com/benedmunds/CodeIgniter-Ion-Auth
*
* Created:  10.01.2009
*
* Last Change: 3.22.13
*
* Changelog:
* * 3-22-13 - Additional entropy added - 52aa456eef8b60ad6754b31fbdcc77bb
*
* Description:  Modified auth system based on redux_auth with extensive customization.  This is basically what Redux Auth 2 should be.
* Original Author name has been kept but that does not mean that the method has not been modified.
*
* Requirements: PHP5 or above
*
*/

class Report extends CI_Model
{

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->load->config('ion_auth', TRUE);
		$this->load->helper('cookie');
		$this->load->helper('date');
		$this->lang->load('ion_auth');
	}



	public function consolidado_mensual_adm($idcomunidad){

		// se muestran periodos publicados
		$queryQuestion = $this->db->query("
						select * from (select
						p.id, p.mes, p.anno, 
						(select monto from gc_ggcc_comunidad where idcomunidad = " . $idcomunidad ." and idperiodo = p.id and tipo = 'D' limit 1) as deuda,
						(select monto from gc_ggcc_comunidad where idcomunidad = " . $idcomunidad ." and idperiodo = p.id and tipo = 'FR' limit 1) as reserva,
						(select sum(dp.monto) as monto from gc_deuda_propiedad dp
						inner join gc_propiedad pr on dp.idpropiedad = pr.id
						where pr.idcomunidad = " . $idcomunidad ." and dp.idperiodo = p.id) as individual,
						pe.publica
						from gc_periodo as p
						inner join gc_periodo_estado as pe on p.id = pe.idperiodo
						where pe.idcomunidad = " . $idcomunidad ."
						and pe.publica is not null
						order by p.anno desc, p.mes desc
						limit 12) as consolidado order by anno, mes asc");
		return $queryQuestion->result_array();
	}


	public function gc_mensual_prop($idcomunidad,$idpropiedad){

		$queryQuestion = $this->db->query("
						select * from (select
						p.id, p.mes, p.anno, gp.monto, gp.abonado, pe.publica
						from gc_periodo as p
						inner join gc_periodo_estado as pe on p.id = pe.idperiodo
						left join gc_ggcc_propiedad gp on p.id = gp.idperiodo and gp.idpropiedad = " . $idpropiedad . "
						where pe.idcomunidad = " . $idcomunidad ."
						and pe.publica is not null
						order by p.anno desc, p.mes desc
						limit 12) as deuda order by anno, mes asc");
		return $queryQuestion->result_array();
	}	




	public function gc_comunidades_activas(){

		$queryQuestion = $this->db->query("
						select * from (
						select p.mes, p.anno, count(pe.idcomunidad) as numcomunidad  from gc_periodo_estado pe	
						inner join gc_periodo p on pe.idperiodo = p.id 
						where p.inicial = 0 
						group by pe.idperiodo
						order by p.anno desc, p.mes desc
						limit 12) as comunidades order by anno, mes asc");
		return $queryQuestion->result_array();
	}	


	public function get_lecturas_individuales($idcuenta=null,$mes=null,$anno=null){

		$cuentas_data = $this->db->select('c.id , c.formapago, p.id as idproveedor, p.nombre as proveedor, tdt.id as idtipodoctotrib, tdt.nombre as tipodocumentotributario, c.nrodocumento, date_format(c.fecdocumento,"%d/%m/%Y") as fecdocumento, d.id as idconcepto, d.nombre as concepto, c.monto, c.abonado, date_format(c.fecvencimiento,"%d/%m/%Y") as fecvencimiento, c.nombrearchivo, c.updated_at, c.descripcion, pe.mes, pe.anno ')
						  ->from('gc_cuenta c')
						  ->join('gc_proveedor p','c.idproveedor = p.id')
						  ->join('gc_tipo_deuda_detalle d','c.idtipodeudadetalle = d.id')
						  ->join('gc_tipo_documento_tributario tdt','c.idtipodoctrib = tdt.id','left')
						  ->join('gc_periodo pe','c.idperiodo = pe.id')
						  ->where('c.idcomunidad',$this->session->userdata('comunidadid'))
						  ->where("c.formapago = 'ci'")
						  ->where('pe.mes',$mes)
						  ->where('pe.anno',$anno)
		                  ->order_by('c.updated_at desc');

		$cuentas_data = is_null($mes) ? $cuentas_data : $cuentas_data->where('pe.mes',$mes);
		$cuentas_data = is_null($anno) ? $cuentas_data : $cuentas_data->where('pe.anno',$anno);

		$cuentas_data = is_null($idcuenta) ? $cuentas_data : $cuentas_data->where('c.id',$idcuenta);
		$query = $this->db->get();
		return is_null($idcuenta) ? $query->result() : $query->row();

	}

	public function get_lectura_individuales_by_id($idcuenta = null){

		$cuentas_data = $this->db->select('dp.id, p.numero , tdd.nombre as concepto, date_format(dp.fechadeuda,"%d/%m/%Y") as fechadeuda, pe.mes, pe.anno, dp.monto, dp.nombrearchivo, dp.descripcion, pes.idperiodo, dp.idpropiedad ')
						  ->from('gc_deuda_propiedad dp')
						  ->join('gc_propiedad p','dp.idpropiedad = p.id')
						  ->join('gc_periodo pe','dp.idperiodo = pe.id')
						  ->join('gc_tipo_deuda_detalle tdd','dp.idtipodeudadetalle = tdd.id')
						  ->join('gc_periodo_estado pes','pe.id = pes.idperiodo and pes.idcomunidad = '.$this->session->userdata('comunidadid'))
						  ->where('p.idcomunidad',$this->session->userdata('comunidadid'))
						  ->where('tdd.idtipodeuda = 1') // sólo servicios básicos
						  ->where('dp.idcuenta is not null')
		                  ->order_by('dp.updated_at desc');
		$cuentas_data = is_null($idcuenta) ? $cuentas_data : $cuentas_data->where('dp.id',$idcuenta);  

		$query = $this->db->get();
		return is_null($idcuenta) ? $query->result() : $query->row();
		//return json_encode($query->result());
		//return is_null($idproveedor) ? json_encode($query->result()) : json_encode($query->row());

	}




	public function get_flujo_efectivo_ingresos($fecha_inicial=null,$fecha_final=null){

		$query = $this->db->query('SELECT 			anno
													,mes
													,SUM(monto) AS monto
													FROM			(
																	SELECT 	id
																				, folio
																				, idpropiedad
																				, DATE_FORMAT(fecha, "%d/%m/%Y") AS fecha
																				, DATE_FORMAT(fechapago, "%d/%m/%Y") AS fechapago_format
																				, fechapago
																				, anno
																				, mes
																				, DATE_FORMAT(fechaconciliacion, "%d/%m/%Y") AS fechaconciliacion
																				, monto
																				, glosa
																				, tipo_movimiento
																				, created_at
																				, protesto
																				, NULL AS idingreso
																				, 0 AS monto_listado
																				, cheque
																				, activo
																				, idcaja
																	FROM (
																					SELECT la.id
																							, la.folio
																							, la.idpropiedad
																							, la.created_at AS fecha
																							, la.fechapago AS fechapago
																							, YEAR(la.fechapago) AS anno
																							, MONTH(la.fechapago) AS mes
																							, la.fechaconciliacion AS fechaconciliacion
																							, la.monto
																							, if(la.idprotesto IS NULL, 
																										CONCAT("Abono GC de Propiedad # ",p.numero),
																										concat("Protesto de Documento en Movimiento A",lpad((select folio from gc_listado_abonos where id = la.idprotesto),5,"0"))
																								) as glosa
																							, "a" as tipo_movimiento
																							, la.created_at
																							, la.protesto
																							, la.cheque
																							, la.activo
																							, c.id as idcaja 
																						#INGRESOS
																					FROM 			gc_listado_abonos la 
																					left JOIN 	gc_cartola_propiedad cp on la.id = cp.idlistado  # SACAR PERIODO DESDE ACA
																					left JOIN 	gc_cartola_caja c on cp.id = c.idabono 
																					inner JOIN 	gc_propiedad p on la.idpropiedad = p.id 
																					WHERE 		la.idcomunidad = ' . $this->session->userdata('comunidadid') . ' 
																					AND 			la.activo = 1 
																					AND 			la.fechaconciliacion is not NULL 
																					#AND 			(la.fechapago) = 2024
																					AND 			la.fechapago between "' .  $fecha_inicial . '" and "' . $fecha_final  . '" 
																					group BY 	la.id 
																					
																								
																					UNION 
																					
																					SELECT 		cc.id
																									, cc.id as folio
																									, "" as idpropiedad
																									, cc.created_at AS fecha
																									, cc.fechapago
																									, YEAR(cc.fechapago) AS anno
																									, MONTH(cc.fechapago) AS mes
																									, cc.fechaconciliacion
																									, cc.monto
																									, cc.glosa
																									, "i" as tipo_movimiento
																									, cc.created_at
																									, cc.protesto
																									, "" as cheque
																									, cc.activo
																									, cc.id as idcaja 
																					FROM 			gc_cartola_caja cc 
																					left JOIN 	gc_ingresos i on cc.idingreso = i.id 
																					WHERE 		cc.idcomunidad = ' . $this->session->userdata('comunidadid') . ' 
																					AND 			(cc.idingreso is not null or cc.exingreso = 1) 
																					AND 			(i.tipoingreso <> "na" OR i.tipoingreso IS NULL) 
																					AND 			cc.activo = 1 
																					AND 			cc.fechaconciliacion is not NULL 
																					#AND 			YEAR(cc.fechapago) = 2024
																					AND 			cc.fechapago between "' .  $fecha_inicial . '" and "' . $fecha_final  . '" 
																					
																					) as tmp order by fechapago desc, created_at desc, id desc
																		)b
													GROUP BY anno, mes	');

		return $query->result();		
	}



	public function get_flujo_efectivo_egresos($fecha_inicial=null,$fecha_final=null){

		$query = $this->db->query('SELECT		anno
												,mes
												,formapago_desc
												,concepto
												,SUM(monto) AS monto
								FROM 			(
												SELECT 	id
															, folio
															, idpropiedad
															, DATE_FORMAT(fecha, "%d/%m/%Y") AS fecha
															, DATE_FORMAT(fechapago, "%d/%m/%Y") AS fechapago_format
															, fechapago
															, concepto
															, concepto_hijo
															, formapago
															, formapago_desc
															, anno
															, mes
															, DATE_FORMAT(fechaconciliacion, "%d/%m/%Y") AS fechaconciliacion
															, monto
															, glosa
															, tipo_movimiento
															, created_at
															, protesto
															, NULL AS idingreso
															, 0 AS monto_listado
															, cheque
															, activo
															, idcaja
												FROM (
														
																SELECT 		lp.id
																				, lp.folio
																				, "" as idpropiedad
																				, lp.created_at AS fecha
																				, lp.fechapago AS fechapago
																				, if(d2.nombre is null,"Otras Cuentas",d2.nombre) as concepto
																				, 	if(d.nombre is null,"Otros Cargos",d.nombre) as concepto_hijo
																				, 	cta.formapago
																				,	case when cta.formapago = "gc" then "Gasto Común"
																						  when cta.formapago = "ci" then "Cobro por Lectura Individual"
																						  when cta.formapago = "sc" then "Sin Cobro"
																						  when cta.formapago = "af" then "Activo Fijo"
																						  when cta.formapago = "f" then "Fondos"
																						  ELSE ""
																					END AS formapago_desc
																				, YEAR(lp.fechapago) AS anno
																				, MONTH(lp.fechapago) AS mes
																				, lp.fechaconciliacion AS fechaconciliacion
																				, lp.monto as monto
																				, if(lp.idprotesto is null,if(lp.paguesea="",c.glosa,concat("Pago de Cuentas de Condominio. ",lp.paguesea)),concat("Protesto de Documento en Movimiento P",lpad((select folio from gc_listado_pagos where id = lp.idprotesto limit 1),5,"0"))) as glosa
																				, "p" as tipo_movimiento
																				, lp.created_at
																				, lp.protesto
																				, lp.cheque
																				, lp.activo
																				, c.id as idcaja 
																FROM 			gc_listado_pagos lp 
																left JOIN 	gc_cartola_pagos cp on lp.id = cp.idlistado 
																left JOIN 	gc_cartola_caja c on cp.id = c.idpago 
																LEFT JOIN 	gc_cuenta cta ON cp.idcuenta = cta.id
																LEFT JOIN 	gc_tipo_deuda_detalle d ON cta.idtipodeudadetalle = d.id
																LEFT JOIN 	gc_tipo_deuda_detalle d2 ON d.idpadre = d2.id
																#CRUZAR CON GC_CUENTA PARA OBTENER EL PERIODO
																WHERE 		lp.idcomunidad = ' . $this->session->userdata('comunidadid') . '  
																AND 			lp.activo = 1 
																AND 			lp.fechaconciliacion is not null 
																AND 			lp.fechapago between "' .  $fecha_inicial . '" and "' . $fecha_final  . '" 
																#AND 			YEAR(lp.fechapago) = 2024
																group BY 	lp.id 		
																			
																) as tmp order by fechapago desc, created_at desc, id desc
													)b		
								GROUP BY		anno
												,mes
												,formapago_desc
												,concepto');

		return $query->result();		
	}



	public function get_intereses_mensuales($mes=null,$anno=null){

		$query = $this->db->query('select p.numero, dp.descripcion, date_format(dp.fechadeuda,"%d/%m/%Y") as fechadeuda, pe.mes, pe.anno, dp.monto from gc_deuda_propiedad dp 
								inner join gc_propiedad p on dp.idpropiedad = p.id
								inner join gc_periodo pe on dp.idperiodo = pe.id
								where p.idcomunidad = ' . $this->session->userdata('comunidadid') . '
								and dp.idtipodeudadetalle = 12 
								and pe.mes = ' . $mes . ' and pe.anno = ' . $anno . '
								order by LPAD(lower(p.numero), 10,0) asc');

		return $query->result();		
	}

	public function get_ajustes_mensuales($mes=null,$anno=null){

		$query = $this->db->query('select p.numero, dp.descripcion, date_format(dp.fechadeuda,"%d/%m/%Y") as fechadeuda, pe.mes, pe.anno, dp.monto from gc_deuda_propiedad dp 
								inner join gc_propiedad p on dp.idpropiedad = p.id
								inner join gc_periodo pe on dp.idperiodo = pe.id
								where p.idcomunidad = ' . $this->session->userdata('comunidadid') . '
								and dp.idtipodeudadetalle = 8 
								and pe.mes = ' . $mes . ' and pe.anno = ' . $anno . '
								order by LPAD(lower(p.numero), 10,0) asc');

		return $query->result();		
	}


	public function get_multas_mensuales($mes=null,$anno=null){

		$query = $this->db->query('select p.numero, dp.descripcion, date_format(dp.fechadeuda,"%d/%m/%Y") as fechadeuda, pe.mes, pe.anno, dp.monto from gc_deuda_propiedad dp 
								inner join gc_propiedad p on dp.idpropiedad = p.id
								inner join gc_periodo pe on dp.idperiodo = pe.id
								where p.idcomunidad = ' . $this->session->userdata('comunidadid') . '
								and dp.idtipodeudadetalle = 7
								and pe.mes = ' . $mes . ' and pe.anno = ' . $anno . '
								order by LPAD(lower(p.numero), 10,0) asc');

		return $query->result();		
	}



	public function get_cuotas_especiales_mensuales($mes=null,$anno=null){

		$query = $this->db->query('select p.numero, dp.descripcion, date_format(dp.fechadeuda,"%d/%m/%Y") as fechadeuda, pe.mes, pe.anno, dp.monto from gc_deuda_propiedad dp 
								inner join gc_propiedad p on dp.idpropiedad = p.id
								inner join gc_periodo pe on dp.idperiodo = pe.id
								where p.idcomunidad = ' . $this->session->userdata('comunidadid') . '
								and dp.idtipodeudadetalle = 9
								and pe.mes = ' . $mes . ' and pe.anno = ' . $anno . '
								order by LPAD(lower(p.numero), 10,0) asc');

		return $query->result();		
	}




	public function get_ingresos_mensuales($mes=null,$anno=null){

		$this->db->select('i.id , p.id as idproveedor, p.nombre as proveedor, tdt.id as idtipodoctotrib, tdt.nombre as tipodocumentotributario, i.nrodocumento, date_format(i.fecdocumento,"%d/%m/%Y") as fecdocumento, i.fecdocumento as fecdocumento_sformat, d.id as idconcepto, d.nombre as concepto, i.monto, date_format(i.fecvencimiento,"%d/%m/%Y") as fecvencimiento, i.nombrearchivo, i.updated_at, i.descripcion, i.tipoingreso, i.habilitagasto, date_format(c.fechaconciliacion,"%d/%m/%Y") as fechaconciliacion, tipoingreso ',false)
						  ->from('gc_ingresos i')
						  ->join('gc_proveedor p','i.idproveedor = p.id')
						  ->join('gc_tipo_deuda_detalle d','i.idtipodeudadetalle = d.id')
						  ->join('gc_tipo_documento_tributario tdt','i.idtipodoctrib = tdt.id','left')
						  ->join('gc_cartola_caja c','c.idingreso = i.id','left')
						  ->where('i.idcomunidad',$this->session->userdata('comunidadid'))
						  ->where('month(i.fecdocumento)',$mes)
						  ->where('year(i.fecdocumento)',$anno)
						  ->group_by('i.id')
		                  ->order_by('i.fecdocumento asc');
		$query = $this->db->get();

		return $query->result();		
	}


	public function get_cuentas_sin_cobro($mes=null,$anno=null){

		$cuentas_data = $this->db->select('c.id , c.idproveedor, c.idtipodeudadetalle, c.formapago, if(c.idproveedor is null,"cargo","cuenta") as tipocuenta, if(c.nombreproveedor is not null,c.nombreproveedor,p.nombre) as proveedor, c.idtipodoctrib, tdt.nombre as tipodocumentotributario, c.nrodocumento, date_format(c.fecdocumento,"%d/%m/%Y") as fecdocumento, d.nombre as concepto, c.monto, c.abonado, c.saldo, 	date_format(c.fecvencimiento,"%d/%m/%Y") as fecvencimiento, c.nombrearchivo, c.descripcion ',false)
						  ->from('gc_cuenta c')
						  ->join('gc_proveedor p','c.idproveedor = p.id','left')
						  ->join('gc_tipo_deuda_detalle d','c.idtipodeudadetalle = d.id','left')
						  ->join('gc_tipo_documento_tributario tdt','c.idtipodoctrib = tdt.id','left')
						  ->where('c.idcomunidad',$this->session->userdata('comunidadid'))
						  ->where('c.formapago','sc')
						  ->where('month(c.fecdocumento)',$mes)
						  ->where('year(c.fecdocumento)',$anno)
		                  ->order_by('p.nombre asc');

		$query = $this->db->get();
		return $query->result();		                  
	}


	public function get_cuentas_espacios_comunes($mes=null,$anno=null){

		$cuentas_data = $this->db->select('dp.id, p.numero , tdd.nombre as concepto, date_format(dp.fechadeuda,"%d/%m/%Y") as fechadeuda, pe.mes, pe.anno, dp.monto, dp.nombrearchivo, dp.descripcion, dp.idpropiedad  ')
						  ->from('gc_deuda_propiedad dp')
						  ->join('gc_propiedad p','dp.idpropiedad = p.id')
						  ->join('gc_periodo pe','dp.idperiodo = pe.id')
						  ->join('gc_tipo_deuda_detalle tdd','dp.idtipodeudadetalle = tdd.id')
						  ->where('p.idcomunidad',$this->session->userdata('comunidadid'))
						  ->where('tdd.idtipodeuda = 10')
						  ->where('pe.mes',$mes)
						  ->where('pe.anno',$anno)						  
		                  ->order_by('dp.updated_at desc');

		$query = $this->db->get();
		return $query->result();		                  
	}


	public function get_cobro_gasto_comun($mes=null,$anno=null){

		$this->load->model('admin');
		$periodo = $this->admin->get_periodo_by_mes($mes,$anno);

		if(isset($periodo->id)){
			$this->load->model('payment');
			$propiedades = $this->payment->get_propiedad_by_periodo_full($periodo->id);
			return $propiedades;
		}else{

			return array();
		}
                  
	}			



	public function get_egresos_by_periodo($fechadesde,$fechahasta){

		$this->db->select('lp.id, lp.folio, "" as idpropiedad, if(lp.idprotesto is null,if(lp.paguesea="",c.glosa,concat("Pago de Cuentas de Condominio. ",lp.paguesea)),concat("Protesto de Documento en Movimiento P",lpad((select folio from gc_listado_pagos where id = lp.idprotesto limit 1),5,"0")))  as proveedor, lp.created_at AS fecha,  DATE_FORMAT(lp.fechapago, "%d/%m/%Y") AS fechapago_format, lp.fechapago AS fechapago, lp.fechaconciliacion AS fechaconciliacion, lp.monto, lp.created_at, lp.protesto, lp.cheque, lp.activo, c.id as idcaja ',false)
						  ->from('gc_listado_pagos lp')
						  ->join('gc_cartola_pagos cp','lp.id = cp.idlistado')
						  ->join('gc_cuenta cu','cp.idcuenta = cu.id')
						  ->join('gc_proveedor p','cu.idproveedor = p.id','left')						  
						  ->join('gc_cartola_caja c','cp.id = c.idpago')
						  ->where('lp.idcomunidad',$this->session->userdata('comunidadid'))
						  ->where("lp.fechapago between '" . $fechadesde . "' and '". $fechahasta . "'")
						  ->group_by('lp.id')
		                  ->order_by('lp.fechapago asc');
		$query = $this->db->get();
		#echo $this->db->last_query(); exit;
		return $query->result();		
	}


	public function get_ranking_morosos($top = 8){

		$query = $this->db->query("select p.id, p.numero, p.responsable, p.saldo_publicado as saldo,
										(select count(gp.id) as cantidad
										from gc_ggcc_propiedad as gp
										inner join gc_periodo as per on gp.idperiodo = per.id
										inner join gc_periodo_estado as pe on per.id = pe.idperiodo and pe.idcomunidad = '" . $this->session->userdata('comunidadid') . "'
										where gp.idpropiedad = p.id
										and pe.publica is not null
										and gp.saldo > 0) as cuentas_impagas
 										from
										gc_propiedad as p
										where p.idcomunidad = '" . $this->session->userdata('comunidadid') . "'
										and p.active = 1
										order by p.saldo 
										desc
										limit ". $top);

		return $query->result();		
	}	





	public function get_ranking_morosos_by_comunidad($idcomunidad){

		$query = $this->db->query("select p.id, p.numero, p.responsable, p.direccion, p.saldo_publicado as saldo,
										(select count(gp.id) as cantidad
										from gc_ggcc_propiedad as gp
										inner join gc_periodo as per on gp.idperiodo = per.id
										inner join gc_periodo_estado as pe on per.id = pe.idperiodo and pe.idcomunidad = '" . $this->session->userdata('comunidadid') . "'
										where gp.idpropiedad = p.id
										and pe.publica is not null
										and gp.saldo > 0
										AND CURDATE() > pe.fecha_vencimiento
										) as cuentas_impagas
 										from
										gc_propiedad as p
										where p.idcomunidad = '" . $idcomunidad . "'
										and p.active = 1
										and p.saldo_publicado > 0
										HAVING cuentas_impagas > 0
										order by p.saldo_publicado 
										desc");

		return $query->result();		
	}	


	/**
	 * Indicadores adicionales para el dashboard del administrador de comunidad.
	 * Solo consultas de lectura; cualquier fallo devuelve valores en cero para no romper el dashboard.
	 */
	public function get_indicadores_dashboard_adm($idcomunidad){

		$id = (int)$idcomunidad;
		$ind = array(
			'abonos_mes_num' => 0, 'abonos_mes_monto' => 0,
			'abonos_mes_ant_monto' => 0, 'abonos_var_porc' => null,
			'por_conciliar_num' => 0, 'por_conciliar_desde' => null,
			'prop_total' => 0, 'prop_morosas' => 0, 'prop_morosas_porc' => 0,
			'periodo_nombre' => null, 'periodo_vencimiento' => null, 'periodo_dias_venc' => null,
			'periodo_monto' => 0, 'periodo_abonado' => 0, 'periodo_porc_pagado' => 0,
			'ultimos_abonos' => array()
		);

		try {
			// ---- abonos del mes actual (hasta hoy) vs. el mismo tramo del mes anterior, por fecha de pago ----
			// (comparar el mes completo contra un mes recién iniciado daría siempre una caída)
			$hoy = date('Y-m-d');
			$mes_ini = date('Y-m-01');
			$ant_ini = date('Y-m-01', strtotime('first day of last month'));
			$ant_dias = (int)date('t', strtotime($ant_ini));
			$ant_fin = date('Y-m-', strtotime($ant_ini)) . str_pad(min((int)date('j'), $ant_dias), 2, '0', STR_PAD_LEFT);

			// una sola lectura de gc_listado_abonos para: abonos del mes, mes anterior y abonos por conciliar
			$q = $this->db->query("select
									coalesce(sum(case when activo = 1 and fechapago between '" . $mes_ini . "' and '" . $hoy . "' then 1 else 0 end),0) as mes_num,
									coalesce(sum(case when activo = 1 and fechapago between '" . $mes_ini . "' and '" . $hoy . "' then monto else 0 end),0) as mes_monto,
									coalesce(sum(case when activo = 1 and fechapago between '" . $ant_ini . "' and '" . $ant_fin . "' then monto else 0 end),0) as ant_monto,
									coalesce(sum(case when activo = 1 and fechaconciliacion is null then 1 else 0 end),0) as pend_num,
									min(case when activo = 1 and fechaconciliacion is null then fechapago else null end) as pend_desde
									from gc_listado_abonos
									where idcomunidad = " . $id);
			$por_conciliar = 0;
			if($q){
				$r = $q->row();
				$ind['abonos_mes_num'] = (int)$r->mes_num;
				$ind['abonos_mes_monto'] = (int)$r->mes_monto;
				$ind['abonos_mes_ant_monto'] = (int)$r->ant_monto;
				$por_conciliar += (int)$r->pend_num;
				$ind['por_conciliar_desde'] = $r->pend_desde;
			}

			if($ind['abonos_mes_ant_monto'] > 0){
				$ind['abonos_var_porc'] = round((($ind['abonos_mes_monto'] - $ind['abonos_mes_ant_monto']) / $ind['abonos_mes_ant_monto']) * 100, 0);
			}

			// ---- movimientos de banco pendientes de conciliar (mismos criterios que Banco > Conciliación) ----
			$q = $this->db->query("select count(*) as num from gc_listado_pagos where idcomunidad = " . $id . " and activo = 1 and fechaconciliacion is null");
			if($q){ $por_conciliar += (int)$q->row()->num; }

			$q = $this->db->query("select count(*) as num from gc_cartola_caja cc left join gc_ingresos i on cc.idingreso = i.id
									where cc.idcomunidad = " . $id . " and (cc.idingreso is not null or cc.exingreso = 1) and (i.tipoingreso <> 'na' or i.tipoingreso is null)
									and cc.activo = 1 and cc.fechaconciliacion is null");
			if($q){ $por_conciliar += (int)$q->row()->num; }

			$ind['por_conciliar_num'] = $por_conciliar;

			// ---- propiedades con deuda ----
			$q = $this->db->query("select count(*) as total, coalesce(sum(saldo_publicado > 0),0) as morosas
									from gc_propiedad where idcomunidad = " . $id . " and active = 1");
			if($q){
				$r = $q->row();
				$ind['prop_total'] = (int)$r->total;
				$ind['prop_morosas'] = (int)$r->morosas;
				$ind['prop_morosas_porc'] = $ind['prop_total'] > 0 ? round(($ind['prop_morosas'] / $ind['prop_total']) * 100, 0) : 0;
			}

			// ---- último período publicado y cuánto se ha pagado de él ----
			$q = $this->db->query("select p.id, p.mes, p.anno, pe.fecha_vencimiento
									from gc_periodo p
									inner join gc_periodo_estado pe on p.id = pe.idperiodo and pe.idcomunidad = " . $id . "
									where pe.publica is not null
									order by p.anno desc, p.mes desc
									limit 1");
			$periodo = $q ? $q->row() : null;
			if($periodo){
				$ind['periodo_nombre'] = date2string($periodo->mes, $periodo->anno);
				if(!is_null($periodo->fecha_vencimiento) && $periodo->fecha_vencimiento != '0000-00-00'){
					$ind['periodo_vencimiento'] = $periodo->fecha_vencimiento;
					$ind['periodo_dias_venc'] = (int)floor((strtotime($periodo->fecha_vencimiento) - strtotime(date('Y-m-d'))) / 86400);
				}
				$q = $this->db->query("select coalesce(sum(gp.monto),0) as monto, coalesce(sum(gp.abonado),0) as abonado
										from gc_ggcc_propiedad gp
										inner join gc_propiedad p on gp.idpropiedad = p.id
										where p.idcomunidad = " . $id . " and p.active = 1 and gp.idperiodo = " . (int)$periodo->id);
				if($q){
					$r = $q->row();
					$ind['periodo_monto'] = (int)$r->monto;
					$ind['periodo_abonado'] = (int)$r->abonado;
					$ind['periodo_porc_pagado'] = $ind['periodo_monto'] > 0 ? max(0, min(100, round(($ind['periodo_abonado'] / $ind['periodo_monto']) * 100, 0))) : 0;
				}
			}

			// ---- últimos abonos registrados ----
			// se ordena por id (clave primaria, correlativo) y se acota primero a 6 filas: evita ordenar todos los abonos
			// de la comunidad (filas muy anchas por pdf_content) y baja la consulta de ~0,5 s a unos pocos ms
			$q = $this->db->query("select la.id, la.folio, la.monto, la.fechapago, la.fechaconciliacion, p.numero
									from (select id from gc_listado_abonos where idcomunidad = " . $id . " and activo = 1 order by id desc limit 6) as t
									inner join gc_listado_abonos la on la.id = t.id
									inner join gc_propiedad p on la.idpropiedad = p.id
									order by la.id desc");
			if($q){ $ind['ultimos_abonos'] = $q->result(); }

		} catch (Throwable $e) {
			log_message('error', 'get_indicadores_dashboard_adm: ' . $e->getMessage());
		}

		return $ind;
	}


	/**
	 * Antigüedad del gasto común impago: saldo por tramo de días vencidos (según fecha de vencimiento del período).
	 * Mismo criterio de base que el ranking de morosos: períodos publicados y saldo > 0.
	 */
	public function get_antiguedad_deuda_adm($idcomunidad){

		$id = (int)$idcomunidad;
		$res = array('vigente' => 0, 'd1_30' => 0, 'd31_60' => 0, 'd61_90' => 0, 'd90_mas' => 0);

		// straight_join: parte por las propiedades de la comunidad (pocas) y no por toda la tabla de gasto común
		$q = $this->db->query("select straight_join
								coalesce(sum(case when pe.fecha_vencimiento is null or pe.fecha_vencimiento >= curdate() then gp.saldo end),0) as vigente,
								coalesce(sum(case when datediff(curdate(), pe.fecha_vencimiento) between 1 and 30 then gp.saldo end),0) as d1_30,
								coalesce(sum(case when datediff(curdate(), pe.fecha_vencimiento) between 31 and 60 then gp.saldo end),0) as d31_60,
								coalesce(sum(case when datediff(curdate(), pe.fecha_vencimiento) between 61 and 90 then gp.saldo end),0) as d61_90,
								coalesce(sum(case when datediff(curdate(), pe.fecha_vencimiento) > 90 then gp.saldo end),0) as d90_mas
								from gc_propiedad p
								inner join gc_ggcc_propiedad gp on gp.idpropiedad = p.id
								inner join gc_periodo_estado pe on pe.idperiodo = gp.idperiodo and pe.idcomunidad = " . $id . "
								where p.idcomunidad = " . $id . " and p.active = 1
								and gp.saldo > 0 and pe.publica is not null");
		if($q){
			$r = $q->row();
			foreach($res as $k => $v){ $res[$k] = (int)$r->$k; }
		}
		return $res;
	}


	/**
	 * Cobranza de los últimos 12 períodos publicados: gasto común emitido vs. lo abonado hasta hoy.
	 */
	public function get_cobranza_periodos_adm($idcomunidad){

		$id = (int)$idcomunidad;
		$periodos = array();

		$q = $this->db->query("select p.id, p.mes, p.anno
								from gc_periodo p
								inner join gc_periodo_estado pe on pe.idperiodo = p.id and pe.idcomunidad = " . $id . "
								where pe.publica is not null
								order by p.anno desc, p.mes desc
								limit 12");
		$lista = $q ? $q->result() : array();
		if(count($lista) == 0){ return $periodos; }

		$ids = array();
		foreach($lista as $p){ $ids[] = (int)$p->id; }

		$q = $this->db->query("select straight_join gp.idperiodo, coalesce(sum(gp.monto),0) as monto, coalesce(sum(gp.abonado),0) as abonado
								from gc_propiedad pr
								inner join gc_ggcc_propiedad gp on gp.idpropiedad = pr.id
								where pr.idcomunidad = " . $id . " and pr.active = 1
								and gp.idperiodo in (" . implode(',', $ids) . ")
								group by gp.idperiodo");
		$totales = array();
		if($q){ foreach($q->result() as $t){ $totales[(int)$t->idperiodo] = $t; } }

		foreach(array_reverse($lista) as $p){
			$monto = isset($totales[(int)$p->id]) ? (int)$totales[(int)$p->id]->monto : 0;
			$abonado = isset($totales[(int)$p->id]) ? (int)$totales[(int)$p->id]->abonado : 0;
			$periodos[] = array(
				'periodo' => date2string($p->mes, $p->anno),
				'emitido' => $monto,
				'pagado' => $abonado,
				'porc' => $monto > 0 ? max(0, min(100, round(($abonado / $monto) * 100, 1))) : 0
			);
		}
		return $periodos;
	}


	/**
	 * Flujo de caja de los últimos 12 meses (por fecha de pago): ingresos, egresos y resultado neto.
	 */
	public function get_flujo_mensual_adm($idcomunidad){

		$id = (int)$idcomunidad;
		$meses = array();
		$nombres = array(1=>'Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic');

		// 12 meses terminando en el actual, con ceros donde no hay movimientos
		for($i = 11; $i >= 0; $i--){
			$ts = strtotime(date('Y-m-01') . ' -' . $i . ' month');
			$meses[date('Y-m', $ts)] = array('mes' => $nombres[(int)date('n', $ts)] . ' ' . date('y', $ts), 'ingresos' => 0, 'egresos' => 0, 'neto' => 0);
		}
		reset($meses);
		$desde = key($meses) . '-01';

		$q = $this->db->query("select date_format(fechapago, '%Y-%m') as ym,
								coalesce(sum(case when monto > 0 then monto end),0) as ingresos,
								coalesce(sum(case when monto < 0 then -monto end),0) as egresos
								from gc_cartola_caja
								where idcomunidad = " . $id . " and activo = 1 and fechapago >= '" . $desde . "'
								group by ym");
		if($q){
			foreach($q->result() as $r){
				if(isset($meses[$r->ym])){
					$meses[$r->ym]['ingresos'] = (int)$r->ingresos;
					$meses[$r->ym]['egresos'] = (int)$r->egresos;
					$meses[$r->ym]['neto'] = (int)$r->ingresos - (int)$r->egresos;
				}
			}
		}
		return array_values($meses);
	}


	public function get_resumen_medios_pago(){

		$this->db->select('fp.nombre, sum(la.monto) as monto',false)
						  ->from('gc_listado_abonos la')
						  ->join('gc_forma_pago fp','la.idformapago = fp.id')
						  ->where('la.idcomunidad',$this->session->userdata('comunidadid'))
						  ->where('la.activo',1)
						  ->group_by('la.idformapago')
		                  ->order_by('fp.nombre asc');
		$query = $this->db->get();
		#echo $this->db->last_query(); exit;
		return $query->result();		
	}




	public function get_cartola_propietario($idcomunidad,$idpropiedad){

		// se muestran periodos publicados
		$queryQuestion = $this->db->query("SELECT 	fec_ingreso
								,Cargo
								,Abono
								,Descripcion
					FROM 		(
								SELECT 	CAST(e.publica AS DATE)  AS fec_ingreso
											,g.monto AS Cargo
											,0 AS Abono
											,CASE WHEN p.mes = 1 AND p.anno = 2010 THEN 'Gasto Común Saldo Inicial'
													ELSE CONCAT('Gasto Común ',LPAD(CAST(p.mes AS char(30)),2,'0'),'/',CAST(p.anno AS char(30))) 
											END AS Descripcion
								FROM 		gc_ggcc_propiedad g
								INNER JOIN 	gc_periodo p ON g.idperiodo = p.id
								INNER JOIN 	gc_periodo_estado e ON p.id = e.idperiodo AND e.idcomunidad = '" . $idcomunidad . "'   AND e.publica IS NOT null
								WHERE 	g.idpropiedad = '" . $idpropiedad . "'
								AND 		g.monto <> 0
								union
								SELECT 	CAST(l.created_at AS DATE) AS fec_ingreso
											,0 AS Cargo
											,l.monto AS Abono
											,CONCAT('Pago por ',f.nombre,', Folio: ',CAST(l.folio AS CHAR(10)),', Pagado el día: ',CAST(l.fechapago AS CHAR(10))) AS Descripcion
								FROM 		gc_listado_abonos l
								INNER JOIN gc_forma_pago f ON l.idformapago = f.id
								WHERE 		l.idpropiedad = '" . $idpropiedad . "'
								AND 		l.activo = 1
								)b
					ORDER BY fec_ingreso desc");	

		//echo $this->db->last_query(); exit;
		return $queryQuestion->result_array();
	}

}



