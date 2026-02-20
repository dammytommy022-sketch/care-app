document.addEventListener('alpine:init', () => {
    Alpine.data('residentDetail', () => ({
        tab: 'overview',
        openCarePlan: false,
        openActivity: false,
        openLog: false,
        openEdit: false,
    }));
});
