const { ref, computed, useTemplateRef } = Vue;

export default {
    name: 'add-sprint-modal',
    emits: ['sprint-added'],
    setup(props, ctx) {
        const sprint = ref({
            begin: '',
            end: '',
            notesBefore: '',
        });

        const rootElement = useTemplateRef('root');
        const showModal = function(defaultBegin, defaultEnd) {
            sprint.value = {
                begin: defaultBegin,
                end: defaultEnd,
                notesBefore: '',
            };

            rootElement.value.showModal();
        };

        const isLoading = ref(false);
        const isSaveDisabled = computed(() => {
            return !sprint.value.begin || !sprint.value.end || isLoading.value;
        });

        const save = async function() {
            if (isSaveDisabled.value) {
                return;
            }

            isLoading.value = true;
            const response = await fetch('/sprints/add', {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    begin: sprint.value.begin,
                    end: sprint.value.end,
                    notesBefore: sprint.value.notesBefore,
                }),
            })
            .then(response => response.json());
            isLoading.value = false;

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
                rootElement.value.close();
                ctx.emit('sprint-added');
            }
        };

        const cancel = function() {
            rootElement.value.close();
        };

        return {
            showModal, // Used externally.
            sprint,
            isSaveDisabled,
            save,
            cancel,
        };
    },
    template: `
        <dialog class="tasklog-dialog" ref="root">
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
};
