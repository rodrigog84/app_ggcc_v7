<?php get_instance()->load->view('payment/_conc_estilos'); ?>
<?php
  // Datos de presentación (no alteran la lógica del formulario)
  $cv_tipo      = $movimiento->tipo_movimiento;
  $cv_es_egreso = ($cv_tipo == 'p');
  $cv_tipo_txt  = $cv_tipo == 'p' ? 'Pago de cuentas' : ($cv_tipo == 'a' ? 'Abono de propiedad' : 'Ingreso');
?>
        <!-- Main content -->
        <section class="content" >

          <div class="cv-hero cv-neg">
            <div class="cv-hero-ico"><i class="fa fa-trash-o"></i></div>
            <div class="cv-hero-tit">
              <div class="cv-eyebrow">Eliminaci&oacute;n de movimiento &middot; <?php echo $cv_tipo_txt; ?></div>
              <h2><?php echo isset($movimiento->glosa) ? $movimiento->glosa : ''; ?> <small style="color:#90a4ae;font-size:13px;">Nro. <?php echo trackid($movimiento->folio); ?></small></h2>
            </div>
            <div class="cv-hero-monto"><small>Monto movimiento</small>$&nbsp;<?php echo number_format(abs($movimiento->monto),0,".",".");?></div>
          </div>

          <form id="basicBootstrapForm" action="<?php echo base_url();?>admins/submit_delete_movimiento" method="post" role="form">
          <div class="row">
            <div class="col-md-8">
              <div class="cv-card cv-card-danger">
                <div class="cv-card-head"><i class="fa fa-question-circle"></i>Motivo de la eliminaci&oacute;n</div>
                <div class="cv-card-body">

                  <div class="cv-nota cv-nota-peligro"><i class="fa fa-exclamation-triangle"></i>Solo se pueden eliminar movimientos que a&uacute;n no han sido conciliados.</div>

                  <div class="cv-opcion cv-activa">
                    <input type="radio" name="motivo" id="error" class="minimal"  value='error' checked />
                    <label for="error">Error de Digitaci&oacute;n</label>
                    <small>El movimiento se registr&oacute; con datos incorrectos.</small>
                  </div>
                  <div class="cv-opcion">
                    <input type="radio" name="motivo" id="reemplazo" class="minimal"  value='reemplazo'  />
                    <label for="reemplazo">Reemplazo de Documento</label>
                    <small>El documento ser&aacute; reemplazado por otro.</small>
                  </div>
                  <div class="cv-opcion">
                    <input type="radio" name="motivo" id="protesto" class="minimal"  value='protesto'/>
                    <label for="protesto">Protesto</label>
                    <small>El documento fue protestado; se solicita la fecha y una descripci&oacute;n.</small>
                  </div>

                  <div id="datos_protesto" style="display:none">
                    <div class="cv-grid" style="margin-top:6px;">
                      <div class="cv-campo cv-campo-form cv-full">
                        <label for="fecprotesto">Fecha Protesto</label>
                        <div class="input-group date form_date"  data-date="" data-date-format="dd MM yyyy" data-link-format="yyyy-mm-dd" >
                          <span class="input-group-addon"><span class="fa fa-calendar"></span></span>
                          <input class="form-control" size="16" type="text" readonly name="fecprotesto" id="fecprotesto" value="<?php echo date("d/m/Y");?>" placeholder="dd/mm/aaaa" >
                        </div>
                      </div>
                      <div class="cv-campo cv-campo-form cv-full">
                        <label for="descripcion">Descripci&oacute;n</label>
                        <textarea class="form-control" style="cursor:text;font-weight:400;height:auto;" rows="3" name="descripcion" id="descripcion" placeholder="Descripcion" ></textarea>
                      </div>
                    </div>
                  </div>

                  <input type="hidden" name="movimientoid" value="<?php echo $movimiento->id;?>" >
                  <input type="hidden" name="folio" value="<?php echo $movimiento->folio;?>" >
                  <input type="hidden" name="tipo_movimiento" value="<?php echo $movimiento->tipo_movimiento;?>" >
                  <div style="height:10px;"></div>
                </div><!-- /.cv-card-body -->
                <div class="cv-card-foot">
                  <button type="submit" class="btn btn-cv btn-cv-danger"><i class="fa fa-trash-o"></i>&nbsp; Eliminar</button>
                  <a href="<?php echo base_url();?>payments/conciliacion" class="btn btn-cv btn-cv-volver">Volver</a>
                </div>
              </div>
            </div>

            <div class="col-md-4">
              <div class="cv-card">
                <div class="cv-card-head"><i class="fa fa-info-circle"></i>Antes de continuar</div>
                <div class="cv-card-body">
                  <ul class="cv-ayuda">
                    <li><i class="fa fa-undo" style="color:#dd4b39"></i><b>Error</b> o <b>Reemplazo</b>: se elimina el movimiento y se revierte su efecto en la caja y en las deudas asociadas.</li>
                    <li><i class="fa fa-ban" style="color:#f39c12"></i><b>Protesto</b>: se registra el protesto del documento con la fecha indicada.</li>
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
        startDate: new Date()
    });


  </script>

