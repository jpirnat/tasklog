export default {
    name: 'edit-notes-modal',
    emits: ['taskEdited'],
    data() {
        return {
            task: {
                id: 0,
                notesMd: '',
            },
        };
    },
    template: `
        <dialog class="tasklog-dialog">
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
                notesMd: task.notesMd,
            };

            this.$el.showModal();
        },

        async save() {
            const response = await fetch(`/tasks/${this.task.id}/edit-notes-md`, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    notesMd: this.task.notesMd,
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
