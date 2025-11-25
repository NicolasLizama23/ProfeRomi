// ruta: /cursos/curso_5a/curso_5a.js
'use strict';

/* ————————— Parámetros globales ————————— */
// Inicializamos “numTareas” desde localStorage o usamos 20 por defecto
let numTareas = Number(localStorage.getItem('numTareasCurso5A') || 10);
const NOTA_MAX = 7;
const CURSO    = '5A'; // Curso fijo para todas las llamadas al backend

/* Mostrar alertas sencillas */
function mostrarError(msg) {
  alert(msg);
}

/* ——————— 1) Obtener todos los alumnos desde PHP ——————— */
async function getAlumnos() {
  try {
    const resp = await fetch(`../../scripts/get_alumnos.php?curso=${CURSO}`);
    const data = await resp.json();
    if (data.status !== 'ok') {
      mostrarError('Error al obtener alumnos: ' + data.message);
      return [];
    }
    return data.alumnos;
  } catch (err) {
    console.error(err);
    mostrarError('Error al conectar con el servidor.' + err.message);
    return [];
  }
}

/* ——————— 2) Extraer apellido paterno para ordenar ——————— */
function obtenerPaterno(nombreCompleto) {
  const partes = nombreCompleto.trim().split(/\s+/);
  return partes.length >= 2
    ? partes[partes.length - 2].toUpperCase()
    : '';
}

/* ————— Generar completamente el encabezado de la tabla de tareas ————— */
function generarEncabezadoTareas() {
  const theadRow = document.querySelector('#tabla-tareas thead tr');
  let html = '';

  // 1) Columnas fijas al inicio (N° y Alumno), con bg-success-subtle y sticky:
  html += `<th class="sticky-col-1 position-sticky top-0 bg-success-subtle ">N°</th>`;
  html += `<th class="sticky-col-2 position-sticky top-0 text-start bg-success-subtle">Alumno</th>`;

  // 2) Columnas dinámicas de tareas (1, 2, 3, …), cada <th> recibe bg-success-subtle:
  for (let i = 1; i <= numTareas; i++) {
    html += `<th class="position-sticky top-0 bg-success-subtle">${i}</th>`;
  }

  // 3) Columnas fijas al final (Total, Promedio, Eliminar), también con bg-success-subtle:
  html += `<th class="position-sticky top-0 bg-success-subtle">Total</th>`;
  html += `<th class="position-sticky top-0 bg-success-subtle">Promedio</th>`;
  html += `<th class="position-sticky top-0 bg-success-subtle">Eliminar</th>`;

  theadRow.innerHTML = html;
}

/* ————— Ajustar array de tareas de cada alumno ————— */
function ajustarTareasAlumno(alumnos) {
  return alumnos.map((alumno) => {
    const arr = Array.isArray(alumno.tareas) ? [...alumno.tareas] : [];
    if (arr.length < numTareas) {
      const faltan = numTareas - arr.length;
      for (let i = 0; i < faltan; i++) arr.push(0);
    } else if (arr.length > numTareas) {
      arr.length = numTareas;
    }
    return { ...alumno, tareas: arr };
  });
}

