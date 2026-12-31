import { ref, computed, useTemplateRef } from 'vue';
import Swal from 'sweetalert2';

export default {
    name: 'edit-description-modal',
    emits: ['sprint-task-edited'],
    setup(props, ctx) {
        const sprintTask = ref({
            id: 0,
            description: '',
        });

        const rootElement = useTemplateRef('root');
        const showModal = function(theSprintTask) {
            sprintTask.value = {
                id: theSprintTask.id,
                description: theSprintTask.description,
            };

            rootElement.value.showModal();
        };

        const isLoading = ref(false);
        const isSaveDisabled = computed(() => {
            return !sprintTask.value.description || isLoading.value;
        });

        const save = async function() {
            if (isSaveDisabled.value) {
                return;
            }

            isLoading.value = true;
            const response = await fetch(`/sprint-tasks/${sprintTask.value.id}/edit-description`, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    description: sprintTask.value.description,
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
            isSaveDisabled,
            save,
            cancel,
        };
    },
    template: `
        <dialog class="tasklog-dialog" ref="root">
            <div class="tasklog-dialog__title">Edit Sprint Task</div>
            <div class="tasklog-dialog__content">
                <label class="edit-sprint-task__block--description">
                    <span>Description:</span>
                    <textarea class="edit-sprint-task__input--description" name="description" required
                        maxlength="255"
                        v-model.trim="sprintTask.description"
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
