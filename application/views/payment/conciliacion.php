        <?php get_instance()->load->view('payment/_conc_estilos'); ?>

        <!-- Main content -->
        <section class="content" >
          <?php if(isset($message)): ?>
          <?php
            // Solo presentación: título según el tipo de mensaje (el texto viene del controlador)
            $aviso_titulos = array('success' => 'Listo', 'danger' => 'No se pudo completar', 'warning' => 'Atenci&oacute;n');
            $aviso_titulo  = isset($aviso_titulos[$classmessage]) ? $aviso_titulos[$classmessage] : 'Aviso';
          ?>
          <div class="conc-aviso conc-aviso-<?php echo $classmessage; ?>" id="conc-aviso" role="alert" data-auto="<?php echo $classmessage == 'success' ? '1' : '0'; ?>">
            <div class="conc-aviso-ico"><i class="fa <?php echo $icon; ?>"></i></div>
            <div class="conc-aviso-txt">
              <strong><?php echo $aviso_titulo; ?></strong>
              <span><?php echo $message; ?></span>
            </div>
            <button type="button" class="conc-aviso-x" aria-label="Cerrar" onclick="var a=document.getElementById('conc-aviso'); if(a){ a.parentNode.removeChild(a); }">&times;</button>
            <?php if($classmessage == 'success'){ ?><span class="conc-aviso-barra"></span><?php } ?>
          </div>
          <script>
            // Los avisos de éxito se ocultan solos; los de error quedan hasta que se cierren
            (function(){
              var a = document.getElementById('conc-aviso');
              if(a && a.getAttribute('data-auto') === '1'){
                setTimeout(function(){
                  a.className += ' conc-aviso-salir';
                  setTimeout(function(){ if(a.parentNode){ a.parentNode.removeChild(a); } }, 450);
                }, 6000);
              }
            })();
          </script>
          <?php endif; ?>

          <?php
            // Resumen de los movimientos mostrados (mismas reglas de estado que usa la tabla)
            $kpi_sin_conciliar = 0; $kpi_pendiente_cobro = 0; $kpi_cobrados = 0; $kpi_anulados = 0;
            $kpi_hoy = strtotime(date("Y-m-d"));
            if(is_array($movimientos)){
              foreach ($movimientos as $mov_kpi) {
                if($mov_kpi->activo != 1){
                  $kpi_anulados++;
                }else if(is_null($mov_kpi->fechaconciliacion)){
                  $kpi_sin_conciliar++;
                }else{
                  $kpi_fecha = substr($mov_kpi->fechaconciliacion,6,4)."-".substr($mov_kpi->fechaconciliacion,3,2)."-".substr($mov_kpi->fechaconciliacion,0,2);
                  if($kpi_hoy < strtotime($kpi_fecha)){ $kpi_pendiente_cobro++; }else{ $kpi_cobrados++; }
                }
              }
            }
          ?>
          <div class="conc-kpis">
            <div class="conc-kpi conc-kpi-saldo">
              <i class="fa fa-university conc-kpi-ico"></i>
              <div class="conc-kpi-label">Saldo contable</div>
              <div class="conc-kpi-valor">$&nbsp;<?php echo number_format((float)$datoscomunidad->caja,0,".","."); ?></div>
              <div class="conc-kpi-sub">Caja de la comunidad</div>
            </div>
            <div class="conc-kpi conc-kpi-rojo">
              <i class="fa fa-exclamation-circle conc-kpi-ico"></i>
              <div class="conc-kpi-label">Sin conciliar</div>
              <div class="conc-kpi-valor"><?php echo $kpi_sin_conciliar; ?></div>
              <div class="conc-kpi-sub">En esta b&uacute;squeda</div>
            </div>
            <div class="conc-kpi conc-kpi-ambar">
              <i class="fa fa-clock-o conc-kpi-ico"></i>
              <div class="conc-kpi-label">Pendiente cobro</div>
              <div class="conc-kpi-valor"><?php echo $kpi_pendiente_cobro; ?></div>
              <div class="conc-kpi-sub">Fecha de cobro futura</div>
            </div>
            <div class="conc-kpi conc-kpi-verde">
              <i class="fa fa-check-circle conc-kpi-ico"></i>
              <div class="conc-kpi-label">Cobrados</div>
              <div class="conc-kpi-valor"><?php echo $kpi_cobrados; ?></div>
              <div class="conc-kpi-sub">Conciliados y cobrados</div>
            </div>
            <div class="conc-kpi conc-kpi-gris">
              <i class="fa fa-ban conc-kpi-ico"></i>
              <div class="conc-kpi-label">Anulados</div>
              <div class="conc-kpi-valor"><?php echo $kpi_anulados; ?></div>
              <div class="conc-kpi-sub">En esta b&uacute;squeda</div>
            </div>
          </div>

      <form id="basicBootstrapForm"  action="<?php echo base_url();?>payments/conciliacion" method="post">
          <div class="conc-filtros">
            <div class='row'>
                <div class='col-md-4'>
                  <div class="form-group">
                    <label for="tipoconciliacion"><i class="fa fa-filter"></i>&nbsp; Estado Conciliaci&oacute;n</label>
                      <select name="tipoconciliacion" class="btn btn-default" id="tipoconciliacion">
                      <option value="sc" <?php echo $tipoconciliacion == '' ? 'selected': '';?>>Mostrar Sin Conciliaci&oacute;n</option>
                      <option value="conciliado" <?php echo $tipoconciliacion == 'conciliado' ? 'selected': '';?>>Mostrar Conciliados</option>
                      <option value="anulado" <?php echo $tipoconciliacion == 'anulado' ? 'selected': '';?>>Mostrar Anulados</option>
                      <option value="todos" <?php echo $tipoconciliacion == 'todos' ? 'selected': '';?>>Mostrar Todos</option>
                      </select>
                  </div>
                </div>
                <div class='col-md-5'>
                  <div class="form-group">
                      <label for="daterange-btn"><i class="fa fa-calendar"></i>&nbsp; Fecha de Pago</label>
                      <div class="input-group" style="display:block;">
                             <button class="btn btn-default pull-right" id="daterange-btn">
                              <span class="fa fa-calendar"></span> <span id="label_rango"><?php echo $fechadesde == '1900-01-01' ? 'Seleccionar Rango de Fechas' : month2string(substr($fechadesde,5,2)). ' ' . substr($fechadesde,8,2) . ', '.substr($fechadesde,0,4) . ' - ' . month2string(substr($fechahasta,5,2)). ' ' . substr($fechahasta,8,2) . ', '.substr($fechahasta,0,4); ?></span>
                              <i class="fa fa-caret-down"></i>
                            </button>
                      </div>
                  </div>
                </div>
                <div class='col-md-3'>
                  <div class="form-group">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-buscar btn-block"><i class="fa fa-search"></i>&nbsp; Buscar</button>
                  </div>
                </div>
            </div>
          </div>
          <input type="hidden" id="fechadesde" name="fechadesde" value="<?php echo $fechadesde;?>" />
          <input type="hidden" id="fechahasta" name="fechahasta" value="<?php echo $fechahasta;?>" />

          </form>


          <div class="row">
            
            <div class="col-md-12">
              <div class="conc-panel">
                <div class="conc-panel-head">
                  <h3>Saldo y &Uacute;ltimos Movimientos <small>Movimientos de caja de la comunidad</small></h3>
                </div>

                <div class="conc-panel-body" >
                  <table class="table table-hover conc-table dt-responsive">
                  <thead>
                    <tr>
                      <th>Fecha</th>
                      <th>Descripci&oacute;n</th>
                      <th>Cheque</th>
                      <th>Nro. Transacci&oacute;n</th>
                      <th class="text-right">Monto</th>
                      <th class="text-right">Saldo Contable</th>
                      <th>Estado</th>
                      <th>Conciliaci&oacute;n</th>
                      <th class="text-right">Acciones</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if(count($movimientos) > 0 ){ ?>
                      <?php $saldo_caja = $datoscomunidad->caja; ?>
                      <?php foreach ($movimientos as $movimiento) { ?>
                       <?php
                              $estado = "";
                              $class = "";
                              if($movimiento->activo == 1){
                                if(is_null($movimiento->fechaconciliacion)){ 
                                  $estado = "Pendiente Conciliaci&oacute;n";
                                  $class = "conc-pill-rojo";
                                  $delete_movimiento = "block";
                                }else{

                                    $fecha_actual = strtotime(date("Y-m-d"));
                                    $fechaconciliacion = substr($movimiento->fechaconciliacion,6,4)."-".substr($movimiento->fechaconciliacion,3,2)."-".substr($movimiento->fechaconciliacion,0,2);
                                    $fecha_entrada = strtotime($fechaconciliacion);
                                    if($fecha_actual < $fecha_entrada){
                                        $estado = "Pendiente Cobro";
                                        $class = "conc-pill-ambar";
                                        $delete_movimiento = "block";
                                    }else{
                                        $estado = "Cobrado";
                                        $class = "conc-pill-verde";
                                        $delete_movimiento = "none";
                                    }
                                }
                              }else{
                                        $estado = "Anulado";
                                        $class = "conc-pill-gris";
                                        $delete_movimiento = "none";                                
                              }

                              $monto_mostrado = $movimiento->activo == 1 ? $movimiento->monto : 0;
                              $icono_tipo = $movimiento->tipo_movimiento == 'p' ? 'fa-arrow-up' : 'fa-arrow-down';
                       ?>
                       <tr class="<?php echo $movimiento->activo == 1 ? '' : 'conc-anulado'; ?>">
                        <td><span class="conc-fecha"><?php echo $movimiento->fechapago_format;?></span></td>
                        <td>
                          <span class="conc-tipo conc-tipo-<?php echo $movimiento->tipo_movimiento;?>"><i class="fa <?php echo $icono_tipo;?>"></i></span><span class="conc-glosa"><?php echo $movimiento->glosa;?></span>
                        </td>
                        <td><?php echo $movimiento->cheque;?></td>
                        <td><span class="conc-trans"><?php echo trackid($movimiento->folio);?></span></td>
                        <td class="conc-monto <?php echo $monto_mostrado < 0 ? 'conc-neg' : ($monto_mostrado > 0 ? 'conc-pos' : ''); ?>"><?php echo $monto_mostrado < 0 ? '-' : ''; ?>$&nbsp;<?php echo number_format(abs($monto_mostrado),0,".","."); ?></td>
                        <td class="conc-saldo">$&nbsp;<?php echo number_format($saldo_caja,0,".",".");?></td>
                        <td>
                          <span class="conc-pill <?php echo $class;?>" id="estado-<?php echo $movimiento->id;?>" ><?php echo $estado; ?></span>
                        </td>
                        <td>
                            <?php if($movimiento->activo == 1){ ?>
                                <a class="<?php echo is_null($movimiento->fechaconciliacion) ? 'conc-accion-conciliar' : 'conc-accion-fecha'; ?>" href="<?php echo base_url(); ?>admins/conciliar_movimiento/<?php echo $movimiento->tipo_movimiento;?>/<?php echo $movimiento->id;?>" data-toggle="tooltip" title="<?php echo is_null($movimiento->fechaconciliacion) ? 'Conciliar' : 'Editar Conciliacion';?>">
                                    <?php echo is_null($movimiento->fechaconciliacion) ? "Conciliar" : $movimiento->fechaconciliacion; ?>
                                </a>
                                <span class="fa fa-check-circle conc-check" data-toggle="tooltip" title="Conciliaci&oacute;n Realizada" id="icono-<?php echo $movimiento->id;?>" style="display:<?php echo is_null($movimiento->fechaconciliacion) ? 'none':'inline';?>"></span>
                            <?php }else{ ?>
                                <span style="color:#b0bec5;">&mdash;</span>
                            <?php } ?>
                        </td>
                        <td class="conc-iconos">
                          <?php if($movimiento->activo == 1){ ?>
                            <a href="<?php echo base_url(); ?>payments/ver_conciliacion_movimiento/<?php echo $movimiento->tipo_movimiento; ?>/<?php echo $movimiento->id;?>" data-toggle="tooltip" title="Ver Detalle Movimiento"><span class="fa fa-search"></span></a>
                          <?php } ?>
                          <?php if(strpos($movimiento->glosa,'Protesto') === false && $movimiento->protesto == 0 && $movimiento->tipo_movimiento != 'i'){  // si es protesto no se puede eliminar ?>
                            <a class="conc-icono-del" style="display:<?php echo $delete_movimiento == 'none' ? 'none' : 'inline-block'; ?>" id="delete-<?php echo $movimiento->id;?>" href="<?php echo base_url();?>admins/delete_movimiento/<?php echo $movimiento->tipo_movimiento;?>/<?php echo $movimiento->id;?>" data-toggle="tooltip" title="Eliminar Movimiento" ><span class="fa fa-trash-o"></span></a>
                          <?php } ?>
                              <?php if($movimiento->tipo_movimiento == 'p'){ ?>
                                  <?php if(!is_null($movimiento->idcaja)){ ?>
                                  <a href="<?php echo base_url(); ?>accounts/download_egreso/<?php echo $movimiento->id;?>" data-toggle="tooltip" title="Comprobante Egreso"  target="_blank"><span class="fa fa-paperclip"></span></a>
                                  <?php }else{ ?>
                                    <span class="conc-icono-off fa fa-ban" data-toggle="tooltip" title="Documento Eliminado"></span>
                                  <?php } ?>
                              <?php }else if($movimiento->tipo_movimiento == 'a'){ ?>
                                  <?php if(!is_null($movimiento->idcaja)){ ?>
                                  <a href="<?php echo base_url(); ?>payments/download_ingreso/<?php echo $movimiento->idpropiedad;?>/<?php echo $movimiento->id;?>" data-toggle="tooltip" title="Comprobante Ingreso"  target="_blank"><span class="fa fa-paperclip"></span></a>
                                  <?php }else{ ?>
                                    <span class="conc-icono-off fa fa-ban" data-toggle="tooltip" title="Documento Eliminado"></span>
                                  <?php } ?>                                  
                              <?php } ?>
                        </td>
                      </tr>
                        <?php $saldo_caja -= $movimiento->activo == 1 ? $movimiento->monto : 0; ?>
                      <?php } ?>
                    <?php } ?>
                  </tbody>
                  </table>
                </div><!-- /.box-body -->
              </div>
            </div>
          </div>
       
        </section><!-- /.content -->


  <script>
      $(function () {
        $('.table').dataTable({
          "bLengthChange": true,
          "bFilter": true,
          "bInfo": true,
          "bSort": false,
          "bAutoWidth": false,
          "aLengthMenu" : [[15,30,45,100,-1],[15,30,45,100,'All']],
          "iDisplayLength": 15,
          "oLanguage": {
              "sLengthMenu": "_MENU_ Registros por p&aacute;gina",
              "sZeroRecords": "No se encontraron registros",
              "sInfo": "Mostrando del _START_ al _END_ de _TOTAL_ registros",
              "sInfoEmpty": "Mostrando 0 de 0 registros",
              "sInfoFiltered": "(filtrado de _MAX_ registros totales)",
              "sSearch":        "Buscar:",
            "oPaginate": {
                "sFirst":    "Primero",
                "sLast":    "Último",
                "sNext":    "Siguiente",
                "sPrevious": "Anterior"
            }              
          }          
        });
      });


      $(function () {
        $("#datemask").inputmask("dd/mm/yyyy", {"placeholder": "dd/mm/yyyy"});
        //Datemask2 mm/dd/yyyy
        $("#datemask2").inputmask("mm/dd/yyyy", {"placeholder": "mm/dd/yyyy"});
        //Money Euro
        $("[data-mask]").inputmask();

        //Date range picker
        $('#daterange-btn').daterangepicker(
                {
                  ranges: {
                    'Hoy': [moment(), moment()],
                    'Ayer': [moment().subtract('days', 1), moment().subtract('days', 1)],
                    'Últimos 7 Días': [moment().subtract('days', 6), moment()],
                    'Últimos 30 Días': [moment().subtract('days', 29), moment()],
                    'Últimos 60 Días': [moment().subtract('days', 59), moment()],
                    'Este Mes': [moment().startOf('month'), moment().endOf('month')],
                    'Mes Anterior': [moment().subtract('month', 1).startOf('month'), moment().subtract('month', 1).endOf('month')],
                    'Este Año': [moment().startOf('year'), moment().endOf('year')]
                  },
                  //startDate: moment().subtract('days', 29),
                  //endDate: moment(), 
                  startDate: moment().format("<?php echo substr($fechadesde,8,2).'/'.substr($fechadesde,5,2).'/'.substr($fechadesde,0,4);?>", "DD/MM/YYYY"),
                  endDate: moment().format("<?php echo substr($fechahasta,8,2).'/'.substr($fechahasta,5,2).'/'.substr($fechahasta,0,4);?>", "DD/MM/YYYY"),

                },
        function (start, end) {
          //console.log(start.format('YYYY-MM-DD')+" -- "+end.format('YYYY-MM-DD'))
          $('#fechadesde').val(start.format('YYYY-MM-DD'));
          $('#fechahasta').val(end.format('YYYY-MM-DD'));


          $('#label_rango').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
          //$('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
        }




        );  

$('#daterange-btn').on('cancel.daterangepicker', function(ev, picker) {
  //do something, like clearing an input
  //$('#daterange').val('');
  console.log("asdadasd");
});

      }); 


