<?php
// Aviso de resultado (éxito / error) con el diseño gg-*. Recibe $message, $classmessage e $icon.
$titulos_aviso = array('success' => 'Listo', 'danger' => 'No se pudo completar', 'warning' => 'Atenci&oacute;n');
?>
          <div class="gg-aviso gg-aviso-<?php echo $classmessage; ?>" role="alert">
            <div class="gg-aviso-ico"><i class="fa <?php echo $icon; ?>"></i></div>
            <div class="gg-aviso-txt"><strong><?php echo isset($titulos_aviso[$classmessage]) ? $titulos_aviso[$classmessage] : 'Atenci&oacute;n'; ?></strong><?php echo $message; ?></div>
            <button type="button" class="close" aria-hidden="true" onclick="this.parentNode.style.display='none'">&times;</button>
          </div>
