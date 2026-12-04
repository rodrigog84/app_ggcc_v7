<?php // Parcial del dashboard: panel de últimos abonos. Se carga por AJAX desde main/dashboard_indicadores. ?>
              <div class="db-panel">
                <div class="db-panel-head"><i class="fa fa-download"></i>&Uacute;ltimos Abonos Registrados</div>
                <div class="db-panel-body db-sin-pad">
                  <div class="table-responsive">
                    <table class="db-tabla">
                      <thead>
                        <tr>
                          <th>Propiedad</th>
                          <th style="text-align:right">Monto</th>
                          <th>Estado</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php if(is_array($db_ind) && count($db_ind['ultimos_abonos']) > 0){ ?>
                          <?php foreach ($db_ind['ultimos_abonos'] as $abono_db) { ?>
                            <?php
                              if(is_null($abono_db->fechaconciliacion)){
                                $abono_estado = 'Pendiente Conciliaci&oacute;n'; $abono_clase = 'rojo';
                              }else if(strtotime($abono_db->fechaconciliacion) > strtotime(date('Y-m-d'))){
                                $abono_estado = 'Pendiente Cobro'; $abono_clase = 'ambar';
                              }else{
                                $abono_estado = 'Conciliado'; $abono_clase = 'verde';
                              }
                            ?>
                          <tr>
                            <td><b><?php echo $abono_db->numero; ?></b><span class="db-fecha-mini"><?php echo date('d/m/Y', strtotime($abono_db->fechapago)); ?> &middot; N&deg; <?php echo trackid($abono_db->folio); ?></span></td>
                            <td class="db-monto db-monto-verde">$&nbsp;<?php echo number_format($abono_db->monto,0,".","."); ?></td>
                            <td><span class="db-pill db-pill-<?php echo $abono_clase; ?>"><?php echo $abono_estado; ?></span></td>
                          </tr>
                          <?php } ?>
                        <?php }else{ ?>
                          <tr>
                            <td colspan="3" class="db-vacio"><i class="fa fa-inbox"></i>A&uacute;n no hay abonos registrados</td>
                          </tr>
                        <?php } ?>
                      </tbody>
                    </table>
                  </div>
                </div>
                <div class="db-panel-foot">
                  <a href="<?php echo base_url();?>payments/conciliacion">Ir a Conciliaci&oacute;n <i class="fa fa-arrow-right"></i></a>
                </div>
              </div>
