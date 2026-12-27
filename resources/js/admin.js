import "./bootstrap";
import "../css/app.css";

import { createApp } from "vue";
import AdminApp from "./Admin/AdminApp.vue";

const el = document.getElementById("admin-app");

if (el) {
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    if (csrfMeta && window.axios) {
        window.axios.defaults.headers.common["X-CSRF-TOKEN"] = csrfMeta.content;
    }

    const app = createApp(AdminApp, {
        initialUser: {
            name: el.dataset.userName || "Admin",
            email: el.dataset.userEmail || "",
        },
        logoutUrl: el.dataset.logoutUrl || "/logout",
        homeUrl: el.dataset.homeUrl || "/",
    });

    app.mount(el);
}
