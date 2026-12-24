const { createApp } = Vue;

import AddTaskModal from './components/tasks/add-task-modal.js';
import AddSprintTaskModal from './components/tasks/add-sprint-task-modal.js';
import EditProjectModal from './components/tasks/edit-project-modal.js';
import EditCategoryModal from './components/tasks/edit-category-modal.js';
import EditDescriptionModal from './components/tasks/edit-description-modal.js';
import EditPointsEstimatedModal from './components/tasks/edit-points-estimated-modal.js';
import EditNotesModal from './components/tasks/edit-notes-modal.js';
import EditDateCompletedModal from './components/tasks/edit-date-completed-modal.js';
import EditDateRejectedModal from './components/tasks/edit-date-rejected-modal.js';

const { vTooltip } = FloatingVue;
FloatingVue.options.themes.tooltip.delay.show = 0;

const app = createApp({
    components: {
        AddTaskModal,
        AddSprintTaskModal,
        EditProjectModal,
        EditCategoryModal,
        EditDescriptionModal,
        EditPointsEstimatedModal,
        EditNotesModal,
        EditDateCompletedModal,
        EditDateRejectedModal,
    },
    directives: {
        tooltip: vTooltip,
    },
    data() {
        return {
            isFirstLoadComplete: false,

            tasks: [],
            sprints: [],

            filterProject: '',
            filterCategory: '',
            filterDescription: '',
            sortColumn: 'dateAddedValue',
            sortDirection: 'desc',
        };
    },
    computed: {
        filteredTasks() {
            let filteredTasks = this.tasks;

            const filterProject = this.filterProject.toLowerCase();
            if (filterProject) {
                filteredTasks = filteredTasks.filter(t => {
                    const project = t.project.toLowerCase();
                    return project.includes(filterProject);
                });
            }

            const filterCategory = this.filterCategory.toLowerCase();
            if (filterCategory) {
                filteredTasks = filteredTasks.filter(t => {
                    const category = t.category.toLowerCase();
                    return category.includes(filterCategory);
                });
            }

            const filterDescription = this.filterDescription.toLowerCase();
            if (filterDescription) {
                filteredTasks = filteredTasks.filter(t => {
                    const description = t.description.toLowerCase();
                    return description.includes(filterDescription);
                });
            }

            return filteredTasks;
        }
    },
    created() {
        this.loadData();
    },
    methods: {
        async loadData() {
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
            this.sprints = data.sprints;
        },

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

        showAddSprintTaskModal(task) {
            const st = {
                taskId: task.id,
            };

            const s = [];
            this.sprints.forEach(sprint => {
                s.push({
                    id: sprint.id,
                    beginText: sprint.beginText,
                    endText: sprint.endText,
                });
            });

            this.$refs.addSprintTaskModal.showModal(st, s);
        },

        showEditProjectModal(task) {
            this.$refs.editProjectModal.showModal({
                id: task.id,
                project: task.project,
            });
        },

        showEditCategoryModal(task) {
            this.$refs.editCategoryModal.showModal({
                id: task.id,
                category: task.category,
            });
        },

        showEditDescriptionModal(task) {
            this.$refs.editDescriptionModal.showModal({
                id: task.id,
                description: task.description,
            });
        },

        showEditPointsEstimatedModal(task) {
            this.$refs.editPointsEstimatedModal.showModal({
                id: task.id,
                pointsEstimated: task.pointsEstimated,
            });
        },

        showEditNotesModal(task) {
            this.$refs.editNotesModal.showModal({
                id: task.id,
                notesMd: task.notesMd,
            });
        },

        mdToHtml(markdown) {
            const parsed = marked.parse(markdown);
            return DOMPurify.sanitize(parsed);
        },

        notesHtml(task) {
            return this.mdToHtml(task.notesMd);
        },

        showEditDateCompletedModal(task) {
            const t = {
                id: task.id,
            };

            this.$refs.editDateCompletedModal.showModal(t);
        },

        showEditDateRejectedModal(task) {
            const t = {
                id: task.id,
            };

            this.$refs.editDateRejectedModal.showModal(t);
        },
    },
});

app.mount('#app');
