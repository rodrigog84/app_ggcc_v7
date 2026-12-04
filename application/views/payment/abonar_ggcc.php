<?php
// Listado de propiedades de la comunidad: "Abonos" (administrador) o "Saldos por Propiedad" (otros perfiles).
// Misma información, enlaces y acciones; solo cambia el diseño.
get_instance()->load->view('payment/_ggcc_estilos');
$e = function ($s) { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); };

$suma_saldos = 0;
$con_deuda = 0;
foreach ($datosdeuda as $d) {
    $suma_saldos += $d->saldo < 0 ? 0 : $d->saldo;
    if ($d->saldo > 0) { $con_deuda++; }
}
$total_props = count($datosdeuda);
$al_dia = $total_props - $con_deuda;
$titulos_aviso = array('success' => 'Listo', 'danger' => 'No se pudo completar', 'warning' => 'Atenci&oacute;n');
?>
        <!-- Main content -->
        <section class="content">

          <?php if (isset($message)): ?>
            <div class="gg-aviso gg-aviso-<?php echo $classmessage; ?>" id="gg-aviso" role="alert" data-auto="<?php echo $classmessage == 'success' ? '1' : '0'; ?>">
              <div class="gg-aviso-ico"><i class="fa <?php echo $icon; ?>"></i></div>
              <div class="gg-aviso-txt"><strong><?php echo isset($titulos_aviso[$classmessage]) ? $titulos_aviso[$classmessage] : 'Atenci&oacute;n'; ?></strong><?php echo $message; ?></div>
              <button type="button" class="close" aria-hidden="true" onclick="this.parentNode.style.display='none'">&times;</button>
            </div>
          <?php endif; ?>

          <!-- Encabezado -->
          <div class="gg-hero">
            <div class="gg-hero-ico"><i class="fa fa-<?php echo $abono ? 'money' : 'building-o'; ?>"></i></div>
            <div class="gg-hero-main">
              <h2 class="gg-hero-tit"><?php echo $abono ? 'Abonos' : 'Saldos por Propiedad'; ?> <small>Listado de propiedades</small></h2>
              <div class="gg-hero-sub"><i class="fa fa-building-o"></i><?php echo $e($this->session->userdata('comunidadnombre')); ?></div>
            </div>
            <?php if ($total_props > 0) { ?>
              <div class="gg-hero-acc">
                <a href="<?php echo base_url(); ?>reports/export_saldos_propiedad" class="gg-btn gg-btn-excel" data-toggle="tooltip" title="Exportar"><i class="fa fa-file-excel-o"></i>Exportar a Excel</a>
              </div>
            <?php } ?>
          </div>

          <!-- Indicadores -->
          <div class="gg-kpis">
            <div class="gg-kpi gg-kpi-morado">
              <i class="fa fa-home gg-kpi-ico"></i>
              <div class="gg-kpi-label">Propiedades</div>
              <div class="gg-kpi-valor"><?php echo $total_props; ?></div>
              <div class="gg-kpi-sub"><?php echo $al_dia; ?> al d&iacute;a</div>
            </div>
            <div class="gg-kpi <?php echo $con_deuda > 0 ? 'gg-kpi-ambar' : 'gg-kpi-verde'; ?>">
              <i class="fa fa-exclamation-circle gg-kpi-ico"></i>
              <div class="gg-kpi-label">Con deuda</div>
              <div class="gg-kpi-valor"><?php echo $con_deuda; ?></div>
              <div class="gg-kpi-sub"><?php echo $total_props > 0 ? round($con_deuda * 100 / $total_props) : 0; ?>% de las propiedades</div>
            </div>
            <div class="gg-kpi <?php echo $suma_saldos > 0 ? 'gg-kpi-deuda' : 'gg-kpi-aldia'; ?>">
              <i class="fa fa-dollar gg-kpi-ico"></i>
              <div class="gg-kpi-label">Deuda total</div>
              <div class="gg-kpi-valor">$ <?php echo number_format($suma_saldos, 0, ".", "."); ?></div>
              <div class="gg-kpi-sub">Suma de saldos pendientes</div>
            </div>
          </div>

          <!-- Listado -->
          <div class="gg-panel">
            <div class="gg-panel-head">
              <h3><i class="fa fa-th-list"></i>Listado de Propiedades de Condominio <?php echo $e($this->session->userdata('comunidadnombre')); ?></h3>
            </div>
            <div class="gg-panel-body">
              <div class="gg-filtros" id="gg-filtros">
                <button type="button" class="gg-filtro activo" data-f="todas">Todas<span class="gg-n"><?php echo $total_props; ?></span></button>
                <button type="button" class="gg-filtro" data-f="deuda">Con deuda<span class="gg-n"><?php echo $con_deuda; ?></span></button>
                <button type="button" class="gg-filtro" data-f="aldia">Al d&iacute;a<span class="gg-n"><?php echo $al_dia; ?></span></button>
              </div>

              <table id="propiedades" class="table gg-table">
                <thead>
                  <tr>
                    <th>Nro. Propiedad</th>
                    <th>Responsable</th>
                    <th>Direcci&oacute;n</th>
                    <th class="gg-centro">Saldo Deuda</th>
                    <?php if ($abono) { ?>
                      <th class="gg-centro">Abonar</th>
                    <?php } ?>
                    <th class="gg-centro">Detalle</th>
                    <th class="gg-centro">Cartola</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($datosdeuda as $deuda) { ?>
                    <tr data-saldo="<?php echo $deuda->saldo > 0 ? 'deuda' : 'aldia'; ?>">
                      <td><span class="gg-nro"><?php echo $e($deuda->numero); ?></span></td>
                      <td><?php echo $e($deuda->responsable); ?></td>
                      <td><?php echo $e($deuda->direccion); ?></td>
                      <td class="gg-centro" data-order="<?php echo (float)$deuda->saldo; ?>"><span class="gg-pill <?php echo $deuda->saldo <= 0 ? 'gg-pill-ok' : 'gg-pill-deuda'; ?>"><i class="fa fa-<?php echo $deuda->saldo <= 0 ? 'check' : 'exclamation'; ?>"></i>$ <?php echo number_format($deuda->saldo, 0, ".", "."); ?></span></td>
                      <?php if ($abono) { ?>
                        <td class="gg-centro">
                          <a class="gg-btn-mini" href="<?php echo base_url(); ?>payments/add_abono/<?php echo $deuda->id; ?>"><i class="fa fa-plus"></i>Abonar</a>
                        </td>
                      <?php } ?>
                      <td class="gg-centro"><a class="gg-ic" href="<?php echo base_url(); ?>payments/ver_ggcc_adm/<?php echo $deuda->id; ?>" data-toggle="tooltip" title="Ver Detalle"><i class="fa fa-search"></i></a></td>
                      <td class="gg-centro"><a class="gg-ic gg-ic-verde" href="<?php echo base_url(); ?>reports/export_cartola_propiedad/<?php echo $deuda->id; ?>" data-toggle="tooltip" title="Exportar Cartola" target='_blank'><i class="fa fa-file-excel-o"></i></a></td>
                    </tr>
                  <?php } ?>
                </tbody>
                <?php if (!$abono) { ?>
                  <tfoot>
                    <tr>
                      <td><b>Total</b></td>
                      <td>&nbsp;</td>
                      <td>&nbsp;</td>
                      <td class="gg-centro"><b><?php echo "$ " . number_format($suma_saldos, 0, ".", "."); ?></b></td>
                      <td>&nbsp;</td>
                      <td>&nbsp;</td>
                    </tr>
                  </tfoot>
                <?php } ?>
              </table>

              <div class="modal fade" id="myModal">
                <div class="modal-dialog">
                  <div class="modal-content">

                  </div><!-- /.modal-content -->
                </div><!-- /.modal-dialog -->
              </div><!-- /.modal -->

            </div><!-- /.gg-panel-body -->
          </div><!-- /.gg-panel -->
        </section><!-- /.content -->

 <script>

