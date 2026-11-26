document.querySelectorAll('.form-cobro').forEach(form => {
  const metodo = form.querySelector('select[name="metodo"]');
  const recibido = form.querySelector('input[name="efectivo_recibido"]');
  const resultado = form.querySelector('[data-cambio]');
  const total = Number(form.dataset.total);
  const formato = valor => new Intl.NumberFormat('es-MX', {style:'currency',currency:'MXN'}).format(valor);
  function calcularCambio() {
    const valor = Number(recibido.value);
    if (recibido.value.trim() === '' || !Number.isFinite(valor) || valor < 0) {
      resultado.textContent = 'Escribe el efectivo recibido para calcular el cambio.';
    } else if (valor < total) {
      resultado.textContent = `Faltan ${formato(total - valor)} para completar el cobro.`;
    } else {
      resultado.textContent = `Cambio a entregar: ${formato(Math.round((valor - total) * 100) / 100)}`;
    }
  }
  function mostrarCampos() {
    const tarjeta = metodo.value === 'tarjeta';
    form.querySelectorAll('[data-tarjeta]').forEach(campo => {
      campo.hidden = !tarjeta;
      campo.querySelectorAll('input').forEach(input => { input.disabled = !tarjeta; });
    });
    form.querySelectorAll('[data-efectivo]').forEach(campo => {
      campo.hidden = tarjeta;
      campo.querySelectorAll('input').forEach(input => { input.disabled = tarjeta; input.required = !tarjeta; });
    });
    resultado.hidden = tarjeta;
    if (!tarjeta) calcularCambio();
  }
  recibido.addEventListener('input', calcularCambio);
  metodo.addEventListener('change', mostrarCampos);
  mostrarCampos();
});
