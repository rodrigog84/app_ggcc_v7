<?php // Estilos compartidos de las pantallas "Gasto Común" de una propiedad (listado, cartola de pagos y detalle). ?>
<style>
          /* ====== Gasto Común de la propiedad · diseño Tu Gasto Común ====== */
          .gg-aviso { display: flex; align-items: center; gap: 12px; background: #fff; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,.10); padding: 12px 16px; margin-bottom: 16px; border-left: 5px solid #605ca8; position: relative; }
          .gg-aviso .gg-aviso-ico { flex: 0 0 34px; width: 34px; height: 34px; line-height: 34px; text-align: center; border-radius: 50%; font-size: 16px; background: #ede9fb; color: #605ca8; }
          .gg-aviso.gg-aviso-danger { border-left-color: #dd4b39; background: linear-gradient(90deg, #fdf3f1 0%, #fff 60%); } .gg-aviso-danger .gg-aviso-ico { background: #fdecea; color: #dd4b39; }
          .gg-aviso.gg-aviso-success { border-left-color: #00a65a; background: linear-gradient(90deg, #f1fbf5 0%, #fff 60%); } .gg-aviso-success .gg-aviso-ico { background: #e1f5ea; color: #00a65a; }
          .gg-aviso.gg-aviso-warning { border-left-color: #f39c12; background: linear-gradient(90deg, #fff9ec 0%, #fff 60%); } .gg-aviso-warning .gg-aviso-ico { background: #fff3d6; color: #f39c12; }
          .gg-aviso-txt { flex: 1; font-size: 13px; color: #44525f; } .gg-aviso-txt strong { display: block; font-size: 14px; color: #153643; }
          .gg-aviso .close { position: absolute; right: 12px; top: 8px; color: #90a4ae; opacity: 1; }

          .gg-hero { display: flex; align-items: center; gap: 18px; background: #fff; border-radius: 10px; box-shadow: 0 1px 3px rgba(0,0,0,.10); padding: 18px 22px; margin-bottom: 16px; border-top: 3px solid #605ca8; flex-wrap: wrap; }
          .gg-hero-ico { flex: 0 0 56px; width: 56px; height: 56px; line-height: 56px; text-align: center; border-radius: 14px; font-size: 26px; color: #fff; background: linear-gradient(135deg, #605ca8 0%, #8a86d6 100%); box-shadow: 0 4px 10px rgba(96,92,168,.35); }
          .gg-hero-main { flex: 1 1 260px; min-width: 0; }
          .gg-hero-tit { margin: 0; font-size: 22px; font-weight: 600; color: #153643; line-height: 1.2; }
          .gg-hero-tit small { font-size: 13px; color: #90a4ae; margin-left: 6px; }
          .gg-hero-sub { margin-top: 4px; font-size: 13px; color: #607d8b; }
          .gg-hero-sub i { color: #b0a8d6; margin-right: 4px; }
          .gg-chips { margin-top: 8px; display: flex; flex-wrap: wrap; gap: 6px; }
          .gg-chip { display: inline-block; font-size: 12px; background: #f4f3fb; color: #4f4b95; border-radius: 12px; padding: 3px 11px; }
          .gg-chip i { margin-right: 5px; opacity: .7; }
          .gg-hero-acc { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; justify-content: flex-end; }
          .gg-webpay { display: flex; flex-direction: column; align-items: center; gap: 4px; }
          .gg-webpay img { height: 22px; }

          .gg-btn { display: inline-block; height: 36px; line-height: 34px; padding: 0 16px; border-radius: 18px; font-size: 13px; font-weight: 600; text-decoration: none !important; border: 1px solid #605ca8; color: #605ca8; background: #fff; transition: all .15s; cursor: pointer; white-space: nowrap; }
          .gg-btn:hover, .gg-btn:focus { background: #f4f3fb; color: #4f4b95; }
          .gg-btn i { margin-right: 6px; }
          .gg-btn-primario { background: #605ca8; color: #fff; box-shadow: 0 2px 6px rgba(96,92,168,.35); }
          .gg-btn-primario:hover, .gg-btn-primario:focus { background: #4f4b95; color: #fff; }
          .gg-btn-gris { border-color: #cfd8dc; color: #546e7a; }
          .gg-btn-gris:hover { background: #f4f6f7; color: #37474f; }

          .gg-kpis { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-bottom: 16px; }
          .gg-kpi { background: #fff; border-radius: 10px; padding: 14px 18px; box-shadow: 0 1px 3px rgba(0,0,0,.10); position: relative; border-left: 4px solid #cfd8dc; overflow: hidden; }
          .gg-kpi-label { font-size: 11px; letter-spacing: 1px; text-transform: uppercase; color: #78909c; }
          .gg-kpi-valor { font-size: 26px; font-weight: 600; color: #153643; line-height: 1.25; font-variant-numeric: tabular-nums; }
          .gg-kpi-sub { font-size: 12px; color: #90a4ae; }
          .gg-kpi-ico { position: absolute; right: 16px; top: 14px; font-size: 28px; opacity: .18; }
          .gg-kpi-deuda { border-left-color: #dd4b39; background: linear-gradient(135deg, #dd4b39 0%, #ef7a6b 100%); }
          .gg-kpi-aldia { border-left-color: #00a65a; background: linear-gradient(135deg, #00a65a 0%, #3cc98a 100%); }
          .gg-kpi-deuda .gg-kpi-label, .gg-kpi-deuda .gg-kpi-valor, .gg-kpi-deuda .gg-kpi-sub, .gg-kpi-aldia .gg-kpi-label, .gg-kpi-aldia .gg-kpi-valor, .gg-kpi-aldia .gg-kpi-sub { color: #fff; }
          .gg-kpi-deuda .gg-kpi-ico, .gg-kpi-aldia .gg-kpi-ico { color: #fff; opacity: .35; }
          .gg-kpi-ambar { border-left-color: #f39c12; } .gg-kpi-ambar .gg-kpi-valor { color: #c77c02; }
          .gg-kpi-verde { border-left-color: #00a65a; } .gg-kpi-verde .gg-kpi-valor { color: #00a65a; }
          .gg-kpi-morado { border-left-color: #605ca8; } .gg-kpi-morado .gg-kpi-valor { color: #4f4b95; }

          .gg-panel { background: #fff; border-radius: 10px; box-shadow: 0 1px 3px rgba(0,0,0,.10); margin-bottom: 18px; }
          .gg-panel-head { padding: 14px 20px; border-bottom: 1px solid #eceff1; display: flex; align-items: center; gap: 10px; }
          .gg-panel-head h3 { margin: 0; font-size: 17px; font-weight: 600; color: #153643; flex: 1; }
          .gg-panel-head h3 i { color: #605ca8; margin-right: 8px; }
          .gg-panel-head small { color: #90a4ae; font-size: 12px; font-weight: 400; margin-left: 6px; }
          .gg-panel-body { padding: 10px 20px 16px; }
          .gg-panel-foot { padding: 12px 20px; border-top: 1px solid #eceff1; background: #fafbfc; border-radius: 0 0 10px 10px; }

          table.gg-table { border-collapse: separate !important; border-spacing: 0; width: 100% !important; margin-bottom: 8px !important; border: 0 !important; }
          table.gg-table thead th { font-size: 11px; letter-spacing: 1px; text-transform: uppercase; color: #78909c; font-weight: 600; border: 0 !important; border-bottom: 2px solid #e8eaf6 !important; padding: 10px 10px; background: #fafbfc; white-space: nowrap; }
          table.gg-table tbody td { padding: 11px 10px; border: 0 !important; border-bottom: 1px solid #f0f2f5 !important; vertical-align: middle !important; font-size: 13px; color: #153643; background: #fff !important; }
          table.gg-table tbody tr:hover td { background: #f6f5fc !important; }
          table.gg-table tfoot td { padding: 13px 10px; border: 0 !important; border-top: 2px solid #e8eaf6 !important; background: #fafbfc !important; font-size: 14px; color: #153643; }
          table.gg-table thead th.sorting, table.gg-table thead th.sorting_asc, table.gg-table thead th.sorting_desc { padding-right: 28px; }
          .gg-num { text-align: right; white-space: nowrap; font-variant-numeric: tabular-nums; }
          .gg-centro { text-align: center; }
          .gg-periodo { font-weight: 600; white-space: nowrap; }
          .gg-periodo i { color: #b0a8d6; margin-right: 7px; }
          .gg-tag { display: inline-block; font-size: 10px; font-weight: 700; letter-spacing: .5px; text-transform: uppercase; background: #eceff1; color: #78909c; border-radius: 10px; padding: 1px 8px; margin-left: 8px; vertical-align: middle; }
          .gg-pill { display: inline-block; min-width: 72px; text-align: center; font-size: 12px; font-weight: 700; border-radius: 12px; padding: 3px 11px; font-variant-numeric: tabular-nums; }
          .gg-pill-ok { background: #e1f5ea; color: #00844a; }
          .gg-pill-deuda { background: #fdecea; color: #c9302c; }
          .gg-pill i { margin-right: 3px; font-size: 10px; }
          .gg-link { display: inline-block; font-size: 12px; font-weight: 600; color: #605ca8; background: #f4f3fb; border-radius: 12px; padding: 4px 12px; text-decoration: none !important; white-space: nowrap; }
          .gg-link:hover { background: #605ca8; color: #fff; }
          .gg-ic { display: inline-block; width: 32px; height: 32px; line-height: 32px; text-align: center; border-radius: 50%; color: #605ca8; background: #f4f3fb; font-size: 14px; text-decoration: none !important; transition: all .15s; }
          .gg-ic:hover { background: #605ca8; color: #fff; }
          .gg-ic-verde { color: #00844a; background: #e1f5ea; } .gg-ic-verde:hover { background: #00a65a; color: #fff; }
          .gg-ic-ambar { color: #b36b00; background: #fff3d6; } .gg-ic-ambar:hover { background: #f39c12; color: #fff; }
          .gg-vacio-celda { color: #cfd8dc; }

          .gg-panel .dataTables_wrapper .row { margin: 0; }
          .gg-panel .dataTables_filter input, .gg-panel .dataTables_length select { border: 1px solid #d2d6de; border-radius: 16px; padding: 4px 12px; height: 32px; outline: 0; background: #fff; }
          .gg-panel .dataTables_filter input:focus { border-color: #605ca8; }
          .gg-panel .dataTables_info { font-size: 12px; color: #90a4ae; padding-top: 14px; }
          .gg-panel .pagination > li > a { border: 0; border-radius: 16px !important; margin: 0 2px; color: #605ca8; }
          .gg-panel .pagination > .active > a, .gg-panel .pagination > .active > a:hover { background: #605ca8; color: #fff; }

          /* Filtros rápidos del listado */
          .gg-filtros { display: flex; flex-wrap: wrap; gap: 8px; margin: 14px 0 4px; }
          .gg-filtro { border: 1px solid #d9d6ee; background: #fff; color: #605ca8; border-radius: 16px; padding: 5px 14px; font-size: 12px; font-weight: 600; cursor: pointer; outline: 0; transition: all .15s; }
          .gg-filtro:hover { background: #f4f3fb; }
          .gg-filtro.activo { background: #605ca8; border-color: #605ca8; color: #fff; }
          .gg-filtro .gg-n { opacity: .75; margin-left: 4px; font-weight: 400; }
          .gg-nro { display: inline-block; min-width: 46px; text-align: center; font-weight: 700; color: #4f4b95; background: #f4f3fb; border-radius: 8px; padding: 3px 10px; }
          .gg-btn-mini { display: inline-block; height: 28px; line-height: 26px; padding: 0 14px; border-radius: 14px; font-size: 12px; font-weight: 600; background: #605ca8; color: #fff !important; text-decoration: none !important; box-shadow: 0 1px 4px rgba(96,92,168,.35); transition: background .15s; white-space: nowrap; }
          .gg-btn-mini:hover { background: #4f4b95; }
          .gg-btn-mini i { margin-right: 5px; }
          .gg-btn-excel { border-color: #00a65a; color: #00844a; }
          .gg-btn-excel:hover { background: #e1f5ea; color: #00844a; }

          /* Formulario de abono */
          .gg-form-sec { padding: 18px 22px 6px; border-bottom: 1px solid #f0f2f5; }
          .gg-form-sec:last-of-type { border-bottom: 0; }
          .gg-form-tit { display: flex; align-items: center; gap: 10px; margin: 0 0 14px; font-size: 14px; font-weight: 700; color: #153643; }
          .gg-form-tit .gg-paso { flex: 0 0 26px; width: 26px; height: 26px; line-height: 26px; text-align: center; border-radius: 50%; font-size: 12px; color: #fff; background: #605ca8; }
          .gg-form-tit small { font-weight: 400; color: #90a4ae; font-size: 12px; }
          .gg-form label { font-size: 11px; letter-spacing: 1px; text-transform: uppercase; color: #78909c; font-weight: 600; margin-bottom: 5px; }
          .gg-form .form-control { height: 38px; border-radius: 8px; border-color: #d9dde3; box-shadow: none; font-size: 14px; }
          .gg-form .form-control:focus { border-color: #605ca8; box-shadow: 0 0 0 3px rgba(96,92,168,.14); }
          .gg-form .form-control[disabled], .gg-form .form-control[readonly] { background: #f6f7f9; }
          .gg-form .form-control[readonly] { background: #fff; cursor: pointer; }
          .gg-form .input-group-addon { border-radius: 8px 0 0 8px; border-color: #d9dde3; background: #f4f3fb; color: #605ca8; font-weight: 700; }
          .gg-form .input-group .form-control:last-child { border-radius: 0 8px 8px 0; }
          .gg-form .form-group { margin-bottom: 16px; }
          .gg-total-box { display: flex; align-items: center; gap: 12px; background: #f6f5fc; border: 1px dashed #c9c5ea; border-radius: 10px; padding: 12px 16px; margin-bottom: 16px; }
          .gg-total-box .gg-total-txt { flex: 1; font-size: 13px; color: #44525f; }
          .gg-total-box .gg-total-txt b { color: #153643; }
          .gg-total-box label { margin: 0; text-transform: none; letter-spacing: 0; font-size: 13px; color: #153643; }
          .gg-nota { display: flex; gap: 10px; align-items: flex-start; font-size: 12px; color: #607d8b; background: #f8fafb; border-radius: 8px; padding: 10px 14px; margin: 0 22px 14px; }
          .gg-nota i { color: #605ca8; margin-top: 2px; }
          .gg-file { background: #fafbfc; border: 2px dashed #d9dde3; border-radius: 10px; padding: 16px; }
          .gg-file input[type=file] { font-size: 13px; }
          .gg-form-pie { padding: 14px 22px; border-top: 1px solid #eceff1; background: #fafbfc; border-radius: 0 0 10px 10px; display: flex; gap: 10px; flex-wrap: wrap; }
          .gg-form-pie .gg-btn { height: 40px; line-height: 38px; padding: 0 24px; }
          .gg-form-pie .gg-btn[disabled] { opacity: .6; cursor: default; }

          /* Pestañas */
          .gg-tabs { margin: 0; padding: 0 14px; list-style: none; display: flex; flex-wrap: wrap; gap: 4px; border-bottom: 1px solid #eceff1; background: #fafbfc; border-radius: 10px 10px 0 0; }
          .gg-tabs > li { float: none; margin: 0; }
          .gg-tabs > li > a { display: block; padding: 14px 16px 12px; color: #78909c; font-weight: 600; font-size: 13px; border: 0; border-bottom: 3px solid transparent; border-radius: 0 !important; background: transparent !important; margin: 0; }
          .gg-tabs > li > a:hover { color: #605ca8; background: transparent; border-bottom-color: #d9d6ee; }
          .gg-tabs > li.active > a, .gg-tabs > li.active > a:focus, .gg-tabs > li.active > a:hover { color: #605ca8; border: 0; border-bottom: 3px solid #605ca8; background: transparent; }
          .gg-tabs .gg-tab-n { display: inline-block; min-width: 22px; padding: 1px 7px; margin-left: 6px; border-radius: 10px; font-size: 11px; font-weight: 700; background: #eceff1; color: #607d8b; text-align: center; }
          .gg-tabs > li.active .gg-tab-n { background: #605ca8; color: #fff; }
          .gg-tabpane { padding: 14px 20px 20px; }

          /* Acciones de fila */
          .gg-acciones { display: flex; gap: 6px; justify-content: flex-end; align-items: center; white-space: nowrap; }
          .gg-ic-rojo { background: #fdecea; color: #dd4b39 !important; }
          .gg-ic-rojo:hover { background: #dd4b39; color: #fff !important; }
          .gg-ic-off { display: inline-flex; width: 30px; height: 30px; align-items: center; justify-content: center; border-radius: 50%; color: #b0bec5; background: #f4f6f7; cursor: help; }
          .gg-radios { padding-top: 6px; display: flex; align-items: center; }
          .gg-form .gg-radios label { text-transform: none; letter-spacing: 0; font-size: 14px; color: #153643; font-weight: 600; margin: 0 0 0 2px; cursor: pointer; }
          .gg-table td.form-group { margin: 0; }
          .gg-table td.form-group.has-error input.lectura { border-color: #dd4b39; }
          .gg-table td.form-group .help-block { text-align: left; }
          .gg-ic-off.gg-ic-off-ancho { width: 66px; border-radius: 15px; }
          .gg-ic-ph { display: inline-block; width: 30px; height: 30px; }
          .gg-fvenc { white-space: nowrap; color: #607d8b; }
          .gg-concepto { color: #153643; font-weight: 600; }
          .gg-prov { color: #44525f; }
          .gg-monto { font-weight: 700; color: #153643; white-space: nowrap; text-align: right; }
          table.gg-table th.gg-der, table.gg-table td.gg-der { text-align: right; }

          /* Detalle de solo lectura (Ver cuenta) */
          .gg-dl { display: grid; grid-template-columns: repeat(2, 1fr); gap: 0; padding: 8px 22px 16px; }
          .gg-dl > div { padding: 12px 0; border-bottom: 1px solid #f0f2f5; }
          .gg-dl > div.gg-dl-full { grid-column: 1 / -1; }
          .gg-dl dt { font-size: 11px; letter-spacing: 1px; text-transform: uppercase; color: #90a4ae; font-weight: 600; margin: 0 0 3px; }
          .gg-dl dd { margin: 0; font-size: 15px; color: #153643; font-weight: 600; word-break: break-word; }
          .gg-dl dd.gg-dl-vacio { color: #b0bec5; font-weight: 400; }

          /* Tablas editables (lecturas) */
          .gg-table input.lectura { width: 120px; height: 32px; border: 1px solid #d9dde3; border-radius: 6px; padding: 0 8px; text-align: right; font-size: 13px; }
          .gg-table input.lectura:focus { border-color: #605ca8; box-shadow: 0 0 0 3px rgba(96,92,168,.14); outline: 0; }
          .gg-table tfoot th { background: #f4f3fb; color: #4f4b95; font-size: 13px; }
          .gg-form .help-block { font-size: 12px; color: #90a4ae; margin: 5px 0 0; }
          .gg-info-lista p { margin: 0 0 3px; }
          .gg-info-lista .gg-info-et { font-size: 11px; letter-spacing: 1px; text-transform: uppercase; color: #90a4ae; font-weight: 600; margin-top: 12px; }
          .gg-info-lista .gg-info-val { font-size: 14px; color: #153643; font-weight: 600; }
          .gg-deuda-tag { display: inline-block; background: #fdecea; color: #c0392b; border-radius: 8px; padding: 8px 14px; font-size: 14px; font-weight: 700; }

          @media (max-width: 991px) { .gg-dl { grid-template-columns: 1fr; } }
          @media (max-width: 991px) { .gg-kpis { grid-template-columns: 1fr; } .gg-hero-acc { justify-content: flex-start; } }
</style>
