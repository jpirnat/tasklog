import { ref, computed, useTemplateRef } from 'vue';

import Swal from 'sweetalert2';

export default {
    name: 'add-project-modal',
    emits: ['project-added'],
    setup(props, ctx) {
        const project = ref({
            identifier: '',
            name: '',
        });

        const rootElement = useTemplateRef('root');
        const showModal = function() {
            project.value = {
                identifier: '',
                name: '',
            };

            rootElement.value.showModal();
        };

        const isLoading = ref(false);
        const isSaveDisabled = computed(() => {
            return !project.value.identifier || !project.value.name || isLoading.value;
        });

        const save = async function() {
            if (isSaveDisabled.value) {
                return;
            }

            isLoading.value = true;
            const response = await fetch('/projects/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    identifier: project.value.identifier,
                    name: project.value.name,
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

            if (data.projectAdded) {
                rootElement.value.close();
                ctx.emit('project-added');
            }
        };

        const cancel = function() {
            rootElement.value.close();
        };

        return {
            showModal, // Used externally.
            project,
            isSaveDisabled,
            save,
            cancel,
        };
    },
    template: `
        <dialog class="tasklog-dialog" ref="root">
            <div class="tasklog-dialog__title">Add Project</div>
            <div class="tasklog-dialog__content">
                <label class="edit-project__block">
                    <span class="edit-project__label">Identifier:</span>
                    <input type="text" class="edit-project__input" name="identifier"
                        maxlength="255"
                        v-model.trim="project.identifier"
                        @keyup.enter="save"
                    />
                </label>

                <label class="edit-project__block">
                    <span class="edit-project__label">Name:</span>
                    <input type="text" class="edit-project__input" name="name"
                        maxlength="255" autocomplete="off"
                        v-model.trim="project.name"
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