/* ——————— 3) Renderizar Tabla de Tareas ——————— */
async function renderizarTablaTareas() {
  const tbody = document.getElementById('tabla-tareas-body');
  tbody.innerHTML = '';

  const alumnosRaw = await getAlumnos();
  if (!Array.isArray(alumnosRaw) || alumnosRaw.length === 0) {
    // 2 (N° + Alumno) + numTareas + 3 (Total, Promedio, Eliminar)
    const colspan = 2 + numTareas + 3;
    tbody.innerHTML = `
      <tr>
        <td colspan="${colspan}" class="text-center text-muted">
          No hay alumnos registrados.
        </td>
      </tr>`;
    return;
  }

  // Ajustar cada array “tareas” a longitud numTareas
  let alumnos = ajustarTareasAlumno(alumnosRaw);

  // Ordenar por apellido paterno
  alumnos.sort((a, b) =>
    obtenerPaterno(a.nombre).localeCompare(obtenerPaterno(b.nombre))
  );

  // Umbral para colorear: 3.95 ≈ 4.0
  const UMBRAL = 3.95;
  const escala = NOTA_MAX - 2; // 5 si NOTA_MAX=7

  alumnos.forEach((alumno, idx) => {
    // Calcular cuántas tareas completó
    const totalHechas = alumno.tareas.reduce(
      (acum, v) => acum + (v === 1 ? 1 : 0),
      0
    );
    // Calcular promedio en escala [2..7]
    const valorBruto = 2 + ((totalHechas / numTareas) * escala);
    const promedio   = parseFloat(valorBruto.toFixed(1));

    // Determinar clase de color para “Promedio”
    const clasePromT = promedio >= UMBRAL ? 'text-success' : 'text-danger';

    let filaHTML = `
      <td class="sticky-col sticky-col-1">${idx + 1}</td>
      <td class="sticky-col sticky-col-2 text-start">${alumno.nombre}</td>
    `;

    // Insertar numTareas casillas de checkbox
    alumno.tareas.forEach((tareaHecha, i) => {
      filaHTML += `
        <td>
          <input
            type="checkbox"
            class="check-tarea form-check-input"
            data-id="${alumno.id}"
            data-tarea="${i + 1}"
            ${tareaHecha === 1 ? 'checked' : ''}
          />
        </td>`;
    });

    // Columnas “Total” y “Promedio” con clases de color
    filaHTML += `
      <td class="text-center">${totalHechas} / ${numTareas}</td>
      <td class="text-center ${clasePromT}">${promedio.toFixed(1)}</td>
      <td class="text-center">
        <button
          type="button"
          class="btn btn-sm btn-outline-danger btn-elim-alumno-tarea"
          data-id="${alumno.id}"
        >
          ❌
        </button>
      </td>`;

    const tr = document.createElement('tr');
    tr.innerHTML = filaHTML;
    tbody.appendChild(tr);
  });
}

/* ——————— 4) Renderizar Tabla de Notas ——————— */
async function renderizarTablaNotas() {
  const tbody = document.getElementById('tabla-notas-body');
  if (!tbody) {
    console.error('No existe <tbody id="tabla-notas-body"> en el HTML');
    return;
  }
  tbody.innerHTML = '';

  const alumnos = await getAlumnos();
  if (!Array.isArray(alumnos) || alumnos.length === 0) {
    // N° + Alumno + 8 Notas + Promedio = 11 columnas
    const colspan = 11;
    tbody.innerHTML = `
      <tr>
        <td colspan="${colspan}" class="text-center text-muted">
          No hay alumnos en la lista de notas.
        </td>
      </tr>`;
    return;
  }

  // Ordenar por apellido paterno
  alumnos.sort((a, b) =>
    obtenerPaterno(a.nombre).localeCompare(obtenerPaterno(b.nombre))
  );

  const UMBRAL = 3.95; // Corte para colorear promedio en notas

  alumnos.forEach((alumno, idx) => {
    // Si no existe “notas” o no es array de 8, rellenamos con 8 cadenas vacías
    const notasArray =
      Array.isArray(alumno.notas) && alumno.notas.length === 8
        ? alumno.notas
        : Array(8).fill('');

    // Calcular suma y promedio
    let sumaNotas     = 0;
    let contadorNotas = 0;
    notasArray.forEach((n) => {
      const val = parseFloat(n);
      if (!isNaN(val)) {
        sumaNotas += val;
        contadorNotas += 1;
      }
    });

    let promedioFinal = '';
    let clasePromNote = '';
    if (contadorNotas > 0) {
      let promedioBruto = sumaNotas / contadorNotas;
      if (promedioBruto < 2) promedioBruto = 2;
      promedioFinal = parseFloat(promedioBruto.toFixed(1));
      clasePromNote = promedioFinal >= UMBRAL ? 'text-success' : 'text-danger';
    }

    // Construir la fila (N°, Alumno, 8 inputs, Promedio)
    let filaHTML = `
      <td class="sticky-col sticky-col-1">${idx + 1}</td>
      <td class="sticky-col sticky-col-2 text-start">${alumno.nombre}</td>
    `;

    notasArray.forEach((valorNota, i) => {
      // Definir valorMostrar para cada input
      const valorMostrar = !isNaN(parseFloat(valorNota))
        ? parseFloat(valorNota)
        : '';
      filaHTML += `
        <td>
          <input
            type="number"
            class="form-control form-control-sm input-nota-parcial"
            data-id="${alumno.id}"
            data-indice="${i}"
            min="0"
            max="100"
            step="any"
            inputmode="decimal"
            lang="en"
            value="${valorMostrar}"
          />
        </td>`;
    });

    // Solo la columna “Promedio” (sin “Eliminar”)
    filaHTML += `
      <td class="text-center ${clasePromNote}">${promedioFinal}</td>
    `;

    const tr = document.createElement('tr');
    tr.innerHTML = filaHTML;
    tbody.appendChild(tr);
  });
}

