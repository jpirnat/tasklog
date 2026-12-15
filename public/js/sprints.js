const { createApp } = Vue;

const app = createApp({
    data() {
        return {
            isFirstLoadComplete: false,

            sprints: [],
        };
    },
    async created() {
        const url = new URL(window.location);

        const response = await fetch('/data/sprints', {
            credentials: 'same-origin',
        })
        .then(response => response.json());

        this.isFirstLoadComplete = true;

        if (!response.data) {
            return;
        }

        const data = response.data;

        this.sprints = data.sprints;
    },
});

app.mount('#app');
