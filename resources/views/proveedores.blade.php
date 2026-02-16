<!doctype html>
<html>
<head>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Proveedores</title>
  @vite('resources/js/app.js') <!-- o mix según tu setup -->
</head>
<body>
  <div id="app">
    <proveedor-manager></proveedor-manager>
  </div>

  <script type="module">
    import { createApp } from 'vue';
    import ProveedorManager from '/resources/js/components/ProveedorManager.vue';

    const app = createApp({});
    app.component('proveedor-manager', ProveedorManager);
    app.mount('#app');
  </script>
</body>
</html>