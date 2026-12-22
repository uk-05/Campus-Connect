document.addEventListener('DOMContentLoaded', () => {
    // Mobile sidebar toggle
    const sidebar = document.getElementById('ccSidebar');
    const backdrop = document.getElementById('ccSidebarBackdrop');
    const toggleBtn = document.getElementById('ccSidebarToggle');

    if (sidebar && backdrop && toggleBtn) {
        const closeSidebar = () => {
            sidebar.classList.remove('open');
            backdrop.classList.remove('show');
        };

        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('open');
            backdrop.classList.toggle('show');
        });

        backdrop.addEventListener('click', closeSidebar);
    }

    // Auto-dismiss success alerts after 6 seconds
    document.querySelectorAll('.alert[data-auto-dismiss="true"]').forEach((alertEl) => {
        setTimeout(() => {
            if (window.bootstrap && window.bootstrap.Alert) {
                const bsAlert = window.bootstrap.Alert.getOrCreateInstance(alertEl);
                bsAlert.close();
            }
        }, 6000);
    });

    // Rejection reason mandatory toggle on status forms
    const statusSelect = document.getElementById('statusSelect');
    const rejectionGroup = document.getElementById('rejectionReasonGroup');
    const rejectionInput = document.getElementById('rejection_reason');

    if (statusSelect && rejectionGroup) {
        const syncRejectionVisibility = () => {
            const isRejected = statusSelect.value === 'Rejected';
            rejectionGroup.classList.toggle('d-none', !isRejected);
            if (rejectionInput) {
                rejectionInput.required = isRejected;
            }
        };

        statusSelect.addEventListener('change', syncRejectionVisibility);
        syncRejectionVisibility();
    }
});
