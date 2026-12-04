<?php get_instance()->load->view('payment/_conc_estilos'); ?>
<?php
  // Datos de presentación (no alteran la lógica del formulario)
  $cv_tipo       = $movimiento->tipo_movimiento;
  $cv_es_egreso  = ($cv_tipo == 'p');
  $cv_tipo_txt   = $cv_tipo == 'p' ? 'Pago de cuentas' : ($cv_tipo == 'a' ? 'Abono de propiedad' : 'Ingreso');
  $cv_estado     = 'Pendiente Conciliaci&oacute;n';
  $cv_estado_cls = 'conc-pill-rojo';
  if(!is_null($movimiento->fechaconciliacion)){
    $cv_fecha_conc = substr($movimiento->fechaconciliacion,6,4)."-".substr($movimiento->fechaconciliacion,3,2)."-".substr($movimiento->fechaconciliacion,0,2);
    if(strtotime(date("Y-m-d")) < strtotime($cv_fecha_conc)){
      $cv_estado = 'Pendiente Cobro'; $cv_estado_cls = 'conc-pill-ambar';
    }else{
      $cv_estado = 'Cobrado'; $cv_estado_cls = 'conc-pill-verde';
    }
  }
?>
        <!-- Main content -->
        <section class="content" >

          <div class="cv-hero <?php echo $cv_es_egreso ? 'cv-neg' : 'cv-pos'; ?>">
            <div class="cv-hero-ico"><i class="fa <?php echo $cv_es_egreso ? 'fa-arrow-up' : 'fa-arrow-down'; ?>"></i></div>
            <div class="cv-hero-tit">
              <div class="cv-eyebrow"><?php echo $cv_tipo_txt; ?></div>
              <h2><?php echo $movimiento->glosa;?></h2>
            </div>
            <div class="cv-hero-monto"><small>Monto movimiento</small>$&nbsp;<?php echo number_format(abs($movimiento->monto),0,".",".");?></div>
          </div>

          <div class="cv-chips">
            <?php if(isset($movimiento->fechapago) && $movimiento->fechapago != ''){ ?><span class="cv-chip"><i class="fa fa-calendar"></i>Fecha de pago: <b><?php echo $movimiento->fechapago; ?></b></span><?php } ?>
            <?php if(isset($movimiento->folio) && $movimiento->folio != ''){ ?><span class="cv-chip"><i class="fa fa-hashtag"></i>Nro. transacci&oacute;n: <b><?php echo trackid($movimiento->folio); ?></b></span><?php } ?>
            <?php if(isset($movimiento->cheque) && $movimiento->cheque != ''){ ?><span class="cv-chip"><i class="fa fa-money"></i>Cheque: <b><?php echo $movimiento->cheque; ?></b></span><?php } ?>
            <span class="cv-chip"><i class="fa fa-flag"></i>Estado actual: <span class="conc-pill <?php echo $cv_estado_cls; ?>"><?php echo $cv_estado; ?></span></span>
          </div>

          <form id="basicBootstrapForm" action="<?php echo base_url();?>admins/submit_conciliacion_movimiento" method="post" role="form">
          <div class="row">

            <div class="col-md-8">
              <div class="cv-card cv-card-primary">
                <div class="cv-card-head"><i class="fa fa-check-square-o"></i>Conciliaci&oacute;n de Movimiento</div>
                <div class="cv-card-body">

                  <div class="cv-campo cv-campo-form" style="margin-bottom:16px;">
                    <label for="fecconciliacion">Fecha Conciliaci&oacute;n</label>
                    <div class="input-group date form_date"  data-date="" data-date-format="dd MM yyyy" data-link-format="yyyy-mm-dd" >
                      <span class="input-group-addon"><span class="fa fa-calendar"></span></span>
                      <input class="form-control" size="16" type="text" readonly name="fecconciliacion" id="fecconciliacion" value="<?php echo is_null($movimiento->fechaconciliacion) ? date("d/m/Y") : $movimiento->fechaconciliacion;?>" placeholder="dd/mm/aaaa" >
                    </div>
                  </div>

                  <div id="datos_eliminacion" style="display:<?php echo is_null($movimiento->fechaconciliacion) ? 'none' : 'block';?>">
                    <div class="cv-eliminar">
                      <input type="checkbox" name="eliminar" id="eliminar" class="minimal" />
                      <label for="eliminar">Eliminar conciliaci&oacute;n</label>
                      <small>Marca esta opci&oacute;n para dejar el movimiento nuevamente como pendiente de conciliaci&oacute;n.</small>
                    </div>
                  </div>

                  <input type="hidden" name="fecha_actual" id="fecha_actual" value="<?php echo is_null($movimiento->fechaconciliacion) ? date("d/m/Y") : $movimiento->fechaconciliacion;?>" >
                  <input type="hidden" name="movimientoid" value="<?php echo $movimiento->id;?>" >
                  <input type="hidden" name="tipo_movimiento" value="<?php echo $movimiento->tipo_movimiento;?>" >
                </div><!-- /.cv-card-body -->
                <div class="cv-card-foot">
                  <button type="submit" class="btn btn-cv btn-cv-primary"><i class="fa fa-check"></i>&nbsp; Conciliar</button>
                  <a href="<?php echo base_url();?>payments/conciliacion" class="btn btn-cv btn-cv-volver">Volver</a>
                </div>
              </div>
            </div>

            <div class="col-md-4">
              <div class="cv-card">
                <div class="cv-card-head"><i class="fa fa-info-circle"></i>&iquest;C&oacute;mo funciona?</div>
                <div class="cv-card-body">
                  <ul class="cv-ayuda">
                    <li><i class="fa fa-check-circle" style="color:#00a65a"></i>Con fecha de hoy o anterior, el movimiento queda <b>Cobrado</b>.</li>
                    <li><i class="fa fa-clock-o" style="color:#f39c12"></i>Con fecha futura, queda <b>Pendiente Cobro</b> hasta esa fecha.</li>
                    <?php if($cv_tipo == 'a'){ ?>
                    <li><i class="fa fa-envelope-o" style="color:#605ca8"></i>Al confirmar un abono, el propietario recibe por correo su comprobante de pago confirmado (si su propiedad tiene correo registrado).</li>
                    <?php } ?>
                  </ul>
                </div>
              </div>
            </div>

          </div>
          </form>
        </section><!-- /.content -->


  <script>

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


  </script>
<script>
        //iCheck for checkbox and radio inputs
        $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
          checkboxClass: 'icheckbox_minimal-blue',
          radioClass: 'iradio_minimal-blue'
        });



$("#eliminar").on('ifChecked',function(event){
   $("#fecconciliacion").val('');


});


$("#eliminar").on('ifUnchecked',function(event){
  $("#fecconciliacion").val($('#fecha_actual').val());
});

</script>
