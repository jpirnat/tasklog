const { createApp } = Vue;

import EditDatesModal from './components/sprints/edit-dates-modal.js';
import EditSprintNotesBeforeModal from './components/sprints/edit-notes-before-modal.js';
import EditSprintNotesAfterModal from './components/sprints/edit-notes-after-modal.js';
import EditProjectModal from './components/sprint-tasks/edit-project-modal.js';
import EditCategoryModal from './components/sprint-tasks/edit-category-modal.js';
import EditDescriptionModal from './components/sprint-tasks/edit-description-modal.js';
import EditPointsEstimatedModal from './components/sprint-tasks/edit-points-estimated-modal.js';
import EditPointsEarnedModal from './components/sprint-tasks/edit-points-earned-modal.js';
import EditDateCompletedModal from './components/sprint-tasks/edit-date-completed-modal.js';
import EditSprintTaskNotesBeforeModal from './components/sprint-tasks/edit-notes-before-modal.js';
import EditSprintTaskNotesAfterModal from './components/sprint-tasks/edit-notes-after-modal.js';

const { vTooltip } = FloatingVue;
FloatingVue.options.themes.tooltip.delay.show = 0;

const app = createApp({
    components: {
        EditDatesModal,
        EditSprintNotesBeforeModal,
        EditSprintNotesAfterModal,
        EditProjectModal,
        EditCategoryModal,
        EditDescriptionModal,
        EditPointsEstimatedModal,
        EditPointsEarnedModal,
        EditDateCompletedModal,
        EditSprintTaskNotesBeforeModal,
        EditSprintTaskNotesAfterModal,
    },
    directives: {
        tooltip: vTooltip,
    },
    data() {
        return {
            isFirstLoadComplete: false,

            sprint: {},
            sprintTasks: [],

            sortColumn: '',
            sortDirection: '',
        };
    },
    computed: {
        sprintNotesBeforeHtml() {
            return this.mdToHtml(this.sprint.notesBeforeMd);
        },
        sprintNotesAfterHtml() {
            return this.mdToHtml(this.sprint.notesAfterMd);
        },
    },
    created() {
        this.loadData();
    },
    methods: {
        async loadData() {
            const url = new URL(window.location);

            const response = await fetch('/data' + url.pathname, {
                credentials: 'same-origin',
            })
                .then(response => response.json());

            this.isFirstLoadComplete = true;

            if (!response.data) {
                return;
            }

            const data = response.data;

            if (data.redirect) {
                window.location.assign(data.redirect);
            }

            this.sprint = data.sprint;
            this.sprintTasks = data.sprintTasks;
        },

        showEditDatesModal(sprint) {
            this.$refs.editDatesModal.showModal({
                id: sprint.id,
                begin: sprint.beginValue,
                end: sprint.endValue,
            });
        },

        showEditSprintNotesBeforeModal(sprint) {
            this.$refs.editSprintNotesBeforeModal.showModal({
                id: sprint.id,
                notesBeforeMd: sprint.notesBeforeMd,
            });
        },

        mdToHtml(markdown) {
            const parsed = marked.parse(markdown);
            return DOMPurify.sanitize(parsed);
        },

        showEditSprintNotesAfterModal(sprint) {
            this.$refs.editSprintNotesAfterModal.showModal({
                id: sprint.id,
                notesAfterMd: sprint.notesAfterMd,
            });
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
            this.sprintTasks.sort((a, b) => {
                const aValue = sortValueCallback(a);
                const bValue = sortValueCallback(b);

                if (aValue < bValue) { return -1 * modifier; }
                if (aValue > bValue) { return +1 * modifier; }
                return 0;
            });
        },

        showEditProjectModal(sprintTask) {
            this.$refs.editProjectModal.showModal({
                id: sprintTask.id,
                project: sprintTask.project,
            });
        },

        showEditCategoryModal(sprintTask) {
            this.$refs.editCategoryModal.showModal({
                id: sprintTask.id,
                category: sprintTask.category,
            });
        },

        showEditDescriptionModal(sprintTask) {
            this.$refs.editDescriptionModal.showModal({
                id: sprintTask.id,
                description: sprintTask.description,
            });
        },

        showEditPointsEstimatedModal(sprintTask) {
            this.$refs.editPointsEstimatedModal.showModal({
                id: sprintTask.id,
                pointsEstimated: sprintTask.pointsEstimated,
            });
        },

        showEditPointsEarnedModal(sprintTask) {
            this.$refs.editPointsEarnedModal.showModal({
                id: sprintTask.id,
                pointsEstimated: sprintTask.pointsEstimated,
                pointsEarned: sprintTask.pointsEarned,
            });
        },

        async editExtra(sprintTask) {
            const response = await fetch(`/sprint-tasks/${sprintTask.id}/edit-extra`, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    isExtra: !sprintTask.isExtra,
                }),
            })
            .then(response => response.json());

            if (!response.data) {
                return;
            }

            const data = response.data;

            if (data.message) {
                await Swal.fire({
                    text: data.message,
                });
            }

            if (data.sprintTaskEdited) {
                this.loadData();
            }
        },

        showEditDateCompletedModal(sprintTask) {
            this.$refs.editDateCompletedModal.showModal({
                id: sprintTask.id,
                dateCompleted: sprintTask.dateCompletedValue,
            });
        },

        showEditSprintTaskNotesBeforeModal(sprintTask) {
            this.$refs.editSprintTaskNotesBeforeModal.showModal({
                id: sprintTask.id,
                notesBeforeMd: sprintTask.notesBeforeMd,
            });
        },

        sprintTaskNotesBeforeHtml(sprintTask) {
            return this.mdToHtml(sprintTask.notesBeforeMd);
        },

        showEditSprintTaskNotesAfterModal(sprintTask) {
            this.$refs.editSprintTaskNotesAfterModal.showModal({
                id: sprintTask.id,
                notesAfterMd: sprintTask.notesAfterMd,
            });
        },

        sprintTaskNotesAfterHtml(sprintTask) {
            return this.mdToHtml(sprintTask.notesAfterMd);
        },
    },
});

app.mount('#app');
