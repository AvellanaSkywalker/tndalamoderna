<template>
  <div class="proveedor-manager">
    <h2>Proveedores</h2>

    <!-- Formulario crear/editar -->
    <div class="form">
      <h3>{{ editing ? 'Editar proveedor' : 'Nuevo proveedor' }}</h3>
      <form @submit.prevent="submit">
        <input v-model="form.Nombre_Proveedor" placeholder="Nombre" required maxlength="50" />
        <input v-model="form.Descripcion_Proveedor" placeholder="Descripción" maxlength="200" />
        <input v-model="form.Telefono_Proveedor" placeholder="Teléfono" maxlength="20" />
        <input v-model="form.Calle" placeholder="Calle" maxlength="50" />
        <input v-model="form.Numero_Calle" placeholder="Número" maxlength="10" />
        <input v-model="form.Codigo_Postal" placeholder="Código postal" maxlength="10" />
        <input v-model="form.Ciudad_Delegacion" placeholder="Ciudad / Delegación" maxlength="40" />
        <label>
          <input type="checkbox" v-model="form.Proveedor_Activo" />
          Activo
        </label>

        <div class="actions">
          <button type="submit">{{ editing ? 'Actualizar' : 'Crear' }}</button>
          <button type="button" @click="resetForm" v-if="editing">Cancelar</button>
        </div>
      </form>
    </div>

    <!-- Lista de proveedores -->
    <div class="list">
      <h3>Lista</h3>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Teléfono</th>
            <th>Ciudad</th>
            <th>Activo</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="p in proveedores" :key="p.ID_Proveedor">
            <td>{{ p.ID_Proveedor }}</td>
            <td>{{ p.Nombre_Proveedor }}</td>
            <td>{{ p.Telefono_Proveedor }}</td>
            <td>{{ p.Ciudad_Delegacion }}</td>
            <td>{{ p.Proveedor_Activo ? 'Sí' : 'No' }}</td>
            <td>
              <button @click="editProveedor(p)">Editar</button>
              <button @click="deleteProveedor(p.ID_Proveedor)">Eliminar</button>
            </td>
          </tr>
        </tbody>
      </table>

      <div v-if="loading" class="loading">Cargando...</div>
      <div v-if="error" class="error">{{ error }}</div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';
import { ref, onMounted } from 'vue';

export default {
  name: 'ProveedorManager',
  setup() {
    const proveedores = ref([]);
    const loading = ref(false);
    const error = ref(null);
    const editing = ref(false);
    const form = ref({
      ID_Proveedor: null,
      Nombre_Proveedor: '',
      Descripcion_Proveedor: '',
      Telefono_Proveedor: '',
      Calle: '',
      Numero_Calle: '',
      Codigo_Postal: '',
      Ciudad_Delegacion: '',
      Proveedor_Activo: true
    });

    const fetchProveedores = async () => {
      loading.value = true;
      error.value = null;
      try {
        const res = await axios.get('/api/proveedores');
        proveedores.value = res.data;
      } catch (e) {
        error.value = 'No se pudieron cargar los proveedores.';
      } finally {
        loading.value = false;
      }
    };

    const submit = async () => {
      error.value = null;
      try {
        if (editing.value) {
          await axios.put(`/api/proveedores/${form.value.ID_Proveedor}`, form.value);
        } else {
          await axios.post('/api/proveedores', form.value);
        }
        await fetchProveedores();
        resetForm();
      } catch (e) {
        error.value = 'Error al guardar el proveedor.';
      }
    };

    const editProveedor = (p) => {
      editing.value = true;
      form.value = { ...p }; // clona el objeto
    };

    const resetForm = () => {
      editing.value = false;
      form.value = {
        ID_Proveedor: null,
        Nombre_Proveedor: '',
        Descripcion_Proveedor: '',
        Telefono_Proveedor: '',
        Calle: '',
        Numero_Calle: '',
        Codigo_Postal: '',
        Ciudad_Delegacion: '',
        Proveedor_Activo: true
      };
    };

    const deleteProveedor = async (id) => {
      if (!confirm('¿Eliminar proveedor?')) return;
      try {
        await axios.delete(`/api/proveedores/${id}`);
        await fetchProveedores();
      } catch (e) {
        error.value = 'Error al eliminar el proveedor.';
      }
    };

    onMounted(() => {
      // Ajusta axios para enviar CSRF token si usas web routes con middleware web
      const token = document.querySelector('meta[name="csrf-token"]');
      if (token) axios.defaults.headers.common['X-CSRF-TOKEN'] = token.getAttribute('content');

      fetchProveedores();
    });

    return {
      proveedores,
      loading,
      error,
      form,
      editing,
      fetchProveedores,
      submit,
      editProveedor,
      resetForm,
      deleteProveedor
    };
  }
};
</script>

<style scoped>
.proveedor-manager { max-width: 900px; margin: 0 auto; font-family: Arial, sans-serif; }
.form { background:#f9f9f9; padding:12px; margin-bottom:16px; border-radius:6px; }
.form input { display:block; margin:6px 0; padding:8px; width:100%; box-sizing:border-box; }
.actions { margin-top:8px; }
.actions button { margin-right:8px; padding:8px 12px; }
.list table { width:100%; border-collapse:collapse; }
.list th, .list td { border:1px solid #ddd; padding:8px; text-align:left; }
.loading { margin-top:8px; color:#666; }
.error { margin-top:8px; color:#b00020; }
</style>