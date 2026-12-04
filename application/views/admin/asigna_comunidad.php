<style>
.sc-wrap{max-width:860px;margin:10px auto 30px}
.sc-hero{text-align:center;margin:8px 0 18px}
.sc-hero h2{margin:0 0 4px;font-size:24px;font-weight:700;color:#3d2766}
.sc-hero p{margin:0;color:#8a82a0;font-size:14px}
.sc-search{position:relative;margin:0 auto 18px;max-width:520px}
.sc-search .fa{position:absolute;left:16px;top:15px;color:#9a8fb0;font-size:16px}
.sc-q{width:100%;height:46px;border:2px solid #e3dcee;border-radius:12px;padding:0 14px 0 44px;font-size:15px;outline:0;background:#fff;color:#333;transition:border-color .15s,box-shadow .15s}
.sc-q:focus{border-color:#7b4fb0;box-shadow:0 0 0 4px rgba(123,79,176,.13)}
.sc-count{text-align:center;color:#a095b5;font-size:12px;margin:-8px 0 14px;min-height:16px}
.sc-sec{margin:18px 4px 8px;font-size:11px;letter-spacing:.09em;text-transform:uppercase;color:#a095b5;font-weight:700}
.sc-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:12px}
.sc-card{display:flex;align-items:center;gap:12px;background:#fff;border:1px solid #ece7f3;border-radius:12px;padding:14px 14px;color:#3a3a4a;text-decoration:none;box-shadow:0 1px 2px rgba(60,40,90,.05);transition:transform .12s,box-shadow .12s,border-color .12s;position:relative}
.sc-card:hover,.sc-card:focus{transform:translateY(-2px);box-shadow:0 8px 20px rgba(80,50,120,.14);border-color:#c9b8e2;color:#3a3a4a;text-decoration:none;outline:0}
.sc-card.sc-sel{border-color:#7b4fb0;box-shadow:0 0 0 3px rgba(123,79,176,.16)}
.sc-ico{flex:none;width:42px;height:42px;border-radius:10px;background:#f1ebf8;color:#7b4fb0;display:flex;align-items:center;justify-content:center;font-size:19px}
.sc-body{flex:1;min-width:0}
.sc-name{font-weight:700;font-size:14px;line-height:1.25;color:#33283f;display:block;overflow:hidden;text-overflow:ellipsis;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical}
.sc-sub{display:inline-block;margin-top:5px;font-size:11px;font-weight:600;border-radius:10px;padding:1px 9px;background:#e7f6ec;color:#23834a}
.sc-sub.sc-warn{background:#fff3da;color:#a86a00}
.sc-sub.sc-crit{background:#fde7e7;color:#b3261e}
.sc-go{flex:none;color:#c3b8d6;font-size:15px}
.sc-card:hover .sc-go{color:#7b4fb0}
.sc-card.sc-load{pointer-events:none;opacity:.75}
.sc-card.sc-load .sc-go{color:#7b4fb0}
.sc-vacio{display:none;text-align:center;color:#999;padding:30px 0}
.sc-tag{position:absolute;top:-8px;right:12px;font-size:10px;font-weight:700;background:#7b4fb0;color:#fff;border-radius:10px;padding:1px 9px}
.sc-hint{text-align:center;color:#b0a8c2;font-size:12px;margin-top:22px}
</style>

<section class="content">
    <div class="sc-wrap">
        <div class="sc-hero">
            <h2>&iquest;Con qu&eacute; comunidad quieres trabajar?</h2>
            <p>Elige una comunidad para continuar. Podr&aacute;s cambiar de comunidad en cualquier momento desde el encabezado.</p>
        </div>

        <div class="sc-search">
            <i class="fa fa-search"></i>
            <input type="text" id="sc-q" class="sc-q" placeholder="Buscar comunidad por nombre..." autocomplete="off" autofocus>
        </div>
        <div class="sc-count" id="sc-count"></div>

        <div id="sc-rec-wrap" style="display:none">
            <div class="sc-sec"><i class="fa fa-history"></i> Usadas recientemente</div>
            <div class="sc-grid" id="sc-rec"></div>
        </div>

        <div class="sc-sec" id="sc-todas-tit"><i class="fa fa-building-o"></i> Todas mis comunidades</div>
        <div class="sc-grid" id="sc-todas">
            <?php foreach ($comunidades as $comunidad):
                $dias = isset($comunidad->vencsuscripcion) ? (int)$comunidad->vencsuscripcion : null;
                $clase_dias = $dias === null ? '' : ($dias <= 7 ? 'sc-crit' : ($dias <= 30 ? 'sc-warn' : ''));
            ?>
                <a class="sc-card" href="<?php echo base_url(); ?>main/dashboard/<?php echo (int)$comunidad->id; ?>" data-id="<?php echo (int)$comunidad->id; ?>" data-nombre="<?php echo htmlspecialchars($comunidad->nombre); ?>">
                    <span class="sc-ico"><i class="fa fa-building-o"></i></span>
                    <span class="sc-body">
                        <span class="sc-name"><?php echo htmlspecialchars($comunidad->nombre); ?></span>
                        <?php if ($dias !== null): ?>
                            <span class="sc-sub <?php echo $clase_dias; ?>"><?php echo $dias; ?> d&iacute;as de suscripci&oacute;n</span>
                        <?php endif; ?>
                    </span>
                    <i class="fa fa-chevron-right sc-go"></i>
                </a>
            <?php endforeach; ?>
        </div>
        <div class="sc-vacio" id="sc-vacio"><i class="fa fa-search"></i> No hay comunidades que coincidan con tu b&uacute;squeda.</div>

        <div class="sc-hint">Tip: escribe parte del nombre y presiona <b>Enter</b> para entrar a la primera coincidencia.</div>
    </div>
</section>

<script>
(function () {
    var q = document.getElementById('sc-q');
    var todas = document.getElementById('sc-todas');
    var rec = document.getElementById('sc-rec');
    var recWrap = document.getElementById('sc-rec-wrap');
    var tit = document.getElementById('sc-todas-tit');
    var vacio = document.getElementById('sc-vacio');
    var cuenta = document.getElementById('sc-count');
    var KEY = 'tgc_recientes';
    var cards = [].slice.call(todas.querySelectorAll('.sc-card'));
    var total = cards.length;

    function leer() { try { var r = JSON.parse(localStorage.getItem(KEY) || '[]'); return Array.isArray(r) ? r : []; } catch (e) { return []; } }
    function registrar(id) {
        try {
            var r = leer().filter(function (x) { return String(x) !== String(id); });
            r.unshift(String(id));
            localStorage.setItem(KEY, JSON.stringify(r.slice(0, 5)));
        } catch (e) {}
    }
    function norm(t) { t = (t || '').toLowerCase(); return t.normalize ? t.normalize('NFD').replace(/[\u0300-\u036f]/g, '') : t; }

    // Recientes: copias de las tarjetas (máx. 3) solo si hay más de 4 comunidades
    var recientes = leer();
    if (total > 4 && recientes.length) {
        var n = 0;
        recientes.forEach(function (id) {
            if (n >= 3) { return; }
            cards.forEach(function (c) {
                if (c.getAttribute('data-id') === String(id)) {
                    var copia = c.cloneNode(true);
                    copia.setAttribute('data-rec', '1');
                    if (n === 0) { var tag = document.createElement('span'); tag.className = 'sc-tag'; tag.textContent = 'Última'; copia.appendChild(tag); }
                    rec.appendChild(copia);
                    n++;
                }
            });
        });
        if (n) { recWrap.style.display = ''; }
    }

    function filtrar() {
        var t = norm(q.value.trim()), visibles = 0;
        cards.forEach(function (c) {
            var ok = !t || norm(c.getAttribute('data-nombre')).indexOf(t) > -1;
            c.style.display = ok ? '' : 'none';
            if (ok) { visibles++; }
        });
        recWrap.style.visibility = t ? 'hidden' : '';
        recWrap.style.height = t ? '0' : '';
        recWrap.style.overflow = t ? 'hidden' : '';
        vacio.style.display = visibles ? 'none' : 'block';
        tit.style.display = visibles ? '' : 'none';
        cuenta.textContent = t ? (visibles + ' de ' + total + ' comunidades') : (total + ' comunidades');
        cards.forEach(function (c) { c.classList.remove('sc-sel'); });
        if (t) { var p = cards.filter(function (c) { return c.style.display !== 'none'; })[0]; if (p) { p.classList.add('sc-sel'); } }
    }
    q.addEventListener('input', filtrar);
    q.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            var p = cards.filter(function (c) { return c.style.display !== 'none'; })[0];
            if (p) { p.click(); }
        }
    });

    // Retroalimentación inmediata al elegir (el panel tarda un momento en cargar)
    document.addEventListener('click', function (e) {
        var a = e.target.closest ? e.target.closest('.sc-card') : null;
        if (!a) { return; }
        registrar(a.getAttribute('data-id'));
        a.classList.add('sc-load');
        var ic = a.querySelector('.sc-go');
        if (ic) { ic.className = 'fa fa-spinner fa-spin sc-go'; }
    });

    filtrar();
    q.focus();
})();
</script>
