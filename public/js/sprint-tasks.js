import { createApp, ref, computed, useTemplateRef } from 'vue';
import Swal from 'sweetalert2';
import { marked } from 'marked';
import DOMPurify from 'dompurify';

import EditSprintModal from './components/sprint-tasks/edit-sprint-modal.js';
import EditProjectModal from './components/sprint-tasks/edit-project-modal.js';
import EditCategoryModal from './components/sprint-tasks/edit-category-modal.js';
import EditDescriptionModal from './components/sprint-tasks/edit-description-modal.js';
import EditPointsEstimatedModal from './components/sprint-tasks/edit-points-estimated-modal.js';
import EditPointsEarnedModal from './components/sprint-tasks/edit-points-earned-modal.js';
import EditDateCompletedModal from './components/sprint-tasks/edit-date-completed-modal.js';
import EditNotesBeforeModal from './components/sprint-tasks/edit-notes-before-modal.js';
import EditNotesAfterModal from './components/sprint-tasks/edit-notes-after-modal.js';

import { options, vTooltip } from 'floating-vue';
options.themes.tooltip.delay.show = 0;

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
    setup() {
        const isFirstLoadComplete = ref(false);

        const sprintTasks = ref([]);
        let sprints = [];
        const loadData = async function() {
            const response = await fetch('/data/sprint-tasks', {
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

            sprintTasks.value = data.sprintTasks;
            sprints = data.sprints;
        };
        loadData();

        const filterProject = ref('');
        const filterCategory = ref('');
		const filterDescription = ref('');
        const filteredSprintTasks = computed(() => {
            let filteredSprintTasks = sprintTasks.value;

            const filterProjectValue = filterProject.value.toLowerCase();
            if (filterProjectValue) {
                filteredSprintTasks = filteredSprintTasks.filter(st => {
                    const project = st.project.toLowerCase();
                    return project.includes(filterProjectValue);
                });
            }

            const filterCategoryValue = filterCategory.value.toLowerCase();
            if (filterCategoryValue) {
                filteredSprintTasks = filteredSprintTasks.filter(st => {
                    const category = st.category.toLowerCase();
                    return category.includes(filterCategoryValue);
                });
            }

            const filterDescriptionValue = filterDescription.value.toLowerCase();
            if (filterDescriptionValue) {
                filteredSprintTasks = filteredSprintTasks.filter(st => {
                    const description = st.description.toLowerCase();
                    return description.includes(filterDescriptionValue);
                });
            }

            return filteredSprintTasks;
        });

        const columnCallbackSprintId = st => st.sprintId;
        const columnCallbackProject = st => st.project;
        const columnCallbackCategory = st => st.category;
        const columnCallbackPointsEstimated = st => st.pointsEstimated;
        const columnCallbackPointsEarned = st => st.pointsEarned;
        const columnCallbackIsExtra = st => st.isExtra;
        const columnCallbackDateCompletedValue = st => st.dateCompletedValue;

        const sortColumn = ref('sprintId');
        const sortDirection = ref('desc');
        const sortCallback = ref(columnCallbackSprintId);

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
            const modifier = sortDirection.value === 'asc' ? 1 : -1;

            const sortingSprintTasks = [...filteredSprintTasks.value];
            sortingSprintTasks.sort((a, b) => {
                const aValue = sortCallback.value(a);
                const bValue = sortCallback.value(b);

                if (aValue < bValue) { return -1 * modifier; }
                if (aValue > bValue) { return +1 * modifier; }
                return 0;
            });
            return sortingSprintTasks;
        });

        const editSprintModal = useTemplateRef('edit-sprint-modal');
        const showEditSprintModal = function(sprintTask) {
            const st = {
                id: sprintTask.id,
                sprintId: sprintTask.sprintId,
            };

            const s = [];
            sprints.forEach(sprint => {
                if (sprint.isAvailable || sprint.id === sprintTask.sprintId) {
                    s.push({
                        id: sprint.id,
                        beginText: sprint.beginText,
                        endText: sprint.endText,
                    });
                }
            });

            editSprintModal.value.showModal(st, s);
        };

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

        const editNotesBeforeModal = useTemplateRef('edit-notes-before-modal');
        const showEditNotesBeforeModal = function(sprintTask) {
            editNotesBeforeModal.value.showModal({
                id: sprintTask.id,
                notesBeforeMd: sprintTask.notesBeforeMd,
            });
        };

        const editNotesAfterModal = useTemplateRef('edit-notes-after-modal');
        const showEditNotesAfterModal = function(sprintTask) {
            editNotesAfterModal.value.showModal({
                id: sprintTask.id,
                notesAfterMd: sprintTask.notesAfterMd,
            });
        };

        function mdToHtml(markdown) {
            const parsed = marked.parse(markdown);
            return DOMPurify.sanitize(parsed);
        }
        const notesBeforeHtml = function(sprintTask) {
            return mdToHtml(sprintTask.notesBeforeMd);
        };
        const notesAfterHtml = function(sprintTask) {
            return mdToHtml(sprintTask.notesAfterMd);
        };

        return {
            isFirstLoadComplete,
            filterProject,
            filterCategory,
            filterDescription,
            sortColumn,
            sortDirection,
            sortBy,
            columnCallbackSprintId,
            columnCallbackProject,
            columnCallbackCategory,
            columnCallbackPointsEstimated,
            columnCallbackPointsEarned,
            columnCallbackIsExtra,
            columnCallbackDateCompletedValue,
            sortedSprintTasks,
            showEditSprintModal,
            showEditProjectModal,
            showEditCategoryModal,
            showEditDescriptionModal,
            showEditPointsEstimatedModal,
            showEditPointsEarnedModal,
            editExtra,
            showEditDateCompletedModal,
            showEditNotesBeforeModal,
            showEditNotesAfterModal,
            notesBeforeHtml,
            notesAfterHtml,
            loadData,
        };
    },
});

app.mount('#app');
