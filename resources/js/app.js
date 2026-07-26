import "./bootstrap";
import '../css/app.css'
import { createApp } from "vue";
import VueGoogleMaps from '@fawmi/vue-google-maps';

import App from "./App.vue";

const app = createApp(App);
app.use(VueGoogleMaps, {
    load: {
        key: import.meta.env.VITE_GOOGLE_MAPS_API_KEY,
    },
}).mount('#app')
