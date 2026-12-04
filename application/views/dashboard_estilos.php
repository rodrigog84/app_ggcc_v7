<?php // Estilos compartidos del dashboard del administrador y de la pantalla Análisis de Gestión. ?>
<style>
  /* ====== Dashboard administrador · diseño Tu Gasto Común ====== */
  .db-head { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px; margin-bottom: 18px; }
  .db-head h2 { margin: 0; font-size: 24px; font-weight: 600; color: #153643; }
  .db-head p { margin: 3px 0 0; color: #78909c; font-size: 13px; }
  .db-head p i { color: #605ca8; margin-right: 4px; }
  .db-acciones { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; }
  .db-btn { display: inline-block; height: 36px; line-height: 34px; padding: 0 16px; border-radius: 4px; font-weight: 600; font-size: 13px; border: 1px solid #cfd8dc; background: #fff; color: #546e7a; }
  .db-btn:hover { background: #f4f6f8; color: #153643; text-decoration: none; }
  .db-btn-primario { background: #605ca8; border-color: #605ca8; color: #fff; } .db-btn-primario:hover { background: #4f4b95; color: #fff; }
  .db-webpay { height: 22px; margin-left: 2px; }

  .db-pulso { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 14px; }
  .db-kpis  { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-bottom: 18px; }
  .db-card { background: #fff; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,.10); position: relative; }

  .db-pulso .db-card { padding: 14px 16px; border-top: 3px solid #cfd8dc; }
  .db-label { font-size: 11px; letter-spacing: 1px; text-transform: uppercase; color: #78909c; font-weight: 600; }
  .db-pulso .db-valor { font-size: 24px; font-weight: 700; color: #153643; line-height: 1.3; margin: 2px 0; font-variant-numeric: tabular-nums; }
  .db-sub { font-size: 12px; color: #90a4ae; }
  .db-sub a { font-weight: 600; }
  .db-up { color: #00a65a; font-weight: 600; } .db-down { color: #dd4b39; font-weight: 600; } .db-flat { color: #90a4ae; font-weight: 600; }
  .db-t-verde { border-top-color: #00a65a !important; } .db-t-ambar { border-top-color: #f39c12 !important; } .db-t-rojo { border-top-color: #dd4b39 !important; } .db-t-morado { border-top-color: #605ca8 !important; }
  .db-barra { height: 7px; background: #eceff1; border-radius: 4px; overflow: hidden; margin: 8px 0 5px; }
  .db-barra > span { display: block; height: 100%; border-radius: 4px; background: #605ca8; }
  .db-barra-verde > span { background: #00a65a; } .db-barra-rojo > span { background: #dd4b39; } .db-barra-ambar > span { background: #f39c12; }

  .db-kpi { padding: 16px 18px 0; display: flex; flex-direction: column; overflow: hidden; }
  .db-kpi-top { display: flex; align-items: center; gap: 14px; padding-bottom: 14px; }
  .db-kpi-ico { flex: 0 0 48px; width: 48px; height: 48px; line-height: 48px; text-align: center; border-radius: 12px; font-size: 21px; }
  .db-kpi-cuerpo { min-width: 0; }
  .db-kpi .db-valor { font-size: 25px; font-weight: 700; color: #153643; line-height: 1.2; white-space: nowrap; font-variant-numeric: tabular-nums; }
  .db-kpi .db-valor small { font-size: 12px; font-weight: 700; padding: 2px 8px; border-radius: 10px; background: #e0f7fc; color: #00829b; vertical-align: middle; margin-left: 4px; }
  .db-kpi-pie { margin: 0 -18px; padding: 9px 18px; border-top: 1px solid #f0f2f5; font-size: 12px; background: #fafbfc; }
  .db-kpi-pie a { color: #605ca8; font-weight: 600; display: block; }
  .db-kpi-pie a i { float: right; margin-top: 2px; }
  .db-ic-ambar  { background: #fff3d6; color: #e08e0b; } .db-ic-aqua { background: #e0f7fc; color: #00a7c7; } .db-ic-rojo { background: #fdecea; color: #dd4b39; }
  .db-ic-azul   { background: #e3f0fa; color: #3c8dbc; } .db-ic-morado { background: #ede9fb; color: #605ca8; } .db-ic-verde { background: #e1f5ea; color: #00a65a; }

  .db-panel { background: #fff; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,.10); margin-bottom: 18px; overflow: hidden; }
  .db-panel-head { padding: 13px 18px; border-bottom: 1px solid #eceff1; font-size: 15px; font-weight: 600; color: #153643; }
  .db-panel-head i { color: #605ca8; margin-right: 8px; }
  .db-panel-body { padding: 6px 18px 12px; }
  .db-panel-body.db-sin-pad { padding: 0; }
  .db-panel-foot { padding: 10px 18px; background: #fafbfc; border-top: 1px solid #eceff1; text-align: right; }
  .db-panel-foot a { font-size: 12px; font-weight: 600; color: #605ca8; }

  table.db-tabla { width: 100%; border-collapse: separate; border-spacing: 0; }
  table.db-tabla thead th { font-size: 11px; letter-spacing: 1px; text-transform: uppercase; color: #78909c; font-weight: 600; padding: 10px 12px; background: #fafbfc; border-bottom: 2px solid #e8eaf6; white-space: nowrap; }
  table.db-tabla tbody td { padding: 10px 12px; border-bottom: 1px solid #f0f2f5; font-size: 13px; color: #153643; vertical-align: middle; }
  table.db-tabla tbody tr:hover td { background: #f6f5fc; }
  table.db-tabla tbody tr:last-child td { border-bottom: 0; }
  .db-num-prop { display: inline-block; min-width: 42px; text-align: center; font-weight: 700; color: #605ca8; background: #f4f3fb; padding: 2px 8px; border-radius: 4px; }
  .db-num-prop:hover { text-decoration: none; background: #605ca8; color: #fff; }
  .db-rank { display: inline-block; width: 22px; height: 22px; line-height: 22px; text-align: center; border-radius: 50%; font-size: 11px; font-weight: 700; background: #eceff1; color: #78909c; margin-right: 8px; }
  .db-rank-1 { background: #fdecea; color: #dd4b39; } .db-rank-2 { background: #fff3d6; color: #c77c02; } .db-rank-3 { background: #fff3d6; color: #c77c02; }
  .db-monto { text-align: right; white-space: nowrap; font-weight: 600; font-variant-numeric: tabular-nums; }
  .db-monto-rojo { color: #dd4b39; } .db-monto-verde { color: #00a65a; }
  .db-cuotas { display: inline-block; min-width: 26px; text-align: center; padding: 2px 8px; border-radius: 10px; background: #fdecea; color: #c0392b; font-weight: 700; font-size: 12px; }
  .db-pill { display: inline-block; padding: 3px 10px; border-radius: 12px; font-size: 11px; font-weight: 600; white-space: nowrap; }
  .db-pill-rojo { background: #fdecea; color: #c0392b; } .db-pill-ambar { background: #fff3d6; color: #a76500; } .db-pill-verde { background: #e1f5ea; color: #00814a; }
  .db-vacio { text-align: center; color: #90a4ae; padding: 26px 10px !important; }
  .db-vacio i { display: block; font-size: 26px; margin-bottom: 6px; color: #cfd8dc; }
  .db-fecha-mini { font-size: 11px; color: #90a4ae; display: block; }

  /* marcadores de carga (los indicadores del momento llegan por AJAX) */
  .db-sk { background: linear-gradient(90deg, #eceff1 25%, #f6f8f9 50%, #eceff1 75%); background-size: 200% 100%; animation: db-sk 1.3s ease-in-out infinite; border-radius: 4px; }
  @keyframes db-sk { from { background-position: 200% 0; } to { background-position: -200% 0; } }
  .db-esqueleto { padding: 16px; border-top: 3px solid #eceff1; }
  .db-sk-l { height: 10px; width: 45%; margin-bottom: 12px; } .db-sk-v { height: 24px; width: 65%; margin-bottom: 10px; } .db-sk-s { height: 10px; width: 80%; }
  .db-sk-fila { height: 34px; margin: 10px 0; }
  .db-grafico { min-width: 280px; height: 340px; margin: 0 auto; }
  .db-sk-grafico { height: 100%; width: 100%; border-radius: 6px; }
  .db-head-nota { float: right; font-size: 12px; font-weight: 400; color: #78909c; margin-top: 2px; }
  .db-head-nota b { color: #153643; }
  .db-error-carga { padding: 22px 18px; text-align: center; color: #90a4ae; font-size: 13px; }
  .db-error-carga i { display: block; font-size: 24px; margin-bottom: 6px; color: #cfd8dc; }

  @media (max-width: 1200px) { .db-pulso { grid-template-columns: 1fr 1fr; } .db-kpis { grid-template-columns: 1fr 1fr; } }
  @media (max-width: 640px)  { .db-pulso, .db-kpis { grid-template-columns: 1fr; } }
  /* acceso a Análisis de Gestión */
  .db-callout { display: flex; align-items: center; gap: 14px; background: #fff; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,.10); padding: 14px 18px; margin-bottom: 18px; border-left: 4px solid #605ca8; color: #153643; }
  .db-callout:hover { text-decoration: none; background: #faf9fe; color: #153643; }
  .db-callout-ico { flex: 0 0 40px; width: 40px; height: 40px; line-height: 40px; text-align: center; border-radius: 10px; background: #ede9fb; color: #605ca8; font-size: 18px; }
  .db-callout-txt { flex: 1 1 auto; }
  .db-callout-txt b { display: block; font-size: 14px; }
  .db-callout-txt small { color: #78909c; font-size: 12px; }
  .db-callout-go { flex: 0 0 auto; color: #605ca8; font-weight: 600; font-size: 13px; }
</style>
