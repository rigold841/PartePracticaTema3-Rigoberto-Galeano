<template>
  <div class="app-wrapper">
    <!-- ═══ HEADER ═══ -->
    <header class="app-header">
      <div class="header-inner">
        <div class="brand">
          <span class="brand-icon">📅</span>
          <div>
            <h1 class="brand-title">EventosPY</h1>
            <p class="brand-sub">Gestión de eventos por localidad</p>
          </div>
        </div>
        <button class="btn btn-primary" @click="abrirModal()">
          <span>＋</span> Nuevo Evento
        </button>
      </div>
    </header>

    <main class="main-content">

      <!-- ═══ FILTROS ═══ -->
      <section class="filters-card">
        <h2 class="section-title">🔍 Filtrar Eventos</h2>
        <div class="filters-grid">
          <div class="field-group">
            <label>Buscar por nombre</label>
            <input v-model="filtros.nombre" @input="cargarEventos" type="text"
                   placeholder="Ej: Concierto..." class="input-field" />
          </div>
          <div class="field-group">
            <label>Localidad</label>
            <select v-model="filtros.idlocalidad" @change="cargarEventos" class="input-field">
              <option value="">Todas las localidades</option>
              <option v-for="loc in localidades" :key="loc.id" :value="loc.id">
                {{ loc.label }}
              </option>
            </select>
          </div>
          <div class="field-group">
            <label>Período</label>
            <select v-model="filtros.periodo" @change="cargarEventos" class="input-field">
              <option value="">Todos</option>
              <option value="futuro">🔮 Próximos eventos</option>
              <option value="pasado">🕰️ Eventos pasados</option>
            </select>
          </div>
          <div class="field-group">
            <label>Fecha desde</label>
            <input v-model="filtros.fecha_desde" @change="cargarEventos" type="date" class="input-field" />
          </div>
          <div class="field-group">
            <label>Fecha hasta</label>
            <input v-model="filtros.fecha_hasta" @change="cargarEventos" type="date" class="input-field" />
          </div>
          <div class="field-group align-end">
            <button class="btn btn-ghost" @click="limpiarFiltros">✕ Limpiar filtros</button>
          </div>
        </div>
      </section>

      <!-- ═══ LOADING ═══ -->
      <div v-if="cargando" class="loading-state">
        <div class="spinner"></div>
        <p>Cargando eventos...</p>
      </div>

      <!-- ═══ GRID DE TARJETAS ═══ -->
      <section v-else>
        <div class="eventos-header">
          <p class="eventos-count">
            {{ eventos.length }} evento{{ eventos.length !== 1 ? 's' : '' }} encontrado{{ eventos.length !== 1 ? 's' : '' }}
          </p>
        </div>

        <div v-if="eventos.length === 0" class="empty-state">
          <p class="empty-icon">🗓️</p>
          <p class="empty-text">No hay eventos que coincidan con los filtros.</p>
          <button class="btn btn-primary" @click="abrirModal()">Crear primer evento</button>
        </div>

        <div v-else class="cards-grid">
          <div
            v-for="evento in eventos"
            :key="evento.id"
            class="event-card"
            :class="{ 'card-pasado': evento.es_pasado, 'card-hoy': diasLabel(evento) === 'HOY' }"
          >
            <div class="card-cal-header">
              <div class="card-date-block">
                <span class="card-day">{{ formatDay(evento.fecha) }}</span>
                <span class="card-month">{{ formatMonth(evento.fecha) }}</span>
                <span class="card-year">{{ formatYear(evento.fecha) }}</span>
              </div>
              <div class="card-countdown" :class="countdownClass(evento)">
                <span class="countdown-value">{{ diasLabel(evento) }}</span>
                <span class="countdown-label" v-if="!['HOY','PASADO'].includes(diasLabel(evento))">días</span>
              </div>
            </div>

            <div class="card-body">
              <h3 class="card-title">{{ evento.nombre_evento }}</h3>
              <p class="card-location">
                <span class="loc-emoji">{{ evento.emoji_localidad }}</span>
                {{ evento.nombre_localidad }}
              </p>
            </div>

            <div class="card-actions">
              <button class="btn-icon btn-edit" @click="abrirModal(evento)" title="Editar">✏️</button>
              <button class="btn-icon btn-delete" @click="confirmarEliminar(evento)" title="Eliminar">🗑️</button>
            </div>
          </div>
        </div>
      </section>
    </main>

    <!-- ═══ MODAL CREAR / EDITAR ═══ -->
    <Teleport to="body">
      <div v-if="modalAbierto" class="modal-backdrop" @click.self="cerrarModal">
        <div class="modal-box">
          <div class="modal-header">
            <h2>{{ modoEdicion ? '✏️ Editar Evento' : '＋ Nuevo Evento' }}</h2>
            <button class="modal-close" @click="cerrarModal">✕</button>
          </div>

          <div class="modal-body">
            <div class="field-group">
              <label>Nombre del evento <span class="req">*</span></label>
              <input v-model="form.nombre_evento" type="text"
                     class="input-field" :class="{ 'input-error': errores.nombre_evento }"
                     placeholder="Ej: Festival de Música..." />
              <p v-if="errores.nombre_evento" class="error-msg">{{ errores.nombre_evento }}</p>
            </div>

            <div class="field-group">
              <label>Fecha <span class="req">*</span></label>
              <input v-model="form.fecha" type="date"
                     class="input-field" :class="{ 'input-error': errores.fecha }" />
              <p v-if="errores.fecha" class="error-msg">{{ errores.fecha }}</p>
            </div>

            <div class="field-group">
              <label>Localidad <span class="req">*</span></label>
              <select v-model="form.idlocalidad"
                      class="input-field" :class="{ 'input-error': errores.idlocalidad }">
                <option value="">— Seleccionar localidad —</option>
                <option v-for="loc in localidades" :key="loc.id" :value="loc.id">
                  {{ loc.label }}
                </option>
              </select>
              <p v-if="errores.idlocalidad" class="error-msg">{{ errores.idlocalidad }}</p>
            </div>
          </div>

          <div class="modal-footer">
            <button class="btn btn-ghost" @click="cerrarModal" :disabled="guardando">Cancelar</button>
            <button class="btn btn-primary" @click="guardarEvento" :disabled="guardando">
              <span v-if="guardando">Guardando...</span>
              <span v-else>{{ modoEdicion ? 'Actualizar' : 'Crear Evento' }}</span>
            </button>
          </div>
        </div>
      </div>
    </Teleport>

    <!-- ═══ MODAL ELIMINAR ═══ -->
    <Teleport to="body">
      <div v-if="modalEliminar" class="modal-backdrop" @click.self="modalEliminar = false">
        <div class="modal-box modal-small">
          <div class="modal-header danger">
            <h2>🗑️ Eliminar Evento</h2>
            <button class="modal-close" @click="modalEliminar = false">✕</button>
          </div>
          <div class="modal-body">
            <p>¿Estás seguro que querés eliminar el evento <strong>"{{ eventoAEliminar?.nombre_evento }}"</strong>?</p>
            <p class="text-muted">Esta acción no se puede deshacer.</p>
          </div>
          <div class="modal-footer">
            <button class="btn btn-ghost" @click="modalEliminar = false">Cancelar</button>
            <button class="btn btn-danger" @click="eliminarEvento" :disabled="eliminando">
              {{ eliminando ? 'Eliminando...' : 'Sí, eliminar' }}
            </button>
          </div>
        </div>
      </div>
    </Teleport>

    <!-- ═══ TOAST NOTIFICATIONS ═══ -->
    <div class="toast-container">
      <TransitionGroup name="toast">
        <div v-for="toast in toasts" :key="toast.id"
             class="toast" :class="`toast-${toast.type}`">
          <span class="toast-icon">{{ toast.type === 'success' ? '✅' : '❌' }}</span>
          <span class="toast-msg">{{ toast.message }}</span>
        </div>
      </TransitionGroup>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import axios from 'axios'

