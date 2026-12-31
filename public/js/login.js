import { createApp, ref, computed } from 'vue';
import Swal from 'sweetalert2';

const app = createApp({
    setup() {
        const emailAddress = ref('');
        const password = ref('');
        const isLoading = ref(false);

        const isSubmitDisabled = computed(() => {
            return !emailAddress.value || !password.value || isLoading.value;
        });

        const login = async function() {
            isLoading.value = true;
            const response = await fetch('/login', {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    emailAddress: emailAddress.value,
                    password: password.value,
                }),
            });
            const json = await response.json();
            isLoading.value = false;

            if (json.error) {
                const error = json.error;

                Swal.fire({
                    icon: 'error',
                    text: error.message,
                });
                return;
            }

            if (json.data) {
                window.location.assign('/');
            }
        }

        return {
            emailAddress,
            password,
            isSubmitDisabled,
            login,
        };
    },
});

app.mount('#app');
