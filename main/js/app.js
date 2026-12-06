let currentActiveSectionIndex = 0;
let sectionObserverInstance = null;

function getCandidatesFromDom() {
  const cards = document.querySelectorAll('#homeCandidatesGrid .candidate-card');
  const list = [];

  cards.forEach(function (card, idx) {
    const imgEl = card.querySelector('.photo-frame img');
    list.push({
      index: idx,
      label: card.getAttribute('data-label') || ('PASLON ' + (idx + 1)),
      nama: card.getAttribute('data-names') || '',
      slogan: card.getAttribute('data-slogan') || '',
      videoId: card.getAttribute('data-video') || '',
      visi: card.getAttribute('data-visi') || '',
      misi: card.getAttribute('data-misi') || '',
      fotoSrc: imgEl ? imgEl.getAttribute('src') : ''
    });
  });

  return list;
}

function buildVisiMisiHtml(candidate) {
  let html = '';

  if (candidate.visi) {
    html += '<div class="visi-block">';
    html += '  <h4 class="block-title">VISI</h4>';
    html += '  <p class="visi-desc">"' + candidate.visi + '"</p>';
    html += '</div>';
  }

  if (candidate.misi) {
    html += '<div class="misi-block">';
    html += '  <h4 class="block-title">MISI</h4>';
    const items = candidate.misi.split(';').map(function (s) { return s.trim(); }).filter(Boolean);
    if (items.length > 1) {
      html += '  <ul class="misi-list">';
      items.forEach(function (item, i) {
        html += '    <li><span class="misi-num">' + (i + 1) + '.</span> <span class="misi-desc">' + item + '</span></li>';
      });
      html += '  </ul>';
    } else {
      html += '  <p class="misi-desc">' + candidate.misi + '</p>';
    }
    html += '</div>';
  }

  return html;
}

function selectHomeCandidate(activeIdx) {
  const candidates = getCandidatesFromDom();
  if (!candidates[activeIdx]) return;

  stopAllYouTubeVideos();

  const grid = document.getElementById('homeCandidatesGrid');
  const detailContainer = document.getElementById('inlineDetailContainer');
  if (!grid || !detailContainer) return;

  const activePaslon = candidates[activeIdx];

  grid.style.display = 'none';
  detailContainer.style.display = 'flex';

  let leftHtml = '';
  leftHtml += '<div class="inline-active-card">';
  leftHtml += '  <div class="photo-frame">';
  leftHtml += '    <img src="' + activePaslon.fotoSrc + '" alt="' + activePaslon.label + '">';
  leftHtml += '  </div>';
  leftHtml += '  <div style="width: 100%;">';
  leftHtml += '    <h3 class="card-label">' + activePaslon.label + '</h3>';
  leftHtml += '    <p class="card-names">' + activePaslon.nama + '</p>';
  if (activePaslon.slogan) {
    leftHtml += '    <p class="card-slogan">"' + activePaslon.slogan + '"</p>';
  }
  leftHtml += '    <button type="button" class="card-btn-close" onclick="window.App.closeHomeCandidateDetail()">Kembali</button>';
  leftHtml += '  </div>';
  leftHtml += '</div>';

  let centerHtml = '';
  centerHtml += '<div class="inline-visi-panel" id="inlineCenterPanel">';
  centerHtml += '  <div class="visi-panel-header" role="tablist">';
  centerHtml += '    <button type="button" class="visi-header-tab active" id="inlineTabVisi" role="tab" aria-selected="true" onclick="window.App.showInlineVisiMisi(' + activeIdx + ')">';
  centerHtml += '      <span>VISI & MISI</span>';
  centerHtml += '    </button>';
  centerHtml += '    <button type="button" class="visi-header-tab" id="inlineTabOrasi" role="tab" aria-selected="false" onclick="window.App.showInlineOrasiVideo(' + activeIdx + ')">';
  centerHtml += '      <span>VIDEO ORASI</span>';
  centerHtml += '    </button>';
  centerHtml += '  </div>';
  centerHtml += '  <div class="visi-panel-body" id="inlinePanelBody">';
  centerHtml += buildVisiMisiHtml(activePaslon);
  centerHtml += '  </div>';
  centerHtml += '</div>';

  let rightHtml = '';
  rightHtml += '<div class="inline-dock">';

  candidates.forEach(function (otherPaslon, oIdx) {
    if (oIdx === activeIdx) return;

    rightHtml += '<div class="dock-card" onclick="window.App.selectHomeCandidate(' + oIdx + ')" title="Beralih ke ' + otherPaslon.label + '">';
    rightHtml += '  <div class="dock-photo">';
    rightHtml += '    <img src="' + otherPaslon.fotoSrc + '" alt="' + otherPaslon.label + '">';
    rightHtml += '  </div>';
    rightHtml += '  <div class="dock-label">' + otherPaslon.label + '</div>';
    rightHtml += '  <div class="dock-names">' + otherPaslon.nama + '</div>';
    rightHtml += '  <div class="dock-action-hint">Beralih →</div>';
    rightHtml += '</div>';
  });

  rightHtml += '</div>';

  detailContainer.innerHTML = leftHtml + centerHtml + rightHtml;
}

