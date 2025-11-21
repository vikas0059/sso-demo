import './bootstrap';
import { createApp } from 'vue';
import { createPinia } from 'pinia';
import piniaPluginPersistedState from "pinia-plugin-persistedstate";
import App from './App.vue';
import router from './router';
import { useAuthStore } from './store/auth';

    const pinia = createPinia();
    pinia.use(piniaPluginPersistedState);

    window.pinia = pinia;
window.useAuthStore = useAuthStore;

createApp(App).use(router).use(pinia).mount('#app');