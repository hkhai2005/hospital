/**
 * ClinicCare - Chart.js Renderer cho Admin Dashboard & Báo cáo thống kê
 */
document.addEventListener('DOMContentLoaded', () => {
  if (typeof Chart === 'undefined' || !window.CC_CHART_DATA) return;

  const data = window.CC_CHART_DATA;
  Chart.defaults.font.family = "'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif";
  Chart.defaults.color = '#64748B';

  // 1. Biểu đồ lượt khám theo tháng
  const monthlyCtx = document.getElementById('monthlyAppointmentsChart');
  if (monthlyCtx) {
    new Chart(monthlyCtx, {
      type: 'bar',
      data: {
        labels: data.months || [],
        datasets: [
          {
            label: 'Lượt khám',
            data: data.monthly_appointments || [],
            backgroundColor: '#2563EB',
            borderRadius: 8,
            maxBarThickness: 38,
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
          y: { beginAtZero: true, grid: { color: '#F1F5F9' }, border: { display: false } },
          x: { grid: { display: false }, border: { display: false } },
        },
      },
    });
  }

  // 2. Biểu đồ phân loại trạng thái lịch khám
  const statusCtx = document.getElementById('statusBreakdownChart');
  if (statusCtx) {
    new Chart(statusCtx, {
      type: 'doughnut',
      data: {
        labels: data.status_labels || [],
        datasets: [
          {
            data: data.status_counts || [],
            backgroundColor: ['#F59E0B', '#2563EB', '#0284C7', '#16A34A', '#DC2626', '#94A3B8'],
            borderWidth: 2,
            borderColor: '#FFFFFF',
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '66%',
        plugins: {
          legend: {
            position: 'bottom',
            labels: { usePointStyle: true, padding: 14, font: { size: 12 } },
          },
        },
      },
    });
  }

  // 3. Biểu đồ bệnh nhân mới theo tháng
  const patientsCtx = document.getElementById('newPatientsChart');
  if (patientsCtx) {
    new Chart(patientsCtx, {
      type: 'line',
      data: {
        labels: data.months || [],
        datasets: [
          {
            label: 'Bệnh nhân mới',
            data: data.monthly_patients || [],
            borderColor: '#0D9488',
            backgroundColor: 'rgba(13, 148, 136, 0.12)',
            fill: true,
            tension: 0.35,
            pointRadius: 4,
            pointBackgroundColor: '#0D9488',
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
          y: { beginAtZero: true, grid: { color: '#F1F5F9' }, border: { display: false } },
          x: { grid: { display: false }, border: { display: false } },
        },
      },
    });
  }

  // 4. Báo cáo: Lượt khám theo chuyên khoa
  const specCtx = document.getElementById('bySpecialtyChart');
  if (specCtx) {
    new Chart(specCtx, {
      type: 'bar',
      data: {
        labels: data.by_specialty_labels || [],
        datasets: [
          {
            label: 'Số lượt khám',
            data: data.by_specialty_counts || [],
            backgroundColor: '#2563EB',
            borderRadius: 6,
            maxBarThickness: 28,
          },
        ],
      },
      options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
          x: { beginAtZero: true, grid: { color: '#F1F5F9' }, border: { display: false } },
          y: { grid: { display: false }, border: { display: false } },
        },
      },
    });
  }

  // 5. Báo cáo: Lượt khám theo bác sĩ
  const docCtx = document.getElementById('byDoctorChart');
  if (docCtx) {
    new Chart(docCtx, {
      type: 'bar',
      data: {
        labels: data.by_doctor_labels || [],
        datasets: [
          {
            label: 'Số lượt khám',
            data: data.by_doctor_counts || [],
            backgroundColor: '#0D9488',
            borderRadius: 6,
            maxBarThickness: 28,
          },
        ],
      },
      options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
          x: { beginAtZero: true, grid: { color: '#F1F5F9' }, border: { display: false } },
          y: { grid: { display: false }, border: { display: false } },
        },
      },
    });
  }
});