function showInlineOrasiVideo(activeIdx) {
  const candidates = getCandidatesFromDom();
  const activePaslon = candidates[activeIdx];
  if (!activePaslon) return;

  stopAllYouTubeVideos();

  const centerPanel = document.getElementById('inlineCenterPanel');
  const tabVisi = document.getElementById('inlineTabVisi');
  const tabOrasi = document.getElementById('inlineTabOrasi');
  const bodyEl = document.getElementById('inlinePanelBody');

  if (centerPanel && !centerPanel.style.height) {
    centerPanel.style.height = centerPanel.offsetHeight + 'px';
  }

  if (tabVisi) {
    tabVisi.classList.remove('active');
    tabVisi.setAttribute('aria-selected', 'false');
  }
  if (tabOrasi) {
    tabOrasi.classList.add('active');
    tabOrasi.setAttribute('aria-selected', 'true');
  }

  if (bodyEl) {
    bodyEl.classList.remove('video-mode');
    void bodyEl.offsetWidth;
    bodyEl.classList.add('video-mode');
    bodyEl.innerHTML =
      '<div class="inline-orasi-video-frame">' +
      '  <iframe ' +
      '    src="https://www.youtube-nocookie.com/embed/' + activePaslon.videoId + '?enablejsapi=1&controls=1&rel=0&autoplay=1" ' +
      '    title="Orasi ' + activePaslon.label + '" ' +
      '    referrerpolicy="strict-origin-when-cross-origin" ' +
      '    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" ' +
      '    allowfullscreen>' +
      '  </iframe>' +
      '</div>';
    fitInlineOrasiVideo();
  }
}

function fitInlineOrasiVideo() {
  const bodyEl = document.getElementById('inlinePanelBody');
  const frameEl = bodyEl && bodyEl.querySelector('.inline-orasi-video-frame');
  if (!bodyEl || !frameEl) return;

  const availableHeight = Math.max(0, bodyEl.clientHeight - 4);
  const maxWidth = Math.min(bodyEl.clientWidth, availableHeight * 16 / 9);
  frameEl.style.width = maxWidth + 'px';
}

function showInlineVisiMisi(activeIdx) {
  const candidates = getCandidatesFromDom();
  const activePaslon = candidates[activeIdx];
  if (!activePaslon) return;

  stopAllYouTubeVideos();

  const centerPanel = document.getElementById('inlineCenterPanel');
  const tabVisi = document.getElementById('inlineTabVisi');
  const tabOrasi = document.getElementById('inlineTabOrasi');
  const bodyEl = document.getElementById('inlinePanelBody');

  if (tabVisi) {
    tabVisi.classList.add('active');
    tabVisi.setAttribute('aria-selected', 'true');
  }
  if (tabOrasi) {
    tabOrasi.classList.remove('active');
    tabOrasi.setAttribute('aria-selected', 'false');
  }
  if (centerPanel) centerPanel.style.height = '';

  if (bodyEl) {
    bodyEl.classList.remove('video-mode');
    void bodyEl.offsetWidth;
    bodyEl.innerHTML = buildVisiMisiHtml(activePaslon);
  }
}

function closeHomeCandidateDetail() {
  stopAllYouTubeVideos();
  const grid = document.getElementById('homeCandidatesGrid');
  const detailContainer = document.getElementById('inlineDetailContainer');

  if (grid) grid.style.display = 'grid';
  if (detailContainer) {
    detailContainer.style.display = 'none';
    detailContainer.innerHTML = '';
  }
}

function stopAllYouTubeVideos() {
  const iframes = document.querySelectorAll('.inline-orasi-video-frame iframe');
  iframes.forEach(function (iframe) {
    try {
      iframe.contentWindow.postMessage('{"event":"command","func":"pauseVideo","args":""}', '*');
    } catch (err) {
    }
  });
}

function goToSection(targetIndex) {
  const sections = document.querySelectorAll('.snap-section');
  if (!sections || !sections[targetIndex]) return;

  const prevIndex = currentActiveSectionIndex;
  stopAllYouTubeVideos();

  if (window.PhotoGallery && typeof window.PhotoGallery.getActiveInstance === 'function') {
    const gallery = window.PhotoGallery.getActiveInstance();
    if (gallery) {
      if (targetIndex === 2 && prevIndex !== 2) {
        gallery.setProgress(0, true);
      } else if (prevIndex === 2 && targetIndex !== 2) {
        setTimeout(function () {
          if (currentActiveSectionIndex !== 2) {
            gallery.setProgress(0, true);
          }
        }, 420);
      }
    }
  }

  sections[targetIndex].scrollIntoView({ behavior: 'smooth' });
  updatePaginationDots(targetIndex);
}

