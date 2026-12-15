const { createApp } = Vue;

const app = createApp({
    data() {
        return {
            isFirstLoadComplete: false,

            tasks: [],
        };
    },
    async created() {
        const url = new URL(window.location);

        const response = await fetch('/data/tasks', {
            credentials: 'same-origin',
        })
        .then(response => response.json());

        this.isFirstLoadComplete = true;

        if (!response.data) {
            return;
        }

        const data = response.data;

        this.tasks = data.tasks;
    },
});

app.mount('#app');
