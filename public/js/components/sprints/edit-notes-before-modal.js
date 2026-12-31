import { ref, computed, useTemplateRef } from 'vue';
import Swal from 'sweetalert2';

export default {
    name: 'edit-notes-before-modal',
    emits: ['sprint-edited'],
    setup(props, ctx) {
        const sprint = ref({
            id: 0,
            notesBeforeMd: '',
        });

        const rootElement = useTemplateRef('root');
        const showModal = function (theSprint) {
            sprint.value = {
                id: theSprint.id,
                notesBeforeMd: theSprint.notesBeforeMd,
            };

            rootElement.value.showModal();
        };

        const isLoading = ref(false);
        const isSaveDisabled = computed(() => {
            return isLoading.value;
        });

        const save = async function() {
            if (isSaveDisabled.value) {
                return;
            }

            isLoading.value = true;
            const response = await fetch(`/sprints/${sprint.value.id}/edit-notes-before-md`, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    notesBeforeMd: sprint.value.notesBeforeMd,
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
                <label class="edit-sprint__block--notes">
                    <span>Notes (Before):</span>
                    <textarea class="edit-sprint__input--notes" name="notesBeforeMd"
                        v-model.trim="sprint.notesBeforeMd"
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
