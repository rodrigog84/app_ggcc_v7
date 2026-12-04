<?php // Estilos compartidos de las pantallas de Conciliación Bancaria (lista, conciliar, eliminar y detalle). ?>
<style>
          /* ====== Conciliación bancaria · diseño Tu Gasto Común ====== */
          .conc-aviso { position: relative; display: flex; align-items: center; gap: 14px; background: #fff; border-radius: 6px; box-shadow: 0 2px 8px rgba(0,0,0,.12); padding: 13px 44px 13px 16px; margin-bottom: 18px; border-left: 5px solid #605ca8; overflow: hidden; transition: opacity .4s ease, transform .4s ease, max-height .4s ease, margin .4s ease, padding .4s ease; max-height: 120px; }
          .conc-aviso.conc-aviso-salir { opacity: 0; transform: translateY(-8px); max-height: 0; margin-bottom: 0; padding-top: 0; padding-bottom: 0; }
          .conc-aviso-ico { flex: 0 0 34px; width: 34px; height: 34px; line-height: 34px; text-align: center; border-radius: 50%; font-size: 16px; background: #ede9fb; color: #605ca8; }
          .conc-aviso-txt { flex: 1 1 auto; font-size: 13px; color: #44525f; }
          .conc-aviso-txt strong { display: block; font-size: 14px; color: #153643; }
          .conc-aviso-x { position: absolute; right: 12px; top: 8px; background: none; border: 0; font-size: 22px; line-height: 1; color: #b0bec5; cursor: pointer; padding: 0 4px; }
          .conc-aviso-x:hover { color: #546e7a; }
          .conc-aviso-success { border-left-color: #00a65a; background: linear-gradient(90deg, #f1fbf5 0%, #fff 60%); } .conc-aviso-success .conc-aviso-ico { background: #e1f5ea; color: #00a65a; }
          .conc-aviso-danger { border-left-color: #dd4b39; background: linear-gradient(90deg, #fdf3f1 0%, #fff 60%); } .conc-aviso-danger .conc-aviso-ico { background: #fdecea; color: #dd4b39; }
          .conc-aviso-warning { border-left-color: #f39c12; background: linear-gradient(90deg, #fff9ec 0%, #fff 60%); } .conc-aviso-warning .conc-aviso-ico { background: #fff3d6; color: #f39c12; }
          .conc-aviso-barra { position: absolute; left: 0; bottom: 0; height: 3px; width: 100%; background: #00a65a; opacity: .45; transform-origin: left; animation: conc-aviso-barra 6s linear forwards; }
          @keyframes conc-aviso-barra { from { transform: scaleX(1); } to { transform: scaleX(0); } }

          .conc-kpis { display: grid; grid-template-columns: 1.5fr repeat(4, 1fr); gap: 14px; margin-bottom: 18px; }
          .conc-kpi { background: #fff; border-radius: 6px; padding: 14px 16px; box-shadow: 0 1px 3px rgba(0,0,0,.10); border-left: 4px solid #cfd8dc; position: relative; }
          .conc-kpi .conc-kpi-label { font-size: 11px; letter-spacing: 1px; text-transform: uppercase; color: #78909c; }
          .conc-kpi .conc-kpi-valor { font-size: 24px; font-weight: 600; color: #153643; line-height: 1.25; }
          .conc-kpi .conc-kpi-sub { font-size: 12px; color: #90a4ae; }
          .conc-kpi .conc-kpi-ico { position: absolute; right: 14px; top: 12px; font-size: 22px; opacity: .25; }
          .conc-kpi-saldo { border-left-color: #605ca8; background: linear-gradient(135deg, #605ca8 0%, #7a76c4 100%); }
          .conc-kpi-saldo .conc-kpi-label, .conc-kpi-saldo .conc-kpi-valor, .conc-kpi-saldo .conc-kpi-sub { color: #fff; }
          .conc-kpi-saldo .conc-kpi-ico { color: #fff; opacity: .35; }
          .conc-kpi-rojo { border-left-color: #dd4b39; } .conc-kpi-rojo .conc-kpi-valor { color: #dd4b39; }
          .conc-kpi-ambar { border-left-color: #f39c12; } .conc-kpi-ambar .conc-kpi-valor { color: #c77c02; }
          .conc-kpi-verde { border-left-color: #00a65a; } .conc-kpi-verde .conc-kpi-valor { color: #00a65a; }
          .conc-kpi-gris { border-left-color: #b0bec5; } .conc-kpi-gris .conc-kpi-valor { color: #78909c; }

          .conc-filtros { background: #fff; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,.10); padding: 14px 18px 6px; margin-bottom: 18px; border-top: 3px solid #605ca8; }
          .conc-filtros label { font-size: 11px; letter-spacing: 1px; text-transform: uppercase; color: #78909c; font-weight: 600; display: block; margin-bottom: 4px; }
          .conc-filtros .form-group { margin-bottom: 10px; }
          .conc-filtros select, .conc-filtros #daterange-btn { width: 100%; text-align: left; height: 36px; border-color: #d2d6de; background: #fff; }
          .conc-filtros #daterange-btn { float: none !important; }
          .conc-filtros .btn-buscar { background: #605ca8; border-color: #605ca8; color: #fff; height: 36px; font-weight: 600; }
          .conc-filtros .btn-buscar:hover { background: #4f4b95; border-color: #4f4b95; }

          .conc-panel { background: #fff; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,.10); }
          .conc-panel-head { padding: 14px 18px; border-bottom: 1px solid #eceff1; }
          .conc-panel-head h3 { margin: 0; font-size: 17px; font-weight: 600; color: #153643; }
          .conc-panel-head small { color: #90a4ae; font-size: 12px; margin-left: 6px; }
          .conc-panel-body { padding: 8px 18px 14px; }

          table.conc-table { border-collapse: separate; border-spacing: 0; width: 100%; }
          table.conc-table thead th { font-size: 11px; letter-spacing: 1px; text-transform: uppercase; color: #78909c; font-weight: 600; border-bottom: 2px solid #e8eaf6 !important; border-top: 0 !important; padding: 10px 8px; white-space: nowrap; background: #fafbfc; }
          table.conc-table tbody td { padding: 11px 8px; border-top: 0 !important; border-bottom: 1px solid #f0f2f5; vertical-align: middle !important; font-size: 13px; color: #153643; }
          table.conc-table tbody tr:hover td { background: #f6f5fc; }
          table.conc-table tr.conc-anulado td { opacity: .55; }
          table.conc-table tr.conc-anulado .conc-monto { text-decoration: line-through; }
          .conc-fecha { white-space: nowrap; color: #44525f; }
          .conc-glosa { font-weight: 500; }
          .conc-tipo { display: inline-block; width: 28px; height: 28px; line-height: 28px; text-align: center; border-radius: 50%; margin-right: 8px; font-size: 13px; vertical-align: middle; }
          .conc-tipo-a, .conc-tipo-i { background: #e8f6ee; color: #00a65a; }
          .conc-tipo-p { background: #fdecea; color: #dd4b39; }
          .conc-trans { font-family: Consolas, Menlo, monospace; font-size: 12px; background: #f4f3fb; color: #605ca8; padding: 2px 7px; border-radius: 4px; }
          .conc-monto, .conc-saldo { text-align: right; white-space: nowrap; font-variant-numeric: tabular-nums; }
          .conc-monto { font-weight: 600; }
          .conc-monto.conc-pos { color: #00a65a; } .conc-monto.conc-neg { color: #dd4b39; }
          .conc-saldo { color: #78909c; }
          .conc-pill { display: inline-block; padding: 3px 11px; border-radius: 12px; font-size: 11px; font-weight: 600; white-space: nowrap; }
          .conc-pill-rojo { background: #fdecea; color: #c0392b; }
          .conc-pill-ambar { background: #fff3d6; color: #a76500; }
          .conc-pill-verde { background: #e1f5ea; color: #00814a; }
          .conc-pill-gris { background: #eceff1; color: #78909c; }
          .conc-accion-conciliar { display: inline-block; padding: 4px 12px; border: 1px solid #605ca8; border-radius: 4px; color: #605ca8; font-weight: 600; font-size: 12px; }
          .conc-accion-conciliar:hover { background: #605ca8; color: #fff; text-decoration: none; }
          .conc-accion-fecha { color: #153643; font-weight: 600; border-bottom: 1px dashed #b0bec5; }
          .conc-accion-fecha:hover { color: #605ca8; text-decoration: none; border-bottom-color: #605ca8; }
          .conc-check { color: #00a65a; margin-left: 4px; }
          .conc-iconos { white-space: nowrap; text-align: right; }
          .conc-iconos a, .conc-iconos span.conc-icono-off { display: inline-block; width: 30px; height: 30px; line-height: 30px; text-align: center; border-radius: 50%; color: #78909c; font-size: 15px; }
          .conc-iconos a:hover { background: #ede9fb; color: #605ca8; }
          .conc-iconos a.conc-icono-del:hover { background: #fdecea; color: #dd4b39; }
          .conc-iconos span.conc-icono-off { color: #dd4b39; opacity: .6; }
          .conc-panel .dataTables_filter input { border: 1px solid #d2d6de; border-radius: 4px; padding: 4px 8px; margin-left: 6px; }
          .conc-panel .dataTables_length select { border: 1px solid #d2d6de; border-radius: 4px; padding: 3px 6px; }
          @media (max-width: 992px) { .conc-kpis { grid-template-columns: 1fr 1fr; } .conc-kpi-saldo { grid-column: 1 / -1; } }

          /* ====== Pantallas de detalle / conciliar / eliminar (cv-*) ====== */
          .cv-hero { background: #fff; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,.10); padding: 18px 22px; display: flex; align-items: center; gap: 16px; border-left: 5px solid #605ca8; margin-bottom: 18px; }
          .cv-hero.cv-pos { border-left-color: #00a65a; } .cv-hero.cv-neg { border-left-color: #dd4b39; }
          .cv-hero-ico { flex: 0 0 54px; width: 54px; height: 54px; line-height: 54px; text-align: center; border-radius: 50%; font-size: 22px; background: #ede9fb; color: #605ca8; }
          .cv-pos .cv-hero-ico { background: #e8f6ee; color: #00a65a; } .cv-neg .cv-hero-ico { background: #fdecea; color: #dd4b39; }
          .cv-hero-tit { flex: 1 1 auto; min-width: 0; }
          .cv-eyebrow { font-size: 11px; letter-spacing: 1px; text-transform: uppercase; color: #78909c; font-weight: 600; }
          .cv-hero-tit h2 { margin: 2px 0 0; font-size: 19px; font-weight: 600; color: #153643; line-height: 1.3; }
          .cv-hero-monto { flex: 0 0 auto; text-align: right; font-size: 28px; font-weight: 700; color: #153643; white-space: nowrap; font-variant-numeric: tabular-nums; }
          .cv-pos .cv-hero-monto { color: #00a65a; } .cv-neg .cv-hero-monto { color: #dd4b39; }
          .cv-hero-monto small { display: block; font-size: 11px; letter-spacing: 1px; text-transform: uppercase; color: #90a4ae; font-weight: 600; }

          .cv-chips { display: flex; flex-wrap: wrap; gap: 8px; margin: -6px 0 18px; }
          .cv-chip { background: #fff; border-radius: 16px; padding: 5px 13px; font-size: 12px; color: #44525f; box-shadow: 0 1px 2px rgba(0,0,0,.08); }
          .cv-chip i { color: #605ca8; margin-right: 5px; }
          .cv-chip b { color: #153643; }

          .cv-card { background: #fff; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,.10); margin-bottom: 18px; overflow: hidden; }
          .cv-card-head { padding: 13px 20px; border-bottom: 1px solid #eceff1; font-size: 15px; font-weight: 600; color: #153643; }
          .cv-card-head i { color: #605ca8; margin-right: 8px; }
          .cv-card-body { padding: 18px 20px 8px; }
          .cv-card-foot { padding: 14px 20px; background: #fafbfc; border-top: 1px solid #eceff1; }
          .cv-card-danger { border-top: 3px solid #dd4b39; } .cv-card-danger .cv-card-head i { color: #dd4b39; }
          .cv-card-primary { border-top: 3px solid #605ca8; }

          .cv-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px 22px; }
          .cv-campo.cv-full { grid-column: 1 / -1; }
          .cv-campo label { display: block; font-size: 11px; letter-spacing: 1px; text-transform: uppercase; color: #78909c; font-weight: 600; margin-bottom: 4px; }
          .cv-valor { background: #f7f8fb; border: 1px solid #eceff1; border-radius: 4px; padding: 8px 12px; min-height: 37px; color: #153643; font-size: 14px; word-wrap: break-word; }
          .cv-valor.cv-vacio { color: #b0bec5; }
          .cv-valor a { font-weight: 600; }
          .cv-campo-form .input-group-addon { background: #f4f3fb; border-color: #d2d6de; color: #605ca8; }
          .cv-campo-form .form-control { height: 38px; font-size: 15px; font-weight: 600; color: #153643; background: #fff; cursor: pointer; }

          .cv-nota { background: #eef2ff; border-left: 3px solid #605ca8; border-radius: 4px; padding: 11px 14px; font-size: 13px; color: #44525f; margin-bottom: 14px; }
          .cv-nota i { color: #605ca8; margin-right: 6px; }
          .cv-nota-aviso { background: #fff8e6; border-left-color: #f39c12; } .cv-nota-aviso i { color: #f39c12; }
          .cv-nota-peligro { background: #fdf0ee; border-left-color: #dd4b39; } .cv-nota-peligro i { color: #dd4b39; }
          .cv-ayuda { list-style: none; margin: 0; padding: 0 0 8px; font-size: 13px; color: #44525f; }
          .cv-ayuda li { padding: 7px 0 7px 26px; position: relative; border-bottom: 1px dashed #eceff1; }
          .cv-ayuda li:last-child { border-bottom: 0; }
          .cv-ayuda li i { position: absolute; left: 2px; top: 9px; }

          .cv-eliminar { border: 1px dashed #e0a39b; background: #fdf7f6; border-radius: 4px; padding: 11px 14px; margin-bottom: 14px; }
          .cv-eliminar label { margin: 0 0 0 6px; font-weight: 600; color: #c0392b; cursor: pointer; }
          .cv-eliminar small { display: block; color: #90a4ae; margin: 3px 0 0 28px; }

          .cv-opcion { border: 1px solid #e0e4e8; border-radius: 6px; padding: 11px 14px; margin-bottom: 10px; cursor: pointer; transition: border-color .15s, background .15s; }
          .cv-opcion:hover { border-color: #b9b5e3; }
          .cv-opcion.cv-activa { border-color: #dd4b39; background: #fdf7f6; }
          .cv-opcion label { margin: 0 0 0 6px; font-weight: 600; color: #153643; cursor: pointer; }
          .cv-opcion small { display: block; color: #78909c; margin: 3px 0 0 28px; font-weight: 400; }

          .btn-cv { height: 38px; padding: 0 20px; font-weight: 600; border-radius: 4px; }
          .btn-cv-primary { background: #605ca8; border-color: #605ca8; color: #fff; } .btn-cv-primary:hover, .btn-cv-primary:focus { background: #4f4b95; border-color: #4f4b95; color: #fff; }
          .btn-cv-danger { background: #dd4b39; border-color: #dd4b39; color: #fff; } .btn-cv-danger:hover, .btn-cv-danger:focus { background: #c0392b; border-color: #c0392b; color: #fff; }
          .btn-cv-volver { background: #fff; border: 1px solid #cfd8dc; color: #546e7a; line-height: 36px; display: inline-block; text-align: center; margin-left: 8px; } .btn-cv-volver:hover { background: #f4f6f8; color: #153643; text-decoration: none; }
          .cv-btn-pill { display: inline-block; }
          @media (max-width: 768px) { .cv-hero { flex-wrap: wrap; } .cv-hero-monto { width: 100%; text-align: left; } .cv-grid { grid-template-columns: 1fr; } }
        </style>
