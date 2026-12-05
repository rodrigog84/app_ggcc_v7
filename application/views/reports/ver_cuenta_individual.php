<?php
// Ver cuenta individual / lectura individual (solo lectura). Misma información; solo cambia el diseño.
get_instance()->load->view('payment/_ggcc_estilos');
$e = function ($s) { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); };
$dato = function ($v) use ($e) { return trim((string)$v) === '' ? '<dd class="gg-dl-vacio">&mdash;</dd>' : '<dd>' . $e($v) . '</dd>'; };
?>
        <!-- Main content -->
        <section class="content" >

          <?php if(isset($message)){ get_instance()->load->view('accounts/_cuentas_aviso', array('message' => $message, 'classmessage' => $classmessage, 'icon' => $icon)); } ?>

          <!-- Encabezado -->
          <div class="gg-hero">
            <div class="gg-hero-ico"><i class="fa fa-tachometer"></i></div>
            <div class="gg-hero-main">
              <h2 class="gg-hero-tit">Ver Cuenta Individual <small><?php echo $existe ? 'Propiedad ' . $e($cuenta->numero) : ''; ?></small></h2>
              <div class="gg-hero-sub"><i class="fa fa-tag"></i><?php echo $existe ? $e($cuenta->concepto) : ''; ?></div>
            </div>
            <div class="gg-hero-acc">
              <a href="javascript:history.back(1)" class="gg-btn gg-btn-gris"><i class="fa fa-arrow-left"></i>Volver</a>
            </div>
          </div>

          <!-- Indicadores -->
          <div class="gg-kpis" style="grid-template-columns: repeat(2, 1fr);">
            <div class="gg-kpi gg-kpi-morado">
              <i class="fa fa-dollar gg-kpi-ico"></i>
              <div class="gg-kpi-label">Monto</div>
              <div class="gg-kpi-valor"><?php echo $existe ? '$ ' . number_format($cuenta->monto,0,'.','.') : '&mdash;'; ?></div>
              <div class="gg-kpi-sub">Cobro individual</div>
            </div>
            <div class="gg-kpi gg-kpi-ambar">
              <i class="fa fa-calendar-check-o gg-kpi-ico"></i>
              <div class="gg-kpi-label">Per&iacute;odo cargo</div>
              <div class="gg-kpi-valor" style="font-size:24px;"><?php echo $existe ? date2string($cuenta->mes,$cuenta->anno) : '&mdash;'; ?></div>
              <div class="gg-kpi-sub">Fecha: <?php echo $existe ? $e($cuenta->fechadeuda) : ''; ?></div>
            </div>
          </div>

          <div class="gg-panel">
            <div class="gg-panel-head">
              <h3><i class="fa fa-info-circle"></i>Datos de la cuenta individual</h3>
            </div>
            <dl class="gg-dl">
              <div><dt>Concepto</dt><?php echo $dato($existe ? $cuenta->concepto : ''); ?></div>
              <div><dt>Propiedad</dt><?php echo $dato($existe ? $cuenta->numero : ''); ?></div>
              <div><dt>Per&iacute;odo Cargo</dt><?php echo $dato($existe ? date2string($cuenta->mes,$cuenta->anno) : ''); ?></div>
              <div><dt>Fecha</dt><?php echo $dato($existe ? $cuenta->fechadeuda : ''); ?></div>
              <div><dt>Monto</dt><dd><?php echo $existe ? '$&nbsp;' . number_format($cuenta->monto,0,'.','.') : ''; ?></dd></div>
              <div class="gg-dl-full"><dt>Descripci&oacute;n</dt><?php echo $dato($existe ? $cuenta->descripcion : ''); ?></div>
            </dl>
          </div>

        </section><!-- /.content -->
