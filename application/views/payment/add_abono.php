<?php
// Formulario "Abonar deuda" de una propiedad. Mismos campos (nombres e ids), validaciones y lógica; solo cambia el diseño.
get_instance()->load->view('payment/_ggcc_estilos');
$e = function ($s) { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); };
$con_deuda = $datosdeuda->saldo_publicado > 0;
$num_periodos = count($datosperiodo);
?>
        <!-- Main content -->
        <section class="content" >

          <!-- Encabezado -->
          <div class="gg-hero">
            <div class="gg-hero-ico"><i class="fa fa-money"></i></div>
            <div class="gg-hero-main">
              <h2 class="gg-hero-tit">Abonar Deuda <small>Propiedad Nro <?php echo $e($datosdeuda->numero); ?></small></h2>
              <div class="gg-hero-sub"><i class="fa fa-user"></i>Responsable: <b><?php echo $e($datosdeuda->responsable); ?></b></div>
            </div>
            <div class="gg-hero-acc">
              <a href="<?php echo base_url(); ?>payments/abonar_ggcc" class="gg-btn gg-btn-gris"><i class="fa fa-arrow-left"></i>Volver al listado</a>
            </div>
          </div>

          <!-- Indicadores -->
          <div class="gg-kpis" style="grid-template-columns: repeat(2, 1fr);">
            <div class="gg-kpi <?php echo $con_deuda ? 'gg-kpi-deuda' : 'gg-kpi-aldia'; ?>">
              <i class="fa fa-dollar gg-kpi-ico"></i>
              <div class="gg-kpi-label">Deuda actual</div>
              <div class="gg-kpi-valor">$ <?php echo number_format($con_deuda ? $datosdeuda->saldo_publicado : 0, 0, ".", "."); ?></div>
              <div class="gg-kpi-sub"><?php echo $con_deuda ? 'Saldo publicado pendiente de pago' : 'La propiedad no tiene deuda pendiente'; ?></div>
            </div>
            <div class="gg-kpi <?php echo $num_periodos > 0 ? 'gg-kpi-ambar' : 'gg-kpi-verde'; ?>">
              <i class="fa fa-calendar-check-o gg-kpi-ico"></i>
              <div class="gg-kpi-label">Per&iacute;odos con deuda</div>
              <div class="gg-kpi-valor"><?php echo $num_periodos; ?></div>
              <div class="gg-kpi-sub"><?php echo $num_periodos > 0 ? 'Per&iacute;odos publicados con saldo' : 'Sin per&iacute;odos pendientes'; ?></div>
            </div>
          </div>

          <div class="gg-panel">
            <div class="gg-panel-head">
              <h3><i class="fa fa-pencil-square-o"></i>Registrar abono</h3>
            </div>

            <!-- form start -->
            <form id="basicBootstrapForm" class="gg-form" action="<?php echo base_url();?>payments/submit_abono" method="post" role="form"  enctype="multipart/form-data">

              <div class="gg-nota"><i class="fa fa-info-circle"></i><span>El abono queda registrado como <b>pendiente de confirmaci&oacute;n</b> hasta que se concilie en el m&oacute;dulo Banco; en ese momento se env&iacute;a el comprobante confirmado al propietario.</span></div>

              <!-- 1. Monto -->
              <div class="gg-form-sec">
                <div class="gg-form-tit"><span class="gg-paso">1</span>Monto a abonar</div>

                <div class="gg-total-box">
                  <div class="gg-total-txt">Marca esta opci&oacute;n para <b>pagar la deuda total</b> de la propiedad (se aplica a todos los per&iacute;odos).</div>
                  <div class="form-group" style="margin:0;">
                    <label for="pagototal" style="display:inline-block;margin:0 8px 0 0;">Pago Deuda Total</label>
                    <input type="checkbox" name="pagototal" id="pagototal" class="minimal" <?php echo $datosdeuda->saldo_publicado <= 0 ? 'disabled' : ''; ?>/>
                  </div>
                </div>

                <div class='row'>
                  <div class='col-md-6'>
                    <div class="form-group">
                      <label for="monto">Monto</label>
                      <div class="input-group">
                        <span class="input-group-addon">$</span>
                        <input type="text" id="monto" name="monto" class="form-control miles" placeholder="Deuda Actual: <?php echo $datosdeuda->saldo_publicado > 0 ? "$ ".number_format($datosdeuda->saldo_publicado,0,".",".") : 0;?>">
                      </div>
                    </div>
                  </div>
                  <div class='col-md-6'>
                    <div class="form-group">
                      <label for="periodo">Per&iacute;odo</label>
                      <select name="periodo" id="periodo" class="form-control" <?php echo $datosdeuda->saldo_publicado <= 0 ? 'disabled' : ''; ?> >
                        <option value=""> <?php echo $datosdeuda->saldo_publicado <= 0 ? 'Sin Per&iacute;odos con deuda' : 'Seleccione Periodo'; ?></option>
                        <?php $selected = false; ?>
                        <?php foreach($datosperiodo as $key => $periodo){ ?>

                          <?php
                              // Establecer el último período como seleccionado
                              if ($key === count($datosperiodo) - 1) {
                                  $selected = true;
                              }
                          ?>

                        <option value="<?php echo $periodo->id;?>" <?php echo $selected ? 'selected' : ''; ?>><?php echo date2string($periodo->mes,$periodo->anno)." : $ ".number_format($periodo->saldo,0,".",".");?></option>
                        <?php $selected = false; ?>
                        <?php } ?>
                      </select>
                    </div>
                  </div>
                </div>
              </div>

              <!-- 2. Pago -->
              <div class="gg-form-sec">
                <div class="gg-form-tit"><span class="gg-paso">2</span>Datos del pago</div>
                <div class='row'>
                  <div class='col-md-6'>
                    <div class="form-group">
                      <label for="fechapago">Fecha de Pago</label>
                      <div class="input-group date form_date"  data-date="" data-date-format="dd MM yyyy" data-link-format="yyyy-mm-dd" >
                        <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
                        <input class="form-control" size="16" type="text" readonly name="fechapago"  value="<?php echo date("d/m/Y"); ?>" placeholder="dd/mm/aaaa">
                      </div>
                    </div>
                  </div>
                  <div class='col-md-6'>
                    <div class="form-group">
                      <label for="formas_pago">Forma de Pago</label>
                      <select name="formas_pago" id="formas_pago" class="form-control">
                        <option value="">Seleccione Forma de Pago</option>
                        <?php foreach($formas_pago as $forma_pago){ ?>
                        <option value="<?php echo $forma_pago->id;?>"><?php echo $forma_pago->nombre;?></option>
                        <?php } ?>
                      </select>
                    </div>
                  </div>
                </div>
              </div>

              <!-- 3. Medio de pago -->
              <div class="gg-form-sec">
                <div class="gg-form-tit"><span class="gg-paso">3</span>Detalle del medio de pago <small>Se habilita seg&uacute;n la forma de pago elegida</small></div>
                <div class='row'>
                  <div class='col-md-6'>
                    <div class="form-group">
                      <label for="banco">Banco</label>
                      <select name="banco" id="banco" class="form-control" disabled>
                        <option value="">Seleccione Banco</option>
                        <?php foreach($bancos as $banco){ ?>
                        <option value="<?php echo $banco->id;?>"><?php echo $banco->nombre;?></option>
                        <?php } ?>
                      </select>
                    </div>
                  </div>
                  <div class='col-md-6'>
                    <div class="form-group">
                      <label for="cheque">Nro. Cheque</label>
                      <input type="text" id="cheque" name="cheque" class="form-control" placeholder="Nro. Cheque" disabled>
                    </div>
                  </div>
                </div>

                <div class='row'>
                  <div class='col-md-6'>
                    <div class="form-group">
                      <label for="ruttitular">Rut Titular</label>
                      <input type="text" id="ruttitular" name="ruttitular" class="form-control" placeholder="Rut Titular" disabled>
                    </div>
                  </div>
                  <div class='col-md-6'>
                    <div class="form-group">
                      <label for="fechadeposito">Fecha de Dep&oacute;sito</label>
                      <div class="input-group date "  data-date="" data-date-format="dd MM yyyy" data-link-format="yyyy-mm-dd" id="div_fec_deposito">
                        <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
                        <input class="form-control" size="16" type="text" readonly name="fechadeposito"  id="fechadeposito" value="" placeholder="dd/mm/aaaa" >
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- 4. Comprobante -->
              <div class="gg-form-sec">
                <div class="gg-form-tit"><span class="gg-paso">4</span>Comprobante <small>Opcional</small></div>
                <div class='row'>
                  <div class='col-md-6'>
                    <div class="form-group">
                      <label for="userfile">Archivo del comprobante</label>
                      <div class="gg-file">
                        <input type="file" id="userfile" name="userfile">
                      </div>
                    </div>
                  </div>
                </div>

                <input type="hidden" id="numero" name="numero" value="<?php echo $datosdeuda->numero;?>">
                <input type="hidden" id="idpropiedad" name="idpropiedad" value="<?php echo $datosdeuda->id;?>">
                <input type="hidden" id="deudatotal" name="deudatotal" value="<?php echo $datosdeuda->saldo_publicado;?>">
                <input type="hidden" id="form_token" name="form_token" value="<?php echo $form_token;?>">
              </div>

              <div class="gg-form-pie">
                <button type="submit" id="btn_abonar" class="gg-btn gg-btn-primario"><i class="fa fa-check"></i>Abonar</button>
                <a href="<?php echo base_url();?>payments/abonar_ggcc" class="gg-btn gg-btn-gris">Volver</a>
              </div>
            </form>
          </div><!-- /.gg-panel -->

        </section><!-- /.content -->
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
    });



