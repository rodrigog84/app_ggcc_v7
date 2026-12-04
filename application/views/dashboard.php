<?php
  // ---- Datos de presentación (no alteran la lógica del dashboard) ----
  $db_dias   = array('Domingo','Lunes','Martes','Mi&eacute;rcoles','Jueves','Viernes','S&aacute;bado');
  $db_meses  = array(1=>'enero','febrero','marzo','abril','mayo','junio','julio','agosto','septiembre','octubre','noviembre','diciembre');
  $db_fecha  = $db_dias[(int)date('w')] . ' ' . date('j') . ' de ' . $db_meses[(int)date('n')] . ' de ' . date('Y');
  $db_nombre = trim((string)$this->session->userdata('name'));
  $db_nombre = $db_nombre != '' ? ucwords($db_nombre) : '';
?>
<?php get_instance()->load->view('dashboard_estilos'); ?>

        <!-- Main content -->
        <section class="content">

          <!-- Encabezado -->
          <div class="db-head">
            <div>
              <h2><?php echo $db_nombre != '' ? 'Hola, ' . htmlspecialchars($db_nombre, ENT_QUOTES, 'UTF-8') : 'Panel de Control'; ?></h2>
              <p><i class="fa fa-calendar-o"></i><?php echo $db_fecha; ?> &nbsp;&middot;&nbsp; Resumen de <b><?php echo $this->session->userdata('comunidadnombre'); ?></b></p>
            </div>
            <div class="db-acciones">
              <a href="http://tugastocomun.cl/home/wp-content/uploads/2015/06/Manual-Usuario-TuGastoComun.pdf" target="_blank" class="db-btn">
                <i class="fa fa-file-pdf-o"></i>&nbsp; Manual de Uso
              </a>
              <a href="<?php echo base_url();?>main/analisis_gestion" class="db-btn">
                <i class="fa fa-line-chart"></i>&nbsp; An&aacute;lisis de Gesti&oacute;n
              </a>
              <?php if($num_comunidades > 1){ ?>
              <a href="<?php echo base_url();?>main/destroy_data_session" class="db-btn">
                <i class="fa fa-repeat"></i>&nbsp; Cambiar Comunidad
              </a>
              <?php } ?>
              <?php //if($this->session->userdata('comunidadid') == 17 || $this->session->userdata('comunidadid') == 19 || $this->session->userdata('comunidadid') == 25 || $this->session->userdata('comunidadid') == 71){ ?>
              <?php //if($this->session->userdata('user_id') == 1){ ?>
              <a href="<?php echo base_url();?>payments/pay_webpay" class="db-btn db-btn-primario">
                <i class="fa fa-money"></i>&nbsp; Pago Transbank
              </a>
              <img src="<?php echo base_url();?>img/webpay_una_fila.png" class="db-webpay" alt="Webpay">
              <?php //} ?>
            </div>
          </div>

          <!-- Indicadores del momento (se cargan por AJAX para no retrasar la carga del dashboard) -->
          <div id="db-pulso-wrap">
            <div class="db-pulso">
              <?php for($db_i = 0; $db_i < 4; $db_i++){ ?>
              <div class="db-card db-esqueleto"><div class="db-sk db-sk-l"></div><div class="db-sk db-sk-v"></div><div class="db-sk db-sk-s"></div></div>
              <?php } ?>
            </div>
          </div>

          <!-- Indicadores principales -->
          <div class="db-kpis">

            <div class="db-card db-kpi">
              <div class="db-kpi-top">
                <div class="db-kpi-ico db-ic-ambar"><i class="fa fa-building-o"></i></div>
                <div class="db-kpi-cuerpo">
                  <div class="db-label">Propiedades Condominio</div>
                  <div class="db-valor"><?php echo $datos_dashboard['numpropiedades'];?></div>
                </div>
              </div>
              <div class="db-kpi-pie"><a href="<?php echo base_url();?>admins/admin_propiedades">M&aacute;s Informaci&oacute;n <i class="fa fa-arrow-circle-right"></i></a></div>
            </div>

            <div class="db-card db-kpi">
              <div class="db-kpi-top">
                <div class="db-kpi-ico db-ic-aqua"><i class="fa fa-pie-chart"></i></div>
                <div class="db-kpi-cuerpo">
                  <div class="db-label">Gasto Com&uacute;n sin Cancelar</div>
                  <div class="db-valor">$<?php echo number_format($datos_dashboard['deuda_sin_cancelar'],0,".",".");?> <small><?php echo $datos_dashboard['porc_sin_cancelar'];?>%</small></div>
                </div>
              </div>
              <div class="db-kpi-pie"><a href="<?php echo base_url();?>payments/abonar_ggcc">M&aacute;s Informaci&oacute;n <i class="fa fa-arrow-circle-right"></i></a></div>
            </div>

            <div class="db-card db-kpi">
              <div class="db-kpi-top">
                <div class="db-kpi-ico db-ic-rojo"><i class="fa fa-line-chart"></i></div>
                <div class="db-kpi-cuerpo">
                  <div class="db-label">Deuda Total Condominio</div>
                  <div class="db-valor">$<?php echo number_format($datos_dashboard['deudatotal'],0,".",".");?></div>
                </div>
              </div>
              <div class="db-kpi-pie"><a href="<?php echo base_url();?>reports/cuentas_impagas">M&aacute;s Informaci&oacute;n <i class="fa fa-arrow-circle-right"></i></a></div>
            </div>

            <div class="db-card db-kpi">
              <div class="db-kpi-top">
                <div class="db-kpi-ico db-ic-azul"><i class="fa fa-lock"></i></div>
                <div class="db-kpi-cuerpo">
                  <div class="db-label">Fondo de Reserva Cobrado</div>
                  <div class="db-valor">$<?php echo number_format($datos_dashboard['fondo_reserva'],0,".",".");?></div>
                </div>
              </div>
              <div class="db-kpi-pie"><a href="<?php echo base_url();?>reports/fondo_reserva">M&aacute;s Informaci&oacute;n <i class="fa fa-arrow-circle-right"></i></a></div>
            </div>

            <div class="db-card db-kpi">
              <div class="db-kpi-top">
                <div class="db-kpi-ico db-ic-morado"><i class="fa fa-university"></i></div>
                <div class="db-kpi-cuerpo">
                  <div class="db-label">Saldo Contable Banco</div>
                  <div class="db-valor">$<?php echo number_format($datos_dashboard['saldo_contable'],0,".",".");?></div>
                </div>
              </div>
              <div class="db-kpi-pie"><a href="<?php echo base_url();?>reports/flujo_caja">M&aacute;s Informaci&oacute;n <i class="fa fa-arrow-circle-right"></i></a></div>
            </div>

            <div class="db-card db-kpi">
              <div class="db-kpi-top">
                <div class="db-kpi-ico db-ic-verde"><i class="fa fa-money"></i></div>
                <div class="db-kpi-cuerpo">
                  <div class="db-label">Saldo Contable Disponible</div>
                  <div class="db-valor">$<?php echo number_format($datos_dashboard['saldo_disponible'],0,".",".");?></div>
                </div>
              </div>
              <div class="db-kpi-pie"><a href="<?php echo base_url();?>reports/flujo_caja">M&aacute;s Informaci&oacute;n <i class="fa fa-arrow-circle-right"></i></a></div>
            </div>

          </div>

          <div class="row">
            <div class="col-md-7">
              <!-- Ranking de morosos -->
              <div class="db-panel">
                <div class="db-panel-head"><i class="fa fa-exclamation-triangle"></i>Ranking Morosos</div>
                <div class="db-panel-body db-sin-pad">
                  <div class="table-responsive">
                    <table class="db-tabla">
                      <thead>
                        <tr>
                          <th>Propiedad</th>
                          <th>Responsable</th>
                          <th style="text-align:right">Monto Adeudado</th>
                          <th style="text-align:center">Cuotas Impagas</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php if(count($datos_dashboard['ranking_morosos']) > 0){ ?>
                          <?php $db_pos = 0; foreach ($datos_dashboard['ranking_morosos'] as $moroso) { $db_pos++; ?>
                          <tr>
                            <td><span class="db-rank db-rank-<?php echo $db_pos; ?>"><?php echo $db_pos; ?></span><a class="db-num-prop" href="<?php echo base_url();?>payments/ver_ggcc_adm/<?php echo $moroso->id;?>"><?php echo $moroso->numero;?></a></td>
                            <td><?php echo $moroso->responsable;?></td>
                            <td class="db-monto db-monto-rojo">$&nbsp;<?php echo number_format($moroso->saldo,0,".",".");?></td>
                            <td style="text-align:center"><span class="db-cuotas"><?php echo $moroso->cuentas_impagas;?></span></td>
                          </tr>
                          <?php } ?>
                        <?php }else{ ?>
                          <tr>
                            <td colspan="4" class="db-vacio"><i class="fa fa-smile-o"></i>No existe Informaci&oacute;n</td>
                          </tr>
                        <?php } ?>
                      </tbody>
                    </table>
                  </div><!-- /.table-responsive -->
                </div>
                <div class="db-panel-foot">
                  <a href="<?php echo base_url();?>payments/abonar_ggcc">Ver todas las deudas <i class="fa fa-arrow-right"></i></a>
                </div>
              </div>
            </div><!-- /.col -->

            <div class="col-md-5">
              <!-- Últimos abonos (se carga por AJAX) -->
              <div id="db-abonos-wrap">
                <div class="db-panel">
                  <div class="db-panel-head"><i class="fa fa-download"></i>&Uacute;ltimos Abonos Registrados</div>
                  <div class="db-panel-body">
                    <?php for($db_i = 0; $db_i < 6; $db_i++){ ?>
                    <div class="db-sk db-sk-fila"></div>
                    <?php } ?>
                  </div>
                </div>
              </div>
            </div><!-- /.col -->
          </div><!-- /.row -->


          <div class="row">
            <div class="col-md-7">
              <!-- Consolidado -->
              <div class="db-panel">
                <div class="db-panel-head"><i class="fa fa-bar-chart-o"></i>Gasto Com&uacute;n &Uacute;ltimos 12 Per&iacute;odos</div>
                <div class="db-panel-body">
                  <div id="container" style="min-width: 310px; height: 380px; margin: 0 auto"></div>
                </div>
              </div>
            </div><!-- /.col -->
            <div class="col-md-5">
              <!-- Medios de pago -->
              <div class="db-panel">
                <div class="db-panel-head"><i class="fa fa-pie-chart"></i>Medios de Pago</div>
                <div class="db-panel-body">
                  <div id="container2" style="min-width: 280px; height: 380px; margin: 0 auto"></div>
                </div>
              </div>
            </div><!-- /.col -->
          </div><!-- /.row -->

          <!-- Acceso a la pantalla de análisis -->
          <a href="<?php echo base_url();?>main/analisis_gestion" class="db-callout">
            <span class="db-callout-ico"><i class="fa fa-line-chart"></i></span>
            <span class="db-callout-txt"><b>An&aacute;lisis de Gesti&oacute;n</b><small>Antig&uuml;edad de la deuda, cobranza por per&iacute;odo e ingresos vs. egresos de los &uacute;ltimos meses</small></span>
            <span class="db-callout-go">Ver an&aacute;lisis <i class="fa fa-arrow-right"></i></span>
          </a>

        </section><!-- /.content -->


