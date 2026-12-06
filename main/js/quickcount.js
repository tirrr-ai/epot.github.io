
const DONUT_CONFIG = {
  VIEW_WIDTH: 560,
  VIEW_HEIGHT: 400,
  CENTER_X: 280,
  CENTER_Y: 200,
  RADIUS: 110,
  STROKE_WIDTH: 72,
  LABEL_RADIUS_X: 194,
  LABEL_RADIUS_Y: 174,
  UPDATE_INTERVAL_MS: 600000
};

const DONUT_CIRCUMFERENCE = 2 * Math.PI * DONUT_CONFIG.RADIUS;

const STATIC_QC_SEGMENTS = [
  { key: 'paslon_1', label: 'Paslon 1', jumlah: 0, persentase: 0, isBelumMemilih: false },
  { key: 'paslon_2', label: 'Paslon 2', jumlah: 0, persentase: 0, isBelumMemilih: false },
  { key: 'paslon_3', label: 'Paslon 3', jumlah: 0, persentase: 0, isBelumMemilih: false },
  { key: 'golput', label: 'golput', jumlah: 0, persentase: 100, isBelumMemilih: true }
];

let liveQcSegments = STATIC_QC_SEGMENTS;

async function fetchQuickCountData() {
  try {
    const res = await fetch('backend/ambil_hasil.php', { cache: 'no-store' });
    if (!res.ok) throw new Error('HTTP ' + res.status);
    const json = await res.json();
    if (json.status === 'success' && Array.isArray(json.data)) {
      liveQcSegments = json.data;
      renderDonutChart();
    } else {
      throw new Error('Data Error');
    }
  } catch (err) {
    console.error('Gagal', err);
    renderDonutChart();
  }
}
const ANONIM_COLOR_POOL = [
  '#3b73ac',
  '#125b88',
  '#1f97dc',
  '#c6f1ff'
];

let colorRotationIntervalInstance = null;
let activeColorMap = {};
let activeLabelMap = {};
let activePaslonOrder = [];
let activeDonutSegmentIndex = -1;
let outsideClickListener = null;

function shuffleArray(arr) {
  const copy = arr.slice();
  for (let i = copy.length - 1; i > 0; i--) {
    const j = Math.floor(Math.random() * (i + 1));
    const temp = copy[i];
    copy[i] = copy[j];
    copy[j] = temp;
  }
  return copy;
}

function randomizeQuickCountColors() {
  const shuffledColors = shuffleArray(ANONIM_COLOR_POOL);
  activeColorMap = {
    paslon_1: shuffledColors[0],
    paslon_2: shuffledColors[1],
    paslon_3: shuffledColors[2],
    belum_memilih: shuffledColors[3]
  };
  activeLabelMap = {
    paslon_1: '?',
    paslon_2: '?',
    paslon_3: '?'
  };
  activePaslonOrder = shuffleArray(['paslon_1', 'paslon_2', 'paslon_3']);
  renderDonutChart();
}

function refreshQuickCount() {
  randomizeQuickCountColors();
  fetchQuickCountData();
}

function initQuickCount() {
  refreshQuickCount();
  if (colorRotationIntervalInstance) {
    clearInterval(colorRotationIntervalInstance);
  }
  colorRotationIntervalInstance = setInterval(refreshQuickCount, DONUT_CONFIG.UPDATE_INTERVAL_MS);
}

