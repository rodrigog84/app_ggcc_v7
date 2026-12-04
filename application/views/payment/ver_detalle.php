<?php
// Detalle de un gasto común (por ítems y cobros individuales). Mismos datos y cálculos; solo cambia el diseño.
get_instance()->load->view('payment/_ggcc_estilos');
$e = function ($s) { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); };

$total_final = $muestra_saldo == 1 ? $totalggcc->monto + $saldoanterior : $totalggcc->monto;
$num_items = count($datosdetalle) + count($datosindividual) + ($muestra_saldo == 1 ? 1 : 0);
?>
        <section class="content" >

          <!-- Encabezado -->
          <div class="gg-hero">
            <div class="gg-hero-ico"><i class="fa fa-file-text-o"></i></div>
            <div class="gg-hero-main">
              <h2 class="gg-hero-tit">Detalle GGCC <small>Gasto Com&uacute;n</small></h2>
              <div class="gg-chips">
                <span class="gg-chip"><i class="fa fa-list-ol"></i><?php echo $num_items; ?> <?php echo $num_items == 1 ? '&iacute;tem' : '&iacute;tems'; ?></span>
                <?php if ($muestra_saldo == 1) { ?><span class="gg-chip"><i class="fa fa-history"></i>Incluye saldo anterior</span><?php } ?>
              </div>
            </div>
            <div class="gg-hero-acc">
              <a href="javascript:history.back(1)" class="gg-btn gg-btn-gris"><i class="fa fa-arrow-left"></i>Volver</a>
            </div>
          </div>

          <!-- Total -->
          <div class="gg-kpis">
            <div class="gg-kpi gg-kpi-morado" style="grid-column: 1 / -1;">
              <i class="fa fa-calculator gg-kpi-ico"></i>
              <div class="gg-kpi-label">Total Gasto Com&uacute;n</div>
              <div class="gg-kpi-valor">$ <?php echo number_format($total_final, 0, ".", "."); ?></div>
              <div class="gg-kpi-sub"><?php echo $muestra_saldo == 1 ? 'Gasto del per&iacute;odo m&aacute;s saldo anterior' : 'Suma de todos los &iacute;tems del per&iacute;odo'; ?></div>
            </div>
          </div>

          <!-- Detalle -->
          <div class="gg-panel">
            <div class="gg-panel-head">
              <h3><i class="fa fa-th-list"></i>Detalle GGCC</h3>
            </div>
            <div class="gg-panel-body">
              <div class="table-responsive">
                <table class="table gg-table">
                  <thead>
                    <tr>
                      <th style="width: 10px">#</th>
                      <th>Item</th>
                      <th>Descripci&oacute;n</th>
                      <th>Consumo</th>
                      <th>Consumo Edificio</th>
                      <th class="gg-num">Monto Unidad</th>
                      <th class="gg-num">Monto</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $i = 1; ?>
                    <?php foreach ($datosdetalle as $detalle) { ?>
                      <tr>
                        <td><?php echo $i; ?></td>
                        <td><b><?php echo $detalle->item; ?></b></td>
                        <td><?php echo $detalle->descripcion; ?></td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td class="gg-num"><b>$&nbsp;<?php echo number_format($detalle->monto, 0, ".", "."); ?></b></td>
                      </tr>
                      <?php $i++; ?>
                    <?php } ?>
                    <?php foreach ($datosindividual as $individual) {
                        $unidadmedida = is_null($individual->unidadmedida) ? "unidad" : $individual->unidadmedida;
                        $sin_consumo = $individual->itemid == 8 || $individual->itemid == 9 || $individual->itemid == 12 || $individual->idtipodeudadetalle == 0;
                     ?>
                      <tr>
                        <td><?php echo $i; ?></td>
                        <td><b><?php echo $individual->idtipodeudadetalle == 0 ? $individual->nombrefondo : $individual->item; ?></b></td>
                        <td><?php echo $individual->descripcion; ?></td>
                        <td><?php echo $sin_consumo ? "" : $individual->consumo . " " . $unidadmedida . " [" . $individual->valor . " " . $unidadmedida . " - " . $individual->valor_ant . " " . $unidadmedida . "]"; ?></td>
                        <td><?php echo $sin_consumo ? "" : $individual->consumo_total . " " . $unidadmedida; ?></td>
                        <td class="gg-num"><?php echo $sin_consumo ? "" : "$&nbsp;" . number_format($individual->montounidad, 4, ",", "."); ?></td>
                        <td class="gg-num"><b>$&nbsp;<?php echo number_format($individual->monto, 0, ".", "."); ?></b></td>
                      </tr>
                      <?php $i++; ?>
                    <?php } ?>
                    <?php if ($muestra_saldo == 1) { ?>
                      <tr>
                        <td><?php echo $i; ?></td>
                        <td><b>Saldo Anterior</b></td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td class="gg-num"><b>$&nbsp;<?php echo number_format($saldoanterior, 0, ".", "."); ?></b></td>
                      </tr>
                    <?php } ?>
                  </tbody>
                  <tfoot>
                    <tr>
                      <td colspan="6"><b>Total Gasto Com&uacute;n</b></td>
                      <td class="gg-num"><b>$&nbsp;<?php echo number_format($total_final, 0, ".", "."); ?></b></td>
                    </tr>
                  </tfoot>
                </table>
              </div>
            </div>
            <div class="gg-panel-foot">
              <a href="javascript:history.back(1)" class="gg-btn gg-btn-gris"><i class="fa fa-arrow-left"></i>Volver</a>
            </div>
          </div>

        </section><!-- /.content -->
