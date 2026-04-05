document.addEventListener('DOMContentLoaded', () => {
  const toggleButton = document.querySelector('[data-sidebar-toggle]');
  const sidebar = document.getElementById('app-sidebar');

  if (toggleButton && sidebar) {
    toggleButton.addEventListener('click', () => {
      sidebar.classList.toggle('is-open');
    });
  }

  const suratType = document.querySelector('[data-surat-type]');
  const detailGroups = document.querySelectorAll('[data-detail-group]');

  const updateSuratDetailVisibility = () => {
    if (!suratType) return;

    detailGroups.forEach((group) => {
      group.classList.toggle('is-visible', group.getAttribute('data-detail-group') === suratType.value);
    });
  };

  if (suratType) {
    suratType.addEventListener('change', updateSuratDetailVisibility);
    updateSuratDetailVisibility();
  }
});