</script> 

<script>
        //iCheck for checkbox and radio inputs
        $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
          checkboxClass: 'icheckbox_minimal-blue',
          radioClass: 'iradio_minimal-blue'
        });

</script>
<script>
$("#pagototal").on('ifChecked',function(event){
  $('#basicBootstrapForm').formValidation('updateStatus', 'monto','NOT_VALIDATED'); //quita validacion
  $('#basicBootstrapForm').formValidation('updateStatus', 'periodo','NOT_VALIDATED'); //quita validacion
   $("#monto").val('');
   $("#monto").prop('disabled',true);
   //$("#monto").val($("#deudatotal").val());
   $("#periodo").prop('disabled',true);


});


$("#pagototal").on('ifUnchecked',function(event){
   $("#monto").prop('disabled',false);
   //$("#monto").val('');
   $("#periodo").prop('disabled',false);
   //$('#basicBootstrapForm').formValidation('updateStatus', 'monto','NOT_VALIDATED'); //quita validacion
});


</script>
<script>
$("#formas_pago").on('change',function(event){
  $("#banco").prop('selectedIndex', 0);
  $("#cheque").val('');
  $("#ruttitular").val('');  

  if($(this).val() == 1){ // Transferencia
    $('#basicBootstrapForm').formValidation('updateStatus', 'cheque','NOT_VALIDATED'); //quita validacion
    $('#basicBootstrapForm').formValidation('updateStatus', 'ruttitular','NOT_VALIDATED'); //quita validacion

    $("#banco").prop("disabled",false);
    $("#cheque").prop("disabled",true);
    $("#ruttitular").prop("disabled",true);
    $("#div_fec_deposito").removeClass("form_date");  
    $('#div_fec_deposito').datetimepicker('remove');  
    $('#fechadeposito').val('');
    //$("#div_fec_deposito").datetimepicker('destroy');
    //$('#div_fec_deposito').date("DateTimePicker").destroy();
  }else if($(this).val() == 2){    // cheque
    $("#banco").prop("disabled",false);
    $("#cheque").prop("disabled",false);
    $("#ruttitular").prop("disabled",false);    

    $("#div_fec_deposito").addClass("form_date");    
    $("#div_fec_deposito").datetimepicker({
        format: "dd/mm/yyyy",
        autoclose: true,
        todayBtn: true,
        pickerPosition: "bottom-left",
        weekStart: true,
        startView: 2,
        minView: 2,
        forceParse: 0,
        language:  'es',     
    });

    $('#fechadeposito').val(moment().format('DD/MM/YYYY'));


  }else{ // efectivo y transbank
    $('#basicBootstrapForm').formValidation('updateStatus', 'banco','NOT_VALIDATED'); //quita validacion
    $('#basicBootstrapForm').formValidation('updateStatus', 'cheque','NOT_VALIDATED'); //quita validacion
    $('#basicBootstrapForm').formValidation('updateStatus', 'ruttitular','NOT_VALIDATED'); //quita validacion

    
    $("#banco").prop("disabled",true);
    $("#cheque").prop("disabled",true);
    $("#ruttitular").prop("disabled",true);    
    if($(this).val() == 3){ // EFECTIVO
      $("#div_fec_deposito").addClass("form_date");    
      $("#div_fec_deposito").datetimepicker({
          format: "dd/mm/yyyy",
          autoclose: true,
          todayBtn: true,
          pickerPosition: "bottom-left",
          weekStart: true,
          startView: 2,
          minView: 2,
          forceParse: 0,
          language:  'es',     
      });  

      $('#fechadeposito').val(moment().format('DD/MM/YYYY'));
    }else if($(this).val() == 4)  {
      $("#div_fec_deposito").removeClass("form_date");  
      $('#div_fec_deposito').datetimepicker('remove');  
      $('#fechadeposito').val('');
    }else{
      $("#div_fec_deposito").removeClass("form_date");  
      $('#div_fec_deposito').datetimepicker('remove');  
      $('#fechadeposito').val('');      
    }
  }
});