<script>

$(function () {
    // Indicadores del momento: se piden aparte para que el dashboard cargue sin esperar estas consultas
    $.ajax({
        url: '<?php echo base_url(); ?>main/dashboard_indicadores',
        dataType: 'json',
        cache: false
    }).done(function (resp) {
        if (resp && resp.pulso && resp.abonos) {
            $('#db-pulso-wrap').html(resp.pulso);
            $('#db-abonos-wrap').html(resp.abonos);
        } else {
            $('#db-pulso-wrap').empty();
            $('#db-abonos-wrap .db-panel-body').html('<div class="db-error-carga"><i class="fa fa-exclamation-circle"></i>No fue posible cargar la informaci&oacute;n</div>');
        }
    }).fail(function () {
        $('#db-pulso-wrap').empty();
        $('#db-abonos-wrap .db-panel-body').html('<div class="db-error-carga"><i class="fa fa-exclamation-circle"></i>No fue posible cargar la informaci&oacute;n</div>');
    });

    Highcharts.setOptions({ lang: { thousandsSep: '.' } });

    $('#container').highcharts({
        chart: {
            type: 'column',
            style: { fontFamily: 'inherit' }
        },
        title: {
            text: null
        },
        credits: {
            enabled: false
        },
        xAxis: {
            categories: ['<?php echo $listado_meses; ?>']
        },
        yAxis: {
            min: 0,
            ceiling: Number,
            title: {
                text: 'Valor en Pesos ($)'
            },
            stackLabels: {
                enabled: false,
                style: {
                    fontWeight: 'bold',
                    color: (Highcharts.theme && Highcharts.theme.textColor) || 'gray'
                }
            },
            labels: { /** muestra numero completo ***/
                formatter: function () {
                    return number_format(this.value,0,'.','.');
                }
            }
        },
        legend: {
            itemStyle: { fontWeight: 'normal', color: '#546e7a' }
        },
        tooltip: {
            formatter: function () {
                return '<b>' + this.x + '</b><br/>' +
                    this.series.name + ': $ ' + number_format(this.y) + '<br/>' +
                    'Total: $ ' + number_format(this.point.stackTotal,0,'.','.');
            }
        },
        plotOptions: {
            column: {
                stacking: 'normal',
                borderWidth: 0,
                dataLabels: {
                    enabled: false,
                    color: (Highcharts.theme && Highcharts.theme.dataLabelsColor) || 'white',
                    style: {
                        textShadow: '0 0 3px black'
                    }
                }
            }
        },
        series: [{
            name: 'Gastos Individuales',
            data: [<?php echo $listado_individual; ?>],
            color: '#f6c344'
        },
        {
            name: 'Fondo de Reserva',
            data: [<?php echo $listado_reserva; ?>],
            color: '#00a65a'
        },
        {
            name: 'Deuda Condominio',
            data: [<?php echo $listado_deuda; ?>],
            color: '#dd4b39'
        }]
    });


  $('#container2').highcharts({
        chart: {
            plotBackgroundColor: null,
            plotBorderWidth: null,
            plotShadow: false,
            type: 'pie',
            style: { fontFamily: 'inherit' }
        },
        title: {
            text: null
        },
        tooltip: {
            pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
        },
        credits: {
            enabled: false
        },
        plotOptions: {
            pie: {
                allowPointSelect: true,
                cursor: 'pointer',
                innerSize: '45%',
                colors: ['#605ca8', '#00a65a', '#f39c12', '#3c8dbc', '#dd4b39', '#00c0ef', '#8e7cc3', '#90a4ae'],
                dataLabels: {
                    enabled: true,
                    format: '<b>{point.name}</b>: {point.percentage:.1f} %',
                    style: {
                        color: (Highcharts.theme && Highcharts.theme.contrastTextColor) || 'black',
                        fontWeight: 'normal'
                    }
                }
            }
        },
        series: [{
            name: 'Tasa',
            colorByPoint: true,
            data: [
            <?php foreach ($datos_dashboard['medios_pago'] as $medio) { ?>
              {
                name: "<?php echo $medio->nombre;?>",
                y: <?php echo $medio->monto; ?>
              },
            <?php } ?>
            ]
        }]
    });
});
</script>        

