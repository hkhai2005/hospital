/**
 * ClinicCare - Interactive 6-Step Patient Booking Wizard
 * Tách dữ liệu rõ ràng: Phase 2 dùng window.CC_BOOKING_DATA, Phase 6 chỉ cần đổi hàm fetchSlots sang Fetch API.
 */
document.addEventListener('DOMContentLoaded', () => {
  const wizard = document.getElementById('bookingWizard');
  if (!wizard || !window.CC_BOOKING_DATA) return;

  const { specialties, doctors, bookedMap, preselectedDoctorId } = window.CC_BOOKING_DATA;
  const state = {
    step: 1,
    specialtyId: null,
    doctorId: preselectedDoctorId || null,
    date: document.getElementById('bookingDateInput')?.value || '',
    slotStart: '',
    slotEnd: '',
    reason: '',
  };

  // Preselect doctor & specialty if opened from Doctor Detail page
  if (state.doctorId) {
    const doc = doctors.find((d) => Number(d.id) === Number(state.doctorId));
    if (doc) {
      state.specialtyId = Number(doc.specialty_id);
    }
  }

  const stepPanels = wizard.querySelectorAll('[data-step-panel]');
  const stepPills = wizard.querySelectorAll('[data-step-pill]');
  const doctorListEl = document.getElementById('bookingDoctorList');
  const slotGridEl = document.getElementById('bookingSlotGrid');
  const dateInput = document.getElementById('bookingDateInput');
  const reasonInput = document.getElementById('bookingReasonInput');

  const updateStepUI = () => {
    stepPanels.forEach((panel) => {
      panel.classList.toggle('d-none', Number(panel.dataset.stepPanel) !== state.step);
    });
    stepPills.forEach((pill) => {
      const n = Number(pill.dataset.stepPill);
      pill.classList.toggle('active', n === state.step);
      pill.classList.toggle('completed', n < state.step);
    });
    updateSummary();
  };

  const renderDoctors = () => {
    if (!doctorListEl) return;
    const filtered = doctors.filter(
      (d) => d.status === 'active' && (!state.specialtyId || Number(d.specialty_id) === Number(state.specialtyId))
    );
    if (filtered.length === 0) {
      doctorListEl.innerHTML = '<div class="col-12"><div class="alert alert-light border text-muted">Chưa có bác sĩ đang hoạt động thuộc chuyên khoa này.</div></div>';
      return;
    }
    doctorListEl.innerHTML = filtered
      .map((d) => {
        const isSelected = Number(state.doctorId) === Number(d.id);
        return `
        <div class="col-md-6">
          <div class="cc-select-card ${isSelected ? 'selected' : ''}" data-pick-doctor="${d.id}">
            <div class="d-flex align-items-center gap-3">
              <img src="${d.avatar_url}" alt="${d.full_name}" class="cc-avatar cc-avatar-lg">
              <div>
                <div class="fw-semibold text-dark">${d.degree} ${d.full_name}</div>
                <div class="small text-primary fw-medium">${d.specialty_name}</div>
                <div class="small text-muted">${d.experience_years} năm kinh nghiệm</div>
              </div>
            </div>
          </div>
        </div>`;
      })
      .join('');

    doctorListEl.querySelectorAll('[data-pick-doctor]').forEach((card) => {
      card.addEventListener('click', () => {
        state.doctorId = Number(card.dataset.pickDoctor);
        state.slotStart = '';
        state.slotEnd = '';
        renderDoctors();
        renderSlots();
      });
    });
  };

  const defaultSlots = [
    ['08:00', '08:30'], ['08:30', '09:00'], ['09:00', '09:30'], ['09:30', '10:00'],
    ['10:00', '10:30'], ['10:30', '11:00'], ['11:00', '11:30'],
    ['13:30', '14:00'], ['14:00', '14:30'], ['14:30', '15:00'],
    ['15:00', '15:30'], ['15:30', '16:00'], ['16:00', '16:30'], ['16:30', '17:00'],
  ];

  const renderSlots = () => {
    if (!slotGridEl) return;
    if (!state.doctorId || !state.date) {
      slotGridEl.innerHTML = '<div class="text-muted small">Vui lòng chọn bác sĩ và ngày khám để hiển thị khung giờ trống.</div>';
      return;
    }
    const key = `${state.doctorId}_${state.date}`;
    const busy = bookedMap[key] || [];
    slotGridEl.innerHTML = defaultSlots
      .map(([start, end]) => {
        const isBusy = busy.includes(start);
        const isSelected = state.slotStart === start;
        return `<button type="button" class="cc-slot-btn ${isSelected ? 'selected' : ''}" data-pick-slot="${start}" data-slot-end="${end}" ${isBusy ? 'disabled title="Khung giờ đã được đặt"' : ''}>
          ${start} - ${end}
        </button>`;
      })
      .join('');

    slotGridEl.querySelectorAll('[data-pick-slot]').forEach((btn) => {
      btn.addEventListener('click', () => {
        state.slotStart = btn.dataset.pickSlot;
        state.slotEnd = btn.dataset.slotEnd;
        renderSlots();
        updateSummary();
      });
    });
  };

  const updateSummary = () => {
    const spec = specialties.find((s) => Number(s.id) === Number(state.specialtyId));
    const doc = doctors.find((d) => Number(d.id) === Number(state.doctorId));

    const setText = (id, val) => {
      const el = document.getElementById(id);
      if (el) el.textContent = val || 'Chưa chọn';
    };
    setText('sumSpecialty', spec?.specialty_name);
    setText('sumDoctor', doc ? `${doc.degree} ${doc.full_name}` : '');
    setText('sumDate', state.date);
    setText('sumTime', state.slotStart ? `${state.slotStart} - ${state.slotEnd}` : '');
    setText('sumReason', state.reason);

    // Sync hidden form fields for POST submit
    const setVal = (id, val) => {
      const el = document.getElementById(id);
      if (el) el.value = val ?? '';
    };
    setVal('hiddenSpecialtyId', state.specialtyId || '');
    setVal('hiddenDoctorId', state.doctorId || '');
    setVal('hiddenDate', state.date || '');
    setVal('hiddenStartTime', state.slotStart || '');
    setVal('hiddenEndTime', state.slotEnd || '');
  };

  // Bind Step 1 Specialty Cards
  wizard.querySelectorAll('[data-pick-specialty]').forEach((card) => {
    if (Number(card.dataset.pickSpecialty) === Number(state.specialtyId)) {
      card.classList.add('selected');
    }
    card.addEventListener('click', () => {
      wizard.querySelectorAll('[data-pick-specialty]').forEach((c) => c.classList.remove('selected'));
      card.classList.add('selected');
      state.specialtyId = Number(card.dataset.pickSpecialty);
      state.doctorId = null;
      state.slotStart = '';
      state.slotEnd = '';
      renderDoctors();
      renderSlots();
      updateSummary();
    });
  });

  dateInput?.addEventListener('change', () => {
    state.date = dateInput.value;
    state.slotStart = '';
    state.slotEnd = '';
    renderSlots();
    updateSummary();
  });

  reasonInput?.addEventListener('input', () => {
    state.reason = reasonInput.value.trim();
    updateSummary();
  });

  // Next / Prev Buttons
  wizard.querySelectorAll('[data-next-step]').forEach((btn) => {
    btn.addEventListener('click', () => {
      if (state.step === 1 && !state.specialtyId) {
        window.showClinicToast('warning', 'Vui lòng chọn chuyên khoa trước khi tiếp tục.');
        return;
      }
      if (state.step === 2 && !state.doctorId) {
        window.showClinicToast('warning', 'Vui lòng chọn bác sĩ phụ trách.');
        return;
      }
      if (state.step === 3 && !state.date) {
        window.showClinicToast('warning', 'Vui lòng chọn ngày khám mong muốn.');
        return;
      }
      if (state.step === 4 && !state.slotStart) {
        window.showClinicToast('warning', 'Vui lòng chọn một khung giờ còn trống.');
        return;
      }
      if (state.step === 5 && !reasonInput?.value.trim()) {
        window.showClinicToast('warning', 'Vui lòng nhập lý do khám hoặc triệu chứng chính.');
        reasonInput?.focus();
        return;
      }
      state.reason = reasonInput?.value.trim() || state.reason;
      state.step = Math.min(6, state.step + 1);
      updateStepUI();
    });
  });

  wizard.querySelectorAll('[data-prev-step]').forEach((btn) => {
    btn.addEventListener('click', () => {
      state.step = Math.max(1, state.step - 1);
      updateStepUI();
    });
  });

  stepPills.forEach((pill) => {
    pill.addEventListener('click', () => {
      const target = Number(pill.dataset.stepPill);
      if (target < state.step) {
        state.step = target;
        updateStepUI();
      }
    });
  });

  renderDoctors();
  renderSlots();
  updateStepUI();
});
