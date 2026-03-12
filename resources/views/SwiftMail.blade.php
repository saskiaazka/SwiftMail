<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>SwiftMail — Email Marketing Studio</title>
  <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    :root {
      --ink: #2c2c2c;
      --paper: #ffffff;
      --cream: #fffbf0;
      --accent: #e05252;
      --accent-light: #fff0f0;
      --muted: #8a8a8a;
      --border: #f0e8c8;
      --white: #ffffff;
      --yellow: #fef9e7;
      --yellow-border: #f5e4a0;
      --blue-hint: #e8f4fd;
      --blue-accent: #5ba4cf;
      --green-hint: #e8f8f0;
      --green-accent: #52b788;
      --shadow: 0 2px 12px rgba(0,0,0,0.05);
      --shadow-lg: 0 8px 32px rgba(0,0,0,0.10);
    }
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'DM Sans', sans-serif; background: var(--yellow); color: var(--ink); min-height: 100vh; }

    header {
      background: var(--white); padding: 0 40px;
      display: flex; align-items: center; justify-content: space-between;
      height: 64px; position: sticky; top: 0; z-index: 100;
      border-bottom: 2px solid var(--yellow-border);
      box-shadow: var(--shadow);
    }
    .logo { font-family: 'DM Serif Display', serif; font-size: 22px; color: var(--ink); letter-spacing: -0.5px; }
    .logo span { color: var(--accent); }
    .header-badge { font-size: 11px; color: var(--muted); letter-spacing: 2px; text-transform: uppercase; }

    .workspace { display: grid; grid-template-columns: 1fr 1fr; height: calc(100vh - 64px); overflow: hidden; }

    .form-panel {
      padding: 40px;
      border-right: 1px solid var(--yellow-border);
      overflow-y: scroll;
      height: calc(100vh - 64px);
      background: var(--white);
    }
    .form-panel::-webkit-scrollbar { width: 6px; }
    .form-panel::-webkit-scrollbar-track { background: var(--yellow); }
    .form-panel::-webkit-scrollbar-thumb { background: var(--yellow-border); border-radius: 10px; }
    .form-panel::-webkit-scrollbar-thumb:hover { background: var(--blue-accent); }

    .section-label {
      font-size: 10px; font-weight: 600; letter-spacing: 2.5px;
      text-transform: uppercase; color: var(--blue-accent); margin-bottom: 20px;
      display: flex; align-items: center; gap: 10px;
    }
    .section-label::after { content: ''; flex: 1; height: 1px; background: var(--yellow-border); }

    .field-group { margin-bottom: 20px; }
    label { display: block; font-size: 13px; font-weight: 500; color: var(--ink); margin-bottom: 7px; }
    label .req { color: var(--accent); margin-left: 2px; }

    input[type="text"], input[type="email"], textarea {
      width: 100%; font-family: 'DM Sans', sans-serif; font-size: 14px;
      color: var(--ink); background: var(--white); border: 1.5px solid var(--yellow-border);
      border-radius: 6px; padding: 10px 14px; outline: none;
      transition: border-color 0.2s, box-shadow 0.2s;
    }
    input:focus, textarea:focus { border-color: var(--blue-accent); box-shadow: 0 0 0 3px var(--blue-hint); }
    textarea { resize: vertical; min-height: 120px; line-height: 1.75; }
    input:invalid, textarea:invalid { border-color: #f5e4a0 !important; box-shadow: none !important; outline: none !important; }
    input:invalid:focus, textarea:invalid:focus { border-color: #5ba4cf !important; box-shadow: 0 0 0 3px #e8f4fd !important; }

    .char-count { font-size: 11px; color: var(--muted); text-align: right; margin-top: 4px; }
    .divider { height: 1px; background: var(--yellow-border); margin: 24px 0; }

    .recipients-list { display: flex; flex-direction: column; gap: 10px; }

    .recipient-row {
      background: var(--yellow); border: 1.5px solid var(--yellow-border);
      border-radius: 8px; padding: 14px 16px;
      transition: border-color 0.2s, box-shadow 0.2s;
      animation: rowIn 0.2s ease;
    }
    @keyframes rowIn { from { opacity:0; transform:translateY(-6px); } to { opacity:1; transform:translateY(0); } }
    .recipient-row:focus-within { border-color: var(--blue-accent); box-shadow: 0 0 0 3px var(--blue-hint); }

    .recipient-row-header { display: flex; align-items: center; gap: 10px; margin-bottom: 10px; }
    .recipient-number {
      width: 24px; height: 24px; border-radius: 50%;
      background: var(--accent); color: var(--white);
      font-size: 11px; font-weight: 600;
      display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    }
    .recipient-row-header input { flex: 1; margin: 0; }
    .btn-remove-row { background: none; border: none; cursor: pointer; color: var(--muted); font-size: 18px; line-height: 1; padding: 0; transition: color 0.15s; flex-shrink: 0; }
    .btn-remove-row:hover { color: var(--accent); }

    .row-textarea {
      width: 100%; font-family: 'DM Sans', sans-serif; font-size: 13px;
      color: #2c2c2c; background: #ffffff; border: 1.5px solid #f5e4a0;
      border-radius: 6px; padding: 9px 12px; outline: none;
      resize: vertical; min-height: 90px; line-height: 1.7;
      margin-bottom: 8px; transition: border-color 0.2s, box-shadow 0.2s; display: block;
    }
    .row-textarea:focus { border-color: #5ba4cf; box-shadow: 0 0 0 3px #e8f4fd; }
    .row-textarea:invalid { border-color: #f5e4a0 !important; box-shadow: none !important; }

    .mini-upload { border: 1.5px dashed var(--yellow-border); border-radius: 6px; padding: 10px 14px; cursor: pointer; display: flex; align-items: center; gap: 10px; background: var(--white); transition: all 0.2s; font-size: 13px; color: var(--muted); }
    .mini-upload:hover { border-color: var(--green-accent); background: var(--green-hint); color: var(--green-accent); }
    .mini-upload input[type="file"] { display: none; }
    .mini-upload .upload-label { flex: 1; }
    .mini-upload .upload-label strong { color: var(--green-accent); }
    .mini-file-info { display: none; align-items: center; gap: 8px; flex: 1; }
    .mini-file-info.visible { display: flex; }
    .mini-file-name { font-size: 12px; font-weight: 500; color: var(--ink); flex: 1; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 160px; }
    .mini-file-size { font-size: 11px; color: var(--muted); }
    .mini-remove { background: none; border: none; cursor: pointer; color: var(--muted); font-size: 15px; padding: 0; }
    .mini-remove:hover { color: var(--accent); }

    .btn-add-recipient { width: 100%; padding: 11px; font-family: 'DM Sans', sans-serif; font-size: 13px; font-weight: 500; border: 1.5px dashed var(--yellow-border); border-radius: 8px; background: transparent; color: var(--muted); cursor: pointer; transition: all 0.2s; margin-top: 4px; }
    .btn-add-recipient:hover { border-color: var(--green-accent); color: var(--green-accent); background: var(--green-hint); }

    .progress-wrap { display: none; margin-top: 14px; }
    .progress-wrap.show { display: block; }
    .progress-bar-track { background: var(--yellow); border-radius: 4px; height: 6px; overflow: hidden; border: 1px solid var(--yellow-border); }
    .progress-bar-fill { background: var(--blue-accent); height: 100%; width: 0%; border-radius: 4px; transition: width .4s ease; }
    .progress-label { font-size: 11px; color: var(--muted); margin-top: 5px; text-align: center; }

    .cta-row { display: flex; gap: 12px; margin-top: 24px; }
    .btn-preview { flex: 1; padding: 13px 18px; font-family: 'DM Sans', sans-serif; font-size: 14px; font-weight: 500; border: 1.5px solid var(--yellow-border); border-radius: 6px; background: var(--yellow); color: var(--ink); cursor: pointer; transition: all .2s; }
    .btn-preview:hover { background: var(--yellow-border); }
    .btn-send { flex: 2; padding: 13px 22px; font-family: 'DM Sans', sans-serif; font-size: 14px; font-weight: 600; border: none; border-radius: 6px; background: var(--accent); color: var(--white); cursor: pointer; transition: all .2s; }
    .btn-send:hover { background: #c94444; }
    .btn-send:active { transform: scale(.98); }
    .btn-send:disabled { opacity: .6; cursor: not-allowed; }

    .preview-panel {
      background: var(--white);
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 36px 28px;
      overflow-y: scroll;
      height: calc(100vh - 64px);
      border-left: 1px solid var(--yellow-border);
    }
    .preview-panel::-webkit-scrollbar { width: 6px; }
    .preview-panel::-webkit-scrollbar-track { background: var(--yellow); }
    .preview-panel::-webkit-scrollbar-thumb { background: var(--yellow-border); border-radius: 10px; }
    .preview-panel::-webkit-scrollbar-thumb:hover { background: var(--blue-accent); }
    .preview-header { width: 100%; max-width: 560px; display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; }
    .preview-title { font-size: 10px; font-weight: 600; letter-spacing: 2.5px; text-transform: uppercase; color: var(--muted); }
    .device-toggle { display: flex; gap: 6px; }
    .device-btn { background: var(--white); border: 1.5px solid var(--yellow-border); border-radius: 4px; padding: 5px 10px; cursor: pointer; font-size: 13px; transition: all .15s; }
    .device-btn.active { background: var(--blue-accent); border-color: var(--blue-accent); color: var(--white); }

    .email-shell { width: 100%; max-width: 560px; background: var(--white); border-radius: 10px; box-shadow: var(--shadow-lg); overflow: hidden; transition: max-width .3s ease; border: 1px solid var(--yellow-border); }
    .email-shell.mobile { max-width: 375px; }
    .email-chrome { background: var(--yellow); padding: 14px 18px; border-bottom: 1px solid var(--yellow-border); }
    .email-chrome-dots { display: flex; gap: 6px; margin-bottom: 10px; }
    .dot { width: 10px; height: 10px; border-radius: 50%; }
    .dot-r { background: #ff5f57; } .dot-y { background: #febc2e; } .dot-g { background: #28c840; }
    .email-meta { font-size: 11px; color: var(--muted); line-height: 1.8; }
    .email-meta strong { color: var(--ink); }
    .email-content { padding: 30px 36px; }
    .email-body-preview { font-size: 14px; color: #333; line-height: 1.8; white-space: pre-wrap; }
    .email-sig { margin-top: 20px; font-size: 14px; color: #555; }
    .email-attachments { padding: 0 36px 24px; display: flex; flex-direction: column; gap: 8px; }
    .email-attach-badge { display: flex; align-items: center; gap: 10px; background: var(--green-hint); border: 1px solid #c5e8d5; border-radius: 6px; padding: 10px 14px; font-size: 12px; }
    .email-attach-badge .attach-icon { font-size: 18px; }
    .email-attach-name { font-weight: 500; color: var(--ink); }
    .email-attach-to { font-size: 11px; color: var(--green-accent); }
    .email-footer { background: var(--yellow); padding: 16px 36px; border-top: 1px solid var(--yellow-border); text-align: center; font-size: 11px; color: var(--muted); line-height: 1.7; }

    .toast { position: fixed; bottom: 28px; right: 28px; background: var(--ink); color: var(--white); padding: 13px 20px; border-radius: 8px; font-size: 14px; font-weight: 500; box-shadow: var(--shadow-lg); transform: translateY(20px); opacity: 0; transition: all .3s ease; z-index: 9999; max-width: 340px; }
    .toast.show { transform: translateY(0); opacity: 1; }
    .toast.success { background: var(--green-accent); }
    .toast.error { background: var(--accent); }

    /* SWEETALERT2 CUSTOM */
    .swal-popup-custom { font-family: 'DM Sans', sans-serif !important; border-radius: 14px !important; }
    .swal-popup-custom .swal2-title { font-family: 'DM Serif Display', serif !important; color: #2c2c2c !important; }
    .swal-popup-custom .swal2-html-container { color: #8a8a8a !important; }
    .swal-toast-custom { font-family: 'DM Sans', sans-serif !important; border-radius: 10px !important; font-size: 13px !important; }
    .swal-toast-custom .swal2-title { font-size: 14px !important; font-weight: 600 !important; }
    .swal-toast-custom .swal2-html-container { font-size: 12px !important; margin: 0 !important; }

    /* LOGOUT MODAL */
    #logoutModal { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.35); z-index: 1000; align-items: center; justify-content: center; }

    /* FULL PREVIEW MODAL */
    #fullPreviewModal { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.55); z-index: 1000; align-items: center; justify-content: center; }
    .fp-box { background: var(--white); border-radius: 14px; width: 92%; max-width: 640px; max-height: 90vh; display: flex; flex-direction: column; box-shadow: 0 16px 60px rgba(0,0,0,0.25); overflow: hidden; }
    .fp-header { padding: 16px 24px; border-bottom: 1px solid var(--yellow-border); display: flex; align-items: center; justify-content: space-between; background: var(--yellow); flex-shrink: 0; }
    .fp-header-left { display: flex; flex-direction: column; gap: 2px; }
    .fp-title { font-family: 'DM Serif Display', serif; font-size: 17px; color: var(--ink); }
    .fp-counter { font-size: 11px; color: var(--muted); }
    .fp-close { background: none; border: none; font-size: 22px; cursor: pointer; color: var(--muted); line-height: 1; padding: 4px; }
    .fp-close:hover { color: var(--accent); }
    .fp-body { flex: 1; overflow-y: auto; }
    .fp-slide { display: none; }
    .fp-slide.active { display: block; }
    .fp-meta { padding: 12px 24px; background: var(--yellow); border-bottom: 1px solid var(--yellow-border); font-size: 12px; color: var(--muted); line-height: 1.8; }
    .fp-meta strong { color: var(--ink); }
    .fp-content { padding: 28px 32px; }
    .fp-message { font-size: 15px; color: #333; line-height: 1.85; white-space: pre-wrap; }
    .fp-sig { margin-top: 20px; font-size: 14px; color: #555; }
    .fp-attachment { display: flex; align-items: center; gap: 10px; background: var(--green-hint); border: 1px solid #c5e8d5; border-radius: 6px; padding: 10px 14px; margin-top: 16px; font-size: 13px; }
    .fp-footer-bar { padding: 12px 24px; border-top: 1px solid var(--yellow-border); display: flex; align-items: center; justify-content: space-between; background: var(--yellow); flex-shrink: 0; }
    .fp-nav-btn { background: var(--white); border: 1.5px solid var(--yellow-border); border-radius: 6px; padding: 7px 16px; cursor: pointer; font-size: 13px; font-family: 'DM Sans', sans-serif; font-weight: 500; transition: all .15s; }
    .fp-nav-btn:hover:not(:disabled) { border-color: var(--blue-accent); color: var(--blue-accent); }
    .fp-nav-btn:disabled { opacity: 0.35; cursor: default; }

    @media (max-width: 860px) {
      .workspace { grid-template-columns: 1fr; }
      .form-panel { border-right: none; border-bottom: 1px solid var(--yellow-border); max-height: none; }
      .preview-panel { max-height: none; }
    }
  </style>
</head>
<body>

<header>
  <div class="logo">Swift<span>Mail</span></div>
  <div style="display:flex;align-items:center;gap:20px;">
    <div class="header-badge">Email Marketing</div>
    <button onclick="confirmLogout()" style="background:none;border:1.5px solid #444;border-radius:6px;color:#aaa;font-family:'DM Sans',sans-serif;font-size:12px;padding:6px 14px;cursor:pointer;transition:all .2s;">
      Logout
    </button>
  </div>
</header>

<!-- Logout Modal -->
<div id="logoutModal" onclick="if(event.target===this)closeLogout()" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.35);z-index:1000;align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:12px;padding:36px 40px;max-width:360px;width:90%;box-shadow:0 8px 32px rgba(0,0,0,0.15);text-align:center;">
    <div style="font-size:32px;margin-bottom:12px;">👋</div>
    <div style="font-family:'DM Serif Display',serif;font-size:20px;color:#2c2c2c;margin-bottom:8px;">Keluar dari SwiftMail?</div>
    <div style="font-size:13px;color:#8a8a8a;margin-bottom:28px;">Kamu harus login kembali untuk mengakses halaman ini.</div>
    <div style="display:flex;gap:10px;">
      <button onclick="closeLogout()" style="flex:1;padding:11px;font-family:'DM Sans',sans-serif;font-size:14px;font-weight:500;border:1.5px solid #f5e4a0;border-radius:6px;background:#fef9e7;color:#2c2c2c;cursor:pointer;">Batal</button>
      <form method="POST" action="{{ route('logout') }}" style="flex:1;margin:0;">
        @csrf
        <button type="submit" style="width:100%;padding:11px;font-family:'DM Sans',sans-serif;font-size:14px;font-weight:600;border:none;border-radius:6px;background:#e05252;color:#fff;cursor:pointer;">Ya, Logout</button>
      </form>
    </div>
  </div>
</div>

<!-- Full Preview Modal -->
<div id="fullPreviewModal" onclick="if(event.target===this)closeFullPreview()">
  <div class="fp-box">
    <div class="fp-header">
      <div class="fp-header-left">
        <div class="fp-title" id="fpTitle">Preview Email</div>
        <div class="fp-counter" id="fpCounter"></div>
      </div>
      <button class="fp-close" onclick="closeFullPreview()">×</button>
    </div>
    <div class="fp-body" id="fpBody"></div>
    <div class="fp-footer-bar">
      <button class="fp-nav-btn" id="fpPrev" onclick="fpChange(-1)">← Sebelumnya</button>
      <button class="fp-nav-btn" id="fpNext" onclick="fpChange(1)">Berikutnya →</button>
    </div>
  </div>
</div>

<div class="workspace">

  <div class="form-panel">
    <div class="section-label">Konfigurasi Pengirim</div>

    <div class="field-group">
      <label>Nama Pengirim</label>
      <input type="text" id="senderName" placeholder="Nama perusahaan / brand Anda" oninput="updatePreview()" />
    </div>

    <div class="field-group">
      <label>Subjek Email <span class="req">*</span></label>
      <input type="text" id="emailSubject" placeholder="Contoh: Laporan Bulanan Anda" maxlength="100"
        oninput="updateCharCount(this,'subjectCount');updatePreview()" />
      <div class="char-count"><span id="subjectCount">0</span>/100</div>
    </div>

    <div class="divider"></div>
    <div class="section-label">Penerima, Pesan & Lampiran</div>

    <div class="recipients-list" id="recipientsList"></div>
    <button class="btn-add-recipient" onclick="addRecipientRow()">+ Tambah Penerima</button>

    <div class="progress-wrap" id="progressWrap">
      <div class="progress-bar-track"><div class="progress-bar-fill" id="progressFill"></div></div>
      <div class="progress-label" id="progressLabel">Mengirim…</div>
    </div>

    <div class="cta-row">
      <button class="btn-preview" onclick="showFullPreview()">👁 Preview</button>
      <button class="btn-send" id="sendBtn" onclick="handleSend()">Kirim Semua Email →</button>
    </div>
  </div>

  <div class="preview-panel" id="previewPanel">
    <div class="preview-header">
      <div class="preview-title">Preview Email</div>
      <div class="device-toggle">
        <button class="device-btn active" onclick="setDevice('desktop',this)">🖥</button>
        <button class="device-btn" onclick="setDevice('mobile',this)">📱</button>
      </div>
    </div>

    <div class="email-shell" id="emailShell">
      <div class="email-chrome">
        <div class="email-chrome-dots">
          <div class="dot dot-r"></div><div class="dot dot-y"></div><div class="dot dot-g"></div>
        </div>
        <div class="email-meta" id="emailMeta">
          <strong>Dari:</strong> —<br>
          <strong>Kepada:</strong> —<br>
          <strong>Subjek:</strong> —
        </div>
      </div>
      <div class="email-content">
        <div class="email-body-preview" id="previewBody" style="color:var(--muted);font-style:italic;">Isi pesan penerima pertama akan tampil di sini.</div>
        <div id="previewMultiInfo" style="display:none;margin-top:10px;font-size:11px;color:var(--blue-accent);background:var(--blue-hint);padding:6px 12px;border-radius:4px;"></div>
        <div class="email-sig" id="previewSig" style="display:none">— <span id="previewSigName"></span></div>
      </div>
      <div class="email-attachments" id="previewAttachments"></div>
      <div class="email-footer">
        <div id="footerSender" style="font-weight:600;color:var(--ink);margin-bottom:4px;">Nama Pengirim</div>
        Jika Anda merasa tidak seharusnya menerima email ini, abaikan pesan ini.
      </div>
    </div>
  </div>
</div>

<div class="toast" id="toast"></div>

<script>
  const SEND_URL = '/send-mail';
  const CSRF = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

  let rowCounter = 0;
  const rows = {};

  // ── LOGOUT ──
  function confirmLogout() { document.getElementById('logoutModal').style.display = 'flex'; }
  function closeLogout()   { document.getElementById('logoutModal').style.display = 'none'; }

  // ── RECIPIENT ROWS ──
  function addRecipientRow() {
    const id = ++rowCounter;
    rows[id] = { email: '', body: '', file: null };

    const div = document.createElement('div');
    div.className = 'recipient-row';
    div.id = `row-${id}`;
    div.innerHTML = `
      <div class="recipient-row-header">
        <div class="recipient-number">${id}</div>
        <input type="email" placeholder="email@penerima.com"
          oninput="rows[${id}].email=this.value;updatePreview()"
          style="margin:0;" />
        <button class="btn-remove-row" onclick="removeRow(${id})" title="Hapus">×</button>
      </div>
      <textarea
        id="body-${id}"
        class="row-textarea"
        placeholder="Tulis isi pesan untuk penerima ini…"
        maxlength="3000"
        oninput="rows[${id}].body=this.value;updatePreview()"
      ></textarea>
      <div class="mini-upload" id="upload-${id}" onclick="document.getElementById('file-${id}').click()">
        <input type="file" id="file-${id}" accept="image/*,application/pdf" onchange="handleRowFile(event,${id})" />
        <span style="font-size:18px;">📎</span>
        <span class="upload-label"><strong>Upload lampiran</strong> — PDF atau gambar (opsional)</span>
        <div class="mini-file-info" id="fileinfo-${id}">
          <span id="fileicon-${id}">📄</span>
          <span class="mini-file-name" id="filename-${id}">—</span>
          <span class="mini-file-size" id="filesize-${id}"></span>
          <button class="mini-remove" onclick="removeRowFile(event,${id})">×</button>
        </div>
      </div>
    `;
    document.getElementById('recipientsList').appendChild(div);
    updatePreview();
  }

  function removeRow(id) {
    const el = document.getElementById(`row-${id}`);
    if (el) el.remove();
    delete rows[id];
    updatePreview();
  }

  function handleRowFile(event, id) {
    const file = event.target.files[0];
    if (!file) return;
    if (file.size > 10 * 1024 * 1024) { showToast('❌ File terlalu besar (maks. 10MB)', 'error'); return; }
    rows[id].file = file;
    const isPDF = file.type === 'application/pdf';
    document.getElementById(`fileicon-${id}`).textContent = isPDF ? '📄' : '🖼️';
    document.getElementById(`filename-${id}`).textContent = file.name;
    document.getElementById(`filesize-${id}`).textContent = formatSize(file.size);
    document.getElementById(`fileinfo-${id}`).classList.add('visible');
    document.getElementById(`upload-${id}`).querySelector('.upload-label').style.display = 'none';
    updatePreview();
  }

  function removeRowFile(event, id) {
    event.stopPropagation();
    rows[id].file = null;
    document.getElementById(`file-${id}`).value = '';
    document.getElementById(`fileinfo-${id}`).classList.remove('visible');
    document.getElementById(`upload-${id}`).querySelector('.upload-label').style.display = '';
    updatePreview();
  }

  function formatSize(b) {
    if (b < 1024) return b + ' B';
    if (b < 1024 * 1024) return (b / 1024).toFixed(1) + ' KB';
    return (b / (1024 * 1024)).toFixed(1) + ' MB';
  }

  function updateCharCount(el, id) { document.getElementById(id).textContent = el.value.length; }

  // ── LIVE PREVIEW ──
  function updatePreview() {
    const subject = document.getElementById('emailSubject').value;
    const name    = document.getElementById('senderName').value;
    const activeRows = Object.values(rows).filter(r => r.email);
    const toList = activeRows.map(r => r.email).join(', ') || '—';

    document.getElementById('emailMeta').innerHTML =
      `<strong>Dari:</strong> ${name || '—'}<br><strong>Kepada:</strong> ${toList}<br><strong>Subjek:</strong> ${subject || '—'}`;

    const firstRowEntry = Object.entries(rows).find(([, r]) => r.email) || Object.entries(rows)[0];
    const firstRowId = firstRowEntry?.[0];
    const firstRowDOMEl = firstRowId ? document.getElementById(`body-${firstRowId}`) : null;
    const previewBodyText = firstRowDOMEl ? firstRowDOMEl.value : (firstRowEntry?.[1]?.body || '');
    const bodyEl = document.getElementById('previewBody');
    bodyEl.textContent     = previewBodyText || 'Isi pesan penerima pertama akan tampil di sini.';
    bodyEl.style.color     = previewBodyText ? '#333' : 'var(--muted)';
    bodyEl.style.fontStyle = previewBodyText ? 'normal' : 'italic';

    const multiInfo = document.getElementById('previewMultiInfo');
    if (activeRows.length > 1) {
      multiInfo.style.display = 'block';
      multiInfo.textContent   = `+ ${activeRows.length - 1} penerima lain dengan pesan masing-masing`;
    } else {
      multiInfo.style.display = 'none';
    }

    const sigEl = document.getElementById('previewSig');
    if (name) { sigEl.style.display = 'block'; document.getElementById('previewSigName').textContent = name; }
    else       { sigEl.style.display = 'none'; }

    document.getElementById('footerSender').textContent = name || 'Nama Pengirim';

    const attachContainer = document.getElementById('previewAttachments');
    attachContainer.innerHTML = '';
    Object.values(rows).forEach(r => {
      if (r.file) {
        const isPDF = r.file.type === 'application/pdf';
        const badge = document.createElement('div');
        badge.className = 'email-attach-badge';
        badge.innerHTML = `<span class="attach-icon">${isPDF ? '📄' : '🖼️'}</span><div><div class="email-attach-name">${r.file.name}</div><div class="email-attach-to">untuk: ${r.email || '—'}</div></div>`;
        attachContainer.appendChild(badge);
      }
    });
  }

  // ── FULL PREVIEW MODAL ──
  let fpCurrent = 0;
  let fpSlides  = [];

  function showFullPreview() {
    const subject    = document.getElementById('emailSubject').value || '(Tanpa Subjek)';
    const senderName = document.getElementById('senderName').value || 'Pengirim';
    const activeRows = Object.entries(rows).filter(([, r]) => r.email);

    if (!activeRows.length) { showToast('⚠️ Tambahkan penerima terlebih dahulu', 'error'); return; }

    fpSlides  = activeRows;
    fpCurrent = 0;

    document.getElementById('fpTitle').textContent = subject;

    const fpBody = document.getElementById('fpBody');
    fpBody.innerHTML = '';

    activeRows.forEach(([rowId, r], i) => {
      const body = document.getElementById(`body-${rowId}`)?.value || r.body || '';
      const fileHTML = r.file ? `
        <div class="fp-attachment">
          <span style="font-size:18px;">${r.file.type === 'application/pdf' ? '📄' : '🖼️'}</span>
          <div>
            <div style="font-weight:500;color:#2c2c2c;">${r.file.name}</div>
            <div style="font-size:11px;color:#52b788;">Lampiran · ${formatSize(r.file.size)}</div>
          </div>
        </div>` : '';

      const slide = document.createElement('div');
      slide.className = 'fp-slide' + (i === 0 ? ' active' : '');
      slide.innerHTML = `
        <div class="fp-meta">
          <strong>Kepada:</strong> ${r.email}<br>
          <strong>Dari:</strong> ${senderName}<br>
          <strong>Subjek:</strong> ${subject}
        </div>
        <div class="fp-content">
          <div class="fp-message">${body || '<span style="color:#aaa;font-style:italic;">Pesan kosong</span>'}</div>
          <div class="fp-sig">— ${senderName}</div>
          ${fileHTML}
        </div>
      `;
      fpBody.appendChild(slide);
    });

    fpUpdateNav();
    document.getElementById('fullPreviewModal').style.display = 'flex';
  }

  function closeFullPreview() { document.getElementById('fullPreviewModal').style.display = 'none'; }

  function fpChange(dir) {
    const slides = document.querySelectorAll('.fp-slide');
    slides[fpCurrent].classList.remove('active');
    fpCurrent = (fpCurrent + dir + fpSlides.length) % fpSlides.length;
    slides[fpCurrent].classList.add('active');
    fpUpdateNav();
  }

  function fpUpdateNav() {
    document.getElementById('fpCounter').textContent = fpSlides.length > 1 ? `Penerima ${fpCurrent + 1} dari ${fpSlides.length}` : '';
    document.getElementById('fpPrev').disabled = fpCurrent === 0;
    document.getElementById('fpNext').disabled = fpCurrent === fpSlides.length - 1;
  }

  function setDevice(device, btn) {
    document.querySelectorAll('.device-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('emailShell').classList.toggle('mobile', device === 'mobile');
  }

  // ── SEND ──
  async function handleSend() {
    const subject    = document.getElementById('emailSubject').value.trim();
    const senderName = document.getElementById('senderName').value.trim();
    const activeRows = Object.entries(rows).filter(([, r]) => r.email.trim());

    if (!activeRows.length) { swalToast('Tambahkan Penerima', 'Minimal satu penerima harus diisi.', 'warning'); return; }
    if (!subject)           { swalToast('Subjek Kosong', 'Subjek email tidak boleh kosong.', 'warning'); return; }

    for (const [rowId, r] of activeRows) {
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(r.email)) {
        swalToast('Email Tidak Valid', `Format email tidak valid: ${r.email}`, 'error'); return;
      }
      const bodyEl  = document.getElementById(`body-${rowId}`);
      const bodyVal = bodyEl ? bodyEl.value.trim() : r.body.trim();
      rows[rowId].body = bodyVal;
      if (!bodyVal) { swalToast('Pesan Kosong', `Isi pesan untuk ${r.email} belum diisi.`, 'warning'); return; }
    }

    const btn = document.getElementById('sendBtn');
    btn.disabled = true; btn.textContent = `Mengirim ke ${activeRows.length} penerima…`;

    const progressWrap  = document.getElementById('progressWrap');
    const progressFill  = document.getElementById('progressFill');
    const progressLabel = document.getElementById('progressLabel');
    progressWrap.classList.add('show');

    let successCount = 0, failCount = 0;

    for (let i = 0; i < activeRows.length; i++) {
      const [rowId, r] = activeRows[i];
      progressFill.style.width  = Math.round((i / activeRows.length) * 90) + '%';
      progressLabel.textContent = `Mengirim ke ${r.email}… (${i + 1}/${activeRows.length})`;

      const formData = new FormData();
      const bodyEl2  = document.getElementById(`body-${rowId}`);
      const bodyVal2 = bodyEl2 ? bodyEl2.value.trim() : r.body;
      formData.append('to',          r.email);
      formData.append('subject',     subject);
      formData.append('body',        bodyVal2);
      formData.append('sender_name', senderName);
      formData.append('_token',      CSRF);
      if (r.file) formData.append('attachment', r.file);

      try {
        const res  = await fetch(SEND_URL, { method: 'POST', headers: { 'X-CSRF-TOKEN': CSRF }, body: formData });
        const data = await res.json();
        if (data.success) successCount++; else failCount++;
      } catch { failCount++; }
    }

    progressFill.style.width  = '100%';
    progressLabel.textContent = 'Selesai!';

    setTimeout(() => {
      progressWrap.classList.remove('show');
      progressFill.style.width = '0%';
      btn.disabled = false;
      btn.textContent = 'Kirim Semua Email →';
      if (failCount === 0) {
        swalToast('Email Terkirim! 🎉', `${successCount} email berhasil dikirim.`, 'success');
      } else if (successCount > 0) {
        swalToast('Sebagian Terkirim ⚠️', `${successCount} berhasil, ${failCount} gagal.`, 'warning');
      } else {
        swalToast('Gagal Mengirim ❌', 'Periksa koneksi atau konfigurasi SMTP.', 'error');
      }
    }, 600);
  }

  // ── SWAL TOAST HELPER ──
  const SwalToast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
    width: '320px',
    customClass: { popup: 'swal-toast-custom' },
  });
  function swalToast(title, text, icon) {
    SwalToast.fire({ title, text, icon });
  }

  addRecipientRow();
  updatePreview();

  // ── LOGIN SUCCESS TOAST ──
  @if(session('login_success'))
  swalToast('Berhasil Login! 👋', '{{ session("login_success") }}', 'success');
  @endif
</script>
</body>
</html>