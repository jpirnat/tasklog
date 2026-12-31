import { createApp, ref, useTemplateRef } from 'vue';
import { marked } from 'marked';
import DOMPurify from 'dompurify';

import AddSprintModal from './components/sprints/add-sprint-modal.js';
import EditDatesModal from './components/sprints/edit-dates-modal.js';
import EditNotesBeforeModal from './components/sprints/edit-notes-before-modal.js';
import EditNotesAfterModal from './components/sprints/edit-notes-after-modal.js';

const app = createApp({
    components: {
        AddSprintModal,
        EditDatesModal,
        EditNotesBeforeModal,
        EditNotesAfterModal,
    },
    setup() {
        const isFirstLoadComplete = ref(false);
        const sprints = ref([]);
        let defaultBegin = '';
        let defaultEnd = '';
        const loadData = async function() {
            const response = await fetch('/data/sprints', {
                credentials: 'same-origin',
            });
            const json = await response.json();

            isFirstLoadComplete.value = true;

            if (!json.data) {
                return;
            }

            const data = json.data;

            sprints.value = data.sprints;
            defaultBegin = data.defaultBegin;
            defaultEnd = data.defaultEnd;
        };
        loadData();

        const sortColumn = ref('id');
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
            sprints.value.sort((a, b) => {
                const aValue = sortValueCallback(a);
                const bValue = sortValueCallback(b);

                if (aValue < bValue) { return -1 * modifier; }
                if (aValue > bValue) { return +1 * modifier; }
                return 0;
            });
        };

        const addSprintModal = useTemplateRef('add-sprint-modal');
        const showAddSprintModal = function() {
            addSprintModal.value.showModal(
                defaultBegin,
                defaultEnd,
            );
        };

        const editDatesModal = useTemplateRef('edit-dates-modal');
        const showEditDatesModal = function(sprint) {
            editDatesModal.value.showModal({
                id: sprint.id,
                begin: sprint.beginValue,
                end: sprint.endValue,
            });
        };

        const editNotesBeforeModal = useTemplateRef('edit-notes-before-modal');
        const showEditNotesBeforeModal = function(sprint) {
            editNotesBeforeModal.value.showModal({
                id: sprint.id,
                notesBeforeMd: sprint.notesBeforeMd,
            });
        };

        const editNotesAfterModal = useTemplateRef('edit-notes-after-modal');
        const showEditNotesAfterModal = function(sprint) {
            editNotesAfterModal.value.showModal({
                id: sprint.id,
                notesAfterMd: sprint.notesAfterMd,
            });
        };

        function mdToHtml(markdown) {
            const parsed = marked.parse(markdown);
            return DOMPurify.sanitize(parsed);
        }
        const notesBeforeHtml = function(sprint) {
            return mdToHtml(sprint.notesBeforeMd);
        };
        const notesAfterHtml = function(sprint) {
            return mdToHtml(sprint.notesAfterMd);
        };

        return {
            isFirstLoadComplete,
            showAddSprintModal,
            sortBy,
            sortColumn,
            sortDirection,
            sprints,
            showEditDatesModal,
            showEditNotesBeforeModal,
            showEditNotesAfterModal,
            notesBeforeHtml,
            notesAfterHtml,
            loadData,
        };
    },
});

app.mount('#app');
