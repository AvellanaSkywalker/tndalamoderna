import { createApp } from 'vue';
import Home from './components/Home/Home.vue';
import '../css/app.css';

// crea la app con un componente raiz que usa Home
const app = createApp({
  components: {
    Home
  },
  template: '<Home />'
});

// monta la app en el elemento con id="app"
app.mount('#app');