<script>
$(document).ready(function() {
    $('#basicBootstrapForm').formValidation({
        framework: 'bootstrap',
        excluded: ':disabled',
        icon: {
            valid: 'glyphicon glyphicon-ok',
            invalid: 'glyphicon glyphicon-remove',
            validating: 'glyphicon glyphicon-refresh'
        },
        fields: {
            monto: {
                row: '.form-group',
                validators: {
                    notEmpty: {
                        message: 'Monto es requerido'
                    },
                    regexp: {
                        regexp: /^[0-9]+$/,
                        message: 'Monto s&oacute;lo puede contener n&uacute;meros'
                    },
 

                }
            },            
            porc: {
                row: '.form-group',
                validators: {
                    notEmpty: {
                        message: 'Porcentaje es requerido'
                    },
                    between: {
                        min: 0,
                        max: 100,
                        message: 'El porcentaje debe estar entre 0 y 100'
                    },
                    numeric: {
                        separator: '.',
                        message: 'Monto s&oacute;lo puede contener n&uacute;meros'
                    },

                }
            },
            interes: {
                row: '.form-group',
                validators: {
                    notEmpty: {
                        message: 'Inter&eacute;s Gasto Com&uacute;n es requerido'
                    },
                    between: {
                        min: 0,
                        max: 100,
                        message: 'El porcentaje debe estar entre 0 y 100'
                    },
                    numeric: {
                        separator: '.',
                        message: 'Monto s&oacute;lo puede contener n&uacute;meros'
                    },                  
                }
            }            
        }
    })

});

      $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
          checkboxClass: 'icheckbox_minimal-blue',
          radioClass: 'iradio_minimal-blue'
        });


        //Red color scheme for iCheck
        $('input[type="checkbox"].minimal-red, input[type="radio"].minimal-red').iCheck({
          checkboxClass: 'icheckbox_minimal-red',
          radioClass: 'iradio_minimal-red'
        });
        //Flat red color scheme for iCheck
        $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
          checkboxClass: 'icheckbox_flat-green',
          radioClass: 'iradio_flat-green'
        });

        $('input[type="checkbox"].minimal, input[type="radio"].minimal').on('ifChecked',function(event){
          var fieldid = $(this).attr('id');

          if(fieldid == 'protesto'){
            $('#datos_protesto').show();
          }else{
            $('#datos_protesto').hide()
          }

          // solo presentación: resalta la opción elegida
          $('.cv-opcion').removeClass('cv-activa');
          $(this).closest('.cv-opcion').addClass('cv-activa');

        });

        // solo presentación: toda la tarjeta de la opción es clicable
        $('.cv-opcion').on('click', function(e){
          if($(e.target).closest('label, .iCheck-helper, ins, input').length == 0){
            $(this).find('input[type="radio"]').iCheck('check');
          }
        });


  </script>    
