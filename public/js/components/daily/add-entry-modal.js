export default {
    name: 'add-entry-modal',
    data() {
        return {
            entry: {
                date: '',
                project: '',
                category: '',
                description: '',
            },
        };
    },
    computed: {
        isSaveDisabled() {
            return !this.entry.date || !this.entry.description;
        },
    },
    template: `
        <dialog class="tasklog-dialog">
            <div class="tasklog-dialog__title">Add Entry</div>
            <div class="tasklog-dialog__content">
                <label class="edit-entry__block">
                    <span class="edit-entry__label">Date:</span>
                    <input type="date" class="edit-entry__input--date" name="date" required
                        v-model="entry.date"
                    />
                </label>

                <label class="edit-entry__block">
                    <span class="edit-entry__label">Project:</span>
                    <input type="text" class="edit-entry__input" name="project"
                        maxlength="255"
                        v-model.trim="entry.project"
                    />
                </label>

                <label class="edit-entry__block">
                    <span class="edit-entry__label">Category:</span>
                    <input type="text" class="edit-entry__input" name="category"
                        maxlength="255"
                        v-model.trim="entry.category"
                    />
                </label>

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
        showModal() {
            const now = new Date();
            const year = now.getFullYear();
            const month = String(now.getMonth() + 1).padStart(2, '0');
            const day = String(now.getDate()).padStart(2, '0');
            const date = `${year}-${month}-${day}`;

            this.entry = {
                date: date,
                project: '',
                category: '',
                description: '',
            };

            this.$el.showModal();
        },

        async save() {
            if (this.isSaveDisabled) {
                return;
            }

            const response = await fetch('/daily/add', {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    date: this.entry.date,
                    project: this.entry.project,
                    category: this.entry.category,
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

            if (data.redirect) {
                window.location.assign(data.redirect);
            }
        },

        cancel() {
            this.$el.close();
        },
    }
};
