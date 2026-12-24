export default {
    name: 'edit-points-earned-modal',
    emits: ['sprintTaskEdited'],
    data() {
        return {
            sprintTask: {
                id: 0,
                pointsEarned: 0,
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
                        <input type="number" class="edit-sprint-task__input--points" name="pointsEarned"
                            min="0" step="1" max="255"
                            v-model.number="sprintTask.pointsEarned"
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
                pointsEarned: sprintTask.pointsEarned,
            };

            this.pointsDefaults = [sprintTask.pointsEstimated];
            [1, 3, 9].forEach(p => {
                if (!this.pointsDefaults.includes(p)) {
                    this.pointsDefaults.push(p);
                }
            });

            this.$el.showModal();
        },

        setPoints(pointsEarned) {
            this.sprintTask.pointsEarned = pointsEarned;
        },

        async save() {
            const response = await fetch(`/sprint-tasks/${this.sprintTask.id}/edit-points-earned`, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    pointsEarned: this.sprintTask.pointsEarned,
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
