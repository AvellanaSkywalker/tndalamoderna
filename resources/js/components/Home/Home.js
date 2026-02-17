/**
 * COMPONENTE HOME - EJEMPLO SIMPLE
 * =================================
 * 
 * Este componente muestra cómo hacer llamadas API directamente
 * desde el componente, sin usar composables.
 * 
 * ESTRUCTURA:
 * 1. Imports (Vue + API client)
 * 2. Estado reactivo (ref)
 * 3. Métodos (funciones que hacen llamadas API)
 * 4. Lifecycle (onMounted para cargar datos al iniciar)
 * 5. Return (exponer variables y métodos al template)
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
    // MÉTODOS
    // ========================================
    
    /**
     * Cargar productos desde la API
     * GET /api/productos
     */
    const cargarProductos = async () => {
      loading.value = true;
      error.value = null;
      
      try {
        // Llamada directa a la API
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
     * Ejemplo: Crear un producto
     * POST /api/productos
     */
    const crearProducto = async (datosProducto) => {
      loading.value = true;
      error.value = null;
      
      try {
        const response = await apiClient.post('/productos', datosProducto);
        
        // Agregar el nuevo producto a la lista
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
     * Ejemplo: Actualizar un producto
     * PUT /api/productos/{id}
     */
    const actualizarProducto = async (id, datosProducto) => {
      loading.value = true;
      error.value = null;
      
      try {
        const response = await apiClient.put(`/productos/${id}`, datosProducto);
        
        // Actualizar en la lista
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
     * Ejemplo: Eliminar un producto
     * DELETE /api/productos/{id}
     */
    const eliminarProducto = async (id) => {
      loading.value = true;
      error.value = null;
      
      try {
        await apiClient.delete(`/productos/${id}`);
        
        // Remover de la lista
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
    // LIFECYCLE
    // ========================================
    onMounted(() => {
      // Cargar productos cuando el componente se monta
      cargarProductos();
    });
    
    // ========================================
    // RETURN - Exponer al template
    // ========================================
    return {
      // Estado
      productos,
      loading,
      error,
      
      // Métodos
      cargarProductos,
      crearProducto,
      actualizarProducto,
      eliminarProducto,
    };
  }
};
