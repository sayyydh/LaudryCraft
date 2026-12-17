function drawRevenueChart(canvas, data) {
  if (!canvas) return;
  const ctx = canvas.getContext('2d');
  const rect = canvas.getBoundingClientRect();
  const dpr = window.devicePixelRatio || 1;
  canvas.width = rect.width * dpr;
  canvas.height = rect.height * dpr;
  ctx.scale(dpr, dpr);
  const width = rect.width;
  const height = rect.height;
  const pad = { left: 58, right: 12, top: 16, bottom: 30 };
  const values = data.map(item => Number(item.total));
  const max = Math.max(...values, 1);
  ctx.clearRect(0, 0, width, height);
  ctx.font = '11px DM Sans, Arial';
  ctx.textAlign = 'right';
  ctx.textBaseline = 'middle';
  ctx.strokeStyle = '#e6eae3';
  ctx.fillStyle = '#71807a';
  ctx.lineWidth = 1;
  for (let i = 0; i <= 4; i++) {
    const y = pad.top + ((height - pad.top - pad.bottom) * i / 4);
    ctx.beginPath();
    ctx.moveTo(pad.left, y);
    ctx.lineTo(width - pad.right, y);
    ctx.stroke();
    const label = max - (max * i / 4);
    ctx.fillText(label >= 1000000 ? `${(label / 1000000).toFixed(1)} jt` : `${Math.round(label / 1000)} rb`, pad.left - 8, y);
  }
  const chartWidth = width - pad.left - pad.right;
  const chartHeight = height - pad.top - pad.bottom;
  const points = values.map((value, index) => ({
    x: pad.left + (chartWidth * index / Math.max(values.length - 1, 1)),
    y: pad.top + chartHeight - (value / max * chartHeight)
  }));
  ctx.beginPath();
  ctx.moveTo(points[0].x, height - pad.bottom);
  points.forEach(point => ctx.lineTo(point.x, point.y));
  ctx.lineTo(points[points.length - 1].x, height - pad.bottom);
  ctx.closePath();
  ctx.fillStyle = 'rgba(237,193,90,.16)';
  ctx.fill();
  ctx.beginPath();
  points.forEach((point, index) => index ? ctx.lineTo(point.x, point.y) : ctx.moveTo(point.x, point.y));
  ctx.strokeStyle = '#19443f';
  ctx.lineWidth = 3;
  ctx.stroke();
  points.forEach((point, index) => {
    ctx.beginPath();
    ctx.arc(point.x, point.y, 4, 0, Math.PI * 2);
    ctx.fillStyle = '#edc15a';
    ctx.fill();
    ctx.strokeStyle = '#19443f';
    ctx.lineWidth = 2;
    ctx.stroke();
    ctx.fillStyle = '#71807a';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'top';
    const date = data[index].tanggal;
    ctx.fillText(date ? String(date).slice(8,10) : String(index + 1), point.x, height - 20);
  });
}

document.addEventListener('DOMContentLoaded', () => {
  const canvas = document.getElementById('revenueChart');
  if (canvas && window.REVENUE_DATA) {
    drawRevenueChart(canvas, window.REVENUE_DATA);
    window.addEventListener('resize', () => drawRevenueChart(canvas, window.REVENUE_DATA));
  }

  const menu = document.getElementById('menuButton');
  const sidebar = document.getElementById('sidebar');
  menu?.addEventListener('click', () => sidebar?.classList.toggle('open'));

  document.querySelectorAll('[data-table-search]').forEach(input => {
    input.addEventListener('input', () => {
      const table = document.getElementById(input.dataset.tableSearch);
      table?.querySelectorAll('tbody tr').forEach(row => {
        row.hidden = !row.textContent.toLowerCase().includes(input.value.toLowerCase());
      });
    });
  });

  const weight = document.getElementById('weightInput');
  const service = document.getElementById('serviceSelect');
  const preview = document.getElementById('totalPreview');
  const updatePreview = () => {
    if (!weight || !service || !preview) return;
    const option = service.options[service.selectedIndex];
    const price = Number(option?.dataset.price || 0);
    preview.textContent = 'Rp ' + Math.round((Number(weight.value) || 0) * price).toLocaleString('id-ID');
  };
  weight?.addEventListener('input', updatePreview);
  service?.addEventListener('change', updatePreview);

  setTimeout(() => document.querySelector('.toast')?.remove(), 4000);
});
