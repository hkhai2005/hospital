/**
 * ClinicCare - Chuyển chế độ xem Lịch khám (Bảng / Ngày / Tuần / Tháng)
 */
document.addEventListener('DOMContentLoaded', () => {
  const buttons = document.querySelectorAll('[data-appt-view-btn]');
  const panes = document.querySelectorAll('[data-appt-view-pane]');
  if (!buttons.length || !panes.length) return;

  const activate = (viewName) => {
    buttons.forEach((btn) => btn.classList.toggle('active', btn.dataset.apptViewBtn === viewName));
    panes.forEach((pane) => pane.classList.toggle('d-none', pane.dataset.apptViewPane !== viewName));
  };

  buttons.forEach((btn) => {
    btn.addEventListener('click', () => activate(btn.dataset.apptViewBtn));
  });
});
