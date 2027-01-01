import { createApp, ref, useTemplateRef } from 'vue';

import AddListModal from './components/board/add-list-modal.js';
import AddProjectModal from './components/board/add-project-modal.js';

const app = createApp({
    components: {
        AddListModal,
        AddProjectModal,
    },
    setup() {
        const isFirstLoadComplete = ref(false);

        const projects = ref([]);

        const loadData = async function() {
            const response = await fetch('/data/board');
            const json = await response.json();

            if (!json.data) {
                return;
            }

            const data = json.data;

            isFirstLoadComplete.value = true;

            projects.value = data.projects;
        };
        loadData();

        const addListModal = useTemplateRef('add-list-modal');
        const showAddListModal = function(project) {
            addListModal.value.showModal(project.id);
        };

        const addProjectModal = useTemplateRef('add-project-modal');
        const showAddProjectModal = function() {
            addProjectModal.value.showModal();
        };

        return {
            isFirstLoadComplete,
            projects,
            showAddListModal,
            showAddProjectModal,
            loadData,
        };
    },
});

app.mount('#app');
