const { createApp } = Vue;

import EditSprintModal from './components/sprint-tasks/edit-sprint-modal.js';
import EditProjectModal from './components/sprint-tasks/edit-project-modal.js';
import EditCategoryModal from './components/sprint-tasks/edit-category-modal.js';
import EditDescriptionModal from './components/sprint-tasks/edit-description-modal.js';
import EditPointsEstimatedModal from './components/sprint-tasks/edit-points-estimated-modal.js';
import EditPointsEarnedModal from './components/sprint-tasks/edit-points-earned-modal.js';
import EditDateCompletedModal from './components/sprint-tasks/edit-date-completed-modal.js';
import EditNotesBeforeModal from './components/sprint-tasks/edit-notes-before-modal.js';
import EditNotesAfterModal from './components/sprint-tasks/edit-notes-after-modal.js';

const { vTooltip } = FloatingVue;
FloatingVue.options.themes.tooltip.delay.show = 0;

const app = createApp({
    components: {
        EditSprintModal,
        EditProjectModal,
        EditCategoryModal,
        EditDescriptionModal,
        EditPointsEstimatedModal,
        EditPointsEarnedModal,
        EditDateCompletedModal,
        EditNotesBeforeModal,
        EditNotesAfterModal,
    },
    directives: {
        tooltip: vTooltip,
    },
    data() {
        return {
            isFirstLoadComplete: false,

            sprintTasks: [],
            sprints: [],

            filterProject: '',
            filterCategory: '',
            filterDescription: '',
            sortColumn: 'sprintId',
            sortDirection: 'desc',
        };
    },
    computed: {
        filteredSprintTasks() {
            let filteredSprintTasks = this.sprintTasks;

            const filterProject = this.filterProject.toLowerCase();
            if (filterProject) {
                filteredSprintTasks = filteredSprintTasks.filter(st => {
                    const project = st.project.toLowerCase();
                    return project.includes(filterProject);
                });
            }

            const filterCategory = this.filterCategory.toLowerCase();
            if (filterCategory) {
                filteredSprintTasks = filteredSprintTasks.filter(st => {
                    const category = st.category.toLowerCase();
                    return category.includes(filterCategory);
                });
            }

            const filterDescription = this.filterDescription.toLowerCase();
            if (filterDescription) {
                filteredSprintTasks = filteredSprintTasks.filter(st => {
                    const description = st.description.toLowerCase();
                    return description.includes(filterDescription);
                });
            }

            return filteredSprintTasks;
        }
    },
    created() {
        this.loadData();
    },
    methods: {
        async loadData() {
            const response = await fetch('/data/sprint-tasks', {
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

            this.sprintTasks = data.sprintTasks;
            this.sprints = data.sprints;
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

        showEditSprintModal(sprintTask) {
            const st = {
                id: sprintTask.id,
                sprintId: sprintTask.sprintId,
            };

            const s = [];
            this.sprints.forEach(sprint => {
                if (sprint.isAvailable || sprint.id === sprintTask.sprintId) {
                    s.push({
                        id: sprint.id,
                        beginText: sprint.beginText,
                        endText: sprint.endText,
                    });
                }
            });

            this.$refs.editSprintModal.showModal(st, s);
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

        showEditNotesBeforeModal(sprintTask) {
            this.$refs.editNotesBeforeModal.showModal({
                id: sprintTask.id,
                notesBeforeMd: sprintTask.notesBeforeMd,
            });
        },

        notesBeforeHtml(sprintTask) {
            return this.mdToHtml(sprintTask.notesBeforeMd);
        },

        mdToHtml(markdown) {
            const parsed = marked.parse(markdown);
            return DOMPurify.sanitize(parsed);
        },

        showEditNotesAfterModal(sprintTask) {
            this.$refs.editNotesAfterModal.showModal({
                id: sprintTask.id,
                notesAfterMd: sprintTask.notesAfterMd,
            });
        },

        notesAfterHtml(sprintTask) {
            return this.mdToHtml(sprintTask.notesAfterMd);
        },
    },
});

app.mount('#app');
