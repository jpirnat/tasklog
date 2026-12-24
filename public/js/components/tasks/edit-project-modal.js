export default {
    name: 'edit-project-modal',
    emits: ['taskEdited'],
    data() {
        return {
            task: {
                id: 0,
                project: '',
            },
        };
    },
    template: `
        <dialog class="tasklog-dialog">
            <div class="tasklog-dialog__title">Edit Task</div>
            <div class="tasklog-dialog__content">
                <label class="edit-task__block">
                    <span class="edit-task__label">Project:</span>
                    <input type="text" class="edit-task__input" name="project"
                        maxlength="255"
                        v-model.trim="task.project"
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
                project: task.project,
            };

            this.$el.showModal();
        },

        async save() {
            const response = await fetch(`/tasks/${this.task.id}/edit-project`, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    project: this.task.project,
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
