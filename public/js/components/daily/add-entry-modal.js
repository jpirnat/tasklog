import { ref, computed, useTemplateRef } from 'vue';

import Swal from 'sweetalert2';

export default {
    name: 'add-entry-modal',
    emits: ['entry-added'],
    setup(props, ctx) {
        const now = new Date();
        const year = now.getFullYear();
        const month = String(now.getMonth() + 1).padStart(2, '0');
        const day = String(now.getDate()).padStart(2, '0');
        const date = `${year}-${month}-${day}`;

        const entry = ref({
            date: date,
            project: '',
            category: '',
            description: '',
        });

        const rootElement = useTemplateRef('root');
        const showModal = function() {
            entry.value.description = '';

            rootElement.value.showModal();
        };

        const isLoading = ref(false);
        const isSaveDisabled = computed(() => {
            return !entry.value.date || !entry.value.description || isLoading.value;
        });

        const save = async function () {
            if (isSaveDisabled.value) {
                return;
            }

            isLoading.value = true;
            const response = await fetch('/daily/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    date: entry.value.date,
                    project: entry.value.project,
                    category: entry.value.category,
                    description: entry.value.description,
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

            if (data.entryAdded) {
                rootElement.value.close();
                ctx.emit('entry-added');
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
        }
    },
    template: `
        <dialog class="tasklog-dialog" ref="root">
            <div class="tasklog-dialog__title">Add Entry</div>
            <div class="tasklog-dialog__content">
                <label class="edit-entry__block">
                    <span class="edit-entry__label">Date:</span>
                    <input type="date" class="edit-entry__input--date" name="date" required
                        v-model="entry.date"
                        @keyup.enter="save"
                    />
                </label>

                <label class="edit-entry__block">
                    <span class="edit-entry__label">Project:</span>
                    <input type="text" class="edit-entry__input" name="project"
                        maxlength="255"
                        v-model.trim="entry.project"
                        @keyup.enter="save"
                    />
                </label>

                <label class="edit-entry__block">
                    <span class="edit-entry__label">Category:</span>
                    <input type="text" class="edit-entry__input" name="category"
                        maxlength="255"
                        v-model.trim="entry.category"
                        @keyup.enter="save"
                    />
                </label>

                <label class="edit-entry__block--description">
                    <span>Description:</span>
                    <textarea class="edit-entry__input--description" name="description" required
                        maxlength="255" autocomplete="off"
                        v-model.trim="entry.description"
                        @keyup.enter="save"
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