$('#myModal').on('hide.bs.modal', function(e) {
  $(this).removeData('bs.modal');
});
 </script>

<script>
      $(function () {
        // filtro rápido (Todas / Con deuda / Al día) aplicado sobre la misma tabla
        var filtroActual = 'todas';
        $.fn.dataTableExt.afnFiltering.push(function (settings, data, dataIndex) {
          if (settings.nTable.id !== 'propiedades' || filtroActual === 'todas') { return true; }
          var tr = settings.aoData[dataIndex].nTr;
          return tr && tr.getAttribute('data-saldo') === filtroActual;
        });

        var tabla = $('#propiedades').dataTable({
          "bLengthChange": true,
          "bFilter": true,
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

        $('#gg-filtros').on('click', '.gg-filtro', function () {
          filtroActual = $(this).data('f');
          $('#gg-filtros .gg-filtro').removeClass('activo');
          $(this).addClass('activo');
          tabla.fnDraw();
        });

        if ($.fn.tooltip) { $('[data-toggle="tooltip"]').tooltip({container: 'body'}); }

        // el aviso de éxito se oculta solo
        var aviso = document.getElementById('gg-aviso');
        if (aviso && aviso.getAttribute('data-auto') === '1') {
          setTimeout(function () { aviso.style.transition = 'opacity .4s'; aviso.style.opacity = 0; setTimeout(function () { aviso.style.display = 'none'; }, 450); }, 6000);
        }
      });
</script>
