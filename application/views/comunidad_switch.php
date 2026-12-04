<?php
// Selector rápido de comunidad (encabezado). Variables: $lista (array id/nombre), $activa (id actual), $nombre (nombre actual)
?>
<style>
.tgc-sw{position:relative;display:inline-block;text-align:left}
.tgc-sw-toggle{color:#fff;font-weight:700;cursor:pointer;text-decoration:none;border-bottom:1px dashed rgba(255,255,255,.55);padding-bottom:1px}
.tgc-sw-toggle:hover,.tgc-sw-toggle:focus{color:#fff;text-decoration:none;border-bottom-color:#fff}
.tgc-sw-toggle .fa{margin-left:4px;font-size:12px;opacity:.85}
.tgc-sw-menu{width:320px;max-width:86vw;padding:0;margin-top:12px;left:50%;margin-left:-160px;border:0;border-radius:10px;box-shadow:0 14px 34px rgba(60,40,90,.28);overflow:hidden;color:#444;font-size:14px}
.tgc-sw-search{position:relative;padding:10px;background:#f6f3fa;border-bottom:1px solid #ece7f3}
.tgc-sw-search .fa{position:absolute;left:21px;top:20px;color:#9a8fb0;font-size:14px}
.tgc-sw-q{width:100%;height:34px;border:1px solid #d9d1e6;border-radius:8px;padding:0 10px 0 32px;outline:0;font-size:13px;background:#fff;color:#333}
.tgc-sw-q:focus{border-color:#7b4fb0;box-shadow:0 0 0 3px rgba(123,79,176,.14)}
.tgc-sw-list{list-style:none;margin:0;padding:6px;max-height:300px;overflow-y:auto}
.tgc-sw-list li.tgc-sw-hd{padding:6px 10px 3px;font-size:10px;letter-spacing:.08em;text-transform:uppercase;color:#a095b5;font-weight:700}
.tgc-sw-list li a{display:flex;align-items:center;padding:8px 10px;border-radius:7px;color:#444;text-decoration:none;line-height:1.25}
.tgc-sw-list li a:hover,.tgc-sw-list li a:focus{background:#f1ebf8;color:#4b2a78}
.tgc-sw-list li a .fa{width:18px;color:#b3a7c6;font-size:13px;flex:none}
.tgc-sw-list li a span{flex:1;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.tgc-sw-list li.tgc-sw-act a{background:#efe7f8;color:#4b2a78;font-weight:700;cursor:default}
.tgc-sw-list li.tgc-sw-act a .fa{color:#7b4fb0}
.tgc-sw-list li.tgc-sw-act a em{font-style:normal;font-size:10px;font-weight:700;background:#7b4fb0;color:#fff;border-radius:10px;padding:1px 8px;margin-left:8px}
.tgc-sw-list li.tgc-sw-load a{opacity:.7;pointer-events:none}
.tgc-sw-vacio{display:none;padding:14px 10px;text-align:center;color:#999;font-size:13px}
.tgc-sw-todas{display:block;padding:10px;text-align:center;font-size:12px;background:#faf8fc;border-top:1px solid #ece7f3;color:#7b4fb0;text-decoration:none}
.tgc-sw-todas:hover{background:#f1ebf8;color:#4b2a78;text-decoration:none}
@media (max-width:767px){.tgc-sw-menu{left:0;margin-left:0}}
</style>
<span class="dropdown tgc-sw" id="tgc-sw">
    <a href="#" class="tgc-sw-toggle dropdown-toggle" data-toggle="dropdown" role="button" title="Cambiar de comunidad"><?php echo htmlspecialchars($nombre); ?><i class="fa fa-exchange"></i></a>
    <div class="dropdown-menu tgc-sw-menu">
        <form onsubmit="return false;" class="tgc-sw-search" autocomplete="off">
            <i class="fa fa-search"></i>
            <input type="text" class="tgc-sw-q" placeholder="Buscar comunidad..." aria-label="Buscar comunidad">
        </form>
        <ul class="tgc-sw-list">
            <?php foreach ($lista as $com): ?>
                <li data-id="<?php echo (int)$com['id']; ?>" data-nombre="<?php echo htmlspecialchars($com['nombre']); ?>"<?php echo (int)$com['id'] == (int)$activa ? ' class="tgc-sw-act"' : ''; ?>>
                    <?php if ((int)$com['id'] == (int)$activa): ?>
                        <a href="#" onclick="return false;"><i class="fa fa-check-circle"></i><span><?php echo htmlspecialchars($com['nombre']); ?></span><em>Actual</em></a>
                    <?php else: ?>
                        <a href="<?php echo base_url(); ?>main/dashboard/<?php echo (int)$com['id']; ?>"><i class="fa fa-building-o"></i><span><?php echo htmlspecialchars($com['nombre']); ?></span></a>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
        <div class="tgc-sw-vacio">Sin resultados</div>
        <a class="tgc-sw-todas" href="<?php echo base_url(); ?>main/destroy_data_session"><i class="fa fa-th-list"></i> Ver todas las comunidades</a>
    </div>
</span>
<script>
(function () {
    var cont = document.getElementById('tgc-sw');
    if (!cont) { return; }
    var lista = cont.querySelector('.tgc-sw-list');
    var q = cont.querySelector('.tgc-sw-q');
    var vacio = cont.querySelector('.tgc-sw-vacio');
    var activa = '<?php echo (int)$activa; ?>';
    var KEY = 'tgc_recientes';

    function leer() { try { var r = JSON.parse(localStorage.getItem(KEY) || '[]'); return Array.isArray(r) ? r : []; } catch (e) { return []; } }
    function registrar(id) {
        try {
            var r = leer().filter(function (x) { return String(x) !== String(id); });
            r.unshift(String(id));
            localStorage.setItem(KEY, JSON.stringify(r.slice(0, 5)));
        } catch (e) {}
    }
    function norm(t) { t = (t || '').toLowerCase(); return t.normalize ? t.normalize('NFD').replace(/[\u0300-\u036f]/g, '') : t; }
    function encabezado(txt) { var li = document.createElement('li'); li.className = 'tgc-sw-hd'; li.textContent = txt; return li; }

    // La comunidad actual pasa a ser la más reciente
    registrar(activa);

    // Recientes (sin la actual) arriba, luego el resto en orden alfabético
    var items = [].slice.call(lista.querySelectorAll('li[data-id]'));
    var recientes = leer().filter(function (id) { return String(id) !== activa; });
    var ordenR = [];
    recientes.forEach(function (id) {
        items.forEach(function (li) { if (li.getAttribute('data-id') === String(id) && ordenR.indexOf(li) < 0) { ordenR.push(li); } });
    });
    var act = lista.querySelector('li.tgc-sw-act');
    if (ordenR.length) {
        var resto = items.filter(function (li) { return li !== act && ordenR.indexOf(li) < 0; });
        var orden = [];
        if (act) { orden.push(act); }
        orden.push(encabezado('Recientes'));
        ordenR.forEach(function (li) { li.querySelector('.fa').className = 'fa fa-history'; orden.push(li); });
        if (resto.length) { orden.push(encabezado('Todas')); }
        resto.forEach(function (li) { orden.push(li); });
        orden.forEach(function (li) { lista.appendChild(li); });
    }

    // Búsqueda
    function filtrar() {
        var t = norm(q.value.trim()), visibles = 0;
        [].slice.call(lista.children).forEach(function (li) {
            if (li.classList.contains('tgc-sw-hd')) { li.style.display = t ? 'none' : ''; return; }
            var ok = !t || norm(li.getAttribute('data-nombre')).indexOf(t) > -1;
            li.style.display = ok ? '' : 'none';
            if (ok) { visibles++; }
        });
        vacio.style.display = visibles ? 'none' : 'block';
    }
    q.addEventListener('input', filtrar);
    q.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            var li = [].slice.call(lista.querySelectorAll('li[data-id]:not(.tgc-sw-act)')).filter(function (x) { return x.style.display !== 'none'; })[0];
            if (li) { li.querySelector('a').click(); }
        }
    });

    // Foco al abrir
    cont.querySelector('.tgc-sw-toggle').addEventListener('click', function () {
        setTimeout(function () { q.value = ''; filtrar(); q.focus(); }, 60);
    });

    // Retroalimentación inmediata al elegir
    lista.addEventListener('click', function (e) {
        var a = e.target.closest ? e.target.closest('a') : null;
        if (!a) { return; }
        var li = a.parentNode;
        if (li.classList.contains('tgc-sw-act')) { return; }
        registrar(li.getAttribute('data-id'));
        li.classList.add('tgc-sw-load');
        li.querySelector('.fa').className = 'fa fa-spinner fa-spin';
        var tg = cont.querySelector('.tgc-sw-toggle .fa');
        if (tg) { tg.className = 'fa fa-spinner fa-spin'; }
    });
})();
</script>
