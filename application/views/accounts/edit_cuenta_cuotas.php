<?php
// Editar cuenta en cuotas. Mismos campos (nombres e ids), validaciones y lógica; solo cambia el diseño.
get_instance()->load->view('payment/_ggcc_estilos');
$e = function ($s) { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); };
?>
        <!-- Main content -->
        <section class="content" >

          <?php if(isset($message)){ get_instance()->load->view('accounts/_cuentas_aviso', array('message' => $message, 'classmessage' => $classmessage, 'icon' => $icon)); } ?>

          <!-- Encabezado -->
          <div class="gg-hero">
            <div class="gg-hero-ico"><i class="fa fa-calendar"></i></div>
            <div class="gg-hero-main">
              <h2 class="gg-hero-tit">Editar Cuenta en Cuotas <small>Documento <?php echo $e($datos_form['documento']); ?></small></h2>
              <div class="gg-hero-sub"><i class="fa fa-building-o"></i><?php echo $e($this->session->userdata('comunidadnombre')); ?></div>
            </div>
            <div class="gg-hero-acc">
              <a href="<?php echo base_url();?>accounts/editar_cuenta" class="gg-btn gg-btn-gris"><i class="fa fa-arrow-left"></i>Volver al listado</a>
            </div>
          </div>

          <div class="gg-panel">
            <!-- form start -->
            <form id="basicBootstrapForm" class="gg-form" action="<?php echo base_url();?>accounts/submit_cuenta_cuotas" method="post" role="form" enctype="multipart/form-data">

              <!-- 1. Documento -->
              <div class="gg-form-sec">
                <div class="gg-form-tit"><span class="gg-paso">1</span>Documento</div>
                <div class='row'>
                  <div class='col-md-6'>
                    <div class="form-group">
                      <label for="proveedor">Proveedor</label>
                      <select name="proveedor" id="proveedor" class="form-control" >
                        <option value="">Seleccione un proveedor</option>
                        <?php foreach ($proveedores as $proveedor) { ?>
                          <?php $proveedorselected = $proveedor->id == $datos_form['proveedor'] ? "selected" : ""; ?>
                          <option value="<?php echo $proveedor->id;?>" <?php echo $proveedorselected;?>><?php echo $e($proveedor->nombre);?></option>
                        <?php } ?>
                      </select>
                    </div>
                  </div>
                  <div class='col-md-6'>
                    <div class="form-group">
                      <label for="tipodoc">Tipo Documento Tributario</label>
                      <select name="tipodoc" id="tipodoc" class="form-control" >
                        <option value="">Seleccione un Tipo de Documento</option>
                        <?php foreach ($tipodoc as $documento) { ?>
                          <?php $documentoselected = $documento->id == $datos_form['tipodoc'] ? "selected" : ""; ?>
                          <option value="<?php echo $documento->id;?>" <?php echo $documentoselected;?> ><?php echo $e($documento->nombre);?></option>
                        <?php } ?>
                      </select>
                    </div>
                  </div>
                </div>

                <div class='row'>
                  <div class='col-md-6'>
                    <div class="form-group">
                      <label for="documento">Nro. Documento</label>
                      <input type="text" class="form-control" name="documento" id="documento" placeholder="Nro. de Documento" value="<?php echo $e($datos_form['documento']); ?>">
                    </div>
                  </div>
                  <div class='col-md-6'>
                    <div class="form-group">
                      <label for="fecdocumento">Fecha Documento</label>
                      <div class="input-group date form_date" data-date="" data-date-format="dd MM yyyy" data-link-format="yyyy-mm-dd" >
                        <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
                        <input class="form-control" size="16" type="text" readonly name="fecdocumento" id="fecdocumento" value="<?php echo $e($datos_form['fecdocumento']); ?>" placeholder="dd/mm/aaaa">
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- 2. Detalle -->
              <div class="gg-form-sec">
                <div class="gg-form-tit"><span class="gg-paso">2</span>Detalle de la cuenta</div>
                <div class='row'>
                  <div class='col-md-6'>
                    <div class="form-group">
                      <label for="concepto">Concepto</label>
                      <?php $label_concepto = ""; ?>
                      <select name="concepto" id="concepto" class="form-control" >
                        <option value="">Seleccione un concepto</option>
                        <?php foreach ($conceptos as $concepto) { ?>
                          <?php if($concepto->idpadre != $label_concepto){
                                  if($label_concepto != ''){
                                      echo "</optgroup>";
                                  }
                                  echo "<optgroup label='". $e($concepto->nombrepadre) . "'>";
                                  $label_concepto = $concepto->idpadre;
                          } ?>
                          <?php $conceptoselected = $concepto->id == $datos_form['concepto'] ? "selected" : ""; ?>
                          <?php if(!($concepto->idpadre == '' && $concepto->hijos > 0)){ ?>
                            <option value="<?php echo $concepto->id;?>" <?php echo $conceptoselected;?> ><?php echo $e($concepto->nombre);?></option>
                          <?php } ?>
                        <?php }
                              if($label_concepto != ''){
                                echo "</optgroup>";
                              } ?>
                      </select>
                    </div>
                  </div>
                  <div class='col-md-6'>
                    <div class="form-group">
                      <label for="monto">Monto</label>
                      <div class="input-group">
                        <span class="input-group-addon">$</span>
                        <input type="text" class="form-control miles" name="monto" id="monto" placeholder="Monto" value="<?php echo $e($datos_form['monto']); ?>" >
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- 3. Cuotas -->
              <div class="gg-form-sec">
                <div class="gg-form-tit"><span class="gg-paso">3</span>Cuotas y vencimiento</div>
                <div class='row'>
                  <div class='col-md-6'>
                    <div class="form-group">
                      <label for="numcuotas">N&uacute;mero Cuotas</label>
                      <select name="numcuotas" id="numcuotas" class="form-control" >
                        <option value="">Seleccione N&uacute;mero de Cuotas</option>
                        <?php for($i=2;$i<=18;$i++){ ?>
                          <?php $numcuotas_selected = $i == $datos_form['numcuotas'] ? 'selected' : ''; ?>
                          <option value="<?php echo $i; ?>" <?php echo $numcuotas_selected;?>><?php echo $i; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                  </div>
                  <div class='col-md-6'>
                    <div class="form-group">
                      <label for="montocuota">Monto Cuota Aprox.</label>
                      <div class="input-group">
                        <span class="input-group-addon">$</span>
                        <input type="text" class="form-control" name="montocuota" id="montocuota" placeholder="Monto Cuota" readonly="">
                      </div>
                    </div>
                  </div>
                </div>

                <div class='row'>
                  <div class='col-md-6'>
                    <div class="form-group">
                      <label for="fecvencimiento">Fecha Vencimiento</label>
                      <div class="input-group date form_date" data-date="" data-date-format="dd MM yyyy" data-link-format="yyyy-mm-dd" >
                        <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
                        <input class="form-control" size="16" type="text" readonly name="fecvencimiento" id="fecvencimiento" value="<?php echo $e($datos_form['fecvencimiento']); ?>" placeholder="dd/mm/aaaa">
                      </div>
                    </div>
                  </div>
                  <div class='col-md-6'>
                    <div class="form-group">
                      <label for="formapagotxt">Forma de Pago</label>
                      <input type="text" name="formapagotxt" id="formapagotxt" class="form-control" value="Gasto Com&uacute;n" readonly>
                      <input type="hidden" name="formapago" id="formapago" class="form-control" value="gc">
                    </div>
                  </div>
                </div>
              </div>

              <!-- 4. Descripción y comprobante -->
              <div class="gg-form-sec">
                <div class="gg-form-tit"><span class="gg-paso">4</span>Descripci&oacute;n y comprobante</div>
                <div class='row'>
                  <div class='col-md-6'>
                    <div class="form-group">
                      <label for="descripcion">Descripci&oacute;n</label>
                      <textarea class="form-control" rows="3" name="descripcion" id="descripcion" placeholder="Descripcion" style="height:auto;"><?php echo $e($datos_form['descripcion']); ?></textarea>
                    </div>
                  </div>
                  <div class='col-md-6'>
                    <div class="form-group">
                      <label for="userfile">Adjuntar Comprobante <span style="text-transform:none;letter-spacing:0;color:#b0bec5;">(opcional)</span></label>
                      <div class="gg-file">
                        <input type="file" id="userfile" name="userfile">
                        <?php if($datos_form['nombrearchivo'] != ''){ ?>
                          <div style="margin-top:10px;"><a class="gg-link" href="<?php echo base_url(); ?>uploads/cuentas/<?php echo $this->session->userdata('comunidadid')."/".$datos_form['nombrearchivo'];?>" target="_blank" data-toggle="tooltip" title="Abrir Comprobante"><i class="fa fa-paperclip"></i> Ver comprobante actual</a></div>
                        <?php } ?>
                      </div>
                    </div>
                  </div>
                </div>
                <input type="hidden" name="cuotas" id="cuotas" value='cc' />
                <input type="hidden" name="idcuenta" id="idcuenta" value="<?php echo $e($datos_form['idcuenta']); ?>" >
              </div>

              <div class="gg-form-pie">
                <button type="submit" class="gg-btn gg-btn-primario"><i class="fa fa-check"></i>Guardar cambios</button>
                <a href="javascript:history.back(1)" class="gg-btn gg-btn-gris">Volver</a>
              </div>
            </form>
          </div><!-- /.gg-panel -->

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
    });

  </script>

