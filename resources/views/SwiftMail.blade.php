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
    /* ============================================================
       CSS VARIABLES & RESET
    ============================================================ */
    :root {
      --ink: #2c2c2c; --white: #ffffff;
      --yellow: #fef9e7; --yellow-border: #f5e4a0; --yellow-dark: #f0d96a;
      --blue-hint: #e8f4fd; --blue-accent: #5ba4cf;
      --green-hint: #e8f8f0; --green-accent: #52b788;
      --accent: #e05252; --muted: #8a8a8a;
      --sidebar-w: 220px; --sidebar-w-collapsed: 60px;
      --shadow: 0 2px 12px rgba(0,0,0,0.06); --shadow-lg: 0 8px 32px rgba(0,0,0,0.10);
    }
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'DM Sans', sans-serif; background: var(--yellow); color: var(--ink); min-height: 100vh; display: flex; flex-direction: column; }

    /* ============================================================
       HEADER
    ============================================================ */
    header { background: var(--white); height: 60px; padding: 0 20px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1.5px solid var(--yellow-border); box-shadow: var(--shadow); position: sticky; top: 0; z-index: 200; }
    .header-left { display: flex; align-items: center; gap: 14px; }
    .logo { font-family: 'DM Serif Display', serif; font-size: 22px; color: var(--ink); letter-spacing: -0.5px; }
    .logo span { color: var(--accent); }
    .header-badge { font-size: 10px; color: var(--muted); letter-spacing: 2px; text-transform: uppercase; border: 1px solid var(--yellow-border); padding: 3px 8px; border-radius: 20px; }
    .header-right { display: flex; align-items: center; gap: 12px; }
    .header-user { font-size: 12px; color: var(--muted); }
    .btn-logout { background: none; border: 1.5px solid #ddd; border-radius: 6px; color: var(--muted); font-family: 'DM Sans', sans-serif; font-size: 12px; padding: 5px 12px; cursor: pointer; transition: all .2s; }
    .btn-logout:hover { border-color: var(--accent); color: var(--accent); }

    /* ============================================================
       LAYOUT (App Body + Sidebar + Main)
    ============================================================ */
    .app-body { display: flex; flex: 1; height: calc(100vh - 60px); overflow: hidden; }

    /* --- Sidebar --- */
    .sidebar { width: var(--sidebar-w-collapsed); background: var(--white); border-right: 1.5px solid var(--yellow-border); display: flex; flex-direction: column; transition: width 0.25s cubic-bezier(.4,0,.2,1); overflow: hidden; flex-shrink: 0; position: relative; z-index: 100; }
    .sidebar:hover { width: var(--sidebar-w); }
    .sidebar:hover .nav-label { opacity: 1; transform: translateX(0); }
    .sidebar:hover .compose-label { opacity: 1; max-width: 120px; }
    .sidebar:hover .nav-badge { opacity: 1; }
    .sidebar-top { padding: 16px 10px 10px; }
    .sidebar-nav { padding: 8px 6px; flex: 1; }
    .sidebar-divider { height: 1px; background: var(--yellow-border); margin: 8px 10px; }

    /* --- Sidebar: Compose Button --- */
    .btn-compose { display: flex; align-items: center; gap: 10px; background: var(--accent); color: var(--white); border: none; border-radius: 20px; padding: 10px 14px; font-family: 'DM Sans', sans-serif; font-size: 13px; font-weight: 600; cursor: pointer; width: 100%; transition: all .2s; white-space: nowrap; overflow: hidden; }
    .btn-compose:hover { background: #c94444; }
    .btn-compose .compose-icon { display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .compose-label { opacity: 0; max-width: 0; overflow: hidden; transition: opacity .2s, max-width .25s; }

    /* --- Sidebar: Nav Items --- */
    .nav-item { display: flex; align-items: center; gap: 12px; padding: 10px 12px; border-radius: 8px; cursor: pointer; transition: all .15s; white-space: nowrap; position: relative; margin-bottom: 2px; }
    .nav-item:hover, .nav-item.active { background: var(--yellow); }
    .nav-item.active { font-weight: 600; }
    .nav-item.active .nav-icon { color: var(--accent); }
    .nav-icon { flex-shrink: 0; width: 24px; display: flex; align-items: center; justify-content: center; color: #5f6368; transition: color .15s; }
    .nav-icon svg { width: 20px; height: 20px; stroke: currentColor; fill: currentColor; display: block; }
    .nav-label { font-size: 13px; color: var(--ink); opacity: 0; transform: translateX(-4px); transition: opacity .2s, transform .2s; flex: 1; }
    .nav-badge { background: var(--accent); color: var(--white); font-size: 10px; font-weight: 700; border-radius: 10px; padding: 1px 6px; margin-left: auto; flex-shrink: 0; opacity: 0; transition: opacity .2s; }

    /* --- Main Content --- */
    .main-content { flex: 1; overflow: hidden; display: flex; flex-direction: column; }
    .view { display: none; height: 100%; overflow-y: auto; }
    .view.active { display: flex; flex-direction: column; }

    /* ============================================================
       COMPOSE VIEW — Form & Live Preview Panel
    ============================================================ */
    .compose-view { display: none; height: 100%; }
    .compose-view.active { display: grid; grid-template-columns: 1fr 1fr; }

    /* --- Compose: Form Panel (kiri) --- */
    .form-panel { padding: 32px 36px; overflow-y: auto; height: 100%; background: var(--white); border-right: 1px solid var(--yellow-border); }
    .form-panel::-webkit-scrollbar, .preview-panel::-webkit-scrollbar, .email-list::-webkit-scrollbar, .ed-body::-webkit-scrollbar, .sd-body::-webkit-scrollbar, .id-body::-webkit-scrollbar, .fp-body::-webkit-scrollbar { width: 5px; }
    .form-panel::-webkit-scrollbar-thumb, .preview-panel::-webkit-scrollbar-thumb, .email-list::-webkit-scrollbar-thumb, .ed-body::-webkit-scrollbar-thumb, .sd-body::-webkit-scrollbar-thumb, .id-body::-webkit-scrollbar-thumb, .fp-body::-webkit-scrollbar-thumb { background: var(--yellow-border); border-radius: 10px; }
    .section-label { font-size: 10px; font-weight: 600; letter-spacing: 2.5px; text-transform: uppercase; color: var(--blue-accent); margin-bottom: 18px; display: flex; align-items: center; gap: 10px; }
    .section-label::after { content: ''; flex: 1; height: 1px; background: var(--yellow-border); }
    .field-group { margin-bottom: 18px; }
    label { display: block; font-size: 13px; font-weight: 500; color: var(--ink); margin-bottom: 6px; }
    label .req { color: var(--accent); margin-left: 2px; }
    input[type="text"], input[type="email"], textarea { width: 100%; font-family: 'DM Sans', sans-serif; font-size: 14px; color: var(--ink); background: var(--white); border: 1.5px solid var(--yellow-border); border-radius: 6px; padding: 10px 14px; outline: none; transition: border-color 0.2s, box-shadow 0.2s; }
    input:focus, textarea:focus { border-color: var(--blue-accent); box-shadow: 0 0 0 3px var(--blue-hint); }
    input:invalid, textarea:invalid { border-color: var(--yellow-border) !important; box-shadow: none !important; }
    textarea { resize: vertical; min-height: 120px; line-height: 1.75; }
    .char-count { font-size: 11px; color: var(--muted); text-align: right; margin-top: 4px; }
    .divider { height: 1px; background: var(--yellow-border); margin: 20px 0; }

    /* --- Compose: Recipient Rows --- */
    .recipients-list { display: flex; flex-direction: column; gap: 10px; }
    .recipient-row { background: var(--yellow); border: 1.5px solid var(--yellow-border); border-radius: 8px; padding: 12px 14px; transition: border-color 0.2s; animation: rowIn 0.2s ease; }
    @keyframes rowIn { from { opacity:0; transform:translateY(-6px); } to { opacity:1; transform:none; } }
    .recipient-row:focus-within { border-color: var(--blue-accent); box-shadow: 0 0 0 3px var(--blue-hint); }
    .recipient-row-header { display: flex; align-items: center; gap: 10px; margin-bottom: 10px; }
    .recipient-number { width: 22px; height: 22px; border-radius: 50%; background: var(--accent); color: var(--white); font-size: 10px; font-weight: 700; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .recipient-row-header input { flex: 1; margin: 0; font-size: 13px; }
    .btn-remove-row { background: none; border: none; cursor: pointer; color: var(--muted); font-size: 17px; padding: 0; transition: color .15s; }
    .btn-remove-row:hover { color: var(--accent); }
    .row-textarea { width: 100%; font-family: 'DM Sans', sans-serif; font-size: 13px; color: var(--ink); background: var(--white); border: 1.5px solid var(--yellow-border); border-radius: 6px; padding: 8px 12px; outline: none; resize: vertical; min-height: 80px; line-height: 1.7; margin-bottom: 8px; transition: border-color 0.2s, box-shadow 0.2s; display: block; }
    .row-textarea:focus { border-color: var(--blue-accent); box-shadow: 0 0 0 3px var(--blue-hint); }

    /* --- Compose: File Upload (per recipient) --- */
    .mini-upload { border: 1.5px dashed var(--yellow-border); border-radius: 6px; padding: 9px 12px; cursor: pointer; display: flex; align-items: center; gap: 8px; background: var(--white); transition: all 0.2s; font-size: 12px; color: var(--muted); }
    .mini-upload:hover { border-color: var(--green-accent); background: var(--green-hint); color: var(--green-accent); }
    .mini-upload input[type="file"] { display: none; }
    .mini-upload .upload-label { flex: 1; }
    .mini-upload .upload-label strong { color: var(--green-accent); }
    .mini-file-info { display: none; align-items: center; gap: 8px; flex: 1; }
    .mini-file-info.visible { display: flex; }
    .mini-file-name { font-size: 12px; font-weight: 500; color: var(--ink); flex: 1; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 140px; }
    .mini-file-size { font-size: 11px; color: var(--muted); }
    .mini-remove { background: none; border: none; cursor: pointer; color: var(--muted); font-size: 14px; padding: 0; }
    .mini-remove:hover { color: var(--accent); }
    .btn-add-recipient { width: 100%; padding: 10px; font-family: 'DM Sans', sans-serif; font-size: 13px; font-weight: 500; border: 1.5px dashed var(--yellow-border); border-radius: 8px; background: transparent; color: var(--muted); cursor: pointer; transition: all 0.2s; margin-top: 4px; }
    .btn-add-recipient:hover { border-color: var(--green-accent); color: var(--green-accent); background: var(--green-hint); }

    /* --- Compose: Progress Bar & CTA Buttons --- */
    .progress-wrap { display: none; margin-top: 12px; }
    .progress-wrap.show { display: block; }
    .progress-bar-track { background: var(--yellow); border-radius: 4px; height: 5px; overflow: hidden; border: 1px solid var(--yellow-border); }
    .progress-bar-fill { background: var(--blue-accent); height: 100%; width: 0%; border-radius: 4px; transition: width .4s ease; }
    .progress-label { font-size: 11px; color: var(--muted); margin-top: 4px; text-align: center; }
    .cta-row { display: flex; gap: 10px; margin-top: 20px; }
    .btn-preview { flex: 1; padding: 11px 16px; font-family: 'DM Sans', sans-serif; font-size: 13px; font-weight: 500; border: 1.5px solid var(--yellow-border); border-radius: 6px; background: var(--yellow); color: var(--ink); cursor: pointer; transition: all .2s; }
    .btn-preview:hover { background: var(--yellow-border); }
    .btn-draft { flex: 1; padding: 11px 16px; font-family: 'DM Sans', sans-serif; font-size: 13px; font-weight: 500; border: 1.5px solid var(--yellow-border); border-radius: 6px; background: var(--white); color: var(--ink); cursor: pointer; transition: all .2s; }
    .btn-send { flex: 2; padding: 11px 20px; font-family: 'DM Sans', sans-serif; font-size: 13px; font-weight: 600; border: none; border-radius: 6px; background: var(--accent); color: var(--white); cursor: pointer; transition: all .2s; }
    .btn-send:hover { background: #c94444; }
    .btn-send:disabled { opacity: .6; cursor: not-allowed; }

    /* --- Compose: Live Preview Panel (kanan) --- */
    .preview-panel { padding: 32px 28px; overflow-y: auto; height: 100%; background: var(--yellow); display: flex; flex-direction: column; align-items: center; }
    .preview-header { width: 100%; max-width: 520px; display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; }
    .preview-title { font-size: 10px; font-weight: 600; letter-spacing: 2px; text-transform: uppercase; color: var(--muted); }
    .device-toggle { display: flex; gap: 5px; }
    .device-btn { background: var(--white); border: 1.5px solid var(--yellow-border); border-radius: 4px; padding: 4px 9px; cursor: pointer; font-size: 12px; transition: all .15s; }
    .device-btn.active { background: var(--blue-accent); border-color: var(--blue-accent); color: var(--white); }

    /* --- Compose: Email Preview Shell --- */
    .email-shell { width: 100%; max-width: 520px; background: var(--white); border-radius: 10px; box-shadow: var(--shadow-lg); overflow: hidden; transition: max-width .3s ease; border: 1px solid var(--yellow-border); }
    .email-shell.mobile { max-width: 360px; }
    .email-chrome { background: var(--yellow); padding: 12px 16px; border-bottom: 1px solid var(--yellow-border); }
    .email-chrome-dots { display: flex; gap: 5px; margin-bottom: 8px; }
    .dot { width: 9px; height: 9px; border-radius: 50%; }
    .dot-r { background: #ff5f57; } .dot-y { background: #febc2e; } .dot-g { background: #28c840; }
    .email-meta { font-size: 11px; color: var(--muted); line-height: 1.8; }
    .email-meta strong { color: var(--ink); }
    .email-content { padding: 24px 28px; }
    .email-body-preview { font-size: 14px; color: #333; line-height: 1.8; white-space: pre-wrap; }
    .email-sig { margin-top: 18px; font-size: 13px; color: #555; }
    .email-attachments { padding: 0 28px 20px; display: flex; flex-direction: column; gap: 7px; }
    .email-attach-badge { display: flex; align-items: center; gap: 9px; background: var(--green-hint); border: 1px solid #c5e8d5; border-radius: 6px; padding: 8px 12px; font-size: 12px; }
    .email-attach-badge .attach-icon { font-size: 16px; }
    .email-attach-name { font-weight: 500; color: var(--ink); }
    .email-attach-to { font-size: 11px; color: var(--green-accent); }
    .email-footer { background: var(--yellow); padding: 14px 28px; border-top: 1px solid var(--yellow-border); text-align: center; font-size: 11px; color: var(--muted); line-height: 1.7; }

    /* ============================================================
       LIST VIEW — Shared styles untuk Inbox, Sent, Draft
    ============================================================ */
    .list-view { background: var(--white); }
    .list-header { padding: 20px 28px 16px; border-bottom: 1.5px solid var(--yellow-border); display: flex; align-items: center; justify-content: space-between; background: var(--white); position: sticky; top: 0; z-index: 10; }
    .list-header-title { font-family: 'DM Serif Display', serif; font-size: 20px; color: var(--ink); }
    .list-header-count { font-size: 12px; color: var(--muted); margin-top: 2px; }
    .list-search { display: flex; align-items: center; gap: 8px; background: var(--yellow); border: 1.5px solid var(--yellow-border); border-radius: 20px; padding: 7px 16px; font-size: 13px; color: var(--muted); width: 240px; }
    .list-search input { background: none; border: none; outline: none; font-family: 'DM Sans', sans-serif; font-size: 13px; color: var(--ink); width: 100%; }
    .email-list { flex: 1; overflow-y: auto; }
    .email-item { display: flex; align-items: flex-start; gap: 14px; padding: 14px 28px; border-bottom: 1px solid #faf3d0; cursor: pointer; transition: background .15s; }
    .email-item:hover { background: var(--yellow); }
    .email-item.unread { background: #fffef5; }
    .email-item.unread .email-item-subject { font-weight: 600; }
    .email-avatar { width: 36px; height: 36px; border-radius: 50%; background: var(--accent); color: var(--white); display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 600; flex-shrink: 0; }
    .email-item-body { flex: 1; min-width: 0; }
    .email-item-top { display: flex; align-items: center; justify-content: space-between; margin-bottom: 3px; }
    .email-item-from { font-size: 13px; font-weight: 500; color: var(--ink); }
    .email-item-time { font-size: 11px; color: var(--muted); flex-shrink: 0; }
    .email-item-subject { font-size: 13px; color: var(--ink); margin-bottom: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .email-item-preview { font-size: 12px; color: var(--muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .empty-state { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; color: var(--muted); gap: 10px; padding: 60px; }
    .empty-state-icon { font-size: 48px; opacity: .4; }
    .empty-state-text { font-size: 14px; }

    /* ============================================================
       MANAGE USER VIEW (admin only)
    ============================================================ */
    .user-table { width: 100%; border-collapse: collapse; }
    .user-table th { background: var(--yellow); padding: 12px 20px; text-align: left; font-size: 12px; font-weight: 600; color: var(--muted); letter-spacing: 1px; text-transform: uppercase; border-bottom: 2px solid var(--yellow-border); }
    .user-table td { padding: 14px 20px; border-bottom: 1px solid #faf3d0; font-size: 13px; color: var(--ink); vertical-align: middle; }
    .user-table tr:hover td { background: var(--yellow); }
    .user-badge { display: inline-flex; align-items: center; gap: 5px; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
    .user-badge.admin { background: #fde8e8; color: var(--accent); }
    .user-badge.user  { background: var(--blue-hint); color: var(--blue-accent); }
    .btn-add-user { display: flex; align-items: center; gap: 8px; padding: 9px 18px; background: var(--accent); color: var(--white); border: none; border-radius: 8px; font-family: 'DM Sans', sans-serif; font-size: 13px; font-weight: 600; cursor: pointer; transition: all .2s; }
    .btn-add-user:hover { background: #c94444; }
    .btn-delete-user { background: none; border: 1.5px solid #eee; border-radius: 6px; padding: 5px 12px; font-size: 12px; color: var(--muted); cursor: pointer; font-family: 'DM Sans', sans-serif; transition: all .2s; }
    .btn-delete-user:hover { border-color: var(--accent); color: var(--accent); background: #fde8e8; }

    /* ============================================================
       MODALS — Shared base styles
    ============================================================ */
    /* Semua modal overlay */
    #logoutModal, #emailDetailModal, #addUserModal, #inboxDetailModal, #sentDetailModal, #fullPreviewModal {
      display: none; position: fixed; inset: 0; z-index: 1000; align-items: center; justify-content: center;
    }
    #logoutModal { background: rgba(0,0,0,0.35); }
    #emailDetailModal, #addUserModal, #inboxDetailModal, #sentDetailModal, #fullPreviewModal { background: rgba(0,0,0,0.45); }
    #sentDetailModal, #fullPreviewModal { background: rgba(0,0,0,0.5); }

    /* --- Modal: Inbox Detail --- */
    .id-box { background: var(--white); border-radius: 14px; width: 92%; max-width: 620px; max-height: 88vh; display: flex; flex-direction: column; box-shadow: 0 16px 60px rgba(0,0,0,0.2); overflow: hidden; }
    .id-header { padding: 16px 22px; border-bottom: 1px solid var(--yellow-border); display: flex; align-items: flex-start; justify-content: space-between; background: var(--yellow); flex-shrink: 0; }
    .id-subject { font-family: 'DM Serif Display', serif; font-size: 17px; color: var(--ink); line-height: 1.3; }
    .id-date { font-size: 11px; color: var(--muted); margin-top: 4px; }
    .id-close { background: none; border: none; font-size: 22px; cursor: pointer; color: var(--muted); flex-shrink: 0; margin-left: 12px; transition: color .15s; }
    .id-close:hover, .sd-close:hover, .fp-close:hover, .au-close:hover, .ed-close:hover { color: var(--accent); }
    .id-meta { padding: 12px 22px; background: var(--yellow); border-bottom: 1px solid var(--yellow-border); font-size: 12px; color: var(--muted); line-height: 2; flex-shrink: 0; }
    .id-meta strong, .sd-meta strong { color: var(--ink); }
    .id-body { flex: 1; overflow-y: auto; padding: 28px; }
    .id-message, .sd-message, .fp-message, .ed-message { font-size: 14px; color: #333; line-height: 1.85; white-space: pre-wrap; }
    .id-message { line-height: 1.9; word-break: break-word; }
    .id-attachment, .sd-attachment, .fp-attachment, .ed-attachment { display: flex; align-items: center; gap: 10px; background: var(--green-hint); border: 1px solid #c5e8d5; border-radius: 8px; padding: 10px 14px; margin-top: 10px; font-size: 13px; }
    .fp-attachment { border-radius: 6px; padding: 9px 12px; margin-top: 14px; }
    .id-loading { display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 60px; gap: 14px; color: var(--muted); }
    .id-spinner { width: 32px; height: 32px; border: 3px solid var(--yellow-border); border-top-color: var(--blue-accent); border-radius: 50%; animation: spin .7s linear infinite; }
    @keyframes spin { to { transform: rotate(360deg); } }
    .id-footer, .sd-footer { padding: 12px 22px; border-top: 1px solid var(--yellow-border); background: var(--yellow); text-align: center; font-size: 11px; color: var(--muted); flex-shrink: 0; }

    /* --- Modal: Sent Detail --- */
    .sd-box { background: var(--white); border-radius: 14px; width: 92%; max-width: 580px; max-height: 88vh; display: flex; flex-direction: column; box-shadow: 0 16px 60px rgba(0,0,0,0.2); overflow: hidden; }
    .sd-header { padding: 16px 22px; border-bottom: 1px solid var(--yellow-border); display: flex; align-items: flex-start; justify-content: space-between; background: var(--yellow); flex-shrink: 0; }
    .sd-subject { font-family: 'DM Serif Display', serif; font-size: 17px; color: var(--ink); line-height: 1.3; }
    .sd-time { font-size: 11px; color: var(--muted); margin-top: 4px; }
    .sd-close { background: none; border: none; font-size: 22px; cursor: pointer; color: var(--muted); flex-shrink: 0; margin-left: 12px; transition: color .15s; }
    .sd-meta { padding: 12px 22px; background: var(--yellow); border-bottom: 1px solid var(--yellow-border); font-size: 12px; color: var(--muted); line-height: 2; flex-shrink: 0; }
    .sd-body { flex: 1; overflow-y: auto; padding: 28px; }
    .sd-sig, .ed-sig, .fp-sig { margin-top: 20px; padding-top: 16px; border-top: 1px solid var(--yellow-border); font-size: 13px; color: #555; }
    .sd-attachment { margin-top: 16px; }

    /* --- Modal: Full Preview (per-recipient slideshow) --- */
    .fp-box { background: var(--white); border-radius: 14px; width: 92%; max-width: 620px; max-height: 88vh; display: flex; flex-direction: column; box-shadow: 0 16px 60px rgba(0,0,0,0.2); overflow: hidden; }
    .fp-header { padding: 14px 22px; border-bottom: 1px solid var(--yellow-border); display: flex; align-items: center; justify-content: space-between; background: var(--yellow); flex-shrink: 0; }
    .fp-title { font-family: 'DM Serif Display', serif; font-size: 16px; color: var(--ink); }
    .fp-counter { font-size: 11px; color: var(--muted); }
    .fp-close { background: none; border: none; font-size: 20px; cursor: pointer; color: var(--muted); }
    .fp-body { flex: 1; overflow-y: auto; }
    .fp-slide { display: none; }
    .fp-slide.active { display: block; }
    .fp-meta { padding: 10px 22px; background: var(--yellow); border-bottom: 1px solid var(--yellow-border); font-size: 12px; color: var(--muted); line-height: 1.8; }
    .fp-meta strong { color: var(--ink); }
    .fp-content { padding: 24px 28px; }
    .fp-footer-bar { padding: 10px 22px; border-top: 1px solid var(--yellow-border); display: flex; align-items: center; justify-content: space-between; background: var(--yellow); flex-shrink: 0; }
    .fp-nav-btn { background: var(--white); border: 1.5px solid var(--yellow-border); border-radius: 6px; padding: 6px 14px; cursor: pointer; font-size: 13px; font-family: 'DM Sans', sans-serif; transition: all .15s; }
    .fp-nav-btn:hover:not(:disabled) { border-color: var(--blue-accent); color: var(--blue-accent); }
    .fp-nav-btn:disabled { opacity: .35; cursor: default; }

    /* --- Modal: Email Detail (legacy) --- */
    .ed-box { background: var(--white); border-radius: 14px; width: 92%; max-width: 640px; max-height: 88vh; display: flex; flex-direction: column; box-shadow: 0 16px 60px rgba(0,0,0,0.2); overflow: hidden; }
    .ed-header { padding: 16px 24px; background: var(--yellow); border-bottom: 1px solid var(--yellow-border); display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; flex-shrink: 0; }
    .ed-subject { font-family: 'DM Serif Display', serif; font-size: 18px; color: var(--ink); line-height: 1.3; }
    .ed-close { background: none; border: none; font-size: 20px; cursor: pointer; color: var(--muted); flex-shrink: 0; padding: 2px 6px; border-radius: 4px; }
    .ed-meta { padding: 14px 24px; border-bottom: 1px solid var(--yellow-border); display: flex; align-items: center; gap: 12px; }
    .ed-avatar { width: 38px; height: 38px; border-radius: 50%; background: var(--accent); color: var(--white); display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: 600; flex-shrink: 0; }
    .ed-meta-info { flex: 1; }
    .ed-to { font-size: 13px; font-weight: 500; color: var(--ink); }
    .ed-from { font-size: 12px; color: var(--muted); margin-top: 2px; }
    .ed-time { font-size: 11px; color: var(--muted); flex-shrink: 0; }
    .ed-body { flex: 1; overflow-y: auto; padding: 24px 28px; }
    .ed-sig { margin-top: 20px; color: #777; padding-top: 16px; }

    /* --- Modal: Add User (admin only) --- */
    .au-box { background: var(--white); border-radius: 14px; width: 92%; max-width: 440px; box-shadow: 0 16px 60px rgba(0,0,0,0.2); overflow: hidden; }
    .au-header { padding: 18px 24px; background: var(--yellow); border-bottom: 1px solid var(--yellow-border); display: flex; align-items: center; justify-content: space-between; }
    .au-title { font-family: 'DM Serif Display', serif; font-size: 18px; color: var(--ink); }
    .au-close { background: none; border: none; font-size: 22px; cursor: pointer; color: var(--muted); }
    .au-body { padding: 24px; display: flex; flex-direction: column; gap: 16px; }
    .au-footer { padding: 16px 24px; border-top: 1px solid var(--yellow-border); display: flex; gap: 10px; justify-content: flex-end; }
    .btn-au-cancel { padding: 9px 20px; border: 1.5px solid var(--yellow-border); border-radius: 6px; background: var(--white); font-family: 'DM Sans', sans-serif; font-size: 13px; cursor: pointer; }
    .btn-au-submit { padding: 9px 20px; border: none; border-radius: 6px; background: var(--accent); color: var(--white); font-family: 'DM Sans', sans-serif; font-size: 13px; font-weight: 600; cursor: pointer; }
    .btn-au-submit:hover { background: #c94444; }

    /* ============================================================
       SWEETALERT TOAST — Custom styling
    ============================================================ */
    .swal-toast-custom { font-family: 'DM Sans', sans-serif !important; border-radius: 10px !important; font-size: 13px !important; }
    .swal-toast-custom .swal2-title { font-size: 14px !important; font-weight: 600 !important; }
    .swal-toast-custom .swal2-html-container { font-size: 12px !important; margin: 0 !important; }
  </style>
</head>
<body>

<!-- ============================================================
     HEADER — Logo, badge, nama user, tombol logout
============================================================ -->
<header>
  <div class="header-left">
    <div class="logo">Swift<span>Mail</span></div>
    <div class="header-badge">Email Marketing</div>
  </div>
  <div class="header-right">
    <span class="header-user">{{ auth()->user()->name ?? '' }}</span>
    <button class="btn-logout" onclick="confirmLogout()">Logout</button>
  </div>
</header>

<!-- ============================================================
     MODAL: LOGOUT — Konfirmasi keluar
============================================================ -->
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

<!-- ============================================================
     MODAL: EMAIL DETAIL — Detail email (legacy/fallback)
============================================================ -->
<div id="emailDetailModal" onclick="if(event.target===this)closeEmailDetail()">
  <div class="ed-box">
    <div class="ed-header">
      <div class="ed-subject" id="edSubject">—</div>
      <button class="ed-close" onclick="closeEmailDetail()">×</button>
    </div>
    <div class="ed-meta">
      <div class="ed-avatar" id="edAvatar">—</div>
      <div class="ed-meta-info">
        <div class="ed-to" id="edTo">—</div>
        <div class="ed-from" id="edFrom">—</div>
      </div>
      <div class="ed-time" id="edTime">—</div>
    </div>
    <div class="ed-body">
      <div class="ed-message" id="edMessage">—</div>
      <div class="ed-sig" id="edSig"></div>
      <div id="edAttachment"></div>
    </div>
  </div>
</div>

<!-- ============================================================
     MODAL: ADD USER — Tambah pengguna baru (admin only)
============================================================ -->
@if(Auth::user()->is_admin)
<div id="addUserModal" onclick="if(event.target===this)closeAddUser()">
  <div class="au-box">
    <div class="au-header">
      <div class="au-title">Tambah Pengguna Baru</div>
      <button class="au-close" onclick="closeAddUser()">×</button>
    </div>
    <div class="au-body">
      <div class="field-group" style="margin:0;"><label>Nama <span class="req">*</span></label><input type="text" id="auName" placeholder="Nama lengkap" /></div>
      <div class="field-group" style="margin:0;"><label>Email <span class="req">*</span></label><input type="email" id="auEmail" placeholder="email@contoh.com" /></div>
      <div class="field-group" style="margin:0;"><label>Password <span class="req">*</span></label><input type="password" id="auPassword" placeholder="Minimal 8 karakter" /></div>
    </div>
    <div class="au-footer">
      <button class="btn-au-cancel" onclick="closeAddUser()">Batal</button>
      <button class="btn-au-submit" onclick="submitAddUser()">Simpan</button>
    </div>
  </div>
</div>
@endif

<!-- ============================================================
     MODAL: INBOX DETAIL — Buka & baca email masuk
============================================================ -->
<div id="inboxDetailModal" onclick="if(event.target===this)closeInboxDetail()">
  <div class="id-box">
    <div class="id-header">
      <div style="flex:1;min-width:0;">
        <div class="id-subject" id="idSubject">—</div>
        <div class="id-date" id="idDate">—</div>
      </div>
      <button class="id-close" onclick="closeInboxDetail()">×</button>
    </div>
    <div class="id-meta">
      <strong>Dari:</strong> <span id="idFrom">—</span><br>
      <strong>Kepada:</strong> <span id="idTo">—</span>
    </div>
    <div class="id-body" id="idBody">
      <div class="id-loading"><div class="id-spinner"></div><div>Memuat email…</div></div>
    </div>
    <div class="id-footer">Diterima melalui <strong>SwiftMail</strong> &middot; Email Marketing Studio</div>
  </div>
</div>

<!-- ============================================================
     MODAL: SENT DETAIL — Lihat detail email terkirim
============================================================ -->
<div id="sentDetailModal" onclick="if(event.target===this)closeSentDetail()">
  <div class="sd-box">
    <div class="sd-header">
      <div style="flex:1;min-width:0;">
        <div class="sd-subject" id="sdSubject">—</div>
        <div class="sd-time" id="sdTime">—</div>
      </div>
      <button class="sd-close" onclick="closeSentDetail()">×</button>
    </div>
    <div class="sd-meta">
      <strong>Kepada:</strong> <span id="sdTo">—</span><br>
      <strong>Dari:</strong> <span id="sdFrom">—</span><br>
      <span id="sdSentBy"></span><span id="sdStatus"></span>
    </div>
    <div class="sd-body">
      <div class="sd-message" id="sdMessage"></div>
      <div class="sd-sig" id="sdSig"></div>
      <div id="sdAttachment"></div>
      <div id="sdFailReason"></div>
    </div>
    <div class="sd-footer">Dikirim melalui <strong>SwiftMail</strong> &middot; Email Marketing Studio</div>
  </div>
</div>

<!-- ============================================================
     MODAL: FULL PREVIEW — Preview email per-penerima (slideshow)
============================================================ -->
<div id="fullPreviewModal" onclick="if(event.target===this)closeFullPreview()">
  <div class="fp-box">
    <div class="fp-header">
      <div>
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

<!-- ============================================================
     APP BODY — Sidebar + Main Content
============================================================ -->
<div class="app-body">

  <!-- ============================================================
       SIDEBAR — Navigasi utama (collapse on hover)
  ============================================================ -->
  <aside class="sidebar">
    <div class="sidebar-top">
      @if(!Auth::user()->is_admin)
      <!-- Tombol Compose (user only) -->
      <button class="btn-compose" onclick="switchView('compose')">
        <span class="compose-icon">
          <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
        </span>
        <span class="compose-label">Compose</span>
      </button>
      @endif
    </div>

    <nav class="sidebar-nav">
      @if(!Auth::user()->is_admin)
      <!-- Nav: Inbox (user) -->
      <div class="nav-item active" id="nav-inbox" onclick="switchView('inbox')">
        <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/></svg></span>
        <span class="nav-label">Inbox</span><span class="nav-badge" id="inboxBadge">0</span>
      </div>
      <div class="sidebar-divider"></div>
      <!-- Nav: Sent (user) -->
      <div class="nav-item" id="nav-sent" onclick="switchView('sent')">
        <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg></span>
        <span class="nav-label">Sent</span>
      </div>
      <!-- Nav: Draft (user) -->
      <div class="nav-item" id="nav-draft" onclick="switchView('draft')">
        <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg></span>
        <span class="nav-label">Draft</span><span class="nav-badge" id="draftBadge">0</span>
      </div>
      @else
      <!-- Nav: Inbox (admin) -->
      <div class="nav-item active" id="nav-inbox" onclick="switchView('inbox')">
        <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/></svg></span>
        <span class="nav-label">Inbox</span><span class="nav-badge" id="inboxBadge">0</span>
      </div>
      <div class="sidebar-divider"></div>
      <!-- Nav: Sent (admin) -->
      <div class="nav-item" id="nav-sent" onclick="switchView('sent')">
        <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg></span>
        <span class="nav-label">Sent</span>
      </div>
      <div class="sidebar-divider"></div>
      <!-- Nav: Manage User (admin) -->
      <div class="nav-item" id="nav-users" onclick="switchView('users')">
        <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
        <span class="nav-label">Manage User</span>
      </div>
      @endif
    </nav>
  </aside>

  <!-- ============================================================
       MAIN CONTENT — Area tampilan utama
  ============================================================ -->
  <main class="main-content">

    <!-- ============================================================
         VIEW: COMPOSE — Form kirim email + live preview (user only)
    ============================================================ -->
    <div class="compose-view" id="view-compose">
      <!-- Form Panel (kiri) -->
      <div class="form-panel">
        <div class="section-label">Konfigurasi Pengirim</div>
        <div class="field-group">
          <label>Nama Pengirim</label>
          <input type="text" id="senderName" placeholder="Nama perusahaan / brand Anda" oninput="updatePreview()" />
        </div>
        <div class="field-group">
          <label>Subjek Email <span class="req">*</span></label>
          <input type="text" id="emailSubject" placeholder="Contoh: Laporan Bulanan Anda" maxlength="100" oninput="updateCharCount(this,'subjectCount');updatePreview()" />
          <div class="char-count"><span id="subjectCount">0</span>/100</div>
        </div>
        <div class="divider"></div>
        <div class="section-label">Penerima, Pesan & Lampiran</div>
        <div class="recipients-list" id="recipientsList"></div>
        <button class="btn-add-recipient" onclick="addRecipientRow()">+ Tambah Penerima</button>
        <!-- Progress bar pengiriman -->
        <div class="progress-wrap" id="progressWrap">
          <div class="progress-bar-track"><div class="progress-bar-fill" id="progressFill"></div></div>
          <div class="progress-label" id="progressLabel">Mengirim…</div>
        </div>
        <!-- Tombol aksi: Preview, Draft, Kirim -->
        <div class="cta-row">
          <button class="btn-preview" onclick="showFullPreview()">👁 Preview</button>
          <button class="btn-draft" onclick="saveDraft()">📝 Simpan Draft</button>
          <button class="btn-send" id="sendBtn" onclick="handleSend()">Kirim →</button>
        </div>
      </div>

      <!-- Preview Panel (kanan) -->
      <div class="preview-panel">
        <div class="preview-header">
          <div class="preview-title">Preview Email</div>
          <div class="device-toggle">
            <button class="device-btn active" onclick="setDevice('desktop',this)">🖥</button>
            <button class="device-btn" onclick="setDevice('mobile',this)">📱</button>
          </div>
        </div>
        <div class="email-shell" id="emailShell">
          <div class="email-chrome">
            <div class="email-chrome-dots"><div class="dot dot-r"></div><div class="dot dot-y"></div><div class="dot dot-g"></div></div>
            <div class="email-meta" id="emailMeta"><strong>Dari:</strong> —<br><strong>Kepada:</strong> —<br><strong>Subjek:</strong> —</div>
          </div>
          <div class="email-content">
            <div class="email-body-preview" id="previewBody" style="color:var(--muted);font-style:italic;">Isi pesan akan tampil di sini.</div>
            <div id="previewMultiInfo" style="display:none;margin-top:8px;font-size:11px;color:var(--blue-accent);background:var(--blue-hint);padding:5px 10px;border-radius:4px;"></div>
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

    <!-- ============================================================
         VIEW: INBOX — Daftar email masuk
    ============================================================ -->
    <div class="view list-view active" id="view-inbox">
      <div class="list-header">
        <div><div class="list-header-title">Inbox</div><div class="list-header-count" id="inboxCount">Memuat…</div></div>
        <div class="list-search"><span>🔍</span><input type="text" placeholder="Cari email…" oninput="filterList(this.value,'inbox')" /></div>
      </div>
      <div class="email-list" id="inboxList">
        <div class="empty-state">
          <div class="empty-state-icon"><svg viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="#ccc" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/></svg></div>
          <div class="empty-state-text">Inbox kosong</div>
        </div>
      </div>
    </div>

    <!-- ============================================================
         VIEW: SENT — Daftar email terkirim
    ============================================================ -->
    <div class="view list-view" id="view-sent">
      <div class="list-header">
        <div><div class="list-header-title">Sent</div><div class="list-header-count" id="sentCount">Memuat…</div></div>
        <div class="list-search"><span>🔍</span><input type="text" placeholder="Cari email…" oninput="filterList(this.value,'sent')" /></div>
      </div>
      <div class="email-list" id="sentList">
        <div class="empty-state">
          <div class="empty-state-icon"><svg viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="#ccc" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg></div>
          <div class="empty-state-text">Belum ada email sent</div>
        </div>
      </div>
    </div>

    <!-- ============================================================
         VIEW: DRAFT — Daftar email draft tersimpan (user only)
    ============================================================ -->
    <div class="view list-view" id="view-draft">
      <div class="list-header">
        <div><div class="list-header-title">Draft</div><div class="list-header-count" id="draftCount">0 draft</div></div>
        <div class="list-search"><span>🔍</span><input type="text" placeholder="Cari draft…" oninput="filterList(this.value,'draft')" /></div>
      </div>
      <div class="email-list" id="draftList">
        <div class="empty-state">
          <div class="empty-state-icon"><svg viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="#ccc" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg></div>
          <div class="empty-state-text">Belum ada draft tersimpan</div>
        </div>
      </div>
    </div>

    <!-- ============================================================
         VIEW: MANAGE USER — Kelola akun pengguna (admin only)
    ============================================================ -->
    @if(Auth::user()->is_admin)
    <div class="view list-view" id="view-users">
      <div class="list-header">
        <div><div class="list-header-title">Manage User</div><div class="list-header-count" id="usersCount">Memuat…</div></div>
        <button class="btn-add-user" onclick="openAddUser()">
          <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          Tambah Pengguna
        </button>
      </div>
      <div style="flex:1;overflow-y:auto;padding:24px 28px;"><div id="usersTableWrap"></div></div>
    </div>
    @endif

  </main>
</div>

<script>
  /* ============================================================
     KONSTANTA & INISIALISASI
  ============================================================ */
  const SEND_URL = '/send-mail';
  const CSRF = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

  /* ============================================================
     NAVIGASI — Ganti tampilan antar view
  ============================================================ */
  let currentView = 'compose';
  function switchView(view) {
    document.querySelectorAll('.compose-view, .view').forEach(el => el.classList.remove('active'));
    document.querySelectorAll('.nav-item').forEach(el => el.classList.remove('active'));
    document.getElementById(`view-${view}`)?.classList.add('active');
    document.getElementById(`nav-${view}`)?.classList.add('active');
    currentView = view;
    if (view === 'sent')  loadSent();
    if (view === 'inbox') loadInbox();
    if (view === 'draft') loadDraft();
    @if(Auth::user()->is_admin)
    if (view === 'users') loadUsers();
    @endif
  }

  /* ============================================================
     LOGOUT — Konfirmasi & tutup modal
  ============================================================ */
  function confirmLogout() { document.getElementById('logoutModal').style.display = 'flex'; }
  function closeLogout()   { document.getElementById('logoutModal').style.display = 'none'; }

  /* ============================================================
     SWEETALERT TOAST — Notifikasi ringkas
  ============================================================ */
  const SwalToast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 4000, timerProgressBar: true, width: '340px', customClass: { popup: 'swal-toast-custom' } });
  function swalToast(title, text, icon) { SwalToast.fire({ title, text, icon }); }

  /* ============================================================
     COMPOSE — Recipient Rows (tambah/hapus penerima)
  ============================================================ */
  let rowCounter = 0;
  const rows = {};

  function addRecipientRow() {
    const id = ++rowCounter;
    rows[id] = { email: '', body: '', file: null };
    const div = document.createElement('div');
    div.className = 'recipient-row';
    div.id = `row-${id}`;
    div.innerHTML = `
      <div class="recipient-row-header">
        <div class="recipient-number">${id}</div>
        <input type="email" placeholder="email@penerima.com" oninput="rows[${id}].email=this.value;updatePreview()" style="margin:0;font-size:13px;" />
        <button class="btn-remove-row" onclick="removeRow(${id})">×</button>
      </div>
      <textarea id="body-${id}" class="row-textarea" placeholder="Tulis isi pesan untuk penerima ini…" maxlength="3000" oninput="rows[${id}].body=this.value;updatePreview()"></textarea>
      <div class="mini-upload" id="upload-${id}" onclick="document.getElementById('file-${id}').click()">
        <input type="file" id="file-${id}" accept="image/png,application/pdf" onchange="handleRowFile(event,${id})" />
        <span>📎</span>
        <span class="upload-label"><strong>Upload lampiran</strong> — PDF atau PNG (opsional)</span>
        <div class="mini-file-info" id="fileinfo-${id}">
          <span id="fileicon-${id}">📄</span>
          <span class="mini-file-name" id="filename-${id}">—</span>
          <span class="mini-file-size" id="filesize-${id}"></span>
          <button class="mini-remove" onclick="removeRowFile(event,${id})">×</button>
        </div>
      </div>`;
    document.getElementById('recipientsList').appendChild(div);
    updatePreview();
  }

  function removeRow(id) {
    document.getElementById(`row-${id}`)?.remove();
    delete rows[id]; updatePreview();
  }

  /* ============================================================
     COMPOSE — Validasi & Handle File Upload (PNG/PDF, maks 10MB)
  ============================================================ */
  function handleRowFile(event, id) {
    const file = event.target.files[0];
    if (!file) return;
    if (!['image/png', 'application/pdf'].includes(file.type)) {
      swalToast('Lampiran Tidak Valid ❌', 'Lampiran tidak sesuai dengan kriteria yang ada. Hanya PNG dan PDF yang diizinkan.', 'error');
      event.target.value = ''; return;
    }
    if (file.size > 10 * 1024 * 1024) {
      swalToast('File Terlalu Besar ❌', 'Ukuran file maksimal 10MB.', 'error');
      event.target.value = ''; return;
    }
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
    if (b < 1048576) return (b / 1024).toFixed(1) + ' KB';
    return (b / 1048576).toFixed(1) + ' MB';
  }

  function updateCharCount(el, id) { document.getElementById(id).textContent = el.value.length; }

  /* ============================================================
     COMPOSE — Live Preview (update tampilan email kanan)
  ============================================================ */
  function updatePreview() {
    const subject = document.getElementById('emailSubject').value;
    const name    = document.getElementById('senderName').value;
    const activeRows = Object.values(rows).filter(r => r.email);
    document.getElementById('emailMeta').innerHTML = `<strong>Dari:</strong> ${name||'—'}<br><strong>Kepada:</strong> ${activeRows.map(r=>r.email).join(', ')||'—'}<br><strong>Subjek:</strong> ${subject||'—'}`;

    const firstEntry = Object.entries(rows).find(([,r]) => r.email) || Object.entries(rows)[0];
    const firstId = firstEntry?.[0];
    const previewBodyText = firstId ? (document.getElementById(`body-${firstId}`)?.value || '') : '';
    const bodyEl = document.getElementById('previewBody');
    bodyEl.textContent = previewBodyText || 'Isi pesan akan tampil di sini.';
    bodyEl.style.color = previewBodyText ? '#333' : 'var(--muted)';
    bodyEl.style.fontStyle = previewBodyText ? 'normal' : 'italic';

    const multiInfo = document.getElementById('previewMultiInfo');
    if (activeRows.length > 1) { multiInfo.style.display = 'block'; multiInfo.textContent = `+ ${activeRows.length - 1} penerima lain dengan pesan masing-masing`; }
    else { multiInfo.style.display = 'none'; }

    const sigEl = document.getElementById('previewSig');
    if (name) { sigEl.style.display = 'block'; document.getElementById('previewSigName').textContent = name; }
    else { sigEl.style.display = 'none'; }
    document.getElementById('footerSender').textContent = name || 'Nama Pengirim';

    const attachContainer = document.getElementById('previewAttachments');
    attachContainer.innerHTML = '';
    Object.values(rows).forEach(r => {
      if (r.file) {
        const badge = document.createElement('div');
        badge.className = 'email-attach-badge';
        badge.innerHTML = `<span class="attach-icon">${r.file.type==='application/pdf'?'📄':'🖼️'}</span><div><div class="email-attach-name">${r.file.name}</div><div class="email-attach-to">untuk: ${r.email||'—'}</div></div>`;
        attachContainer.appendChild(badge);
      }
    });
  }

  /* ============================================================
     COMPOSE — Full Preview Modal (slideshow per penerima)
  ============================================================ */
  let fpCurrent = 0, fpSlides = [];
  function showFullPreview() {
    const subject = document.getElementById('emailSubject').value || '(Tanpa Subjek)';
    const senderName = document.getElementById('senderName').value || 'Pengirim';
    const activeRows = Object.entries(rows).filter(([,r]) => r.email);
    if (!activeRows.length) { swalToast('Tambahkan Penerima', 'Minimal satu penerima harus diisi.', 'warning'); return; }
    fpSlides = activeRows; fpCurrent = 0;
    document.getElementById('fpTitle').textContent = subject;
    const fpBody = document.getElementById('fpBody');
    fpBody.innerHTML = '';
    activeRows.forEach(([rowId, r], i) => {
      const body = document.getElementById(`body-${rowId}`)?.value || r.body || '';
      const fileHTML = r.file ? `<div class="fp-attachment"><span>${r.file.type==='application/pdf'?'📄':'🖼️'}</span><div><div style="font-weight:500;">${r.file.name}</div><div style="font-size:11px;color:#52b788;">Lampiran · ${formatSize(r.file.size)}</div></div></div>` : '';
      const slide = document.createElement('div');
      slide.className = 'fp-slide' + (i===0?' active':'');
      slide.innerHTML = `<div class="fp-meta"><strong>Kepada:</strong> ${r.email}<br><strong>Dari:</strong> ${senderName}<br><strong>Subjek:</strong> ${subject}</div><div class="fp-content"><div class="fp-message">${body||'<span style="color:#aaa;font-style:italic;">Pesan kosong</span>'}</div><div class="fp-sig">— ${senderName}</div>${fileHTML}</div>`;
      fpBody.appendChild(slide);
    });
    fpUpdateNav();
    document.getElementById('fullPreviewModal').style.display = 'flex';
  }
  function closeFullPreview() { document.getElementById('fullPreviewModal').style.display = 'none'; }
  function fpChange(dir) {
    document.querySelectorAll('.fp-slide')[fpCurrent].classList.remove('active');
    fpCurrent = (fpCurrent + dir + fpSlides.length) % fpSlides.length;
    document.querySelectorAll('.fp-slide')[fpCurrent].classList.add('active');
    fpUpdateNav();
  }
  function fpUpdateNav() {
    document.getElementById('fpCounter').textContent = fpSlides.length > 1 ? `Penerima ${fpCurrent+1} dari ${fpSlides.length}` : '';
    document.getElementById('fpPrev').disabled = fpCurrent === 0;
    document.getElementById('fpNext').disabled = fpCurrent === fpSlides.length - 1;
  }

  /* ============================================================
     COMPOSE — Toggle Device (Desktop / Mobile preview)
  ============================================================ */
  function setDevice(device, btn) {
    document.querySelectorAll('.device-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('emailShell').classList.toggle('mobile', device === 'mobile');
  }

  /* ============================================================
     COMPOSE — Send Email (kirim ke semua penerima satu per satu)
  ============================================================ */
  async function handleSend() {
    const subject    = document.getElementById('emailSubject').value.trim();
    const senderName = document.getElementById('senderName').value.trim();
    const activeRows = Object.entries(rows).filter(([,r]) => r.email.trim());
    if (!activeRows.length) { swalToast('Tambahkan Penerima', 'Minimal satu penerima harus diisi.', 'warning'); return; }
    if (!subject)           { swalToast('Subjek Kosong', 'Subjek email tidak boleh kosong.', 'warning'); return; }
    for (const [rowId, r] of activeRows) {
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(r.email)) { swalToast('Email Tidak Valid', `Format tidak valid: ${r.email}`, 'error'); return; }
      const bodyVal = document.getElementById(`body-${rowId}`)?.value.trim() || r.body.trim();
      rows[rowId].body = bodyVal;
      if (!bodyVal) { swalToast('Pesan Kosong', `Isi pesan untuk ${r.email} belum diisi.`, 'warning'); return; }
    }

    const btn = document.getElementById('sendBtn');
    btn.disabled = true; btn.textContent = `Mengirim ke ${activeRows.length} penerima…`;
    const progressWrap = document.getElementById('progressWrap');
    const progressFill = document.getElementById('progressFill');
    const progressLabel = document.getElementById('progressLabel');
    progressWrap.classList.add('show');
    let successCount = 0, failCount = 0, bounceEmails = [];

    for (let i = 0; i < activeRows.length; i++) {
      const [rowId, r] = activeRows[i];
      progressFill.style.width  = Math.round((i / activeRows.length) * 90) + '%';
      progressLabel.textContent = `Mengirim ke ${r.email}… (${i+1}/${activeRows.length})`;
      const formData = new FormData();
      const bodyVal2 = document.getElementById(`body-${rowId}`)?.value.trim() || r.body;
      formData.append('to', r.email); formData.append('subject', subject);
      formData.append('body', bodyVal2); formData.append('sender_name', senderName);
      formData.append('_token', CSRF);
      if (r.file) formData.append('attachment', r.file);
      try {
        const res  = await fetch(SEND_URL, { method: 'POST', headers: { 'X-CSRF-TOKEN': CSRF }, body: formData });
        const data = await res.json();
        if (data.success) {
          successCount++;
          sentEmails.unshift({ to: r.email, subject, body: bodyVal2, senderName, time: formatTime(new Date()), hasAttachment: !!r.file, fileName: r.file?.name || null });
          try { localStorage.setItem('swiftmail_sent', JSON.stringify(sentEmails)); } catch(e) {}
        } else {
          failCount++;
          // Notifikasi error spesifik berdasarkan tipe
          if (data.type === 'email_not_found')     swalToast('Email Penerima Tidak Ditemukan ❌', `Email penerima tidak ditemukan: ${r.email}`, 'error');
          else if (data.type === 'invalid_attachment') swalToast('Lampiran Tidak Valid ❌', 'Lampiran tidak sesuai dengan kriteria yang ada. Hanya PNG dan PDF yang diizinkan.', 'error');
          if (data.bounce) bounceEmails.push(data);
        }
      } catch { failCount++; }
    }

    progressFill.style.width = '100%';
    progressLabel.textContent = 'Selesai!';
    setTimeout(() => {
      progressWrap.classList.remove('show');
      progressFill.style.width = '0%';
      btn.disabled = false; btn.textContent = 'Kirim →';
      if (failCount === 0) {
        swalToast('Email Sent! 🎉', `${successCount} email berhasil dikirim.`, 'success');
        resetForm(); if (activeDraftId) { deleteDraft(activeDraftId); activeDraftId = null; }
      } else if (successCount > 0) {
        swalToast('Sebagian Terkirim ⚠️', `${successCount} berhasil, ${failCount} gagal.`, 'warning');
        bounceEmails.forEach(b => addBounceToInbox(b)); resetForm();
        if (activeDraftId) { deleteDraft(activeDraftId); activeDraftId = null; }
      } else {
        swalToast('Gagal Mengirim ❌', 'Semua email gagal terkirim. Periksa konfigurasi SMTP.', 'error');
        bounceEmails.forEach(b => addBounceToInbox(b));
      }
      inboxLoaded = false; switchView('inbox');
    }, 600);
  }

  /* ============================================================
     COMPOSE — Reset Form ke kondisi awal
  ============================================================ */
  function resetForm() {
    document.getElementById('emailSubject').value = '';
    document.getElementById('senderName').value   = '';
    document.getElementById('subjectCount').textContent = '0';
    document.getElementById('recipientsList').innerHTML = '';
    rowCounter = 0;
    Object.keys(rows).forEach(k => delete rows[k]);
    addRecipientRow(); updatePreview();
  }

  /* ============================================================
     INBOX — Load, Render, & Buka Detail Email
  ============================================================ */
  let bounceNotifications = JSON.parse(localStorage.getItem('swiftmail_bounces') || '[]');
  let inboxEmails = [], inboxLoaded = false;

  // Tambah notifikasi bounce (email gagal terkirim) ke inbox
  function addBounceToInbox(data) {
    const bounce = {
      uid: 'bounce_' + Date.now() + '_' + Math.random().toString(36).substr(2,5),
      from_name: 'Mailer Daemon', from_email: 'mailer-daemon@swiftmail',
      subject: `Delivery Failed: ${data.subject}`, preview: `Pesan ke ${data.to} gagal terkirim.`,
      date: new Date().toISOString(), is_seen: false, has_attachments: false,
      is_bounce: true, bounce_to: data.to, bounce_body: data.body, bounce_reason: data.message,
    };
    bounceNotifications.unshift(bounce);
    try { localStorage.setItem('swiftmail_bounces', JSON.stringify(bounceNotifications)); } catch(e) {}
  }

  async function loadInbox() {
    if (inboxLoaded) { renderInbox(inboxEmails); return; }
    const list = document.getElementById('inboxList');
    list.innerHTML = `<div class="id-loading"><div class="id-spinner"></div><div>Memuat inbox…</div></div>`;
    document.getElementById('inboxCount').textContent = 'Memuat…';
    try {
      const res  = await fetch('/inbox/emails', { headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' } });
      const data = await res.json();
      if (!data.success) {
        list.innerHTML = `<div class="empty-state"><div class="empty-state-icon" style="font-size:40px;">⚠️</div><div class="empty-state-text" style="color:var(--accent);font-weight:500;">Gagal memuat inbox</div><div style="font-size:12px;color:var(--muted);text-align:center;max-width:320px;">${data.message}</div><button onclick="inboxLoaded=false;loadInbox()" style="margin-top:12px;padding:8px 20px;border:1.5px solid var(--yellow-border);border-radius:20px;background:var(--white);font-family:'DM Sans',sans-serif;font-size:13px;cursor:pointer;">🔄 Coba Lagi</button></div>`;
        document.getElementById('inboxCount').textContent = 'Gagal memuat'; return;
      }
      inboxEmails = data.emails; inboxLoaded = true; renderInbox(inboxEmails);
    } catch {
      list.innerHTML = `<div class="empty-state"><div class="empty-state-icon" style="font-size:40px;">📡</div><div class="empty-state-text">Tidak dapat terhubung ke server</div><button onclick="inboxLoaded=false;loadInbox()" style="margin-top:12px;padding:8px 20px;border:1.5px solid var(--yellow-border);border-radius:20px;background:var(--white);font-family:'DM Sans',sans-serif;font-size:13px;cursor:pointer;">🔄 Coba Lagi</button></div>`;
      document.getElementById('inboxCount').textContent = 'Error';
    }
  }

  function renderInbox(emails) {
    const list  = document.getElementById('inboxList');
    const allEmails = [...bounceNotifications, ...emails];
    const unread = allEmails.filter(e => !e.is_seen).length;
    document.getElementById('inboxCount').textContent = unread > 0 ? `${allEmails.length} email · ${unread} belum dibaca` : `${allEmails.length} email`;
    document.getElementById('inboxBadge').textContent = unread > 0 ? unread : '';
    if (!allEmails.length) {
      list.innerHTML = `<div class="empty-state"><div class="empty-state-icon"><svg viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="#ccc" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/></svg></div><div class="empty-state-text">Inbox kosong</div></div>`; return;
    }
    list.innerHTML = allEmails.map((e, i) => {
      const isBounce = e.is_bounce;
      const avatarBg = isBounce ? '#e05252' : stringToColor(e.from_name);
      const avatarIcon = isBounce ? '⚠️' : (e.from_name||'?')[0].toUpperCase();
      return `<div class="email-item${e.is_seen ? '' : ' unread'}" id="inbox-item-${i}" onclick="${isBounce ? `openBounceDetail('${e.uid}')` : `openInboxDetail('${e.uid}', ${i})`}">
        <div class="email-avatar" style="background:${avatarBg};font-size:${isBounce?'16px':'13px'}">${avatarIcon}</div>
        <div class="email-item-body">
          <div class="email-item-top"><div class="email-item-from" style="${isBounce?'color:var(--accent);':''}">${escHtml(e.from_name)}</div><div class="email-item-time">${formatInboxDate(e.date)}</div></div>
          <div class="email-item-subject" style="${isBounce?'color:var(--accent);':''}">${escHtml(e.subject)}</div>
          <div class="email-item-preview">${escHtml(e.preview || '')}${e.has_attachments ? ' 📎' : ''}</div>
        </div>
        <span style="font-size:18px;color:#ccc;flex-shrink:0;padding-left:6px;align-self:center;">›</span>
      </div>`;
    }).join('');
  }

  // Buka detail email bounce (delivery failed)
  function openBounceDetail(uid) {
    const bounce = bounceNotifications.find(b => b.uid === uid);
    if (!bounce) return;
    bounce.is_seen = true;
    try { localStorage.setItem('swiftmail_bounces', JSON.stringify(bounceNotifications)); } catch(e) {}
    document.getElementById('idSubject').textContent = bounce.subject;
    document.getElementById('idDate').textContent    = 'Diterima · ' + formatInboxDate(bounce.date);
    document.getElementById('idFrom').textContent    = 'Mailer Daemon <mailer-daemon@swiftmail>';
    document.getElementById('idTo').textContent      = bounce.bounce_to;
    document.getElementById('idBody').innerHTML      = `
      <div style="background:#fde8e8;border:1px solid #f5c6c6;border-radius:8px;padding:16px 20px;margin-bottom:20px;">
        <div style="font-weight:600;color:var(--accent);margin-bottom:6px;">⚠️ Pesan Gagal Terkirim</div>
        <div style="font-size:13px;color:#333;">${escHtml(bounce.bounce_reason)}</div>
      </div>
      <div style="font-size:12px;color:var(--muted);margin-bottom:8px;">Isi pesan yang gagal dikirim:</div>
      <div class="id-message" style="background:var(--yellow);border-radius:8px;padding:16px;">${escHtml(bounce.bounce_body)}</div>`;
    document.getElementById('inboxDetailModal').style.display = 'flex';
    const unread = [...bounceNotifications, ...inboxEmails].filter(e => !e.is_seen).length;
    document.getElementById('inboxBadge').textContent = unread > 0 ? unread : '';
  }

  // Buka detail email inbox biasa (via API)
  async function openInboxDetail(uid, idx) {
    document.getElementById('idSubject').textContent = '…';
    document.getElementById('idDate').textContent    = '…';
    document.getElementById('idFrom').textContent    = '…';
    document.getElementById('idTo').textContent      = '…';
    document.getElementById('idBody').innerHTML      = `<div class="id-loading"><div class="id-spinner"></div><div>Memuat email…</div></div>`;
    document.getElementById('inboxDetailModal').style.display = 'flex';
    try {
      const res  = await fetch(`/inbox/emails/${uid}`, { headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' } });
      const data = await res.json();
      if (!data.success) { document.getElementById('idBody').innerHTML = `<div class="empty-state"><div class="empty-state-text" style="color:var(--accent);">${data.message}</div></div>`; return; }
      document.getElementById('idSubject').textContent = data.subject;
      document.getElementById('idDate').textContent    = 'Diterima · ' + formatInboxDate(data.date);
      document.getElementById('idFrom').textContent    = `${data.from_name} <${data.from_email}>`;
      document.getElementById('idTo').textContent      = data.to;
      let bodyHTML = `<div class="id-message">${escHtml(data.body)}</div>`;
      if (data.attachments?.length) {
        bodyHTML += data.attachments.map(a => `<div class="id-attachment"><span style="font-size:18px;">${a.type==='application/pdf'?'📄':'🖼️'}</span><div><div style="font-weight:500;color:#2c2c2c;">${escHtml(a.name)}</div><div style="font-size:11px;color:var(--green-accent);">${formatSize(a.size)} · ${a.type}</div></div></div>`).join('');
      }
      document.getElementById('idBody').innerHTML = bodyHTML;
      if (idx !== undefined && inboxEmails[idx]) {
        inboxEmails[idx].is_seen = true;
        document.getElementById(`inbox-item-${idx}`)?.classList.remove('unread');
        const unread = inboxEmails.filter(e => !e.is_seen).length;
        document.getElementById('inboxBadge').textContent = unread > 0 ? unread : '';
      }
    } catch { document.getElementById('idBody').innerHTML = `<div class="empty-state"><div class="empty-state-text">Gagal memuat email</div></div>`; }
  }

  function closeInboxDetail() { document.getElementById('inboxDetailModal').style.display = 'none'; }
  function closeEmailDetail() { document.getElementById('emailDetailModal').style.display = 'none'; }

  /* ============================================================
     SENT — Load, Render, & Buka Detail Email Terkirim
  ============================================================ */
  let sentEmails = JSON.parse(localStorage.getItem('swiftmail_sent') || '[]');

  async function loadSent() {
    @if(Auth::user()->is_admin)
    const list = document.getElementById('sentList');
    list.innerHTML = `<div class="id-loading"><div class="id-spinner"></div><div>Memuat data sent…</div></div>`;
    try {
      const res  = await fetch('/sent/emails', { headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' } });
      const data = await res.json();
      if (!data.success) { list.innerHTML = `<div class="empty-state"><div class="empty-state-text" style="color:var(--accent);">Gagal memuat data.</div></div>`; return; }
      sentEmails = data.emails; renderSent();
    } catch { list.innerHTML = `<div class="empty-state"><div class="empty-state-text">Gagal terhubung ke server.</div></div>`; }
    @else
    renderSent();
    @endif
  }

  function renderSent() {
    const list = document.getElementById('sentList');
    document.getElementById('sentCount').textContent = `${sentEmails.length} email sent`;
    if (!sentEmails.length) {
      list.innerHTML = `<div class="empty-state"><div class="empty-state-icon"><svg viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="#ccc" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg></div><div class="empty-state-text">No sent emails yet</div></div>`; return;
    }
    list.innerHTML = sentEmails.map((e, i) => {
      const isFailed = e.status === 'failed';
      return `<div class="email-item" onclick="openSentDetail(${i})">
        <div class="email-avatar" style="background:${isFailed?'#e05252':'var(--accent)'};">${e.to[0].toUpperCase()}</div>
        <div class="email-item-body">
          <div class="email-item-top"><div class="email-item-from">${e.to}</div><div class="email-item-time">${e.time}</div></div>
          <div class="email-item-subject">${e.subject} ${isFailed?'<span style="font-size:11px;color:#e05252;background:#fde8e8;padding:2px 7px;border-radius:10px;margin-left:4px;">Gagal</span>':'<span style="font-size:11px;color:#52b788;background:#e8f8f0;padding:2px 7px;border-radius:10px;margin-left:4px;">Terkirim</span>'}</div>
          <div class="email-item-preview">${e.sentBy?`<span style="color:var(--blue-accent);">oleh ${e.sentBy}</span> · `:''}${e.body}${e.hasAttachment?' 📎':''}</div>
        </div>
        <span style="font-size:18px;color:#ccc;flex-shrink:0;padding-left:6px;align-self:center;">›</span>
      </div>`;
    }).join('');
  }

  function openSentDetail(i) {
    const e = sentEmails[i];
    const isFailed = e.status === 'failed';
    document.getElementById('sdSubject').textContent = e.subject || '(Tanpa Subjek)';
    document.getElementById('sdTime').textContent    = 'Dikirim · ' + e.time;
    document.getElementById('sdTo').textContent      = e.to;
    document.getElementById('sdFrom').textContent    = e.senderName || 'Pengirim';
    document.getElementById('sdSentBy').innerHTML    = e.sentBy ? `<strong>Dikirim oleh:</strong> ${escHtml(e.sentBy)}<br>` : '';
    document.getElementById('sdStatus').innerHTML    = `<strong>Status:</strong> <span style="color:${isFailed?'#e05252':'#52b788'};font-weight:600;">${isFailed?'Gagal':'Terkirim'}</span>`;
    document.getElementById('sdMessage').textContent = e.body || '';
    document.getElementById('sdSig').textContent     = e.senderName ? `— ${e.senderName}` : '';
    document.getElementById('sdAttachment').innerHTML = (e.hasAttachment && e.fileName) ? `<div class="sd-attachment"><span style="font-size:18px;">${e.fileName.toLowerCase().endsWith('.pdf')?'📄':'🖼️'}</span><div><div style="font-weight:500;color:#2c2c2c;">${escHtml(e.fileName)}</div><div style="font-size:11px;color:var(--green-accent);">Lampiran terkirim</div></div></div>` : '';
    document.getElementById('sdFailReason').innerHTML = (isFailed && e.failReason) ? `<div style="background:#fde8e8;border:1px solid #f5c6c6;border-radius:8px;padding:12px 16px;margin-top:14px;font-size:13px;color:#c0392b;">${escHtml(e.failReason)}</div>` : '';
    document.getElementById('sentDetailModal').style.display = 'flex';
  }

  function closeSentDetail() { document.getElementById('sentDetailModal').style.display = 'none'; }

  /* ============================================================
     DRAFT — Simpan, Load, Render, Muat ke Form, & Hapus Draft
  ============================================================ */
  let drafts = [], activeDraftId = null;

  async function saveDraft() {
    const subject    = document.getElementById('emailSubject').value.trim();
    const senderName = document.getElementById('senderName').value.trim();
    const activeRows = Object.entries(rows).filter(([,r]) => r.email || r.body);
    if (!subject && !activeRows.length) { swalToast('Draft Kosong', 'Tidak ada yang bisa disimpan.', 'warning'); return; }
    const recipients = activeRows.map(([rowId, r]) => ({ email: r.email, body: document.getElementById(`body-${rowId}`)?.value || r.body }));
    try {
      const res  = await fetch('/drafts', { method: 'POST', headers: { 'X-CSRF-TOKEN': CSRF, 'Content-Type': 'application/json', 'Accept': 'application/json' }, body: JSON.stringify({ subject, sender_name: senderName, recipients }) });
      const data = await res.json();
      if (data.success) {
        drafts.unshift(data.draft);
        document.getElementById('draftBadge').textContent = drafts.length;
        swalToast('Draft Tersimpan 📝', `"${subject || 'Tanpa subjek'}" disimpan.`, 'success');
      } else { swalToast('Gagal', 'Draft gagal disimpan.', 'error'); }
    } catch { swalToast('Error', 'Gagal menyimpan draft.', 'error'); }
  }

  async function loadDraft() {
    const list = document.getElementById('draftList');
    list.innerHTML = `<div class="id-loading"><div class="id-spinner"></div><div>Memuat draft…</div></div>`;
    try {
      const res  = await fetch('/drafts', { headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' } });
      const data = await res.json();
      if (!data.success) { list.innerHTML = `<div class="empty-state"><div class="empty-state-text">Gagal memuat draft.</div></div>`; return; }
      drafts = data.drafts;
      document.getElementById('draftBadge').textContent = drafts.length || '';
      renderDraft();
    } catch { list.innerHTML = `<div class="empty-state"><div class="empty-state-text">Gagal terhubung ke server.</div></div>`; }
  }

  function renderDraft() {
    const list = document.getElementById('draftList');
    document.getElementById('draftCount').textContent = `${drafts.length} draft`;
    if (!drafts.length) {
      list.innerHTML = `<div class="empty-state"><div class="empty-state-icon"><svg viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="#ccc" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg></div><div class="empty-state-text">Belum ada draft tersimpan</div></div>`; return;
    }
    list.innerHTML = drafts.map((d, i) => `
      <div class="email-item" onclick="loadDraftItem(${i})">
        <div class="email-avatar" style="background:var(--blue-accent);">📝</div>
        <div class="email-item-body">
          <div class="email-item-top"><div class="email-item-from">${d.senderName || 'Tanpa pengirim'}</div><div class="email-item-time">${d.time}</div></div>
          <div class="email-item-subject">${d.subject || '(Tanpa subjek)'}</div>
          <div class="email-item-preview">${d.recipients.map(r=>r.email).join(', ') || 'Belum ada penerima'}</div>
        </div>
        <button onclick="event.stopPropagation();deleteDraft(${d.id})" style="background:none;border:none;cursor:pointer;color:var(--muted);font-size:16px;padding:4px 8px;border-radius:4px;" title="Hapus">🗑</button>
      </div>`).join('');
  }

  function loadDraftItem(i) {
    const d = drafts[i];
    activeDraftId = d.id;
    document.getElementById('emailSubject').value = d.subject || '';
    document.getElementById('senderName').value   = d.senderName || '';
    document.getElementById('subjectCount').textContent = (d.subject || '').length;
    document.getElementById('recipientsList').innerHTML = '';
    rowCounter = 0; Object.keys(rows).forEach(k => delete rows[k]);
    d.recipients.forEach(r => {
      addRecipientRow();
      const lastId = rowCounter;
      rows[lastId].email = r.email; rows[lastId].body = r.body;
      const emailInput = document.querySelector(`#row-${lastId} input[type="email"]`);
      if (emailInput) emailInput.value = r.email;
      const textarea = document.getElementById(`body-${lastId}`);
      if (textarea) textarea.value = r.body;
    });
    updatePreview(); switchView('compose');
    swalToast('Draft Dimuat', 'Draft berhasil dimuat ke form.', 'success');
  }

  async function deleteDraft(id) {
    try {
      const res  = await fetch(`/drafts/${id}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' } });
      const data = await res.json();
      if (data.success) {
        drafts = drafts.filter(d => d.id !== id);
        document.getElementById('draftBadge').textContent = drafts.length || '';
        renderDraft(); swalToast('Draft Dihapus', '', 'success');
      }
    } catch { swalToast('Error', 'Gagal menghapus draft.', 'error'); }
  }

  /* ============================================================
     UTILITY — Filter list, format tanggal/waktu, helpers
  ============================================================ */
  function filterList(q, type) {
    document.querySelectorAll(`#${type}List .email-item`).forEach(el => {
      el.style.display = el.textContent.toLowerCase().includes(q.toLowerCase()) ? '' : 'none';
    });
  }

  function formatTime(d) {
    const now = new Date();
    return d.toDateString() === now.toDateString()
      ? d.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })
      : d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });
  }

  function formatInboxDate(dateStr) {
    const d = new Date(dateStr), now = new Date();
    if (d.toDateString() === now.toDateString()) return d.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
    if ((now - d) / 86400000 < 7) return d.toLocaleDateString('id-ID', { weekday: 'short' });
    return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: d.getFullYear() !== now.getFullYear() ? 'numeric' : undefined });
  }

  function stringToColor(str) {
    const colors = ['#e05252','#5ba4cf','#52b788','#e67e22','#9b59b6','#1abc9c','#e74c3c','#3498db'];
    let hash = 0;
    for (let i = 0; i < (str||'').length; i++) hash = str.charCodeAt(i) + ((hash << 5) - hash);
    return colors[Math.abs(hash) % colors.length];
  }

  function escHtml(str) {
    return (str||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
  }

  /* ============================================================
     INISIALISASI — Tampilkan view pertama sesuai role
  ============================================================ */
  @if(Auth::user()->is_admin)
  switchView('inbox');
  @else
  addRecipientRow(); updatePreview(); switchView('inbox');
  if (drafts.length) document.getElementById('draftBadge').textContent = drafts.length;
  @endif

  /* ============================================================
     MANAGE USER — Load, Render, Tambah, & Hapus User (admin only)
  ============================================================ */
  @if(Auth::user()->is_admin)
  async function loadUsers() {
    document.getElementById('usersTableWrap').innerHTML = `<div class="id-loading"><div class="id-spinner"></div><div>Memuat data pengguna…</div></div>`;
    document.getElementById('usersCount').textContent = 'Memuat…';
    try {
      const res  = await fetch('/users', { headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' } });
      const data = await res.json();
      if (!data.success) { swalToast('Gagal', data.message, 'error'); return; }
      renderUsers(data.users);
    } catch { swalToast('Error', 'Gagal memuat data pengguna.', 'error'); }
  }

  function renderUsers(users) {
    document.getElementById('usersCount').textContent = `${users.length} pengguna terdaftar`;
    if (!users.length) { document.getElementById('usersTableWrap').innerHTML = `<div class="empty-state"><div class="empty-state-text">Belum ada pengguna terdaftar</div></div>`; return; }
    document.getElementById('usersTableWrap').innerHTML = `
      <table class="user-table">
        <thead><tr><th>No</th><th>Nama</th><th>Email</th><th>Role</th><th>Terdaftar</th><th>Aksi</th></tr></thead>
        <tbody>${users.map((u, i) => `
          <tr>
            <td style="color:var(--muted);">${i+1}</td>
            <td style="font-weight:500;">${escHtml(u.name)}</td>
            <td>${escHtml(u.email)}</td>
            <td><span class="user-badge ${u.is_admin?'admin':'user'}">${u.is_admin?'👑 Admin':'👤 User'}</span></td>
            <td style="color:var(--muted);">${new Date(u.created_at).toLocaleDateString('id-ID',{day:'numeric',month:'short',year:'numeric'})}</td>
            <td>${u.is_admin?'<span style="font-size:12px;color:var(--muted);">—</span>':`<button class="btn-delete-user" onclick="deleteUser(${u.id},'${escHtml(u.name)}')">Hapus</button>`}</td>
          </tr>`).join('')}
        </tbody>
      </table>`;
  }

  function openAddUser() {
    document.getElementById('auName').value = ''; document.getElementById('auEmail').value = ''; document.getElementById('auPassword').value = '';
    document.getElementById('addUserModal').style.display = 'flex';
    setTimeout(() => document.getElementById('auName').focus(), 100);
  }
  function closeAddUser() { document.getElementById('addUserModal').style.display = 'none'; }

  async function submitAddUser() {
    const name = document.getElementById('auName').value.trim();
    const email = document.getElementById('auEmail').value.trim();
    const password = document.getElementById('auPassword').value;
    if (!name)               { swalToast('Nama Kosong', 'Nama harus diisi.', 'warning'); return; }
    if (!email)              { swalToast('Email Kosong', 'Email harus diisi.', 'warning'); return; }
    if (password.length < 8) { swalToast('Password Terlalu Pendek', 'Minimal 8 karakter.', 'warning'); return; }
    const btn = document.querySelector('.btn-au-submit');
    btn.disabled = true; btn.textContent = 'Menyimpan…';
    try {
      const res  = await fetch('/users', { method: 'POST', headers: { 'X-CSRF-TOKEN': CSRF, 'Content-Type': 'application/json', 'Accept': 'application/json' }, body: JSON.stringify({ name, email, password }) });
      const data = await res.json();
      if (data.success) { closeAddUser(); swalToast('Berhasil! 🎉', `${name} berhasil ditambahkan.`, 'success'); loadUsers(); }
      else { swalToast('Gagal', data.message || 'Email mungkin sudah terdaftar.', 'error'); }
    } catch { swalToast('Error', 'Gagal menyimpan pengguna.', 'error'); }
    finally { btn.disabled = false; btn.textContent = 'Simpan'; }
  }

  async function deleteUser(id, name) {
    const confirm = await Swal.fire({ title: `Hapus ${name}?`, text: 'Pengguna ini tidak akan bisa login lagi.', icon: 'warning', showCancelButton: true, confirmButtonColor: '#e05252', cancelButtonText: 'Batal', confirmButtonText: 'Ya, Hapus' });
    if (!confirm.isConfirmed) return;
    try {
      const res  = await fetch(`/users/${id}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' } });
      const data = await res.json();
      if (data.success) { swalToast('Dihapus', `${name} berhasil dihapus.`, 'success'); loadUsers(); }
      else { swalToast('Gagal', data.message, 'error'); }
    } catch { swalToast('Error', 'Gagal menghapus pengguna.', 'error'); }
  }
  @endif

  /* ============================================================
     LOGIN SUCCESS TOAST — Flash message setelah login
  ============================================================ */
  @if(session('login_success'))
  swalToast('Berhasil Login! 👋', '{{ session("login_success") }}', 'success');
  @endif
</script>
</body>
</html>