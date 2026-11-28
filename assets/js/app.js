/**
 * ClinicCare - Tương tác giao diện dùng chung
 */
document.addEventListener('DOMContentLoaded', () => {
  // 1. Mobile Admin Sidebar Toggle
  const sidebar = document.getElementById('adminSidebar');
  const backdrop = document.getElementById('sidebarBackdrop');
  const toggleButtons = document.querySelectorAll('[data-sidebar-toggle]');

  const closeSidebar = () => {
    sidebar?.classList.remove('show');
    backdrop?.classList.remove('show');
  };

  toggleButtons.forEach((btn) => {
    btn.addEventListener('click', () => {
      sidebar?.classList.toggle('show');
      backdrop?.classList.toggle('show');
    });
  });

  backdrop?.addEventListener('click', closeSidebar);

  // 2. Auto-dismiss Flash Toasts after 4.5s
  document.querySelectorAll('.cc-toast').forEach((toast) => {
    const closeBtn = toast.querySelector('[data-toast-close]');
    const dismiss = () => {
      toast.style.opacity = '0';
      toast.style.transform = 'translateX(16px)';
      toast.style.transition = 'all 0.25s ease';
      setTimeout(() => toast.remove(), 260);
    };
    closeBtn?.addEventListener('click', dismiss);
    setTimeout(dismiss, 4500);
  });

  // 3. Reusable Confirm Modal Binder
  const confirmModalEl = document.getElementById('ccConfirmModal');
  if (confirmModalEl && typeof bootstrap !== 'undefined') {
    const confirmModal = new bootstrap.Modal(confirmModalEl);
    const titleEl = confirmModalEl.querySelector('[data-confirm-title]');
    const msgEl = confirmModalEl.querySelector('[data-confirm-message]');
    const formEl = confirmModalEl.querySelector('[data-confirm-form]');
    const submitBtn = confirmModalEl.querySelector('[data-confirm-submit]');
    const idInput = confirmModalEl.querySelector('[data-confirm-id]');
    const actionInput = confirmModalEl.querySelector('[data-confirm-intent]');

    document.querySelectorAll('[data-confirm]').forEach((trigger) => {
      trigger.addEventListener('click', (e) => {
        e.preventDefault();
        titleEl.textContent = trigger.dataset.confirmTitle || 'Xác nhận thao tác';
        msgEl.textContent = trigger.dataset.confirmMessage || 'Bạn có chắc chắn muốn thực hiện thao tác này?';
        if (formEl && trigger.dataset.confirmAction) {
          formEl.setAttribute('action', trigger.dataset.confirmAction);
        }
        if (idInput) {
          idInput.value = trigger.dataset.confirmId || '';
        }
        if (actionInput) {
          actionInput.value = trigger.dataset.confirmIntent || '';
        }
        const variant = trigger.dataset.confirmVariant || 'danger';
        submitBtn.className = 'btn btn-' + variant;
        submitBtn.textContent = trigger.dataset.confirmBtn || 'Xác nhận';
        confirmModal.show();
      });
    });
  }

  // 4. Password Visibility Toggle
  document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const targetId = btn.dataset.togglePassword;
      const input = document.getElementById(targetId);
      if (!input) return;
      const isPassword = input.type === 'password';
      input.type = isPassword ? 'text' : 'password';
      const icon = btn.querySelector('i');
      if (icon) {
        icon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
      }
    });
  });

  // 5. Avatar File Preview on Create/Edit Forms
  document.querySelectorAll('[data-avatar-input]').forEach((input) => {
    input.addEventListener('change', () => {
      const file = input.files?.[0];
      const preview = document.getElementById(input.dataset.avatarPreview || 'avatarPreview');
      if (file && preview) {
        const reader = new FileReader();
        reader.onload = (ev) => {
          preview.src = ev.target.result;
        };
        reader.readAsDataURL(file);
      }
    });
  });
});

/**
 * Helper hiển thị Toast động từ JavaScript (cho tương tác Phase 2 & AJAX Phase 5/6)
 */
window.showClinicToast = function (type, message) {
  let container = document.getElementById('ccToastContainer');
  if (!container) {
    container = document.createElement('div');
    container.id = 'ccToastContainer';
    container.className = 'cc-toast-container';
    document.body.appendChild(container);
  }
  const icons = {
    success: 'bi-check-circle-fill text-success',
    danger: 'bi-exclamation-triangle-fill text-danger',
    warning: 'bi-exclamation-circle-fill text-warning',
    info: 'bi-info-circle-fill text-primary',
  };
  const el = document.createElement('div');
  el.className = `cc-toast cc-toast-${type}`;
  el.innerHTML = `
    <i class="bi ${icons[type] || icons.info} fs-5 mt-1"></i>
    <div class="flex-grow-1">${message}</div>
    <button type="button" class="btn-close btn-sm" aria-label="Đóng"></button>
  `;
  container.appendChild(el);
  const dismiss = () => el.remove();
  el.querySelector('.btn-close')?.addEventListener('click', dismiss);
  setTimeout(dismiss, 4000);
};
