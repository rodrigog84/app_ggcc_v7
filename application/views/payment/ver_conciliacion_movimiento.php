<?php get_instance()->load->view('payment/_conc_estilos'); ?>
        <!-- Main content -->
        <section class="content" >
          <?php if(isset($message)): ?>
         <div class="row">
            
                    <div class="alert alert-<?php echo $classmessage; ?> alert-dismissable">
                      <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                      <h4><i class="icon fa <?php echo $icon;?>"></i> Alerta!</h4>
                      <?php echo $message;?>
                    </div>
          </div>
          <br>
          <?php endif; ?>
          <div class="row">
            
            <div class="col-md-12">
              <div class="conc-panel">
                <div class="conc-panel-head">
                  <h3>Detalle Movimientos de Caja <small>Movimientos asociados a la operaci&oacute;n seleccionada</small></h3>
                </div><!-- /.box-header -->

                <div class="conc-panel-body" >
                  <table class="table table-hover conc-table dt-responsive">
                  <thead>
                    <tr>
                      <th>Fecha</th>
                      <th>Descripci&oacute;n</th>
                      <th>Nro. Transacci&oacute;n</th>
                      <th style="text-align:right">Monto</th>
                      <th style="text-align:right">Saldo Contable</th>
                      <th>Estado Conciliaci&oacute;n</th>
                      <th>Fecha Cobro</th>
                      <th style="text-align:right">Ver</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if(count($movimientos) > 0 ){ ?>
                      <?php $saldo_caja = $datoscomunidad->caja; ?>
                      <?php foreach ($movimientos as $movimiento) { ?>
                       <tr >
                        <td class="conc-fecha"><?php echo $movimiento->fechapago;?></td>
                        <td class="conc-glosa"><?php echo $movimiento->glosa;?></td>
                        <td><span class="conc-trans"><?php echo trackid($movimiento->id);?></span></td>
                        <td class="conc-monto <?php echo $movimiento->monto < 0 ? 'conc-neg' : 'conc-pos'; ?>"><?php echo $movimiento->monto < 0 ? '-' : ''; ?>$&nbsp;<?php echo number_format(abs($movimiento->monto),0,".","."); ?></td>
                        <td class="conc-saldo">$&nbsp;<?php echo number_format($saldo_caja,0,".",".");?></td>
                        <td>
                          <?php 
                              $estado = "";
                              $class = "";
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

                              ?>

                              <span class="conc-pill <?php echo $class;?>" id="estado-<?php echo $movimiento->id;?>" ><?php echo $estado; ?></span>
                        </td>
                        <td class="conc-fecha"><?php echo is_null($movimiento->fechaconciliacion) || $movimiento->fechaconciliacion == '' ? '&mdash;' : $movimiento->fechaconciliacion; ?></td>
                        <td class="conc-iconos"><a href="<?php echo base_url(); ?>reports/ver_movimiento/<?php echo $movimiento->id;?>" data-toggle="tooltip" title="Ver Detalle Movimiento"><span class="fa fa-search"></span></a></td>
                      </tr>
                        <?php $saldo_caja -= $movimiento->monto; ?>
                      <?php } ?>
                    <?php } ?>
                  </tbody>

                  </table>
                </div><!-- /.box-body -->
                  <div class="cv-card-foot" style="border-radius:0 0 6px 6px;">
                    <a href="<?php echo base_url(); ?>payments/conciliacion" class="btn btn-cv btn-cv-volver" style="margin-left:0;"><i class="fa fa-arrow-left"></i>&nbsp; Volver</a>
                  </div>                   
              </div>
            </div>
          </div>
          
        </section><!-- /.content -->
