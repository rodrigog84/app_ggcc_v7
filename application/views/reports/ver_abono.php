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
          <?php endif; ?> 

          <?php if($existe){ ?>
          <div class="cv-hero cv-pos">
            <div class="cv-hero-ico"><i class="fa fa-arrow-down"></i></div>
            <div class="cv-hero-tit">
              <div class="cv-eyebrow">Abono Deuda</div>
              <h2>Per&iacute;odo <?php echo date2string($datos_movimiento->mes,$datos_movimiento->anno);?></h2>
            </div>
            <div class="cv-hero-monto"><small>Monto</small>$&nbsp;<?php echo number_format($datos_movimiento->monto,0,".",".");?></div>
          </div>
          <?php } ?>

          <div class="row">
            <div class="col-md-12">
              <div class="cv-card cv-card-primary">
                <div class="cv-card-head"><i class="fa fa-file-text-o"></i>Detalle del Abono</div>
                  <div class="cv-card-body">
                    <div class="cv-grid">
                      <div class="cv-campo">
                        <label for="monto">Monto</label>
                        <div class="cv-valor" id="monto"><?php echo $existe ? '$&nbsp;'.number_format($datos_movimiento->monto,0,".",".") : $cv_txt('');?></div>
                      </div>
                      <div class="cv-campo">
                        <label for="periodo">Per&iacute;odo</label>
                        <div class="cv-valor" id="periodo"><?php echo $existe ? date2string($datos_movimiento->mes,$datos_movimiento->anno) : $cv_txt('');?></div>
                      </div>
                      <div class="cv-campo">
                        <label for="fechapago">Fecha de Pago</label>
                        <div class="cv-valor" id="fechapago"><?php echo $cv_txt($existe ? $datos_movimiento->fechapago : '');?></div>
                      </div>
                      <div class="cv-campo">
                        <label for="formas_pago">Forma de Pago</label>
                        <div class="cv-valor" id="formas_pago"><?php echo $cv_txt($existe ? $datos_movimiento->forma_pago : '');?></div>
                      </div>
                      <div class="cv-campo">
                        <label for="banco">Banco</label>
                        <div class="cv-valor" id="banco"><?php echo $cv_txt($existe ? $datos_movimiento->banco : '');?></div>
                      </div>
                      <div class="cv-campo">
                        <label for="cheque">Nro. Cheque</label>
                        <div class="cv-valor" id="cheque"><?php echo $cv_txt($existe ? $datos_movimiento->cheque : '');?></div>
                      </div>
                      <div class="cv-campo">
                        <label for="ruttitular">Rut Titular</label>
                        <div class="cv-valor" id="ruttitular"><?php echo $cv_txt($existe && $datos_movimiento->idformapago == 2 && $datos_movimiento->ruttitular != 0 ? format_rut($datos_movimiento->ruttitular.$datos_movimiento->dvtitular) : '');?></div>
                      </div>
                      <div class="cv-campo">
                        <label>Comprobante</label>
                        <div class="cv-valor">
                          <?php if($existe && $datos_movimiento->nombrearchivo != ''){ ?>
                            <a href="<?php echo base_url(); ?>uploads/abonos/<?php echo $datos_movimiento->idpropiedad."/".$datos_movimiento->nombrearchivo; ?>" target="_blank" data-toggle="tooltip" title="Abrir Comprobante"><i class="fa fa-paperclip"></i>&nbsp; Abrir comprobante adjunto</a>
                          <?php }else{ ?>
                            <span class="cv-vacio">Sin archivo adjunto</span>
                          <?php } ?>
                        </div>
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
