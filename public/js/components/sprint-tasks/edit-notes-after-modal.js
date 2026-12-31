import { ref, computed, useTemplateRef } from 'vue';
import Swal from 'sweetalert2';

export default {
    name: 'edit-notes-after-modal',
    emits: ['sprint-task-edited'],
    setup(props, ctx) {
        const sprintTask = ref({
            id: 0,
            notesAfterMd: '',
        });

        const rootElement = useTemplateRef('root');
        const showModal = function(theSprintTask) {
            sprintTask.value = {
                id: theSprintTask.id,
                notesAfterMd: theSprintTask.notesAfterMd,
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
            const response = await fetch(`/sprint-tasks/${sprintTask.value.id}/edit-notes-after-md`, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    notesAfterMd: sprintTask.value.notesAfterMd,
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
                <label class="edit-sprint-task__block--notes">
                    <span>Notes (After):</span>
                    <textarea class="edit-sprint-task__input--notes" name="notesAfterMd"
                        v-model.trim="sprintTask.notesAfterMd"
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