/* ——————— 5) Funciones auxiliares para llamadas a PHP ——————— */

// 5.1) Agregar un alumno
async function agregarAlumno(nombreCompleto) {
  try {
    const formData = new FormData();
    formData.append('nombre', nombreCompleto);
    formData.append('curso', CURSO);

    // Ruta corregida a “../../scripts/add_alumno.php”
    const resp = await fetch('../../scripts/add_alumno.php', {
      method: 'POST',
      body: formData
    });
    const data = await resp.json();
    if (data.status !== 'ok') {
      mostrarError('No se pudo agregar alumno: ' + data.message);
      return false;
    }
    return true;
  } catch (err) {
    console.error(err);
    mostrarError('Error al conectar con el servidor.');
    return false;
  }
}

// 5.2) Marcar o desmarcar una tarea
async function toggleTarea(alumnoId, tareaNum, hecha) {
  try {
    const formData = new FormData();
    formData.append('alumno_id', alumnoId);
    formData.append('tarea_num',  tareaNum);
    formData.append('hecha', hecha ? 1 : 0);
    formData.append('curso', CURSO);

    // Ruta corregida a “../../scripts/update_tarea.php”
    const resp = await fetch('../../scripts/update_tarea.php', {
      method: 'POST',
      body: formData
    });
    const data = await resp.json();
    if (data.status !== 'ok') {
      mostrarError('No se pudo actualizar la tarea: ' + data.message);
      return false;
    }
    return true;
  } catch (err) {
    console.error(err);
    mostrarError('Error al conectar con el servidor.');
    return false;
  }
}

// 5.3) Eliminar un alumno completo (alumno + tareas + notas)
async function eliminarAlumnoCompleto(alumnoId) {
  try {
    const formData = new FormData();
    formData.append('alumnoId', alumnoId);
    formData.append('curso', CURSO);

    const resp = await fetch('../../scripts/delete_alumno.php', {
      method: 'POST',
      body: formData
    });
    const data = await resp.json();
    if (data.status !== 'ok') {
      mostrarError('No se pudo eliminar alumno: ' + data.message);
      return false;
    }
    return true;
  } catch (err) {
    console.error(err);
    mostrarError('Error al conectar con el servidor.');
    return false;
  }
}

// 5.4) Guardar una nota parcial (índice 0..7) en BD
async function actualizarNotaParcial(alumnoId, indice, valorNota) {
  try {
    const formData = new FormData();
    formData.append('alumnoId', alumnoId);
    formData.append('notaIndice', indice);
    formData.append('valorNota', valorNota);
    formData.append('curso', CURSO);

    // Ruta corregida a “../../scripts/update_nota_parcial.php”
    const resp = await fetch('../../scripts/update_nota_parcial.php', {
      method: 'POST',
      body: formData
    });
    const data = await resp.json();
    if (data.status !== 'ok') {
      mostrarError('No se pudo guardar nota parcial: ' + data.message);
      return false;
    }
    return true;
  } catch (err) {
    console.error(err);
    mostrarError('Error al conectar con el servidor.');
    return false;
  }
}

