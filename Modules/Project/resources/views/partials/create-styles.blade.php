<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<style>
    .select2-container--default .select2-selection--single {
        height: 44px;
        border: 1px solid #cbd5e1;
        border-radius: 0.5rem;
        padding: 0.5rem 0.75rem;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 24px;
        color: #0f172a;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 42px;
    }

    .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: #0B5CFF;
        box-shadow: 0 0 0 3px rgba(11, 92, 255, 0.18);
    }

    .select2-dropdown {
        border: 1px solid #cbd5e1;
        border-radius: 0.75rem;
        box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.12), 0 4px 10px -4px rgba(15, 23, 42, 0.06);
    }

    .select2-container--default .select2-search--dropdown .select2-search__field {
        border: 1px solid #cbd5e1;
        border-radius: 0.5rem;
        padding: 0.5rem 0.75rem;
        outline: none;
    }

    .select2-container--default .select2-search--dropdown .select2-search__field:focus {
        border-color: #0B5CFF;
        box-shadow: 0 0 0 3px rgba(11, 92, 255, 0.15);
    }

    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #13416B;
    }

    .select2-container--default .select2-selection--multiple {
        min-height: 44px;
        border: 1px solid #cbd5e1;
        border-radius: 0.5rem;
        padding: 0.25rem 0.5rem;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .select2-container--default.select2-container--focus .select2-selection--multiple {
        border-color: #0B5CFF;
        box-shadow: 0 0 0 3px rgba(11, 92, 255, 0.18);
    }

    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background-color: #13416B;
        border: none;
        border-radius: 0.375rem;
        padding: 0.25rem 1.75rem 0.25rem 1.25rem;
        color: white;
        font-size: 0.875rem;
        position: relative;
        margin-right: 0.375rem;
        margin-bottom: 0.25rem;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        max-width: 200px;
        display: inline-flex;
        align-items: center;
        line-height: 1.4;
    }

    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
        color: white;
        position: absolute;
        right: 0.25rem;
        top: 50%;
        transform: translateY(-50%);
        width: 1.25rem;
        height: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        font-weight: bold;
        line-height: 1;
        cursor: pointer;
        border-radius: 0.125rem;
        transition: all 0.2s ease;
    }

    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
        color: #fca5a5;
        background-color: rgba(255, 255, 255, 0.1);
    }

    .select2-container--default .select2-selection--multiple .select2-selection__choice span {
        display: block;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        padding-right: 0.5rem;
    }

    .select2-container--default .select2-search--inline .select2-search__field {
        margin-top: 0.25rem;
        margin-left: 0.25rem;
        min-width: 100px;
        height: 26px;
    }

    .select2-container--default .select2-selection--multiple .select2-selection__choice:hover {
        overflow: visible;
        white-space: normal;
        z-index: 10;
    }

    .select2-container--default .select2-results__options {
        padding: 4px;
        max-height: 290px;
    }

    .select2-container--default .select2-results__option {
        padding: 8px 10px;
        border-radius: 0.5rem;
        margin-bottom: 2px;
        transition: background-color 0.15s ease;
    }

    .select2-container--default .select2-results__option[aria-selected=true] {
        background-color: #eff6ff;
        color: #13416B;
    }

    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #13416B;
    }

    .select2-user-option {
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    .select2-user-avatar {
        width: 32px;
        height: 32px;
        border-radius: 9999px;
        background-color: #eff6ff;
        color: #13416B;
        font-size: 0.72rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-top: 1px;
        letter-spacing: 0.02em;
    }

    .select2-user-body {
        min-width: 0;
        flex: 1;
    }

    .select2-user-header {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 8px;
        flex-wrap: wrap;
    }

    .select2-user-name {
        font-size: 0.875rem;
        font-weight: 600;
        color: #0f172a;
        line-height: 1.3;
    }

    .select2-user-email {
        font-size: 0.75rem;
        color: #64748b;
        line-height: 1.3;
        word-break: break-all;
    }

    .select2-user-org {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 4px;
    }

    .select2-user-instansi {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 0.75rem;
        color: #475569;
        line-height: 1.3;
    }

    .select2-user-instansi i {
        font-size: 0.68rem;
        color: #94a3b8;
    }

    .select2-user-unit {
        display: inline-flex;
        align-items: center;
        padding: 1px 7px;
        border-radius: 0.25rem;
        background-color: #f1f5f9;
        color: #475569;
        font-size: 0.7rem;
        font-weight: 500;
        line-height: 1.45;
    }

    .select2-selected-user {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        max-width: calc(100% - 24px);
        vertical-align: middle;
    }

    .select2-selected-name {
        font-weight: 600;
        color: #0f172a;
        white-space: nowrap;
    }

    .select2-selected-sep {
        color: #cbd5e1;
        flex-shrink: 0;
    }

    .select2-selected-sub {
        font-size: 0.8rem;
        color: #64748b;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .select2-container--default .select2-results__option--highlighted[aria-selected] .select2-user-avatar {
        background-color: rgba(255, 255, 255, 0.2);
        color: #ffffff;
    }

    .select2-container--default .select2-results__option--highlighted[aria-selected] .select2-user-name {
        color: #ffffff;
    }

    .select2-container--default .select2-results__option--highlighted[aria-selected] .select2-user-email,
    .select2-container--default .select2-results__option--highlighted[aria-selected] .select2-user-instansi,
    .select2-container--default .select2-results__option--highlighted[aria-selected] .select2-user-instansi i {
        color: rgba(255, 255, 255, 0.85);
    }

    .select2-container--default .select2-results__option--highlighted[aria-selected] .select2-user-unit {
        background-color: rgba(255, 255, 255, 0.18);
        color: #ffffff;
    }
</style>