import { ref, computed, useTemplateRef } from 'vue';

import Swal from 'sweetalert2';

export default {
    name: 'edit-points-estimated-modal',
    emits: ['task-edited'],
    setup(props, ctx) {
        const task = ref({
            id: 0,
            pointsEstimated: 0,
        });
        const pointsDefaults = [1, 3, 9];

        const rootElement = useTemplateRef('root');
        const showModal = function(theTask) {
            task.value = {
                id: theTask.id,
                pointsEstimated: theTask.pointsEstimated,
            };

            rootElement.value.showModal();
        };

        const setPoints = function(pointsEstimated) {
            task.value.pointsEstimated = pointsEstimated;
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
            const response = await fetch(`/tasks/${task.value.id}/edit-points-estimated`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    pointsEstimated: task.value.pointsEstimated,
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

            if (data.taskEdited) {
                rootElement.value.close();
                ctx.emit('task-edited');
            }
        }

        const cancel = function() {
            rootElement.value.close();
        };

        return {
            showModal, // Used externally.
            task,
            pointsDefaults,
            setPoints,
            isSaveDisabled,
            save,
            cancel,
        };
    },
    template: `
        <dialog class="tasklog-dialog" ref="root">
            <div class="tasklog-dialog__title">Edit Task</div>
            <div class="tasklog-dialog__content">
                <label class="edit-task__block">
                    <span class="edit-task__label">Points:</span>
                    <div class="edit-task__points">
                        <input type="number" class="edit-task__input--points" name="pointsEstimated"
                            min="0" step="1" max="255"
                            v-model.number="task.pointsEstimated"
                            @keyup.enter="save"
                        />
                        <button type="button" class="tasklog-button"
                            v-for="p in pointsDefaults" :key="p" @click="setPoints(p)"
                        >{{ p }}</button>
                    </div>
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
