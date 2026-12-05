<?php
// Detalle de lectura individual. Mismos datos, enlaces y exportación; solo cambia el diseño.
get_instance()->load->view('payment/_ggcc_estilos');
$e = function ($s) { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); };
$tot_consumo = 0;
$tot_monto = 0;
foreach ($detalle_lectura as $d) { $tot_consumo += $d->consumo; $tot_monto += $d->monto; }
$volver = $mensual_data ? base_url().'reports/mensual_data' : 'javascript:history.back(1)';
$primero = count($detalle_lectura) > 0 ? $detalle_lectura[0] : null;
?>
        <!-- Main content -->
        <section class="content" >

          <?php if(isset($message)){ get_instance()->load->view('accounts/_cuentas_aviso', array('message' => $message, 'classmessage' => $classmessage, 'icon' => $icon)); } ?>

          <!-- Encabezado -->
          <div class="gg-hero">
            <div class="gg-hero-ico"><i class="fa fa-tachometer"></i></div>
            <div class="gg-hero-main">
              <h2 class="gg-hero-tit">Detalle de Lectura Individual <small>Lecturas por propiedad</small></h2>
              <div class="gg-hero-sub"><i class="fa fa-tag"></i><?php echo $primero ? $e($primero->concepto) . ' &middot; ' . date2string($primero->mes,$primero->anno) : $e($this->session->userdata('comunidadnombre')); ?></div>
            </div>
            <div class="gg-hero-acc">
              <a href="<?php echo base_url(); ?>reports/export_detalle_lectura/<?php echo $idcuenta; ?>" class="gg-btn gg-btn-excel" data-toggle="tooltip" title="Exportar"><i class="fa fa-file-excel-o"></i>Exportar a Excel</a>
              <a href="<?php echo $volver; ?>" class="gg-btn gg-btn-gris"><i class="fa fa-arrow-left"></i>Volver</a>
            </div>
          </div>

          <!-- Indicadores -->
          <div class="gg-kpis">
            <div class="gg-kpi gg-kpi-morado">
              <i class="fa fa-home gg-kpi-ico"></i>
              <div class="gg-kpi-label">Propiedades</div>
              <div class="gg-kpi-valor"><?php echo count($detalle_lectura); ?></div>
              <div class="gg-kpi-sub">Con lectura registrada</div>
            </div>
            <div class="gg-kpi gg-kpi-ambar">
              <i class="fa fa-tachometer gg-kpi-ico"></i>
              <div class="gg-kpi-label">Consumo total</div>
              <div class="gg-kpi-valor"><?php echo number_format($tot_consumo,2,',','.'); ?></div>
              <div class="gg-kpi-sub">Suma de consumos</div>
            </div>
            <div class="gg-kpi gg-kpi-verde">
              <i class="fa fa-dollar gg-kpi-ico"></i>
              <div class="gg-kpi-label">Monto total</div>
              <div class="gg-kpi-valor">$ <?php echo number_format($tot_monto,0,'.','.'); ?></div>
              <div class="gg-kpi-sub">Cobro individual</div>
            </div>
          </div>

          <div class="gg-panel">
            <div class="gg-panel-head">
              <h3><i class="fa fa-th-list"></i>Detalle por propiedad</h3>
            </div>
            <div class="gg-panel-body">
              <table class="table gg-table">
                <thead>
                  <tr>
                    <th>Nro. Propiedad</th>
                    <th>Concepto</th>
                    <th>Fecha Vencimiento</th>
                    <th>Per&iacute;odo Cobro</th>
                    <th class="gg-der">Lectura Actual</th>
                    <th class="gg-der">Lectura Anterior</th>
                    <th class="gg-der">Consumo</th>
                    <th class="gg-der">Monto</th>
                    <th>&nbsp;</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($detalle_lectura as $detalle) { ?>
                    <tr>
                      <td><span class="gg-nro"><?php echo $e($detalle->numero); ?></span></td>
                      <td class="gg-concepto"><?php echo $e($detalle->concepto); ?></td>
                      <td class="gg-fvenc"><?php echo $e($detalle->fechadeuda); ?></td>
                      <td><span class="gg-periodo"><?php echo date2string($detalle->mes,$detalle->anno); ?></span></td>
                      <td class="gg-num"><?php echo $e($detalle->valor); ?></td>
                      <td class="gg-num"><?php echo $e($detalle->valor_ant); ?></td>
                      <td class="gg-num"><?php echo number_format($detalle->consumo,2,'.',''); ?></td>
                      <td class="gg-monto">$&nbsp;<?php echo number_format($detalle->monto,0,".","."); ?></td>
                      <td>
                        <div class="gg-acciones">
                          <a class="gg-ic" href="<?php echo base_url(); ?>reports/ver_lectura_individual/<?php echo $detalle->id; ?>" data-toggle="tooltip" title="Ver Cuenta"><i class="fa fa-search"></i></a>
                        </div>
                      </td>
                    </tr>
                  <?php } ?>
                </tbody>
              </table>
            </div>
          </div>

        </section><!-- /.content -->

  <script>
      $(function () {
        $('.table').dataTable({
          "bLengthChange": true,
          "bFilter": true,
          "bInfo": true,
          "bSort": false,
          "bAutoWidth": false,
          "aLengthMenu" : [[10,50,100,-1],[10,50,100,'All']],
          "iDisplayLength": 10,
          "oLanguage": {
              "sLengthMenu": "_MENU_ Registros por p&aacute;gina",
              "sZeroRecords": "No se encontraron registros",
              "sInfo": "Mostrando del _START_ al _END_ de _TOTAL_ registros",
              "sInfoEmpty": "Mostrando 0 de 0 registros",
              "sInfoFiltered": "(filtrado de _MAX_ registros totales)",
              "sSearch":        "Buscar:",
            "oPaginate": {
                "sFirst":    "Primero",
                "sLast":    "Último",
                "sNext":    "Siguiente",
                "sPrevious": "Anterior"
            }
          }
        });
        if ($.fn.tooltip) { $('[data-toggle="tooltip"]').tooltip({container: 'body'}); }
      });
</script>
