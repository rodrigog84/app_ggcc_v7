<?php
// Ver cuenta (solo lectura). Misma información y enlaces; solo cambia el diseño.
get_instance()->load->view('payment/_ggcc_estilos');
$e = function ($s) { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); };
$dato = function ($v) use ($e) { return trim((string)$v) === '' ? '<dd class="gg-dl-vacio">&mdash;</dd>' : '<dd>' . $e($v) . '</dd>'; };
$honorarios = $existe && $cuenta->idtipodoctrib == 15; # BOLETA HONORARIOS
$volver = $mensual_data ? base_url().'reports/mensual_data' : 'javascript:history.back(1)';
?>
        <!-- Main content -->
        <section class="content" >

          <?php if(isset($message)){ get_instance()->load->view('accounts/_cuentas_aviso', array('message' => $message, 'classmessage' => $classmessage, 'icon' => $icon)); } ?>

          <!-- Encabezado -->
          <div class="gg-hero">
            <div class="gg-hero-ico"><i class="fa fa-file-text-o"></i></div>
            <div class="gg-hero-main">
              <h2 class="gg-hero-tit">Ver Cuenta <small><?php echo $existe ? $e($cuenta->tipodocumentotributario) . ' ' . $e($cuenta->nrodocumento) : ''; ?></small></h2>
              <div class="gg-hero-sub"><i class="fa fa-truck"></i><?php echo $existe ? $e($cuenta->proveedor) : ''; ?></div>
            </div>
            <div class="gg-hero-acc">
              <a href="<?php echo $volver; ?>" class="gg-btn gg-btn-gris"><i class="fa fa-arrow-left"></i>Volver</a>
            </div>
          </div>

          <!-- Indicadores -->
          <div class="gg-kpis" style="grid-template-columns: repeat(2, 1fr);">
            <div class="gg-kpi gg-kpi-morado">
              <i class="fa fa-dollar gg-kpi-ico"></i>
              <div class="gg-kpi-label">Monto</div>
              <div class="gg-kpi-valor"><?php echo $existe ? '$ ' . number_format($cuenta->monto,0,'.','.') : '&mdash;'; ?></div>
              <div class="gg-kpi-sub"><?php echo $honorarios ? 'Retenci&oacute;n: $ ' . number_format($cuenta->retencion,0,'.','.') : 'Monto de la cuenta'; ?></div>
            </div>
            <div class="gg-kpi gg-kpi-ambar">
              <i class="fa fa-calendar gg-kpi-ico"></i>
              <div class="gg-kpi-label">Fecha vencimiento</div>
              <div class="gg-kpi-valor" style="font-size:24px;"><?php echo $existe ? $e($cuenta->fecvencimiento) : '&mdash;'; ?></div>
              <div class="gg-kpi-sub">Documento del <?php echo $existe ? $e($cuenta->fecdocumento) : ''; ?></div>
            </div>
          </div>

          <div class="gg-panel">
            <div class="gg-panel-head">
              <h3><i class="fa fa-info-circle"></i>Datos de la cuenta</h3>
            </div>
            <dl class="gg-dl">
              <div><dt>Proveedor</dt><?php echo $dato($existe ? $cuenta->proveedor : ''); ?></div>
              <div><dt>Tipo Documento Tributario</dt><?php echo $dato($existe ? $cuenta->tipodocumentotributario : ''); ?></div>
              <div><dt>Nro. Documento</dt><?php echo $dato($existe ? $cuenta->nrodocumento : ''); ?></div>
              <div><dt>Fecha Documento</dt><?php echo $dato($existe ? $cuenta->fecdocumento : ''); ?></div>
              <div><dt>Concepto</dt><?php echo $dato($existe ? $cuenta->concepto : ''); ?></div>
              <div><dt>Monto</dt><dd><?php echo $existe ? '$&nbsp;' . number_format($cuenta->monto,0,'.','.') : ''; ?></dd></div>
              <?php if($honorarios){ ?>
                <div><dt>Retenci&oacute;n</dt><dd>$&nbsp;<?php echo number_format($cuenta->retencion,0,'.','.'); ?></dd></div>
              <?php } ?>
              <div><dt>Fecha Vencimiento</dt><?php echo $dato($existe ? $cuenta->fecvencimiento : ''); ?></div>
              <div class="gg-dl-full"><dt>Descripci&oacute;n</dt><?php echo $dato($existe ? $cuenta->descripcion : ''); ?></div>
            </dl>
          </div>

        </section><!-- /.content -->
