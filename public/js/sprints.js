const { createApp } = Vue;

import AddSprintModal from './components/add-sprint-modal.js';

const app = createApp({
    components: {
        AddSprintModal,
    },
    data() {
        return {
            isFirstLoadComplete: false,

            sprints: [],
            defaultBegin: '',
            defaultEnd: '',

            sortColumn: 'id',
            sortDirection: 'desc',
        };
    },
    async created() {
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
        this.defaultBegin = data.defaultBegin;
        this.defaultEnd = data.defaultEnd;
    },
    methods: {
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
            this.sprints.sort((a, b) => {
                const aValue = sortValueCallback(a);
                const bValue = sortValueCallback(b);

                if (aValue < bValue) { return -1 * modifier; }
                if (aValue > bValue) { return +1 * modifier; }
                return 0;
            });
        },

        showAddSprintModal() {
            this.$refs.addSprintModal.showModal(
                this.defaultBegin,
                this.defaultEnd,
            );
        },
    },
});

app.mount('#app');
