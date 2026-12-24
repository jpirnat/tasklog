export default {
    name: 'edit-description-modal',
    emits: ['taskEdited'],
    data() {
        return {
            task: {
                id: 0,
                description: '',
            },
        };
    },
    computed: {
        isSaveDisabled() {
            return !this.task.description;
        },
    },
    template: `
        <dialog class="tasklog-dialog">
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
    methods: {
        showModal(task) {
            this.task = {
                id: task.id,
                description: task.description,
            };

            this.$el.showModal();
        },

        async save() {
            if (this.isSaveDisabled) {
                return;
            }

            const response = await fetch(`/tasks/${this.task.id}/edit-description`, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    description: this.task.description,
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
