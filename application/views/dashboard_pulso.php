<?php // Parcial del dashboard: tarjetas de indicadores del momento. Se carga por AJAX desde main/dashboard_indicadores. ?>
          <!-- Indicadores del momento -->
          <div class="db-pulso">

            <!-- Abonos del mes -->
            <div class="db-card db-t-verde">
              <div class="db-label">Abonos del mes</div>
              <div class="db-valor">$&nbsp;<?php echo number_format($db_ind['abonos_mes_monto'],0,".","."); ?></div>
              <div class="db-sub">
                <?php echo (int)$db_ind['abonos_mes_num']; ?> abono<?php echo $db_ind['abonos_mes_num'] == 1 ? '' : 's'; ?>
                <?php if(!is_null($db_ind['abonos_var_porc'])){ ?>
                  &middot;
                  <?php if($db_ind['abonos_var_porc'] > 0){ ?><span class="db-up"><i class="fa fa-caret-up"></i> <?php echo $db_ind['abonos_var_porc']; ?>%</span>
                  <?php }else if($db_ind['abonos_var_porc'] < 0){ ?><span class="db-down"><i class="fa fa-caret-down"></i> <?php echo abs($db_ind['abonos_var_porc']); ?>%</span>
                  <?php }else{ ?><span class="db-flat">igual</span><?php } ?>
                  vs igual per&iacute;odo del mes anterior
                <?php } ?>
              </div>
            </div>

            <!-- Movimientos por conciliar -->
            <div class="db-card <?php echo $db_ind['por_conciliar_num'] > 0 ? 'db-t-ambar' : 'db-t-verde'; ?>">
              <div class="db-label">Por conciliar en Banco</div>
              <div class="db-valor"><?php echo (int)$db_ind['por_conciliar_num']; ?> <span style="font-size:14px;font-weight:600;color:#78909c;">movimiento<?php echo $db_ind['por_conciliar_num'] == 1 ? '' : 's'; ?></span></div>
              <div class="db-sub">
                <?php if($db_ind['por_conciliar_num'] > 0){ ?>
                  Pendientes de confirmaci&oacute;n &middot; <a href="<?php echo base_url();?>payments/conciliacion">Ir a Conciliaci&oacute;n</a>
                <?php }else{ ?>
                  <span class="db-up"><i class="fa fa-check-circle"></i> Todo conciliado</span>
                <?php } ?>
              </div>
            </div>

            <!-- Propiedades con deuda -->
            <?php $db_clase_mora = $db_ind['prop_morosas_porc'] >= 50 ? 'rojo' : ($db_ind['prop_morosas_porc'] >= 25 ? 'ambar' : 'verde'); ?>
            <div class="db-card db-t-<?php echo $db_clase_mora; ?>">
              <div class="db-label">Propiedades con deuda</div>
              <div class="db-valor"><?php echo (int)$db_ind['prop_morosas']; ?> <span style="font-size:14px;font-weight:600;color:#78909c;">de <?php echo (int)$db_ind['prop_total']; ?></span></div>
              <div class="db-barra db-barra-<?php echo $db_clase_mora; ?>"><span style="width:<?php echo (int)$db_ind['prop_morosas_porc']; ?>%"></span></div>
              <div class="db-sub"><?php echo (int)$db_ind['prop_morosas_porc']; ?>% de las propiedades &middot; <a href="<?php echo base_url();?>reports/cuentas_impagas">Ver deudas</a></div>
            </div>

            <!-- Último período publicado -->
            <div class="db-card db-t-morado">
              <div class="db-label">&Uacute;ltimo per&iacute;odo publicado</div>
              <?php if(!is_null($db_ind['periodo_nombre'])){ ?>
                <div class="db-valor" style="font-size:20px;"><?php echo $db_ind['periodo_nombre']; ?> <span style="font-size:14px;font-weight:600;color:#78909c;">&middot; <?php echo (int)$db_ind['periodo_porc_pagado']; ?>% pagado</span></div>
                <div class="db-barra"><span style="width:<?php echo (int)$db_ind['periodo_porc_pagado']; ?>%"></span></div>
                <div class="db-sub">
                  <?php if(!is_null($db_ind['periodo_vencimiento'])){ ?>
                    <?php $db_dv = $db_ind['periodo_dias_venc']; ?>
                    <?php if($db_dv > 0){ ?>Vence el <?php echo date('d/m/Y', strtotime($db_ind['periodo_vencimiento'])); ?> (en <?php echo $db_dv; ?> d&iacute;a<?php echo $db_dv == 1 ? '' : 's'; ?>)
                    <?php }else if($db_dv == 0){ ?><span class="db-down">Vence hoy</span>
                    <?php }else{ ?>Venci&oacute; el <?php echo date('d/m/Y', strtotime($db_ind['periodo_vencimiento'])); ?> (hace <?php echo abs($db_dv); ?> d&iacute;a<?php echo abs($db_dv) == 1 ? '' : 's'; ?>)<?php } ?>
                  <?php }else{ ?>
                    $&nbsp;<?php echo number_format($db_ind['periodo_abonado'],0,".","."); ?> de $&nbsp;<?php echo number_format($db_ind['periodo_monto'],0,".","."); ?>
                  <?php } ?>
                </div>
              <?php }else{ ?>
                <div class="db-valor" style="font-size:16px;color:#90a4ae;">Sin per&iacute;odos publicados</div>
              <?php } ?>
            </div>

          </div>