const eventos      = ref([])
const localidades  = ref([])
const cargando     = ref(false)
const modalAbierto = ref(false)
const modalEliminar= ref(false)
const modoEdicion  = ref(false)
const guardando    = ref(false)
const eliminando   = ref(false)
const eventoAEliminar = ref(null)
const toasts       = ref([])

const filtros = reactive({
  nombre:      '',
  idlocalidad: '',
  periodo:     '',
  fecha_desde: '',
  fecha_hasta: '',
})

const form = reactive({
  id:            null,
  nombre_evento: '',
  fecha:         '',
  idlocalidad:   '',
})

const errores = reactive({
  nombre_evento: '',
  fecha:         '',
  idlocalidad:   '',
})

onMounted(async () => {
  await Promise.all([cargarLocalidades(), cargarEventos()])
  solicitarPermisoNotificaciones()
})

async function cargarLocalidades() {
  const { data } = await axios.get('/api/localidades')
  localidades.value = data
}

async function cargarEventos() {
  cargando.value = true
  try {
    const params = {}
    if (filtros.nombre)      params.nombre      = filtros.nombre
    if (filtros.idlocalidad) params.idlocalidad = filtros.idlocalidad
    if (filtros.periodo)     params.periodo     = filtros.periodo
    if (filtros.fecha_desde) params.fecha_desde = filtros.fecha_desde
    if (filtros.fecha_hasta) params.fecha_hasta = filtros.fecha_hasta

    const { data } = await axios.get('/api/eventos', { params })
    eventos.value = data
  } catch {
    mostrarToast('Error al cargar los eventos.', 'error')
  } finally {
    cargando.value = false
  }
}

