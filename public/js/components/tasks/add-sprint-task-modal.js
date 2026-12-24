export default {
    name: 'add-sprint-task-modal',
    emits: ['sprintTaskAdded'],
    data() {
        return {
            sprintTask: {
                sprintId: 0,
                taskId: 0,
            },
            sprints: [],
        };
    },
    computed: {
        isSaveDisabled() {
            return !this.sprintTask.sprintId;
        },
    },
    template: `
        <dialog class="tasklog-dialog">
            <div class="tasklog-dialog__title">Add Sprint Task</div>
            <div class="tasklog-dialog__content">
                <label class="edit-task__block">
                    <span class="edit-task__label">Sprint:</span>
                    <select class="edit-task__input" name="sprintId"
                        v-model.number="sprintTask.sprintId"
                    >
                        <option disabled :value="0">Choose a sprint</option>
                        <option v-for="s in sprints" :key="s.id" :value="s.id">
                            Sprint #{{ s.id }} - From {{ s.beginText }} to {{ s.endText }}
                        </option>
                    </select>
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
        showModal(sprintTask, sprints) {
            this.sprintTask = {
                sprintId: 0,
                taskId: sprintTask.taskId,
            };
            this.sprints = sprints;

            this.$el.showModal();
        },

        async save() {
            if (this.isSaveDisabled) {
                return;
            }

            const response = await fetch(`/sprint-tasks/add`, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    sprintId: this.sprintTask.sprintId,
                    taskId: this.sprintTask.taskId,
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

            if (data.sprintTaskAdded) {
                this.$el.close();
                this.$emit('sprintTaskAdded');
            }
        },

        cancel() {
            this.$el.close();
        },
    }
};
