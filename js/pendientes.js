// js/pendientes.js

// Clave en localStorage donde guardamos el array de pendientes
const LOCALSTORAGE_KEY = 'pendientes';

// Modal de Bootstrap y variable para almacenar el ID a eliminar
let pendienteToDelete = null;
let confirmPendienteModal;

// Recupera el array de pendientes desde localStorage (o [] si no existe)
function obtenerPendientes() {
  const datos = localStorage.getItem(LOCALSTORAGE_KEY);
  try {
    return datos ? JSON.parse(datos) : [];
  } catch {
    return [];
  }
}

// Guarda el array de pendientes en localStorage
function guardarPendientes(arrayPendientes) {
  localStorage.setItem(LOCALSTORAGE_KEY, JSON.stringify(arrayPendientes));
}

// Genera un ID único (puede usarse Date.now())
function generarId() {
  return Date.now();
}

// Renderiza la lista completa de pendientes en <ul id="listaPendientes">
function renderizarPendientes() {
  const listaUL = document.getElementById('listaPendientes');
  const pendientes = obtenerPendientes();

  listaUL.innerHTML = ''; // Limpiamos todo

  if (pendientes.length === 0) {
    const li = document.createElement('li');
    li.className = 'list-group-item text-center text-muted';
    li.textContent = 'No hay pendientes.';
    listaUL.appendChild(li);
    return;
  }

  // Separar pendientes en importantes y no importantes, manteniendo el orden
  const importantes = pendientes.filter(p => p.importante);
  const normales    = pendientes.filter(p => !p.importante);

  // Función auxiliar para crear el <li> de cada pendiente
  function crearLi(pendiente) {
    const li = document.createElement('li');
    li.className = 'list-group-item pendiente-contenedor d-flex justify-content-between align-items-start';

    if (pendiente.importante) {
      li.classList.add('bg-warning', 'bg-opacity-25', 'pendiente-importante');
    }

    // --- 2) SECCIÓN IZQUIERDA: checkbox + texto + fecha ---
    const divIzq = document.createElement('div');
    divIzq.className = 'd-flex flex-column flex-grow-1 me-3';
    divIzq.style.minWidth = '0';

    const checkbox = document.createElement('input');
    checkbox.type = 'checkbox';
    checkbox.className = 'form-check-input me-2';
    checkbox.checked = !!pendiente.hecho;
    checkbox.onchange = () => toggleHecho(pendiente.id);

    const spanTexto = document.createElement('span');
    spanTexto.textContent = pendiente.texto;
    spanTexto.className = 'texto-pendiente';
    spanTexto.style.wordBreak = 'break-word';
    if (pendiente.hecho) {
      spanTexto.classList.add('text-decoration-line-through', 'text-muted');
    }
    if (pendiente.importante) {
      spanTexto.classList.add('fw-bold');
    }

    const wrapperIzq = document.createElement('div');
    wrapperIzq.className = 'd-flex align-items-start';
    wrapperIzq.appendChild(checkbox);
    wrapperIzq.appendChild(spanTexto);

    const spanFecha = document.createElement('small');
    spanFecha.className = 'text-muted mt-1';
    spanFecha.textContent = pendiente.fecha ? pendiente.fecha.replace('T', '') : '';

    divIzq.appendChild(wrapperIzq);
    if (pendiente.fecha) {
      divIzq.appendChild(spanFecha);
    }

    // --- 3) SECCIÓN DERECHA: botones (Fijar, Editar, Eliminar) ---
    const divDer = document.createElement('div');
    divDer.className = 'd-flex align-items-center flex-shrink-0';

    const btnFijar = document.createElement('button');
    btnFijar.className = 'btn btn-sm me-1';
    if (pendiente.importante) {
      btnFijar.textContent = '📍';
      btnFijar.classList.add('btn-outline-secondary');
    } else {
      btnFijar.textContent = '📌';
      btnFijar.classList.add('btn-outline-warning');
    }
    btnFijar.onclick = () => toggleImportante(pendiente.id);

    const btnEditar = document.createElement('button');
    btnEditar.className = 'btn btn-sm btn-outline-primary me-1';
    btnEditar.textContent = '✏️';
    btnEditar.onclick = () => empezarEdicion(pendiente.id);

    const btnEliminar = document.createElement('button');
    btnEliminar.className = 'btn btn-sm btn-outline-danger btn-eliminar';
    btnEliminar.textContent = '🗑️';
    btnEliminar.onclick = () => preguntarEliminarPendiente(pendiente.id);

    divDer.appendChild(btnFijar);
    divDer.appendChild(btnEditar);
    divDer.appendChild(btnEliminar);

    li.appendChild(divIzq);
    li.appendChild(divDer);
    return li;
  }

  // Renderizamos primero los “importantes”
  importantes.forEach(p => listaUL.appendChild(crearLi(p)));
  // Luego los “normales”
  normales.forEach(p => listaUL.appendChild(crearLi(p)));
}