/* ——————— 6) Event Listeners al cargar la página ——————— */
document.addEventListener('DOMContentLoaded', () => {
  console.log('curso_5a.js cargado → JavaScript funcionando');

  // 6.0) Generar encabezado de tareas con el valor actual de numTareas
  generarEncabezadoTareas();

  // 6.1) Renderizar tablas al iniciar
  renderizarTablaTareas();
  renderizarTablaNotas();

  // 6.2) FORM del modal “Agregar Alumno”
  document
    .getElementById('formModalAgregarAlumno')
    .addEventListener('submit', async (e) => {
      e.preventDefault();
      const nombre  = document
        .getElementById('modal-alumno-nombre')
        .value.trim();
      const paterno = document
        .getElementById('modal-alumno-apellido-paterno')
        .value.trim();
      const materno = document
        .getElementById('modal-alumno-apellido-materno')
        .value.trim();

      if (!nombre || !paterno || !materno) {
        mostrarError(
          'Debes completar Nombre, Apellido Paterno y Apellido Materno.'
        );
        return;
      }
      const nombreCompleto = `${nombre} ${paterno} ${materno}`;
      const ok = await agregarAlumno(nombreCompleto);
      if (ok) {
        const modalEl = document.getElementById('modalAgregarAlumno');
        const modal   = bootstrap.Modal.getInstance(modalEl);
        modal.hide();
        e.target.reset();
        renderizarTablaTareas();
        renderizarTablaNotas();
      }
    });

  // 6.3) FORM del modal “Agregar Tarea”
  document
    .getElementById('formModalAgregarTarea')
    .addEventListener('submit', (e) => {
      e.preventDefault();
      // Incrementamos numTareas en 1
      numTareas++;
      localStorage.setItem('numTareasCurso5A', numTareas);

      // Regenerar encabezado y tablas (incluye coloreado)
      generarEncabezadoTareas();
      renderizarTablaTareas();
      renderizarTablaNotas();

      // Cerrar el modal manualmente
      const modalEl = document.getElementById('modalAgregarTarea');
      const modal   = bootstrap.Modal.getInstance(modalEl);
      modal.hide();
    });

  // 6.4) FORM del modal “Eliminar Tarea”
  document
    .getElementById('formModalEliminarTarea')
    .addEventListener('submit', (e) => {
      e.preventDefault();
      if (numTareas <= 1) {
        mostrarError('No puedes eliminar más tareas. Debe quedar al menos una.');
        return;
      }
      // Decrementamos numTareas en 1
      numTareas--;
      localStorage.setItem('numTareasCurso5A', numTareas);

      // Regenerar encabezado y tablas (incluye coloreado)
      generarEncabezadoTareas();
      renderizarTablaTareas();
      renderizarTablaNotas();

      // Cerrar el modal manualmente
      const modalEl = document.getElementById('modalEliminarTarea');
      const modal   = bootstrap.Modal.getInstance(modalEl);
      modal.hide();
    });

  // 6.5) Cambios en cada checkbox de tarea (actualiza total/promedio y coloreado)
  document
    .getElementById('tabla-tareas-body')
    .addEventListener('change', async (e) => {
      if (!e.target.classList.contains('check-tarea')) return;

      const alumnoId = Number(e.target.getAttribute('data-id'));
      const tareaNum = Number(e.target.getAttribute('data-tarea'));
      const hecha = e.target.checked;

      const ok = await toggleTarea(alumnoId, tareaNum, hecha);
      if (!ok) {
        // Si falla la actualización en el backend, revertimos el cambio
        e.target.checked = !hecha;
        return;
      }

      // Actualizar solo esa fila:
      const fila = e.target.closest('tr');
      const checks = fila.querySelectorAll('.check-tarea');
      const total = Array.from(checks).filter((cb) => cb.checked).length;
      // La celda “Total” está en índice: 2 + numTareas
      fila.cells[2 + numTareas].textContent = `${total} / ${numTareas}`;

      // Recalcular promedio (solo si no es alumno nuevo)
      const tdProm = fila.cells[3 + numTareas]; // columna “Promedio”
      if (tdProm.textContent.trim() === '') {
        // Si está vacío (alumno nuevo), recargamos toda la tabla para que aparezca valor
        renderizarTablaTareas();
        return;
      }

      // Sino, recalculemos valor
      const escala = NOTA_MAX - 2;
      const valorBruto = 2 + ((total / numTareas) * escala);
      const promedio = parseFloat(valorBruto.toFixed(1));

      // Determinar color en base a umbral
      const UMBRAL = 3.95;
      tdProm.textContent = promedio.toFixed(1);
      tdProm.classList.remove('text-success', 'text-danger');
      tdProm.classList.add(promedio >= UMBRAL ? 'text-success' : 'text-danger');
    });

  // ---------------------------------------------
  // 6.6) Instanciar el modal “Eliminar Alumno” y capturar clic en ❌
  // ---------------------------------------------
  const modalEliminarAlumnoEl = document.getElementById('modalEliminarAlumno');
  const modalEliminarAlumno   = new bootstrap.Modal(modalEliminarAlumnoEl);
  let alumnoIdAEliminar       = null;

  document
    .getElementById('tabla-tareas-body')
    .addEventListener('click', (e) => {
      // Si el elemento clickeado no tiene la clase 'btn-elim-alumno-tarea', salimos
      if (!e.target.classList.contains('btn-elim-alumno-tarea')) return;

      // Guardamos el ID del alumno a eliminar y mostramos el modal
      alumnoIdAEliminar = Number(e.target.getAttribute('data-id'));
      modalEliminarAlumno.show();
    });

  // ------------------------------------------------
  // 6.7) Confirmar eliminación dentro del modal
  // ------------------------------------------------
  document
    .getElementById('confirmEliminarAlumnoBtn')
    .addEventListener('click', async () => {
      if (alumnoIdAEliminar === null) return;

      const ok = await eliminarAlumnoCompleto(alumnoIdAEliminar);
      if (ok) {
        modalEliminarAlumno.hide();
        renderizarTablaTareas();
        renderizarTablaNotas();
      }
      alumnoIdAEliminar = null;
    });

  // 6.8) Listener “input” en la tabla de notas (recalcula promedio y coloreado)
  document
    .getElementById('tabla-notas-body')
    .addEventListener('input', async (e) => {
      if (!e.target.classList.contains('input-nota-parcial')) return;

      const target   = e.target;
      const alumnoId = Number(target.getAttribute('data-id'));
      const indice   = Number(target.getAttribute('data-indice'));
      let texto      = target.value;

      // Regla de autoinserción de punto
      if (/^[0-9]{2,}$/.test(texto)) {
        const nuevo = texto.charAt(0) + '.' + texto.slice(1);
        target.value = nuevo;
        texto = nuevo;
      }
      if (/^[0-9]+,$/.test(texto)) {
        texto = texto.slice(0, -1) + '.';
        target.value = texto;
      }

      if (texto.trim() !== '' && /^[0-9]+(\.[0-9]+)?$/.test(texto)) {
        let valorNota = parseFloat(texto);
        if (isNaN(valorNota)) valorNota = 0;
        if (valorNota < 0) valorNota = 0;
        if (valorNota > 100) valorNota = 100;

        const ok = await actualizarNotaParcial(alumnoId, indice, valorNota);
        if (!ok) return;
      }

      // Recalcular promedio de la fila de notas
      const fila        = target.closest('tr');
      const inputsNotas = fila.querySelectorAll('.input-nota-parcial');
      let suma          = 0;
      let contador      = 0;
      inputsNotas.forEach((inp) => {
        const txt = inp.value.trim();
        if (txt !== '' && /^[0-9]+(\.[0-9]+)?$/.test(txt)) {
          const val = parseFloat(txt);
          if (!isNaN(val)) {
            suma += val;
            contador += 1;
          }
        }
      });

      const tdProm = fila.cells[10]; // columna “Promedio” en índice 10
      tdProm.textContent = '';
      tdProm.classList.remove('text-success', 'text-danger');

      if (contador > 0) {
        let promedioBruto = suma / contador;
        if (promedioBruto < 2) promedioBruto = 2;
        const promedioFinal = parseFloat(promedioBruto.toFixed(1));
        tdProm.textContent = promedioFinal.toFixed(1);

        // Colorear según umbral 3.95
        const UMBRAL = 3.95;
        tdProm.classList.add(
          promedioFinal >= UMBRAL ? 'text-success' : 'text-danger'
        );
      }
    });
}); // <-- Cierre DOMContentLoaded






