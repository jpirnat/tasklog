export default {
    name: 'edit-notes-before-modal',
    emits: ['sprintTaskEdited'],
    data() {
        return {
            sprintTask: {
                id: 0,
                notesBeforeMd: '',
            },
        };
    },
    template: `
        <dialog class="tasklog-dialog">
            <div class="tasklog-dialog__title">Edit Sprint Task</div>
            <div class="tasklog-dialog__content">
                <label class="edit-sprint-task__block--notes">
                    <span>Notes (Before):</span>
                    <textarea class="edit-sprint-task__input--notes" name="notesBeforeMd"
                        v-model.trim="sprintTask.notesBeforeMd"
                    ></textarea>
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
                notesBeforeMd: sprintTask.notesBeforeMd,
            };

            this.$el.showModal();
        },

        async save() {
            const response = await fetch(`/sprint-tasks/${this.sprintTask.id}/edit-notes-before-md`, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    notesBeforeMd: this.sprintTask.notesBeforeMd,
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
