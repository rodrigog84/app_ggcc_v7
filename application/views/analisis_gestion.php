<?php get_instance()->load->view('dashboard_estilos'); ?>
        <!-- Main content -->
        <section class="content">

          <div class="db-head">
            <div>
              <h2>An&aacute;lisis de Gesti&oacute;n</h2>
              <p><i class="fa fa-building-o"></i><b><?php echo $this->session->userdata('comunidadnombre'); ?></b> &nbsp;&middot;&nbsp; Evoluci&oacute;n de la cobranza, la deuda y el flujo de caja</p>
            </div>
            <div class="db-acciones">
              <a href="<?php echo base_url();?>main/dashboard" class="db-btn"><i class="fa fa-arrow-left"></i>&nbsp; Volver al inicio</a>
            </div>
          </div>

          <!-- Gráficos de análisis (se cargan por AJAX, uno por gráfico) -->
          <div class="row">
            <div class="col-md-5">
              <div class="db-panel">
                <div class="db-panel-head"><i class="fa fa-hourglass-half"></i>Antig&uuml;edad de la Deuda <span class="db-head-nota" id="db-antiguedad-nota"></span></div>
                <div class="db-panel-body">
                  <div id="container3" class="db-grafico"><div class="db-sk db-sk-grafico"></div></div>
                </div>
              </div>
            </div>
            <div class="col-md-7">
              <div class="db-panel">
                <div class="db-panel-head"><i class="fa fa-percent"></i>Cobranza por Per&iacute;odo: Emitido vs. Pagado <span class="db-head-nota" id="db-cobranza-nota"></span></div>
                <div class="db-panel-body">
                  <div id="container4" class="db-grafico"><div class="db-sk db-sk-grafico"></div></div>
                </div>
              </div>
            </div>
          </div><!-- /.row -->

          <div class="row">
            <div class="col-md-12">
              <div class="db-panel">
                <div class="db-panel-head"><i class="fa fa-exchange"></i>Ingresos vs. Egresos &Uacute;ltimos 12 Meses <span class="db-head-nota" id="db-flujo-nota"></span></div>
                <div class="db-panel-body">
                  <div id="container5" class="db-grafico"><div class="db-sk db-sk-grafico"></div></div>
                </div>
              </div>
            </div>
          </div><!-- /.row -->



        </section><!-- /.content -->


