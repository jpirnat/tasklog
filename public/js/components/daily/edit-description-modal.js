export default {
    name: 'edit-description-modal',
    emits: ['entryEdited'],
    data() {
        return {
            entry: {
                id: 0,
                description: '',
            },
        };
    },
    computed: {
        isSaveDisabled() {
            return !this.entry.description;
        },
    },
    template: `
        <dialog class="tasklog-dialog">
            <div class="tasklog-dialog__title">Edit Entry</div>
            <div class="tasklog-dialog__content">
                <label class="edit-entry__block--description">
                    <span>Description:</span>
                    <textarea class="edit-entry__input--description" name="description" required
                        maxlength="255"
                        v-model.trim="entry.description"
                        autocomplete="off"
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
        showModal(entry) {
            this.entry = {
                id: entry.id,
                description: entry.description,
            };

            this.$el.showModal();
        },

        async save() {
            if (this.isSaveDisabled) {
                return;
            }

            const response = await fetch(`/daily/${this.entry.id}/edit-description`, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    description: this.entry.description,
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
