import "./bootstrap";
import "../css/app.css";

import { createApp } from "vue";
import { createPinia } from "pinia";
import App from "./components/App.vue";
import { router } from "./router";

createApp(App).use(createPinia()).use(router).mount("#app");
