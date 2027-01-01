import { ref, computed, useTemplateRef } from 'vue';

import Swal from 'sweetalert2';

export default {
    name: 'edit-points-earned-modal',
    emits: ['sprint-task-edited'],
    setup(props, ctx) {
        const sprintTask = ref({
            id: 0,
            pointsEarned: 0,
        });
        const pointsDefaults = ref([1, 3, 9]);

        const rootElement = useTemplateRef('root');
        const showModal = function(theSprintTask) {
            sprintTask.value = {
                id: theSprintTask.id,
                pointsEarned: theSprintTask.pointsEarned,
            };

            pointsDefaults.value = [theSprintTask.pointsEstimated];
            [1, 3, 9].forEach(p => {
                if (!pointsDefaults.value.includes(p)) {
                    pointsDefaults.value.push(p);
                }
            });

            rootElement.value.showModal();
        };

        const setPoints = function(pointsEarned) {
            sprintTask.value.pointsEarned = pointsEarned;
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
            const response = await fetch(`/sprint-tasks/${sprintTask.value.id}/edit-points-earned`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    pointsEarned: sprintTask.value.pointsEarned,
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
            pointsDefaults,
            setPoints,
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
                    <span class="edit-sprint-task__label">Points:</span>
                    <div class="edit-sprint-task__points">
                        <input type="number" class="edit-sprint-task__input--points" name="pointsEarned"
                            min="0" step="1" max="255"
                            v-model.number="sprintTask.pointsEarned"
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
