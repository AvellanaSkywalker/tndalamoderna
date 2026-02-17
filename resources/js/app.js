import { createApp } from 'vue';
import Home from './components/Home/Home.vue';
import '../css/app.css';

// Crear la app con un componente raíz que usa Home
const app = createApp({
  components: {
    Home
  },
  template: '<Home />'
});

// Montar la app en el elemento con id="app"
app.mount('#app');