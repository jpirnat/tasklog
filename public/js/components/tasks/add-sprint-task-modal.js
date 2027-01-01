import { ref, computed, useTemplateRef } from 'vue';

import Swal from 'sweetalert2';

export default {
    name: 'add-sprint-task-modal',
    emits: ['sprint-task-added'],
    setup(props, ctx) {
        const sprintTask = ref({
            sprintId: 0,
            taskId: 0,
        });
        const sprints = ref([]);

        const rootElement = useTemplateRef('root');
        const showModal = function(theSprintTask, theSprints) {
            sprintTask.value = {
                sprintId: 0,
                taskId: theSprintTask.taskId,
            };
            sprints.value = theSprints;

            rootElement.value.showModal();
        };

        const isLoading = ref(false);
        const isSaveDisabled = computed(() => {
            return !sprintTask.value.sprintId || isLoading.value;
        });

        const save = async function() {
            if (isSaveDisabled.value) {
                return;
            }

            isLoading.value = true;
            const response = await fetch(`/sprint-tasks/add`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    sprintId: sprintTask.value.sprintId,
                    taskId: sprintTask.value.taskId,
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

            if (data.sprintTaskAdded) {
                rootElement.value.close();
                ctx.emit('sprint-task-added');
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
            <div class="tasklog-dialog__title">Add Sprint Task</div>
            <div class="tasklog-dialog__content">
                <label class="edit-task__block">
                    <span class="edit-task__label">Sprint:</span>
                    <select class="edit-task__input" name="sprintId"
                        v-model.number="sprintTask.sprintId"
                        @keyup.enter="save"
                    >
                        <option disabled :value="0">Choose a sprint</option>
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
