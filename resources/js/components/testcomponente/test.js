export default {
  name: 'TestComponent',
  data() {
    return {
      currentTime: new Date().toLocaleString('es-ES'),
      items: [],
      response: null,
      loading: false,
      error: null,
      editMode: false,
      selectedId: 1,
      form: {
        name: '',
        description: ''
      },
      responseClass: 'success'
    }
  },
  mounted() {
    // Actualizar el tiempo cada segundo
    setInterval(() => {
      this.currentTime = new Date().toLocaleString('es-ES')
    }, 1000)
    
    // Cargar items al iniciar
    this.getAllItems()
  },
  methods: {
    // GET - Obtener todos los items
    async getAllItems() {
      this.loading = true
      this.error = null
      try {
        const response = await fetch('/api/test')
        const data = await response.json()
        this.response = data
        this.responseClass = 'success'
        
        if (data.success && data.data.items) {
          this.items = data.data.items
        }
      } catch (err) {
        this.error = err.message
        this.responseClass = 'error'
      } finally {
        this.loading = false
      }
    },

    // GET - Obtener un item específico
    async getOneItem() {
      this.loading = true
      this.error = null
      try {
        const response = await fetch(`/api/test/${this.selectedId}`)
        const data = await response.json()
        this.response = data
        this.responseClass = 'success'
        
        if (data.success && data.data) {
          // Agregar o actualizar en la lista
          const index = this.items.findIndex(item => item.id == this.selectedId)
          if (index !== -1) {
            this.items[index] = data.data
          } else {
            this.items.push(data.data)
          }
        }
        // Incrementar ID para la siguiente consulta
        this.selectedId++
      } catch (err) {
        this.error = err.message
        this.responseClass = 'error'
      } finally {
        this.loading = false
      }
    },

    // POST - Crear nuevo item
    async createItem() {
      if (!this.form.name) {
        this.error = 'El nombre es requerido'
        return
      }

      this.loading = true
      this.error = null
      try {
        const response = await fetch('/api/test', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
          },
          body: JSON.stringify(this.form)
        })
        const data = await response.json()
        this.response = data
        this.responseClass = 'success'
        
        if (data.success && data.data) {
          // Agregar el nuevo item a la lista
          this.items.push({
            id: data.data.id,
            name: this.form.name,
            description: this.form.description,
            status: 'active'
          })
          // Limpiar formulario
          this.form = { name: '', description: '' }
        }
      } catch (err) {
        this.error = err.message
        this.responseClass = 'error'
      } finally {
        this.loading = false
      }
    },

    // PUT - Actualizar item existente
    async updateItem() {
      if (!this.form.name || !this.form.id) {
        this.error = 'Datos incompletos para actualizar'
        return
      }

      this.loading = true
      this.error = null
      try {
        const response = await fetch(`/api/test/${this.form.id}`, {
          method: 'PUT',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
          },
          body: JSON.stringify({
            name: this.form.name,
            description: this.form.description
          })
        })
        const data = await response.json()
        this.response = data
        this.responseClass = 'success'
        
        if (data.success) {
          // Actualizar en la lista
          const index = this.items.findIndex(item => item.id === this.form.id)
          if (index !== -1) {
            this.items[index] = {
              ...this.items[index],
              name: this.form.name,
              description: this.form.description
            }
          }
          this.cancelEdit()
        }
      } catch (err) {
        this.error = err.message
        this.responseClass = 'error'
      } finally {
        this.loading = false
      }
    },

    // DELETE - Eliminar item
    async deleteItem(id) {
      if (!confirm(`¿Seguro que quieres eliminar el recurso ${id}?`)) {
        return
      }

      this.loading = true
      this.error = null
      try {
        const response = await fetch(`/api/test/${id}`, {
          method: 'DELETE',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
          }
        })
        const data = await response.json()
        this.response = data
        this.responseClass = 'success'
        
        if (data.success) {
          // Eliminar de la lista
          this.items = this.items.filter(item => item.id !== id)
        }
      } catch (err) {
        this.error = err.message
        this.responseClass = 'error'
      } finally {
        this.loading = false
      }
    },

    // Seleccionar item para editar
    selectForEdit(item) {
      this.editMode = true
      this.form = {
        id: item.id,
        name: item.name,
        description: item.description || item.status || ''
      }
    },

    // Cancelar edición
    cancelEdit() {
      this.editMode = false
      this.form = { name: '', description: '' }
    }
  }
}