</script>

<script>
$(document).ready(function() {
   // $("#div_fec_deposito").datetimepicker('destroy');

     FormValidation.Validator.validateRut = {
        validate: function(validator, $field, options) {
          var validador = true;
          $field.Rut();
          var rut = $field.val();
          if(rut != ''){ // se valida sólo si ingresa datos
            var cleanRut = replaceAll(rut,".","");
            var cleanRut = replaceAll(cleanRut,"-","");
            if(VerificaRut(cleanRut)){
                return true;

            }else{
                return {
                    valid : false
                }
            }

          }else{
              return true;
          }

        }
    };  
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
                   /* regexp: {
                        regexp: /^[0-9]+$/i,
                        message: 'Monto s&oacute;lo puede contener n&uacute;meros'
                    }*/                 
                }
            },
            periodo: {
                row: '.form-group',
                validators: {
                    notEmpty: {
                        message: 'Per&iacute;odo es requerido'
                    }              
                }
            },   
            formas_pago: {
                row: '.form-group',
                validators: {
                    notEmpty: {
                        message: 'Forma de Pago es requerido'
                    }              
                }
            },               
            banco: {
                row: '.form-group',
                validators: {
                    notEmpty: {
                        message: 'Banco es requerido'
                    }              
                }
            },  
            cheque: {
                row: '.form-group',
                validators: {
                    notEmpty: {
                        message: 'Cheque es requerido'
                    }              
                }
            }, 
            ruttitular: {
                row: '.form-group',
                validators: {
                   /* notEmpty: {
                        message: 'Rut Titular es requerido'
                    },*/
                    stringLength: {
                        min: 0,
                        max: 12,
                        message: 'El largo del Rut es Incorrecto'
                    },
                    validateRut: {
                      message: 'Rut Incorrecto'
                    }

                }
            }                           
        }
    })
    .on('success.form.fv', function(e) {
        // formulario válido: se bloquea el botón para que un doble clic no envíe (y registre) el abono dos veces
        $('#btn_abonar').prop('disabled', true).text('Registrando...');
    })
    .find('.miles').mask('000.000.000.000.000', {reverse: true});  

});


  $('.miles').keypress(function(event){
    if ((event.keyCode < 48)||(event.keyCode > 57)){
      event.preventDefault();
    } 
  })  

