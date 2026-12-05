<?php
// Administración de proveedores de la comunidad. Mismas acciones y enlaces; solo cambia el diseño.
get_instance()->load->view('payment/_ggcc_estilos');
$e = function ($s) { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); };
$formato_rut = function ($p) {
    if ($p->rut == '') { return ''; }
    return (is_numeric($p->rut) ? number_format($p->rut, 0, "", ".") : $p->rut) . "-" . $p->dv;
};

$total = count($proveedores_comunidad);
$completos = 0;
foreach ($proveedores_comunidad as $p) {
    if (trim((string)$p->rut) != '' && trim((string)$p->direccion) != '') { $completos++; }
}
$por_completar = $total - $completos;
?>
        <!-- Main content -->
        <section class="content" >

          <?php if(isset($message)){ get_instance()->load->view('accounts/_cuentas_aviso', array('message' => $message, 'classmessage' => $classmessage, 'icon' => $icon)); } ?>

          <!-- Encabezado -->
          <div class="gg-hero">
            <div class="gg-hero-ico"><i class="fa fa-truck"></i></div>
            <div class="gg-hero-main">
              <h2 class="gg-hero-tit">Proveedores <small>Administraci&oacute;n de proveedores</small></h2>
              <div class="gg-hero-sub"><i class="fa fa-building-o"></i><?php echo $e($this->session->userdata('comunidadnombre')); ?></div>
            </div>
            <div class="gg-hero-acc">
              <a href="<?php echo base_url();?>admins/add_proveedor" class="gg-btn gg-btn-primario"><i class="fa fa-plus"></i>Agregar Proveedor</a>
            </div>
          </div>

          <!-- Indicadores -->
          <div class="gg-kpis">
            <div class="gg-kpi gg-kpi-morado">
              <i class="fa fa-truck gg-kpi-ico"></i>
              <div class="gg-kpi-label">Proveedores</div>
              <div class="gg-kpi-valor"><?php echo $total; ?></div>
              <div class="gg-kpi-sub">Registrados en la comunidad</div>
            </div>
            <div class="gg-kpi gg-kpi-verde">
              <i class="fa fa-check-circle-o gg-kpi-ico"></i>
              <div class="gg-kpi-label">Con datos completos</div>
              <div class="gg-kpi-valor"><?php echo $completos; ?></div>
              <div class="gg-kpi-sub">Con RUT y direcci&oacute;n</div>
            </div>
            <div class="gg-kpi gg-kpi-ambar">
              <i class="fa fa-exclamation-circle gg-kpi-ico"></i>
              <div class="gg-kpi-label">Por completar</div>
              <div class="gg-kpi-valor"><?php echo $por_completar; ?></div>
              <div class="gg-kpi-sub"><?php echo $por_completar > 0 ? 'Sin RUT o sin direcci&oacute;n' : 'Todo al d&iacute;a'; ?></div>
            </div>
          </div>

          <div class="gg-panel">
            <div class="gg-panel-head">
              <h3><i class="fa fa-list-ul"></i>Listado de Proveedores de Comunidad</h3>
            </div>
            <div class="gg-panel-body">
              <table id="listado" class="table gg-table">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Nombre Proveedor</th>
                    <th>Rut</th>
                    <th>Direcci&oacute;n</th>
                    <th>&nbsp;</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if($total > 0 ){ ?>
                    <?php $i = 1; ?>
                    <?php foreach ($proveedores_comunidad as $proveedor_comunidad) { ?>
                      <tr>
                        <td class="gg-fvenc"><?php echo $i; ?></td>
                        <td>
                          <span class="gg-avatar"><?php echo $e(function_exists('mb_substr') ? mb_strtoupper(mb_substr(trim($proveedor_comunidad->nombre), 0, 1, 'UTF-8'), 'UTF-8') : strtoupper(substr(trim($proveedor_comunidad->nombre), 0, 1))); ?></span>
                          <span class="gg-concepto"><?php echo $e($proveedor_comunidad->nombre); ?></span>
                        </td>
                        <td class="gg-prov" style="white-space:nowrap;font-variant-numeric:tabular-nums;"><?php $rut = $formato_rut($proveedor_comunidad); echo $rut == '' ? '<span class="gg-vacio-celda">Sin RUT</span>' : $e($rut); ?></td>
                        <td class="gg-prov"><?php echo trim((string)$proveedor_comunidad->direccion) == '' ? '<span class="gg-vacio-celda">Sin direcci&oacute;n</span>' : $e($proveedor_comunidad->direccion); ?></td>
                        <td>
                          <div class="gg-acciones">
                            <a class="gg-ic" href="<?php echo base_url();?>admins/add_proveedor/<?php echo $proveedor_comunidad->id;?>" data-toggle="tooltip" title="Editar"><i class="fa fa-pencil"></i></a>
                            <a class="gg-ic gg-ic-rojo" href="<?php echo base_url();?>admins/delete_proveedor/<?php echo $proveedor_comunidad->id;?>" data-toggle="tooltip" title="Eliminar" onclick="return confirm('&iquest;Eliminar este proveedor?\n\n<?php echo $e(addslashes($proveedor_comunidad->nombre)); ?>\n\nDejar&aacute; de aparecer en el listado y al crear cuentas.');"><i class="fa fa-trash-o"></i></a>
                          </div>
                        </td>
                      </tr>
                      <?php $i++;?>
                    <?php } ?>
                  <?php } ?>
                </tbody>
              </table>
            </div>
          </div><!-- /.gg-panel -->
        </section><!-- /.content -->

<style>
  .gg-avatar { display: inline-block; width: 30px; height: 30px; line-height: 30px; text-align: center; border-radius: 50%; background: #ede9fb; color: #4f4b95; font-size: 13px; font-weight: 700; margin-right: 10px; vertical-align: middle; }
</style>
<script>
      $(function () {
        $('#listado').dataTable({
          "bLengthChange": true,
          "bFilter": true,
          "bInfo": true,
          "bAutoWidth": false,
          "aLengthMenu" : [[10,20,30,45,100,-1],[10,20,30,45,100,'All']],
          "iDisplayLength": 10,
          "aoColumnDefs": [{ "bSortable": false, "aTargets": [4] }],
          "oLanguage": {
              "sLengthMenu": "_MENU_ Registros por p&aacute;gina",
              "sZeroRecords": "No se encontraron registros",
              "sInfo": "Mostrando del _START_ al _END_ de _TOTAL_ registros",
              "sInfoEmpty": "Mostrando 0 de 0 registros",
              "sInfoFiltered": "(filtrado de _MAX_ registros totales)",
              "sSearch":        "Buscar:",
            "oPaginate": {
                "sFirst":    "Primero",
                "sLast":    "\u00daltimo",
                "sNext":    "Siguiente",
                "sPrevious": "Anterior"
            }
          }
        });

        if ($.fn.tooltip) { $('[data-toggle="tooltip"]').tooltip({container: 'body'}); }

        // el aviso de exito se oculta solo
        var aviso = document.querySelector('.gg-aviso-success');
        if (aviso) {
          setTimeout(function () { aviso.style.transition = 'opacity .4s'; aviso.style.opacity = 0; setTimeout(function () { aviso.style.display = 'none'; }, 450); }, 6000);
        }
      });
</script>
