<?php
// Cartola de pagos de una propiedad. Misma información, enlaces y acciones (incluido reenviar comprobante); solo cambia el diseño.
get_instance()->load->view('payment/_ggcc_estilos');
$e = function ($s) { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); };

$total_abonado = 0;
foreach ($datoscartola as $c) { $total_abonado += $c->monto; }
$num_pagos = count($datoscartola);
$ultimo_pago = $num_pagos > 0 ? $datoscartola[0] : null;
$es_adm = $this->session->userdata('level') == 1;
?>
        <section class="content" >

          <!-- Encabezado -->
          <div class="gg-hero">
            <div class="gg-hero-ico"><i class="fa fa-list-alt"></i></div>
            <div class="gg-hero-main">
              <h2 class="gg-hero-tit">Cartola de Pagos <small><?php echo $e(rtrim($texto_propiedad, '.')); ?></small></h2>
              <div class="gg-chips">
                <span class="gg-chip"><i class="fa fa-calendar"></i><?php echo $texto_periodo == '' ? 'Todos los per&iacute;odos' : $e($texto_periodo); ?></span>
              </div>
            </div>
            <div class="gg-hero-acc">
              <a href="javascript:history.back(1)" class="gg-btn gg-btn-gris"><i class="fa fa-arrow-left"></i>Volver</a>
            </div>
          </div>

          <!-- Indicadores -->
          <div class="gg-kpis">
            <div class="gg-kpi gg-kpi-verde">
              <i class="fa fa-money gg-kpi-ico"></i>
              <div class="gg-kpi-label">Total abonado</div>
              <div class="gg-kpi-valor">$ <?php echo number_format($total_abonado, 0, ".", "."); ?></div>
              <div class="gg-kpi-sub"><?php echo $texto_periodo == '' ? 'Suma de todos los pagos registrados' : 'Pagos del per&iacute;odo'; ?></div>
            </div>
            <div class="gg-kpi gg-kpi-morado">
              <i class="fa fa-hashtag gg-kpi-ico"></i>
              <div class="gg-kpi-label">Pagos registrados</div>
              <div class="gg-kpi-valor"><?php echo $num_pagos; ?></div>
              <div class="gg-kpi-sub"><?php echo $num_pagos == 1 ? '1 abono' : $num_pagos . ' abonos'; ?></div>
            </div>
            <div class="gg-kpi gg-kpi-ambar">
              <i class="fa fa-clock-o gg-kpi-ico"></i>
              <div class="gg-kpi-label">&Uacute;ltimo pago</div>
              <div class="gg-kpi-valor"><?php echo $ultimo_pago ? '$ ' . number_format($ultimo_pago->monto, 0, ".", ".") : '-'; ?></div>
              <div class="gg-kpi-sub"><?php echo $ultimo_pago ? $e($ultimo_pago->fechapago) : 'Sin pagos registrados'; ?></div>
            </div>
          </div>

          <!-- Listado -->
          <div class="gg-panel">
            <div class="gg-panel-head">
              <h3><i class="fa fa-th-list"></i>Detalle de pagos</h3>
            </div>
            <div class="gg-panel-body">
              <table class="table gg-table">
                <thead>
                  <tr>
                    <th style="width: 10px">#</th>
                    <th class="gg-num">Monto</th>
                    <th>Fecha de Pago</th>
                    <th>Fecha Conciliaci&oacute;n</th>
                    <th class="gg-centro">Documento Adjunto</th>
                    <?php if ($periodoid == 0) { ?>
                      <?php if ($es_adm) { ?>
                        <th class="gg-centro">Reenviar Comprobante</th>
                      <?php } ?>
                      <th class="gg-centro">Comprobante Abono</th>
                    <?php } ?>
                  </tr>
                </thead>
                <tbody>
                  <?php $i = 1; ?>
                  <?php foreach ($datoscartola as $cartola) { ?>
                    <tr>
                      <td><?php echo $i; ?></td>
                      <td class="gg-num"><b>$&nbsp;<?php echo number_format($cartola->monto, 0, ".", "."); ?></b></td>
                      <td><i class="fa fa-calendar-o" style="color:#b0a8d6"></i>&nbsp;<?php echo $cartola->fechapago; ?></td>
                      <td><?php echo $cartola->created_at; ?></td>
                      <td class="gg-centro">
                        <?php if ($cartola->nombrearchivo != '') { ?>
                          <a class="gg-ic" href="<?php echo base_url(); ?>uploads/abonos/<?php echo $cartola->idpropiedad . "/" . $cartola->nombrearchivo; ?>" target="_blank" data-toggle="tooltip" title="Abrir Comprobante"><i class="fa fa-paperclip"></i></a>
                        <?php } else { ?>
                          <span class="gg-vacio-celda">&mdash;</span>
                        <?php } ?>
                      </td>
                      <?php if ($periodoid == 0) { ?>
                        <?php if ($es_adm) { ?>
                          <td class="gg-centro">
                            <a href="#" class="gg-ic gg-ic-verde reenvia_comprobante" id="reenvia-<?php echo $cartola->idpropiedad; ?>-<?php echo $cartola->id; ?>" data-toggle="tooltip" title="Reenviar"><i class="fa fa-mail-forward"></i></a>
                          </td>
                        <?php } ?>
                        <td class="gg-centro">
                          <a class="gg-ic gg-ic-ambar" href="<?php echo base_url(); ?>payments/download_ingreso/<?php echo $cartola->idpropiedad; ?>/<?php echo $cartola->id; ?>" data-toggle="tooltip" title="Comprobante Ingreso" target="_blank"><i class="fa fa-file-pdf-o"></i></a>
                        </td>
                      <?php } ?>
                    </tr>
                    <?php $i++; ?>
                  <?php } ?>
                </tbody>
              </table>
            </div>
            <div class="gg-panel-foot">
              <a href="javascript:history.back(1)" class="gg-btn gg-btn-gris"><i class="fa fa-arrow-left"></i>Volver</a>
            </div>
          </div>

        </section><!-- /.content -->


    <script type="text/javascript">
      $(function () {
        $('.table').dataTable({
          "bLengthChange": true,
          "bFilter": true,
          "bInfo": true,
          "bAutoWidth": true,
          "aLengthMenu" : [[5,10,50,100,-1],[5,10,50,100,'All']],
          "iDisplayLength": 5,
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
      });
    </script>


    <script>

$(function(){
  $('.reenvia_comprobante').on('click',function(e){
      e.preventDefault();
      var id = $(this).attr('id');
      var array_id = id.split("-");
      var idpropiedad = array_id[1];
      var idcartola = array_id[2];
      $.LoadingOverlay("show",{
        color           : "rgba(255, 255, 255, 0.8)",
      });
      $.ajax({
            type: "POST",
            url: '<?php echo base_url();?>payments/reenviar_comprobante/'+ idpropiedad + '/' + idcartola,
            dataType: 'json'
        }).success(function(response) {
            $.LoadingOverlay("hide");
            $.gritter.add({
              title: 'Atenci&oacute;n!',
              text: 'Se ha reenviado el comprobante de abono al propietario al mail <b><?php echo $mail; ?></b>. ',
              image: '<?php echo base_url(); ?>img/send_mail.png',
              sticky: false,
              time: 3000
            });
        });


  })

  if ($.fn.tooltip) { $('[data-toggle="tooltip"]').tooltip({container: 'body'}); }

});

    </script>
