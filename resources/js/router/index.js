import { createRouter, createWebHistory } from "vue-router";

import Login from "../views/Login.vue";
import Products from "../views/Products.vue";

const routes = [

    { path: "/login", name: "login", component: Login },

    {path: "/products", name: "Products", component: Products, meta: {requireAuth: true}}
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

router.beforeEach((to, from, next) => {
    const token = localStorage.getItem("token");

    if (to.meta.requiresAuth && !token) {
        return next("/login");
    }
    next();
});


export default router;
