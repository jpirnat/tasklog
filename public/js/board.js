import { createApp, ref } from 'vue';

const app = createApp({
    setup() {
        const isFirstLoadComplete = ref(false);

        const projects = ref([]);

        const loadData = async function() {
            const response = await fetch('/data/board', {
                credentials: 'same-origin',
            });
            const json = await response.json();

            if (!json.data) {
                return;
            }

            const data = json.data;

            isFirstLoadComplete.value = true;

            projects.value = data.projects;
        };
        loadData();

        return {
            isFirstLoadComplete,
            projects,
        };
    },
});

app.mount('#app');
