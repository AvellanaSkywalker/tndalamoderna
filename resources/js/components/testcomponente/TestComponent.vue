<template>
  <div class="test-container">
    <div class="test-card">
      <h1> Test CRUD Component</h1>
      <p class="subtitle">Prueba de endpoints: GET, POST, PUT, DELETE</p>
      
      <!-- Formulario de creación/actualización -->
      <div class="form-section">
        <h2>{{ editMode ? ' Actualizar' : ' Crear' }} Recurso</h2>
        <div class="form-group">
          <input 
            v-model="form.name" 
            type="text" 
            placeholder="Nombre del recurso"
            class="input-field"
          />
          <input 
            v-model="form.description" 
            type="text" 
            placeholder="Descripción"
            class="input-field"
          />
        </div>
        <div class="button-group">
          <button @click="editMode ? updateItem() : createItem()" class="btn btn-primary">
            {{ editMode ? ' Actualizar' : ' Crear' }}
          </button>
          <button v-if="editMode" @click="cancelEdit()" class="btn btn-secondary">
             Cancelar
          </button>
        </div>
      </div>

      <!-- Botones de acción -->
      <div class="actions">
        <button @click="getAllItems()" class="btn btn-success">
           GET - Listar Todos
        </button>
        <button @click="getOneItem()" class="btn btn-info">
           GET - Ver Uno (ID: {{ selectedId }})
        </button>
      </div>

      <!-- Lista de items -->
      <div v-if="items.length > 0" class="items-list">
        <h2> Recursos ({{ items.length }})</h2>
        <div v-for="item in items" :key="item.id" class="item-card">
          <div class="item-info">
            <strong>ID: {{ item.id }}</strong> - {{ item.name }}
            <p class="item-desc">{{ item.description || item.status || 'Sin descripción' }}</p>
          </div>
          <div class="item-actions">
            <button @click="selectForEdit(item)" class="btn-small btn-edit">✏️</button>
            <button @click="deleteItem(item.id)" class="btn-small btn-delete">🗑️</button>
          </div>
        </div>
      </div>

      <!-- Respuesta del servidor -->
      <div v-if="response" class="response-section">
        <h3> Última Respuesta del Servidor:</h3>
        <div class="response-box" :class="responseClass">
          <pre>{{ JSON.stringify(response, null, 2) }}</pre>
        </div>
      </div>

      <!-- Loading y errores -->
      <div v-if="loading" class="loading"> Cargando...</div>
      <div v-if="error" class="error"> Error: {{ error }}</div>

      <!-- Status footer -->
      <div class="status-footer">
        <span class="badge success">Laravel OK</span>
        <span class="badge success">Vue 3 OK</span>
        <span class="badge success">API OK</span>
        <span class="time">{{ currentTime }}</span>
      </div>
    </div>
  </div>
</template>

<script src="./test.js"></script>
<style src="./test.css"></style>

