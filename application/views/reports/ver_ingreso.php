<?php get_instance()->load->view('payment/_conc_estilos'); ?>
<?php
  // Escapa el texto sin volver a codificar entidades HTML ya guardadas; vacío => guion
  $cv_txt = function($v){ $v = trim((string)$v); return $v === '' ? '<span class="cv-vacio">&mdash;</span>' : htmlspecialchars($v, ENT_QUOTES, 'UTF-8', false); };
?>
        <!-- Main content -->
        <section class="content" >
        <?php if(isset($message)): ?>
         <div class="row">
            <div class="col-md-12">
                    <div class="alert alert-<?php echo $classmessage; ?> alert-dismissable">
                      <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                      <h4><i class="icon fa <?php echo $icon;?>"></i> Alerta!</h4>
                      <?php echo $message;?>
                    </div>
            </div>
          </div>
          <br>
          <?php endif; ?>                 

          <?php if($existe){ ?>
          <div class="cv-hero cv-pos">
            <div class="cv-hero-ico"><i class="fa fa-arrow-down"></i></div>
            <div class="cv-hero-tit">
              <div class="cv-eyebrow">Ingreso</div>
              <h2><?php echo $cv_txt($ingreso->proveedor);?></h2>
            </div>
            <div class="cv-hero-monto"><small>Monto</small>$&nbsp;<?php echo number_format($ingreso->monto,0,'.','.');?></div>
          </div>
          <?php } ?>

          <div class="row">
            
            <div class="col-md-12">

              <div class="cv-card cv-card-primary">
                <div class="cv-card-head"><i class="fa fa-file-text-o"></i>Detalle del Ingreso</div>
                <div class="cv-card-body">
                  <div class="cv-grid">
                    <div class="cv-campo">
                      <label for="proveedor">Proveedor</label>
                      <div class="cv-valor" id="proveedor"><?php echo $cv_txt($existe ? $ingreso->proveedor : '');?></div>
                    </div>
                    <div class="cv-campo">
                      <label for="tipodoctrib">Tipo Documento Tributario</label>
                      <div class="cv-valor" id="tipodoctrib"><?php echo $cv_txt($existe ? $ingreso->tipodocumentotributario : '');?></div>
                    </div>
                    <div class="cv-campo">
                      <label for="nrodocumento">Nro. Documento</label>
                      <div class="cv-valor" id="nrodocumento"><?php echo $cv_txt($existe ? $ingreso->nrodocumento : '');?></div>
                    </div>
                    <div class="cv-campo">
                      <label for="fechadoc">Fecha Documento</label>
                      <div class="cv-valor" id="fechadoc"><?php echo $cv_txt($existe ? $ingreso->fecdocumento : '');?></div>
                    </div>
                    <div class="cv-campo">
                      <label for="concepto">Concepto</label>
                      <div class="cv-valor" id="concepto"><?php echo $cv_txt($existe ? $ingreso->concepto : '');?></div>
                    </div>
                    <div class="cv-campo">
                      <label for="monto">Monto</label>
                      <div class="cv-valor" id="monto"><?php echo $existe ? '$&nbsp;'.number_format($ingreso->monto,0,'.','.') : $cv_txt('');?></div>
                    </div>
                    <div class="cv-campo">
                      <label for="fecvencimiento">Fecha Vencimiento</label>
                      <div class="cv-valor" id="fecvencimiento"><?php echo $cv_txt($existe ? $ingreso->fecvencimiento : '');?></div>
                    </div>
                    <div class="cv-campo">
                      <label for="descripcion">Descripci&oacute;n</label>
                      <div class="cv-valor" id="descripcion" style="white-space:pre-line;"><?php echo $cv_txt($existe ? $ingreso->descripcion : '');?></div>
                    </div>
                  </div>
                  <div style="height:10px;"></div>
                </div><!-- /.cv-card-body -->

                <div class="cv-card-foot">
                  <a href="javascript:history.back(1)" class="btn btn-cv btn-cv-volver" style="margin-left:0;"><i class="fa fa-arrow-left"></i>&nbsp; Volver</a>
                </div>

              </div><!-- /.cv-card -->

            </div>
          </div>
        </section><!-- /.content -->
