export default {
    name: 'add-task-modal',
    data() {
        return {
            task: {
                project: '',
                category: '',
                name: '',
                pointsEstimated: 0,
                notes: '',
            },
        };
    },
    computed: {
        isSaveDisabled() {
            return !this.task.name;
        },
    },
    template: `
        <dialog class="tasklog-dialog">
            <div class="tasklog-dialog__title">Add Task</div>
            <div class="tasklog-dialog__content">
                <label class="add-task__block">
                    <span class="add-task__label">Project:</span>
                    <input type="text" class="add-task__input" name="project"
                        v-model.trim="task.project"
                    />
                </label>

                <label class="add-task__block">
                    <span class="add-task__label">Category:</span>
                    <input type="text" class="add-task__input" name="category"
                        v-model.trim="task.category"
                    />
                </label>

                <label class="add-task__block--name">
                    <span>Task:</span>
                    <textarea class="add-task__input--name" name="name"
                        v-model.trim="task.name"
                        autocomplete="off"
                    ></textarea>
                </label>

                <label class="add-task__block">
                    <span class="add-task__label">Points:</span>
                    <div class="add-task__points">
                        <input type="number" class="add-task__input--points" name="pointsEstimated"
                            min="0" step="1" max="255"
                            v-model.number="task.pointsEstimated"
                        />
                        <button type="button" class="tasklog-button" @click="setPoints(1)">1</button>
                        <button type="button" class="tasklog-button" @click="setPoints(3)">3</button>
                        <button type="button" class="tasklog-button" @click="setPoints(9)">9</button>
                    </div>
                </label>

                <label class="add-task__block--notes">
                    <span>Notes:</span>
                    <textarea class="add-task__input--notes" name="notes"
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
                name: '',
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

            this.loading = true;
            const response = await fetch('/tasks/add', {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    project: this.task.project,
                    category: this.task.category,
                    name: this.task.name,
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
