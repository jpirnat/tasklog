export default {
    name: 'edit-points-estimated-modal',
    emits: ['sprintTaskEdited'],
    data() {
        return {
            sprintTask: {
                id: 0,
                pointsEstimated: 0,
            },
            pointsDefaults: [1, 3, 9],
        };
    },
    template: `
        <dialog class="tasklog-dialog">
            <div class="tasklog-dialog__title">Edit Sprint Task</div>
            <div class="tasklog-dialog__content">
                <label class="edit-sprint-task__block">
                    <span class="edit-sprint-task__label">Points:</span>
                    <div class="edit-sprint-task__points">
                        <input type="number" class="edit-sprint-task__input--points" name="pointsEstimated"
                            min="0" step="1" max="255"
                            v-model.number="sprintTask.pointsEstimated"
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
        showModal(sprintTask) {
            this.sprintTask = {
                id: sprintTask.id,
                pointsEstimated: sprintTask.pointsEstimated,
            };

            this.$el.showModal();
        },

        setPoints(pointsEstimated) {
            this.sprintTask.pointsEstimated = pointsEstimated;
        },

        async save() {
            const response = await fetch(`/sprint-tasks/${this.sprintTask.id}/edit-points-estimated`, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    pointsEstimated: this.sprintTask.pointsEstimated,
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
