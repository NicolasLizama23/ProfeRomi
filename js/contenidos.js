// js/contenidos.js

const cursos = ['5A', '5B', '6C', '7B', '8A'];

// Variables globales para gestionar el modal
let archivoToDelete = { curso: null, nombreGuardado: null };
let confirmArchivoModal;

/**
 * Devuelve la ruta de icono según la extensión del archivo.
 */
function obtenerIconoPorExtension(nombreArchivo) {
  const partes = nombreArchivo.split('.');
  const extension = partes.length > 1 ? partes.pop().toLowerCase() : '';

  switch (extension) {
    case 'pdf':
      return 'assets/iconos/pdf_icon.png';
    case 'doc':
    case 'docx':
      return 'assets/iconos/docs_icon.png';
    case 'ppt':
    case 'pptx':
      return 'assets/iconos/ppt_icon.png';
    case 'xls':
    case 'xlsx':
      return 'assets/iconos/xls-icon.png';
    default:
      return 'assets/iconos/file-icon.png';
  }
}

/**
 * Envía el archivo al servidor via fetch y refresca la lista.
 */
function subirArchivo(curso) {
  const inputFile = document.getElementById(`upload-${curso}`);
  const archivo = inputFile.files[0];
  if (!archivo) return;

  const formData = new FormData();
  formData.append('curso', curso);
  formData.append('archivo', archivo);

  fetch('scripts/upload.php', {
    method: 'POST',
    body: formData
  })
    .then(resp => resp.json())
    .then(json => {
      if (json.status === 'ok') {
        inputFile.value = '';
        renderizaLista(curso);
      } else {
        alert('Error al subir: ' + json.message);
      }
    })
    .catch(err => {
      console.error('Error en fetch upload:', err);
      alert('Ocurrió un error al subir.');
    });
}

/**
 * Renderiza la lista de archivos para un curso dado.
 */
function renderizaLista(curso) {
  const ul = document.getElementById(`list-${curso}`);
  ul.innerHTML = '<li class="list-group-item">Cargando…</li>';

  fetch(`scripts/list_files.php?curso=${encodeURIComponent(curso)}`)
    .then(resp => resp.json())
    .then(json => {
      if (json.status !== 'ok') {
        ul.innerHTML = `<li class="list-group-item text-danger">Error: ${json.message}</li>`;
        return;
      }
      const archivos = json.files;
      if (archivos.length === 0) {
        ul.innerHTML = '<li class="list-group-item">No hay archivos aún.</li>';
        return;
      }
      ul.innerHTML = '';
      archivos.forEach(obj => {
        const li = document.createElement('li');
        li.className = 'list-group-item d-flex justify-content-between align-items-center';

        // Contenedor para icono + nombre
        const contenedor = document.createElement('div');
        contenedor.className = 'd-flex align-items-center';

        const imgIcono = document.createElement('img');
        imgIcono.src = obtenerIconoPorExtension(obj.nombre_original);
        imgIcono.alt = '';
        imgIcono.className = 'archivo-icono';
        imgIcono.style.width = '18px';
        imgIcono.style.height = '18px';
        imgIcono.style.marginRight = '8px';

        const a = document.createElement('a');
        a.href = obj.ruta_archivo;
        a.download = obj.nombre_guardado;
        a.textContent = obj.nombre_original;
        a.className = 'archivo-nombre';
        a.style.fontSize = '0.9rem';
        a.style.color = '#000';

        contenedor.appendChild(imgIcono);
        contenedor.appendChild(a);

        // Botón eliminar
        const btnEliminar = document.createElement('button');
        btnEliminar.className = 'btn btn-sm btn-outline-danger btn-eliminar-archivo';
        btnEliminar.textContent = '❌';
        btnEliminar.style.fontSize = '0.8rem';
        btnEliminar.onclick = () => preguntarEliminarArchivo(curso, obj.nombre_guardado);

        li.appendChild(contenedor);
        li.appendChild(btnEliminar);
        ul.appendChild(li);
      });
    })
    .catch(err => {
      console.error('Error en fetch list:', err);
      ul.innerHTML = '<li class="list-group-item text-danger">Error al cargar la lista.</li>';
    });
}

/**
 * En lugar de confirmar de inmediato, abrimos el modal para preguntar.
 */
function preguntarEliminarArchivo(curso, nombreGuardado) {
  archivoToDelete = { curso, nombreGuardado };
  confirmArchivoModal.show();
}

/**
 * Función que efectivamente llama al backend para eliminar el archivo.
 */
function deleteArchivoConfirmado() {
  const { curso, nombreGuardado } = archivoToDelete;
  if (!curso || !nombreGuardado) return;

  const formData = new FormData();
  formData.append('curso', curso);
  formData.append('archivo', nombreGuardado);

  fetch('scripts/delete_file.php', {
    method: 'POST',
    body: formData
  })
    .then(resp => resp.json())
    .then(json => {
      if (json.status === 'ok') {
        renderizaLista(curso);
      } else {
        alert('No se pudo eliminar: ' + json.message);
      }
    })
    .catch(err => {
      console.error('Error en fetch delete:', err);
      alert('Error al eliminar el archivo.');
    });

  archivoToDelete = { curso: null, nombreGuardado: null };
}

// Inicialización al cargar la página
document.addEventListener('DOMContentLoaded', () => {
  // 1) Inicializar modal de Bootstrap para confirmar eliminación de archivo
  const modalArchivoEl = document.getElementById('confirmArchivoModal');
  confirmArchivoModal = new bootstrap.Modal(modalArchivoEl);

  // 2) Asignar listener al botón “Sí, eliminar” del modal
  document.getElementById('confirmArchivoBtn').addEventListener('click', () => {
    deleteArchivoConfirmado();
    confirmArchivoModal.hide();
  });

  // 3) Vincular cada formulario de subida y mostrar lista inicial de archivos
  cursos.forEach(curso => {
    const form = document.getElementById(`form-${curso}`);
    form.addEventListener('submit', e => {
      e.preventDefault();
      subirArchivo(curso);
    });
    renderizaLista(curso);
  });
});



