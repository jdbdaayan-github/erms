import axios from 'axios';

const api = axios.create({
  // Palitan ang URL base sa config ng Laravel mo
  baseURL: import.meta.env.VITE_API_BASE_URL || 'http://127.0.0.1:8000',
  headers: {
    'X-Requested-With': 'XMLHttpRequest',
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  },
});

// --- Request Interceptor ---
// Bago lumabas ang request, kukunin nito ang token sa localStorage
api.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem('auth_token');
    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
  },
  (error) => {
    return Promise.reject(error);
  }
);

// --- Response Interceptor ---
api.interceptors.response.use(
  (response) => response,
  (error) => {
    // I-check kung 401 ang error AT siguraduhing HINDI ito galing sa login request
    const isLoginRequest = error.config.url.includes('/login');

    if (error.response && error.response.status === 401 && !isLoginRequest) {
      localStorage.removeItem('auth_token');
      // Dito lang tayo magre-redirect kung expired na ang session habang nasa loob na ng app
      window.location.href = '/login';
    }
    
    // I-reject pa rin ang error para mahuli ito ng 'catch' block sa Login.vue
    return Promise.reject(error);
  }
);

export default api;