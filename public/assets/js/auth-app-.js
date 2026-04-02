const { createApp, ref, reactive } = Vue;

createApp({
  setup() {
    const API = 'http://localhost:8000/api';
    const view = ref('login');
    const loading = ref(false);
    const error = ref('');
    const success = ref('');
    const user = ref(null);
    const token = ref(localStorage.getItem('jwt_token') || '');

    const form = reactive({
      name: '',
      email: '',
      password: '',
      password_confirmation: ''
    });

    const clearMessages = () => { error.value = ''; success.value = ''; };

    const switchView = (v) => {
      view.value = v;
      clearMessages();
      Object.assign(form, { name: '', email: '', password: '', password_confirmation: '' });
    };

    const formatDate = (d) => d ? new Date(d).toLocaleDateString('fr-FR', { day: '2-digit', month: 'long', year: 'numeric' }) : 'N/A';

    if (token.value) fetchUser();

    async function fetchUser() {
      try {
        const res = await fetch(`${API}/user`, {
          headers: { Authorization: `Bearer ${token.value}` }
        });
        if (res.ok) {
          user.value = await res.json();
        } else {
          token.value = '';
          localStorage.removeItem('jwt_token');
        }
      } catch (e) {
        token.value = '';
        localStorage.removeItem('jwt_token');
      }
    }

    async function submit() {
      clearMessages();
      loading.value = true;
      const endpoint = view.value === 'login' ? 'login' : 'register';
      const body = view.value === 'login'
        ? { email: form.email, password: form.password }
        : { name: form.name, email: form.email, password: form.password, password_confirmation: form.password_confirmation };

      try {
        const res = await fetch(`${API}/${endpoint}`, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
          body: JSON.stringify(body)
        });
        const data = await res.json();
        if (!res.ok) {
          if (data.errors) {
            error.value = Object.values(data.errors).flat().join(' ');
          } else {
            error.value = data.error || 'Une erreur est survenue';
          }
        } else {
          token.value = data.token;
          localStorage.setItem('jwt_token', data.token);
          user.value = data.user;
          success.value = data.message || 'Succès !';
        }
      } catch (e) {
        error.value = 'Impossible de joindre le serveur. Vérifiez que Laravel tourne sur le port 8000.';
      } finally {
        loading.value = false;
      }
    }

    function loginGoogle() {
      window.location.href = `${API}/auth/google/redirect`;
    }

    async function logout() {
      clearMessages();
      loading.value = true;
      try {
        await fetch(`${API}/logout`, {
          method: 'POST',
          headers: { Authorization: `Bearer ${token.value}`, Accept: 'application/json' }
        });
      } catch (e) {}
      token.value = '';
      user.value = null;
      localStorage.removeItem('jwt_token');
      success.value = 'Déconnecté avec succès !';
      loading.value = false;
    }

    // Handle Google OAuth callback token in URL
    const params = new URLSearchParams(window.location.search);
    if (params.get('token')) {
      token.value = params.get('token');
      localStorage.setItem('jwt_token', token.value);
      fetchUser();
      window.history.replaceState({}, '', window.location.pathname);
    }

    return { view, loading, error, success, user, token, form, switchView, submit, loginGoogle, logout, formatDate };
  }
}).mount('#app');