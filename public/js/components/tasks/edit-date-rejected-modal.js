export default {
    name: 'edit-date-rejected-modal',
    data() {
        return {
            task: {
                id: 0,
                dateRejected: '',
            },
        };
    },
    template: `
        <dialog class="tasklog-dialog">
            <div class="tasklog-dialog__title">Edit Task</div>
            <div class="tasklog-dialog__content">
                <label class="edit-task__block">
                    <span class="edit-task__label--date">Date Rejected:</span>
                    <input type="date" class="edit-task__input--date" name="dateRejected"
                        v-model="task.dateRejected"
                    />
                </label>
            </div>
            <div class="tasklog-dialog__actions">
                <button type="button" class="tasklog-button" @click="save">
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
            this.task = {
                id: task.id,
                dateRejected: task.dateRejected,
            };

            this.$el.showModal();
        },

        async save() {
            const response = await fetch(`/tasks/${this.task.id}/edit-date-rejected`, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    dateRejected: this.task.dateRejected,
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

            if (data.redirect) {
                window.location.assign(data.redirect);
            }
        },

        cancel() {
            this.$el.close();
        },
    }
};
