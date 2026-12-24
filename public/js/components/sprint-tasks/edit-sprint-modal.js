export default {
    name: 'edit-sprint-modal',
    emits: ['sprintTaskEdited'],
    data() {
        return {
            sprintTask: {
                id: 0,
                sprintId: 0,
            },
            sprints: [],
        };
    },
    template: `
        <dialog class="tasklog-dialog">
            <div class="tasklog-dialog__title">Edit Sprint Task</div>
            <div class="tasklog-dialog__content">
                <label class="edit-sprint-task__block">
                    <span class="edit-sprint-task__label">Sprint:</span>
                    <select class="edit-sprint-task__input" name="sprintId"
                        v-model.number="sprintTask.sprintId"
                    >
                        <option v-for="s in sprints" :key="s.id" :value="s.id">
                            Sprint #{{ s.id }} - From {{ s.beginText }} to {{ s.endText }}
                        </option>
                    </select>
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
        showModal(sprintTask, sprints) {
            this.sprintTask = {
                id: sprintTask.id,
                sprintId: sprintTask.sprintId,
            };
            this.sprints = sprints;

            this.$el.showModal();
        },

        async save() {
            const response = await fetch(`/sprint-tasks/${this.sprintTask.id}/edit-sprint`, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    sprintId: this.sprintTask.sprintId,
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
