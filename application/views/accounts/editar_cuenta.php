<?php
// Cuentas: listado de cuentas sin cuotas, en cuotas y lecturas individuales.
// Mismas acciones y enlaces; solo cambia el diseño.
get_instance()->load->view('payment/_ggcc_estilos');
$e = function ($s) { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); };
$pesos = function ($n) { return '$&nbsp;' . number_format($n, 0, ".", "."); };
$comunidadid = $this->session->userdata('comunidadid');

$suma = function ($lista) { $t = 0; foreach ($lista as $x) { $t += $x->monto; } return $t; };
$tot_cuentas  = $suma($cuentas);
$tot_cuotas   = $suma($cuentas_cuotas);
$tot_lecturas = $suma($lecturas_individuales);
$titulos_aviso = array('success' => 'Listo', 'danger' => 'No se pudo completar', 'warning' => 'Atenci&oacute;n');
?>
        <!-- Main content -->
        <section class="content" >

          <?php if(isset($message)): ?>
            <div class="gg-aviso gg-aviso-<?php echo $classmessage; ?>" id="gg-aviso" role="alert" data-auto="<?php echo $classmessage == 'success' ? '1' : '0'; ?>">
              <div class="gg-aviso-ico"><i class="fa <?php echo $icon; ?>"></i></div>
              <div class="gg-aviso-txt"><strong><?php echo isset($titulos_aviso[$classmessage]) ? $titulos_aviso[$classmessage] : 'Atenci&oacute;n'; ?></strong><?php echo $message; ?></div>
              <button type="button" class="close" aria-hidden="true" onclick="this.parentNode.style.display='none'">&times;</button>
            </div>
          <?php endif; ?>

          <!-- Encabezado -->
          <div class="gg-hero">
            <div class="gg-hero-ico"><i class="fa fa-file-text-o"></i></div>
            <div class="gg-hero-main">
              <h2 class="gg-hero-tit">Cuentas <small>Agregar / editar cuentas</small></h2>
              <div class="gg-hero-sub"><i class="fa fa-building-o"></i><?php echo $e($this->session->userdata('comunidadnombre')); ?></div>
            </div>
            <div class="gg-hero-acc">
              <a href="<?php echo base_url();?>accounts/add_cuenta" class="gg-btn gg-btn-primario"><i class="fa fa-plus"></i>Agregar Cuenta</a>
            </div>
          </div>

          <!-- Indicadores -->
          <div class="gg-kpis">
            <div class="gg-kpi gg-kpi-morado">
              <i class="fa fa-file-text-o gg-kpi-ico"></i>
              <div class="gg-kpi-label">Cuentas sin cuotas</div>
              <div class="gg-kpi-valor"><?php echo count($cuentas); ?></div>
              <div class="gg-kpi-sub"><?php echo count($cuentas) > 0 ? '$ ' . number_format($tot_cuentas, 0, ".", ".") . ' en total' : 'Sin cuentas pendientes'; ?></div>
            </div>
            <div class="gg-kpi gg-kpi-ambar">
              <i class="fa fa-calendar gg-kpi-ico"></i>
              <div class="gg-kpi-label">Cuentas en cuotas</div>
              <div class="gg-kpi-valor"><?php echo count($cuentas_cuotas); ?></div>
              <div class="gg-kpi-sub"><?php echo count($cuentas_cuotas) > 0 ? '$ ' . number_format($tot_cuotas, 0, ".", ".") . ' en total' : 'Sin cuentas en cuotas'; ?></div>
            </div>
            <div class="gg-kpi gg-kpi-verde">
              <i class="fa fa-tachometer gg-kpi-ico"></i>
              <div class="gg-kpi-label">Lecturas individuales</div>
              <div class="gg-kpi-valor"><?php echo count($lecturas_individuales); ?></div>
              <div class="gg-kpi-sub"><?php echo count($lecturas_individuales) > 0 ? '$ ' . number_format($tot_lecturas, 0, ".", ".") . ' en total' : 'Sin lecturas'; ?></div>
            </div>
          </div>

          <div class="gg-panel">
            <ul class="nav nav-tabs gg-tabs">
              <li class="active"><a href="#cuentas" data-toggle="tab">Cuentas sin cuotas<span class="gg-tab-n"><?php echo count($cuentas); ?></span></a></li>
              <li><a href="#cuentas_cuotas" data-toggle="tab">Cuentas en cuotas<span class="gg-tab-n"><?php echo count($cuentas_cuotas); ?></span></a></li>
              <li><a href="#individuales" data-toggle="tab">Lecturas individuales<span class="gg-tab-n"><?php echo count($lecturas_individuales); ?></span></a></li>
            </ul>

            <div class="tab-content">

              <!-- Cuentas sin cuotas -->
              <div class="tab-pane active gg-tabpane" id="cuentas">
                <div class="gg-nota" style="margin:0 0 14px;"><i class="fa fa-info-circle"></i><span>S&oacute;lo es posible editar o eliminar cuentas que <b>no est&eacute;n autorizadas y no tengan abonos</b>. Las cuentas de lectura individual no se muestran aqu&iacute;: se ven en la pesta&ntilde;a <b>Lecturas individuales</b>.</span></div>
                <table class="table gg-table">
                  <thead>
                    <tr>
                      <th>Proveedor</th>
                      <th>Concepto</th>
                      <th>Fecha Vencimiento</th>
                      <th class="gg-der">Monto</th>
                      <th>&nbsp;</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($cuentas as $cuenta) { ?>
                      <tr>
                        <td class="gg-prov"><?php echo $e($cuenta->proveedor); ?></td>
                        <td class="gg-concepto"><?php echo $e($cuenta->concepto); ?></td>
                        <td class="gg-fvenc"><?php echo $e($cuenta->fecvencimiento); ?></td>
                        <td class="gg-monto"><?php echo $pesos($cuenta->monto); ?></td>
                        <td>
                          <div class="gg-acciones">
                            <?php if($cuenta->abonado == 0){ ?>
                              <a class="gg-ic" href="<?php echo base_url();?>accounts/edit_cuenta/<?php echo $cuenta->id;?>" data-toggle="tooltip" title="Editar"><i class="fa fa-pencil"></i></a>
                              <a class="gg-ic gg-ic-rojo" href="<?php echo base_url(); ?>accounts/delete_cuenta/<?php echo $cuenta->id;?>" data-toggle="tooltip" title="Eliminar Cuenta" onclick="return confirm('&iquest;Eliminar esta cuenta?\n\n<?php echo $e(addslashes($cuenta->proveedor)); ?> &middot; <?php echo $e(addslashes($cuenta->concepto)); ?>\n\nEsta acci&oacute;n no se puede deshacer.');"><i class="fa fa-trash-o"></i></a>
                            <?php }else{ ?>
                              <span class="gg-ic-off gg-ic-off-ancho" data-toggle="tooltip" title="Con abonos: no se puede editar ni eliminar"><i class="fa fa-lock"></i></span>
                            <?php } ?>
                            <a class="gg-ic" href="<?php echo base_url(); ?>reports/ver_cuenta/<?php echo $cuenta->id;?>" data-toggle="tooltip" title="Ver Cuenta"><i class="fa fa-search"></i></a>
                            <?php if($cuenta->nombrearchivo != ''){ ?>
                              <a class="gg-ic gg-ic-ambar" href="<?php echo base_url(); ?>uploads/cuentas/<?php echo $comunidadid."/".$cuenta->nombrearchivo;?>" target="_blank" data-toggle="tooltip" title="Abrir Comprobante"><i class="fa fa-paperclip"></i></a>
                            <?php }else{ ?>
                              <span class="gg-ic-ph"></span>
                            <?php } ?>
                          </div>
                        </td>
                      </tr>
                    <?php } ?>
                  </tbody>
                </table>
              </div>

              <!-- Cuentas en cuotas -->
              <div class="tab-pane gg-tabpane" id="cuentas_cuotas">
                <table class="table gg-table">
                  <thead>
                    <tr>
                      <th>Proveedor</th>
                      <th>Concepto</th>
                      <th>Fecha Vencimiento</th>
                      <th class="gg-centro">Num. Cuotas</th>
                      <th class="gg-der">Monto</th>
                      <th>&nbsp;</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($cuentas_cuotas as $cuenta) { ?>
                      <tr>
                        <td class="gg-prov"><?php echo $e($cuenta->proveedor); ?></td>
                        <td class="gg-concepto"><?php echo $e($cuenta->concepto); ?></td>
                        <td class="gg-fvenc"><?php echo $e($cuenta->fecvencimiento); ?></td>
                        <td class="gg-centro"><span class="gg-tag"><?php echo $e($cuenta->numcuotas); ?> cuotas</span></td>
                        <td class="gg-monto"><?php echo $pesos($cuenta->monto); ?></td>
                        <td>
                          <div class="gg-acciones">
                            <a class="gg-ic" href="<?php echo base_url();?>accounts/edit_cuenta_cuotas/<?php echo $cuenta->id;?>" data-toggle="tooltip" title="Editar Cuenta"><i class="fa fa-pencil"></i></a>
                            <a class="gg-ic gg-ic-rojo" href="<?php echo base_url(); ?>accounts/delete_cuenta_cuotas/<?php echo $cuenta->id;?>" data-toggle="tooltip" title="Eliminar Cuenta" onclick="return confirm('&iquest;Eliminar esta cuenta en cuotas?\n\n<?php echo $e(addslashes($cuenta->proveedor)); ?> &middot; <?php echo $e(addslashes($cuenta->concepto)); ?>\n\nEsta acci&oacute;n no se puede deshacer.');"><i class="fa fa-trash-o"></i></a>
                            <?php if($cuenta->nombrearchivo != ''){ ?>
                              <a class="gg-ic gg-ic-ambar" href="<?php echo base_url(); ?>uploads/cuentas/<?php echo $comunidadid."/".$cuenta->nombrearchivo;?>" target="_blank" data-toggle="tooltip" title="Abrir Comprobante"><i class="fa fa-paperclip"></i></a>
                            <?php }else{ ?>
                              <span class="gg-ic-ph"></span>
                            <?php } ?>
                          </div>
                        </td>
                      </tr>
                    <?php } ?>
                  </tbody>
                </table>
              </div>

              <!-- Lecturas individuales -->
              <div class="tab-pane gg-tabpane" id="individuales">
                <div class="gg-nota" style="margin:0 0 14px;"><i class="fa fa-info-circle"></i><span>S&oacute;lo es posible editar y eliminar cuentas asociadas a gastos comunes <b>sin generar</b>.</span></div>
                <table class="table gg-table">
                  <thead>
                    <tr>
                      <th>Proveedor</th>
                      <th>Concepto</th>
                      <th>Fecha Vencimiento</th>
                      <th>Per&iacute;odo Cobro</th>
                      <th class="gg-der">Monto</th>
                      <th>&nbsp;</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($lecturas_individuales as $lectura_individual) { ?>
                      <tr>
                        <td class="gg-prov"><?php echo $e($lectura_individual->proveedor); ?></td>
                        <td class="gg-concepto"><?php echo $e($lectura_individual->concepto); ?></td>
                        <td class="gg-fvenc"><?php echo $e($lectura_individual->fecvencimiento); ?></td>
                        <td><span class="gg-periodo"><?php echo date2string($lectura_individual->mes,$lectura_individual->anno); ?></span></td>
                        <td class="gg-monto"><?php echo $pesos($lectura_individual->monto); ?></td>
                        <td>
                          <div class="gg-acciones">
                            <a class="gg-ic" href="<?php echo base_url(); ?>reports/ver_cuenta/<?php echo $lectura_individual->id;?>" data-toggle="tooltip" title="Ver Cuenta"><i class="fa fa-search"></i></a>
                            <a class="gg-ic" href="<?php echo base_url(); ?>reports/ver_detalle_lectura/<?php echo $lectura_individual->id;?>" data-toggle="tooltip" title="Ver Detalle Lectura Individual"><i class="fa fa-align-justify"></i></a>
                            <a class="gg-ic" href="<?php echo base_url();?>accounts/edit_cobro_individual/<?php echo $lectura_individual->id;?>" data-toggle="tooltip" title="Editar"><i class="fa fa-pencil"></i></a>
                            <?php if($lectura_individual->nombrearchivo != ''){ ?>
                              <a class="gg-ic gg-ic-ambar" href="<?php echo base_url(); ?>uploads/cuentas/<?php echo $comunidadid."/".$lectura_individual->nombrearchivo;?>" target="_blank" data-toggle="tooltip" title="Abrir Comprobante"><i class="fa fa-paperclip"></i></a>
                            <?php }else{ ?>
                              <span class="gg-ic-ph"></span>
                            <?php } ?>
                            <?php if(is_null($lectura_individual->genera)){ ?>
                              <a class="gg-ic gg-ic-rojo" href="<?php echo base_url(); ?>accounts/delete_cobro_individual/<?php echo $lectura_individual->id;?>" data-toggle="tooltip" title="Eliminar Cuenta" onclick="return confirm('&iquest;Eliminar esta lectura individual?\n\n<?php echo $e(addslashes($lectura_individual->proveedor)); ?> &middot; <?php echo $e(addslashes($lectura_individual->concepto)); ?>\n\nEsta acci&oacute;n no se puede deshacer.');"><i class="fa fa-trash-o"></i></a>
                            <?php }else{ ?>
                              <span class="gg-ic-off" data-toggle="tooltip" title="Gasto com&uacute;n ya generado: no se puede eliminar"><i class="fa fa-lock"></i></span>
                            <?php } ?>
                          </div>
                        </td>
                      </tr>
                    <?php } ?>
                  </tbody>
                </table>
              </div>

            </div><!-- /.tab-content -->
          </div><!-- /.gg-panel -->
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

        // el aviso de éxito se oculta solo
        var aviso = document.getElementById('gg-aviso');
        if (aviso && aviso.getAttribute('data-auto') === '1') {
          setTimeout(function () { aviso.style.transition = 'opacity .4s'; aviso.style.opacity = 0; setTimeout(function () { aviso.style.display = 'none'; }, 450); }, 6000);
        }
      });
</script>
