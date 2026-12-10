(function () {
  'use strict';

  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

  function aviso(texto, esError) {
    var cont = $('#avisos');
    if (!cont) { return; }
    var el = document.createElement('div');
    el.className = 'aviso' + (esError ? ' error' : '');
    el.setAttribute('role', esError ? 'alert' : 'status');
    el.textContent = texto;
    cont.appendChild(el);
    setTimeout(function () {
      el.classList.add('sale');
      setTimeout(function () { el.remove(); }, 250);
    }, esError ? 5000 : 3200);
  }

  function enviar(url, datos) {
    return fetch(url, {
      method: 'POST',
      body: datos,
      credentials: 'same-origin',
      headers: { 'Accept': 'application/json' }
    })
      .then(function (r) {
        return r.json().catch(function () {
          throw new Error('El servidor respondió con un error (' + r.status + ').');
        });
      })
      .then(function (json) {
        if (!json.ok) { throw new Error(json.mensaje || 'No se pudo guardar.'); }
        return json;
      })
      .catch(function (err) {
        throw new Error(err && err.message ? err.message : 'No hay conexión con el servidor.');
      });
  }

  $$('table[data-tabla]').forEach(function (tabla) {
    var controles = $$('[data-filtra="#' + tabla.id + '"]');
    var vacio = $('.fila-vacia', tabla);

    function aplicar() {
      var visibles = 0;
      var filas = $$('tbody tr[data-fila]', tabla);
      filas.forEach(function (tr) {
        var ok = controles.every(function (c) {
          var v = c.value.trim().toLowerCase();
          if (!v) { return true; }
          var attr = c.getAttribute('data-attr');
          if (attr) { return (tr.getAttribute('data-' + attr) || '').toLowerCase() === v; }
          return (tr.getAttribute('data-buscar') || tr.textContent).toLowerCase().indexOf(v) !== -1;
        });
        tr.hidden = !ok;
        if (ok) { visibles++; }
      });
      if (vacio && filas.length) { vacio.hidden = visibles > 0; }
    }

    controles.forEach(function (c) { c.addEventListener('input', aplicar); });
  });

  var formCampana = $('#formCampana');
  if (formCampana) {
    var f = formCampana.elements;
    var esEdicion = !!formCampana.querySelector('input[name="id_campana"]');
    if (!esEdicion) {
      var hoy = new Date();
      var iso = hoy.getFullYear() + '-' + ('0' + (hoy.getMonth() + 1)).slice(-2) + '-' + ('0' + hoy.getDate()).slice(-2);
      f.fecha.min = iso;
    }

    var fechaLarga = function (v) {
      if (!v) { return 'Sin definir'; }
      return new Date(v + 'T00:00:00').toLocaleDateString('es-CR', { day: 'numeric', month: 'long', year: 'numeric' });
    };
    var ETIQUETAS = { borrador: 'Borrador', activa: 'Activa', finalizada: 'Finalizada', cancelada: 'Cancelada' };

    var actualizar = function () {
      $('#vNombre').textContent = f.nombre.value.trim() || 'Nombre de la campaña';
      $('#vFecha').textContent = fechaLarga(f.fecha.value);
      $('#vLugar').textContent = f.lugar.value.trim() || 'Sin definir';
      $('#vHorario').textContent = (f.inicio.value && f.fin.value) ? f.inicio.value.slice(0, 5) + ' a ' + f.fin.value.slice(0, 5) : 'Sin definir';
      var chip = $('#vEstado');
      chip.textContent = ETIQUETAS[f.estado.value];
      chip.className = 'chip chip-' + f.estado.value;
      $('#contador').textContent = f.descripcion.value.length + ' / 400';
      f.fin.setCustomValidity(f.inicio.value && f.fin.value && f.fin.value <= f.inicio.value ? 'La hora de fin debe ser posterior a la de inicio.' : '');
    };
    formCampana.addEventListener('input', actualizar);
    actualizar();

    formCampana.addEventListener('submit', function (e) {
  e.preventDefault();
  formCampana.classList.add('was-validated');

  if (!formCampana.checkValidity()) {
    var primero = $(':invalid', formCampana);
    if (primero) { primero.focus(); }
    aviso('Revisa los campos marcados antes de guardar.', true);
    return;
  }

  var botonGuardar = $('#btnGuardar', formCampana);
  if (botonGuardar.disabled) { return; }

  botonGuardar.disabled = true;

  enviar(formCampana.action, new FormData(formCampana))
    .then(function (resultado) {
      var campoId = formCampana.querySelector('input[name="id_campana"]');

      if (!campoId) {
        campoId = document.createElement('input');
        campoId.type = 'hidden';
        campoId.name = 'id_campana';
        formCampana.appendChild(campoId);
        f.fecha.removeAttribute('min');
      }

      campoId.value = resultado.id_campana;
      aviso(resultado.mensaje, false);
    })
    .catch(function (error) {
      aviso(error.message, true);
    })
    .finally(function () {
      botonGuardar.disabled = false;
    });
});
  }

  var selCampana = $('#selCampana');
  if (selCampana) {
    selCampana.addEventListener('change', function () {
      window.location.href = 'asistencia.php?id=' + encodeURIComponent(selCampana.value);
    });
  }

  var formAsis = $('#formAsistencia');
  if (formAsis) {
    var tAsis = $('#tablaAsistencia');
    var filas = $$('tbody tr[data-fila]', tAsis);
    var hayCambios = false;

    var contar = function () {
      var a = 0, n = 0, p = 0;
      filas.forEach(function (tr) {
        var marcado = $('input:checked', tr);
        var v = marcado ? marcado.value : 'pend';
        if (v === 'asistio') { a++; } else if (v === 'no') { n++; } else { p++; }
      });
      $('#cAsistio').textContent = a;
      $('#cNo').textContent = n;
      $('#cPend').textContent = p;
      var hechos = a + n;
      $('#barraProgreso').style.width = (filas.length ? Math.round(hechos / filas.length * 100) : 0) + '%';
      $('#textoProgreso').textContent = hechos + ' de ' + filas.length + ' donantes con asistencia registrada';
    };

    tAsis.addEventListener('change', function () { hayCambios = true; contar(); });

    var marcarTodos = function (valor) {
      filas.forEach(function (tr) {
        if (tr.hidden) { return; }
        var r = $('input[value="' + valor + '"]', tr);
        if (r) { r.checked = true; }
      });
      hayCambios = true;
      contar();
    };
    $('#marcarTodos').addEventListener('click', function () { marcarTodos('asistio'); });
    $('#limpiarTodos').addEventListener('click', function () { marcarTodos('pend'); });

    formAsis.addEventListener('submit', function (e) {
      e.preventDefault();
      var boton = $('#guardarAsistencia');
      boton.disabled = true;
      enviar(formAsis.action, new FormData(formAsis))
        .then(function (r) { hayCambios = false; aviso(r.mensaje); })
        .catch(function (err) { aviso(err.message, true); })
        .then(function () { boton.disabled = false; });
    });

    window.addEventListener('beforeunload', function (e) {
      if (hayCambios) { e.preventDefault(); e.returnValue = ''; }
    });

    contar();
  }

  var modalEl = $('#modalRol');
  if (modalEl) {
    var pendiente = null;
    var modal = bootstrap.Modal.getOrCreateInstance(modalEl);

    var accionUsuario = function (tr, accion, valor) {
      var datos = new FormData();
      datos.append('id_usuario', tr.getAttribute('data-id'));
      datos.append('accion', accion);
      datos.append('valor', valor);
      return enviar('backend/usuarios-accion.php', datos);
    };

    var guardarRol = function (sel) {
      var tr = sel.closest('tr');
      sel.disabled = true;
      accionUsuario(tr, 'rol', sel.value)
        .then(function (r) {
          sel.setAttribute('data-previo', sel.value);
          tr.setAttribute('data-rol', sel.value);
          aviso(r.mensaje);
        })
        .catch(function (err) {
          sel.value = sel.getAttribute('data-previo');
          aviso(err.message, true);
        })
        .then(function () { sel.disabled = false; });
    };

    $$('.rol-select').forEach(function (sel) {
      sel.setAttribute('data-previo', sel.value);
      sel.addEventListener('change', function () {
        if (sel.value === 'administrador') {
          pendiente = sel;
          $('#modalRolNombre').textContent = sel.getAttribute('data-nombre');
          modal.show();
        } else {
          guardarRol(sel);
        }
      });
    });

    $('#confirmarRol').addEventListener('click', function () {
      var sel = pendiente;
      pendiente = null;
      modal.hide();
      if (sel) { guardarRol(sel); }
    });

    modalEl.addEventListener('hidden.bs.modal', function () {
      if (pendiente) { pendiente.value = pendiente.getAttribute('data-previo'); pendiente = null; }
    });

    $$('.estado-switch').forEach(function (sw) {
      sw.addEventListener('change', function () {
        var tr = sw.closest('tr');
        var activo = sw.checked;
        sw.disabled = true;
        accionUsuario(tr, 'estado', activo ? '1' : '0')
          .then(function (r) {
            tr.setAttribute('data-estado', activo ? 'activo' : 'inactivo');
            tr.classList.toggle('inactivo', !activo);
            $('.estado-texto', tr).textContent = activo ? 'Activo' : 'Inactivo';
            aviso(r.mensaje);
          })
          .catch(function (err) {
            sw.checked = !activo;
            aviso(err.message, true);
          })
          .then(function () { sw.disabled = false; });
      });
    });
  }

  var botonCsv = $('#exportarCsv');
  if (botonCsv) {
    botonCsv.addEventListener('click', function () {
      var tabla = $('#tablaReporte');
      var celda = function (t) { return '"' + t.replace(/\s+/g, ' ').trim().replace(/"/g, '""') + '"'; };
      var lineas = [$$('thead th', tabla).map(function (th) { return celda(th.textContent); }).join(',')];
      $$('tbody tr[data-fila]', tabla).forEach(function (tr) {
        if (tr.hidden) { return; }
        lineas.push($$('td', tr).map(function (td) { return celda(td.textContent); }).join(','));
      });
      if (lineas.length === 1) {
        aviso('No hay filas para exportar.', true);
        return;
      }
      var blob = new Blob(['﻿' + lineas.join('\n')], { type: 'text/csv;charset=utf-8' });
      var a = document.createElement('a');
      a.href = URL.createObjectURL(blob);
      a.download = 'reporte-campanas-' + new Date().toISOString().slice(0, 10) + '.csv';
      document.body.appendChild(a);
      a.click();
      a.remove();
      URL.revokeObjectURL(a.href);
      aviso('Reporte exportado como CSV.');
    });
  }
})();
