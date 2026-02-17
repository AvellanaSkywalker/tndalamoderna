// resources/js/api/client.js
import axios from 'axios';

/**
 * Cliente HTTP configurado con Axios
 * Maneja autenticación, headers y errores globalmente
 */
const apiClient = axios.create({
    baseURL: '/api',
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
    },
    timeout: 10000 // 10 segundos
});

// Request interceptor (agregar token, etc.)
apiClient.interceptors.request.use(
    config => {
        // Si tienes autenticación con token
        const token = localStorage.getItem('auth_token');
        if (token) {
            config.headers.Authorization = `Bearer ${token}`;
        }
        return config;
    },
    error => {
        return Promise.reject(error);
    }
);

// Response interceptor (manejo global de errores)
apiClient.interceptors.response.use(
    response => response,
    error => {
        // Manejo centralizado de errores
        if (error.response) {
            switch (error.response.status) {
                case 401:
                    // No autorizado - redirigir al login
                    console.error('No autorizado');
                    // window.location.href = '/login';
                    break;
                case 403:
                    console.error('Acceso prohibido');
                    break;
                case 404:
                    console.error('Recurso no encontrado');
                    break;
                case 422:
                    // Errores de validación (manejado por componente)
                    break;
                case 500:
                    console.error('Error del servidor');
                    break;
                default:
                    console.error('Error desconocido');
            }
        }
        return Promise.reject(error);
    }
);

export default apiClient;