async function guardarEvento() {
  limpiarErrores()
  if (!validarForm()) return

  guardando.value = true
  try {
    let mensaje = ''
    if (modoEdicion.value) {
      await axios.put(`/api/eventos/${form.id}`, form)
      mensaje = 'Evento actualizado exitosamente.'
    } else {
      await axios.post('/api/eventos', form)
      mensaje = 'Evento creado exitosamente.'
    }
    cerrarModal()
    await cargarEventos()
    mostrarToast(mensaje, 'success')
    enviarNotificacionPush(mensaje)
  } catch (error) {
    if (error.response?.status === 422) {
      const erroresBack = error.response.data.errors
      Object.keys(erroresBack).forEach(campo => {
        errores[campo] = erroresBack[campo][0]
      })
    } else {
      mostrarToast('Ocurrió un error inesperado.', 'error')
    }
  } finally {
    guardando.value = false
  }
}

async function eliminarEvento() {
  eliminando.value = true
  try {
    const { data } = await axios.delete(`/api/eventos/${eventoAEliminar.value.id}`)
    modalEliminar.value = false
    await cargarEventos()
    mostrarToast(data.message, 'success')
    enviarNotificacionPush(data.message)
  } catch {
    mostrarToast('No se pudo eliminar el evento.', 'error')
  } finally {
    eliminando.value = false
  }
}

function abrirModal(evento = null) {
  limpiarErrores()
  if (evento) {
    modoEdicion.value  = true
    form.id            = evento.id
    form.nombre_evento = evento.nombre_evento
    form.fecha         = evento.fecha
    form.idlocalidad   = evento.idlocalidad
  } else {
    modoEdicion.value  = false
    form.id            = null
    form.nombre_evento = ''
    form.fecha         = ''
    form.idlocalidad   = ''
  }
  modalAbierto.value = true
}

function cerrarModal() {
  modalAbierto.value = false
}

function confirmarEliminar(evento) {
  eventoAEliminar.value = evento
  modalEliminar.value   = true
}

function validarForm() {
  let valido = true
  if (!form.nombre_evento.trim()) {
    errores.nombre_evento = 'El nombre del evento es obligatorio.'
    valido = false
  }
  if (!form.fecha) {
    errores.fecha = 'La fecha es obligatoria.'
    valido = false
  }
  if (!form.idlocalidad) {
    errores.idlocalidad = 'Debe seleccionar una localidad.'
    valido = false
  }
  return valido
}

function limpiarErrores() {
  errores.nombre_evento = ''
  errores.fecha         = ''
  errores.idlocalidad   = ''
}

function limpiarFiltros() {
  filtros.nombre      = ''
  filtros.idlocalidad = ''
  filtros.periodo     = ''
  filtros.fecha_desde = ''
  filtros.fecha_hasta = ''
  cargarEventos()
}

function formatDay(fecha)   { return new Date(fecha + 'T12:00:00').getDate() }
function formatMonth(fecha) {
  return new Date(fecha + 'T12:00:00').toLocaleString('es', { month: 'short' }).toUpperCase()
}
function formatYear(fecha)  { return new Date(fecha + 'T12:00:00').getFullYear() }

function diasLabel(evento) {
  const d = evento.dias_hasta_evento
  if (d === 0) return 'HOY'
  if (d < 0)   return 'PASADO'
  return d
}

function countdownClass(evento) {
  const d = evento.dias_hasta_evento
  if (d === 0)   return 'cd-hoy'
  if (d < 0)     return 'cd-pasado'
  if (d <= 7)    return 'cd-pronto'
  return 'cd-futuro'
}

function mostrarToast(message, type = 'success') {
  const id = Date.now()
  toasts.value.push({ id, message, type })
  setTimeout(() => {
    toasts.value = toasts.value.filter(t => t.id !== id)
  }, 4000)
}

async function solicitarPermisoNotificaciones() {
  if (!('Notification' in window)) return
  if (Notification.permission === 'default') {
    await Notification.requestPermission()
  }
}

function enviarNotificacionPush(mensaje) {
  if (!('Notification' in window)) return
  if (Notification.permission !== 'granted') return
  new Notification('EventosPY 📅', {
    body: mensaje,
    icon: '/favicon.ico',
  })
}
</script>