// gifs.js

document.addEventListener('DOMContentLoaded', function() {
  // 1) Referencias a los elementos del DOM
  const btnBuenDia       = document.getElementById('btnBuenDia');
  const gifOverlay       = document.getElementById('gifOverlay');
  const closeGifOverlay  = document.getElementById('closeGifOverlay');
  const gifOverlayImg    = document.getElementById('gifOverlayImg');

  // 2) Comprobamos que exista el arreglo window.gifUrls y sea un array
  if (!Array.isArray(window.gifUrls) || window.gifUrls.length === 0) {
    // Si no hay GIFs, ocultamos el botón para evitar errores
    if (btnBuenDia) btnBuenDia.style.display = 'none';
    return;
  }

  // 3) Función para obtener índice aleatorio en un array
  function getRandomIndex(length) {
    return Math.floor(Math.random() * length);
  }

  // 4) Evento: clic en “¡Clickeame!”
  if (btnBuenDia) {
    btnBuenDia.addEventListener('click', function() {
      // Elegir un GIF aleatorio de window.gifUrls
      const randomIdx = getRandomIndex(window.gifUrls.length);
      const seleccion = window.gifUrls[randomIdx];

      // Asignar la URL al <img> dentro del overlay
      gifOverlayImg.src = seleccion;

      // Mostrar el overlay (lo hacemos display:flex para centrar)
      gifOverlay.style.display = 'flex';
    });
  }

  // 5) Evento: clic en la “X” para cerrar el overlay
  if (closeGifOverlay) {
    closeGifOverlay.addEventListener('click', function() {
      gifOverlay.style.display = 'none';
      // Limpiar src para liberar memoria y detener el GIF
      gifOverlayImg.src = '';
    });
  }

  // 6) Clic en cualquier parte del fondo oscuro cierra el overlay
  if (gifOverlay) {
    gifOverlay.addEventListener('click', function(evt) {
      // Solo si el click fue en el propio overlay (no en la imagen ni en el contenido)
      if (evt.target === gifOverlay) {
        gifOverlay.style.display = 'none';
        gifOverlayImg.src = '';
      }
    });
  }
});
