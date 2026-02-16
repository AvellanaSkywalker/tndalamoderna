import { createApp } from 'vue';
import ProveedorManager from './components/ProveedorManager.vue';
import TestComponent from './components/testcomponente/TestComponent.vue';
import '../css/app.css';

const app = createApp({});

// Registrar componentes globales
app.component('proveedor-manager', ProveedorManager);
app.component('test-component', TestComponent);

// Montar la app en el elemento con id="app"
app.mount('#app');