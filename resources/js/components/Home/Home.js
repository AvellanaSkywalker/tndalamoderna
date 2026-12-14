
import { ref, onMounted } from 'vue';
import apiClient from '@/api/client';

export default {
  name: 'Home',

  setup() {
    const productos = ref([]);
    const loading = ref(false);
    const error = ref(null);


    const cargarProductos = async () => {
      loading.value = true;
      error.value = null;

      try {
        const response = await apiClient.get('/productos');
        productos.value = response.data.data;

        console.log('Productos cargados:', response.data);
      } catch (err) {
        error.value = err.message || 'Error al cargar productos';
        console.error('Error:', err);
      } finally {
        loading.value = false;
      }
    };

    const crearProducto = async (datosProducto) => {
      loading.value = true;
      error.value = null;

      try {
        const response = await apiClient.post('/productos', datosProducto);

        await cargarProductos();

        console.log('Producto creado:', response.data);
        return response.data;
      } catch (err) {
        error.value = err.message || 'Error al crear producto';
        console.error('Error:', err);
        throw err;
      } finally {
        loading.value = false;
      }
    };

    const actualizarProducto = async (id, datosProducto) => {
      loading.value = true;
      error.value = null;

      try {
        const response = await apiClient.put(`/productos/${id}`, datosProducto);

        await cargarProductos();

        console.log('Producto actualizado:', response.data);
        return response.data;
      } catch (err) {
        error.value = err.message || 'Error al actualizar producto';
        console.error('Error:', err);
        throw err;
      } finally {
        loading.value = false;
      }
    };

    const eliminarProducto = async (id) => {
      loading.value = true;
      error.value = null;

      try {
        await apiClient.delete(`/productos/${id}`);

        productos.value = productos.value.filter(p => p.ID_Producto !== id);

        console.log('Producto eliminado:', id);
      } catch (err) {
        error.value = err.message || 'Error al eliminar producto';
        console.error('Error:', err);
        throw err;
      } finally {
        loading.value = false;
      }
    };

    onMounted(() => {
      cargarProductos();
    });

    return {
      productos,
      loading,
      error,

      cargarProductos,
      crearProducto,
      actualizarProducto,
      eliminarProducto,
    };
  }
};
