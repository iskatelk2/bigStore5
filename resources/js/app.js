import "./bootstrap";
import "bootstrap/dist/css/bootstrap.min.css";
import "bootstrap";
import { createRouter, createWebHistory } from "vue-router";
import { createApp } from "vue";
import App from "./views/App.vue";
import Some from "./views/Some.vue";
import Home from "./views/Home.vue";
import Login from "./views/Login.vue";
import Register from "./views/Register.vue";
import SingleProduct from "./views/SingleProduct.vue";
import Checkout from "./views/Checkout.vue";
import Confirmation from "./views/Confirmation.vue";
import UserBoard from "./views/UserBoard.vue";
import Admin from "./views/Admin.vue";
const router = createRouter({
    history: createWebHistory(),

    routes: [
        {
            path: "/",
            name: "home",
            component: Home,
        },
        {
            path: "/login",
            name: "login",
            component: Login,
        },
        {
            path: "/register",
            name: "register",
            component: Register,
        },
        {
            path: "/products/:id",
            name: "single-products",
            component: SingleProduct,
        },
        // {
        //     path: "/checkout",
        //     name: "checkout",
        //     component: () => import("./views/SingleProduct.vue"),
        //     props: true,
        // },
        {
            path: "/confirmation",
            name: "confirmation",
            component: Confirmation,
        },
        {
            path: "/checkout/:pid",
            name: "checkout",
            component: Checkout,
            // props: true,
            // props: (route) => ({ pid: route.query.pid }),
            props: true,
        },
        {
            path: "/dashboard",
            name: "userboard",
            component: UserBoard,
            meta: {
                requiresAuth: true,
                is_user: true,
            },
        },
        {
            path: "/admin/:page",
            name: "admin-pages",
            component: Admin,
            meta: {
                requiresAuth: true,
                is_admin: true,
            },
        },
        {
            path: "/admin",
            name: "admin",
            component: Admin,
            meta: {
                requiresAuth: true,
                is_admin: true,
            },
        },
    ],
});

router.beforeEach((to, from, next) => {
    if (to.matched.some((record) => record.meta.requiresAuth)) {
        if (localStorage.getItem("bigStore.jwt") == null) {
            next({
                path: "/login",
                params: { nextUrl: to.fullPath },
            });
        } else {
            let user = JSON.parse(localStorage.getItem("bigStore.user"));
            if (to.matched.some((record) => record.meta.is_admin)) {
                if (user.is_admin == 1) {
                    next();
                } else {
                    next({ name: "userboard" });
                }
            } else if (to.matched.some((record) => record.meta.is_user)) {
                if (user.is_admin == 0) {
                    next();
                } else {
                    next({ name: "admin" });
                }
            }
            next();
        }
    } else {
        next();
    }
});

// Инициализация Vue и подключение маршрутизации
const app = createApp(App);
app.use(router);
app.mount("#app");

createApp(App).use(router).mount("#app");
