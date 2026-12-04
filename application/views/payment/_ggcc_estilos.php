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

          @media (max-width: 991px) { .gg-kpis { grid-template-columns: 1fr; } .gg-hero-acc { justify-content: flex-start; } }
</style>
