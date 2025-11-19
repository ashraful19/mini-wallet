import '../css/app.css';
import { createApp } from 'vue';
import axios from 'axios';
import Dashboard from './components/Dashboard.vue';
import LoginForm from './components/LoginForm.vue';
import RegisterForm from './components/RegisterForm.vue';

// Configure axios for Laravel Sanctum SPA
axios.defaults.withCredentials = true;
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
axios.defaults.headers.common['Accept'] = 'application/json';

// Set CSRF token from meta tag
const token = document.head.querySelector('meta[name="csrf-token"]');
if (token) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
} else {
    console.error('CSRF token not found');
}

const app = createApp({});

app.component('dashboard-component', Dashboard);
app.component('login-form', LoginForm);
app.component('register-form', RegisterForm);

app.mount('#app');

