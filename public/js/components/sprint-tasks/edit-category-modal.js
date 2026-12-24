export default {
    name: 'edit-category-modal',
    emits: ['sprintTaskEdited'],
    data() {
        return {
            sprintTask: {
                id: 0,
                category: '',
            },
        };
    },
    template: `
        <dialog class="tasklog-dialog">
            <div class="tasklog-dialog__title">Edit Sprint Task</div>
            <div class="tasklog-dialog__content">
                <label class="edit-sprint-task__block">
                    <span class="edit-sprint-task__label">Category:</span>
                    <input type="text" class="edit-sprint-task__input" name="category"
                        maxlength="255"
                        v-model.trim="sprintTask.category"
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
        showModal(sprintTask) {
            this.sprintTask = {
                id: sprintTask.id,
                category: sprintTask.category,
            };

            this.$el.showModal();
        },

        async save() {
            const response = await fetch(`/sprint-tasks/${this.sprintTask.id}/edit-category`, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    category: this.sprintTask.category,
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

            if (data.sprintTaskEdited) {
                this.$el.close();
                this.$emit('sprintTaskEdited');
            }
        },

        cancel() {
            this.$el.close();
        },
    }
};
