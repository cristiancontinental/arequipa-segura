/**
 * Confirmación antes de eliminar (categorías, contactos, usuarios y reportes).
 *
 * Reemplaza los atributos onsubmit="return confirm(...)" que había en las
 * vistas: la política de seguridad de contenido (CSP) del sitio no permite
 * JavaScript en línea, así que los formularios usan data-confirmar="mensaje".
 */
document.addEventListener('submit', (evento) => {
  const formulario = evento.target;
  const mensaje = formulario.dataset ? formulario.dataset.confirmar : undefined;

  if (mensaje && !window.confirm(mensaje)) {
    evento.preventDefault();
  }
});
