<style>
  .pago-card { max-width: 560px; margin: 24px auto; background: #fff; border-radius: 6px; border-top: 5px solid #605ca8; box-shadow: 0 1px 4px rgba(0,0,0,.12); text-align: center; padding: 34px 34px 28px; }
  .pago-card .pago-icono { width: 84px; height: 84px; line-height: 84px; border-radius: 50%; margin: 0 auto 18px; font-size: 44px; color: #fff; }
  .pago-card h2 { margin: 0 0 10px; font-size: 24px; font-weight: 600; color: #153643; }
  .pago-card .pago-texto { font-size: 15px; line-height: 22px; color: #44525f; margin: 0 auto; max-width: 440px; }
  .pago-card .pago-aviso { text-align: left; margin: 20px 0 0; padding: 12px 16px; border-left: 4px solid; font-size: 13px; line-height: 19px; color: #153643; }
  .pago-card .pago-detalle { width: 100%; margin: 22px 0 0; border-collapse: collapse; text-align: left; }
  .pago-card .pago-detalle td { padding: 9px 2px; border-bottom: 1px solid #eceff1; font-size: 14px; color: #153643; }
  .pago-card .pago-detalle td:first-child { color: #78909c; width: 42%; }
  .pago-card .pago-detalle td:last-child { font-weight: 600; }
  .pago-card .pago-acciones { margin-top: 26px; }
  .pago-card .btn-tgc { background: #605ca8; border-color: #605ca8; color: #fff; padding: 8px 20px; margin: 0 4px 6px; }
  .pago-card .btn-tgc:hover { background: #4f4b95; border-color: #4f4b95; color: #fff; }
  .pago-card .btn-tgc-sec { padding: 8px 20px; margin: 0 4px 6px; }
  .pago-card .pago-ok    { background: #00a65a; } .pago-card .pago-aviso-ok    { border-color: #00a65a; background: #e8f6ee; }
  .pago-card .pago-wait  { background: #f39c12; } .pago-card .pago-aviso-wait  { border-color: #f39c12; background: #fff8e6; }
  .pago-card .pago-error { background: #dd4b39; } .pago-card .pago-aviso-error { border-color: #dd4b39; background: #fdecea; }
  .pago-card .pago-load  { background: #605ca8; }
</style>

<section class="content">
  <div class="row">
    <div class="col-md-12">
      <div class="pago-card" id="pago-card">
        <div class="pago-icono pago-load" id="pago-icono"><i class="fa fa-circle-o-notch fa-spin"></i></div>
        <h2 id="pago-titulo">Verificando su pago</h2>
        <p class="pago-texto" id="pago-texto">Estamos confirmando su pago con Webpay. Por favor no cierre ni recargue esta página.</p>
        <div id="pago-aviso" class="pago-aviso" style="display:none;"></div>
        <table class="pago-detalle" id="pago-detalle" style="display:none;"><tbody></tbody></table>
        <div class="pago-acciones" id="pago-acciones" style="display:none;"></div>
      </div>
    </div>
  </div>
</section>

<script>

$(document).ready(function() {

  var urlInicio = '<?php echo base_url();?>main/dashboard';
  var urlGgcc = '<?php echo base_url();?>payments/ver_ggcc';

  function formatoPesos(valor) {
    var n = parseInt(valor, 10);
    return isNaN(n) ? '' : '$ ' + n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
  }

  function formatoFecha(texto) {  // "2026-12-03 21:30:15" -> "03/12/2026 21:30"
    var m = /^(\d{4})-(\d{2})-(\d{2})[ T](\d{2}):(\d{2})/.exec(texto || '');
    return m ? m[3] + '/' + m[2] + '/' + m[1] + ' ' + m[4] + ':' + m[5] : (texto || '');
  }

  // estado: ok | wait | error
  function mostrar(estado, icono, titulo, texto, aviso, filas, botones) {
    $('#pago-icono').attr('class', 'pago-icono pago-' + estado).html('<i class="fa ' + icono + '"></i>');
    $('#pago-card').css('border-top-color', estado == 'ok' ? '#00a65a' : (estado == 'wait' ? '#f39c12' : '#dd4b39'));
    $('#pago-titulo').text(titulo);
    $('#pago-texto').text(texto);

    if (aviso) {
      $('#pago-aviso').attr('class', 'pago-aviso pago-aviso-' + estado).text(aviso).show();
    } else {
      $('#pago-aviso').hide();
    }

    var $tbody = $('#pago-detalle tbody').empty();
    $.each(filas || [], function(i, fila) {
      if (fila[1]) {
        $tbody.append($('<tr>').append($('<td>').text(fila[0])).append($('<td>').text(fila[1])));
      }
    });
    $('#pago-detalle').toggle($tbody.children().length > 0);

    var $acciones = $('#pago-acciones').empty();
    $.each(botones || [], function(i, boton) {
      $acciones.append($('<a>').attr('href', boton[1]).addClass('btn ' + (boton[2] ? 'btn-tgc' : 'btn-default btn-tgc-sec')).text(boton[0]));
    });
    $('#pago-acciones').show();
  }

  function mostrarError(texto) {
    mostrar('error', 'fa-times', 'No pudimos completar el pago', texto,
      'Si su banco le informó un cargo por este pago, comuníquese con la administración indicando la fecha y el monto.',
      [], [['Volver a Gasto Común', urlGgcc, true], ['Ir al inicio', urlInicio, false]]);
  }

<?php if($token == ''){ ?>

  mostrarError('No encontramos el pago que intenta consultar. Es posible que el enlace haya expirado o que el pago no se haya iniciado.');

<?php }else{ ?>

  const request = async () => {
    try {
      const response = await fetch('https://<?php echo BASE_URL_PAYKU;?>/api/transaction/<?php echo $token;?>', {
        method: 'GET',
        headers: {
          'Content-Type': 'application/json',
          'Authorization': 'Bearer <?php echo $datoscomunidad->token_pagoonline; ?>'
        },
      });
      const result = await response.json();
      console.log(result);

      var pago = result.payment || {};
      var filas = [
        ['Monto', formatoPesos(result.amount)],
        ['Fecha', formatoFecha(pago.end || result.created_at)],
        ['Medio de pago', pago.media || ''],
        ['N° de transacción', pago.transaction_id || '']
      ];

      if (result.status == 'success') {

        // se registra el abono en el sistema (el servidor lo hace una sola vez aunque esta página se recargue)
        $.ajax({
          type: "POST",
          url: '<?php echo base_url();?>payments/pagoonlineprop/',
          dataType: 'text',
          data : {
            "payment": result.payment,
            "token": '<?php echo $token;?>',
            "etapaproceso" : 2
          }
        }).done(function() {

          mostrar('ok', 'fa-check', '¡Pago recibido!',
            'Su pago a través de Webpay fue aprobado y quedó registrado en su cuenta.',
            'Su pago quedará confirmado cuando la administración lo verifique en la cartola bancaria. Entonces le enviaremos el comprobante de pago a su correo.',
            filas, [['Ver mi Gasto Común', urlGgcc, true], ['Ir al inicio', urlInicio, false]]);

        }).fail(function() {

          mostrar('wait', 'fa-exclamation', 'Pago aprobado, falta registrarlo',
            'Webpay aprobó su pago, pero no pudimos registrarlo automáticamente en su cuenta.',
            'No vuelva a pagar. Comuníquese con la administración indicando los datos de esta transacción para que la registre.',
            filas, [['Ir al inicio', urlInicio, true]]);

        });

      } else if (result.status == 'pending') {

        mostrar('wait', 'fa-clock-o', 'Pago en proceso',
          'Aún no recibimos la confirmación de Webpay para este pago.',
          'No vuelva a pagar. Revise nuevamente en unos minutos desde su Gasto Común; si el pago fue aprobado se registrará automáticamente.',
          filas, [['Ver mi Gasto Común', urlGgcc, true], ['Ir al inicio', urlInicio, false]]);

      } else {

        mostrarError('El pago no fue aprobado por Webpay, por lo que no se registró ningún abono en su cuenta.');

      }
    } catch (e) {
      console.log(e);
      mostrar('wait', 'fa-exclamation', 'No pudimos verificar su pago',
        'No logramos consultar el estado del pago en este momento.',
        'No vuelva a pagar. Intente recargar esta página en unos minutos; si el problema continúa, comuníquese con la administración.',
        [], [['Ir al inicio', urlInicio, true]]);
    }
  }

  request();

<?php } ?>

/*

////success
amount: "100"
created_at: "2022-06-23 16:33:23"
email: "rgonzalez@tugastocomun.cl"
full_name: null
gateway_response: {status: 'success', message: 'successful transaction'}
id: "trxde6fedbf2e78e8fea"
order: "kUPhbydFopq5QUORvLaR"
payment: {start: '2022-06-23 16:33:23', end: '2022-06-23 16:34:33', media: 'Webpay plus', transaction_id: '16560164033441', payment_key: '16560164033441', …}
status: "success"
subject: "Pago Mensualidad TGC"


/// pending
amount: "100"
created_at: "2022-06-23 16:50:19"
email: "rgonzalez@tugastocomun.cl"
full_name: null
gateway_response: {status: 'pending', message: 'waiting response'}
id: "trx0e0391e2cf2d1f32e"
order: "DszMLS3aaeZTIvQcMuil"
payment: []
status: "pending"
subject: "Pago Mensualidad TGC"

*/

});

</script>
