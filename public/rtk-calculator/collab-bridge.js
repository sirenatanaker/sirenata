'use strict';

/**
 * SIRENATA Collaboration Bridge for Mesin Hitung RTK Makro.
 * Menghubungkan mesin hitung client-side dengan backend Modules/RTKCalculator:
 * - Auto-save & 9-service server calculation snapshot untuk Ketua Tim
 * - Mode read-only + live polling sync berbasis revision untuk Anggota Tim
 * - Presence (siapa yang sedang membuka proyek)
 * - Komentar terikat sel/tabel bergaya Google Sheets (thread + resolve)
 */
(function () {
    const cfg = window.SIRENATA_RTK || {};
    const isProject = cfg.mode === 'project' && !!cfg.projectId;
    const canEdit = Boolean(cfg.canEdit);

    let currentRevision = Number(cfg.revision || 0);
    let lastSavedAtText = formatSavedDateTime(cfg.lastEditedAt) || null;
    let lastSavedDataStr = null;
    let saveTimer = null;
    let saving = false;
    let pendingSave = false;
    let hydrating = false;
    let commentsCache = [];
    let commentFilter = 'open';
    let selectedAnchor = null;
    const DRAFT_KEY = isProject ? `sirenata_rtk_offline_draft_${cfg.projectId}` : null;

    function saveOfflineDraft() {
        if (!DRAFT_KEY || !canEdit || hydrating) return;
        const payload = collectWorkspacePayload();
        if (!payload) return;
        try {
            localStorage.setItem(DRAFT_KEY, JSON.stringify({
                savedAt: Date.now(),
                revision: currentRevision,
                nama_daerah: payload.nama_daerah,
                data: payload.data,
            }));
        } catch (e) {}
    }

    function readOfflineDraft() {
        if (!DRAFT_KEY || !canEdit) return null;
        try {
            const raw = localStorage.getItem(DRAFT_KEY);
            if (!raw) return null;
            const parsed = JSON.parse(raw);
            return (parsed && parsed.data && parsed.savedAt) ? parsed : null;
        } catch (e) {
            return null;
        }
    }

    function clearOfflineDraft() {
        if (!DRAFT_KEY) return;
        try {
            localStorage.removeItem(DRAFT_KEY);
        } catch (e) {}
    }

    function offerOfflineDraftRecovery() {
        if (!isProject || !canEdit) return;
        const draft = readOfflineDraft();
        if (!draft) return;

        const serverMs = cfg.lastEditedAt ? Date.parse(cfg.lastEditedAt) : 0;
        // Jika server sudah lebih baru dari draf lokal, bersihkan draf lokal agar selalu sinkron
        if (serverMs && draft.savedAt <= serverMs) {
            clearOfflineDraft();
            return;
        }

        const jam = new Date(draft.savedAt).toLocaleString('id-ID', {
            day: 'numeric',
            month: 'long',
            hour: '2-digit',
            minute: '2-digit',
        });

        if (typeof window.konfirmasi === 'function') {
            window.konfirmasi(
                'Pulihkan perubahan yang belum tersimpan?',
                `Ditemukan perubahan lokal yang belum sempat terkirim ke server (terakhir diubah <b>${escapeHtml(jam)}</b>` +
                (draft.nama_daerah ? ` · ${escapeHtml(draft.nama_daerah)}` : '') +
                ').<br>Pilih <b>Pulihkan &amp; Simpan</b> untuk melanjutkan perubahan tersebut dan menyinkronkannya ke server.',
                () => {
                    hydrateFromPayload(draft.data, { keepPage: true, markDirty: true });
                    saveToProject(true);
                },
                {
                    jenis: 'ok',
                    ya: 'Pulihkan & Simpan',
                    kembali: 'Pakai Data Server',
                    batal: () => clearOfflineDraft(),
                }
            );
        }
    }

    const $ = (sel) => document.querySelector(sel);

    function headers(json = true) {
        const h = {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': cfg.csrfToken || '',
            'X-Requested-With': 'XMLHttpRequest',
        };
        if (json) h['Content-Type'] = 'application/json';
        return h;
    }

    function setSyncBadge(text, state = 'idle', tooltip = null) {
        const el = $('#sirenataSyncStatus');
        if (!el) return;
        const txtEl = $('#sirenataSyncText');
        const renderText = (target) => {
            if (text.includes(' | ')) {
                const [left, right] = text.split(' | ');
                target.innerHTML = `${escapeHtml(left)}<span class="sirenata-sync-sep" aria-hidden="true">|</span>${escapeHtml(right)}`;
            } else {
                target.textContent = text;
            }
        };
        if (txtEl) {
            renderText(txtEl);
        } else {
            renderText(el);
        }
        el.dataset.state = state;
        if (tooltip !== null) el.title = tooltip;
        const icon = el.querySelector('i');
        if (icon) {
            if (state === 'saving' || state === 'pending') {
                icon.className = 'fas fa-rotate fa-spin';
            } else if (state === 'err') {
                icon.className = 'fas fa-triangle-exclamation';
            } else if (state === 'saved') {
                icon.className = 'fas fa-cloud';
            } else {
                icon.className = 'fas fa-circle-info';
            }
        }
    }

    function formatClockTime(isoString) {
        const d = isoString ? new Date(isoString) : new Date();
        if (Number.isNaN(d.getTime())) return '';
        const hh = String(d.getHours()).padStart(2, '0');
        const mm = String(d.getMinutes()).padStart(2, '0');
        return `${hh}.${mm}`;
    }

    function formatSavedDateTime(isoString) {
        const d = isoString ? new Date(isoString) : new Date();
        if (Number.isNaN(d.getTime())) return '';
        const day = String(d.getDate()).padStart(2, '0');
        const month = String(d.getMonth() + 1).padStart(2, '0');
        return `${day}/${month}/${d.getFullYear()} ${formatClockTime(isoString)}`;
    }

    function showCollabToast(msg, kind = 'info') {
        if (typeof window.notify === 'function') {
            window.notify(kind === 'err' ? 'bad' : 'ok', 'Kolaborasi Proyek', msg);
            return;
        }
        setSyncBadge(msg, kind);
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }


    function hasNonEmptyTarget(targetObj) {
        if (!targetObj || typeof targetObj !== 'object') return false;
        return Object.keys(targetObj).some((k) => {
            const v = targetObj[k];
            if (!v || typeof v !== 'object') return false;
            return Object.values(v).some((arr) =>
                Array.isArray(arr) ? arr.some((x) => x !== null && x !== undefined && x !== '') : (arr !== null && arr !== undefined && arr !== '')
            );
        });
    }

    function buildYearRange(start, end) {
        const a = Number(start);
        const b = Number(end);
        if (!Number.isFinite(a) || !Number.isFinite(b) || a > b) return [];
        const out = [];
        for (let y = a; y <= b; y++) out.push(y);
        return out;
    }

    function collectWorkspacePayload() {
        if (typeof RAW === 'undefined' || !P || !Object.keys(RAW).length) {
            return null;
        }
        const b = (typeof BERKAS !== 'undefined' && BERKAS) ? BERKAS : {};
        const namaDaerah = b.daerah || (P && P.daerah) || cfg.projectName || 'Daerah';
        const targetObj = typeof TARGET !== 'undefined' ? TARGET : {};
        const adaTarget = typeof b.adaTarget === 'boolean' ? b.adaTarget : hasNonEmptyTarget(targetObj);
        const adaAdj = typeof b.adaAdj === 'boolean'
            ? b.adaAdj
            : Boolean(P && P.laju && Object.keys(P.laju).length > 0);

        return {
            nama_daerah: namaDaerah,
            hA: Number(P.hA || 0),
            hZ: Number(P.hZ || 0),
            pA: Number(P.pA || 0),
            pZ: Number(P.pZ || 0),
            jml_sheet: Number(b.nTabel || Object.keys(RAW).length),
            data: JSON.stringify({
                raw: RAW,
                params: P,
                target: targetObj,
                xtab: typeof XTAB !== 'undefined' ? XTAB : { awal: 'dasar', stab: null },
                pelatihan: typeof PELATIHAN !== 'undefined' ? PELATIHAN : [],
                catatan: typeof CATATAN !== 'undefined' ? CATATAN : {},
                kunci: typeof KUNCI !== 'undefined' ? KUNCI : {},
                usulan: typeof USULAN !== 'undefined' ? USULAN : {},
                asalIsian: typeof ASAL_ISIAN !== 'undefined' ? ASAL_ISIAN : null,
                odd: typeof ODD !== 'undefined' ? ODD : null,
                berkas: {
                    nama: b.nama || namaDaerah,
                    daerah: namaDaerah,
                    sumber: b.sumber || 'proyek',
                    formatSumber: b.formatSumber || 'template',
                    ukuran: Number(b.ukuran || 0),
                    nTabel: Number(b.nTabel || Object.keys(RAW).length),
                    hA: Number(b.hA || P.hA || 0),
                    hZ: Number(b.hZ || P.hZ || 0),
                    pA: Number(b.pA || P.pA || 0),
                    pZ: Number(b.pZ || P.pZ || 0),
                    adaAdj,
                    adaTarget,
                    peringatan: Array.isArray(b.peringatan) ? b.peringatan : [],
                    pilihanTahun: Array.isArray(b.pilihanTahun) && b.pilihanTahun.length
                        ? b.pilihanTahun
                        : buildYearRange(b.hA || P.hA, b.hZ || P.hZ),
                    paramAwal: b.paramAwal || {
                        hA: Number(P.hA || 0),
                        hZ: Number(P.hZ || 0),
                        pA: Number(P.pA || 0),
                        pZ: Number(P.pZ || 0),
                        thDasar: Number(P.thDasar || 0),
                    },
                },
            }),
            expected_revision: currentRevision,
        };
    }

    function hydrateFromPayload(rawJson, options = {}) {
        if (!rawJson) return false;
        let parsed;
        try {
            parsed = typeof rawJson === 'string' ? JSON.parse(rawJson) : rawJson;
        } catch (e) {
            return false;
        }
        if (!parsed || !parsed.raw || !parsed.params) return false;

        hydrating = true;
        try {
            if (typeof RAW !== 'undefined') {
                Object.keys(RAW).forEach((k) => delete RAW[k]);
                Object.assign(RAW, parsed.raw);
            }
            if (typeof TARGET !== 'undefined') {
                Object.keys(TARGET).forEach((k) => delete TARGET[k]);
                Object.assign(TARGET, parsed.target || {});
            }
            if (typeof XTAB !== 'undefined' && parsed.xtab) {
                Object.assign(XTAB, parsed.xtab);
            }
            if (typeof PELATIHAN !== 'undefined' && Array.isArray(parsed.pelatihan)) {
                PELATIHAN.length = 0;
                parsed.pelatihan.forEach((x) => PELATIHAN.push(x));
            }
            if (typeof CATATAN !== 'undefined') {
                CATATAN = (parsed.catatan && typeof parsed.catatan === 'object') ? parsed.catatan : {};
            }
            if (typeof KUNCI !== 'undefined') {
                KUNCI = (parsed.kunci && typeof parsed.kunci === 'object') ? parsed.kunci : {};
            }
            if (typeof USULAN !== 'undefined') {
                USULAN = (parsed.usulan && typeof parsed.usulan === 'object') ? parsed.usulan : {};
            }
            if (typeof ASAL_ISIAN !== 'undefined' && parsed.asalIsian && typeof parsed.asalIsian === 'object') {
                ASAL_ISIAN = parsed.asalIsian;
            }
            if (typeof ODD !== 'undefined' && parsed.odd && typeof parsed.odd === 'object') {
                ODD = parsed.odd;
            }
            P = parsed.params;

            const bm = parsed.berkas || {};
            const namaDaerah = bm.daerah || (P && P.daerah) || cfg.projectName || 'Proyek RTK';
            const hA = Number(bm.hA || P.hA || 0);
            const hZ = Number(bm.hZ || P.hZ || 0);
            const pA = Number(bm.pA || P.pA || 0);
            const pZ = Number(bm.pZ || P.pZ || 0);
            const thDasar = Number(P.thDasar || hZ || 0);
            const adaTarget = typeof bm.adaTarget === 'boolean' ? bm.adaTarget : hasNonEmptyTarget(parsed.target);
            const adaAdj = typeof bm.adaAdj === 'boolean'
                ? bm.adaAdj
                : Boolean(P && P.laju && Object.keys(P.laju).length > 0);
            const pilihanTahun = Array.isArray(bm.pilihanTahun) && bm.pilihanTahun.length
                ? bm.pilihanTahun
                : buildYearRange(hA, hZ);

            BERKAS = {
                nama: bm.nama || namaDaerah,
                daerah: namaDaerah,
                sumber: bm.sumber || 'proyek',
                formatSumber: bm.formatSumber || 'template',
                ukuran: Number(bm.ukuran || 0),
                nTabel: Number(bm.nTabel || Object.keys(parsed.raw).length),
                hA,
                hZ,
                pA,
                pZ,
                adaAdj,
                adaTarget,
                peringatan: Array.isArray(bm.peringatan) ? bm.peringatan : [],
                pilihanTahun,
                paramAwal: bm.paramAwal || { hA, hZ, pA, pZ, thDasar },
                raw: parsed.raw,
                param: {
                    hA: Number(P.hA || hA),
                    hZ: Number(P.hZ || hZ),
                    pA: Number(P.pA || pA),
                    pZ: Number(P.pZ || pZ),
                    thDasar,
                },
                diterapkan: true,
                terapkan: function () {
                    P.daerah = BERKAS.daerah || P.daerah || '';
                    P.hA = BERKAS.param.hA;
                    P.hZ = BERKAS.param.hZ;
                    P.pA = BERKAS.param.pA;
                    P.pZ = BERKAS.param.pZ;
                    P.thDasar = BERKAS.param.thDasar;
                    if (typeof isiBaselineHistoris === 'function') {
                        isiBaselineHistoris();
                    }
                },
            };

            const wasReady = typeof SIAP !== 'undefined' && SIAP;
            SIAP = true;
            if (!options.keepPage || !wasReady) {
                halaman = 'hasil';
            }
            if (typeof hitungUlang === 'function') hitungUlang();
            if (typeof render === 'function') render();
            const cleanSnap = collectWorkspacePayload();
            if (cleanSnap && !options.markDirty) {
                lastSavedDataStr = cleanSnap.data;
            }
            applyRoleLock();
            decorateCommentIndicators();
            return true;
        } finally {
            setTimeout(() => { hydrating = false; }, 150);
        }
    }


    function isReplacingOrUncalculated() {
        return typeof BERKAS === 'undefined' || !BERKAS || !BERKAS.diterapkan || typeof SIAP === 'undefined' || !SIAP;
    }

    async function saveToProject(manual = false) {
        if (!isProject || !canEdit || hydrating) return;
        if (saving) {
            pendingSave = true;
            return;
        }
        if (isReplacingOrUncalculated()) {
            if (manual) {
                showCollabToast('Tekan tombol Hitung terlebih dahulu untuk memproses berkas sebelum menyimpan ke proyek.', 'err');
            }
            return;
        }
        const payload = collectWorkspacePayload();
        if (!payload) {
            if (manual) showCollabToast('Belum ada data proyeksi yang dihitung untuk disimpan.', 'err');
            return;
        }
        if (!manual && lastSavedDataStr !== null && payload.data === lastSavedDataStr) {
            return;
        }

        saving = true;
        pendingSave = false;
        setSyncBadge('Menyimpan...', 'saving');
        try {
            const res = await fetch(cfg.urls.save, {
                method: 'POST',
                headers: headers(true),
                body: JSON.stringify(payload),
            });
            const json = await res.json();
            if (res.status === 409 && json.conflict) {
                setSyncBadge('Konflik revisi, memuat ulang...', 'warn');
                await pollSync(true);
                return;
            }
            if (!res.ok || !json.success) {
                throw new Error(json.error || 'Gagal menyimpan');
            }
            currentRevision = Number(json.revision || currentRevision);
            lastSavedAtText = formatSavedDateTime(json.last_edited_at);
            lastSavedDataStr = payload.data;
            clearOfflineDraft();
            setSyncBadge(
                lastSavedAtText ? `Tersimpan otomatis | ${lastSavedAtText}` : 'Tersimpan otomatis',
                'saved',
                lastSavedAtText ? `Tersimpan otomatis pada ${lastSavedAtText}` : 'Tersimpan otomatis'
            );
            if (manual) {
                const savedClock = formatClockTime(json.last_edited_at);
                showCollabToast(savedClock
                    ? `Semua perubahan disimpan ke proyek (pukul ${savedClock}).`
                    : 'Semua perubahan disimpan ke proyek.');
            }
        } catch (err) {
            saveOfflineDraft();
            setSyncBadge('Tersimpan lokal (offline)', 'err', 'Gagal terhubung ke server. Perubahan diamankan di perangkat dan akan dicoba simpan lagi saat online.');
            if (manual) showCollabToast(err.message || 'Gagal menyimpan ke server. Perubahan diamankan sementara di perangkat ini.', 'err');
        } finally {
            saving = false;
            if (pendingSave) {
                pendingSave = false;
                saveToProject(false);
            }
        }
    }

    function scheduleProjectSave() {
        if (!isProject || !canEdit || hydrating) return;

        // Tahan simpan saat Ketua sedang ganti/unggah berkas baru sebelum tombol Hitung ditekan
        if (isReplacingOrUncalculated()) {
            if (saveTimer) {
                clearTimeout(saveTimer);
                saveTimer = null;
            }
            if (typeof BERKAS !== 'undefined' && BERKAS && !BERKAS.diterapkan) {
                setSyncBadge(
                    'Berkas baru siap dihitung',
                    'idle',
                    'Data lama di server tetap aman. Tekan Hitung untuk memproses dan menyimpan berkas baru.'
                );
            }
            return;
        }

        // Dirty-check: abaikan render/pindah tab yang tidak mengubah data proyeksi
        const payload = collectWorkspacePayload();
        if (!payload) return;
        if (lastSavedDataStr !== null && payload.data === lastSavedDataStr) {
            return;
        }

        saveOfflineDraft();
        if (saveTimer) clearTimeout(saveTimer);
        setSyncBadge('Menyimpan...', 'pending', 'Menyimpan perubahan ke proyek...');
        saveTimer = setTimeout(() => {
            saveTimer = null;
            saveToProject(false);
        }, 1400);
    }


    function renderAvatarMarkup(avatarUrl, name, baseClass, extraClass, titleText) {
        const cls = `${baseClass}${extraClass ? ' ' + extraClass : ''}`;
        const titleAttr = titleText ? ` title="${escapeHtml(titleText)}"` : '';
        if (avatarUrl) {
            return `<img src="${escapeHtml(avatarUrl)}" alt="${escapeHtml(name || 'Pengguna')}" class="${cls} is-img"${titleAttr} loading="lazy">`;
        }
        return `<span class="${cls}"${titleAttr} aria-hidden="true">${escapeHtml(initialsOf(name || '?'))}</span>`;
    }

    function renderPresence(list) {
        const wrap = $('#sirenataPresence');
        const btn = $('#sirenataPresenceBtn');
        const popHead = $('#sirenataPresencePopHead');
        const popList = $('#sirenataPresenceList');
        if (!wrap || !btn) return;
        if (!Array.isArray(list) || !list.length) {
            wrap.innerHTML = '';
            btn.hidden = true;
            closePresencePop();
            return;
        }
        btn.hidden = false;
        wrap.innerHTML = list.map((u) => {
            const isLead = u.role === 'leader';
            const isMe = String(u.user_id) === String(cfg.userId);
            const cls = isMe ? 'is-me' : (isLead ? 'is-leader' : '');
            const roleLabel = isLead ? 'Ketua Tim' : 'Anggota';
            return renderAvatarMarkup(u.avatar, u.name, 'sirenata-avatar', cls, `${u.name} (${roleLabel})`);
        }).join('');

        if (popHead) {
            popHead.textContent = `Sedang membuka proyek (${list.length})`;
        }
        if (popList) {
            popList.innerHTML = list.map((u) => {
                const isLead = u.role === 'leader';
                const isMe = String(u.user_id) === String(cfg.userId);
                const cls = isMe ? 'is-me' : (isLead ? 'is-leader' : '');
                const roleLabel = isLead ? 'Ketua Tim' : 'Anggota Tim';
                const tabNote = u.indicator ? ` · Melihat ${String(u.indicator).toUpperCase()}` : '';
                return `
                    <li class="sirenata-presence-item">
                        ${renderAvatarMarkup(u.avatar, u.name, 'sirenata-avatar', cls, '')}
                        <div class="sirenata-presence-info">
                            <div class="sirenata-presence-name">${escapeHtml(u.name || 'Pengguna')}${isMe ? ' (Anda)' : ''}</div>
                            <div class="sirenata-presence-meta">${roleLabel}${escapeHtml(tabNote)}</div>
                        </div>
                    </li>
                `;
            }).join('');
        }
    }

    function togglePresencePop() {
        const pop = $('#sirenataPresencePop');
        const btn = $('#sirenataPresenceBtn');
        if (!pop || !btn) return;
        const opening = pop.hidden;
        pop.hidden = !opening;
        btn.setAttribute('aria-expanded', opening ? 'true' : 'false');
    }

    function closePresencePop() {
        const pop = $('#sirenataPresencePop');
        const btn = $('#sirenataPresenceBtn');
        if (!pop || !btn) return;
        pop.hidden = true;
        btn.setAttribute('aria-expanded', 'false');
    }

    function updateCommentCountBadge(count) {
        const el = $('#sirenataCommentCount');
        if (!el) return;
        el.textContent = String(count || 0);
        el.hidden = !count;
    }

    let lastKnownCommentAt = null;

    async function pollSync(forceReload = false) {
        if (!isProject) return;
        try {
            const ind = typeof indAktif !== 'undefined' ? indAktif : '';
            const since = forceReload ? 0 : currentRevision;
            const url = `${cfg.urls.sync}?since_revision=${encodeURIComponent(since)}&indicator=${encodeURIComponent(ind)}`;
            const res = await fetch(url, { headers: headers(false) });
            if (!res.ok) return;
            const json = await res.json();
            if (!json.success) return;

            renderPresence(json.presence || []);
            updateCommentCountBadge(json.open_comments_count || 0);

            if (json.latest_comment_at && json.latest_comment_at !== lastKnownCommentAt) {
                lastKnownCommentAt = json.latest_comment_at;
                loadComments(false);
            }

            if (json.changed && json.data && !saving && !saveTimer && !(canEdit && isReplacingOrUncalculated())) {
                const prevRev = currentRevision;
                currentRevision = Number(json.revision || currentRevision);
                lastSavedAtText = formatSavedDateTime(json.last_edited_at);
                hydrateFromPayload(json.data, { keepPage: true });
                setSyncBadge(
                    lastSavedAtText ? `Diperbarui | ${lastSavedAtText}` : 'Sudah terbaru',
                    'saved',
                    lastSavedAtText ? `Diperbarui pada ${lastSavedAtText}` : 'Data sudah terbaru'
                );
                if (prevRev > 0) {
                    const savedClock = formatClockTime(json.last_edited_at);
                    const jam = savedClock ? ` pukul ${savedClock}` : '';
                    showCollabToast(`Diperbarui oleh ${json.updated_by_name || 'Ketua Tim'}${jam}.`);
                }
            } else if (currentRevision > 0 && !saving && !saveTimer && !(canEdit && isReplacingOrUncalculated())) {
                const savedAtText = formatSavedDateTime(json.last_edited_at) || lastSavedAtText;
                if (savedAtText) lastSavedAtText = savedAtText;
                setSyncBadge(
                    savedAtText ? `Tersimpan otomatis | ${savedAtText}` : 'Tersimpan otomatis',
                    'saved',
                    savedAtText ? `Tersimpan otomatis pada ${savedAtText}` : 'Tersimpan otomatis'
                );
            }
        } catch (e) {
            // Abaikan error jaringan sementara; coba lagi pada siklus polling berikutnya
        }
    }


    function applyRoleLock() {
        if (!isProject || canEdit) return;
        document.body.classList.add('sirenata-readonly');
        const main = $('#main');
        if (!main) return;

        main.querySelectorAll('input, textarea, select').forEach((el) => {
            if (el.closest('#rtkCommentDrawer')) return;
            el.setAttribute('readonly', 'readonly');
            el.setAttribute('disabled', 'disabled');
        });

        main.querySelectorAll('button').forEach((btn) => {
            if (btn.closest('#rtkCommentDrawer')) return;
            const txt = (btn.textContent || '').toLowerCase();
            const isEditAction = /hitung|reset|terapkan|goal seek|unggah|hapus|ganti berkas|muat data contoh|simpan/.test(txt);
            if (isEditAction) {
                btn.setAttribute('disabled', 'disabled');
                btn.title = 'Hanya Ketua Tim yang dapat mengubah data proyeksi';
            }
        });
    }


    let activeCommentId = null;
    let activePopoverAnchor = null;
    let activePopoverCommentIds = [];
    let commentsLoading = false;
    let commentsError = null;

    function preferredScrollBehavior() {
        return (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches)
            ? 'auto'
            : 'smooth';
    }

    function initialsOf(name) {
        const clean = String(name || '').trim();
        if (!clean) return '?';
        const parts = clean.split(/\s+/);
        if (parts.length >= 2) {
            return (parts[0][0] + parts[1][0]).toUpperCase();
        }
        return clean.slice(0, 2).toUpperCase();
    }

    function formatAnchorParts(c) {
        const parts = [(c.indicator_id || 'Umum').toUpperCase()];
        if (c.table_code) parts.push(c.table_code);
        if (c.row_label) parts.push(c.row_label);
        if (c.year) parts.push(String(c.year));
        return parts.join(' · ');
    }

    function renderCommentCardHtml(c, options = {}) {
        const inPopover = Boolean(options.inPopover);
        const isResolved = c.status === 'resolved';
        const isLeaderAuthor = c.author && c.author.role === 'leader';
        const roleTag = isLeaderAuthor ? 'Ketua' : 'Anggota';
        const authorName = c.author?.name || 'Pengguna';
        const canResolve = canEdit || (c.author && String(c.author.id) === String(cfg.userId));
        const isActive = !inPopover && activeCommentId && Number(activeCommentId) === Number(c.id);

        const repliesHtml = (c.replies || []).map((r) => {
            const rLeader = r.author && r.author.role === 'leader';
            const rName = r.author?.name || 'Pengguna';
            return `
                <div class="sirenata-reply">
                    ${renderAvatarMarkup(r.author?.avatar, rName, 'sirenata-c-avatar', rLeader ? 'is-leader' : '', '')}
                    <div class="sirenata-reply-content">
                        <div class="sirenata-reply-head">
                            <strong>${escapeHtml(rName)}</strong>
                            <span class="sirenata-c-time">${escapeHtml(r.created_human || '')}</span>
                        </div>
                        <p class="sirenata-c-body">${escapeHtml(r.body)}</p>
                    </div>
                </div>
            `;
        }).join('');

        return `
            <div class="sirenata-comment-card ${isResolved ? 'is-resolved' : ''} ${isActive ? 'is-active' : ''}" data-comment-id="${c.id}" ${inPopover ? '' : 'role="button" tabindex="0" title="Klik atau tekan Enter untuk menuju sel/tab tujuan"'}>
                <div class="sirenata-c-top">
                    <div class="sirenata-c-author-row">
                        ${renderAvatarMarkup(c.author?.avatar, authorName, 'sirenata-c-avatar', isLeaderAuthor ? 'is-leader' : '', '')}
                        <div class="sirenata-c-meta">
                            <div class="sirenata-c-name-line">
                                <span class="sirenata-c-name">${escapeHtml(authorName)}</span>
                                <span class="sirenata-c-role ${isLeaderAuthor ? 'is-leader' : ''}">${roleTag}</span>
                            </div>
                            <span class="sirenata-c-time">${escapeHtml(c.created_human || '')}</span>
                        </div>
                    </div>
                    ${canResolve ? `
                        <button type="button"
                            class="sirenata-c-resolve-icon ${isResolved ? 'is-resolved' : ''}"
                            data-action="resolve"
                            data-id="${c.id}"
                            title="${isResolved ? 'Buka kembali komentar' : 'Tandai selesai'}"
                            aria-label="${isResolved ? 'Buka kembali komentar' : 'Tandai selesai'}">
                            <i class="fas ${isResolved ? 'fa-rotate-left' : 'fa-check'}" aria-hidden="true"></i>
                        </button>
                    ` : ''}
                </div>
                ${!inPopover ? `
                    <div class="sirenata-c-anchor">
                        <i class="fas fa-location-arrow" aria-hidden="true"></i>
                        <span>${escapeHtml(formatAnchorParts(c))}</span>
                    </div>
                ` : ''}
                <p class="sirenata-c-body">${escapeHtml(c.body)}</p>
                ${repliesHtml ? `<div class="sirenata-replies">${repliesHtml}</div>` : ''}
                ${!isResolved ? `
                    <form class="sirenata-reply-form" data-parent-id="${c.id}">
                        <input type="text" class="sirenata-reply-input" aria-label="Tulis balasan komentar" placeholder="Balas komentar..." maxlength="2000" required>
                        <button type="submit" class="sirenata-reply-send">Balas</button>
                    </form>
                ` : ''}
            </div>
        `;
    }

    async function loadComments(renderDrawer = true) {
        if (!isProject) return;
        commentsLoading = true;
        commentsError = null;
        if (renderDrawer) renderCommentDrawer();
        try {
            const res = await fetch(cfg.urls.commentsIndex, { headers: headers(false) });
            if (!res.ok) throw new Error('Gagal memuat komentar dari server.');
            const json = await res.json();
            if (!json.success) throw new Error(json.error || 'Gagal memuat komentar.');
            commentsCache = json.comments || [];
            const openCount = commentsCache.filter((c) => c.status === 'open').length;
            updateCommentCountBadge(openCount);
            decorateCommentIndicators();
            refreshOpenPopover();
        } catch (e) {
            commentsError = e && e.message ? e.message : 'Gagal memuat komentar. Periksa koneksi Anda lalu coba lagi.';
        } finally {
            commentsLoading = false;
            if (renderDrawer) renderCommentDrawer();
        }
    }

    function openCommentDrawer(anchor = null) {
        closeCellPopover();
        const drawer = $('#rtkCommentDrawer');
        if (!drawer) return;
        selectedAnchor = anchor || currentTabAnchor();
        renderAnchorBanner();
        drawer.hidden = false;
        document.body.classList.add('sirenata-drawer-open');
        renderCommentDrawer();
        const input = $('#rtkCommentBody');
        if (input) setTimeout(() => input.focus(), 60);
    }

    function closeCommentDrawer() {
        const drawer = $('#rtkCommentDrawer');
        if (!drawer) return;
        drawer.hidden = true;
        document.body.classList.remove('sirenata-drawer-open');
    }

    function currentTabAnchor() {
        const ind = typeof indAktif !== 'undefined' ? indAktif : 'general';
        const kar = typeof karAktif !== 'undefined' ? karAktif : null;
        return {
            indicator_id: ind,
            characteristic_id: kar,
            table_code: null,
            row_label: null,
            year: null,
        };
    }

    function renderAnchorBanner() {
        const el = $('#rtkAnchorLabel');
        if (!el) return;
        const a = selectedAnchor || currentTabAnchor();
        const parts = [(a.indicator_id || 'Umum').toUpperCase()];
        if (a.table_code) parts.push(`Tabel ${a.table_code}`);
        if (a.row_label) parts.push(a.row_label);
        if (a.year) parts.push(`Tahun ${a.year}`);
        el.textContent = parts.join(' · ');
    }

    function renderCommentDrawer() {
        const listEl = $('#rtkCommentList');
        if (!listEl) return;

        if (commentsLoading && !commentsCache.length) {
            listEl.innerHTML = `<div class="sirenata-empty-comments" role="status" aria-live="polite">Memuat daftar komentar...</div>`;
            return;
        }

        if (commentsError && !commentsCache.length) {
            listEl.innerHTML = `
                <div class="sirenata-empty-comments" role="alert">
                    <p>${escapeHtml(commentsError)}</p>
                    <button type="button" class="sirenata-retry-btn" data-action="retry-comments">Coba lagi</button>
                </div>
            `;
            return;
        }

        const filtered = commentsCache.filter((c) => {
            if (commentFilter === 'open') return c.status === 'open';
            if (commentFilter === 'resolved') return c.status === 'resolved';
            return true;
        });

        if (!filtered.length) {
            listEl.innerHTML = `<div class="sirenata-empty-comments">Belum ada komentar ${commentFilter === 'open' ? 'terbuka' : (commentFilter === 'resolved' ? 'selesai' : '')}. Gunakan <strong>Alt+Klik</strong> pada sel tabel untuk menambahkan catatan.</div>`;
            return;
        }

        listEl.innerHTML = filtered.map((c) => renderCommentCardHtml(c, { inPopover: false })).join('');
    }

    function findCellForComment(comment) {
        const main = $('#main');
        if (!main || !comment || !comment.row_label) return null;
        const targetLabel = comment.row_label.trim().toLowerCase();
        const targetYear = comment.year ? String(comment.year) : null;

        const rows = main.querySelectorAll('tbody tr');
        for (const tr of rows) {
            const firstCell = tr.querySelector('td, th');
            if (!firstCell) continue;
            const label = (firstCell.textContent || '').trim().toLowerCase();
            if (label !== targetLabel) continue;

            if (targetYear) {
                const table = tr.closest('table');
                if (table) {
                    const ths = Array.from(table.querySelectorAll('thead th'));
                    const yearIdx = ths.findIndex((th) => (th.textContent || '').includes(targetYear));
                    if (yearIdx > 0 && tr.cells[yearIdx]) {
                        return tr.cells[yearIdx];
                    }
                }
            }
            return firstCell;
        }
        return null;
    }

    function highlightCell(cellEl) {
        if (!cellEl) return;
        document.querySelectorAll('.rtk-cell-focus').forEach((el) => el.classList.remove('rtk-cell-focus'));
        cellEl.scrollIntoView({ behavior: preferredScrollBehavior(), block: 'center', inline: 'center' });
        cellEl.classList.add('rtk-cell-focus');
        setTimeout(() => {
            cellEl.classList.remove('rtk-cell-focus');
        }, 2200);
    }

    function jumpToComment(comment) {
        if (!comment) return;
        activeCommentId = comment.id;
        renderCommentDrawer();

        let switched = false;
        if (typeof SIAP !== 'undefined' && SIAP) {
            if (typeof halaman !== 'undefined' && halaman !== 'hasil') {
                halaman = 'hasil';
                switched = true;
            }
            if (comment.indicator_id && typeof INDIKATOR !== 'undefined' && INDIKATOR.some((i) => i.id === comment.indicator_id)) {
                if (typeof indAktif !== 'undefined' && indAktif !== comment.indicator_id) {
                    indAktif = comment.indicator_id;
                    switched = true;
                }
                const indObj = INDIKATOR.find((i) => i.id === comment.indicator_id);
                if (comment.characteristic_id && indObj && Array.isArray(indObj.kar) && indObj.kar.some((k) => k.id === comment.characteristic_id)) {
                    if (typeof karAktif !== 'undefined' && karAktif !== comment.characteristic_id) {
                        karAktif = comment.characteristic_id;
                        switched = true;
                    }
                } else if (indObj && Array.isArray(indObj.kar) && indObj.kar.length && !indObj.kar.some((k) => k.id === karAktif)) {
                    karAktif = indObj.kar[0].id;
                    switched = true;
                }
            }
            if (switched && typeof render === 'function') {
                render();
            }
        }

        setTimeout(() => {
            const cell = findCellForComment(comment);
            if (cell) {
                highlightCell(cell);
                if (window.innerWidth < 768) {
                    closeCommentDrawer();
                    openCellPopover(cell, [comment.id], {
                        indicator_id: comment.indicator_id || currentTabAnchor().indicator_id,
                        characteristic_id: comment.characteristic_id || currentTabAnchor().characteristic_id,
                        row_label: comment.row_label || null,
                        year: comment.year || null,
                    });
                }
            } else if (switched) {
                const main = $('#main');
                if (main) main.scrollIntoView({ behavior: preferredScrollBehavior(), block: 'start' });
            }
        }, 60);
    }

    function positionPopover(pop, cellEl) {
        const rect = cellEl.getBoundingClientRect();
        const pw = Math.min(350, window.innerWidth - 24);
        const ph = Math.min(420, pop.offsetHeight || 320);

        let left = rect.right + 10;
        if (left + pw > window.innerWidth - 12) {
            left = rect.left - pw - 10;
        }
        if (left < 12) {
            left = Math.max(12, Math.min(rect.left, window.innerWidth - pw - 12));
        }

        let top = rect.top - 8;
        if (top + ph > window.innerHeight - 16) {
            top = Math.max(16, window.innerHeight - ph - 16);
        }
        if (top < 16) top = 16;

        pop.style.left = `${Math.round(left)}px`;
        pop.style.top = `${Math.round(top)}px`;
    }

    function openCellPopover(cellEl, commentIds, anchor) {
        const pop = $('#rtkCellPopover');
        const body = $('#rtkPopoverBody');
        const title = $('#rtkPopoverTitle');
        if (!pop || !body || !title) return;

        const idSet = new Set(commentIds.map((x) => Number(x)));
        const items = commentsCache.filter((c) => idSet.has(Number(c.id)));
        if (!items.length) {
            closeCellPopover();
            return;
        }

        activePopoverAnchor = anchor;
        activePopoverCommentIds = items.map((c) => Number(c.id));

        const titleParts = [(anchor.indicator_id || 'Umum').toUpperCase()];
        if (anchor.row_label) titleParts.push(anchor.row_label);
        if (anchor.year) titleParts.push(String(anchor.year));
        title.textContent = titleParts.join(' · ');

        body.innerHTML = items.map((c) => renderCommentCardHtml(c, { inPopover: true })).join('');
        pop.hidden = false;
        positionPopover(pop, cellEl);
        highlightCell(cellEl);
    }

    function refreshOpenPopover() {
        const pop = $('#rtkCellPopover');
        const body = $('#rtkPopoverBody');
        if (!pop || pop.hidden || !body || !activePopoverCommentIds.length) return;
        const idSet = new Set(activePopoverCommentIds);
        const items = commentsCache.filter((c) => idSet.has(Number(c.id)) && c.status === 'open');
        if (!items.length) {
            closeCellPopover();
            return;
        }
        body.innerHTML = items.map((c) => renderCommentCardHtml(c, { inPopover: true })).join('');
    }

    function closeCellPopover() {
        const pop = $('#rtkCellPopover');
        if (!pop) return;
        pop.hidden = true;
        activePopoverCommentIds = [];
    }

    async function handleCommentAction(action, id, btn) {
        if (action === 'retry-comments') {
            await loadComments(true);
            return;
        }
        if (action === 'resolve') {
            if (btn && btn.disabled) return;
            const prevHtml = btn ? btn.innerHTML : '';
            const card = btn ? btn.closest('.sirenata-comment-card') : null;
            if (btn) {
                btn.disabled = true;
                btn.setAttribute('aria-busy', 'true');
                btn.innerHTML = '<i class="fas fa-circle-notch fa-spin" aria-hidden="true"></i>';
            }
            if (card) card.style.opacity = '0.6';

            try {
                const url = cfg.urls.commentsResolve.replace('__ID__', id);
                const res = await fetch(url, { method: 'PATCH', headers: headers(false) });
                if (!res.ok) {
                    throw new Error('Gagal memperbarui status komentar.');
                }
                const json = await res.json().catch(() => null);
                const updated = json?.comment || null;
                if (updated && updated.id) {
                    const idx = commentsCache.findIndex((c) => Number(c.id) === Number(updated.id));
                    if (idx !== -1) commentsCache[idx] = updated;
                    const openCount = commentsCache.filter((c) => c.status === 'open').length;
                    updateCommentCountBadge(openCount);
                    renderCommentDrawer();
                    decorateCommentIndicators();
                    refreshOpenPopover();
                    if (typeof window.notify === 'function') {
                        window.notify(
                            'ok',
                            updated.status === 'resolved' ? 'Komentar ditandai selesai' : 'Komentar dibuka kembali',
                            updated.status === 'resolved' ? 'Pindah ke tab Selesai.' : 'Kembali tampil di tab Terbuka.'
                        );
                    }
                } else {
                    await loadComments(true);
                }
            } catch (err) {
                if (btn) {
                    btn.disabled = false;
                    btn.removeAttribute('aria-busy');
                    btn.innerHTML = prevHtml;
                }
                if (card) card.style.opacity = '';
                if (typeof window.notify === 'function') {
                    window.notify('err', 'Gagal mengubah status komentar', 'Periksa koneksi Anda lalu coba lagi.');
                }
            }
        }
    }

    async function handleReplySubmit(formEl) {
        const parentId = Number(formEl.getAttribute('data-parent-id'));
        const input = formEl.querySelector('.sirenata-reply-input');
        const body = input ? input.value.trim() : '';
        if (!body) return;
        const btn = formEl.querySelector('.sirenata-reply-send');
        if (btn) btn.disabled = true;
        try {
            const res = await fetch(cfg.urls.commentsStore, {
                method: 'POST',
                headers: headers(true),
                body: JSON.stringify({ body, parent_id: parentId }),
            });
            if (res.ok) {
                input.value = '';
                await loadComments(true);
            }
        } finally {
            if (btn) btn.disabled = false;
        }
    }

    async function submitNewComment(e) {
        e.preventDefault();
        const textarea = $('#rtkCommentBody');
        const body = textarea ? textarea.value.trim() : '';
        if (!body) return;
        const a = selectedAnchor || currentTabAnchor();

        const btn = $('#rtkCommentSubmit');
        if (btn) btn.disabled = true;
        try {
            const res = await fetch(cfg.urls.commentsStore, {
                method: 'POST',
                headers: headers(true),
                body: JSON.stringify({
                    body,
                    indicator_id: a.indicator_id || 'general',
                    characteristic_id: a.characteristic_id || null,
                    table_code: a.table_code || null,
                    row_label: a.row_label || null,
                    year: a.year || null,
                }),
            });
            const json = await res.json();
            if (!res.ok || !json.success) throw new Error(json.error || 'Gagal mengirim komentar');
            textarea.value = '';
            await loadComments(true);
        } catch (err) {
            showCollabToast(err.message || 'Gagal mengirim komentar.', 'err');
        } finally {
            if (btn) btn.disabled = false;
        }
    }

    function decorateCommentIndicators() {
        const main = $('#main');
        if (!main) return;
        main.querySelectorAll('.rtk-has-comment').forEach((el) => {
            el.classList.remove('rtk-has-comment');
            el.removeAttribute('data-rtk-comment-ids');
        });

        const curInd = typeof indAktif !== 'undefined' ? indAktif : null;
        const curKar = typeof karAktif !== 'undefined' ? karAktif : null;

        const openRelevant = commentsCache.filter((c) => {
            if (c.status !== 'open' || !c.row_label) return false;
            if (c.indicator_id && curInd && c.indicator_id !== 'general' && c.indicator_id !== curInd) return false;
            if (c.characteristic_id && curKar && c.characteristic_id !== curKar) return false;
            return true;
        });

        if (!openRelevant.length) return;

        const cellToIds = new Map();
        openRelevant.forEach((c) => {
            const cell = findCellForComment(c);
            if (!cell) return;
            if (!cellToIds.has(cell)) cellToIds.set(cell, []);
            cellToIds.get(cell).push(c.id);
        });

        cellToIds.forEach((ids, cell) => {
            cell.classList.add('rtk-has-comment');
            cell.setAttribute('data-rtk-comment-ids', ids.join(','));
            cell.title = `${ids.length} komentar terbuka (klik untuk melihat komentar)`;
        });
    }


    function installAppHooks() {
        if (typeof window.jadwalSimpan === 'function') {
            const origJadwal = window.jadwalSimpan;
            window.jadwalSimpan = function () {
                origJadwal.apply(this, arguments);
                scheduleProjectSave();
            };
        }
        if (typeof window.render === 'function') {
            const origRender = window.render;
            window.render = function () {
                origRender.apply(this, arguments);
                applyRoleLock();
                decorateCommentIndicators();
            };
        }
    }

    function bindEvents() {
        const btnSave = $('#sirenataBtnSave');
        if (btnSave) {
            btnSave.addEventListener('click', () => saveToProject(true));
        }

        const btnComments = $('#sirenataBtnComments');
        if (btnComments) {
            btnComments.addEventListener('click', () => openCommentDrawer(currentTabAnchor()));
        }

        const btnPresence = $('#sirenataPresenceBtn');
        if (btnPresence) {
            btnPresence.addEventListener('click', (e) => {
                e.stopPropagation();
                togglePresencePop();
            });
        }

        const btnCloseDrawer = $('#rtkCommentClose');
        if (btnCloseDrawer) {
            btnCloseDrawer.addEventListener('click', closeCommentDrawer);
        }

        const btnClosePopover = $('#rtkPopoverClose');
        if (btnClosePopover) {
            btnClosePopover.addEventListener('click', closeCellPopover);
        }

        const form = $('#rtkCommentForm');
        if (form) {
            form.addEventListener('submit', submitNewComment);
        }

        document.querySelectorAll('[data-comment-filter]').forEach((tab) => {
            tab.addEventListener('click', () => {
                commentFilter = tab.getAttribute('data-comment-filter');
                document.querySelectorAll('[data-comment-filter]').forEach((t) => t.classList.toggle('is-active', t === tab));
                renderCommentDrawer();
            });
        });

        const listEl = $('#rtkCommentList');
        if (listEl) {
            listEl.addEventListener('click', async (e) => {
                const btn = e.target.closest('[data-action]');
                if (btn) {
                    e.stopPropagation();
                    await handleCommentAction(btn.getAttribute('data-action'), btn.getAttribute('data-id'), btn);
                    return;
                }
                if (e.target.closest('form, input, button')) return;

                const card = e.target.closest('.sirenata-comment-card');
                if (!card) return;
                const cid = Number(card.getAttribute('data-comment-id'));
                const comment = commentsCache.find((c) => Number(c.id) === cid);
                if (comment) jumpToComment(comment);
            });

            listEl.addEventListener('keydown', (e) => {
                if (e.key !== 'Enter' && e.key !== ' ') return;
                if (e.target.closest('form, input, button')) return;
                const card = e.target.closest('.sirenata-comment-card');
                if (!card) return;
                e.preventDefault();
                const cid = Number(card.getAttribute('data-comment-id'));
                const comment = commentsCache.find((c) => Number(c.id) === cid);
                if (comment) jumpToComment(comment);
            });

            listEl.addEventListener('submit', async (e) => {
                const rf = e.target.closest('.sirenata-reply-form');
                if (!rf) return;
                e.preventDefault();
                await handleReplySubmit(rf);
            });
        }

        const popBody = $('#rtkPopoverBody');
        if (popBody) {
            popBody.addEventListener('click', async (e) => {
                const btn = e.target.closest('[data-action]');
                if (!btn) return;
                e.stopPropagation();
                await handleCommentAction(btn.getAttribute('data-action'), btn.getAttribute('data-id'), btn);
            });

            popBody.addEventListener('submit', async (e) => {
                const rf = e.target.closest('.sirenata-reply-form');
                if (!rf) return;
                e.preventDefault();
                await handleReplySubmit(rf);
            });
        }

        document.addEventListener('keydown', (e) => {
            if (e.key !== 'Escape') return;
            const presPop = $('#sirenataPresencePop');
            if (presPop && !presPop.hidden) {
                closePresencePop();
                return;
            }
            const pop = $('#rtkCellPopover');
            if (pop && !pop.hidden) {
                closeCellPopover();
                return;
            }
            const drawer = $('#rtkCommentDrawer');
            if (drawer && !drawer.hidden) {
                closeCommentDrawer();
            }
        });

        // Klik penanda sel berkomentar -> munculkan popover Google Sheets di dekat sel;
        // Alt+Klik sel mana saja -> buka panel komentar tertaut langsung ke baris & tahun sel tersebut.
        document.addEventListener('click', (e) => {
            if (!isProject) return;

            const presPop = $('#sirenataPresencePop');
            if (presPop && !presPop.hidden && !presPop.contains(e.target) && !e.target.closest('#sirenataPresenceBtn')) {
                closePresencePop();
            }

            const pop = $('#rtkCellPopover');
            if (pop && !pop.hidden && !pop.contains(e.target) && !e.target.closest('.rtk-has-comment')) {
                closeCellPopover();
            }

            const td = e.target.closest('#main tbody td, #main tbody th');
            if (!td) return;

            const hasMarker = td.classList.contains('rtk-has-comment');
            if (!hasMarker && !e.altKey) return;
            if (!hasMarker && td.querySelector('input, button, select') && canEdit) return;

            const tr = td.closest('tr');
            const firstCell = tr ? tr.querySelector('td, th') : null;
            const rowLabel = firstCell ? (firstCell.textContent || '').trim() : null;
            const table = td.closest('table');
            let year = null;
            if (table && td.cellIndex > 0) {
                const th = table.querySelectorAll('thead th')[td.cellIndex];
                const m = th ? (th.textContent || '').match(/\b(20\d{2})\b/) : null;
                if (m) year = Number(m[1]);
            }
            const a = currentTabAnchor();
            a.row_label = rowLabel;
            a.year = year;

            if (hasMarker && !e.altKey) {
                const ids = (td.getAttribute('data-rtk-comment-ids') || '')
                    .split(',')
                    .map((s) => Number(s.trim()))
                    .filter((n) => Number.isFinite(n) && n > 0);
                if (ids.length) {
                    openCellPopover(td, ids, a);
                    return;
                }
            }

            openCommentDrawer(a);
        });
    }

    function boot() {
        installAppHooks();
        bindEvents();

        if (!isProject) return;

        if (cfg.initialData) {
            hydrateFromPayload(cfg.initialData);
        } else if (!canEdit) {
            setSyncBadge('Menunggu Ketua Tim mengunggah data', 'idle');
        }

        // Tawarkan pemulihan hanya jika ada draf lokal yang gagal terkirim (offline/sinyal putus)
        setTimeout(offerOfflineDraftRecovery, 200);

        // Otomatis coba simpan ulang begitu koneksi internet kembali tersambung
        window.addEventListener('online', () => {
            if (canEdit && readOfflineDraft() && !saving) {
                saveToProject(false);
            }
        });

        // Segera kirim perubahan yang masih menunggu debounce bila tab disembunyikan atau ditutup
        document.addEventListener('visibilitychange', () => {
            if (document.visibilityState === 'hidden' && saveTimer && canEdit) {
                clearTimeout(saveTimer);
                saveTimer = null;
                saveToProject(false);
            }
        });

        applyRoleLock();
        loadComments(false);
        pollSync(false);

        const interval = Math.max(2500, Number(cfg.syncIntervalMs || 4000));
        setInterval(() => {
            if (document.visibilityState === 'visible') {
                pollSync(false);
            }
        }, interval);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
