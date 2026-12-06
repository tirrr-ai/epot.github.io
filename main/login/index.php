<?php
session_start();
require_once __DIR__ . '/../backend/koneksi.php';

if (isset($_SESSION['voter_id'])) {
    header('Location: ../voting/');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Username dan password/token wajib diisi.';
    } else {
        $stmt = $conn->prepare('SELECT id, username, password, paslon FROM epot WHERE username = ? LIMIT 1');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$user || $user['password'] !== $password) {
            $error = 'Username atau token tidak valid.';
        } elseif ((int) $user['paslon'] !== 0) {
            $error = 'Hak suara akun ini sudah digunakan.';
        } else {
            session_regenerate_id(true);
            $_SESSION['voter_id'] = (int) $user['id'];
            $_SESSION['voter_username'] = $user['username'];
            header('Location: ../voting/');
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login E-Voting</title>
  <meta name="description"
    content="Masukkan Username dan Password Pemilih untuk memberikan suara." />
  <meta property="og:title" content="Login E-Voting" />
  <meta property="og:description"
    content="Masukkan Username dan Password Pemilih untuk memberikan suara." />
  <meta property="og:type" content="website" />
  <meta name="twitter:card" content="summary_large_image" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Share+Tech+Mono&display=swap"
    rel="stylesheet" />

  <style>
    :root {
      --bg-outer: #2b5d8c;
      --bg-inner: #4f8fc7;
      --card-bg-top: #74addb;
      --card-bg-bottom: #538ec3;
      --card-border: #ffffff;
      --input-bg: rgba(196, 223, 246, 0.72);
      --input-bg-focus: rgba(218, 236, 252, 0.92);
      --input-border: #ffffff;
      --input-text: #103252;
      --input-placeholder: #eef6fc;
      --btn-top: #58ace0;
      --btn-mid: #286ca3;
      --btn-bottom: #1e5788;
      --accent-cyan: #299be4;
      --accent-aqua: #69ccf7;
      --accent-yellow: #f6f4a8;
      --success-bg: rgba(21, 128, 61, 0.88);
      --font-display: 'Baloo 2', cursive, sans-serif;
      --font-mono: 'Share Tech Mono', monospace, sans-serif;
      --font-body: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      min-height: 100vh;
      min-height: 100dvh;
      width: 100%;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: clamp(16px, 4vh, 40px) clamp(14px, 4vw, 32px);
      background: radial-gradient(circle at 50% 45%, var(--bg-inner) 0%, var(--bg-outer) 75%);
      font-family: var(--font-body);
      color: #ffffff;
      position: relative;
      overflow-x: hidden;
      overflow-y: auto;
    }

    .scene-wrapper {
      position: relative;
      width: 100%;
      max-width: clamp(310px, 88vw, 430px);
      margin: auto;
      z-index: 2;
    }

    .deco {
      position: absolute;
      z-index: 3;
      cursor: pointer;
      user-select: none;
      transition: transform 0.28s cubic-bezier(0.34, 1.56, 0.64, 1),
        filter 0.25s ease,
        box-shadow 0.25s ease;
      animation: floatDeco 4.5s ease-in-out infinite;
    }

    .deco:hover {
      transform: translateY(-6px) scale(1.12) rotate(3deg);
      filter: brightness(1.18) drop-shadow(0 8px 16px rgba(246, 244, 168, 0.45));
      z-index: 5;
    }

    .deco:active {
      transform: scale(0.92) rotate(-4deg);
    }

    .deco.pop-active {
      animation: popPulse 0.45s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    @keyframes floatDeco {

      0%,
      100% {
        translate: 0 0;
      }

      50% {
        translate: 0 -7px;
      }
    }

    @keyframes popPulse {
      0% {
        scale: 1;
      }

      40% {
        scale: 1.24;
        filter: brightness(1.35) drop-shadow(0 0 14px rgba(246, 244, 168, 0.85));
      }

      100% {
        scale: 1;
      }
    }

    .deco-rect-tr {
      width: 145px;
      height: 52px;
      top: 36px;
      right: -96px;
      background: linear-gradient(90deg, #69cdf7 0%, #3a85c6 100%);
      border: 4px solid #86dce9;
      box-shadow: 0 8px 20px rgba(16, 50, 82, 0.25);
      animation-delay: 0s;
    }

    .deco-bar-tr {
      width: 68px;
      height: 14px;
      top: 104px;
      right: 18px;
      background: var(--accent-yellow);
      animation-delay: 0.6s;
    }

    .deco-box-r1 {
      width: 52px;
      height: 40px;
      top: 108px;
      right: -140px;
      background: var(--accent-cyan);
      animation-delay: 1.1s;
    }

    .deco-box-r2 {
      width: 40px;
      height: 30px;
      top: 168px;
      right: -86px;
      background: var(--accent-cyan);
      animation-delay: 1.7s;
    }

    .deco-tri-tr {
      width: 0;
      height: 0;
      top: 8px;
      right: -195px;
      border-left: 36px solid transparent;
      border-right: 26px solid transparent;
      border-bottom: 66px solid rgba(224, 242, 254, 0.85);
      transform: rotate(42deg);
      filter: blur(4px) drop-shadow(0 0 12px rgba(255, 255, 255, 0.75));
      animation-delay: 0.4s;
    }

    .deco-tri-tr:hover {
      transform: rotate(52deg) scale(1.15);
    }

    .deco-rect-bl {
      width: 182px;
      height: 60px;
      bottom: 42px;
      left: -130px;
      background: linear-gradient(90deg, #3c88c8 0%, #6eccf7 100%);
      border: 4px solid #cbe9d7;
      box-shadow: 0 8px 20px rgba(16, 50, 82, 0.25);
      animation-delay: 0.3s;
    }

    .deco-bar-bl {
      width: 68px;
      height: 14px;
      bottom: 53px;
      left: -165px;
      background: var(--accent-yellow);
      z-index: 4;
      animation-delay: 0.9s;
    }

    .deco-box-l1 {
      width: 52px;
      height: 40px;
      bottom: 112px;
      left: -152px;
      background: var(--accent-cyan);
      animation-delay: 1.4s;
    }

    .deco-box-l2 {
      width: 40px;
      height: 30px;
      bottom: 78px;
      left: -258px;
      background: var(--accent-cyan);
      animation-delay: 2s;
    }

    .deco-tri-bl {
      width: 0;
      height: 0;
      bottom: 196px;
      left: -135px;
      border-left: 34px solid transparent;
      border-right: 34px solid transparent;
      border-bottom: 64px solid rgba(224, 242, 254, 0.85);
      transform: rotate(-48deg);
      filter: blur(4px) drop-shadow(0 0 12px rgba(255, 255, 255, 0.75));
      animation-delay: 1.2s;
    }

    .deco-tri-bl:hover {
      transform: rotate(-38deg) scale(1.15);
    }

    .card-outer-frame {
      border: 2px solid var(--card-border);
      border-radius: clamp(18px, 4vw, 24px);
      padding: clamp(7px, 1.8vw, 11px);
      background: rgba(255, 255, 255, 0.04);
      box-shadow: 0 22px 50px rgba(13, 39, 66, 0.45);
      position: relative;
      z-index: 2;
    }

    .card-inner {
      border-radius: clamp(13px, 3vw, 16px);
      padding: clamp(18px, 4.5vw, 28px) clamp(16px, 5.5vw, 32px) clamp(18px, 4.5vw, 26px);
      background-color: var(--card-bg-bottom);
      background-image:
        repeating-linear-gradient(-32deg,
          rgba(255, 255, 255, 0.14) 0px,
          rgba(255, 255, 255, 0.14) 1.5px,
          transparent 1.5px,
          transparent 5px),
        repeating-linear-gradient(58deg,
          rgba(255, 255, 255, 0.08) 0px,
          rgba(255, 255, 255, 0.08) 1.5px,
          transparent 1.5px,
          transparent 5px),
        linear-gradient(180deg, var(--card-bg-top) 0%, var(--card-bg-bottom) 100%);
      box-shadow: inset 0 1px 2px rgba(255, 255, 255, 0.45);
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .login-logo-img {
      width: clamp(270px, 78vw, 350px);
      height: auto;
      display: block;
      margin-top: clamp(-66px, -16vw, -48px);
      margin-bottom: clamp(-52px, -13vw, -38px);
      margin-left: clamp(12px, 3.5vw, 18px);
      pointer-events: none;
      user-select: none;
    }

    .login-form {
      width: 100%;
      display: flex;
      flex-direction: column;
      gap: clamp(12px, 3vw, 18px);
    }

    .field-group {
      width: 100%;
      display: flex;
      flex-direction: column;
    }

    .sr-only-label {
      position: absolute;
      width: 1px;
      height: 1px;
      padding: 0;
      margin: -1px;
      overflow: hidden;
      clip: rect(0, 0, 0, 0);
      white-space: nowrap;
      border: 0;
    }

    .input-box-wrapper {
      position: relative;
      width: 100%;
    }

    .evoting-input {
      width: 100%;
      height: clamp(54px, 13vw, 72px);
      padding: 0 clamp(16px, 4.5vw, 24px);
      border-radius: clamp(11px, 2.5vw, 14px);
      border: 1.8px solid var(--input-border);
      background-color: var(--input-bg);
      background-image: repeating-linear-gradient(-32deg,
          rgba(255, 255, 255, 0.16) 0px,
          rgba(255, 255, 255, 0.16) 1px,
          transparent 1px,
          transparent 4px);
      color: var(--input-text);
      font-family: var(--font-mono);
      font-size: clamp(1.2rem, 4.2vw, 1.6rem);
      letter-spacing: 0.03em;
      outline: none;
      transition: background-color 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
      box-shadow: inset 0 2px 6px rgba(255, 255, 255, 0.35), 0 4px 10px rgba(20, 58, 94, 0.15);
    }

    .evoting-input.has-toggle {
      padding-right: clamp(48px, 11vw, 58px);
    }

    .evoting-input::placeholder {
      color: var(--input-placeholder);
      opacity: 0.95;
      text-shadow: 0 1px 2px rgba(34, 87, 138, 0.28);
    }

    .evoting-input:focus {
      background-color: var(--input-bg-focus);
      box-shadow: 0 0 0 3px rgba(246, 244, 168, 0.65), inset 0 2px 6px rgba(255, 255, 255, 0.5);
    }

    .toggle-pw-btn {
      position: absolute;
      right: clamp(10px, 2.5vw, 14px);
      top: 50%;
      transform: translateY(-50%);
      width: clamp(34px, 8vw, 40px);
      height: clamp(34px, 8vw, 40px);
      border-radius: 9px;
      border: 1px solid rgba(255, 255, 255, 0.7);
      background: rgba(38, 104, 158, 0.35);
      color: #ffffff;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: background 0.15s ease, transform 0.15s ease;
    }

    .toggle-pw-btn:hover {
      background: rgba(38, 104, 158, 0.65);
    }

    .toggle-pw-btn:focus-visible {
      outline: 2px solid var(--accent-yellow);
      outline-offset: 2px;
    }

    .submit-wrap {
      display: flex;
      justify-content: center;
      margin-top: clamp(2px, 1vw, 6px);
    }

    .btn-masuk {
      min-width: clamp(136px, 38vw, 166px);
      height: clamp(40px, 9.5vw, 46px);
      padding: 0 clamp(20px, 5vw, 28px);
      border-radius: 10px;
      border: 1.8px solid #ffffff;
      background: linear-gradient(180deg,
          var(--btn-top) 0%,
          var(--btn-mid) 48%,
          var(--btn-bottom) 100%);
      color: #ffffff;
      font-family: var(--font-mono);
      font-size: clamp(1.12rem, 3.5vw, 1.35rem);
      letter-spacing: 0.16em;
      text-transform: uppercase;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      box-shadow:
        inset 0 2px 3px rgba(255, 255, 255, 0.45),
        0 5px 14px rgba(16, 48, 78, 0.35);
      transition: transform 0.15s ease, filter 0.15s ease, box-shadow 0.15s ease;
    }

    .btn-masuk:hover:not(:disabled) {
      filter: brightness(1.1);
      transform: translateY(-1px);
      box-shadow:
        inset 0 2px 4px rgba(255, 255, 255, 0.55),
        0 7px 18px rgba(16, 48, 78, 0.45);
    }

    .btn-masuk:active:not(:disabled) {
      transform: translateY(0);
    }

    .btn-masuk:focus-visible {
      outline: 3px solid var(--accent-yellow);
      outline-offset: 3px;
    }

    .btn-masuk:disabled {
      opacity: 0.8;
      cursor: wait;
    }

    /* Animasi Spinner Loading */
    .spinner {
      display: none;
      width: 16px;
      height: 16px;
      border: 2.5px solid rgba(255, 255, 255, 0.35);
      border-top-color: #ffffff;
      border-radius: 50%;
      animation: spin 0.7s linear infinite;
    }

    .btn-masuk.loading .spinner {
      display: inline-block;
    }

    @keyframes spin {
      to {
        transform: rotate(360deg);
      }
    }

    .status-banner {
      display: none;
      width: 100%;
      margin-top: 6px;
      padding: 8px 12px;
      border-radius: 9px;
      font-size: clamp(0.75rem, 2.2vw, 0.82rem);
      font-weight: 600;
      text-align: center;
      line-height: 1.4;
    }

    .status-banner.visible {
      display: block;
    }

    .status-success {
      background: var(--success-bg);
      border: 1px solid #bbf7d0;
      color: #f0fdf4;
    }

    .voting-badge-wrap {
      margin-top: clamp(10px, 2.8vw, 18px);
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .voting-badge-img {
      width: clamp(74px, 20vw, 102px);
      height: auto;
      object-fit: contain;
      transition: transform 0.25s ease;
    }

    .voting-badge-img:hover {
      transform: scale(1.06);
    }

    .popup-overlay {
      position: fixed;
      inset: 0;
      background: rgba(11, 31, 53, 0.68);
      backdrop-filter: blur(5px);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      z-index: 50;
      opacity: 0;
      visibility: hidden;
      transition: opacity 0.22s ease, visibility 0.22s ease;
    }

    .popup-overlay.active {
      opacity: 1;
      visibility: visible;
    }

    .popup-box {
      width: 100%;
      max-width: 340px;
      border: 2px solid #ffffff;
      border-radius: 20px;
      padding: 8px;
      background: rgba(255, 255, 255, 0.08);
      box-shadow: 0 20px 45px rgba(8, 25, 44, 0.6);
      transform: scale(0.88) translateY(10px);
      transition: transform 0.26s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .popup-overlay.active .popup-box {
      transform: scale(1) translateY(0);
    }

    .popup-inner {
      border-radius: 14px;
      padding: 22px 20px 18px;
      background: linear-gradient(180deg, var(--card-bg-top) 0%, var(--card-bg-bottom) 100%);
      text-align: center;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 10px;
      box-shadow: inset 0 1px 2px rgba(255, 255, 255, 0.45);
    }

    .popup-icon {
      width: 48px;
      height: 48px;
      border-radius: 50%;
      background: rgba(239, 68, 68, 0.22);
      border: 2px solid #fecaca;
      color: #fff1f2;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: var(--font-mono);
      font-size: 1.6rem;
      font-weight: 700;
    }

    .popup-title {
      font-family: var(--font-display);
      font-size: 1.35rem;
      font-weight: 800;
      color: #ffffff;
      line-height: 1.2;
      text-shadow: 0 2px 4px rgba(16, 50, 82, 0.45);
    }

    .popup-desc {
      font-size: 0.9rem;
      color: #f0f8ff;
      line-height: 1.45;
      margin-bottom: 4px;
    }

    .popup-close-btn {
      min-width: 130px;
      height: 38px;
      padding: 0 20px;
      border-radius: 9px;
      border: 1.5px solid #ffffff;
      background: linear-gradient(180deg, var(--btn-top) 0%, var(--btn-mid) 50%, var(--btn-bottom) 100%);
      color: #ffffff;
      font-family: var(--font-mono);
      font-size: 1rem;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      cursor: pointer;
      box-shadow: 0 4px 10px rgba(16, 48, 78, 0.35);
      transition: filter 0.15s ease, transform 0.15s ease;
    }

    .popup-close-btn:hover {
      filter: brightness(1.1);
      transform: translateY(-1px);
    }

    .popup-close-btn:focus-visible {
      outline: 3px solid var(--accent-yellow);
      outline-offset: 2px;
    }

    @keyframes shakeCard {

      0%,
      100% {
        transform: translateX(0);
      }

      20%,
      60% {
        transform: translateX(-7px);
      }

      40%,
      80% {
        transform: translateX(7px);
      }
    }

    .card-outer-frame.shake {
      animation: shakeCard 0.38s ease;
    }

    @media (min-width: 1280px) {
      .scene-wrapper {
        max-width: 440px;
      }
    }

    @media (max-width: 960px) {
      .deco-rect-tr {
        width: 118px;
        height: 44px;
        right: -58px;
        top: 32px;
      }

      .deco-bar-tr {
        width: 56px;
        height: 12px;
        top: 90px;
        right: 16px;
      }

      .deco-box-r1 {
        width: 42px;
        height: 32px;
        top: 96px;
        right: -92px;
      }

      .deco-box-r2 {
        width: 32px;
        height: 24px;
        top: 146px;
        right: -54px;
      }

      .deco-tri-tr {
        right: -125px;
        top: 4px;
        transform: rotate(42deg) scale(0.8);
      }

      .deco-rect-bl {
        width: 140px;
        height: 48px;
        left: -74px;
        bottom: 36px;
      }

      .deco-bar-bl {
        width: 54px;
        height: 12px;
        left: -98px;
        bottom: 46px;
      }

      .deco-box-l1 {
        width: 42px;
        height: 32px;
        left: -92px;
        bottom: 96px;
      }

      .deco-box-l2 {
        display: none;
      }

      .deco-tri-bl {
        left: -96px;
        bottom: 165px;
        transform: rotate(-48deg) scale(0.8);
      }
    }

    @media (max-width: 640px) {
      .deco-rect-tr {
        width: 78px;
        height: 30px;
        right: -10px;
        top: 20px;
        border-width: 3px;
      }

      .deco-bar-tr {
        width: 42px;
        height: 9px;
        top: 58px;
        right: 14px;
      }

      .deco-rect-bl {
        width: 86px;
        height: 32px;
        left: -10px;
        bottom: 22px;
        border-width: 3px;
      }

      .deco-bar-bl {
        width: 40px;
        height: 9px;
        left: -16px;
        bottom: 29px;
      }

      .deco-box-r1,
      .deco-box-r2,
      .deco-tri-tr,
      .deco-box-l1,
      .deco-box-l2,
      .deco-tri-bl {
        display: none;
      }
    }

    @media (max-width: 360px) {
      body {
        padding: 12px 10px;
      }

      .deco-rect-tr,
      .deco-rect-bl {
        width: 64px;
        height: 24px;
      }
    }

    @media (max-height: 620px) {
      body {
        padding: 14px 16px;
      }

      .card-inner {
        padding: 14px 20px 16px;
      }

      .login-logo-img {
        width: 240px;
        margin-top: -44px;
        margin-bottom: -36px;
      }

      .evoting-input {
        height: 48px;
        font-size: 1.15rem;
      }

      .login-form {
        gap: 10px;
      }

      .voting-badge-wrap {
        margin-top: 8px;
      }

      .voting-badge-img {
        width: 66px;
      }
    }
  </style>
</head>

<body>
  <main class="scene-wrapper">
    <div class="deco deco-rect-tr" aria-hidden="true"></div>
    <div class="deco deco-bar-tr" aria-hidden="true"></div>
    <div class="deco deco-box-r1" aria-hidden="true"></div>
    <div class="deco deco-box-r2" aria-hidden="true"></div>
    <div class="deco deco-tri-tr" aria-hidden="true"></div>

    <div class="deco deco-rect-bl" aria-hidden="true"></div>
    <div class="deco deco-bar-bl" aria-hidden="true"></div>
    <div class="deco deco-box-l1" aria-hidden="true"></div>
    <div class="deco deco-box-l2" aria-hidden="true"></div>
    <div class="deco deco-tri-bl" aria-hidden="true"></div>

    <div id="cardFrame" class="card-outer-frame<?= $error !== '' ? ' shake' : '' ?>">
      <div class="card-inner">
        <img src="Salinan dari E-VOTING 2026.png" alt="Logo Login Pemilihan Ketua OSIS" class="login-logo-img" />

        <form id="loginForm" class="login-form" method="post">
          <div class="field-group">
            <label for="nisInput" class="sr-only-label">Username</label>
            <div class="input-box-wrapper">
              <input id="nisInput" name="username" type="text" autocomplete="username"
                placeholder="Username" class="evoting-input" aria-required="true" required />
            </div>
          </div>

          <div class="field-group">
            <label for="tokenInput" class="sr-only-label">Password atau Token Pemilih</label>
            <div class="input-box-wrapper">
              <input id="tokenInput" name="password" type="password" autocomplete="current-password"
                placeholder="Password / Token" class="evoting-input has-toggle" aria-required="true" required />
              <button type="button" id="togglePwBtn" class="toggle-pw-btn" aria-label="Tampilkan password"
                aria-pressed="false" title="Tampilkan / Sembunyikan Password">
                <svg id="eyeIcon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                  stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                  <circle cx="12" cy="12" r="3"></circle>
                </svg>
              </button>
            </div>
          </div>

          <div class="submit-wrap">
            <button type="submit" id="submitBtn" class="btn-masuk">
              <span class="spinner" aria-hidden="true"></span>
              <span id="submitBtnText">MASUK</span>
            </button>
          </div>
        </form>

        <div class="voting-badge-wrap">
          <img src="E-VOTING 2026 (1).png" alt="Ikon Kotak Suara E-Voting OSIS" class="voting-badge-img" />
        </div>
      </div>
    </div>
  </main>

  <div id="errorPopup" class="popup-overlay<?= $error !== '' ? ' active' : '' ?>" role="alertdialog" aria-modal="true" aria-labelledby="popupTitle"
    aria-describedby="popupDesc">
    <div class="popup-box">
      <div class="popup-inner">
        <div class="popup-icon" aria-hidden="true">!</div>
        <h2 id="popupTitle" class="popup-title">Login Gagal</h2>
        <p id="popupDesc" class="popup-desc"><?= htmlspecialchars($error !== '' ? $error : 'Username atau Password salah! Silakan periksa kembali data Anda.', ENT_QUOTES, 'UTF-8') ?></p>
        <button type="button" id="closePopupBtn" class="popup-close-btn">COBA LAGI</button>
      </div>
    </div>
  </div>

  <script>
    const tokenInput = document.getElementById('tokenInput');
    const togglePwBtn = document.getElementById('togglePwBtn');
    const eyeIcon = document.getElementById('eyeIcon');
    const errorPopup = document.getElementById('errorPopup');
    const closePopupBtn = document.getElementById('closePopupBtn');
    const decoBoxes = document.querySelectorAll('.deco');


    decoBoxes.forEach((box) => {
      box.addEventListener('click', () => {
        box.classList.remove('pop-active');
        void box.offsetWidth;
        box.classList.add('pop-active');
      });
    });

   
    function hidePopup() {
      errorPopup.classList.remove('active');
    }

    closePopupBtn.addEventListener('click', hidePopup);
    errorPopup.addEventListener('click', (e) => {
      if (e.target === errorPopup) hidePopup();
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && errorPopup.classList.contains('active')) {
        hidePopup();
      }
    });

    togglePwBtn.addEventListener('click', () => {
      const isPassword = tokenInput.type === 'password';
      tokenInput.type = isPassword ? 'text' : 'password';
      togglePwBtn.setAttribute('aria-pressed', String(isPassword));
      togglePwBtn.setAttribute('aria-label', isPassword ? 'Sembunyikan password' : 'Tampilkan password');

      eyeIcon.innerHTML = isPassword
        ? '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"></path><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"></path><line x1="1" y1="1" x2="23" y2="23"></line>'
        : '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>';
    });

  </script>
</body>

</html>