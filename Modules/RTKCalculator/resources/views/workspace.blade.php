<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <base href="{{ asset('rtk-calculator/') }}/">
    <title>{{ $project ? $project->name . ' | Proyeksi RTK SIRENATA' : 'Mesin Hitung RTK Makro | SIRENATA' }}</title>

    <link rel="icon" type="image/png" href="logo_kemnaker.png">
    <link rel="stylesheet" href="pustaka/huruf/huruf-angka.css?v=1">
    <link rel="stylesheet" href="pustaka/fontawesome/css/all.min.css?v=6.5.2">
    <link rel="stylesheet" href="pustaka/driver.css?v=1.8.0">
    <link rel="stylesheet" href="rtk-theme.css?v=1">

    <style>
        .sirenata-collab-bar {
            position: sticky;
            top: 0;
            z-index: 80;
            margin-inline: calc(-1 * clamp(16px, 3vw, 48px));
            padding: 8px clamp(16px, 3vw, 48px);
            background: #13416B;
            color: #fff;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px 16px;
            border-bottom: 1px solid rgba(255, 255, 255, .12);
            font-size: 13px;
        }
        .sirenata-collab-left, .sirenata-collab-right {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        .sirenata-bar-sep {
            width: 1px;
            height: 16px;
            background: rgba(255, 255, 255, .18);
            flex-shrink: 0;
        }
        .sirenata-breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 18px;
            margin-bottom: 6px;
            font-size: 13px;
            line-height: 1.4;
            color: #64748B;
        }
        .sirenata-breadcrumb a {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #64748B;
            text-decoration: none;
            font-weight: 500;
            transition: color .15s ease;
        }
        .sirenata-breadcrumb a:hover { color: #13416B; }
        .sirenata-bc-sep {
            font-size: 9px;
            color: #94A3B8;
            user-select: none;
        }
        .sirenata-bc-current {
            color: #1E293B;
            font-weight: 600;
            max-width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        [data-theme="dark"] .sirenata-breadcrumb,
        [data-theme="dark"] .sirenata-breadcrumb a { color: #94A3B8; }
        [data-theme="dark"] .sirenata-breadcrumb a:hover { color: #F8FAFC; }
        [data-theme="dark"] .sirenata-bc-sep { color: #64748B; }
        [data-theme="dark"] .sirenata-bc-current { color: #F1F5F9; }
        .sirenata-proj-name { font-weight: 600; font-size: 14px; color: #fff; letter-spacing: -0.01em; }
        .sr-only {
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
        .sirenata-role-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 3px 9px;
            border-radius: 6px;
            font-size: 11.5px;
            font-weight: 500;
            background: rgba(255, 255, 255, .10);
            border: 1px solid rgba(255, 255, 255, .14);
            color: #E2E8F0;
        }
        .sirenata-role-dot {
            width: 6px;
            height: 6px;
            border-radius: 999px;
            flex-shrink: 0;
        }
        .sirenata-role-pill.is-leader .sirenata-role-dot { background: #34D399; }
        .sirenata-role-pill.is-member .sirenata-role-dot { background: #FBBF24; }
        .sirenata-role-pill.is-sandbox .sirenata-role-dot { background: #94A3B8; }
        .sirenata-sync-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            color: rgba(226, 232, 240, .88);
            font-weight: 500;
            font-variant-numeric: tabular-nums;
        }
        .sirenata-sync-status i { font-size: 12px; color: #93C5FD; }
        .sirenata-presence-wrap { position: relative; display: inline-flex; align-items: center; }
        .sirenata-presence-btn {
            display: inline-flex;
            align-items: center;
            padding: 3px 5px;
            min-height: 36px;
            border-radius: 999px;
            border: 1px solid transparent;
            background: transparent;
            cursor: pointer;
            transition: background-color .15s ease, border-color .15s ease;
        }
        .sirenata-presence-btn:hover {
            background: rgba(255, 255, 255, .10);
            border-color: rgba(255, 255, 255, .16);
        }
        .sirenata-presence-btn:focus-visible { outline: 2px solid #FFFFFF; outline-offset: 2px; }
        .sirenata-presence-stack { display: inline-flex; align-items: center; }
        .sirenata-avatar {
            width: 28px;
            height: 28px;
            border-radius: 999px;
            background: #475569;
            color: #F8FAFC;
            border: 2px solid #13416B;
            font-size: 10.5px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .sirenata-avatar + .sirenata-avatar { margin-left: -6px; }
        .sirenata-avatar.is-leader { background: #2563EB; }
        .sirenata-avatar.is-me { background: #047857; }
        .sirenata-avatar.is-img,
        .sirenata-c-avatar.is-img { object-fit: cover; background: #E2E8F0; }
        .sirenata-presence-pop {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            width: min(280px, calc(100vw - 24px));
            background: #FFFFFF;
            color: #0F172A;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, .14);
            z-index: 135;
            overflow: hidden;
        }
        .sirenata-presence-pop[hidden] { display: none; }
        .sirenata-presence-pop-head {
            padding: 10px 14px;
            background: #FFFFFF;
            border-bottom: 1px solid #F1F5F9;
            font-size: 12px;
            font-weight: 600;
            color: #475569;
        }
        .sirenata-presence-list {
            list-style: none;
            margin: 0;
            padding: 4px 0;
            max-height: 240px;
            overflow-y: auto;
        }
        .sirenata-presence-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 14px;
        }
        .sirenata-presence-item .sirenata-avatar {
            width: 30px;
            height: 30px;
            border: none;
            margin-left: 0;
            flex-shrink: 0;
        }
        .sirenata-presence-info { min-width: 0; flex: 1; }
        .sirenata-presence-name {
            font-size: 13px;
            font-weight: 600;
            color: #0F172A;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .sirenata-presence-meta {
            font-size: 11.5px;
            color: #64748B;
            margin-top: 1px;
        }
        [data-theme="dark"] .sirenata-presence-pop {
            background: #1E293B;
            border-color: #334155;
            color: #F1F5F9;
        }
        [data-theme="dark"] .sirenata-presence-pop-head {
            background: #1E293B;
            border-bottom-color: #334155;
            color: #94A3B8;
        }
        [data-theme="dark"] .sirenata-presence-name { color: #F8FAFC; }
        [data-theme="dark"] .sirenata-presence-meta { color: #94A3B8; }
        .sirenata-bar-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 12px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, .18);
            background: rgba(255, 255, 255, .08);
            color: #fff;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            min-height: 36px;
            transition: background-color .15s ease, border-color .15s ease;
        }
        .sirenata-bar-btn:hover { background: rgba(255, 255, 255, .16); border-color: rgba(255, 255, 255, .28); }
        .sirenata-bar-btn:focus-visible { outline: 2px solid #FFFFFF; outline-offset: 2px; }
        .sirenata-bar-btn.is-primary { background: #0B5CFF; border-color: #0B5CFF; }
        .sirenata-bar-btn.is-primary:hover { background: #094EE0; border-color: #094EE0; }
        .sirenata-count-badge {
            background: rgba(255, 255, 255, .20);
            color: #FFFFFF;
            font-size: 11px;
            font-weight: 600;
            font-variant-numeric: tabular-nums;
            padding: 1px 6px;
            border-radius: 6px;
        }

        /* Google Sheets amber corner triangle on commented rows/cells */
        .rtk-has-comment {
            position: relative;
            cursor: pointer !important;
        }
        .rtk-has-comment::after {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 0;
            height: 0;
            border-style: solid;
            border-width: 0 10px 10px 0;
            border-color: transparent #F59E0B transparent transparent;
            pointer-events: none;
        }
        .rtk-has-comment:hover {
            background-color: #FEF3C7 !important;
        }
        .rtk-cell-focus {
            outline: 2px solid #0B5CFF !important;
            outline-offset: -2px;
            background-color: #DBEAFE !important;
            transition: background-color .4s ease;
        }

        .sirenata-popover {
            position: fixed;
            z-index: 140;
            width: min(350px, calc(100vw - 24px));
            max-height: min(460px, calc(100vh - 32px));
            background: #fff;
            color: #1F2937;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, .14);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        .sirenata-popover[hidden] { display: none; }
        .sirenata-pop-head {
            padding: 10px 14px;
            background: #FFFFFF;
            border-bottom: 1px solid #F1F5F9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }
        .sirenata-pop-title {
            font-size: 12px;
            font-weight: 600;
            color: #13416B;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .sirenata-pop-close {
            width: 32px;
            height: 32px;
            border-radius: 6px;
            border: none;
            background: transparent;
            color: #64748B;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .sirenata-pop-close:hover { background: #F1F5F9; color: #0F172A; }
        .sirenata-pop-close:focus-visible { outline: 2px solid #0B5CFF; outline-offset: 2px; }
        .sirenata-pop-body {
            overflow-y: auto;
            padding: 12px 14px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .sirenata-pop-body .sirenata-comment-card {
            border: none;
            border-radius: 0;
            box-shadow: none;
            padding: 0;
            background: transparent;
            cursor: default;
        }
        .sirenata-pop-body .sirenata-comment-card:hover {
            background: transparent;
            box-shadow: none;
        }
        .sirenata-pop-body .sirenata-comment-card + .sirenata-comment-card {
            padding-top: 12px;
            border-top: 1px solid #F1F5F9;
        }

        .sirenata-drawer {
            position: fixed;
            top: 0;
            right: 0;
            bottom: 0;
            width: min(400px, 92vw);
            background: #FFFFFF;
            color: #0F172A;
            z-index: 120;
            box-shadow: -4px 0 20px rgba(15, 23, 42, .10);
            border-left: 1px solid #E2E8F0;
            display: flex;
            flex-direction: column;
        }
        .toast-wrap { z-index: 160 !important; }
        .toast-wrap.toast-samping,
        :root[data-tampilan="lembar"] .toast-wrap.toast-samping {
            left: 18px;
            right: auto;
            align-items: flex-start;
        }
        @media (max-width: 560px) {
            .toast-wrap.toast-samping,
            :root[data-tampilan="lembar"] .toast-wrap.toast-samping {
                left: 14px;
                right: 14px;
            }
        }
        .sirenata-drawer[hidden] { display: none; }
        .sirenata-drawer-head {
            padding: 12px 16px;
            border-bottom: 1px solid #F1F5F9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #fff;
        }
        .sirenata-drawer-head h2 { margin: 0; font-size: 15px; font-weight: 600; color: #0F172A; }
        .sirenata-drawer-close {
            width: 36px; height: 36px;
            border-radius: 8px;
            border: none;
            background: transparent;
            color: #64748B;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .sirenata-drawer-close:hover { background: #F1F5F9; color: #0F172A; }
        .sirenata-drawer-close:focus-visible { outline: 2px solid #0B5CFF; outline-offset: 2px; }
        .sirenata-drawer-tabs {
            display: flex;
            gap: 20px;
            padding: 0 16px;
            background: #fff;
            border-bottom: 1px solid #E2E8F0;
        }
        .sirenata-dtab {
            min-height: 40px;
            padding: 8px 2px;
            margin-bottom: -1px;
            border: none;
            border-bottom: 2px solid transparent;
            border-radius: 0;
            background: transparent;
            color: #64748B;
            font-size: 12.5px;
            font-weight: 500;
            cursor: pointer;
            transition: color .15s ease, border-color .15s ease;
        }
        .sirenata-dtab:hover { color: #0F172A; }
        .sirenata-dtab:focus-visible { outline: 2px solid #0B5CFF; outline-offset: -2px; }
        .sirenata-dtab.is-active {
            border-bottom-color: #13416B;
            color: #13416B;
            font-weight: 600;
        }
        .sirenata-comment-list {
            flex: 1;
            overflow-y: auto;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 0;
        }
        .sirenata-empty-comments {
            text-align: center;
            color: #64748B;
            font-size: 13px;
            padding: 36px 20px;
            line-height: 1.5;
        }

        .sirenata-comment-card {
            border: none;
            border-bottom: 1px solid #F1F5F9;
            border-radius: 0;
            padding: 14px 16px;
            background: #fff;
            box-shadow: none;
            transition: background-color .15s ease;
            cursor: pointer;
        }
        .sirenata-comment-card:hover {
            background: #F8FAFC;
        }
        .sirenata-comment-card.is-active {
            background: #F4F8FE;
            box-shadow: inset 3px 0 0 #0B5CFF;
        }
        .sirenata-comment-card.is-resolved {
            background: #FAFAFB;
            opacity: .78;
        }
        .sirenata-c-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
        }
        .sirenata-c-author-row {
            display: flex;
            align-items: center;
            gap: 9px;
            min-width: 0;
        }
        .sirenata-c-avatar {
            width: 28px;
            height: 28px;
            border-radius: 999px;
            background: #E2E8F0;
            color: #334155;
            font-size: 11px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .sirenata-c-avatar.is-leader { background: #13416B; color: #fff; }
        .sirenata-c-meta { min-width: 0; }
        .sirenata-c-name-line {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }
        .sirenata-c-name {
            font-size: 13px;
            font-weight: 600;
            color: #0F172A;
            line-height: 1.25;
        }
        .sirenata-c-role {
            font-size: 10.5px;
            font-weight: 600;
            padding: 1px 6px;
            border-radius: 4px;
            background: #F1F5F9;
            color: #475569;
        }
        .sirenata-c-role.is-leader { background: #EEF5FC; color: #13416B; }
        .sirenata-c-time { font-size: 11px; color: #64748B; display: block; margin-top: 1px; }
        .sirenata-comment-card:focus-visible {
            outline: 2px solid #0B5CFF;
            outline-offset: -2px;
        }
        .sirenata-c-resolve-icon {
            width: 32px;
            height: 32px;
            border-radius: 6px;
            border: 1px solid transparent;
            background: transparent;
            color: #64748B;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: background-color .15s ease, color .15s ease;
        }
        .sirenata-c-resolve-icon:hover {
            background: #EEF5FC;
            color: #0B5CFF;
        }
        .sirenata-c-resolve-icon:focus-visible { outline: 2px solid #0B5CFF; outline-offset: 2px; }
        .sirenata-c-resolve-icon.is-resolved {
            background: #ECFDF5;
            color: #047857;
        }
        .sirenata-c-anchor {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-top: 8px;
            padding: 2px 7px;
            border-radius: 5px;
            background: #F1F5F9;
            color: #334155;
            font-size: 11px;
            font-weight: 500;
            max-width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .sirenata-c-body {
            margin: 8px 0 0;
            font-size: 13.5px;
            line-height: 1.5;
            color: #1E293B;
            white-space: pre-wrap;
            word-break: break-word;
        }
        .sirenata-replies {
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid #F1F5F9;
            display: flex;
            flex-direction: column;
            gap: 9px;
        }
        .sirenata-reply {
            display: flex;
            gap: 8px;
            align-items: flex-start;
        }
        .sirenata-reply .sirenata-c-avatar {
            width: 24px;
            height: 24px;
            font-size: 10px;
        }
        .sirenata-reply-content { flex: 1; min-width: 0; }
        .sirenata-reply-head {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 6px;
            font-size: 12px;
        }
        .sirenata-reply-content .sirenata-c-body {
            margin-top: 2px;
            font-size: 12.5px;
        }
        .sirenata-reply-form {
            margin-top: 10px;
            display: flex;
            gap: 6px;
            align-items: center;
        }
        .sirenata-reply-input {
            flex: 1;
            min-height: 44px;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 12.5px;
            background: #F8FAFC;
            color: #0F172A;
            min-width: 0;
        }
        .sirenata-reply-input:focus {
            background: #fff;
            border-color: #0B5CFF;
            outline: 2px solid #0B5CFF;
            outline-offset: 1px;
        }
        .sirenata-reply-send {
            min-height: 44px;
            border: none;
            border-radius: 8px;
            padding: 8px 14px;
            background: #0B5CFF;
            color: #fff;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            flex-shrink: 0;
        }
        .sirenata-reply-send:hover { background: #094EE0; }
        .sirenata-reply-send:focus-visible { outline: 2px solid #0B5CFF; outline-offset: 2px; }
        .sirenata-drawer-form {
            padding: 12px 16px;
            border-top: 1px solid #E2E8F0;
            background: #F8FAFC;
        }
        .sirenata-anchor-pill {
            font-size: 11.5px;
            font-weight: 500;
            color: #475569;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .sirenata-drawer-form textarea {
            width: 100%;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            padding: 9px 11px;
            font-size: 13px;
            resize: vertical;
            min-height: 68px;
            font-family: inherit;
            background: #fff;
            color: #0F172A;
        }
        .sirenata-drawer-form textarea:focus {
            border-color: #0B5CFF;
            outline: 2px solid #0B5CFF;
            outline-offset: 1px;
        }
        .sirenata-drawer-form button[type="submit"] {
            margin-top: 8px;
            width: 100%;
            min-height: 40px;
            border: none;
            border-radius: 8px;
            background: #0B5CFF;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color .15s ease;
        }
        .sirenata-drawer-form button[type="submit"]:hover { background: #094EE0; }
        .sirenata-drawer-form button[type="submit"]:focus-visible { outline: 2px solid #0B5CFF; outline-offset: 2px; }
        .sirenata-retry-btn {
            margin-top: 10px;
            min-height: 44px;
            padding: 8px 16px;
            border-radius: 8px;
            border: 1px solid #0B5CFF;
            background: #fff;
            color: #0B5CFF;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
        }
        .sirenata-retry-btn:hover { background: #E8F0FE; }
        .sirenata-retry-btn:focus-visible { outline: 2px solid #0B5CFF; outline-offset: 2px; }
        .sirenata-readonly .inp,
        .sirenata-readonly input[type="number"],
        .sirenata-readonly input[type="text"] {
            background: #F1F5F9 !important;
            cursor: not-allowed !important;
        }

        /* Dark Mode Support (R-34) */
        [data-theme="dark"] .sirenata-drawer {
            background: #0F172A;
            color: #F1F5F9;
            border-left-color: #334155;
        }
        [data-theme="dark"] .sirenata-drawer-head,
        [data-theme="dark"] .sirenata-drawer-tabs,
        [data-theme="dark"] .sirenata-drawer-form,
        [data-theme="dark"] .sirenata-pop-head {
            background: #1E293B;
            border-color: #334155;
        }
        [data-theme="dark"] .sirenata-drawer-head h2,
        [data-theme="dark"] .sirenata-c-name,
        [data-theme="dark"] .sirenata-pop-title { color: #F8FAFC; }
        [data-theme="dark"] .sirenata-drawer-close,
        [data-theme="dark"] .sirenata-pop-close { color: #CBD5E1; }
        [data-theme="dark"] .sirenata-drawer-close:hover,
        [data-theme="dark"] .sirenata-pop-close:hover { background: #334155; color: #FFFFFF; }
        [data-theme="dark"] .sirenata-dtab {
            background: transparent;
            border-bottom-color: transparent;
            color: #94A3B8;
        }
        [data-theme="dark"] .sirenata-dtab:hover { color: #FFFFFF; }
        [data-theme="dark"] .sirenata-dtab.is-active {
            background: transparent;
            border-bottom-color: #60A5FA;
            color: #93C5FD;
        }
        [data-theme="dark"] .sirenata-comment-card,
        [data-theme="dark"] .sirenata-popover {
            background: #1E293B;
            border-color: #334155;
            color: #F1F5F9;
        }
        [data-theme="dark"] .sirenata-comment-card:hover { background: #263449; }
        [data-theme="dark"] .sirenata-comment-card.is-resolved { background: #0F172A; }
        [data-theme="dark"] .sirenata-comment-card.is-active {
            background: #1E3A5F;
            box-shadow: inset 3px 0 0 #60A5FA;
        }
        [data-theme="dark"] .sirenata-c-avatar { background: #334155; color: #E2E8F0; }
        [data-theme="dark"] .sirenata-c-avatar.is-leader { background: #2563EB; color: #FFFFFF; }
        [data-theme="dark"] .sirenata-c-body { color: #E2E8F0; }
        [data-theme="dark"] .sirenata-c-time,
        [data-theme="dark"] .sirenata-empty-comments { color: #94A3B8; }
        [data-theme="dark"] .sirenata-c-role { background: #334155; color: #E2E8F0; }
        [data-theme="dark"] .sirenata-c-role.is-leader { background: #1E3A5F; color: #93C5FD; }
        [data-theme="dark"] .sirenata-c-anchor { background: #0F172A; color: #93C5FD; }
        [data-theme="dark"] .sirenata-anchor-pill { background: transparent; color: #94A3B8; }
        [data-theme="dark"] .sirenata-replies,
        [data-theme="dark"] .sirenata-pop-body .sirenata-comment-card + .sirenata-comment-card { border-top-color: #334155; }
        [data-theme="dark"] .sirenata-c-resolve-icon {
            background: #0F172A;
            border-color: #334155;
            color: #60A5FA;
        }
        [data-theme="dark"] .sirenata-c-resolve-icon:hover { background: #1E3A5F; border-color: #60A5FA; }
        [data-theme="dark"] .sirenata-reply-input,
        [data-theme="dark"] .sirenata-drawer-form textarea {
            background: #0F172A;
            border-color: #475569;
            color: #F8FAFC;
        }
        [data-theme="dark"] .sirenata-reply-input:focus,
        [data-theme="dark"] .sirenata-drawer-form textarea:focus {
            background: #0F172A;
            border-color: #60A5FA;
            outline-color: #60A5FA;
        }
        [data-theme="dark"] .sirenata-retry-btn {
            background: #0F172A;
            border-color: #60A5FA;
            color: #93C5FD;
        }
        [data-theme="dark"] .sirenata-readonly .inp,
        [data-theme="dark"] .sirenata-readonly input[type="number"],
        [data-theme="dark"] .sirenata-readonly input[type="text"] {
            background: #1E293B !important;
            color: #94A3B8 !important;
        }
        [data-theme="dark"] .rtk-has-comment:hover { background-color: rgba(245, 158, 11, .22) !important; }
        [data-theme="dark"] .rtk-cell-focus {
            outline-color: #60A5FA !important;
            background-color: rgba(59, 130, 246, .24) !important;
        }

        /* Mobile Reflow for Collaboration Bar (R-03) */
        @media (max-width: 640px) {
            .sirenata-collab-bar {
                position: static;
                padding: 10px 16px;
                gap: 8px;
            }
            .sirenata-collab-left,
            .sirenata-collab-right {
                width: 100%;
                justify-content: space-between;
            }
        }

        /* Reduced Motion Support (R-39) */
        @media (prefers-reduced-motion: reduce) {
            .sirenata-comment-card,
            .sirenata-dtab,
            .sirenata-c-resolve-icon,
            .sirenata-breadcrumb a,
            .rtk-cell-focus {
                transition: none !important;
            }
        }
    </style>

    <script>
        window.SIRENATA_RTK = {
            mode: @js($mode),
            projectId: @js($projectId),
            projectName: @js($project?->name),
            userId: @js((string) auth()->id()),
            role: @js($projectRole),
            canEdit: @js((bool) $canEdit),
            isReadOnly: @js((bool) $isReadOnly),
            revision: @js((int) ($rtkRecord?->revision ?? 0)),
            lastEditedAt: @js($rtkRecord?->last_edited_at?->toIso8601String() ?? $rtkRecord?->updated_at?->toIso8601String()),
            initialData: @js($rtkRecord?->data),
            syncIntervalMs: @js($syncIntervalMs),
            csrfToken: @js(csrf_token()),
            urls: {
                calculate: @js(route('api.rtk-calculator.calculate')),
                save: @js($projectId ? route('api.rtk-calculator.projects.save', ['projectId' => $projectId]) : null),
                sync: @js($projectId ? route('api.rtk-calculator.projects.sync', ['projectId' => $projectId]) : null),
                commentsIndex: @js($projectId ? route('api.rtk-calculator.projects.comments.index', ['projectId' => $projectId]) : null),
                commentsStore: @js($projectId ? route('api.rtk-calculator.projects.comments.store', ['projectId' => $projectId]) : null),
                commentsResolve: @js($projectId ? route('api.rtk-calculator.projects.comments.resolve', ['projectId' => $projectId, 'commentId' => '__ID__']) : null),
            },
        };
    </script>
</head>
<body>
<script>
(function(){
    try{
        var saved = localStorage.getItem('rtk-theme');
        if(saved === 'dark' || saved === 'light'){
            document.documentElement.setAttribute('data-theme', saved);
        }
    }catch(e){}
})();
</script>

<div class="shell">
    <div class="sirenata-collab-bar" role="region" aria-label="Bar kolaborasi proyek RTK">
        <div class="sirenata-collab-left">
            @if ($project)
                <span class="sirenata-proj-name">{{ $project->name }}</span>
                <span class="sirenata-bar-sep" aria-hidden="true"></span>
                <span class="sirenata-role-pill {{ $canEdit ? 'is-leader' : 'is-member' }}">
                    <span class="sirenata-role-dot" aria-hidden="true"></span>
                    <span>{{ $canEdit ? 'Ketua Tim · Edit' : 'Anggota · Komentar' }}</span>
                </span>
            @else
                <span class="sirenata-proj-name">Mode Simulasi Mandiri</span>
                <span class="sirenata-bar-sep" aria-hidden="true"></span>
                <span class="sirenata-role-pill is-sandbox">
                    <span class="sirenata-role-dot" aria-hidden="true"></span>
                    <span>Sandbox</span>
                </span>
            @endif
        </div>

        @if ($project)
            <div class="sirenata-collab-right">
                @php
                    $savedAt = $rtkRecord?->last_edited_at ?? $rtkRecord?->updated_at;
                    $savedClock = $savedAt?->timezone(config('app.timezone'))->format('H.i');
                @endphp
                <span
                    id="sirenataSyncStatus"
                    class="sirenata-sync-status"
                    aria-live="polite"
                    title="{{ $savedClock ? 'Terakhir disimpan pukul ' . $savedClock : 'Belum ada data proyeksi tersimpan' }}"
                >
                    <i class="fas {{ $savedClock ? 'fa-cloud' : 'fa-circle-info' }}" aria-hidden="true"></i>
                    <span id="sirenataSyncText">{{ $savedClock ? 'Disimpan pukul ' . $savedClock : 'Belum ada data tersimpan' }}</span>
                </span>

                <div class="sirenata-presence-wrap">
                    <button
                        type="button"
                        id="sirenataPresenceBtn"
                        class="sirenata-presence-btn"
                        aria-expanded="false"
                        aria-controls="sirenataPresencePop"
                        aria-label="Lihat pengguna yang sedang membuka proyek"
                        hidden
                    >
                        <span id="sirenataPresence" class="sirenata-presence-stack"></span>
                    </button>
                    <div id="sirenataPresencePop" class="sirenata-presence-pop" role="dialog" aria-label="Pengguna aktif di proyek ini" hidden>
                        <div id="sirenataPresencePopHead" class="sirenata-presence-pop-head">Sedang membuka proyek</div>
                        <ul id="sirenataPresenceList" class="sirenata-presence-list"></ul>
                    </div>
                </div>

                @if ($canEdit)
                    <button type="button" id="sirenataBtnSave" class="sirenata-bar-btn is-primary">
                        <i class="fas fa-cloud-arrow-up" aria-hidden="true"></i>
                        <span>Simpan ke Proyek</span>
                    </button>
                @endif

                <button type="button" id="sirenataBtnComments" class="sirenata-bar-btn">
                    <i class="fas fa-comments" aria-hidden="true"></i>
                    <span>Komentar</span>
                    <span id="sirenataCommentCount" class="sirenata-count-badge" hidden>0</span>
                </button>
            </div>
        @endif
    </div>

    <div id="toastWrap" class="toast-wrap" aria-live="polite" aria-atomic="true"></div>
    <div id="toastSamping" class="toast-wrap toast-samping" aria-live="polite" aria-atomic="true"></div>

    <header class="top navbar">
        <div class="brand">
            <img class="nav-logo" src="logo_kemnaker.png" alt="Logo Kementerian Ketenagakerjaan" width="38" height="38">
            <div class="brand-t">
                <h1>Mesin Hitung RTK Makro</h1>
                <div class="brand-sub">
                    <span id="hdTahun"></span>
                    <span id="hdStatus"></span>
                    <span id="hdSimpan" class="hd-simpan" aria-live="polite"></span>
                </div>
            </div>
        </div>
        <nav id="hdLangkah" class="hd-langkah panel-unggah" aria-label="Langkah kerja" hidden></nav>
        <div class="nav-aksi">
            <div id="hdAksi"></div>
            <button id="btnTampilan" class="theme-toggle tampilan-toggle" type="button" aria-pressed="false" hidden>
                <span class="tt-icon" aria-hidden="true">⊞</span>
                <span class="tt-label">Tampilan Excel</span>
            </button>
            <span class="nav-pisah" aria-hidden="true"></span>
            <button id="btnPanduan" class="theme-toggle panduan-toggle" type="button" title="Panduan halaman ini" aria-label="Panduan halaman ini">
                <span class="tt-icon" aria-hidden="true"><svg class="tt-img tt-info" viewBox="0 0 24 24" width="22" height="22"><circle cx="12" cy="12" r="10" fill="currentColor"/><path class="tt-info-i" d="M12 11v6" fill="none" stroke-width="2.4" stroke-linecap="round"/><circle class="tt-info-t" cx="12" cy="7.4" r="1.5"/></svg></span>
                <span class="tt-label">Panduan</span>
            </button>
            <div class="cvd-wrap">
                <button id="btnButaWarna" class="theme-toggle cvd-toggle" type="button" aria-haspopup="menu" aria-expanded="false" aria-controls="menuButaWarna">
                    <span class="tt-icon" aria-hidden="true"><svg class="tt-mata" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg></span>
                    <span class="cvd-caret" aria-hidden="true">▾</span>
                    <span class="tt-label">Mode buta warna</span>
                </button>
                <div id="menuButaWarna" class="cvd-menu" role="menu" aria-label="Mode buta warna" hidden>
                    <div class="cvd-menu-j">Mode buta warna</div>
                    <button type="button" class="cvd-opsi" role="menuitemradio" data-mode="mati" aria-checked="true"><span class="cvd-r"></span><span><b>Mati</b><small>Warna biasa</small></span></button>
                    <button type="button" class="cvd-opsi" role="menuitemradio" data-mode="mh" aria-checked="false"><span class="cvd-r"></span><span><b>Parsial merah-hijau</b><small>Protanopia / deuteranopia.</small></span></button>
                    <button type="button" class="cvd-opsi" role="menuitemradio" data-mode="bk" aria-checked="false"><span class="cvd-r"></span><span><b>Parsial biru-kuning</b><small>Tritanopia.</small></span></button>
                    <button type="button" class="cvd-opsi" role="menuitemradio" data-mode="total" aria-checked="false"><span class="cvd-r"></span><span><b>Total (tanpa warna)</b><small>Makna lewat terang-gelap dan tanda.</small></span></button>
                </div>
            </div>
            <button id="themeToggle" class="theme-toggle" type="button" aria-pressed="false">
                <span class="tt-icon" aria-hidden="true"><svg class="tt-img tt-bulan" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg><svg class="tt-img tt-matahari" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="4.5"/><path d="M12 1.5v2.5M12 20v2.5M1.5 12H4M20 12h2.5M4.6 4.6l1.8 1.8M17.6 17.6l1.8 1.8M4.6 19.4l1.8-1.8M17.6 6.4l1.8-1.8"/></svg></span>
                <span class="tt-label">Mode Gelap</span>
            </button>
        </div>
    </header>

    <nav class="sirenata-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('user.tim-kerja.index') }}">Proyeksi RTK</a>
        <i class="fas fa-chevron-right sirenata-bc-sep" aria-hidden="true"></i>
        <span class="sirenata-bc-current" aria-current="page">{{ $project ? $project->name : 'Simulasi Mandiri' }}</span>
    </nav>

    <div id="pita" class="pita-kerja is-sembunyi" role="toolbar" aria-label="Pita kerja"></div>
    <nav id="langkahBar" class="langkah-bar panel-unggah" aria-label="Langkah kerja"></nav>
    <nav id="indBar" class="indbar is-sembunyi" aria-label="Indikator"></nav>

    <main id="main"></main>
</div>

<nav id="tabLembar" class="tab-lembar is-sembunyi" aria-label="Lembar"></nav>

@if ($project)
    <aside id="rtkCommentDrawer" class="sirenata-drawer" role="dialog" aria-label="Komentar proyeksi RTK" hidden>
        <div class="sirenata-drawer-head">
            <h2>Komentar</h2>
            <button type="button" id="rtkCommentClose" class="sirenata-drawer-close" aria-label="Tutup panel komentar">
                <i class="fas fa-times" aria-hidden="true"></i>
            </button>
        </div>

        <div class="sirenata-drawer-tabs" role="tablist" aria-label="Filter status komentar">
            <button type="button" class="sirenata-dtab is-active" data-comment-filter="open">Terbuka</button>
            <button type="button" class="sirenata-dtab" data-comment-filter="resolved">Selesai</button>
            <button type="button" class="sirenata-dtab" data-comment-filter="all">Semua</button>
        </div>

        <div id="rtkCommentList" class="sirenata-comment-list"></div>

        <form id="rtkCommentForm" class="sirenata-drawer-form">
            <div class="sirenata-anchor-pill">
                <span>Lokasi:</span>
                <strong id="rtkAnchorLabel" style="font-weight: 600; color: inherit;">Umum</strong>
            </div>
            <label for="rtkCommentBody" class="sr-only">Tulis komentar atau catatan proyek</label>
            <textarea id="rtkCommentBody" placeholder="Tulis catatan atau masukan (Alt+Klik sel untuk menandai baris/tahun)..." maxlength="2000" required></textarea>
            <button type="submit" id="rtkCommentSubmit">Kirim Komentar</button>
        </form>
    </aside>

    {{-- Google Sheets Floating Cell Comment Popover --}}
    <div id="rtkCellPopover" class="sirenata-popover" role="dialog" aria-label="Komentar pada sel" hidden>
        <div class="sirenata-pop-head">
            <span id="rtkPopoverTitle" class="sirenata-pop-title">Komentar Sel</span>
            <button type="button" id="rtkPopoverClose" class="sirenata-pop-close" aria-label="Tutup popover komentar">
                <i class="fas fa-times" aria-hidden="true"></i>
            </button>
        </div>
        <div id="rtkPopoverBody" class="sirenata-pop-body"></div>
    </div>
@endif

<script src="pustaka/xlsx.full.min.js?v=0.20.3"></script>
<script src="pustaka/driver.js.iife.js?v=1.8.0"></script>
<script src="data.js?v=6"></script>
<script src="engine.js?v=6"></script>
<script async src="pustaka/jszip.min.js?v=3.10.1"></script>
<script src="template-rtk-makro.js?v=3"></script>
<script src="wilayah-indonesia.js?v=1"></script>
<script src="unduh-template.js?v=12"></script>
<script src="unduh-word.js?v=8"></script>
<script src="app.js?v=183"></script>
<script src="collab-bridge.js?v=16"></script>

<script>
(function(){
    var root = document.documentElement;
    var btn = document.getElementById('btnButaWarna');
    var menu = document.getElementById('menuButaWarna');
    if (btn && menu) {
        var NAMA = { mati: 'Mati', mh: 'Parsial merah-hijau', bk: 'Parsial biru-kuning', total: 'Total (tanpa warna)' };
        var opsi = Array.prototype.slice.call(menu.querySelectorAll('.cvd-opsi'));
        function kini(){ var v = root.getAttribute('data-cvd'); return NAMA[v] && v !== 'mati' ? v : 'mati'; }
        function render(){
            var m = kini();
            btn.setAttribute('aria-pressed', m !== 'mati' ? 'true' : 'false');
            opsi.forEach(function(o){ o.setAttribute('aria-checked', o.getAttribute('data-mode') === m ? 'true' : 'false'); });
        }
        function posisikan(){
            if (menu.hidden) return;
            var r = btn.getBoundingClientRect();
            var vw = document.documentElement.clientWidth || window.innerWidth;
            var w = menu.offsetWidth || 290;
            menu.style.left = Math.max(8, Math.min(Math.max(8, r.right - w), vw - w - 8)) + 'px';
            menu.style.top = (r.bottom + 8) + 'px';
        }
        window.addEventListener('scroll', posisikan, true);
        window.addEventListener('resize', posisikan);
        function buka(nyala){ menu.hidden = !nyala; btn.setAttribute('aria-expanded', nyala ? 'true' : 'false'); posisikan(); }
        btn.addEventListener('click', function(e){ e.stopPropagation(); buka(menu.hidden); });
        opsi.forEach(function(o){
            o.addEventListener('click', function(e){
                e.stopPropagation();
                var m = o.getAttribute('data-mode');
                if (m === 'mati') root.removeAttribute('data-cvd'); else root.setAttribute('data-cvd', m);
                try{ localStorage.setItem('rtk-buta-warna', m); }catch(err){}
                render(); buka(false); btn.focus();
            });
        });
        document.addEventListener('click', function(e){ if (!menu.hidden && !menu.contains(e.target) && e.target !== btn) buka(false); });
        render();
    }

    var tbtn = document.getElementById('themeToggle');
    if (tbtn) {
        var label = tbtn.querySelector('.tt-label');
        function renderTheme(){
            var dark = root.getAttribute('data-theme') === 'dark';
            tbtn.setAttribute('aria-pressed', dark ? 'true' : 'false');
            if (label) label.textContent = dark ? 'Mode Terang' : 'Mode Gelap';
        }
        tbtn.addEventListener('click', function(){
            var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            root.setAttribute('data-theme', next);
            try{ localStorage.setItem('rtk-theme', next); }catch(e){}
            renderTheme();
        });
        renderTheme();
    }
})();
</script>
</body>
</html>
