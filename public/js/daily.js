const { createApp } = Vue;

import AddEntryModal from './components/daily/add-entry-modal.js';
import EditDateModal from './components/daily/edit-date-modal.js';
import EditProjectModal from './components/daily/edit-project-modal.js';
import EditCategoryModal from './components/daily/edit-category-modal.js';
import EditDescriptionModal from './components/daily/edit-description-modal.js';

const app = createApp({
    components: {
        AddEntryModal,
        EditDateModal,
        EditProjectModal,
        EditCategoryModal,
        EditDescriptionModal,
    },
    data() {
        return {
            isFirstLoadComplete: false,

            entries: [],

            filterProject: '',
            filterCategory: '',
            filterDescription: '',
            sortColumn: 'dateValue',
            sortDirection: 'desc',
        };
    },
    computed: {
        filteredEntries() {
            let filteredEntries = this.entries;

            const filterProject = this.filterProject.toLowerCase();
            if (filterProject) {
                filteredEntries = filteredEntries.filter(e => {
                    const project = e.project.toLowerCase();
                    return project.includes(filterProject);
                });
            }

            const filterCategory = this.filterCategory.toLowerCase();
            if (filterCategory) {
                filteredEntries = filteredEntries.filter(e => {
                    const category = e.category.toLowerCase();
                    return category.includes(filterCategory);
                });
            }

            const filterDescription = this.filterDescription.toLowerCase();
            if (filterDescription) {
                filteredEntries = filteredEntries.filter(e => {
                    const description = e.description.toLowerCase();
                    return description.includes(filterDescription);
                });
            }

            return filteredEntries;
        }
    },
    created() {
        this.loadData();
    },
    methods: {
        async loadData() {
            const response = await fetch('/data/daily', {
                credentials: 'same-origin',
            })
            .then(response => response.json());

            this.isFirstLoadComplete = true;

            if (!response.data) {
                return;
            }

            const data = response.data;

            this.entries = data.entries;
        },

        showAddEntryModal() {
            this.$refs.addEntryModal.showModal();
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
            this.entries.sort((a, b) => {
                const aValue = sortValueCallback(a);
                const bValue = sortValueCallback(b);

                if (aValue < bValue) { return -1 * modifier; }
                if (aValue > bValue) { return +1 * modifier; }
                return 0;
            });
        },

        showEditDateModal(entry) {
            this.$refs.editDateModal.showModal({
                id: entry.id,
                date: entry.dateValue,
            });
        },

        showEditProjectModal(entry) {
            this.$refs.editProjectModal.showModal({
                id: entry.id,
                project: entry.project,
            });
        },

        showEditCategoryModal(entry) {
            this.$refs.editCategoryModal.showModal({
                id: entry.id,
                category: entry.category,
            });
        },

        showEditDescriptionModal(entry) {
            this.$refs.editDescriptionModal.showModal({
                id: entry.id,
                description: entry.description,
            });
        },
    },
});

app.mount('#app');