</script>    
<script type="text/javascript">
    $(".form_date").datetimepicker({
        format: "dd/mm/yyyy",
        autoclose: true,
        todayBtn: true,
        pickerPosition: "bottom-left",
        weekStart: true,
        startView: 2,
        minView: 2,
        forceParse: 0,
        language:  'es',
        endDate: '+1d'

    })

    .on('changeDate', function(ev){
     var date_elem = $(this).context.lastElementChild.id;
     var array_elem = date_elem.split("-");
     var id_elem = array_elem[1];

     var fecha_sel = $('#fecconciliacion-'+id_elem).val();
     fecha_format = fecha_sel.substring(6,10)+fecha_sel.substring(3,5)+fecha_sel.substring(0,2);
      $.post("<?php echo base_url();?>admins/put_conciliacion/",{
        fecha_conciliacion : fecha_format,
        movimiento : id_elem
        },function(data){
              var_json = $.parseJSON(data);
              var estado_elem = var_json == 0 ? 'Pendiente Cobro' : 'Cobrado';
              var class_elem = var_json == 0 ? 'text-yellow input-sm' : 'text-green input-sm';


              $('#estado-'+id_elem).text(estado_elem);
              $('#estado-'+id_elem).prop('class',class_elem);
              $('#icono-'+id_elem).show();
              if($('#delete-'+id_elem).length){ // muestra u ocula sólo si existe elemento
                if(var_json == 0){
                    $('#delete-'+id_elem).show();                
                  
                }else{
                  $('#delete-'+id_elem).hide();                
                }
              }

        });


    });

</script> 
