const { ref, computed, useTemplateRef } = Vue;

export default {
    name: 'edit-date-completed-modal',
    emits: ['task-edited'],
    setup(props, ctx) {
        const task = ref({
            id: 0,
            dateCompleted: '',
            addEntry: true,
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
                dateCompleted: date,
                addEntry: true,
            };

            rootElement.value.showModal();
        };

        const isLoading = ref(false);
        const isSaveDisabled = computed(() => {
            return (!task.value.dateCompleted && task.value.addEntry) || isLoading.value;
        });

        const save = async function() {
            if (isSaveDisabled.value) {
                return;
            }

            isLoading.value = true;
            const response = await fetch(`/tasks/${task.value.id}/edit-date-completed`, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    dateCompleted: task.value.dateCompleted,
                    addEntry: task.value.addEntry,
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
                <label class="edit-task__block">
                    <span class="edit-task__label--date">Date Completed:</span>
                    <input type="date" class="edit-task__input--date" name="dateCompleted"
                        v-model="task.dateCompleted"
                    />
                </label>

                <label class="edit-task__block--entry">
                    <input type="checkbox" name="addEntry"
                        v-model="task.addEntry"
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
