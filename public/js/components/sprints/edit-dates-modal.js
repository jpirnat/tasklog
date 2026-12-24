export default {
    name: 'edit-dates-modal',
    emits: ['sprintEdited'],
    data() {
        return {
            sprint: {
                id: 0,
                begin: '',
                end: '',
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
            <div class="tasklog-dialog__title">Edit Sprint</div>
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
                begin: sprint.begin,
                end: sprint.end,
            };

            this.$el.showModal();
        },

        async save() {
            if (this.isSaveDisabled) {
                return;
            }

            const response = await fetch(`/sprints/${this.sprint.id}/edit-dates`, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    begin: this.sprint.begin,
                    end: this.sprint.end,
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

            if (data.sprintEdited) {
                this.$el.close();
                this.$emit('sprintEdited');
            }
        },

        cancel() {
            this.$el.close();
        },
    }
};
