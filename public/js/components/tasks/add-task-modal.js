export default {
    name: 'add-task-modal',
    data() {
        return {
            task: {
                project: '',
                category: '',
                description: '',
                pointsEstimated: 0,
                notes: '',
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
            <div class="tasklog-dialog__title">Add Task</div>
            <div class="tasklog-dialog__content">
                <label class="edit-task__block">
                    <span class="edit-task__label">Project:</span>
                    <input type="text" class="edit-task__input" name="project"
                        maxlength="255"
                        v-model.trim="task.project"
                    />
                </label>

                <label class="edit-task__block">
                    <span class="edit-task__label">Category:</span>
                    <input type="text" class="edit-task__input" name="category"
                        maxlength="255"
                        v-model.trim="task.category"
                    />
                </label>

                <label class="edit-task__block--description">
                    <span>Description:</span>
                    <textarea class="edit-task__input--description" name="description" required
                        maxlength="255"
                        v-model.trim="task.description"
                        autocomplete="off"
                    ></textarea>
                </label>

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

                <label class="edit-task__block--notes">
                    <span>Notes:</span>
                    <textarea class="edit-task__input--notes" name="notes"
                        v-model.trim="task.notes"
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
        showModal() {
            this.task = {
                project: '',
                category: '',
                description: '',
                pointsEstimated: 0,
                notes: '',
            };

            this.$el.showModal();
        },

        setPoints(pointsEstimated) {
            this.task.pointsEstimated = pointsEstimated;
        },

        async save() {
            if (this.isSaveDisabled) {
                return;
            }

            const response = await fetch('/tasks/add', {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    project: this.task.project,
                    category: this.task.category,
                    description: this.task.description,
                    pointsEstimated: this.task.pointsEstimated,
                    notes: this.task.notes,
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
