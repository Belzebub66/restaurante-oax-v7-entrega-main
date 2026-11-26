document.addEventListener('DOMContentLoaded', () => {
  const filtros = document.querySelectorAll('[data-filtro]');
  const productos = document.querySelectorAll('[data-categoria]');
  filtros.forEach(boton => boton.addEventListener('click', () => {
    filtros.forEach(b => b.classList.toggle('activo', b === boton));
    productos.forEach(p => { p.hidden = boton.dataset.filtro !== 'Todos' && p.dataset.categoria !== boton.dataset.filtro; });
  }));
  const formato = n => new Intl.NumberFormat('es-MX', {style:'currency',currency:'MXN',minimumFractionDigits:2}).format(n) + ' MXN';
  document.querySelectorAll('.form-producto').forEach(form => {
    const actualizar = () => {
      const cantidad = Number(form.querySelector('[name=cantidad]').value) || 1;
      let precio = Number(form.dataset.precio);
      form.querySelectorAll('input[name="extras[]"]:checked').forEach(extra => {precio += Number(extra.dataset.coste);});
      form.querySelector('.estimado').textContent = formato(precio * cantidad);
    };
    form.addEventListener('input', actualizar);
    form.addEventListener('change', actualizar);
    actualizar();
  });
});

// Vista previa del descuento. El importe definitivo se calcula en PHP (Strategy).
document.querySelectorAll('.form-confirmacion').forEach(form => {
 const select=form.querySelector('[name=promocion]');
 const salida=form.querySelector('.resumen-promocion');
 function actualizar(){
  const subtotal=Number(form.dataset.subtotal);
  const descuento=select.value==='porcentaje10'?Math.round(subtotal*10)/100:select.value==='fijo15'?Math.min(subtotal,15):0;
  salida.textContent='Descuento: $'+descuento.toFixed(2)+' MXN · Total: $'+(subtotal-descuento).toFixed(2)+' MXN';
 }
 select.addEventListener('change',actualizar); actualizar();
});

document.querySelectorAll('.form-confirmacion').forEach(form => {
 const modalidad=form.querySelector('[name=tipo_pedido]');
 const datosEntrega=form.querySelector('[data-datos-entrega]');
 if (!modalidad || !datosEntrega) return;
 const campos=datosEntrega.querySelectorAll('input, textarea');
 function actualizarEntrega(){
  const requiereEntrega=modalidad.value==='domicilio';
  datosEntrega.hidden=!requiereEntrega;
  datosEntrega.disabled=!requiereEntrega;
  campos.forEach(campo=>{
   campo.disabled=!requiereEntrega;
   campo.required=requiereEntrega && campo.dataset.opcional!=='true';
  });
 }
 modalidad.addEventListener('change',actualizarEntrega);
 actualizarEntrega();
});