<script>

function number_format(number, decimals, dec_point, thousands_sep) {
  //  discuss at: http://phpjs.org/functions/number_format/
  // original by: Jonas Raoni Soares Silva (http://www.jsfromhell.com)
  // improved by: Kevin van Zonneveld (http://kevin.vanzonneveld.net)
  // improved by: davook
  // improved by: Brett Zamir (http://brett-zamir.me)
  // improved by: Brett Zamir (http://brett-zamir.me)
  // improved by: Theriault
  // improved by: Kevin van Zonneveld (http://kevin.vanzonneveld.net)
  // bugfixed by: Michael White (http://getsprink.com)
  // bugfixed by: Benjamin Lupton
  // bugfixed by: Allan Jensen (http://www.winternet.no)
  // bugfixed by: Howard Yeend
  // bugfixed by: Diogo Resende
  // bugfixed by: Rival
  // bugfixed by: Brett Zamir (http://brett-zamir.me)
  //  revised by: Jonas Raoni Soares Silva (http://www.jsfromhell.com)
  //  revised by: Luke Smith (http://lucassmith.name)
  //    input by: Kheang Hok Chin (http://www.distantia.ca/)
  //    input by: Jay Klehr
  //    input by: Amir Habibi (http://www.residence-mixte.com/)
  //    input by: Amirouche
  //   example 1: number_format(1234.56);
  //   returns 1: '1,235'
  //   example 2: number_format(1234.56, 2, ',', ' ');
  //   returns 2: '1 234,56'
  //   example 3: number_format(1234.5678, 2, '.', '');
  //   returns 3: '1234.57'
  //   example 4: number_format(67, 2, ',', '.');
  //   returns 4: '67,00'
  //   example 5: number_format(1000);
  //   returns 5: '1,000'
  //   example 6: number_format(67.311, 2);
  //   returns 6: '67.31'
  //   example 7: number_format(1000.55, 1);
  //   returns 7: '1,000.6'
  //   example 8: number_format(67000, 5, ',', '.');
  //   returns 8: '67.000,00000'
  //   example 9: number_format(0.9, 0);
  //   returns 9: '1'
  //  example 10: number_format('1.20', 2);
  //  returns 10: '1.20'
  //  example 11: number_format('1.20', 4);
  //  returns 11: '1.2000'
  //  example 12: number_format('1.2000', 3);
  //  returns 12: '1.200'
  //  example 13: number_format('1 000,50', 2, '.', ' ');
  //  returns 13: '100 050.00'
  //  example 14: number_format(1e-8, 8, '.', '');
  //  returns 14: '0.00000001'

  number = (number + '')
    .replace(/[^0-9+\-Ee.]/g, '');
  var n = !isFinite(+number) ? 0 : +number,
    prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
    sep = (typeof thousands_sep === 'undefined') ? ',' : thousands_sep,
    dec = (typeof dec_point === 'undefined') ? '.' : dec_point,
    s = '',
    toFixedFix = function(n, prec) {
      var k = Math.pow(10, prec);
      return '' + (Math.round(n * k) / k)
        .toFixed(prec);
    };
  // Fix for IE parseFloat(0.55).toFixed(0) = 0;
  s = (prec ? toFixedFix(n, prec) : '' + Math.round(n))
    .split('.');
  if (s[0].length > 3) {
    s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
  }
  if ((s[1] || '')
    .length < prec) {
    s[1] = s[1] || '';
    s[1] += new Array(prec - s[1].length + 1)
      .join('0');
  }
  return s.join(dec);
}

</script>