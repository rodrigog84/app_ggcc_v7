<?php
// Gasto Común de una propiedad (perfil propietario / administrador). Misma información y mismos enlaces; solo cambia el diseño.
get_instance()->load->view('payment/_ggcc_estilos');
$e = function ($s) { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); };

$con_deuda = $datospropiedad->saldo_publicado > 0;

// Indicadores calculados con los mismos datos de la tabla
$periodos_pendientes = 0;
foreach ($datosggcc as $g) {
    $s = $g->periodoid == $periodo_inicial->id ? $datos_inicial->saldo : $g->saldo;
    if ($s > 0) { $periodos_pendientes++; }
}
$ultimo = count($datosggcc) > 0 ? $datosggcc[0] : null;
$ultimo_monto = null;
if ($ultimo) { $ultimo_monto = $ultimo->periodoid == $periodo_inicial->id ? $datos_inicial->monto : $ultimo->monto; }
?>
        <!-- Main content -->
        <section class="content">

        <?php if (isset($message)): ?>
          <div class="gg-aviso gg-aviso-<?php echo $classmessage; ?>" role="alert">
            <div class="gg-aviso-ico"><i class="fa <?php echo $icon; ?>"></i></div>
            <div class="gg-aviso-txt"><strong>Atenci&oacute;n</strong><?php echo $message; ?></div>
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true" onclick="this.parentNode.style.display='none'">&times;</button>
          </div>
        <?php endif; ?>

          <!-- Encabezado de la propiedad -->
          <div class="gg-hero">
            <div class="gg-hero-ico"><i class="fa fa-home"></i></div>
            <div class="gg-hero-main">
              <h2 class="gg-hero-tit">Propiedad <?php echo $e($datospropiedad->numero); ?> <small>Gasto Com&uacute;n</small></h2>
              <div class="gg-hero-sub"><i class="fa fa-user"></i>Responsable: <b><?php echo $e($datospropiedad->responsable); ?></b></div>
              <div class="gg-chips">
                <span class="gg-chip"><i class="fa fa-pie-chart"></i>Prorrateo <?php echo $e($datospropiedad->prorrateo); ?> %</span>
              </div>
            </div>
            <div class="gg-hero-acc">
              <a href="<?php echo base_url(); ?>payments/ver_cartola/<?php echo $datospropiedad->id; ?>/0" class="gg-btn"><i class="fa fa-list-alt"></i>Ver Cartola de Pagos</a>
              <?php if ($origen == 'prop' && $datospropiedad->codigo_comercio > 0) { // si es perfil propietario y comunidad tiene codigo de comercio ?>
                <div class="gg-webpay">
                  <a href="<?php echo base_url(); ?>payments/add_abono_webpay" class="gg-btn gg-btn-primario"><i class="fa fa-money"></i>Pago Transbank</a>
                  <img src="<?php echo base_url(); ?>img/webpay_una_fila.png" alt="Webpay">
                </div>
              <?php } ?>
              <?php if ($volver) { ?>
                <a href="javascript:history.back(1)" class="gg-btn gg-btn-gris"><i class="fa fa-arrow-left"></i>Volver</a>
              <?php } ?>
            </div>
          </div>

          <!-- Indicadores -->
          <div class="gg-kpis">
            <div class="gg-kpi <?php echo $con_deuda ? 'gg-kpi-deuda' : 'gg-kpi-aldia'; ?>">
              <i class="fa fa-dollar gg-kpi-ico"></i>
              <div class="gg-kpi-label">Deuda Total</div>
              <div class="gg-kpi-valor">$ <?php echo number_format($datospropiedad->saldo_publicado, 0, ".", "."); ?></div>
              <div class="gg-kpi-sub"><?php echo $con_deuda ? 'Saldo pendiente de pago' : 'Sin deuda pendiente. &iexcl;Est&aacute; al d&iacute;a!'; ?></div>
            </div>
            <div class="gg-kpi <?php echo $periodos_pendientes > 0 ? 'gg-kpi-ambar' : 'gg-kpi-verde'; ?>">
              <i class="fa fa-calendar-check-o gg-kpi-ico"></i>
              <div class="gg-kpi-label">Per&iacute;odos con saldo</div>
              <div class="gg-kpi-valor"><?php echo $periodos_pendientes; ?></div>
              <div class="gg-kpi-sub"><?php echo $periodos_pendientes > 0 ? 'Per&iacute;odos con saldo por pagar' : 'Todos los per&iacute;odos pagados'; ?></div>
            </div>
            <div class="gg-kpi gg-kpi-morado">
              <i class="fa fa-file-text-o gg-kpi-ico"></i>
              <div class="gg-kpi-label">&Uacute;ltimo Gasto Com&uacute;n</div>
              <div class="gg-kpi-valor"><?php echo $ultimo ? '$ ' . number_format($ultimo_monto, 0, ".", ".") : '-'; ?></div>
              <div class="gg-kpi-sub"><?php echo $ultimo ? date2string($ultimo->mes, $ultimo->anno) : 'Sin per&iacute;odos publicados'; ?></div>
            </div>
          </div>

          <!-- Listado de GGCC -->
          <div class="gg-panel">
            <div class="gg-panel-head">
              <h3><i class="fa fa-th-list"></i>Listado de GGCC</h3>
            </div>
            <div class="gg-panel-body">
              <table id="ggcc" class="table gg-table">
                <thead>
                  <tr>
                    <th>Per&iacute;odo</th>
                    <th class="gg-num">Monto GGCC</th>
                    <th class="gg-num">Monto Abonado</th>
                    <th class="gg-centro">Saldo</th>
                    <th class="gg-centro">Acci&oacute;n</th>
                    <th class="gg-centro">Detalle GGCC</th>
                    <th class="gg-centro">Cobros</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($datosggcc as $ggcc) { ?>
                    <?php $es_inicial = $ggcc->periodoid == $periodo_inicial->id; ?>
                    <?php $saldo = $es_inicial ? $datos_inicial->saldo : $ggcc->saldo; ?>
                    <tr>
                      <td class="gg-periodo"><i class="fa fa-calendar-o"></i><?php echo date2string($ggcc->mes, $ggcc->anno); ?><?php echo $es_inicial ? '<span class="gg-tag">Inicial</span>' : ''; ?></td>
                      <td class="gg-num"><?php echo $es_inicial ? "$ " . number_format($datos_inicial->monto, 0, ".", ".") : "$ " . number_format($ggcc->monto, 0, ".", "."); ?></td>
                      <td class="gg-num"><?php echo $es_inicial ? "$ " . number_format($datos_inicial->abonado, 0, ".", ".") : "$ " . number_format($ggcc->abonado, 0, ".", "."); ?></td>
                      <td class="gg-centro"><span class="gg-pill <?php echo $saldo <= 0 ? 'gg-pill-ok' : 'gg-pill-deuda'; ?>"><i class="fa fa-<?php echo $saldo <= 0 ? 'check' : 'exclamation'; ?>"></i>$ <?php echo number_format($saldo, 0, ".", "."); ?></span></td>
                      <td class="gg-centro">
                        <?php if ($es_inicial) { ?>
                          <span class="gg-vacio-celda">&mdash;</span>
                        <?php } else { ?>
                          <a class="gg-link" href="<?php echo base_url(); ?>payments/ver_cartola/<?php echo $datospropiedad->id; ?>/<?php echo $ggcc->periodoid; ?>">Ver Pagos</a>
                        <?php } ?>
                      </td>
                      <td class="gg-centro">
                        <?php if ($es_inicial) { ?>
                          <span class="gg-vacio-celda">&mdash;</span>
                        <?php } else { ?>
                          <a class="gg-ic" href="<?php echo base_url(); ?>payments/ver_detalle/<?php echo $ggcc->ggccid; ?>" title="Ver detalle del gasto com&uacute;n" data-toggle="tooltip"><i class="fa fa-search"></i></a>
                        <?php } ?>
                      </td>
                      <td class="gg-centro">
                        <?php if ($es_inicial) { ?>
                          <span class="gg-vacio-celda">&mdash;</span>
                        <?php } else { ?>
                          <a class="gg-ic gg-ic-ambar" href="<?php echo base_url(); ?>payments/download_ggcc/<?php echo $datospropiedad->id . "/" . $ggcc->periodoid; ?>" target="_blank" title="Descargar cobro" data-toggle="tooltip"><i class="fa fa-paperclip"></i></a>
                        <?php } ?>
                      </td>
                    </tr>
                  <?php } ?>
                </tbody>
              </table>
            </div>
          </div>

          <?php if (isset($is_admin)) { ?>
          <!-- Gráfico (administrador) -->
          <div class="gg-panel">
            <div class="gg-panel-head">
              <h3><i class="fa fa-bar-chart-o"></i>Gasto Com&uacute;n Propiedad <?php echo $e($datospropiedad->numero); ?><small>&Uacute;ltimos 12 per&iacute;odos</small></h3>
            </div>
            <div class="gg-panel-body">
              <div id="container" style="min-width: 310px; height: 400px; margin: 0 auto"></div>
            </div>
            <div class="gg-panel-foot">
              <a href="javascript:history.back(1)" class="gg-btn gg-btn-gris"><i class="fa fa-arrow-left"></i>Volver</a>
            </div>
          </div>
          <?php } ?>
        </section><!-- /.content -->

    <script>
      $(function () {
        $('#ggcc').dataTable({
          "bLengthChange": true,
          "bFilter": true,
          "bSort": false,
          "bInfo": true,
          "bAutoWidth": false,
          "aLengthMenu" : [[10,20,30,45,100,-1],[10,20,30,45,100,'All']],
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

<?php if (isset($is_admin)) { ?>
<script>
function miles(n) { return String(Math.round(n)).replace(/\B(?=(\d{3})+(?!\d))/g, '.'); }

$(function () {
    Highcharts.setOptions({ lang: { thousandsSep: '.' } });
    $('#container').highcharts({
        chart: {
            type: 'column'
        },
        title: {
            text: 'Gasto Común'
        },
        subtitle: {
            text: 'Fuente: tugastocomun.cl'
        },
        xAxis: {
            categories: ['<?php echo $listado_meses; ?>'],
            crosshair: false
        },
        yAxis: {
            min: 0,
            title: {
                text: 'Valor en Pesos ($)'
            },
            labels: { /** muestra numero completo ***/
              formatter: function () {
                  return miles(this.value);
              }
            }
        },
        tooltip: {
            headerFormat: '<span style="font-size:10px">{point.key}</span><table>',
            pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
                '<td style="padding:0"><b>$ {point.y:,.0f}</b></td></tr>',
            footerFormat: '</table>',
            shared: false,
            useHTML: true
        },
        plotOptions: {
            column: {
                pointPadding: 0.2,
                borderWidth: 0,
                borderRadius: 3
            }
        },
        series: [{
            name: 'Deuda',
            data: [<?php echo $listado_deuda_prop; ?>],
            color: '#e5564d'

        }, {
            name: 'Abonos',
            data: [<?php echo $listado_abonos; ?>],
            color: '#2fa86b'

        }]
    });
});
</script>
<?php } ?>