</script>   
<script language="Javascript">
  
  function VerificaRut(rut) {
    if (rut.toString().trim() != '') {
      
        var caracteres = new Array();
        var serie = new Array(2, 3, 4, 5, 6, 7);
        var dig = rut.toString().substr(rut.toString().length - 1, 1);
        rut = rut.toString().substr(0, rut.toString().length - 1);
        for (var i = 0; i < rut.length; i++) {
            caracteres[i] = parseInt(rut.charAt((rut.length - (i + 1))));
        }
 
        var sumatoria = 0;
        var k = 0;
        var resto = 0;
 
        for (var j = 0; j < caracteres.length; j++) {
            if (k == 6) {
                k = 0;
            }
            sumatoria += parseInt(caracteres[j]) * parseInt(serie[k]);
            k++;
        }
 
        resto = sumatoria % 11;
        dv = 11 - resto;
 
        if (dv == 10) {
            dv = "K";
        }
        else if (dv == 11) {
            dv = 0;
        }

        if (dv.toString().trim().toUpperCase() == dig.toString().trim().toUpperCase())
            return true;
        else
            return false;
    }
    else {
        return false;
    }
  }


function replaceAll( text, busca, reemplaza ){
  while (text.toString().indexOf(busca) != -1)
      text = text.toString().replace(busca,reemplaza);
  return text;
}


</script>