function renderDonutChart() {
  const svgElement = document.getElementById('donutSvgChart');
  if (!svgElement) return;

  if (!activeColorMap.paslon_1) {
    randomizeQuickCountColors();
    return;
  }

  const paslonSegments = [];
  const otherSegments = [];

  liveQcSegments.forEach(function (seg, idx) {
    const assignedColor = activeColorMap[seg.key] || ANONIM_COLOR_POOL[idx % ANONIM_COLOR_POOL.length];
    const displayLabel = seg.isBelumMemilih ? seg.label : activeLabelMap[seg.key];
    const item = Object.assign({}, seg, { color: assignedColor, displayLabel: displayLabel });
    if (seg.isBelumMemilih) {
      otherSegments.push(item);
    } else {
      paslonSegments.push(item);
    }
  });

  paslonSegments.sort(function (a, b) {
    return activePaslonOrder.indexOf(a.key) - activePaslonOrder.indexOf(b.key);
  });

  const segments = paslonSegments.concat(otherSegments);

  let totalPercent = 0;
  segments.forEach(function (seg) {
    totalPercent += Math.max(0, seg.persentase);
  });
  if (totalPercent <= 0) totalPercent = 100;

  let accumulatedRatio = 0;
  let circlesHtml = '';
  const labelItems = [];

  segments.forEach(function (segment, index) {
    const ratio = segment.persentase / totalPercent;
    const strokeDash = ratio * DONUT_CIRCUMFERENCE;
    const currentOffset = -(accumulatedRatio * DONUT_CIRCUMFERENCE);
    const formattedPct = Number(segment.persentase.toFixed(1)) + '%';

    circlesHtml += '<circle ';
    circlesHtml += '  class="donut-segment" ';
    circlesHtml += '  id="donut-segment-' + index + '" ';
    circlesHtml += '  cx="' + DONUT_CONFIG.CENTER_X + '" ';
    circlesHtml += '  cy="' + DONUT_CONFIG.CENTER_Y + '" ';
    circlesHtml += '  r="' + DONUT_CONFIG.RADIUS + '" ';
    circlesHtml += '  transform="rotate(-90 ' + DONUT_CONFIG.CENTER_X + ' ' + DONUT_CONFIG.CENTER_Y + ')" ';
    circlesHtml += '  stroke="' + segment.color + '" ';
    circlesHtml += '  stroke-dasharray="' + strokeDash.toFixed(2) + ' ' + DONUT_CIRCUMFERENCE.toFixed(2) + '" ';
    circlesHtml += '  stroke-dashoffset="' + currentOffset.toFixed(2) + '" ';
    circlesHtml += '  role="button" ';
    circlesHtml += '  tabindex="0" ';
    circlesHtml += '  aria-label="' + segment.displayLabel + ': ' + formattedPct + '" ';
    circlesHtml += '/>';

    if (segment.persentase > 0) {
      const midRatio = accumulatedRatio + (ratio / 2);
      const angleRad = (midRatio * 2 * Math.PI) - (Math.PI / 2);
      labelItems.push({
        index: index,
        label: segment.displayLabel,
        percentText: formattedPct,
        angle: angleRad
      });
    }

    accumulatedRatio += ratio;
  });

  const minAngleGap = 0.36;
  for (let i = 1; i < labelItems.length; i++) {
    if (labelItems[i].angle - labelItems[i - 1].angle < minAngleGap) {
      labelItems[i].angle = labelItems[i - 1].angle + minAngleGap;
    }
  }

  let labelsHtml = '';
  labelItems.forEach(function (item) {
    const lx = DONUT_CONFIG.CENTER_X + Math.cos(item.angle) * DONUT_CONFIG.LABEL_RADIUS_X;
    const ly = DONUT_CONFIG.CENTER_Y + Math.sin(item.angle) * DONUT_CONFIG.LABEL_RADIUS_Y;

    labelsHtml += '<text class="qc-external-label" id="qc-label-' + item.index + '" x="' + lx.toFixed(1) + '" y="' + (ly - 7).toFixed(1) + '">';
    labelsHtml += '  <tspan x="' + lx.toFixed(1) + '" dy="0">' + item.label + '</tspan>';
    labelsHtml += '  <tspan x="' + lx.toFixed(1) + '" dy="20">' + item.percentText + '</tspan>';
    labelsHtml += '</text>';
  });

  svgElement.innerHTML = circlesHtml + labelsHtml;
  activeDonutSegmentIndex = -1;
  attachDonutSegmentListeners(segments);
}

function attachDonutSegmentListeners(segments) {
  const svgElement = document.getElementById('donutSvgChart');

  function highlightSegment(index) {
    activeDonutSegmentIndex = index;
    segments.forEach(function (_, i) {
      const circleEl = document.getElementById('donut-segment-' + i);
      const labelEl = document.getElementById('qc-label-' + i);
      if (circleEl) {
        if (i === index) {
          circleEl.classList.add('active-segment');
          circleEl.style.opacity = '1';
        } else {
          circleEl.classList.remove('active-segment');
          circleEl.style.opacity = '0.68';
        }
      }
      if (labelEl) {
        labelEl.style.opacity = (i === index) ? '1' : '0.65';
      }
    });
  }

  function resetToDefault() {
    activeDonutSegmentIndex = -1;
    segments.forEach(function (_, i) {
      const circleEl = document.getElementById('donut-segment-' + i);
      const labelEl = document.getElementById('qc-label-' + i);
      if (circleEl) {
        circleEl.classList.remove('active-segment');
        circleEl.style.opacity = '1';
      }
      if (labelEl) {
        labelEl.style.opacity = '1';
      }
    });
  }

  segments.forEach(function (_, index) {
    const circle = document.getElementById('donut-segment-' + index);
    if (!circle) return;

    circle.addEventListener('mouseenter', function () {
      highlightSegment(index);
    });
    circle.addEventListener('mouseleave', resetToDefault);
    circle.addEventListener('click', function (e) {
      e.stopPropagation();
      activeDonutSegmentIndex === index ? resetToDefault() : highlightSegment(index);
    });
    circle.addEventListener('touchstart', function (e) {
      e.stopPropagation();
      activeDonutSegmentIndex === index ? resetToDefault() : highlightSegment(index);
    }, { passive: true });
  });

  if (svgElement) {
    if (outsideClickListener) {
      document.removeEventListener('click', outsideClickListener);
    }
    outsideClickListener = function (e) {
      if (!svgElement.contains(e.target) && activeDonutSegmentIndex !== -1) {
        resetToDefault();
      }
    };
    document.addEventListener('click', outsideClickListener);
  }
}

document.addEventListener('DOMContentLoaded', initQuickCount);

window.QuickCountVisualizer = {
  initQuickCount: initQuickCount,
  randomizeQuickCountColors: randomizeQuickCountColors
};