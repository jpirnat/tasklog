export default {
    name: 'edit-project-modal',
    emits: ['entryEdited'],
    data() {
        return {
            entry: {
                id: 0,
                project: '',
            },
        };
    },
    template: `
        <dialog class="tasklog-dialog">
            <div class="tasklog-dialog__title">Edit Entry</div>
            <div class="tasklog-dialog__content">
                <label class="edit-entry__block">
                    <span class="edit-entry__label">Project:</span>
                    <input type="text" class="edit-entry__input" name="project"
                        maxlength="255"
                        v-model.trim="entry.project"
                    />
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
        showModal(entry) {
            this.entry = {
                id: entry.id,
                project: entry.project,
            };

            this.$el.showModal();
        },

        async save() {
            const response = await fetch(`/daily/${this.entry.id}/edit-project`, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    project: this.entry.project,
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

            if (data.entryEdited) {
                this.$el.close();
                this.$emit('entryEdited');
            }
        },

        cancel() {
            this.$el.close();
        },
    }
};
