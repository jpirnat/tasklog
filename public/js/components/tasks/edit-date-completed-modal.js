export default {
    name: 'edit-date-completed-modal',
    emits: ['taskEdited'],
    data() {
        return {
            task: {
                id: 0,
                dateCompleted: '',
                addEntry: true,
            },
        };
    },
    computed: {
        isSaveDisabled() {
            return !this.task.dateCompleted && this.task.addEntry;
        },
    },
    template: `
        <dialog class="tasklog-dialog">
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
    methods: {
        showModal(task) {
            const now = new Date();
            const year = now.getFullYear();
            const month = String(now.getMonth() + 1).padStart(2, '0');
            const day = String(now.getDate()).padStart(2, '0');
            const date = `${year}-${month}-${day}`;

            this.task = {
                id: task.id,
                dateCompleted: date,
                addEntry: true,
            };

            this.$el.showModal();
        },

        async save() {
            if (this.isSaveDisabled) {
                return;
            }

            const response = await fetch(`/tasks/${this.task.id}/edit-date-completed`, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    dateCompleted: this.task.dateCompleted,
                    addEntry: this.task.addEntry,
                }),
            })
            .then(response => response.json());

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
                this.$el.close();
                this.$emit('taskEdited');
            }
        },

        cancel() {
            this.$el.close();
        },
    }
};
