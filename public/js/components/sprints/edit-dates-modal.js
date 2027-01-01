import { ref, computed, useTemplateRef } from 'vue';

import Swal from 'sweetalert2';

export default {
    name: 'edit-dates-modal',
    emits: ['sprint-edited'],
    setup(props, ctx) {
        const sprint = ref({
            id: 0,
            begin: '',
            end: '',
        });

        const rootElement = useTemplateRef('root');
        const showModal = function(theSprint) {
            sprint.value = {
                id: theSprint.id,
                begin: theSprint.begin,
                end: theSprint.end,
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
            const response = await fetch(`/sprints/${sprint.value.id}/edit-dates`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    begin: sprint.value.begin,
                    end: sprint.value.end,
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

            if (data.sprintEdited) {
                rootElement.value.close();
                ctx.emit('sprint-edited');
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
            <div class="tasklog-dialog__title">Edit Sprint</div>
            <div class="tasklog-dialog__content">
                <label class="edit-sprint__block">
                    <span class="edit-sprint__label">Begin:</span>
                    <input type="date" name="begin" class="edit-sprint__input--date" required
                        v-model="sprint.begin"
                        @keyup.enter="save"
                    />
                </label>

                <label class="edit-sprint__block">
                    <span class="edit-sprint__label">End:</span>
                    <input type="date" name="end" class="edit-sprint__input--date" required
                        v-model="sprint.end"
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
