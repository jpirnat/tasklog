const { createApp, ref, computed, useTemplateRef } = Vue;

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
    setup() {
        const isFirstLoadComplete = ref(false);
        const entries = ref([]);
        const loadData = async function () {
            const response = await fetch('/data/daily', {
                credentials: 'same-origin',
            })
            .then(response => response.json());

            isFirstLoadComplete.value = true;

            if (!response.data) {
                return;
            }

            const data = response.data;

            entries.value = data.entries;
        };
        loadData();

        const filterProject = ref('');
        const filterCategory = ref('');
        const filterDescription = ref('');
        const filteredEntries = computed(() => {
            let filteredEntries = entries.value;

            const filterProjectValue = filterProject.value.toLowerCase();
            if (filterProjectValue) {
                filteredEntries = filteredEntries.filter(e => {
                    const project = e.project.toLowerCase();
                    return project.includes(filterProjectValue);
                });
            }

            const filterCategoryValue = filterCategory.value.toLowerCase();
            if (filterCategoryValue) {
                filteredEntries = filteredEntries.filter(e => {
                    const category = e.category.toLowerCase();
                    return category.includes(filterCategoryValue);
                });
            }

            const filterDescriptionValue = filterDescription.value.toLowerCase();
            if (filterDescriptionValue) {
                filteredEntries = filteredEntries.filter(e => {
                    const description = e.description.toLowerCase();
                    return description.includes(filterDescriptionValue);
                });
            }

            return filteredEntries;
        });

        const sortColumn = ref('dateValue');
        const sortDirection = ref('desc');
        const sortBy = function(column, defaultDirection, sortValueCallback) {
            if (sortColumn.value !== column) {
                // If we're not already sorted by this column, sort in its default direction.
                sortColumn.value = column;
                sortDirection.value = defaultDirection;
            } else {
                // If we're already sorted by this column, reverse the direction.
                sortDirection.value = sortDirection.value === 'asc' ? 'desc' : 'asc';
            }

            const modifier = sortDirection.value === 'asc' ? 1 : -1;

            // Do the sort.
            entries.value.sort((a, b) => {
                const aValue = sortValueCallback(a);
                const bValue = sortValueCallback(b);

                if (aValue < bValue) { return -1 * modifier; }
                if (aValue > bValue) { return +1 * modifier; }
                return 0;
            });
        };

        const addEntryModal = useTemplateRef('add-entry-modal');
        const showAddEntryModal = function() {
            addEntryModal.value.showModal();
        };

        const editDateModal = useTemplateRef('edit-date-modal');
        const showEditDateModal = function(entry) {
            editDateModal.value.showModal({
                id: entry.id,
                date: entry.dateValue,
            });
        };

        const editProjectModal = useTemplateRef('edit-project-modal');
        const showEditProjectModal = function(entry) {
            editProjectModal.value.showModal({
                id: entry.id,
                project: entry.project,
            });
        };

        const editCategoryModal = useTemplateRef('edit-category-modal');
        const showEditCategoryModal = function(entry) {
            editCategoryModal.value.showModal({
                id: entry.id,
                category: entry.category,
            });
        };

        const editDescriptionModal = useTemplateRef('edit-description-modal');
        const showEditDescriptionModal = function(entry) {
            editDescriptionModal.value.showModal({
                id: entry.id,
                description: entry.description,
            });
        };

        return {
            isFirstLoadComplete,
            showAddEntryModal,
            filterProject,
            filterCategory,
            filterDescription,
            sortBy,
            sortColumn,
            sortDirection,
            filteredEntries,
            showEditDateModal,
            showEditProjectModal,
            showEditCategoryModal,
            showEditDescriptionModal,
            loadData,
        };
    },
});

app.mount('#app');
