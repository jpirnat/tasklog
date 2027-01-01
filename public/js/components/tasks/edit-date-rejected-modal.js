import { ref, computed, useTemplateRef } from 'vue';

import Swal from 'sweetalert2';

export default {
    name: 'edit-date-rejected-modal',
    emits: ['task-edited'],
    setup(props, ctx) {
        const task = ref({
            id: 0,
            dateRejected: '',
        });

        const rootElement = useTemplateRef('root');
        const showModal = function(theTask) {
            const now = new Date();
            const year = now.getFullYear();
            const month = String(now.getMonth() + 1).padStart(2, '0');
            const day = String(now.getDate()).padStart(2, '0');
            const date = `${year}-${month}-${day}`;

            task.value = {
                id: theTask.id,
                dateRejected: date,
            };

            rootElement.value.showModal();
        };

        const isLoading = ref(false);
        const isSaveDisabled = computed(() => {
            return isLoading.value;
        });

        const save = async function() {
            if (isSaveDisabled.value) {
                return;
            }

            isLoading.value = true;
            const response = await fetch(`/tasks/${task.value.id}/edit-date-rejected`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    dateRejected: task.value.dateRejected,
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

            if (data.taskEdited) {
                rootElement.value.close();
                ctx.emit('task-edited');
            }
        };

        const cancel = function() {
            rootElement.value.close();
        };

        return {
            showModal, // Used externally.
            task,
            isSaveDisabled,
            save,
            cancel,
        };
    },
    template: `
        <dialog class="tasklog-dialog" ref="root">
            <div class="tasklog-dialog__title">Edit Task</div>
            <div class="tasklog-dialog__content">
                <label class="edit-task__block">
                    <span class="edit-task__label--date">Date Rejected:</span>
                    <input type="date" class="edit-task__input--date" name="dateRejected"
                        v-model="task.dateRejected"
                        @keyup.enter="save"
                    />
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
