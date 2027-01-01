import { ref, computed, useTemplateRef } from 'vue';

import Swal from 'sweetalert2';

export default {
    name: 'edit-date-modal',
    emits: ['entry-edited'],
    setup(props, ctx) {
        const entry = ref({
            id: 0,
            date: '',
        });

        const rootElement = useTemplateRef('root');
        const showModal = function(theEntry) {
            entry.value = {
                id: theEntry.id,
                date: theEntry.date,
            };

            rootElement.value.showModal();
        };

        const isLoading = ref(false);
        const isSaveDisabled = computed(() => {
            return !entry.value.date || isLoading.value;
        });

        const save = async function() {
            if (isSaveDisabled.value) {
                return;
            }

            isLoading.value = true;
            const response = await fetch(`/daily/${entry.value.id}/edit-date`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    date: entry.value.date,
                }),
            });
            const json = await response.json();
            isLoading.value = false;

            if (!json.data) {
                return;
            }

            const data = json.data;

            if (data.message) {
                await Swal.fire({
                    text: data.message,
                    target: rootElement.value,
                });
            }

            if (data.entryEdited) {
                rootElement.value.close();
                ctx.emit('entry-edited');
            }
        };

        const cancel = function() {
            rootElement.value.close();
        };

        return {
            showModal, // Used externally.
            entry,
            isSaveDisabled,
            save,
            cancel,
        };
    },
    template: `
        <dialog class="tasklog-dialog" ref="root">
            <div class="tasklog-dialog__title">Edit Entry</div>
            <div class="tasklog-dialog__content">
                <label class="edit-entry__block">
                    <span class="edit-entry__label">Date:</span>
                    <input type="date" class="edit-entry__input--date" name="date" required
                        v-model="entry.date"
                        @keyup.enter="save"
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
};
