<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function () {
        function getUserInitials(name) {
            const parts = String(name || '').trim().split(/\s+/).filter(Boolean);
            if (parts.length === 0) return '?';
            if (parts.length === 1) return parts[0].substring(0, 2).toUpperCase();
            return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase();
        }

        function formatLeaderOption(state) {
            if (!state.id || !state.element) {
                return state.text;
            }

            const el = state.element;
            const name = el.getAttribute('data-name');
            if (!name) {
                return state.text;
            }

            const instansi = el.getAttribute('data-instansi') || '';
            const unitKerja = el.getAttribute('data-unit-kerja') || '';
            const email = el.getAttribute('data-email') || '';

            const $container = $('<div class="select2-user-option"></div>');
            $container.append($('<div class="select2-user-avatar"></div>').text(getUserInitials(name)));

            const $body = $('<div class="select2-user-body"></div>');
            const $header = $('<div class="select2-user-header"></div>');
            $header.append($('<div class="select2-user-name"></div>').text(name));

            if (email) {
                $header.append($('<div class="select2-user-email"></div>').text(email));
            }
            $body.append($header);

            if (instansi || unitKerja) {
                const $org = $('<div class="select2-user-org"></div>');

                if (instansi) {
                    const $instansi = $('<span class="select2-user-instansi"></span>');
                    $instansi.append('<i class="fas fa-building"></i>');
                    $instansi.append($('<span></span>').text(instansi));
                    $org.append($instansi);
                }

                if (unitKerja) {
                    $org.append($('<span class="select2-user-unit"></span>').text(unitKerja));
                }

                $body.append($org);
            }

            $container.append($body);
            return $container;
        }

        function formatLeaderSelection(state) {
            if (!state.id || !state.element) {
                return state.text;
            }

            const el = state.element;
            const name = el.getAttribute('data-name');
            if (!name) {
                return state.text;
            }

            const instansi = el.getAttribute('data-instansi') || '';
            const unitKerja = el.getAttribute('data-unit-kerja') || '';
            const email = el.getAttribute('data-email') || '';

            const sub = [instansi, unitKerja].filter(Boolean).join(' • ') || email;

            const $selected = $('<span class="select2-selected-user"></span>');
            $selected.append($('<span class="select2-selected-name"></span>').text(name));

            if (sub) {
                $selected.append('<span class="select2-selected-sep">•</span>');
                $selected.append($('<span class="select2-selected-sub"></span>').text(sub));
            }

            return $selected;
        }

        $('#teamLeader').select2({
            placeholder: 'Pilih Ketua Tim (cari nama, instansi, unit kerja, atau email)',
            allowClear: true,
            width: '100%',
            templateResult: formatLeaderOption,
            templateSelection: formatLeaderSelection
        });

        $('#teamMembers').select2({
            placeholder: 'Pilih Anggota Tim (bisa lebih dari satu)',
            allowClear: true,
            width: '100%',
            closeOnSelect: false,
        });

        $('.select2-selection--multiple').css('min-height', '40px');
    });
</script>