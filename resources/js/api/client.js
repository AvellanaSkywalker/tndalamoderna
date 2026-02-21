
import axios from 'axios';

/**
 * maneja autenticacion, headers y errores globalmente
 */
const apiClient = axios.create({
    baseURL: '/api',
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
    },
    timeout: 10000
});

// Request interceptor 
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

// response interceptor manejo global de errores
apiClient.interceptors.response.use(
    response => response,
    error => {
        // manejo centralizado de errores
        if (error.response) {
            switch (error.response.status) {
                case 401:
                    // no autorizado  redirigir al login
                    console.error('No autorizado');
                    break;
                case 403:
                    console.error('Acceso prohibido');
                    break;
                case 404:
                    console.error('Recurso no encontrado');
                    break;
                case 422:
                    // errores de validacion mmanejado por componente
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
