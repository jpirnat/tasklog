export default {
    name: 'edit-points-estimated-modal',
    emits: ['taskEdited'],
    data() {
        return {
            task: {
                id: 0,
                pointsEstimated: 0,
            },
            pointsDefaults: [1, 3, 9],
        };
    },
    template: `
        <dialog class="tasklog-dialog">
            <div class="tasklog-dialog__title">Edit Task</div>
            <div class="tasklog-dialog__content">
                <label class="edit-task__block">
                    <span class="edit-task__label">Points:</span>
                    <div class="edit-task__points">
                        <input type="number" class="edit-task__input--points" name="pointsEstimated"
                            min="0" step="1" max="255"
                            v-model.number="task.pointsEstimated"
                        />
                        <button type="button" class="tasklog-button"
                            v-for="p in pointsDefaults" :key="p" @click="setPoints(p)"
                        >{{ p }}</button>
                    </div>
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
                pointsEstimated: task.pointsEstimated,
            };

            this.$el.showModal();
        },

        setPoints(pointsEstimated) {
            this.task.pointsEstimated = pointsEstimated;
        },

        async save() {
            const response = await fetch(`/tasks/${this.task.id}/edit-points-estimated`, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    pointsEstimated: this.task.pointsEstimated,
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
