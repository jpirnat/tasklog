export default {
    name: 'edit-date-completed-modal',
    emits: ['sprintTaskEdited'],
    data() {
        return {
            sprintTask: {
                id: 0,
                dateCompleted: '',
                addEntry: true,
            },
            showAddEntry: true,
        };
    },
    computed: {
        isSaveDisabled() {
            return !this.sprintTask.dateCompleted && this.sprintTask.addEntry;
        },
    },
    template: `
        <dialog class="tasklog-dialog">
            <div class="tasklog-dialog__title">Edit Sprint Task</div>
            <div class="tasklog-dialog__content">
                <label class="edit-sprint-task__block--date">
                    <span class="edit-sprint-task__label--date">Date Completed:</span>
                    <input type="date" class="edit-sprint-task__input--date" name="dateCompleted"
                        v-model="sprintTask.dateCompleted"
                    />
                </label>

                <label class="edit-sprint-task__block--entry" v-if="showAddEntry">
                    <input type="checkbox" name="addEntry"
                        v-model="sprintTask.addEntry"
                    />
                    <span>Add Daily Entry</span>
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
        showModal(sprintTask) {
            const now = new Date();
            const year = now.getFullYear();
            const month = String(now.getMonth() + 1).padStart(2, '0');
            const day = String(now.getDate()).padStart(2, '0');
            const date = `${year}-${month}-${day}`;

            this.sprintTask = {
                id: sprintTask.id,
                dateCompleted: sprintTask.dateCompleted ? sprintTask.dateCompleted : date,
                addEntry: !sprintTask.dateCompleted,
            };
            this.showAddEntry = !sprintTask.dateCompleted;

            this.$el.showModal();
        },

        async save() {
            if (this.isSaveDisabled) {
                return;
            }

            const response = await fetch(`/sprint-tasks/${this.sprintTask.id}/edit-date-completed`, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    dateCompleted: this.sprintTask.dateCompleted,
                    addEntry: this.sprintTask.addEntry,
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
