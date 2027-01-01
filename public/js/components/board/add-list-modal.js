import { ref, computed, useTemplateRef } from 'vue';

import Swal from 'sweetalert2';

export default {
    name: 'add-list-modal',
    emits: ['list-added'],
    setup(props, ctx) {
        const list = ref({
            projectId: 0,
            name: '',
            category: '',
        });

        const rootElement = useTemplateRef('root');
        const showModal = function(projectId) {
            list.value = {
                projectId: projectId,
                name: '',
                category: '',
            };

            rootElement.value.showModal();
        };

        const isLoading = ref(false);
        const isSaveDisabled = computed(() => {
            return !list.value.name || !list.value.category || isLoading.value;
        });

        const save = async function() {
            if (isSaveDisabled.value) {
                return;
            }

            isLoading.value = true;
            const response = await fetch('/lists/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    projectId: list.value.projectId,
                    name: list.value.name,
                    category: list.value.category,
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

            if (data.listAdded) {
                rootElement.value.close();
                ctx.emit('list-added');
            }
        };

        const cancel = function() {
            rootElement.value.close();
        };

        return {
            showModal, // Used externally.
            list,
            isSaveDisabled,
            save,
            cancel,
        };
    },
    template: `
        <dialog class="tasklog-dialog" ref="root">
            <div class="tasklog-dialog__title">Add List</div>
            <div class="tasklog-dialog__content">
                <label class="edit-list__block">
                    <span class="edit-list__label">Name:</span>
                    <input type="text" class="edit-list__input" name="name"
                        maxlength="255" autocomplete="off"
                        v-model.trim="list.name"
                        @keyup.enter="save"
                    />
                </label>

                <label class="edit-list__block">
                    <span class="edit-list__label">Category:</span>
                    <input type="text" class="edit-list__input" name="category"
                        maxlength="255"
                        v-model.trim="list.category"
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
