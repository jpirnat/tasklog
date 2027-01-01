import { createApp, ref, computed, useTemplateRef } from 'vue';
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

            if (!json.data) {
                return;
            }

            const data = json.data;

            isFirstLoadComplete.value = true;

            sprints.value = data.sprints;
            defaultBegin = data.defaultBegin;
            defaultEnd = data.defaultEnd;
        };
        loadData();

        const columnCallbackId = s => s.id;
        const columnCallbackBeginValue = s => s.beginValue;
        const columnCallbackEndValue = s => s.endValue;
        const columnCallbackPointsEstimated = s => s.pointsEstimated;
        const columnCallbackPointsEarned = s => s.pointsEarned;

        const sortColumn = ref('id');
        const sortDirection = ref('desc');
        const sortCallback = ref(columnCallbackId);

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

        const sortedSprints = computed(function() {
            const modifier = sortDirection.value === 'asc' ? 1 : -1;

            const sortingSprints = [...sprints.value];
            sortingSprints.sort((a, b) => {
                const aValue = sortCallback.value(a);
                const bValue = sortCallback.value(b);

                if (aValue < bValue) { return -1 * modifier; }
                if (aValue > bValue) { return +1 * modifier; }
                return 0;
            });
            return sortingSprints;
        });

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
            sortColumn,
            sortDirection,
            sortBy,
            columnCallbackId,
            columnCallbackBeginValue,
            columnCallbackEndValue,
            columnCallbackPointsEstimated,
            columnCallbackPointsEarned,
            sortedSprints,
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