function updatePaginationDots(activeIndex) {
  const dotButtons = document.querySelectorAll('.dot-item');
  dotButtons.forEach(function (dot, idx) {
    if (idx === activeIndex) {
      dot.classList.add('active');
    } else {
      dot.classList.remove('active');
    }
  });
  currentActiveSectionIndex = activeIndex;
}

function initSectionObserver() {
  const snapContainer = document.getElementById('snapContainer');
  const sections = document.querySelectorAll('.snap-section');
  if (!snapContainer || sections.length === 0) return;

  if (sectionObserverInstance) {
    sectionObserverInstance.disconnect();
  }

  sectionObserverInstance = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        const index = parseInt(entry.target.id.replace('sec-', ''), 10);
        if (!isNaN(index) && index !== currentActiveSectionIndex) {
          stopAllYouTubeVideos();

          if (window.PhotoGallery && typeof window.PhotoGallery.getActiveInstance === 'function') {
            const gallery = window.PhotoGallery.getActiveInstance();
            if (gallery) {
              gallery.setProgress(0, true);
            }
          }

          updatePaginationDots(index);
        }
      }
    });
  }, {
    root: snapContainer,
    threshold: 0.55
  });

  sections.forEach(function (sec) {
    sectionObserverInstance.observe(sec);
  });
}

function initKeyboardNavigation() {
  window.addEventListener('keydown', function (e) {
    const sections = document.querySelectorAll('.snap-section');
    const totalSections = sections.length;

    if (e.key === 'ArrowDown' || e.key === 'PageDown') {
      e.preventDefault();
      if (currentActiveSectionIndex === 2 && window.PhotoGallery) {
        const gallery = window.PhotoGallery.getActiveInstance();
        if (gallery && gallery.stepProgress(0.22)) return;
      }
      if (currentActiveSectionIndex < totalSections - 1) {
        goToSection(currentActiveSectionIndex + 1);
      }
    } else if (e.key === 'ArrowUp' || e.key === 'PageUp') {
      e.preventDefault();
      if (currentActiveSectionIndex === 2 && window.PhotoGallery) {
        const gallery = window.PhotoGallery.getActiveInstance();
        if (gallery && gallery.stepProgress(-0.22)) return;
      }
      if (currentActiveSectionIndex > 0) {
        goToSection(currentActiveSectionIndex - 1);
      }
    }
  });
}

function openGaleriPreviewModal(item) {
  if (!item || !item.src) return;
  const modal = document.getElementById('modalGaleriPreview');
  const elImg = document.getElementById('galeriPreviewImg');
  const elTitle = document.getElementById('galeriPreviewTitle');
  const elDesc = document.getElementById('galeriPreviewDesc');

  if (elImg) elImg.src = item.src;
  if (elTitle) elTitle.textContent = item.title || 'Dokumentasi Pemilihan';
  if (elDesc) elDesc.textContent = item.desc || '';
  if (modal) modal.classList.add('open');
}

function closeGaleriPreviewModal() {
  const modal = document.getElementById('modalGaleriPreview');
  if (modal) modal.classList.remove('open');
}

function showToast(message) {
  let container = document.getElementById('toastContainer');
  if (!container) return;

  const toastItem = document.createElement('div');
  toastItem.className = 'toast info';
  toastItem.textContent = message;
  container.appendChild(toastItem);

  setTimeout(function () {
    toastItem.style.opacity = '0';
    toastItem.style.transform = 'translateY(10px)';
    toastItem.style.transition = 'all 0.3s ease';
    setTimeout(function () {
      if (toastItem.parentNode) toastItem.parentNode.removeChild(toastItem);
    }, 300);
  }, 2600);
}

function onBilikButtonClick() {
  window.location.href = 'login/';
}

document.addEventListener('DOMContentLoaded', function () {
  initSectionObserver();
  initKeyboardNavigation();
  window.addEventListener('resize', fitInlineOrasiVideo);

  if (window.PhotoGallery && typeof window.PhotoGallery.mount === 'function') {
    window.PhotoGallery.mount({
      onCardClick: openGaleriPreviewModal,
      onNavigateSection: goToSection
    });
  }
});

window.App = {
  goToSection: goToSection,
  selectHomeCandidate: selectHomeCandidate,
  showInlineOrasiVideo: showInlineOrasiVideo,
  showInlineVisiMisi: showInlineVisiMisi,
  closeHomeCandidateDetail: closeHomeCandidateDetail,
  closeGaleriPreviewModal: closeGaleriPreviewModal,
  onBilikButtonClick: onBilikButtonClick
};