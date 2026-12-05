<?php
// Agregar / editar proveedor. Mismos campos (nombres e ids), validaciones y logica; solo cambia el diseno.
get_instance()->load->view('payment/_ggcc_estilos');
$e = function ($s) { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); };
$editando = $datos_form['idproveedor'] > 0;
?>
        <!-- Main content -->
        <section class="content" >

          <!-- Encabezado -->
          <div class="gg-hero">
            <div class="gg-hero-ico"><i class="fa <?php echo $editando ? 'fa-pencil' : 'fa-plus'; ?>"></i></div>
            <div class="gg-hero-main">
              <h2 class="gg-hero-tit"><?php echo $editando ? 'Editar Proveedor' : 'Agregar Proveedor'; ?> <small><?php echo $editando ? $e($datos_form['nombre']) : 'Nuevo proveedor de la comunidad'; ?></small></h2>
              <div class="gg-hero-sub"><i class="fa fa-building-o"></i><?php echo $e($this->session->userdata('comunidadnombre')); ?></div>
            </div>
            <div class="gg-hero-acc">
              <a href="<?php echo base_url();?>admins/admin_proveedor" class="gg-btn gg-btn-gris"><i class="fa fa-arrow-left"></i>Volver al listado</a>
            </div>
          </div>

          <div class="gg-panel">
            <!-- form start -->
            <form id="basicBootstrapForm" class="gg-form" action="<?php echo base_url();?>admins/submit_proveedor" method="post">

              <div class="gg-form-sec">
                <div class="gg-form-tit"><span class="gg-paso"><i class="fa fa-truck"></i></span>Datos del proveedor</div>
                <div class="row">
                  <div class="col-md-12">
                    <div class="form-group">
                      <label for="proveedor">Proveedor</label>
                      <input type="text" class="form-control" name="proveedor" id="proveedor" placeholder="Ingrese Nombre Proveedor" value="<?php echo $e($datos_form['nombre']); ?>" >
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-4">
                    <div class="form-group">
                      <label for="rut">Rut</label>
                      <input type="text" class="form-control" name="rut" id="rut" placeholder="Ingrese Rut" value="<?php echo $e($datos_form['rut']); ?>" >
                    </div>
                  </div>
                  <div class="col-md-8">
                    <div class="form-group">
                      <label for="direccion">Direcci&oacute;n</label>
                      <input type="text" class="form-control" name="direccion" id="direccion" placeholder="Ingrese Direcci&oacute;n" value="<?php echo $e($datos_form['direccion']); ?>" >
                    </div>
                  </div>
                </div>
              </div>

              <div class="gg-nota"><i class="fa fa-info-circle"></i><span>El RUT se valida con su d&iacute;gito verificador y se formatea autom&aacute;ticamente (ej. 76.123.456-7).</span></div>

              <input type="hidden" name="idproveedor" value="<?php echo $e($datos_form['idproveedor']); ?>" >
              <div class="gg-form-pie">
                <button type="submit" class="gg-btn gg-btn-primario"><i class="fa fa-check"></i><?php echo $editando ? 'Guardar cambios' : 'Agregar'; ?></button>
                <a href="<?php echo base_url();?>admins/admin_proveedor" class="gg-btn gg-btn-gris">Volver</a>
              </div>
            </form>
          </div><!-- /.gg-panel -->
        </section><!-- /.content -->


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

<script>
$(document).ready(function() {
     FormValidation.Validator.validateRut = {
        validate: function(validator, $field, options) {
          var validador = true;
          $field.Rut();
          var rut = $field.val();
          var cleanRut = replaceAll(rut,".","");
          var cleanRut = replaceAll(cleanRut,"-","");
          if(VerificaRut(cleanRut)){
              return true;

          }else{
              return {
                  valid : false
              }

          }


        }
    };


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
            rut: {
                row: '.form-group',
                validators: {
                    notEmpty: {
                        message: 'Rut Proveedor es requerido'
                    },
                    stringLength: {
                        min: 0,
                        max: 12,
                        message: 'El largo del Rut es Incorrecto'
                    },
                    validateRut: {
                      message: 'Rut Incorrecto'
                    }

                }
            },  
            direccion: {
                row: '.form-group',
                validators: {
                    notEmpty: {
                        message: 'Direcci&oacute;n es requerida'
                    }
                }
            }
        }
    })

});
</script>  
