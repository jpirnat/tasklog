export default {
    name: 'add-sprint-modal',
    emits: ['sprintAdded'],
    data() {
        return {
            sprint: {
                begin: '',
                end: '',
                notesBefore: '',
            },
        };
    },
    computed: {
        isSaveDisabled() {
            return !this.sprint.begin || !this.sprint.end;
        },
    },
    template: `
        <dialog class="tasklog-dialog">
            <div class="tasklog-dialog__title">Add Sprint</div>
            <div class="tasklog-dialog__content">
                <label class="edit-sprint__block">
                    <span class="edit-sprint__label">Begin:</span>
                    <input type="date" name="begin" class="edit-sprint__input--date" required
                        v-model="sprint.begin"
                    />
                </label>

                <label class="edit-sprint__block">
                    <span class="edit-sprint__label">End:</span>
                    <input type="date" name="end" class="edit-sprint__input--date" required
                        v-model="sprint.end"
                    />
                </label>

                <label class="edit-sprint__block--notes">
                    <span>Notes:</span>
                    <textarea class="edit-sprint__input--notes" name="notesBefore"
                        v-model.trim="sprint.notesBefore"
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
        showModal(defaultBegin, defaultEnd) {
            this.sprint = {
                begin: defaultBegin,
                end: defaultEnd,
                notesBefore: '',
            };

            this.$el.showModal();
        },

        async save() {
            if (this.isSaveDisabled) {
                return;
            }

            const response = await fetch('/sprints/add', {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    begin: this.sprint.begin,
                    end: this.sprint.end,
                    notesBefore: this.sprint.notesBefore,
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

            if (data.sprintAdded) {
                this.$el.close();
                this.$emit('sprintAdded');
            }
        },

        cancel() {
            this.$el.close();
        },
    }
};
