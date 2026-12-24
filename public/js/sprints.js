const { createApp } = Vue;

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
    created() {
        this.loadData();
    },
    methods: {
        async loadData() {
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

        showAddSprintModal() {
            this.$refs.addSprintModal.showModal(
                this.defaultBegin,
                this.defaultEnd,
            );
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
            this.sprints.sort((a, b) => {
                const aValue = sortValueCallback(a);
                const bValue = sortValueCallback(b);

                if (aValue < bValue) { return -1 * modifier; }
                if (aValue > bValue) { return +1 * modifier; }
                return 0;
            });
        },

        showEditDatesModal(sprint) {
            this.$refs.editDatesModal.showModal({
                id: sprint.id,
                begin: sprint.beginValue,
                end: sprint.endValue,
            });
        },

        showEditNotesBeforeModal(sprint) {
            this.$refs.editNotesBeforeModal.showModal({
                id: sprint.id,
                notesBeforeMd: sprint.notesBeforeMd,
            });
        },

        mdToHtml(markdown) {
            const parsed = marked.parse(markdown);
            return DOMPurify.sanitize(parsed);
        },

        notesBeforeHtml(sprint) {
            return this.mdToHtml(sprint.notesBeforeMd);
        },

        showEditNotesAfterModal(sprint) {
            this.$refs.editNotesAfterModal.showModal({
                id: sprint.id,
                notesAfterMd: sprint.notesAfterMd,
            });
        },

        notesAfterHtml(sprint) {
            return this.mdToHtml(sprint.notesAfterMd);
        },
    },
});

app.mount('#app');
