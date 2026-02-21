/**

 * ESTRUCTURA:
 * 3. metodos funciones que hacen llamadas API
 * 4. lifecycle onMounted para cargar datos al iniciar
 * 5. return expone variables y métodos al template
 */

import { ref, onMounted } from 'vue';
import apiClient from '@/api/client';

export default {
  name: 'Home',
  
  setup() {
    // ========================================
    // ESTADO REACTIVO
    // ========================================
    const productos = ref([]);
    const loading = ref(false);
    const error = ref(null);
    
    // ========================================
    // METODOS
    // ========================================
    
    /**
     * carga productos desde la API
     * GET /api/productos
     */
    const cargarProductos = async () => {
      loading.value = true;
      error.value = null;
      
      try {
        // llamada directa a la API
        const response = await apiClient.get('/productos');
        productos.value = response.data;
        
        console.log('Productos cargados:', response.data);
      } catch (err) {
        error.value = err.message || 'Error al cargar productos';
        console.error('Error:', err);
      } finally {
        loading.value = false;
      }
    };
    
    /**
     * crear un producto
     * POST /api/productos
     */
    const crearProducto = async (datosProducto) => {
      loading.value = true;
      error.value = null;
      
      try {
        const response = await apiClient.post('/productos', datosProducto);
        
        // agrega el nuevo producto a la lista
        productos.value.push(response.data);
        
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
    
    /**
     *actualiza un producto
     * PUT /api/productos/{id}
     */
    const actualizarProducto = async (id, datosProducto) => {
      loading.value = true;
      error.value = null;
      
      try {
        const response = await apiClient.put(`/productos/${id}`, datosProducto);
        
        // actualiza en la lista
        const index = productos.value.findIndex(p => p.id === id);
        if (index !== -1) {
          productos.value[index] = response.data;
        }
        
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
    
    /**
     * elimina un producto
     * DELETE /api/productos/{id}
     */
    const eliminarProducto = async (id) => {
      loading.value = true;
      error.value = null;
      
      try {
        await apiClient.delete(`/productos/${id}`);
        
        // removue de la lista
        productos.value = productos.value.filter(p => p.id !== id);
        
        console.log('Producto eliminado:', id);
      } catch (err) {
        error.value = err.message || 'Error al eliminar producto';
        console.error('Error:', err);
        throw err;
      } finally {
        loading.value = false;
      }
    };
    
    // ========================================
    // lifecycle
    // ========================================
    onMounted(() => {
      // carga productos cuando el componente se monta
      cargarProductos();
    });
    
    // ========================================
    // expone el template
    // ========================================
    return {
      // Estado
      productos,
      loading,
      error,
      
      // metodos
      cargarProductos,
      crearProducto,
      actualizarProducto,
      eliminarProducto,
    };
  }
};
