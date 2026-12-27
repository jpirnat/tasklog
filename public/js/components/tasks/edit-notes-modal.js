const { ref, computed, useTemplateRef } = Vue;

export default {
    name: 'edit-notes-modal',
    emits: ['task-edited'],
    setup(props, ctx) {
        const task = ref({
            id: 0,
            notesMd: '',
        });

        const rootElement = useTemplateRef('root');
        const showModal = function(theTask) {
            task.value = {
                id: theTask.id,
                notesMd: theTask.notesMd,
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
            const response = await fetch(`/tasks/${task.value.id}/edit-notes-md`, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    notesMd: task.value.notesMd,
                }),
            })
            .then(response => response.json());
            isLoading.value = false;

            if (!response.data) {
                return;
            }

            const data = response.data;

            if (data.message) {
                await Swal.fire({
                    text: data.message,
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
                <label class="edit-task__block--notes">
                    <span>Notes:</span>
                    <textarea class="edit-task__input--notes" name="notesMd"
                        v-model.trim="task.notesMd"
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
