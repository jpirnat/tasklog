import { createApp, ref, computed, useTemplateRef } from 'vue';
import { marked } from 'marked';
import DOMPurify from 'dompurify';

import AddTaskModal from './components/tasks/add-task-modal.js';
import AddSprintTaskModal from './components/tasks/add-sprint-task-modal.js';
import EditProjectModal from './components/tasks/edit-project-modal.js';
import EditCategoryModal from './components/tasks/edit-category-modal.js';
import EditDescriptionModal from './components/tasks/edit-description-modal.js';
import EditPointsEstimatedModal from './components/tasks/edit-points-estimated-modal.js';
import EditNotesModal from './components/tasks/edit-notes-modal.js';
import EditDateCompletedModal from './components/tasks/edit-date-completed-modal.js';
import EditDateRejectedModal from './components/tasks/edit-date-rejected-modal.js';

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
	setup() {
        const isFirstLoadComplete = ref(false);
        const tasks = ref([]);
        let sprints = [];
        const loadData = async function() {
            const response = await fetch('/data/tasks', {
                credentials: 'same-origin',
            });
            const json = await response.json();

            isFirstLoadComplete.value = true;

            if (!json.data) {
                return;
            }

            const data = json.data;

            tasks.value = data.tasks;
            sprints = data.sprints;
        }
        loadData();

        const filterProject = ref('');
        const filterCategory = ref('');
        const filterDescription = ref('');
        const filteredTasks = computed(() => {
            let filteredTasks = tasks.value;

            const filterProjectValue = filterProject.value.toLowerCase();
            if (filterProjectValue) {
                filteredTasks = filteredTasks.filter(t => {
                    const project = t.project.toLowerCase();
                    return project.includes(filterProjectValue);
                });
            }

            const filterCategoryValue = filterCategory.value.toLowerCase();
            if (filterCategoryValue) {
                filteredTasks = filteredTasks.filter(t => {
                    const category = t.category.toLowerCase();
                    return category.includes(filterCategoryValue);
                });
            }

            const filterDescriptionValue = filterDescription.value.toLowerCase();
            if (filterDescriptionValue) {
                filteredTasks = filteredTasks.filter(t => {
                    const description = t.description.toLowerCase();
                    return description.includes(filterDescriptionValue);
                });
            }

            return filteredTasks;
        });

        const addTaskModal = useTemplateRef('add-task-modal');
		const showAddTaskModal = function() {
			addTaskModal.value.showModal();
		}

        const sortColumn = ref('dateAddedValue');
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
            tasks.value.sort((a, b) => {
                const aValue = sortValueCallback(a);
                const bValue = sortValueCallback(b);

                if (aValue < bValue) { return -1 * modifier; }
                if (aValue > bValue) { return +1 * modifier; }
                return 0;
            });
        }

        const addSprintTaskModal = useTemplateRef('add-sprint-task-modal');
        const showAddSprintTaskModal = function(task) {
            const st = {
                taskId: task.id,
            };

            const s = [];
            sprints.forEach(sprint => {
                s.push({
                    id: sprint.id,
                    beginText: sprint.beginText,
                    endText: sprint.endText,
                });
            });

            addSprintTaskModal.value.showModal(st, s);
        }

        const editProjectModal = useTemplateRef('edit-project-modal');
        const showEditProjectModal = function(task) {
            editProjectModal.value.showModal({
                id: task.id,
                project: task.project,
            });
        }

        const editCategoryModal = useTemplateRef('edit-category-modal');
        const showEditCategoryModal = function(task) {
            editCategoryModal.value.showModal({
                id: task.id,
                category: task.category,
            });
        }

        const editDescriptionModal = useTemplateRef('edit-description-modal');
        const showEditDescriptionModal = function(task) {
            editDescriptionModal.value.showModal({
                id: task.id,
                description: task.description,
            });
        }

        const editPointsEstimatedModal = useTemplateRef('edit-points-estimated-modal');
        const showEditPointsEstimatedModal = function(task) {
            editPointsEstimatedModal.value.showModal({
                id: task.id,
                pointsEstimated: task.pointsEstimated,
            });
        }

        const editNotesModal = useTemplateRef('edit-notes-modal');
        const showEditNotesModal = function(task) {
            editNotesModal.value.showModal({
                id: task.id,
                notesMd: task.notesMd,
            });
        }

        function mdToHtml(markdown) {
            const parsed = marked.parse(markdown);
            return DOMPurify.sanitize(parsed);
        }
        const notesHtml = function(task) {
            return mdToHtml(task.notesMd);
        }

        const editDateCompletedModal = useTemplateRef('edit-date-completed-modal');
        const showEditDateCompletedModal = function(task) {
            editDateCompletedModal.value.showModal({
                id: task.id,
            });
        }

        const editDateRejectedModal = useTemplateRef('edit-date-rejected-modal');
        const showEditDateRejectedModal = function(task) {
            editDateRejectedModal.value.showModal({
                id: task.id,
            });
        }

        return {
            isFirstLoadComplete,
            showAddTaskModal,
            filterProject,
            filterCategory,
            filterDescription,
            sortBy,
            sortColumn,
            sortDirection,
            filteredTasks,
            showAddSprintTaskModal,
            showEditProjectModal,
            showEditCategoryModal,
            showEditDescriptionModal,
            showEditPointsEstimatedModal,
            showEditNotesModal,
            notesHtml,
            showEditDateCompletedModal,
            showEditDateRejectedModal,
            loadData,
        };
    },
});

app.mount('#app');
