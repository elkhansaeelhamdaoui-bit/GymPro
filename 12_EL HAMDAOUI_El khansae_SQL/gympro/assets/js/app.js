const chart = document.getElementById('revenueChart');
if (chart && window.Chart) {
  new Chart(chart, {
    type: 'bar',
    data: {
      labels: JSON.parse(chart.dataset.labels || '[]'),
      datasets: [{
        label: 'Revenus EUR',
        data: JSON.parse(chart.dataset.values || '[]'),
        backgroundColor: ['#00e676', '#3498db', '#ffa502'],
        borderRadius: 6
      }]
    },
    options: {
      plugins: { legend: { display: false } },
      scales: {
        x: { ticks: { color: '#c0c0d0' }, grid: { color: '#222230' } },
        y: { ticks: { color: '#c0c0d0' }, grid: { color: '#222230' } }
      }
    }
  });
}

const select = document.getElementById('seanceSelect');
const hint = document.getElementById('placesHint');
function updatePlacesHint() {
  if (!select || !hint) return;
  const left = Number(select.selectedOptions[0]?.dataset.left || 0);
  hint.textContent = left > 0 ? `${left} place(s) disponible(s)` : 'Seance complete';
  hint.className = left > 0 ? 'hint ok' : 'hint danger';
}
if (select) {
  select.addEventListener('change', updatePlacesHint);
  updatePlacesHint();
}

const qrCanvas = document.getElementById('qrCanvas');
if (qrCanvas && window.QRCode) {
  QRCode.toCanvas(qrCanvas, qrCanvas.dataset.code, { width: 188, margin: 1 });
}

function printQr() {
  const card = document.getElementById('qrCard');
  const win = window.open('', '_blank');
  win.document.write(`<html><head><title>QR GymPro</title><style>body{font-family:Arial;text-align:center;padding:30px}.qr-card{display:inline-block;border:1px solid #222;padding:24px}canvas{display:block;margin:16px auto}</style></head><body>${card.outerHTML}<script>window.print()<\/script></body></html>`);
  win.document.close();
}

function downloadQr() {
  const link = document.createElement('a');
  link.download = 'gympro-qr.png';
  link.href = document.getElementById('qrCanvas').toDataURL('image/png');
  link.click();
}