<script>
$(document).ready(function() {
    calcula_cuota();
    $('#basicBootstrapForm').formValidation({
        framework: 'bootstrap',
        icon: {
            valid: 'glyphicon glyphicon-ok',
            invalid: 'glyphicon glyphicon-remove',
            validating: 'glyphicon glyphicon-refresh'
        },
        fields: {
            proveedor: {
                row: '.form-group',
                validators: {
                    notEmpty: {
                        message: 'Proveedor es requerido'
                    }
                }
            },
            tipodoc: {
                row: '.form-group',
                validators: {
                    notEmpty: {
                        message: 'Tipo de documento es requerido'
                    }
                }
            },            
            documento: {
                row: '.form-group',
                validators: {
                    notEmpty: {
                        message: 'Documento es requerido'
                    },
                    regexp: {
                        regexp: /^[0-9]+$/,
                        message: 'Nro. Documento s&oacute;lo puede contener n&uacute;meros'
                    },
                    // The bank validator doesn't have any option
                    blank: {}                                    

                }
            },
            concepto: {
                row: '.form-group',
                validators: {
                    notEmpty: {
                        message: 'Concepto es requerido'
                    }                  
                }
            },
            monto: {
                row: '.form-group',
                validators: {
                    notEmpty: {
                        message: 'Monto es requerido'
                    },
                    /*regexp: {
                        regexp: /^[0-9]+$/,
                        message: 'Monto s&oacute;lo puede contener n&uacute;meros'
                    } */                   

                }
            },

            numcuotas: {
                row: '.form-group',
                validators: {
                    notEmpty: {
                        message: 'N&uacute;mero de cuotas es requerido'
                    }
                }
            }, 


            descripcion: {
                row: '.form-group',
                validators: {
                    stringLength: {
                        min: 0,
                        max: 150,
                        message: 'Descripci&oacute;n puede tener hasta 150 caracteres'
                    }
                }
            },             
        }
    })
    .on('success.form.fv', function(e) { /**** VALIDAR EN SERVIDOR VIA AJAX ******/
        // Prevent default form submission
        e.preventDefault();

        var $form = $(e.target),                    // The form instance
            fv    = $form.data('formValidation');   // FormValidation instance

        // Send data to back-end
        $.ajax({
            type: "POST",
            url: '<?php echo base_url();?>accounts/validate_cuenta_cuotas',
            data: $form.serialize(),
            dataType: 'json'
        }).success(function(response) {
            // We will display the messages from server if they're available

            // If there is error returned from server

              if (response.result === 'error') {
                  //console.log(response.fields);
                  for (var field in response.fields) {

                      fv
                          // Show the custom message
                          .updateMessage(field, 'blank', response.fields[field])
                          // Set the field as invalid
                          .updateStatus(field, 'INVALID', 'blank');
                  }
              } else {
                  // Do whatever you want here
                  // such as showing a modal ...
                  fv.defaultSubmit();
              }            
        });
    })
    .find('.miles').mask('000.000.000.000.000', {reverse: true});        

});

  $('.miles').keypress(function(event){
    if ((event.keyCode < 48)||(event.keyCode > 57)){
      event.preventDefault();
    } 
  })    


$('#numcuotas').on('change',function(){
    calcula_cuota();
  })


$('#monto').on('input',function(){
    calcula_cuota();
  })


function calcula_cuota(){

  if($("#numcuotas").val() != ""  && $('#monto').val() != ""){
    //var monto = $('#monto').val();
    monto = parseInt(replaceAll($('#monto').val(),".",""));
    montocuota = parseInt(monto/parseInt($("#numcuotas").val()));
    $("#montocuota").val(number_format(montocuota,0,".","."));
  }else{
    if($('#monto').val() != ""){
      monto = parseInt(replaceAll($('#monto').val(),".",""));
      $("#montocuota").val(number_format(monto,0,".","."));
    }else{
      $("#montocuota").val('');  
    }
    
  }

}          
</script>  