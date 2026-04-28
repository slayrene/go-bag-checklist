import axios from "axios";

const api = axios.create({
    baseURL: import.meta.env.VITE_BASE_URL,
    headers: {
        "Content-Type" : "application/json"
    }
});

api.interceptors.request.use(
    (config) => {
        if (typeof window === 'undefined') {
            return config;
        }

        const storedToken = localStorage.getItem('auth_token');
        if (storedToken) {
            config.headers = config.headers || {};
            config.headers.Authorization = `Bearer ${storedToken}`;
        }

        return config;
    },
    (error) => Promise.reject(error)
);

api.interceptors.response.use(
    (response) => {
        return response; 
    },
    (error) => {
        console.error(`[API Error]: ${error.response?.status} - ${error.message}`);
        
        return Promise.reject(error);
    }
);

export default api;
