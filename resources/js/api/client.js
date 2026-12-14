import axios from 'axios';

const apiClient = axios.create({
    baseURL: '/api',
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
    },
    timeout: 10000
});

apiClient.interceptors.request.use(
    config => {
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

apiClient.interceptors.response.use(
    response => response,
    error => {
        if (error.response) {
            switch (error.response.status) {
                case 401:
                    console.error('No autorizado');
                    break;
                case 403:
                    console.error('Acceso prohibido');
                    break;
                case 404:
                    console.error('Recurso no encontrado');
                    break;
                case 422:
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
