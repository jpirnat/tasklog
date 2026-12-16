const { createApp } = Vue;

import AddTaskModal from './components/tasks/add-task-modal.js';

const app = createApp({
    components: {
        AddTaskModal,
    },
    data() {
        return {
            isFirstLoadComplete: false,

            tasks: [],

            sortColumn: 'dateAddedValue',
            sortDirection: 'desc',
        };
    },
    async created() {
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
    methods: {
        showAddTaskModal() {
            this.$refs.addTaskModal.showModal();
        },

        sortBy(column, defaultDirection, sortValueCallback) {
            if (this.sortColumn !== column) {
                // If we're not already sorted by this column, sort in its default direction.
                this.sortColumn = column;
                this.sortDirection = defaultDirection;
            } else {
                // If we're already sorted by this column, reverse the direction.
                this.sortDirection = this.sortDirection === 'asc' ? 'desc' : 'asc';
            }

            const modifier = this.sortDirection === 'asc' ? 1 : -1;

            // Do the sort.
            this.tasks.sort((a, b) => {
                const aValue = sortValueCallback(a);
                const bValue = sortValueCallback(b);

                if (aValue < bValue) { return -1 * modifier; }
                if (aValue > bValue) { return +1 * modifier; }
                return 0;
            });
        },
    },
});

app.mount('#app');
