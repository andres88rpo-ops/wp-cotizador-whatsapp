document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.wpcw-card').forEach(function (card) {
    const checks = card.querySelectorAll('.wpcw-check');
    const totalEl = card.querySelector('.wpcw-total');
    const sendBtn = card.querySelector('.wpcw-send-btn');
    const nombreInput = card.querySelector('.wpcw-nombre');
    const moneda = card.dataset.moneda || '$';
    const whatsapp = card.dataset.whatsapp || '';

    function formatMoney(val) {
      return moneda + Number(val).toLocaleString('es-CO');
    }

    function recalcular() {
      let total = 0;
      let count = 0;
      checks.forEach(function (chk) {
        if (chk.checked) {
          total += parseFloat(chk.dataset.precio || '0');
          count += 1;
        }
      });
      totalEl.textContent = formatMoney(total);
      sendBtn.disabled = count === 0;
    }

    checks.forEach(function (chk) {
      chk.addEventListener('change', recalcular);
    });

    sendBtn.addEventListener('click', function () {
      const seleccionados = [];
      let total = 0;
      checks.forEach(function (chk) {
        if (chk.checked) {
          const p = parseFloat(chk.dataset.precio || '0');
          total += p;
          seleccionados.push('- ' + chk.dataset.nombre + ' (' + formatMoney(p) + ')');
        }
      });
      if (!seleccionados.length || !whatsapp) return;

      const cliente = (nombreInput.value || '').trim();
      const saludo = cliente ? 'Hola, soy ' + cliente + '. ' : 'Hola, ';
      const mensaje =
        saludo +
        'me interesa cotizar los siguientes servicios:\n' +
        seleccionados.join('\n') +
        '\n\nTotal estimado: ' +
        formatMoney(total);

      window.open('https://wa.me/' + whatsapp + '?text=' + encodeURIComponent(mensaje), '_blank', 'noopener');
    });
  });
});
