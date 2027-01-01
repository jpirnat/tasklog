import { createApp, ref, computed, useTemplateRef } from 'vue';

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
            });
            const json = await response.json();

            if (!json.data) {
                return;
            }

            const data = json.data;

            isFirstLoadComplete.value = true;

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

        const columnCallbackDateValue = e => e.dateValue;
        const columnCallbackProject = e => e.project;
        const columnCallbackCategory = e => e.category;

        const sortColumn = ref('dateValue');
        const sortDirection = ref('desc');
        const sortCallback = ref(columnCallbackDateValue);

        const sortBy = function(columnName, defaultDirection, columnCallback) {
            if (sortColumn.value !== columnName) {
                // If we're not already sorted by this column, sort in its default direction.
                sortColumn.value = columnName;
                sortDirection.value = defaultDirection;
                sortCallback.value = columnCallback;
            } else {
                // If we're already sorted by this column, reverse the direction.
                sortDirection.value = sortDirection.value === 'asc' ? 'desc' : 'asc';
            }
        };

        const sortedEntries = computed(function() {
            const modifier = sortDirection.value === 'asc' ? 1 : -1;

            const sortingEntries = [...filteredEntries.value];
            sortingEntries.sort((a, b) => {
                const aValue = sortCallback.value(a);
                const bValue = sortCallback.value(b);

                if (aValue < bValue) { return -1 * modifier; }
                if (aValue > bValue) { return +1 * modifier; }
                return 0;
            });
            return sortingEntries;
        });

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
            sortColumn,
            sortDirection,
            sortBy,
            columnCallbackDateValue,
            columnCallbackProject,
            columnCallbackCategory,
            sortedEntries,
            showEditDateModal,
            showEditProjectModal,
            showEditCategoryModal,
            showEditDescriptionModal,
            loadData,
        };
    },
});

app.mount('#app');
