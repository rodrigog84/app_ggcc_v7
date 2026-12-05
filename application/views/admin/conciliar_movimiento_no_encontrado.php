<?php get_instance()->load->view('payment/_ggcc_estilos'); ?>
        <section class="content">
          <div class="gg-aviso gg-aviso-warning" role="alert">
            <div class="gg-aviso-ico"><i class="fa fa-warning"></i></div>
            <div class="gg-aviso-txt"><strong>No se puede conciliar este movimiento</strong>No se encontr&oacute; el detalle del movimiento solicitado: el registro est&aacute; incompleto (sin detalle de cartola), fue desactivado o pertenece a otra comunidad. Revise el listado de Banco &rarr; Conciliaci&oacute;n; si el problema persiste, informe el n&uacute;mero del movimiento a soporte.</div>
          </div>
          <a href="<?php echo base_url(); ?>payments/conciliacion" class="gg-btn gg-btn-gris"><i class="fa fa-arrow-left"></i>Volver a Conciliaci&oacute;n</a>
        </section>
