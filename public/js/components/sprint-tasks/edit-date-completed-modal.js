import { ref, computed, useTemplateRef } from 'vue';

import Swal from 'sweetalert2';

export default {
    name: 'edit-date-completed-modal',
    emits: ['sprint-task-edited'],
    setup(props, ctx) {
        const sprintTask = ref({
            id: 0,
            dateCompleted: '',
            addEntry: false,
        });
        const showAddEntry = ref(true);

        const rootElement = useTemplateRef('root');
        const showModal = function(theSprintTask) {
            const now = new Date();
            const year = now.getFullYear();
            const month = String(now.getMonth() + 1).padStart(2, '0');
            const day = String(now.getDate()).padStart(2, '0');
            const date = `${year}-${month}-${day}`;

            sprintTask.value = {
                id: theSprintTask.id,
                dateCompleted: theSprintTask.dateCompleted ? theSprintTask.dateCompleted : date,
                addEntry: false,
            };
            showAddEntry.value = !theSprintTask.dateCompleted;

            rootElement.value.showModal();
        };

        const isLoading = ref(false);
        const isSaveDisabled = computed(() => {
            return (!sprintTask.value.dateCompleted && sprintTask.value.addEntry) || isLoading.value;
        });

        const save = async function() {
            if (isSaveDisabled.value) {
                return;
            }

            isLoading.value = true;
            const response = await fetch(`/sprint-tasks/${sprintTask.value.id}/edit-date-completed`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    dateCompleted: sprintTask.value.dateCompleted,
                    addEntry: sprintTask.value.addEntry,
                }),
            });
            const json = await response.json();
            isLoading.value = false;

            if (!json.data) {
                return;
            }

            const data = json.data;

            if (data.message) {
                await Swal.fire({
                    text: data.message,
                    target: rootElement.value,
                });
            }

            if (data.sprintTaskEdited) {
                rootElement.value.close();
                ctx.emit('sprint-task-edited');
            }
        };

        const cancel = function() {
            rootElement.value.close();
        };

        return {
            showModal, // Used externally.
            sprintTask,
            showAddEntry,
            isSaveDisabled,
            save,
            cancel,
        };
    },
    template: `
        <dialog class="tasklog-dialog" ref="root">
            <div class="tasklog-dialog__title">Edit Sprint Task</div>
            <div class="tasklog-dialog__content">
                <label class="edit-sprint-task__block--date">
                    <span class="edit-sprint-task__label--date">Date Completed:</span>
                    <input type="date" class="edit-sprint-task__input--date" name="dateCompleted"
                        v-model="sprintTask.dateCompleted"
                        @keyup.enter="save"
                    />
                </label>

                <label class="edit-sprint-task__block--entry" v-if="showAddEntry">
                    <input type="checkbox" name="addEntry"
                        v-model="sprintTask.addEntry"
                        @keyup.enter="save"
                    />
                    <span>Add Daily Entry</span>
                </label>
            </div>
            <div class="tasklog-dialog__actions">
                <button type="button" class="tasklog-button" @click="save" :disabled="isSaveDisabled">
                    Save
                </button>
                <button type="button" class="tasklog-button" @click="cancel">
                    Cancel
                </button>
            </div>
        </dialog>
    `,
};
