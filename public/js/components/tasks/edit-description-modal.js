import { ref, computed, useTemplateRef } from 'vue';
import Swal from 'sweetalert2';

export default {
    name: 'edit-description-modal',
    emits: ['task-edited'],
    setup(props, ctx) {
        const task = ref({
            id: 0,
            description: '',
        });

        const rootElement = useTemplateRef('root');
        const showModal = function(theTask) {
            task.value = {
                id: theTask.id,
                description: theTask.description,
            };

            rootElement.value.showModal();
        };

        const isLoading = ref(false);
        const isSaveDisabled = computed(() => {
            return !task.value.description || isLoading.value;
        });

        const save = async function() {
            if (isSaveDisabled.value) {
                return;
            }

            isLoading.value = true;
            const response = await fetch(`/tasks/${task.value.id}/edit-description`, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    description: task.value.description,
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
                <label class="edit-task__block--description">
                    <span>Description:</span>
                    <textarea class="edit-task__input--description" name="description" required
                        maxlength="255"
                        v-model.trim="task.description"
                        autocomplete="off"
                    ></textarea>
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
