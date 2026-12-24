export default {
    name: 'edit-date-modal',
    emits: ['entryEdited'],
    data() {
        return {
            entry: {
                id: 0,
                date: '',
            },
        };
    },
    computed: {
        isSaveDisabled() {
            return !this.entry.date;
        },
    },
    template: `
        <dialog class="tasklog-dialog">
            <div class="tasklog-dialog__title">Edit Entry</div>
            <div class="tasklog-dialog__content">
                <label class="edit-entry__block">
                    <span class="edit-entry__label">Date:</span>
                    <input type="date" class="edit-entry__input--date" name="date" required
                        v-model="entry.date"
                    />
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
                date: entry.date,
            };

            this.$el.showModal();
        },

        async save() {
            if (this.isSaveDisabled) {
                return;
            }

            const response = await fetch(`/daily/${this.entry.id}/edit-date`, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    date: this.entry.date,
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
