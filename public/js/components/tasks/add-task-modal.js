import { ref, computed, useTemplateRef } from 'vue';

import Swal from 'sweetalert2';

export default {
    name: 'add-task-modal',
    emits: ['task-added'],
    setup(props, ctx) {
        const task = ref({
            project: '',
            category: '',
            description: '',
            pointsEstimated: 0,
            notes: '',
        });
        const pointsDefaults = [1, 3, 9];

        const rootElement = useTemplateRef('root');
        const showModal = function() {
            task.value = {
                project: '',
                category: '',
                description: '',
                pointsEstimated: 0,
                notes: '',
            };

            rootElement.value.showModal();
        };

        const setPoints = function(pointsEstimated) {
            task.value.pointsEstimated = pointsEstimated;
        };

        const isLoading = ref(false);
        const isSaveDisabled = computed(() => {
            return !task.value.description || isLoading.value;
        });

        const save = async function() {
            if (isSaveDisabled.value) {
                return;
            }

            isLoading.value = true;
            const response = await fetch('/tasks/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    project: task.value.project,
                    category: task.value.category,
                    description: task.value.description,
                    pointsEstimated: task.value.pointsEstimated,
                    notes: task.value.notes,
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

            if (data.taskAdded) {
                rootElement.value.close();
                ctx.emit('task-added');
            }
        };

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
            <div class="tasklog-dialog__title">Add Task</div>
            <div class="tasklog-dialog__content">
                <label class="edit-task__block">
                    <span class="edit-task__label">Project:</span>
                    <input type="text" class="edit-task__input" name="project"
                        maxlength="255"
                        v-model.trim="task.project"
                        @keyup.enter="save"
                    />
                </label>

                <label class="edit-task__block">
                    <span class="edit-task__label">Category:</span>
                    <input type="text" class="edit-task__input" name="category"
                        maxlength="255"
                        v-model.trim="task.category"
                        @keyup.enter="save"
                    />
                </label>

                <label class="edit-task__block--description">
                    <span>Description:</span>
                    <textarea class="edit-task__input--description" name="description" required
                        maxlength="255" autocomplete="off"
                        v-model.trim="task.description"
                    ></textarea>
                </label>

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

                <label class="edit-task__block--notes">
                    <span>Notes:</span>
                    <textarea class="edit-task__input--notes" name="notes"
                        v-model.trim="task.notes"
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
