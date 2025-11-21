import { defineStore } from "pinia";
import api from '../axios';

export const useAuthStore = defineStore("auth", {
    state: () => ({
        'token': null,
        'user': null,
    }),

    persist: true,

    actions:{
        setToken(token){
            this.token = token
        },

        async fetchUser() {
            if(!this.token) return;

            try{
                const res = await api.get("/user");
                this.user = res.data;
            }catch(e){
                this.logout();
            }
        },

        logout() {
            this.token = null;
            this.user = null;
            localStorage.removeItem("token");
        }
    }
})
