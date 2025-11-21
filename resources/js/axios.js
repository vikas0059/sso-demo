import axios from "axios";
import { useAuthStore } from "./store/auth";

const api = axios.create({
    baseURL: "http://localhost:8000/api",
});

api.interceptors.request.use((config) => {
    // const token = localStorage.getItem("token");
    const auth = useAuthStore();

    if (auth.token) {
        config.headers.Authorization = `Bearer ${auth.token}`;
    }

    return config;
});

export default api;
