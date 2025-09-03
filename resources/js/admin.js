// 1) jQuery: usa la de npm y expónla en window
import $ from 'jquery';
window.$ = window.jQuery = $;

// 2) Bootstrap (AdminLTE depende de este bundle)
import 'admin-lte/plugins/bootstrap/js/bootstrap.bundle';

// 3) Núcleo de AdminLTE
import 'admin-lte';

// 4) Plugin jQuery Knob (OJO: en la 1.2.11 vive en /js, no /dist)
import 'jquery-knob/js/jquery.knob.js';

// 5) Inicialización global: transforma todos los inputs .knob
$(function () {
  if (!$.fn.knob) {
    console.error('jquery-knob no cargó');
    return;
  }

  $('.knob').each(function () {
    const $el = $(this);
    if ($el.data('knob-initialized')) return;
    $el.knob();
    $el.data('knob-initialized', true);
  });
});
