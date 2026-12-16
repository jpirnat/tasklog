export default {
    name: 'edit-points-estimated-modal',
    data() {
        return {
            task: {
                id: 0,
                pointsEstimated: 0,
            },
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
                        <button type="button" class="tasklog-button" @click="setPoints(1)">1</button>
                        <button type="button" class="tasklog-button" @click="setPoints(3)">3</button>
                        <button type="button" class="tasklog-button" @click="setPoints(9)">9</button>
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

            if (data.redirect) {
                window.location.assign(data.redirect);
            }
        },

        cancel() {
            this.$el.close();
        },
    }
};
