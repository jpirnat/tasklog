export default {
    name: 'edit-notes-after-modal',
    data() {
        return {
            sprint: {
                id: 0,
                notesAfterMd: '',
            },
        };
    },
    template: `
        <dialog class="tasklog-dialog">
            <div class="tasklog-dialog__title">Edit Sprint</div>
            <div class="tasklog-dialog__content">
                <label class="edit-sprint__block--notes">
                    <span>Notes (After):</span>
                    <textarea class="edit-sprint__input--notes" name="notesAfterMd"
                        v-model.trim="sprint.notesAfterMd"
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
        showModal(sprint) {
            this.sprint = {
                id: sprint.id,
                notesAfterMd: sprint.notesAfterMd,
            };

            this.$el.showModal();
        },

        async save() {
            this.loading = true;
            const response = await fetch(`/sprints/${this.sprint.id}/edit-notes-after-md`, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    notesAfterMd: this.sprint.notesAfterMd,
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