<script>
$(function () {
    Highcharts.setOptions({ lang: { thousandsSep: '.' } });

    // ---- Gráficos adicionales: cada uno se pide por separado y carga en paralelo ----
    function pesos(v) { return '$ ' + number_format(v, 0, '.', '.'); }
    function mensajeGrafico(contenedor, icono, texto) {
        $('#' + contenedor).html('<div class="db-error-carga" style="padding-top:110px;"><i class="fa ' + icono + '"></i>' + texto + '</div>');
    }
    function cargarGrafico(tipo, contenedor, dibujar) {
        $.ajax({
            url: '<?php echo base_url(); ?>main/dashboard_graficos/' + tipo,
            dataType: 'json',
            cache: false
        }).done(function (resp) {
            if (resp && resp.data) {
                $('#' + contenedor).empty();
                dibujar(resp.data);
            } else {
                mensajeGrafico(contenedor, 'fa-exclamation-circle', 'No fue posible cargar el gr&aacute;fico');
            }
        }).fail(function () {
            mensajeGrafico(contenedor, 'fa-exclamation-circle', 'No fue posible cargar el gr&aacute;fico');
        });
    }

    // 1) Antigüedad de la deuda
    cargarGrafico('antiguedad', 'container3', function (d) {
        var valores = [d.vigente, d.d1_30, d.d31_60, d.d61_90, d.d90_mas];
        var total = 0, i;
        for (i = 0; i < valores.length; i++) { total += valores[i]; }
        if (total <= 0) { mensajeGrafico('container3', 'fa-smile-o', 'No hay deuda pendiente'); return; }
        $('#db-antiguedad-nota').html('Total adeudado: <b>' + pesos(total) + '</b> &middot; M&aacute;s de 90 d&iacute;as: <b>' + Math.round(d.d90_mas / total * 100) + '%</b>');
        var colores = ['#00a65a', '#f6c344', '#f39c12', '#e8743b', '#dd4b39'];
        var puntos = [];
        for (i = 0; i < valores.length; i++) { puntos.push({ y: valores[i], color: colores[i] }); }
        $('#container3').highcharts({
            chart: { type: 'column', style: { fontFamily: 'inherit' } },
            title: { text: null },
            credits: { enabled: false },
            legend: { enabled: false },
            xAxis: { categories: ['Por vencer', '1-30 d&iacute;as', '31-60 d&iacute;as', '61-90 d&iacute;as', 'M&aacute;s de 90 d&iacute;as'], labels: { useHTML: true } },
            yAxis: { min: 0, title: { text: null }, labels: { formatter: function () { return number_format(this.value, 0, '.', '.'); } } },
            tooltip: {
                formatter: function () {
                    return '<b>' + this.x + '</b><br/>' + pesos(this.y) + ' (' + (this.y / total * 100).toFixed(1) + '% del total)';
                }
            },
            plotOptions: {
                column: {
                    borderWidth: 0,
                    borderRadius: 3,
                    dataLabels: { enabled: true, formatter: function () { return this.y > 0 ? pesos(this.y) : ''; }, style: { fontWeight: 'normal', textShadow: 'none', color: '#546e7a', fontSize: '10px' } }
                }
            },
            series: [{ name: 'Saldo adeudado', data: puntos }]
        });
    });

    // 2) Cobranza por período: emitido vs. pagado
    cargarGrafico('cobranza', 'container4', function (filas) {
        if (!filas.length) { mensajeGrafico('container4', 'fa-inbox', 'A&uacute;n no hay per&iacute;odos publicados'); return; }
        var cats = [], emitido = [], pagado = [], porc = [];
        for (var i = 0; i < filas.length; i++) {
            cats.push(String(filas[i].periodo).replace(/^(\S{3})\S*\s+(\d{4})$/, '$1 $2')); emitido.push(filas[i].emitido); pagado.push(filas[i].pagado); porc.push(filas[i].porc);
        }
        var sumE = 0, sumP = 0, k;
        for (k = 0; k < filas.length; k++) { sumE += filas[k].emitido; sumP += filas[k].pagado; }
        var prom = sumE > 0 ? Math.round(sumP / sumE * 1000) / 10 : 0;
        $('#db-cobranza-nota').html('&Uacute;ltimo per&iacute;odo: <b>' + filas[filas.length - 1].porc + '%</b> pagado &middot; Promedio 12 per&iacute;odos: <b>' + prom + '%</b>');
        $('#container4').highcharts({
            chart: { zoomType: 'xy', style: { fontFamily: 'inherit' } },
            title: { text: null },
            credits: { enabled: false },
            legend: { itemStyle: { fontWeight: 'normal', color: '#546e7a' } },
            xAxis: { categories: cats },
            yAxis: [
                { min: 0, title: { text: null }, labels: { formatter: function () { return number_format(this.value, 0, '.', '.'); } } },
                { min: 0, max: 100, title: { text: null }, opposite: true, gridLineWidth: 0, labels: { format: '{value}%', style: { color: '#605ca8' } } }
            ],
            tooltip: {
                shared: true,
                formatter: function () {
                    var s = '<b>' + this.x + '</b>';
                    for (var j = 0; j < this.points.length; j++) {
                        var p = this.points[j];
                        s += '<br/><span style="color:' + p.series.color + '">&#9679;</span> ' + p.series.name + ': ' + (p.series.type === 'line' ? p.y + '%' : pesos(p.y));
                    }
                    return s;
                }
            },
            plotOptions: { column: { borderWidth: 0, borderRadius: 2, grouping: true } },
            series: [
                { name: 'Emitido', type: 'column', data: emitido, color: '#c9c6e8' },
                { name: 'Pagado', type: 'column', data: pagado, color: '#00a65a' },
                { name: '% pagado', type: 'line', yAxis: 1, data: porc, color: '#605ca8', marker: { radius: 4 } }
            ]
        });
    });

    // 3) Ingresos vs. egresos por mes
    cargarGrafico('flujo', 'container5', function (meses) {
        var cats = [], ing = [], egr = [], neto = [], hay = false;
        for (var i = 0; i < meses.length; i++) {
            cats.push(meses[i].mes); ing.push(meses[i].ingresos); egr.push(meses[i].egresos); neto.push(meses[i].neto);
            if (meses[i].ingresos > 0 || meses[i].egresos > 0) { hay = true; }
        }
        if (!hay) { mensajeGrafico('container5', 'fa-inbox', 'Sin movimientos en los &uacute;ltimos 12 meses'); return; }
        var totalNeto = 0, m;
        for (m = 0; m < neto.length; m++) { totalNeto += neto[m]; }
        $('#db-flujo-nota').html('Resultado neto 12 meses: <b style="color:' + (totalNeto >= 0 ? '#00a65a' : '#dd4b39') + '">' + (totalNeto < 0 ? '-' : '') + pesos(Math.abs(totalNeto)) + '</b>');
        $('#container5').highcharts({
            chart: { type: 'column', style: { fontFamily: 'inherit' } },
            title: { text: null },
            credits: { enabled: false },
            legend: { itemStyle: { fontWeight: 'normal', color: '#546e7a' } },
            xAxis: { categories: cats },
            yAxis: { title: { text: null }, labels: { formatter: function () { return number_format(this.value, 0, '.', '.'); } } },
            tooltip: {
                shared: true,
                formatter: function () {
                    var s = '<b>' + this.x + '</b>';
                    for (var j = 0; j < this.points.length; j++) {
                        var p = this.points[j];
                        s += '<br/><span style="color:' + p.series.color + '">&#9679;</span> ' + p.series.name + ': ' + pesos(p.y);
                    }
                    return s;
                }
            },
            plotOptions: { column: { borderWidth: 0, borderRadius: 2 } },
            series: [
                { name: 'Ingresos', type: 'column', data: ing, color: '#00a65a' },
                { name: 'Egresos', type: 'column', data: egr, color: '#dd4b39' },
                { name: 'Resultado neto', type: 'line', data: neto, color: '#605ca8', marker: { radius: 4 } }
            ]
        });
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