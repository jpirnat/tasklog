import { ref, computed, useTemplateRef } from 'vue';

import Swal from 'sweetalert2';

export default {
    name: 'edit-sprint-modal',
    emits: ['sprint-task-edited'],
    setup(props, ctx) {
        const sprintTask = ref({
            id: 0,
            sprintId: 0,
        });
        const sprints = ref([]);

        const rootElement = useTemplateRef('root');
        const showModal = function(theSprintTask, theSprints) {
            sprintTask.value = {
                id: theSprintTask.id,
                sprintId: theSprintTask.sprintId,
            };
            sprints.value = theSprints;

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
            const response = await fetch(`/sprint-tasks/${sprintTask.value.id}/edit-sprint`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    sprintId: sprintTask.value.sprintId,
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

            if (data.sprintTaskEdited) {
                rootElement.value.close();
                ctx.emit('sprint-task-edited');
            }
        };

        const cancel = function() {
            rootElement.value.close();
        };

        return {
            showModal, // Used externally.
            sprintTask,
            sprints,
            isSaveDisabled,
            save,
            cancel,
        };
    },
    template: `
        <dialog class="tasklog-dialog" ref="root">
            <div class="tasklog-dialog__title">Edit Sprint Task</div>
            <div class="tasklog-dialog__content">
                <label class="edit-sprint-task__block">
                    <span class="edit-sprint-task__label">Sprint:</span>
                    <select class="edit-sprint-task__input" name="sprintId"
                        v-model.number="sprintTask.sprintId"
                        @keyup.enter="save"
                    >
                        <option v-for="s in sprints" :key="s.id" :value="s.id">
                            Sprint #{{ s.id }} - From {{ s.beginText }} to {{ s.endText }}
                        </option>
                    </select>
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
