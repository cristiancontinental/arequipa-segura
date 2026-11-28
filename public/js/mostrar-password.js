/**
 * Botón «Mostrar / Ocultar» en todos los campos de contraseña.
 *
 * Ayuda a moderadores y administradores a escribir sin errores las
 * contraseñas largas (12 caracteres o más) que exige el sistema; mostrar la
 * contraseña a pedido es una práctica recomendada (NIST SP 800-63B, 5.1.1.2).
 *
 * - Se agrega desde aquí, sin JavaScript en línea, para cumplir con la CSP.
 * - Antes de enviar el formulario, todos los campos vuelven a ocultarse para
 *   que el navegador no guarde la contraseña como texto en su historial.
 * - Si el JavaScript no carga, los campos siguen funcionando ocultos.
 */
document.addEventListener('DOMContentLoaded', () => {
  const campos = document.querySelectorAll('input[type="password"]');

  campos.forEach((campo) => {
    const envoltura = document.createElement('div');
    envoltura.className = 'campo-password';
    campo.parentNode.insertBefore(envoltura, campo);
    envoltura.appendChild(campo);

    const boton = document.createElement('button');
    boton.type = 'button';
    boton.className = 'boton-ver-password';
    boton.textContent = 'Mostrar';
    boton.setAttribute('aria-controls', campo.id);
    boton.setAttribute('aria-pressed', 'false');
    boton.setAttribute('aria-label', 'Mostrar la contraseña');
    envoltura.appendChild(boton);

    boton.addEventListener('click', () => {
      const visible = campo.type === 'password';
      campo.type = visible ? 'text' : 'password';
      boton.textContent = visible ? 'Ocultar' : 'Mostrar';
      boton.setAttribute('aria-pressed', String(visible));
      boton.setAttribute('aria-label', visible ? 'Ocultar la contraseña' : 'Mostrar la contraseña');
      campo.focus();
    });
  });

  document.addEventListener('submit', (evento) => {
    evento.target.querySelectorAll('.campo-password input').forEach((campo) => {
      campo.type = 'password';
    });
  });
});
