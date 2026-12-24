export default {
    name: 'edit-category-modal',
    emits: ['entryEdited'],
    data() {
        return {
            entry: {
                id: 0,
                category: '',
            },
        };
    },
    template: `
        <dialog class="tasklog-dialog">
            <div class="tasklog-dialog__title">Edit Entry</div>
            <div class="tasklog-dialog__content">
                <label class="edit-entry__block">
                    <span class="edit-entry__label">Category:</span>
                    <input type="text" class="edit-entry__input" name="category"
                        maxlength="255"
                        v-model.trim="entry.category"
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
                category: entry.category,
            };

            this.$el.showModal();
        },

        async save() {
            const response = await fetch(`/daily/${this.entry.id}/edit-category`, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    category: this.entry.category,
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