// Alterna el estado 'importante' de un pendiente por su id y refresca la lista
function toggleImportante(id) {
  const pendientes = obtenerPendientes();
  const idx = pendientes.findIndex(p => p.id === id);
  if (idx === -1) return;
  pendientes[idx].importante = !pendientes[idx].importante;
  guardarPendientes(pendientes);
  renderizarPendientes();
}

// Alterna el estado 'hecho' (tachado) de un pendiente por su id y refresca
function toggleHecho(id) {
  const pendientes = obtenerPendientes();
  const idx = pendientes.findIndex(p => p.id === id);
  if (idx === -1) return;
  pendientes[idx].hecho = !pendientes[idx].hecho;
  guardarPendientes(pendientes);
  renderizarPendientes();
}

// En lugar de borrar directamente, abrimos el modal para confirmar
function preguntarEliminarPendiente(id) {
  pendienteToDelete = id;
  confirmPendienteModal.show();
}

// Función que realmente elimina el pendiente (se llama tras confirmar en el modal)
function eliminarPendienteConfirmado() {
  if (pendienteToDelete === null) return;
  let pendientes = obtenerPendientes();
  pendientes = pendientes.filter(p => p.id !== pendienteToDelete);
  guardarPendientes(pendientes);
  renderizarPendientes();
  pendienteToDelete = null;
}

// Carga un pendiente en el formulario para editar (rellena campos)
function empezarEdicion(id) {
  const pendientes = obtenerPendientes();
  const p = pendientes.find(p => p.id === id);
  if (!p) return;
  document.getElementById('pendiente-id').value = p.id;
  document.getElementById('pendiente-texto').value = p.texto;
  document.getElementById('pendiente-fecha').value = p.fecha || '';
  document.getElementById('btnGuardar').textContent = 'Actualizar';
}

// Guarda un nuevo pendiente o actualiza uno existente (submit del form)
function manejarSubmitFormulario(e) {
  e.preventDefault();
  const idOculto = document.getElementById('pendiente-id').value;
  const texto = document.getElementById('pendiente-texto').value.trim();
  const fecha = document.getElementById('pendiente-fecha').value;

  if (!texto) return;

  const pendientes = obtenerPendientes();

  if (idOculto) {
    // Editar existente
    const idNum = Number(idOculto);
    const idx = pendientes.findIndex(p => p.id === idNum);
    if (idx !== -1) {
      pendientes[idx].texto = texto;
      pendientes[idx].fecha = fecha || '';
    }
  } else {
    // Crear nuevo pendiente
    const nuevoPendiente = {
      id: generarId(),
      texto: texto,
      fecha: fecha || '',
      hecho: false,
      importante: false
    };
    pendientes.push(nuevoPendiente);
  }

  guardarPendientes(pendientes);

  // Limpiar formulario
  document.getElementById('pendiente-id').value = '';
  document.getElementById('pendiente-texto').value = '';
  document.getElementById('pendiente-fecha').value = '';
  document.getElementById('btnGuardar').textContent = 'Agregar';

  renderizarPendientes();
}

// Al cargar la página, vinculamos el submit y pintamos la lista.
// Además, creamos la instancia de Bootstrap Modal y asignamos el evento al botón de confirmación.
document.addEventListener('DOMContentLoaded', () => {
  document.getElementById('formPendiente').addEventListener('submit', manejarSubmitFormulario);
  renderizarPendientes();

  // Inicializar el modal de Bootstrap
  const modalEl = document.getElementById('confirmPendienteModal');
  confirmPendienteModal = new bootstrap.Modal(modalEl);

  // Cuando el usuario confirma en el modal, llamamos a eliminarPendienteConfirmado
  document.getElementById('confirmPendienteBtn').addEventListener('click', () => {
    eliminarPendienteConfirmado();
    confirmPendienteModal.hide();
  });
});
