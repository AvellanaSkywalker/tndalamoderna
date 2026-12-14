<template>
  <div class="home">
    <h1>Bienvenido a Tienda La Moderna</h1>

    <div v-if="loading" class="loading">
      Cargando productos...
    </div>

    <div v-if="error" class="error">
      {{ error }} <button @click="cargarProductos">Reintentar</button>
    </div>

    <div v-if="!loading && !error" class="content">
      <h2>Productos ({{ productos.length }})</h2>

      <div class="productos-grid">
        <div
          v-for="producto in productos"
          :key="producto.ID_Producto"
          class="producto-card"
        >
          <h3>{{ producto.Nombre_Producto }}</h3>
          <p>{{ producto.Descripcion_Producto }}</p>
          <div class="producto-info">
            <span class="precio">${{ producto.Precio_Venta }}</span>
            <span class="stock">Stock: {{ producto.Cantidad }}</span>
          </div>
        </div>
      </div>

      <button @click="cargarProductos" class="btn-reload">
        Recargar Productos
      </button>
    </div>
  </div>
</template>

<script src="./Home.js"></script>
<style src="./Home.css" scoped></style>
