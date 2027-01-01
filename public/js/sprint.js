import { createApp, ref, computed, useTemplateRef } from 'vue';
import Swal from 'sweetalert2';
import { marked } from 'marked';
import DOMPurify from 'dompurify';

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

import { options, vTooltip } from 'floating-vue';
options.themes.tooltip.delay.show = 0;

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
    setup() {
        const isFirstLoadComplete = ref(false);

        const sprint = ref({});
        const sprintTasks = ref([]);
        const loadData = async function() {
            const url = new URL(window.location);

            const response = await fetch('/data' + url.pathname, {
                credentials: 'same-origin',
            });
            const json = await response.json();

            if (!json.data) {
                return;
            }

            const data = json.data;

            if (data.redirect) {
                window.location.assign(data.redirect);
            }

            isFirstLoadComplete.value = true;

            sprint.value = data.sprint;
            sprintTasks.value = data.sprintTasks;
        };
        loadData();

        const editDatesModal = useTemplateRef('edit-dates-modal');
        const showEditDatesModal = function(sprint) {
            editDatesModal.value.showModal({
                id: sprint.id,
                begin: sprint.beginValue,
                end: sprint.endValue,
            });
        };

        const editSprintNotesBeforeModal = useTemplateRef('edit-sprint-notes-before-modal');
        const showEditSprintNotesBeforeModal = function(sprint) {
            editSprintNotesBeforeModal.value.showModal({
                id: sprint.id,
                notesBeforeMd: sprint.notesBeforeMd,
            });
        };

        const editSprintNotesAfterModal = useTemplateRef('edit-sprint-notes-after-modal');
        const showEditSprintNotesAfterModal = function(sprint) {
            editSprintNotesAfterModal.value.showModal({
                id: sprint.id,
                notesAfterMd: sprint.notesAfterMd,
            });
        };

        function mdToHtml(markdown) {
            const parsed = marked.parse(markdown);
            return DOMPurify.sanitize(parsed);
        }
        const sprintNotesBeforeHtml = computed(() => {
            return mdToHtml(sprint.value.notesBeforeMd);
        });
        const sprintNotesAfterHtml = computed(() => {
            return mdToHtml(sprint.value.notesAfterMd);
        });

        const columnCallbackProject = st => st.project;
        const columnCallbackCategory = st => st.category;
        const columnCallbackPointsEstimated = st => st.pointsEstimated;
        const columnCallbackPointsEarned = st => st.pointsEarned;
        const columnCallbackIsExtra = st => st.isExtra;
        const columnCallbackDateCompletedValue = st => st.dateCompletedValue;

        const sortColumn = ref('dateCompletedValue');
        const sortDirection = ref('asc');
        const sortCallback = ref(columnCallbackDateCompletedValue);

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

        const sortedSprintTasks = computed(function() {
            const sortingSprintTasks = [...sprintTasks.value];
            if (!sortCallback.value) {
                return sortingSprintTasks;
            }

            const modifier = sortDirection.value === 'asc' ? 1 : -1;

            sortingSprintTasks.sort((a, b) => {
                const aValue = sortCallback.value(a);
                const bValue = sortCallback.value(b);

                if (aValue < bValue) { return -1 * modifier; }
                if (aValue > bValue) { return +1 * modifier; }
                return 0;
            });
            return sortingSprintTasks;
        });

        const editProjectModal = useTemplateRef('edit-project-modal');
        const showEditProjectModal = function(sprintTask) {
            editProjectModal.value.showModal({
                id: sprintTask.id,
                project: sprintTask.project,
            });
        };

        const editCategoryModal = useTemplateRef('edit-category-modal');
        const showEditCategoryModal = function(sprintTask) {
            editCategoryModal.value.showModal({
                id: sprintTask.id,
                category: sprintTask.category,
            });
        };

        const editDescriptionModal = useTemplateRef('edit-description-modal');
        const showEditDescriptionModal = function(sprintTask) {
            editDescriptionModal.value.showModal({
                id: sprintTask.id,
                description: sprintTask.description,
            });
        };

        const editPointsEstimatedModal = useTemplateRef('edit-points-estimated-modal');
        const showEditPointsEstimatedModal = function(sprintTask) {
            editPointsEstimatedModal.value.showModal({
                id: sprintTask.id,
                pointsEstimated: sprintTask.pointsEstimated,
            });
        };

        const editPointsEarnedModal = useTemplateRef('edit-points-earned-modal');
        const showEditPointsEarnedModal = function(sprintTask) {
            editPointsEarnedModal.value.showModal({
                id: sprintTask.id,
                pointsEstimated: sprintTask.pointsEstimated,
                pointsEarned: sprintTask.pointsEarned,
            });
        };

        const editExtra = async function(sprintTask) {
            const response = await fetch(`/sprint-tasks/${sprintTask.id}/edit-extra`, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    isExtra: !sprintTask.isExtra,
                }),
            });
            const json = await response.json();

            if (!json.data) {
                return;
            }

            const data = json.data;

            if (data.message) {
                await Swal.fire({
                    text: data.message,
                });
            }

            if (data.sprintTaskEdited) {
                loadData();
            }
        };

        const editDateCompletedModal = useTemplateRef('edit-date-completed-modal');
        const showEditDateCompletedModal = function(sprintTask) {
            editDateCompletedModal.value.showModal({
                id: sprintTask.id,
                dateCompleted: sprintTask.dateCompletedValue,
            });
        };

        const editSprintTaskNotesBeforeModal = useTemplateRef('edit-sprint-task-notes-before-modal');
        const showEditSprintTaskNotesBeforeModal = function(sprintTask) {
            editSprintTaskNotesBeforeModal.value.showModal({
                id: sprintTask.id,
                notesBeforeMd: sprintTask.notesBeforeMd,
            });
        };

        const editSprintTaskNotesAfterModal = useTemplateRef('edit-sprint-task-notes-after-modal');
        const showEditSprintTaskNotesAfterModal = function(sprintTask) {
            editSprintTaskNotesAfterModal.value.showModal({
                id: sprintTask.id,
                notesAfterMd: sprintTask.notesAfterMd,
            });
        };

        const sprintTaskNotesBeforeHtml = function(sprintTask) {
            return mdToHtml(sprintTask.notesBeforeMd);
        };
        const sprintTaskNotesAfterHtml = function(sprintTask) {
            return mdToHtml(sprintTask.notesAfterMd);
        };

        return {
            isFirstLoadComplete,
            sprint,
            showEditDatesModal,
            showEditSprintNotesBeforeModal,
            showEditSprintNotesAfterModal,
            sprintNotesBeforeHtml,
            sprintNotesAfterHtml,
            sortBy,
            sortColumn,
            sortDirection,
            columnCallbackProject,
            columnCallbackCategory,
            columnCallbackPointsEstimated,
            columnCallbackPointsEarned,
            columnCallbackIsExtra,
            columnCallbackDateCompletedValue,
            sortedSprintTasks,
            showEditProjectModal,
            showEditCategoryModal,
            showEditDescriptionModal,
            showEditPointsEstimatedModal,
            showEditPointsEarnedModal,
            editExtra,
            showEditDateCompletedModal,
            showEditSprintTaskNotesBeforeModal,
            showEditSprintTaskNotesAfterModal,
            sprintTaskNotesBeforeHtml,
            sprintTaskNotesAfterHtml,
            loadData,
        };
    },
});

app.mount('#app');
