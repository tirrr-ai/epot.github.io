<?php
session_start();
if (!isset($_SESSION['voter_id'])) {
    header('Location: ../login/');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bilik Suara E-Voting OSIS</title>
    <link rel="stylesheet" href="css.css"/>
</head>
<body>
    <header class="logo-container">
        <img src="E-VOTING 2026 (1).png" class="logo" id="logo1">
        <img src="sman1-pontianak.png" class="logo" id="logo2">
    </header>
    <main class="container">
        <div class="kandidat1">
            <img src="yo" class="kandidat-image">
            <button type="button" class="vote-button" data-paslon="1">VOTE</button>
        </div>
        <div class="kandidat2">
            <img src="gu" class="kandidat-image">
            <button type="button" class="vote-button" data-paslon="2">VOTE</button>
        </div>
        
        <div class="kandidat3">
            <img src="rt" class="kandidat-image">
            <button type="button" class="vote-button" data-paslon="3">VOTE</button>
        </div>
    </main>
    <div id="voteConfirmPopup" class="vote-popup-overlay" role="dialog" aria-modal="true"
        aria-labelledby="votePopupTitle" aria-describedby="votePopupDesc" aria-hidden="true">
        <div class="vote-popup-box">
            <div class="vote-popup-inner">
                <div class="vote-popup-icon" aria-hidden="true">
                    <img src="E-VOTING 2026 (1).png" alt="">
                </div>
                <p id="votePopupDesc" class="vote-popup-desc"></p>
                <div class="vote-popup-actions">
                    <button type="button" id="cancelVoteBtn" class="vote-popup-btn vote-popup-cancel">TIDAK</button>
                    <button type="button" id="confirmVoteBtn" class="vote-popup-btn">YAKIN</button>
                </div>
            </div>
        </div>
    </div>

  <script>
    let sedangMemprosesSuara = false;
    let paslonTerpilih = null;
    let tombolVoteTerakhir = null;

    const voteConfirmPopup = document.getElementById('voteConfirmPopup');
    const votePopupDesc = document.getElementById('votePopupDesc');
    const cancelVoteBtn = document.getElementById('cancelVoteBtn');
    const confirmVoteBtn = document.getElementById('confirmVoteBtn');

    document.querySelectorAll('.vote-button').forEach(tombol => {
      tombol.addEventListener('click', () => {
        bukaKonfirmasiVote(Number(tombol.dataset.paslon), tombol);
      });
    });

    function bukaKonfirmasiVote(nomorPaslon, tombol) {
      if (sedangMemprosesSuara) return;

      paslonTerpilih = nomorPaslon;
      tombolVoteTerakhir = tombol;
      votePopupDesc.textContent =
        'Yakin untuk memilih Paslon ' + nomorPaslon + '?';
      voteConfirmPopup.classList.add('active');
      voteConfirmPopup.setAttribute('aria-hidden', 'false');
      cancelVoteBtn.focus();
    }

    function tutupKonfirmasiVote() {
      voteConfirmPopup.classList.remove('active');
      voteConfirmPopup.setAttribute('aria-hidden', 'true');
      paslonTerpilih = null;
      if (tombolVoteTerakhir) tombolVoteTerakhir.focus();
    }

    cancelVoteBtn.addEventListener('click', tutupKonfirmasiVote);
    voteConfirmPopup.addEventListener('click', event => {
      if (event.target === voteConfirmPopup) tutupKonfirmasiVote();
    });
    document.addEventListener('keydown', event => {
      if (event.key === 'Escape' && voteConfirmPopup.classList.contains('active')) {
        tutupKonfirmasiVote();
      }
    });
    confirmVoteBtn.addEventListener('click', () => {
      if (paslonTerpilih === null || sedangMemprosesSuara) return;
      const nomorPaslon = paslonTerpilih;
      tutupKonfirmasiVote();
      kirimSuara(nomorPaslon);
    });

    function kirimSuara(nomorPaslon) {
      sedangMemprosesSuara = true;

      const semuaTombol = document.querySelectorAll('.vote-button');
      semuaTombol.forEach(btn => {
        btn.disabled = true;
        btn.style.opacity = '0.6';
        btn.style.cursor = 'not-allowed';
      });

      fetch('../backend/proses_vote.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          paslon: nomorPaslon
        })
      })
      .then(response => response.json())
      .then(res => {
        if (res.status === 'success') {
          window.location.href = '../logout/';
        } else {
          alert(res.message || 'Gagal menyimpan suara. Silakan datangi teknisi terdekat');
          resetTombolVote(semuaTombol);
        }
      })
      .catch(() => {
        alert('Terjadi gangguan koneksi ke server. Silakan coba lagi.');
        resetTombolVote(semuaTombol);
      });
    }

    function resetTombolVote(semuaTombol) {
      sedangMemprosesSuara = false;
      semuaTombol.forEach(btn => {
        btn.disabled = false;
        btn.style.opacity = '1';
        btn.style.cursor = 'pointer';
      });
    }
  </script>
</body>
</html>