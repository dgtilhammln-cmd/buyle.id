@extends('creator.layout')
@section('title', 'Produk Saya')
@section('page_title', 'Produk Saya')
@section('page_subtitle', (method_exists($products, 'total') ? $products->total() : $products->count()) . ' produk/layanan terdaftar')

@section('topbar_actions')
  <div class="prod-actions-row">
    <form action="{{ route('creator.products.index') }}" method="GET" class="prod-search-form">
      @if(request('from')) <input type="hidden" name="from" value="{{ request('from') }}"> @endif
      <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari..." class="prod-search-input">
      <button type="submit" class="prod-search-btn">
        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <circle cx="11" cy="11" r="8" />
          <line x1="21" y1="21" x2="16.65" y2="16.65" />
        </svg>
      </button>
    </form>

    <div class="prod-view-toggle">
      <button onclick="switchView('list', true)" id="btn-view-list" class="prod-toggle-btn" title="List View">
        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <line x1="8" y1="6" x2="21" y2="6"></line>
          <line x1="8" y1="12" x2="21" y2="12"></line>
          <line x1="8" y1="18" x2="21" y2="18"></line>
          <line x1="3" y1="6" x2="3.01" y2="6"></line>
          <line x1="3" y1="12" x2="3.01" y2="12"></line>
          <line x1="3" y1="18" x2="3.01" y2="18"></line>
        </svg>
      </button>
      <button onclick="switchView('grid', true)" id="btn-view-grid" class="prod-toggle-btn" title="Grid View">
        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <rect x="3" y="3" width="7" height="7"></rect>
          <rect x="14" y="3" width="7" height="7"></rect>
          <rect x="14" y="14" width="7" height="7"></rect>
          <rect x="3" y="14" width="7" height="7"></rect>
        </svg>
      </button>
    </div>

    @if($products->count() > 0)
      <form id="form-destroy-all-products" action="{{ route('creator.products.destroy-all') }}" method="POST"
        style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="button" onclick="openDeleteAllModal({{ $products->count() }})" class="btn-danger-sm"
          style="background:#fef2f2; color:#dc2626; border:1px solid #fca5a5; font-weight: 500; padding:0.5rem 0.85rem; border-radius:8px; font-size:0.8rem; cursor:pointer; display:inline-flex; align-items:center; gap:0.35rem;">
          <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <polyline points="3 6 5 6 21 6" />
            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
            <path d="M10 11v6M14 11v6" />
          </svg>
          Hapus Semua
        </button>
      </form>
    @endif

    <button onclick="openSmartImport()" class="btn-smart-import" title="Smart Import Produk">
      <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
        <polyline points="17 8 12 3 7 8" />
        <line x1="12" y1="3" x2="12" y2="15" />
      </svg>
      <span class="btn-add-text-full">Smart Import</span>
      <span class="btn-add-text-short">✨</span>
    </button>

    <a href="{{ route('creator.products.create', request('from') ? ['from' => request('from')] : []) }}"
      class="btn-primary prod-add-btn">
      <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
        <line x1="12" y1="5" x2="12" y2="19" />
        <line x1="5" y1="12" x2="19" y2="12" />
      </svg>
      <span class="btn-add-text-full">Tambah Produk</span>
      <span class="btn-add-text-short">Tambah</span>
    </a>
  </div>
@endsection

@section('styles')
  <style>
    .prod-actions-row {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      flex-wrap: nowrap;
      flex: 1;
      justify-content: flex-end;
      min-width: 0;
    }

    @media (min-width: 1024px) {
      .cr-topbar-header-row {
        flex-wrap: nowrap !important;
        gap: 0.75rem !important;
      }

      .cr-topbar-title-box {
        flex-shrink: 0 !important;
      }

      .cr-topbar-title-box h1 {
        font-size: 1.35rem !important;
        white-space: nowrap;
      }

      .cr-topbar-title-box p {
        white-space: nowrap;
      }

      .cr-topbar-actions-wrapper {
        flex-wrap: nowrap !important;
        gap: 0.5rem !important;
      }

      .btn-smart-import {
        height: 38px !important;
        padding: 0 0.85rem !important;
        font-size: 0.78rem !important;
      }

      .prod-add-btn {
        height: 38px !important;
        padding: 0 0.9rem !important;
        font-size: 0.78rem !important;
        border-radius: 999px !important;
      }

      .btn-danger-sm {
        height: 38px !important;
        padding: 0 0.7rem !important;
        font-size: 0.76rem !important;
        border-radius: 999px !important;
        white-space: nowrap;
        flex-shrink: 0;
      }
    }

    .prod-search-form {
      display: flex;
      align-items: center;
      background: #fff;
      border: 1px solid #E2E8F0;
      border-radius: 12px;
      padding: 3px 4px;
      height: 38px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
      flex: 0 1 190px;
      min-width: 120px;
      max-width: 210px;
    }

    .prod-search-input {
      border: none;
      outline: none;
      padding: 4px 10px;
      font-size: 0.82rem;
      width: 100%;
      flex: 1;
      min-width: 0;
      font-family: 'Montserrat', sans-serif;
    }

    .prod-search-btn {
      background: #F1F5F9;
      border: none;
      border-radius: 8px;
      padding: 6px;
      cursor: pointer;
      color: #64748B;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    .prod-view-toggle {
      display: flex;
      align-items: center;
      height: 38px;
      background: #fff;
      border: 1px solid #E2E8F0;
      border-radius: 12px;
      padding: 3px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
      flex-shrink: 0;
    }

    .prod-toggle-btn {
      border: none;
      background: transparent;
      border-radius: 8px;
      padding: 6px;
      cursor: pointer;
      color: #94A3B8;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all .2s;
    }

    .prod-add-btn {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      white-space: nowrap;
    }

    .btn-add-text-full {
      display: inline;
    }

    .btn-add-text-short {
      display: none;
    }

    #view-grid {
      grid-template-columns: repeat(5, 1fr) !important;
      gap: 0.9rem !important;
    }

    @media (max-width: 1280px) {
      #view-grid {
        grid-template-columns: repeat(4, 1fr) !important;
      }
    }

    @media (max-width: 1024px) {
      #view-grid {
        grid-template-columns: repeat(3, 1fr) !important;
      }
    }

    @media (max-width: 640px) {
      #view-grid {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 0.65rem !important;
      }
    }

    /* Minimalist Neutral UI: Card Footer, Stock Input (No Clipping), Action Icons */
    .prod-stock-pill {
      flex: 1;
      min-width: 0;
      height: 30px;
      display: inline-flex;
      align-items: center;
      gap: 0.3rem;
      background: #F8FAFC;
      border: 1px solid #E2E8F0;
      border-radius: 8px;
      padding: 0 0.48rem;
      transition: border-color 0.18s ease, background-color 0.18s ease;
    }

    .prod-stock-pill:focus-within {
      border-color: #1eb349;
      background: #ffffff;
      box-shadow: 0 0 0 2px rgba(30, 179, 73, 0.12);
    }

    .prod-stock-label {
      font-size: 0.66rem;
      font-weight: 500;
      color: #64748B;
      letter-spacing: 0.01em;
      flex-shrink: 0;
      user-select: none;
    }

    .prod-stock-input {
      width: 100%;
      min-width: 0;
      border: none;
      outline: none;
      background: transparent;
      text-align: right;
      font-family: 'Montserrat', sans-serif;
      font-size: 0.76rem;
      font-weight: 600;
      font-variant-numeric: tabular-nums;
      color: #0F172A;
      padding: 0;
      -moz-appearance: textfield;
      appearance: textfield;
    }

    .prod-stock-input::-webkit-inner-spin-button,
    .prod-stock-input::-webkit-outer-spin-button {
      -webkit-appearance: none;
      margin: 0;
    }

    .prod-stock-input.is-empty {
      color: #DC2626;
    }

    .prod-stock-input.is-unlimited {
      color: #475569;
    }

    .prod-list-stock-input {
      width: 78px;
      height: 32px;
      padding: 0 0.5rem;
      border: 1px solid #E2E8F0;
      border-radius: 8px;
      text-align: center;
      font-family: 'Montserrat', sans-serif;
      font-size: 0.82rem;
      font-weight: 600;
      font-variant-numeric: tabular-nums;
      color: #0F172A;
      outline: none;
      background: #F8FAFC;
      -moz-appearance: textfield;
      appearance: textfield;
      transition: border-color 0.18s ease, background-color 0.18s ease;
    }

    .prod-list-stock-input:focus {
      border-color: #1eb349;
      background: #ffffff;
    }

    .prod-list-stock-input::-webkit-inner-spin-button,
    .prod-list-stock-input::-webkit-outer-spin-button {
      -webkit-appearance: none;
      margin: 0;
    }

    .prod-list-stock-input.is-empty {
      color: #DC2626;
      background: #FEF2F2;
      border-color: #FECACA;
    }

    .prod-card-footer {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 0.45rem;
      margin-top: auto;
      padding-top: 0.55rem;
      border-top: 1px solid #F1F5F9;
    }

    .prod-card-actions {
      display: inline-flex;
      align-items: center;
      gap: 0.3rem;
      flex-shrink: 0;
    }

    .prod-action-btn {
      width: 30px;
      height: 30px;
      border-radius: 8px;
      background: #F8FAFC;
      border: 1px solid #E2E8F0;
      color: #475569;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      cursor: pointer;
      padding: 0;
      transition: all 0.16s ease;
      flex-shrink: 0;
    }

    .prod-action-btn:hover {
      background: #F0FDF4;
      border-color: #86EFAC;
      color: #15803D;
    }

    .prod-action-btn.is-danger:hover {
      background: #FEF2F2;
      border-color: #FECACA;
      color: #DC2626;
    }

    #view-list {
      overflow-x: auto;
      -webkit-overflow-scrolling: touch;
    }

    #view-list table {
      min-width: 600px;
    }

    /* Compact 1-line toolbar on mobile */
    @media (max-width: 768px) {
      .cr-main-canvas>div:first-child {
        margin-bottom: 0.75rem !important;
        gap: 0.5rem !important;
      }

      .cr-topbar-actions-wrapper {
        width: 100% !important;
        gap: 0.35rem !important;
      }

      .prod-actions-row {
        display: flex !important;
        flex-direction: row !important;
        flex-wrap: nowrap !important;
        align-items: center !important;
        width: 100% !important;
        gap: 0.35rem !important;
      }

      .prod-search-form {
        flex: 1 !important;
        min-width: 0 !important;
        padding: 2px !important;
      }

      .prod-search-input {
        width: 100% !important;
        min-width: 0 !important;
        padding: 6px 8px !important;
        font-size: 0.78rem !important;
      }

      .prod-search-btn {
        padding: 6px !important;
        flex-shrink: 0 !important;
      }

      .prod-view-toggle {
        flex-shrink: 0 !important;
        padding: 2px !important;
      }

      .prod-toggle-btn {
        padding: 6px !important;
      }

      .prod-add-btn {
        flex-shrink: 0 !important;
        padding: 6px 10px !important;
        font-size: 0.78rem !important;
        border-radius: 10px !important;
      }

      .btn-add-text-full {
        display: none !important;
      }

      .btn-add-text-short {
        display: inline !important;
      }

      #view-list table {
        min-width: 520px;
        font-size: 0.78rem;
      }

      #view-list td,
      #view-list th {
        padding: 0.6rem 0.75rem !important;
      }

      #view-list td img {
        width: 40px !important;
        height: 30px !important;
        border-radius: 7px !important;
      }

      #view-list td div[style*="font-size:.9rem"] {
        font-size: 0.8rem !important;
      }

      #view-list td div[style*="max-width:280px"] {
        max-width: 140px !important;
      }

      #view-list input[type="number"] {
        width: 52px !important;
      }

      /* Hide Slug column on mobile */
      #view-list th:nth-child(4),
      #view-list td:nth-child(4) {
        display: none;
      }

      /* Hide Urutan column on mobile */
      #view-list th:nth-child(6),
      #view-list td:nth-child(6) {
        display: none;
      }
    }

    /* ══════════════════════════════════════════════════════════════
         FLOATING ACTION BUTTON (SPEED DIAL) - MOBILE ONLY
         ══════════════════════════════════════════════════════════════ */
    .prod-speeddial-wrap {
      display: none;
    }

    @media (max-width: 1024px) {
      .prod-speeddial-wrap {
        display: block;
        position: fixed;
        right: 18px;
        bottom: max(82px, calc(72px + env(safe-area-inset-bottom, 0px)));
        z-index: 9995;
      }

      .prod-speeddial-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.45);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.28s cubic-bezier(0.16, 1, 0.3, 1);
        z-index: -1;
      }

      .prod-speeddial-wrap.open .prod-speeddial-backdrop {
        opacity: 1;
        pointer-events: auto;
      }

      /* Trigger Round Button (+) */
      .prod-speeddial-trigger {
        width: 54px;
        height: 54px;
        border-radius: 50%;
        background: linear-gradient(135deg, #1eb349 0%, #15803d 100%);
        color: #ffffff;
        border: none;
        box-shadow: 0 8px 24px rgba(30, 179, 73, 0.42), 0 3px 8px rgba(0, 0, 0, 0.12);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.25s ease, background 0.2s ease;
        position: relative;
        z-index: 2;
        outline: none;
        -webkit-tap-highlight-color: transparent;
      }

      .prod-speeddial-trigger:active {
        transform: scale(0.92);
      }

      .prod-speeddial-plus-icon {
        transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        transform-origin: center;
      }

      .prod-speeddial-wrap.open .prod-speeddial-trigger {
        background: #0f172a;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.4);
      }

      .prod-speeddial-wrap.open .prod-speeddial-plus-icon {
        transform: rotate(135deg);
      }

      /* Menu items container */
      .prod-speeddial-menu {
        position: absolute;
        bottom: 66px;
        right: 0;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 10px;
        pointer-events: none;
        z-index: 1;
      }

      .prod-speeddial-item {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        background: none;
        border: none;
        padding: 0;
        cursor: pointer;
        outline: none;
        opacity: 0;
        transform: translateY(18px) scale(0.85);
        transition: transform 0.22s cubic-bezier(0.4, 0, 1, 1), opacity 0.18s ease;
        will-change: transform, opacity;
      }

      .prod-speeddial-wrap.open .prod-speeddial-item {
        opacity: 1;
        transform: translateY(0) scale(1);
        pointer-events: auto;
        transition: transform 0.32s cubic-bezier(0.34, 1.56, 0.64, 1), opacity 0.25s ease;
      }

      .prod-speeddial-wrap.open .prod-speeddial-item[style*="--item-index: 0"] {
        transition-delay: 0.03s;
      }

      .prod-speeddial-wrap.open .prod-speeddial-item[style*="--item-index: 1"] {
        transition-delay: 0.08s;
      }

      .prod-speeddial-wrap.open .prod-speeddial-item[style*="--item-index: 2"] {
        transition-delay: 0.13s;
      }

      .prod-speeddial-label {
        font-family: 'Montserrat', sans-serif;
        font-size: 0.8rem;
        font-weight: 700;
        color: #0f172a;
        background: #ffffff;
        padding: 7px 14px;
        border-radius: 999px;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.12), 0 1px 3px rgba(0, 0, 0, 0.06);
        border: 1px solid #e2e8f0;
        white-space: nowrap;
        line-height: 1.2;
      }

      .prod-speeddial-icon {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.1);
        flex-shrink: 0;
        transition: transform 0.15s ease;
      }

      .prod-speeddial-item:active .prod-speeddial-icon {
        transform: scale(0.92);
      }

      .prod-icon-add {
        background: linear-gradient(135deg, #1eb349 0%, #15803d 100%);
        color: #ffffff;
      }

      .prod-icon-group {
        background: #ffffff;
        color: #15803d;
        border: 1.5px solid #bbf7d0;
      }

      .prod-icon-import {
        background: #ffffff;
        color: #0f172a;
        border: 1.5px solid #e2e8f0;
      }
    }

    /* Status Tabs & Toggle Pill (Minimalist Super App) */
    .status-tab-btn {
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
      padding: 0.4rem 0.85rem;
      border-radius: 999px;
      font-size: 0.76rem;
      font-weight: 500;
      color: #64748b;
      text-decoration: none;
      transition: all 0.2s;
    }

    .status-tab-btn:hover {
      color: #0f172a;
    }

    .status-tab-btn.active {
      background: #ffffff;
      color: #0f172a;
      font-weight: 600;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    }

    .status-tab-btn .tab-badge {
      font-size: 0.68rem;
      padding: 1px 6px;
      border-radius: 999px;
      background: rgba(15, 23, 42, 0.06);
      color: #475569;
      font-weight: 600;
    }

    .status-toggle-pill {
      display: inline-flex;
      align-items: center;
      gap: 0.45rem;
      padding: 0.35rem 0.85rem;
      border-radius: 99px;
      font-size: 0.76rem;
      font-weight: 600;
      border: 1px solid transparent;
      cursor: pointer;
      transition: all 0.2s ease;
      background: transparent;
      outline: none;
    }

    .status-toggle-pill.active {
      background: rgba(16, 185, 129, 0.12);
      color: #059669;
      border-color: rgba(16, 185, 129, 0.25);
    }

    .status-toggle-pill.active:hover {
      background: rgba(16, 185, 129, 0.22);
      transform: scale(1.03);
    }

    .status-toggle-pill.archived {
      background: #F1F5F9;
      color: #475569;
      border-color: #CBD5E1;
    }

    .status-toggle-pill.archived:hover {
      background: #E2E8F0;
      transform: scale(1.03);
    }

    .status-indicator-dot {
      width: 7px;
      height: 7px;
      border-radius: 50%;
      display: inline-block;
      transition: background 0.2s;
    }

    .status-toggle-pill.active .status-indicator-dot {
      background: #10b981;
      box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.2);
    }

    .status-toggle-pill.archived .status-indicator-dot {
      background: #94A3B8;
      box-shadow: 0 0 0 2px rgba(148, 163, 184, 0.2);
    }

    .grid-status-btn {
      font-size: 0.62rem;
      font-weight: 700;
      padding: 0.22rem 0.55rem;
      border-radius: 100px;
      color: #fff;
      border: none;
      cursor: pointer;
      transition: transform 0.15s, opacity 0.15s;
      backdrop-filter: blur(6px);
    }

    .grid-status-btn:hover {
      transform: scale(1.05);
      opacity: 0.95;
    }

    .grid-status-btn.active {
      background: rgba(21, 128, 61, 0.92);
      box-shadow: 0 2px 6px rgba(21, 128, 61, 0.25);
    }

    .grid-status-btn.archived {
      background: rgba(71, 85, 105, 0.9);
      box-shadow: 0 2px 6px rgba(15, 23, 42, 0.2);
    }

    /* Smart Import Button (Clean Light White Neutral Theme) */
    .btn-smart-import {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      white-space: nowrap;
      height: 38px;
      padding: 0 1rem;
      border-radius: 999px;
      border: 1.5px solid #cbd5e1;
      background: #ffffff;
      color: #0f172a;
      font-family: 'Montserrat', sans-serif;
      font-size: 0.82rem;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.2s;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
      flex-shrink: 0;
    }

    .btn-smart-import:hover {
      transform: translateY(-1px);
      background: #f8fafc;
      border-color: #94a3b8;
      color: #0f172a;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    /* Smart Import Modal (Buyle Creator Style) */
    .si-overlay {
      position: fixed;
      inset: 0;
      background: rgba(15, 23, 42, 0.65);
      backdrop-filter: blur(8px);
      z-index: 99999;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 1rem;
      box-sizing: border-box;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.25s ease-out;
    }

    .si-overlay.open {
      opacity: 1;
      pointer-events: all;
    }

    .si-modal {
      background: #ffffff;
      border-radius: 24px;
      width: 100%;
      max-width: 600px;
      max-height: 90vh;
      display: flex;
      flex-direction: column;
      overflow: hidden;
      box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25);
      border: 1px solid #e2e8f0;
      font-family: 'Montserrat', sans-serif;
      transform: scale(0.94) translateY(16px);
      transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .si-overlay.open .si-modal {
      transform: scale(1) translateY(0);
    }

    .si-header {
      padding: 1.25rem 1.5rem;
      background: #fafafa;
      border-bottom: 1px solid #f1f5f9;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .si-title-wrap {
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }

    .si-icon-badge {
      width: 40px;
      height: 40px;
      border-radius: 12px;
      background: linear-gradient(135deg, #1eb349, #a5cf37);
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      box-shadow: 0 4px 12px rgba(30, 179, 73, 0.25);
      flex-shrink: 0;
    }

    .si-title {
      font-size: 1.05rem;
      font-weight: 600;
      color: #0f172a;
      margin: 0;
      line-height: 1.2;
      font-family: 'Montserrat', sans-serif;
    }

    .si-subtitle {
      font-size: 0.74rem;
      color: #64748b;
      margin-top: 0.15rem;
      font-weight: 500;
    }

    .si-close {
      width: 34px;
      height: 34px;
      border-radius: 50%;
      border: none;
      background: #f1f5f9;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.95rem;
      color: #64748b;
      transition: all 0.2s;
      flex-shrink: 0;
    }

    .si-close:hover {
      background: #fee2e2;
      color: #dc2626;
      transform: rotate(90deg);
    }

    /* Buyle Tab System inside Modal */
    .si-tabs-nav {
      margin: 1rem 1.5rem 0.25rem 1.5rem;
      background: #f8fafc;
      padding: 0.35rem;
      border-radius: 16px;
      border: 1px solid #e2e8f0;
      display: flex;
      gap: 0.35rem;
      overflow-x: auto;
      scrollbar-width: none;
      -webkit-overflow-scrolling: touch;
    }

    .si-tabs-nav::-webkit-scrollbar {
      display: none;
    }

    .si-tab {
      flex-shrink: 0;
      display: inline-flex;
      align-items: center;
      gap: 0.45rem;
      padding: 0.65rem 1.1rem;
      border: none;
      border-radius: 12px;
      background: transparent;
      font-family: 'Montserrat', sans-serif;
      font-size: 0.8rem;
      font-weight: 600;
      color: #64748b;
      cursor: pointer;
      transition: all 0.2s;
      white-space: nowrap;
    }

    .si-tab:hover {
      background: #ffffff;
      color: #0f172a;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
    }

    .si-tab.active {
      background: linear-gradient(135deg, #1eb349, #a5cf37);
      color: #ffffff;
      font-weight: 500;
      box-shadow: 0 4px 12px rgba(30, 179, 73, 0.25);
    }

    .si-tab-pane {
      display: none;
      padding: 1.25rem 1.5rem;
      overflow-y: auto;
      flex: 1;
    }

    .si-tab-pane.active {
      display: block;
    }

    /* Form Elements & Cards */
    .si-label {
      font-size: 0.78rem;
      font-weight: 500;
      color: #334155;
      margin-bottom: 0.45rem;
      display: block;
      font-family: 'Montserrat', sans-serif;
    }

    .si-input {
      width: 100%;
      box-sizing: border-box;
      height: 46px;
      padding: 0 1rem;
      border: 1.5px solid #e2e8f0;
      border-radius: 12px;
      font-size: 0.85rem;
      font-family: 'Montserrat', sans-serif;
      font-weight: 600;
      color: #0f172a;
      background: #f8fafc;
      outline: none;
      transition: all 0.2s;
    }

    .si-input:focus {
      border-color: #1eb349;
      background: #ffffff;
      box-shadow: 0 0 0 4px rgba(30, 179, 73, 0.12);
    }

    .si-btn {
      width: 100%;
      height: 46px;
      border-radius: 12px;
      border: none;
      background: linear-gradient(135deg, #1eb349, #a5cf37);
      color: #ffffff;
      font-weight: 500;
      font-size: 0.875rem;
      font-family: 'Montserrat', sans-serif;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      transition: all 0.2s;
      margin-top: 1.25rem;
      box-shadow: 0 4px 14px rgba(30, 179, 73, 0.25);
    }

    .si-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 18px rgba(30, 179, 73, 0.35);
      opacity: 0.98;
    }

    .si-btn:disabled {
      opacity: 0.6;
      cursor: not-allowed;
      transform: none;
      box-shadow: none;
    }

    .si-result {
      margin-top: 1.25rem;
      padding: 1rem;
      background: #f8fafc;
      border-radius: 14px;
      border: 1px solid #e2e8f0;
      display: none;
    }

    .si-source-cards {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 0.75rem;
      margin-bottom: 1.25rem;
    }

    .si-source-card {
      padding: 0.9rem;
      border: 1.5px solid #e2e8f0;
      border-radius: 14px;
      text-align: center;
      cursor: pointer;
      transition: all 0.2s;
      background: #ffffff;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
      font-family: 'Montserrat', sans-serif;
    }

    .si-source-card:hover {
      border-color: #cbd5e1;
      transform: translateY(-1px);
    }

    .si-source-card.selected {
      border-color: #1eb349;
      background: #f0fdf4;
      box-shadow: 0 0 0 3px rgba(30, 179, 73, 0.15);
    }

    .si-source-card.selected span {
      color: #1eb349;
      font-weight: 500;
    }

    .si-source-card.selected svg {
      stroke: #1eb349;
    }

    .si-source-card svg,
    .si-source-card img {
      display: block;
      margin: 0 auto 0.4rem;
    }

    .si-source-card span {
      font-size: 0.78rem;
      font-weight: 600;
      color: #374151;
    }

    .si-upload-area {
      border: 2px dashed #cbd5e1;
      border-radius: 18px;
      padding: 2rem 1.25rem;
      text-align: center;
      cursor: pointer;
      background: #f8fafc;
      transition: all 0.2s;
    }

    .si-upload-area:hover {
      border-color: #1eb349;
      background: #f0fdf4;
    }

    .si-progress {
      display: none;
      margin-top: 1.25rem;
      text-align: center;
    }

    .si-progress-bar {
      height: 6px;
      background: #e2e8f0;
      border-radius: 99px;
      overflow: hidden;
    }

    .si-progress-fill {
      height: 100%;
      background: linear-gradient(135deg, #1eb349, #a5cf37);
      border-radius: 99px;
      width: 0%;
      transition: width 0.4s;
    }

    .si-footer-banner {
      padding: 1rem 1.5rem;
      background: #fafafa;
      border-top: 1px solid #f1f5f9;
      font-size: 0.75rem;
      color: #64748b;
      text-align: center;
      font-weight: 600;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.4rem;
    }

    @media (max-width: 640px) {
      .si-modal {
        border-radius: 20px;
        margin: 0.5rem;
      }

      .si-tabs-nav {
        margin: 0.75rem 1rem 0.25rem 1rem;
        padding: 0.25rem;
        border-radius: 14px;
      }

      .si-tab {
        padding: 0.55rem 0.85rem;
        font-size: 0.75rem;
        border-radius: 10px;
      }

      .si-tab-pane {
        padding: 1rem;
      }

      .si-header {
        padding: 1rem 1.1rem;
      }

      .si-footer-banner {
        padding: 0.85rem 1rem;
        font-size: 0.72rem;
      }

      .btn-smart-import {
        padding: 6px 10px !important;
        font-size: 0.78rem !important;
        height: 32px !important;
        border-radius: 10px !important;
      }
    }

    /* ── Lightweight CSS Shimmer Skeletons ──────────────────────── */
    @keyframes buyleSkeletonShimmer {
      0% {
        background-position: -600px 0;
      }

      100% {
        background-position: 600px 0;
      }
    }

    .skel-bone {
      background: linear-gradient(90deg, #f1f5f9 0%, #e2e8f0 50%, #f1f5f9 100%);
      background-size: 1200px 100%;
      animation: buyleSkeletonShimmer 1.5s infinite linear;
      border-radius: 6px;
    }

    .skel-card {
      background: #ffffff;
      border: 1.5px solid #f1f5f9;
      border-radius: 14px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
      overflow: hidden;
    }

    /* ── Interactive Delete Confirmation Modal ────────────────────── */
    .del-confirm-overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(15, 23, 42, 0.55);
      backdrop-filter: blur(6px);
      -webkit-backdrop-filter: blur(6px);
      z-index: 999999;
      align-items: center;
      justify-content: center;
      padding: 1.25rem;
      opacity: 0;
      transition: opacity 0.2s ease;
    }

    .del-confirm-overlay.open {
      display: flex;
      opacity: 1;
    }

    .del-confirm-card {
      background: #ffffff;
      border-radius: 24px;
      width: 100%;
      max-width: 420px;
      padding: 1.85rem 1.6rem;
      text-align: center;
      box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
      transform: scale(0.92);
      transition: transform 0.22s cubic-bezier(0.16, 1, 0.3, 1);
      border: 1.5px solid #fee2e2;
    }

    .del-confirm-overlay.open .del-confirm-card {
      transform: scale(1);
    }

    .del-confirm-icon-wrap {
      width: 62px;
      height: 62px;
      border-radius: 20px;
      background: #fef2f2;
      border: 1.5px solid #fecaca;
      color: #ef4444;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 1.15rem;
      animation: pulseIconSoft 2.2s infinite ease-in-out;
    }

    @keyframes pulseIconSoft {
      0% {
        transform: scale(1);
        box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.25);
      }

      70% {
        transform: scale(1.05);
        box-shadow: 0 0 0 10px rgba(239, 68, 68, 0);
      }

      100% {
        transform: scale(1);
        box-shadow: 0 0 0 0 rgba(239, 68, 68, 0);
      }
    }

    .del-confirm-title {
      font-family: 'Montserrat', sans-serif;
      font-size: 1.15rem;
      font-weight: 800;
      color: #0f172a;
      margin: 0 0 0.5rem 0;
    }

    .del-confirm-desc {
      font-family: 'Montserrat', sans-serif;
      font-size: 0.84rem;
      color: #64748b;
      line-height: 1.5;
      margin: 0 0 1.5rem 0;
    }

    .del-confirm-desc b {
      color: #1e293b;
      font-weight: 700;
    }

    .del-confirm-actions {
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }

    .del-btn-cancel {
      flex: 1;
      padding: 0.75rem 1rem;
      border-radius: 999px;
      font-family: 'Montserrat', sans-serif;
      font-size: 0.85rem;
      font-weight: 700;
      background: #f1f5f9;
      color: #475569;
      border: 1.5px solid #e2e8f0;
      cursor: pointer;
      transition: all 0.15s ease;
    }

    .del-btn-cancel:hover {
      background: #e2e8f0;
      color: #1e293b;
    }

    .del-btn-confirm {
      flex: 1.25;
      padding: 0.75rem 1rem;
      border-radius: 999px;
      font-family: 'Montserrat', sans-serif;
      font-size: 0.85rem;
      font-weight: 800;
      background: linear-gradient(135deg, #ef4444, #dc2626);
      color: #ffffff;
      border: none;
      cursor: pointer;
      box-shadow: 0 4px 14px rgba(239, 68, 68, 0.35);
      transition: all 0.15s ease;
    }

    .del-btn-confirm:hover {
      transform: translateY(-1px);
      box-shadow: 0 6px 18px rgba(239, 68, 68, 0.45);
    }

    .del-btn-confirm:active {
      transform: translateY(0);
    }

    /* ── Bulk Select & Floating Action Dock ── */
    .prod-chk-custom {
      width: 18px;
      height: 18px;
      accent-color: #1eb349;
      cursor: pointer;
      border-radius: 5px;
      vertical-align: middle;
      transition: transform 0.15s ease;
    }

    .prod-chk-custom:hover {
      transform: scale(1.1);
    }

    .tr-selected {
      background: #f0fdf4 !important;
    }

    .grid-chk-wrap {
      position: absolute;
      top: 8px;
      left: 8px;
      z-index: 11;
      background: transparent !important;
      padding: 0 !important;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: none !important;
      border: none !important;
    }

    .grid-card-item.card-selected {
      border-color: #1eb349 !important;
      box-shadow: 0 0 0 2px rgba(30, 179, 73, 0.25), 0 6px 18px rgba(0, 0, 0, 0.08) !important;
    }

    .grid-card-item.card-selected .grid-chk-wrap {
      background: transparent !important;
      border: none !important;
      box-shadow: none !important;
    }

    .grid-card-item.card-selected .grid-chk-wrap input {
      accent-color: #1eb349 !important;
    }

    /* Floating Bulk Action Dock - Buyle Light Theme */
    .bulk-dock-bar {
      position: fixed;
      bottom: 24px;
      left: 50%;
      transform: translateX(-50%) translateY(120%);
      background: #ffffff;
      color: #0f172a;
      padding: 0.55rem 0.95rem;
      border-radius: 999px;
      display: flex;
      align-items: center;
      gap: 0.65rem;
      box-shadow: 0 10px 25px -4px rgba(15, 23, 42, 0.12), 0 4px 10px -2px rgba(15, 23, 42, 0.06);
      border: 1px solid #e2e8f0;
      z-index: 99998;
      transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.25s ease;
      opacity: 0;
      pointer-events: none;
      max-width: 95vw;
    }

    .bulk-dock-bar.visible {
      transform: translateX(-50%) translateY(0);
      opacity: 1;
      pointer-events: auto;
    }

    .bulk-count-pill {
      display: inline-flex;
      align-items: center;
      gap: 0.45rem;
      font-size: 0.8rem;
      font-weight: 700;
      color: #0f172a;
      padding-right: 0.6rem;
      border-right: 1px solid #e2e8f0;
      white-space: nowrap;
    }

    .bulk-count-badge {
      background: #1eb349;
      color: #ffffff;
      font-size: 0.75rem;
      font-weight: 800;
      padding: 1px 7px;
      border-radius: 999px;
      min-width: 20px;
      text-align: center;
    }

    .bulk-actions-group {
      display: flex;
      align-items: center;
      gap: 0.4rem;
      flex-wrap: nowrap;
    }

    .bulk-act-btn {
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
      padding: 0.42rem 0.8rem;
      border-radius: 999px;
      font-size: 0.76rem;
      font-weight: 700;
      font-family: 'Montserrat', sans-serif;
      cursor: pointer;
      border: 1px solid #e2e8f0;
      background: #f8fafc;
      color: #334155;
      transition: all 0.15s ease;
      white-space: nowrap;
      text-decoration: none;
    }

    .bulk-act-btn:hover {
      background: #f1f5f9;
      color: #0f172a;
    }

    .bulk-btn-archive {
      background: #fff;
      color: #475569;
      border-color: #e2e8f0;
    }

    .bulk-btn-archive:hover {
      background: #f8fafc;
      color: #0f172a;
      border-color: #cbd5e1;
    }

    .bulk-btn-activate {
      background: #f0fdf4;
      color: #15803d;
      border-color: #bbf7d0;
    }

    .bulk-btn-activate:hover {
      background: #dcfce7;
      color: #166534;
      border-color: #86efac;
    }

    .bulk-btn-delete {
      background: #fff;
      color: #dc2626;
      border-color: #fee2e2;
    }

    .bulk-btn-delete:hover {
      background: #fef2f2;
      color: #b91c1c;
      border-color: #fecaca;
    }

    .bulk-btn-close {
      width: 26px;
      height: 26px;
      border-radius: 50%;
      background: #f1f5f9;
      border: 1px solid #e2e8f0;
      color: #64748b;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: all 0.15s ease;
      padding: 0;
      flex-shrink: 0;
    }

    .bulk-btn-close:hover {
      background: #e2e8f0;
      color: #0f172a;
    }

    @media (max-width: 640px) {
      .bulk-dock-bar {
        bottom: 16px;
        padding: 0.45rem 0.65rem;
        gap: 0.4rem;
        width: calc(100% - 24px);
        max-width: 440px;
        justify-content: space-between;
      }

      .bulk-count-pill {
        font-size: 0.74rem;
        padding-right: 0.4rem;
      }

      .bulk-act-btn {
        padding: 0.38rem 0.6rem;
        font-size: 0.72rem;
        gap: 0.25rem;
      }

      .bulk-act-btn svg {
        width: 13px;
        height: 13px;
      }
    }
  </style>
@endsection

@section('content')

  {{-- Mobile Top Header (Sesuai Image 3) --}}
  <div class="prod-mobile-header">
    <button type="button" class="prod-mobile-btn" onclick="handleProductMobileBack()" title="Kembali">
      <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
        <line x1="19" y1="12" x2="5" y2="12"></line>
        <polyline points="12 19 5 12 12 5"></polyline>
      </svg>
    </button>
    <h2 class="prod-mobile-title">Kelola Produk</h2>
    <div style="width: 38px;"></div>
  </div>

  <style>
    .prod-mobile-header {
      display: none;
    }

    @media (max-width: 991px) {
      .prod-mobile-header {
        display: flex !important;
        align-items: center;
        justify-content: space-between;
        padding: 0.25rem 0 0.35rem;
        margin-bottom: 0;
      }

      .prod-mobile-btn {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #ffffff;
        border: 1.5px solid #f1ece4;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #0f172a;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
        cursor: pointer;
        text-decoration: none;
        transition: all 0.2s ease;
      }

      .prod-mobile-btn:active {
        transform: scale(0.92);
      }

      .prod-mobile-title {
        margin: 0;
        font-size: 1.1rem;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.01em;
      }
    }
  </style>

  <script>
    function handleProductMobileBack() {
      try {
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('from') === 'pos' || document.referrer.includes('/pos')) {
          window.location.href = "{{ route('creator.pos.index') }}";
          return;
        }
        if (urlParams.get('from') === 'ticketing' || document.referrer.includes('/event-attendance')) {
          window.location.href = "{{ url('/creator/event-attendance') }}";
          return;
        }
      } catch (e) { }
      if (window.history.length > 1) {
        window.history.back();
      } else {
        window.location.href = "{{ route('creator.app.index') }}";
      }
    }

    function toggleMobileNotif() {
      // Direct to dashboard or notifications
      window.location.href = "{{ route('creator.app.index') }}";
    }
  </script>


  {{-- SKELETON LOADING PLACEHOLDER (Smooth & Lightweight) --}}
  <div id="products-skeleton" style="margin-bottom: 2rem;">
    <script>
      (function () {
        try {
          var p = localStorage.getItem('admin_services_view') || (window.innerWidth <= 768 ? 'grid' : 'list');
          if (p === 'grid') {
            document.write('<style>#skel-list-container{display:none!important;}#skel-grid-container{display:grid!important;}</style>');
          } else {
            document.write('<style>#skel-list-container{display:block!important;}#skel-grid-container{display:none!important;}</style>');
          }
        } catch (e) { }
      })();
    </script>
    {{-- Tabs & Filters Skeleton --}}
    <div
      style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:0.75rem; margin-bottom:1rem;">
      <div
        style="display:flex; align-items:center; gap:0.35rem; background:#f1f5f9; padding:0.25rem; border-radius:12px;">
        <div class="skel-bone" style="width: 85px; height: 32px; border-radius: 9px;"></div>
        <div class="skel-bone" style="width: 75px; height: 32px; border-radius: 9px;"></div>
        <div class="skel-bone" style="width: 95px; height: 32px; border-radius: 9px;"></div>
      </div>
    </div>

    {{-- Type filter pills skeleton --}}
    <div style="display:flex; align-items:center; gap:0.5rem; margin-bottom:1.25rem; overflow-x:hidden;">
      <div class="skel-bone" style="width: 100px; height: 32px; border-radius: 999px; flex-shrink: 0;"></div>
      <div class="skel-bone" style="width: 90px; height: 32px; border-radius: 999px; flex-shrink: 0;"></div>
      <div class="skel-bone" style="width: 105px; height: 32px; border-radius: 999px; flex-shrink: 0;"></div>
      <div class="skel-bone" style="width: 115px; height: 32px; border-radius: 999px; flex-shrink: 0;"></div>
      <div class="skel-bone" style="width: 85px; height: 32px; border-radius: 999px; flex-shrink: 0;"></div>
    </div>

    {{-- LIST SKELETON --}}
    <div id="skel-list-container" class="skel-card" style="padding: 1.25rem;">
      <div
        style="display:flex; align-items:center; justify-content:space-between; padding-bottom: 0.75rem; border-bottom: 1.5px solid #f1f5f9; margin-bottom: 0.75rem;">
        <div class="skel-bone" style="width: 25px; height: 16px;"></div>
        <div class="skel-bone" style="width: 50px; height: 16px;"></div>
        <div class="skel-bone" style="width: 180px; height: 16px;"></div>
        <div class="skel-bone" style="width: 90px; height: 16px;"></div>
        <div class="skel-bone" style="width: 50px; height: 16px;"></div>
        <div class="skel-bone" style="width: 50px; height: 16px;"></div>
        <div class="skel-bone" style="width: 65px; height: 16px;"></div>
        <div class="skel-bone" style="width: 80px; height: 16px;"></div>
      </div>
      @for($i = 0; $i < 6; $i++)
        <div
          style="display:flex; align-items:center; justify-content:space-between; gap: 0.75rem; padding: 0.85rem 0; border-bottom: 1px solid #f8fafc;">
          <div class="skel-bone" style="width: 20px; height: 16px;"></div>
          <div class="skel-bone" style="width: 44px; height: 44px; border-radius: 10px; flex-shrink: 0;"></div>
          <div style="flex: 1; display:flex; flex-direction:column; gap: 6px; min-width: 140px;">
            <div class="skel-bone" style="width: 70%; height: 14px;"></div>
            <div class="skel-bone" style="width: 40%; height: 11px;"></div>
          </div>
          <div class="skel-bone" style="width: 42px; height: 26px; border-radius: 6px;"></div>
          <div class="skel-bone" style="width: 42px; height: 26px; border-radius: 6px;"></div>
          <div class="skel-bone" style="width: 68px; height: 24px; border-radius: 999px;"></div>
          <div style="display:flex; gap: 6px;">
            <div class="skel-bone" style="width: 32px; height: 32px; border-radius: 8px;"></div>
            <div class="skel-bone" style="width: 32px; height: 32px; border-radius: 8px;"></div>
            <div class="skel-bone" style="width: 32px; height: 32px; border-radius: 8px;"></div>
          </div>
        </div>
      @endfor
    </div>

    {{-- GRID SKELETON --}}
    <div id="skel-grid-container" style="display:none; grid-template-columns: repeat(7, 1fr); gap: 0.75rem;">
      @for($i = 0; $i < 7; $i++)
        <div class="skel-card" style="display:flex; flex-direction:column; padding: 0.65rem;">
          <div class="skel-bone" style="width: 100%; aspect-ratio: 1/1; border-radius: 10px; margin-bottom: 0.65rem;"></div>
          <div class="skel-bone" style="width: 85%; height: 13px; margin-bottom: 0.35rem;"></div>
          <div class="skel-bone" style="width: 50%; height: 10px; margin-bottom: 0.75rem;"></div>
          <div
            style="display:flex; justify-content:space-between; align-items:center; margin-top:auto; padding-top:0.4rem; border-top:1px solid #f1f5f9;">
            <div class="skel-bone" style="width: 38px; height: 20px; border-radius: 4px;"></div>
            <div style="display:flex; gap: 4px;">
              <div class="skel-bone" style="width: 24px; height: 24px; border-radius: 6px;"></div>
              <div class="skel-bone" style="width: 24px; height: 24px; border-radius: 6px;"></div>
            </div>
          </div>
        </div>
      @endfor
    </div>
  </div>

  {{-- REAL PRODUCTS CONTENT CONTAINER --}}
  <div id="products-real-content" style="opacity: 0; transition: opacity 0.25s ease;">

    {{-- 1. SEARCH INPUT BAR + TAB FILTER (Sticky on Mobile) --}}
    <div class="prod-sticky-bar" id="prodStickyBar">
      <style>
        @media (max-width: 1024px) {
          .prod-sticky-bar {
            position: -webkit-sticky !important;
            position: sticky !important;
            top: 0;
            z-index: 50;
            background: #f4f6f8;
            margin-left: -0.9rem;
            margin-right: -0.9rem;
            padding: 0.25rem 0.9rem 0.5rem;
            box-sizing: border-box;
            transition: padding-top 0.15s ease, box-shadow 0.2s ease, border-color 0.2s ease;
          }

          .prod-sticky-bar.is-stuck {
            padding-top: max(0.5rem, calc(0.25rem + env(safe-area-inset-top, 0px)));
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06);
            border-bottom: 1px solid #e2e8f0;
          }
        }
      </style>
      <script>
        (function () {
          if (window.innerWidth > 1024) return;
          var bar = document.getElementById('prodStickyBar');
          if (!bar) return;
          window.addEventListener('scroll', function () {
            if (window.scrollY > 30) {
              bar.classList.add('is-stuck');
            } else {
              bar.classList.remove('is-stuck');
            }
          }, { passive: true });
        })();
      </script>

      {{-- 1. SEARCH INPUT BAR (SUPER APP MODERN MINIMALIST) --}}
      <div class="prod-search-bar-wrap" style="margin-bottom: 0.75rem;">
        <form action="{{ route('creator.products.index') }}" method="GET"
          style="display:flex; align-items:center; position:relative; width:100%;">
          @if(request('status')) <input type="hidden" name="status" value="{{ request('status') }}"> @endif
          @if(request('type')) <input type="hidden" name="type" value="{{ request('type') }}"> @endif
          @if(request('from')) <input type="hidden" name="from" value="{{ request('from') }}"> @endif
          <div
            style="position:absolute; left:14px; display:flex; align-items:center; pointer-events:none; color:#94a3b8;">
            <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
              <circle cx="11" cy="11" r="8" />
              <line x1="21" y1="21" x2="16.65" y2="16.65" />
            </svg>
          </div>
          <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk Anda..."
            style="width:100%; height:42px; padding:0 38px 0 40px; border-radius:12px; background:#ffffff; border:1px solid #e2e8f0; font-size:0.82rem; font-family:'Montserrat',sans-serif; color:#0f172a; outline:none; transition:all 0.2s ease; box-shadow:0 1px 3px rgba(0,0,0,0.02); box-sizing:border-box;"
            onfocus="this.style.borderColor='#1eb349'; this.style.boxShadow='0 0 0 3px rgba(30,179,73,0.1)';"
            onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='0 1px 3px rgba(0,0,0,0.02)';">
          @if(request('search'))
            <a href="{{ route('creator.products.index', array_merge(request()->except('search', 'page'))) }}"
              style="position:absolute; right:12px; width:22px; height:22px; border-radius:50%; background:#f1f5f9; color:#64748b; display:flex; align-items:center; justify-content:center; text-decoration:none; font-size:0.75rem;"
              title="Hapus pencarian">✕</a>
          @endif
        </form>
      </div>

      {{-- 2. STATUS FILTER TAB & FILTER ICON TIPE (1 BARIS SETELAH DIARSIPKAN) --}}
      @php
        $typesMap = [
          'makanan' => ['name' => 'Makanan / Resto', 'svg' => '<path d="M18 8h1a4 4 0 0 1 0 8h-1"></path><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"></path><line x1="6" y1="1" x2="6" y2="4"></line><line x1="10" y1="1" x2="10" y2="4"></line><line x1="14" y1="1" x2="14" y2="4"></line>'],
          'external_link' => ['name' => 'Digital & Akses', 'svg' => '<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>'],
          'physical' => ['name' => 'Barang Fisik', 'svg' => '<path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line>'],
          'service' => ['name' => 'Jasa Layanan', 'svg' => '<rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>'],
          'ticket' => ['name' => 'Tiket Event', 'svg' => '<path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v2z"></path><line x1="13" y1="5" x2="13" y2="19" stroke-dasharray="2 2"></line>'],
        ];
        $activeType = request('type');
        $activeTypeItem = $typesMap[$activeType] ?? null;
      @endphp

      <div
        style="display:flex; align-items:center; justify-content:space-between; gap:0.5rem; margin-bottom:1.15rem; position:relative;">
        {{-- Kiri: Tabs Status (Semua, Aktif, Diarsipkan) --}}
        <div
          style="display:inline-flex; align-items:center; gap:3px; background:#f1f5f9; padding:3px; border-radius:999px; border:1px solid #e2e8f0; overflow-x:auto; scrollbar-width:none;">
          <a href="{{ route('creator.products.index', array_merge(request()->except('status', 'page'))) }}"
            class="status-tab-btn {{ !request('status') ? 'active' : '' }}">
            Semua <span class="tab-badge">{{ $totalCount ?? $products->total() }}</span>
          </a>
          <a href="{{ route('creator.products.index', array_merge(request()->except('page'), ['status' => 'active'])) }}"
            class="status-tab-btn {{ request('status') === 'active' ? 'active' : '' }}">
            Aktif <span class="tab-badge">{{ $activeCount ?? 0 }}</span>
          </a>
          <a href="{{ route('creator.products.index', array_merge(request()->except('page'), ['status' => 'archived'])) }}"
            class="status-tab-btn {{ request('status') === 'archived' ? 'active' : '' }}">
            Diarsipkan <span class="tab-badge">{{ $archivedCount ?? 0 }}</span>
          </a>
        </div>

        {{-- Pojok Kanan Setelah Diarsipkan: 1 Button Icon Filter Tipe --}}
        <div style="position:relative; flex-shrink:0;">
          <button type="button" id="btnTypeFilterDropdown" onclick="toggleTypeFilterDropdown(event)"
            style="width:36px; height:36px; border-radius:10px; display:inline-flex; align-items:center; justify-content:center; cursor:pointer; transition:all 0.15s ease; border:1.5px solid {{ $activeType ? '#0f172a' : '#e2e8f0' }}; background:{{ $activeType ? '#0f172a' : '#ffffff' }}; color:{{ $activeType ? '#ffffff' : '#475569' }}; position:relative; box-shadow:0 1px 3px rgba(0,0,0,0.02);"
            title="{{ $activeTypeItem ? 'Filter Tipe: ' . $activeTypeItem['name'] : 'Filter Tipe Produk' }}">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
              <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
            </svg>
            @if($activeType)
              <span
                style="position:absolute; top:-3px; right:-3px; width:9px; height:9px; border-radius:50%; background:#10b981; border:2px solid #ffffff;"></span>
            @endif
          </button>

          {{-- Dropdown Menu Pilihan Tipe --}}
          <div id="typeFilterDropdownMenu"
            style="display:none; position:absolute; top:calc(100% + 6px); right:0; min-width:210px; background:#ffffff; border:1.5px solid #e2e8f0; border-radius:14px; box-shadow:0 14px 35px rgba(15,23,42,0.12); z-index:9999; padding:0.45rem;">
            <div
              style="display:flex; align-items:center; justify-content:space-between; padding:0.4rem 0.65rem 0.35rem; border-bottom:1px solid #f1f5f9; margin-bottom:0.35rem;">
              <span
                style="font-size:0.7rem; font-weight:700; color:#94a3b8; text-transform:uppercase; letter-spacing:0.04em;">Filter
                Tipe</span>
              @if($activeType)
                <a href="{{ route('creator.products.index', array_merge(request()->except('type', 'page'))) }}"
                  style="font-size:0.7rem; color:#ef4444; text-decoration:none; font-weight:600;">Reset</a>
              @endif
            </div>
            <a href="{{ route('creator.products.index', array_merge(request()->except('type', 'page'))) }}"
              style="display:flex; align-items:center; justify-content:space-between; gap:0.5rem; padding:0.5rem 0.65rem; border-radius:8px; text-decoration:none; font-size:0.78rem; font-weight:{{ !$activeType ? '700' : '500' }}; color:{{ !$activeType ? '#0f172a' : '#475569' }}; background:{{ !$activeType ? '#f1f5f9' : 'transparent' }}; transition:background 0.15s;"
              onmouseover="if(this.style.background!=='rgb(241, 245, 249)') this.style.background='#f8fafc'"
              onmouseout="if('{{ !$activeType }}'!=='1') this.style.background='transparent'">
              <span>Semua Tipe</span>
              @if(!$activeType)
                <svg width="14" height="14" fill="none" stroke="#16a34a" stroke-width="2.5" viewBox="0 0 24 24">
                  <polyline points="20 6 9 17 4 12" />
                </svg>
              @endif
            </a>

            @foreach($typesMap as $tKey => $tData)
              <a href="{{ route('creator.products.index', array_merge(request()->except('page'), ['type' => $tKey])) }}"
                style="display:flex; align-items:center; justify-content:space-between; gap:0.5rem; padding:0.5rem 0.65rem; border-radius:8px; text-decoration:none; font-size:0.78rem; font-weight:{{ $activeType === $tKey ? '700' : '500' }}; color:{{ $activeType === $tKey ? '#0f172a' : '#475569' }}; background:{{ $activeType === $tKey ? '#f1f5f9' : 'transparent' }}; transition:background 0.15s;"
                onmouseover="if(this.style.background!=='rgb(241, 245, 249)') this.style.background='#f8fafc'"
                onmouseout="if('{{ $activeType === $tKey }}'!=='1') this.style.background='transparent'">
                <div style="display:flex; align-items:center; gap:0.55rem;">
                  <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    {!! $tData['svg'] !!}
                  </svg>
                  <span>{{ $tData['name'] }}</span>
                </div>
                @if($activeType === $tKey)
                  <svg width="14" height="14" fill="none" stroke="#16a34a" stroke-width="2.5" viewBox="0 0 24 24">
                    <polyline points="20 6 9 17 4 12" />
                  </svg>
                @endif
              </a>
            @endforeach
          </div>
        </div>
      </div>

    </div>{{-- /.prod-sticky-bar --}}

    @if(request('status') === 'archived')
      <div
        style="font-size:0.75rem; color:#64748b; display:flex; align-items:center; gap:0.35rem; background:#f8fafc; padding:0.35rem 0.75rem; border-radius:8px; border:1px solid #e2e8f0; margin-top:-0.5rem; margin-bottom:1rem;">
        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <circle cx="12" cy="12" r="10" />
          <line x1="12" y1="8" x2="12" y2="12" />
          <line x1="12" y1="16" x2="12.01" y2="16" />
        </svg>
        Produk yang diarsipkan tidak tampil di storefront pembeli.
      </div>
    @endif

    {{-- TABLE CARD (LIST VIEW) --}}
    <div id="view-list" class="view-container"
      style="background:#fff;border-radius:24px;box-shadow:0 2px 20px rgba(0,0,0,0.04);overflow-x:auto;display:block;">
      <table style="width:100%;border-collapse:collapse;min-width:1000px;">
        <thead>
          <tr style="background:#F8FAFC;">
            <th
              style="padding:1rem 0.5rem 1rem 1.25rem; width: 44px; text-align:center; border-bottom:1px solid #F1F5F9;">
              <input type="checkbox" id="selectAllList" class="prod-chk-custom" title="Pilih Semua di Halaman Ini"
                onchange="toggleSelectAll(this.checked)">
            </th>
            <th
              style="padding:1rem 1.25rem 1rem 0.5rem;text-align:left;font-size:.75rem;font-weight: 500;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;border-bottom:1px solid #F1F5F9;">
              No</th>
            <th
              style="padding:1rem 1.5rem;text-align:left;font-size:.75rem;font-weight: 500;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;border-bottom:1px solid #F1F5F9;">
              Gambar</th>
            <th
              style="padding:1rem 1.5rem;text-align:left;font-size:.75rem;font-weight: 500;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;border-bottom:1px solid #F1F5F9;">
              Nama Layanan</th>
            <th
              style="padding:1rem 1.5rem;text-align:center;font-size:.75rem;font-weight: 500;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;border-bottom:1px solid #F1F5F9;">
              Stok</th>
            <th
              style="padding:1rem 1.5rem;text-align:center;font-size:.75rem;font-weight: 500;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;border-bottom:1px solid #F1F5F9;">
              Urutan</th>
            <th
              style="padding:1rem 1.5rem;text-align:center;font-size:.75rem;font-weight: 500;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;border-bottom:1px solid #F1F5F9;">
              Status</th>
            <th
              style="padding:1rem 1.5rem;text-align:center;font-size:.75rem;font-weight: 500;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;border-bottom:1px solid #F1F5F9;">
              Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($products as $s)
            <tr id="prod-row-{{ $s->id }}" style="border-bottom:1px solid #F8FAFC;transition:background .15s;"
              onmouseover="if(!this.classList.contains('tr-selected')) this.style.background='#FAFBFF'"
              onmouseout="if(!this.classList.contains('tr-selected')) this.style.background='transparent'">
              <td style="padding:1.25rem 0.5rem 1.25rem 1.25rem; width: 44px; text-align: center;">
                <input type="checkbox" class="prod-chk-custom prod-item-chk" value="{{ $s->id }}"
                  data-product-id="{{ $s->id }}" data-is-active="{{ $s->is_active ? '1' : '0' }}"
                  onchange="handleProductCheck(this)">
              </td>
              <td style="padding:1.25rem 1.25rem 1.25rem 0.5rem;">
                <span
                  style="font-size:.8rem;font-weight: 500;color:#CBD5E1;">{{ str_pad($s->order, 2, '0', STR_PAD_LEFT) }}</span>
              </td>
              <td style="padding:1.25rem 1.5rem;">
                <img src="{{ $s->image_url }}" alt="{{ $s->name }}"
                  style="width:60px;height:44px;object-fit:{{ $s->image ? 'cover' : 'contain' }};border-radius:10px;border:1px solid #E4E7F0;background:#ffffff;padding:{{ $s->image ? '0' : '4px' }};"
                  onerror="this.onerror=null;this.src='{{ \App\Models\Product::getPlaceholderUrl() }}';this.style.objectFit='contain';this.style.padding='4px';">
              </td>
              <td style="padding:1.25rem 1.5rem;">
                <div style="font-size:.9rem;font-weight: 500;color:#1E293B;">{{ $s->name }}</div>
                @if($s->short_desc)
                  <div
                    style="font-size:.75rem;color:#94A3B8;margin-top:.2rem;max-width:280px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                    {{ $s->short_desc }}
                  </div>
                @endif
                @if($s->is_whitelabel)
                  <div style="margin-top:.35rem;">
                    @if($s->whitelabel_approval_status === 'pending')
                      <span
                        style="font-size:.68rem;font-weight: 500;background:#FEF3C7;color:#D97706;padding:.15rem .55rem;border-radius:10px;display:inline-flex;align-items:center;gap:.3rem;">
                        <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                          <circle cx="12" cy="12" r="10" />
                          <polyline points="12 6 12 12 16 14" />
                        </svg>
                        WL Approval Pending
                      </span>
                    @elseif($s->whitelabel_approval_status === 'approved')
                      <span
                        style="font-size:.68rem;font-weight: 500;background:#DCFCE7;color:#16A34A;padding:.15rem .55rem;border-radius:10px;display:inline-flex;align-items:center;gap:.3rem;">
                        <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                          <polyline points="20 6 9 17 4 12" />
                        </svg>
                        WL Approved (Disetujui)
                      </span>
                    @elseif($s->whitelabel_approval_status === 'rejected')
                      <span
                        style="font-size:.68rem;font-weight: 500;background:#FEE2E2;color:#DC2626;padding:.15rem .55rem;border-radius:10px;display:inline-flex;align-items:center;gap:.3rem;"
                        title="{{ $s->whitelabel_rejection_reason }}">
                        <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                          <line x1="18" y1="6" x2="6" y2="18" />
                          <line x1="6" y1="6" x2="18" y2="18" />
                        </svg>
                        WL Ditolak
                      </span>
                    @endif
                  </div>
                @endif
              </td>
              <td style="padding:1.25rem 1.5rem;text-align:center;">
                <form action="{{ route('creator.products.stock', $s->id) }}" method="POST" style="margin:0;">
                  @csrf
                  @method('PATCH')
                  <input type="number" name="stock" value="{{ $s->stock }}" min="0" placeholder="∞"
                    onchange="this.form.submit()" title="Kosongkan untuk Unlimited (Stok tidak terbatas)"
                    class="prod-list-stock-input {{ !is_null($s->stock) && $s->stock <= 0 ? 'is-empty' : '' }}">
                </form>
              </td>
              <td style="padding:1.25rem 1.5rem;text-align:center;">
                <form action="{{ route('creator.products.order', $s->id) }}" method="POST" style="margin:0;">
                  @csrf
                  @method('PATCH')
                  <input type="number" name="order" value="{{ $s->order }}" min="0" onchange="this.form.submit()"
                    style="width:60px;padding:.375rem;border:1px solid #E2E8F0;border-radius:8px;text-align:center;font-family:'Montserrat',sans-serif;font-size:.875rem;font-weight: 500;color:#334155;outline:none;background:#F8FAFC;">
                </form>
              </td>
              <td style="padding:1.25rem 1.5rem;text-align:center;">
                <form action="{{ route('creator.products.toggle-status', $s->id) }}" method="POST"
                  class="form-toggle-status" style="margin:0; display:inline-block;" data-product-id="{{ $s->id }}">
                  @csrf
                  @method('PATCH')
                  <button type="submit" class="status-toggle-pill {{ $s->is_active ? 'active' : 'archived' }}"
                    title="{{ $s->is_active ? 'Status: Aktif. Klik untuk arsipkan produk ini' : 'Status: Diarsipkan. Klik untuk aktifkan produk ini kembali' }}">
                    <span class="status-indicator-dot"></span>
                    <span class="status-label-text">{{ $s->is_active ? 'Aktif' : 'Diarsipkan' }}</span>
                  </button>
                </form>
              </td>
              <td style="padding:1.25rem 1.5rem;text-align:center;">
                <div style="display:inline-flex;gap:.35rem;align-items:center;">
                  <a href="{{ route('creator.products.edit', array_merge(['product' => $s->id], request('from') ? ['from' => request('from')] : [])) }}"
                    title="Edit" class="prod-action-btn" style="width:32px;height:32px;">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                      <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7" />
                      <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
                    </svg>
                  </a>
                  <a href="{{ route('products.show', $s->slug) }}" target="_blank" title="Lihat"
                    class="prod-action-btn" style="width:32px;height:32px;">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                      <path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6" />
                      <polyline points="15 3 21 3 21 9" />
                      <line x1="10" y1="14" x2="21" y2="3" />
                    </svg>
                  </a>
                  <form method="POST" action="{{ route('creator.products.destroy', $s) }}" style="margin:0;">
                    @csrf @method('DELETE')
                    <button type="button" title="Hapus" onclick="openDeleteProductModal(this, '{{ addslashes($s->name) }}')"
                      class="prod-action-btn is-danger" style="width:32px;height:32px;">
                      <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <polyline points="3 6 5 6 21 6" />
                        <path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2" />
                      </svg>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @endforeach
          @if($products->count() === 0)
            <tr>
              <td colspan="8" style="padding:4rem;text-align:center;">
                <div
                  style="width:56px;height:56px;background:#F1F5F9;border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
                  <svg width="24" height="24" fill="none" stroke="#94A3B8" stroke-width="1.5" viewBox="0 0 24 24">
                    <path
                      d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z" />
                  </svg>
                </div>
                <div style="font-size:.9rem;font-weight: 500;color:#334155;">Belum ada produk</div>
                <div style="font-size:.8rem;color:#94A3B8;margin-top:.25rem;">Klik tombol "Tambah produk" untuk upload.
                </div>
              </td>
            </tr>
          @endif
        </tbody>
      </table>
    </div>

    {{-- GRID VIEW: Proporsional 5 per row desktop --}}
    <div id="view-grid" class="view-container" style="display:none; grid-template-columns: repeat(5, 1fr); gap: 0.9rem;">
      @foreach($products as $s)
        <div id="prod-card-{{ $s->id }}" class="grid-card-item"
          style="background:#fff;border-radius:14px;box-shadow:0 2px 10px rgba(0,0,0,0.06);overflow:hidden;border:1px solid #F1F5F9;display:flex;flex-direction:column;position:relative;transition:transform 0.2s,box-shadow 0.2s,border-color 0.2s;"
          onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 6px 20px rgba(0,0,0,0.1)'"
          onmouseout="this.style.transform='translateY(0)';if(!this.classList.contains('card-selected')) this.style.boxShadow='0 2px 10px rgba(0,0,0,0.06)'">

          {{-- Checkbox top-left --}}
          <div class="grid-chk-wrap" title="Pilih produk">
            <input type="checkbox" class="prod-chk-custom prod-item-chk" value="{{ $s->id }}" data-product-id="{{ $s->id }}"
              data-is-active="{{ $s->is_active ? '1' : '0' }}" onchange="handleProductCheck(this)">
          </div>

          <form action="{{ route('creator.products.toggle-status', $s->id) }}" method="POST" class="form-toggle-status"
            style="position:absolute;top:6px;right:6px;z-index:10;margin:0;" data-product-id="{{ $s->id }}">
            @csrf
            @method('PATCH')
            <button type="submit" class="grid-status-btn {{ $s->is_active ? 'active' : 'archived' }}"
              title="{{ $s->is_active ? 'Aktif. Klik untuk arsipkan' : 'Diarsipkan. Klik untuk aktifkan' }}">
              {{ $s->is_active ? 'Aktif' : 'Diarsipkan' }}
            </button>
          </form>
          <div
            style="position:relative;width:100%;aspect-ratio:1/1;overflow:hidden;border-bottom:1px solid #F1F5F9;background:#ffffff;display:flex;align-items:center;justify-content:center;">
            <img src="{{ $s->image_url }}" alt="{{ $s->name }}"
              style="width:100%;height:100%;object-fit:{{ $s->image ? 'cover' : 'contain' }};padding:{{ $s->image ? '0' : '1.25rem' }};display:block;"
              onerror="this.onerror=null;this.src='{{ \App\Models\Product::getPlaceholderUrl() }}';this.style.objectFit='contain';this.style.padding='1.25rem';">
          </div>
          <div style="padding:0.65rem;flex:1;display:flex;flex-direction:column;">
            <div
              style="font-size:0.75rem;font-weight:600;color:#1E293B;margin-bottom:.45rem;line-height:1.35;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
              {{ $s->name }}
            </div>

            <div class="prod-card-footer">
              <form action="{{ route('creator.products.stock', $s->id) }}" method="POST" style="margin:0;flex:1;min-width:0;">
                @csrf @method('PATCH')
                <label class="prod-stock-pill" title="Ubah stok cepat (kosongkan untuk Unlimited)">
                  <span class="prod-stock-label">Stok</span>
                  <input type="number" name="stock" value="{{ $s->stock }}" min="0" placeholder="∞"
                    onchange="this.form.submit()"
                    class="prod-stock-input {{ is_null($s->stock) ? 'is-unlimited' : ($s->stock <= 0 ? 'is-empty' : '') }}">
                </label>
              </form>
              <div class="prod-card-actions">
                <a href="{{ route('creator.products.edit', array_merge(['product' => $s->id], request('from') ? ['from' => request('from')] : [])) }}"
                  title="Edit" class="prod-action-btn" aria-label="Edit produk">
                  <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7" />
                    <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
                  </svg>
                </a>
                <form method="POST" action="{{ route('creator.products.destroy', $s) }}" style="margin:0;">
                  @csrf @method('DELETE')
                  <button type="button" title="Hapus" onclick="openDeleteProductModal(this, '{{ addslashes($s->name) }}')"
                    class="prod-action-btn is-danger" aria-label="Hapus produk">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                      <polyline points="3 6 5 6 21 6" />
                      <path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2" />
                    </svg>
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
      @endforeach

      @if($products->count() === 0)
        <div
          style="grid-column: 1 / -1; padding:4rem;text-align:center;background:#fff;border-radius:24px;box-shadow:0 2px 20px rgba(0,0,0,0.04);">
          <div
            style="width:56px;height:56px;background:#F1F5F9;border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
            <svg width="24" height="24" fill="none" stroke="#94A3B8" stroke-width="1.5" viewBox="0 0 24 24">
              <path
                d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z" />
            </svg>
          </div>
          <div style="font-size:.9rem;font-weight: 500;color:#334155;">Belum ada produk</div>
          <div style="font-size:.8rem;color:#94A3B8;margin-top:.25rem;">Klik tombol "Tambah" untuk mulai.</div>
        </div>
      @endif
    </div>

    {{-- PAGINATION LINKS --}}
    @if(method_exists($products, 'hasPages') && $products->hasPages())
      <div style="margin-top:1.5rem; display:flex; justify-content:center;">
        {{ $products->links() }}
      </div>
    @endif

    {{-- FLOATING BULK ACTIONS DOCK BAR --}}
    <div id="bulkDockBar" class="bulk-dock-bar">
      <div class="bulk-count-pill">
        <span id="bulkCountBadge" class="bulk-count-badge">0</span>
        <span id="bulkCountText">Produk Dipilih</span>
      </div>
      <div class="bulk-actions-group">
        <button type="button" onclick="confirmBulkAction('archive')" class="bulk-act-btn bulk-btn-archive"
          title="Arsipkan semua produk yang dipilih">
          <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path d="M21 8v13H3V8M1 3h22v5H1zM10 12h4" />
          </svg>
          <span>Arsipkan</span>
        </button>
        <button type="button" onclick="confirmBulkAction('activate')" class="bulk-act-btn bulk-btn-activate"
          title="Aktifkan semua produk yang dipilih">
          <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path d="M20 6L9 17l-5-5" />
          </svg>
          <span>Aktifkan</span>
        </button>
        <button type="button" onclick="confirmBulkAction('delete')" class="bulk-act-btn bulk-btn-delete"
          title="Hapus permanen produk yang dipilih">
          <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <polyline points="3 6 5 6 21 6" />
            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
          </svg>
          <span>Hapus</span>
        </button>
        <button type="button" onclick="deselectAllProducts()" class="bulk-btn-close" title="Batalkan pilihan">
          <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <line x1="18" y1="6" x2="6" y2="18" />
            <line x1="6" y1="6" x2="18" y2="18" />
          </svg>
        </button>
      </div>
    </div>

  </div> {{-- Close #products-real-content --}}

  {{-- Interactive Delete Confirmation Modal --}}
  <div id="deleteConfirmOverlay" class="del-confirm-overlay" onclick="if(event.target===this) closeDeleteModal()"
    style="display:none !important;">
    <div class="del-confirm-card" role="dialog" aria-modal="true">
      <div class="del-confirm-icon-wrap">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
          stroke-linecap="round" stroke-linejoin="round">
          <polyline points="3 6 5 6 21 6" />
          <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
          <line x1="10" y1="11" x2="10" y2="17" />
          <line x1="14" y1="11" x2="14" y2="17" />
        </svg>
      </div>
      <h3 id="delModalTitle" class="del-confirm-title">Hapus Produk?</h3>
      <p id="delModalDesc" class="del-confirm-desc">Apakah Anda yakin ingin menghapus produk ini? Tindakan ini tidak dapat
        dibatalkan.</p>
      <div class="del-confirm-actions">
        <button type="button" onclick="closeDeleteModal()" class="del-btn-cancel">Batal</button>
        <button type="button" id="delConfirmBtn" onclick="executeDeleteConfirmed()" class="del-btn-confirm">Ya,
          Hapus</button>
      </div>
    </div>
  </div>

  <script>
    function toggleTypeFilterDropdown(e) {
      if (e) e.stopPropagation();
      const menu = document.getElementById('typeFilterDropdownMenu');
      if (!menu) return;
      const isShow = menu.style.display === 'block';
      menu.style.display = isShow ? 'none' : 'block';
      if (!isShow) {
        setTimeout(() => {
          document.addEventListener('click', function closeTypeFilter(ev) {
            if (!menu.contains(ev.target) && ev.target.id !== 'btnTypeFilterDropdown' && !ev.target.closest('#btnTypeFilterDropdown')) {
              menu.style.display = 'none';
              document.removeEventListener('click', closeTypeFilter);
            }
          });
        }, 20);
      }
    }
    window.toggleTypeFilterDropdown = toggleTypeFilterDropdown;

    function switchView(type, isUserAction = false) {
      if (isUserAction) {
        localStorage.setItem('admin_services_view_user_toggled', 'true');
      }
      localStorage.setItem('admin_services_view', type);
      const vList = document.getElementById('view-list');
      const vGrid = document.getElementById('view-grid');
      if (vList) vList.style.display = type === 'list' ? 'block' : 'none';
      if (vGrid) vGrid.style.display = type === 'grid' ? 'grid' : 'none';

      const bList = document.getElementById('btn-view-list');
      const bGrid = document.getElementById('btn-view-grid');
      if (bList) {
        bList.style.background = type === 'list' ? 'linear-gradient(135deg,#1eb349,#a5cf37)' : 'transparent';
        bList.style.color = type === 'list' ? '#fff' : '#94A3B8';
      }
      if (bGrid) {
        bGrid.style.background = type === 'grid' ? 'linear-gradient(135deg,#1eb349,#a5cf37)' : 'transparent';
        bGrid.style.color = type === 'grid' ? '#fff' : '#94A3B8';
      }
    }

    // Initialize view (default to grid on mobile)
    const isMobile = window.innerWidth <= 768;
    const userToggled = localStorage.getItem('admin_services_view_user_toggled');
    let savedView = localStorage.getItem('admin_services_view');

    if (isMobile && !userToggled) {
      savedView = 'grid';
    } else if (!savedView) {
      savedView = isMobile ? 'grid' : 'list';
    }

    switchView(savedView);
  </script>

  @include('partials.scan_menu_modal')

  {{-- ===== SMART IMPORT MODAL ===== --}}
  <div class="si-overlay" id="smartImportOverlay" onclick="closeSmartImport(event)" style="display:none !important;">
    <div class="si-modal" onclick="event.stopPropagation()">

      {{-- Header --}}
      <div class="si-header">
        <div class="si-title-wrap">
          <div class="si-icon-badge">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
              <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
              <polyline points="17 8 12 3 7 8" />
              <line x1="12" y1="3" x2="12" y2="15" />
            </svg>
          </div>
          <div>
            <h3 class="si-title">Smart Import Produk</h3>
            <p class="si-subtitle">Ekstrak & impor daftar produk otomatis ke katalog Buyle</p>
          </div>
        </div>
        <button class="si-close" onclick="closeSmartImport()" title="Tutup Modal">&#x2715;</button>
      </div>

      {{-- Tabs Nav --}}
      <div class="si-tabs-nav">
        <button class="si-tab active" onclick="switchSiTab('menu-ai', this)">
          <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2zm0 18a8 8 0 1 1 8-8 8 8 0 0 1-8 8z" />
            <circle cx="12" cy="12" r="3" />
          </svg>
          Scan AI
        </button>
        <button class="si-tab" onclick="switchSiTab('tiktokshop', this)">
          <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
            <path
              d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.28 6.28 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.33-6.34V8.69a8.18 8.18 0 0 0 4.78 1.52V6.75a4.85 4.85 0 0 1-1.01-.06z" />
          </svg>
          TikTok Shop
        </button>
        <button class="si-tab" onclick="switchSiTab('marketplace', this)">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="#1eb349" style="vertical-align:middle; margin-right:2px;">
            <path
              d="M19 6h-2c0-2.76-2.24-5-5-5S7 3.24 7 6H5c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm-7-3c1.66 0 3 1.34 3 3H9c0-1.66 1.34-3 3-3zm7 17H5V8h14v12z" />
          </svg>
          Tokopedia / Shopee
        </button>
        <button class="si-tab" onclick="switchSiTab('lynk', this)">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="#0284c7" style="vertical-align:middle; margin-right:4px;">
            <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71" />
            <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71" />
          </svg>
          Lynk.id
        </button>
      </div>

      {{-- TAB 1: SCAN AI --}}
      <div class="si-tab-pane active" id="si-menu-ai">
        <p
          style="font-size:0.8rem; color:#64748b; margin-top:0; margin-bottom:1.25rem; line-height:1.6; font-family:'Montserrat',sans-serif;">
          Upload foto menu / daftar produk. AI akan scan dan mengekstrak daftar produk secara otomatis untuk diimpor ke
          katalog.
        </p>

        <div id="siPhotoInput">
          <div class="si-upload-area" id="siUploadArea"
            style="min-height:160px; display:flex; align-items:center; justify-content:center; padding:1.25rem;">

            {{-- Placeholder when empty --}}
            <div id="siPhotoPlaceholder" onclick="document.getElementById('siMenuPhotoFile').click()"
              style="cursor:pointer; text-align:center; width:100%;">
              <div
                style="width:48px; height:48px; background:rgba(30,179,73,0.1); color:#1eb349; border-radius:14px; display:flex; align-items:center; justify-content:center; margin:0 auto 0.75rem;">
                <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path
                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
              </div>
              <p
                style="font-size:0.875rem; font-weight: 500; color:#0f172a; margin:0 0 0.25rem; font-family:'Montserrat',sans-serif;">
                Klik untuk upload foto menu</p>
              <p style="font-size:0.75rem; color:#94a3b8; margin:0; font-family:'Montserrat',sans-serif;">JPG, PNG, WEBP —
                Max 10MB</p>
            </div>

            {{-- Clean preview when image selected (replaces placeholder completely) --}}
            <div id="siPhotoPreviewWrap" style="display:none; text-align:center; width:100%;">
              <img id="siPhotoPreviewImg" src=""
                style="max-height:180px; border-radius:12px; max-width:100%; object-fit:contain; border:1px solid #e2e8f0; box-shadow:0 4px 12px rgba(0,0,0,0.08); display:block; margin:0 auto 0.75rem;">
              <div style="display:flex; justify-content:center; gap:0.5rem;">
                <button type="button" onclick="document.getElementById('siMenuPhotoFile').click()"
                  style="background:#f1f5f9; color:#334155; border:1px solid #cbd5e1; padding:0.4rem 0.9rem; border-radius:8px; font-size:0.75rem; font-weight:600; cursor:pointer; font-family:'Montserrat',sans-serif; display:inline-flex; align-items:center; gap:0.3rem;">
                  <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                    <polyline points="17 8 12 3 7 8" />
                    <line x1="12" y1="3" x2="12" y2="15" />
                  </svg>
                  Ganti Foto
                </button>
                <button type="button" onclick="clearSiMenuPhoto(event)"
                  style="background:#fef2f2; color:#ef4444; border:1px solid #fca5a5; padding:0.4rem 0.9rem; border-radius:8px; font-size:0.75rem; font-weight:600; cursor:pointer; font-family:'Montserrat',sans-serif; display:inline-flex; align-items:center; gap:0.3rem;">
                  <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <polyline points="3 6 5 6 21 6" />
                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                  </svg>
                  Hapus
                </button>
              </div>
            </div>

          </div>
          <input type="file" id="siMenuPhotoFile" accept="image/*" style="display:none;"
            onchange="previewSiMenuPhoto(event)">
        </div>

        <div style="margin-top:1rem;">
          <label class="si-label">Tipe Produk yang akan diimport</label>
          <select id="siMenuProductType" class="si-input">
            <option value="makanan">Makanan / Minuman / Kuliner</option>
            <option value="physical">Produk Fisik / Barang / UMKM</option>
            <option value="service">Jasa / Layanan</option>
            <option value="external_link">Produk Digital</option>
          </select>
        </div>

        <button class="si-btn" id="siMenuScanBtn" onclick="runSiMenuScan()">
          <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <circle cx="11" cy="11" r="8" />
            <path d="M21 21l-4.35-4.35" />
          </svg>
          Scan & Tampilkan Daftar Menu
        </button>

        <div class="si-progress" id="siMenuProgress">
          <p style="font-size:0.78rem; color:#0f172a; font-weight: 500; margin-bottom:0.5rem; font-family:'Montserrat',sans-serif;"
            id="siMenuProgressText">AI sedang menganalisis menu...</p>
          <div class="si-progress-bar">
            <div class="si-progress-fill" id="siMenuProgressFill"></div>
          </div>
        </div>
        <div class="si-result" id="siMenuResult"></div>
      </div>

      {{-- TAB 2: TIKTOK SHOP --}}
      <div class="si-tab-pane" id="si-tiktokshop">
        <p
          style="font-size:0.8rem; color:#64748b; margin-top:0; margin-bottom:1.25rem; line-height:1.6; font-family:'Montserrat',sans-serif;">
          Paste URL produk dari TikTok Shop. Sistem akan membaca data nama, harga, deskripsi, dan menyiapkan daftar impor.
        </p>

        <div
          style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:14px; padding:0.85rem 1rem; margin-bottom:1.25rem; font-size:0.78rem; color:#334155; display:flex; gap:0.6rem; align-items:flex-start; font-family:'Montserrat',sans-serif;">
          <svg width="18" height="18" fill="none" stroke="#1eb349" stroke-width="2" viewBox="0 0 24 24"
            style="flex-shrink:0;margin-top:1px;">
            <circle cx="12" cy="12" r="10" />
            <line x1="12" y1="8" x2="12" y2="12" />
            <line x1="12" y1="16" x2="12.01" y2="16" />
          </svg>
          <span>Gunakan URL produk milik Anda sendiri untuk impor otomatis data produk.</span>
        </div>

        <label class="si-label">URL Produk TikTok Shop</label>
        <input type="url" id="siTiktokUrl" class="si-input"
          placeholder="https://www.tiktok.com/t/xxx atau https://shop.tiktok.com/...">
        <span
          style="font-size:0.72rem; color:#94a3b8; margin-top:0.35rem; display:block; font-family:'Montserrat',sans-serif;">Contoh:
          https://www.tiktok.com/@tokoku/product/123456</span>

        <button class="si-btn" id="siTiktokBtn" onclick="runSiTiktokScrape()">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
            <path
              d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.28 6.28 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.33-6.34V8.69a8.18 8.18 0 0 0 4.78 1.52V6.75a4.85 4.85 0 0 1-1.01-.06z" />
          </svg>
          Import dari TikTok Shop
        </button>

        <div class="si-progress" id="siTiktokProgress">
          <p style="font-size:0.78rem; color:#0f172a; font-weight: 500; margin-bottom:0.5rem; font-family:'Montserrat',sans-serif;"
            id="siTiktokProgressText">Sedang mendeteksi produk TikTok Shop...</p>
          <div class="si-progress-bar">
            <div class="si-progress-fill" id="siTiktokProgressFill"></div>
          </div>
        </div>
        <div class="si-result" id="siTiktokResult"></div>
      </div>

      {{-- TAB 3: TOKOPEDIA / SHOPEE --}}
      <div class="si-tab-pane" id="si-marketplace">
        <p
          style="font-size:0.8rem; color:#64748b; margin-top:0; margin-bottom:1.25rem; line-height:1.6; font-family:'Montserrat',sans-serif;">
          Paste URL produk dari Tokopedia atau Shopee untuk import data produk Anda.
        </p>

        <div class="si-source-cards">
          <div class="si-source-card selected" id="srcTokopedia" onclick="selectMarketplace('tokopedia')">
            <div
              style="width:28px; height:28px; background:rgba(66,181,73,0.12); border-radius:8px; display:flex; align-items:center; justify-content:center; margin:0 auto 0.4rem;">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="#42b549">
                <path
                  d="M19 6h-2c0-2.76-2.24-5-5-5S7 3.24 7 6H5c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm-7-3c1.66 0 3 1.34 3 3H9c0-1.66 1.34-3 3-3zm7 17H5V8h14v12z" />
              </svg>
            </div>
            <span>Tokopedia</span>
          </div>
          <div class="si-source-card" id="srcShopee" onclick="selectMarketplace('shopee')">
            <div
              style="width:28px; height:28px; background:rgba(238,77,45,0.12); border-radius:8px; display:flex; align-items:center; justify-content:center; margin:0 auto 0.4rem;">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="#ee4d2d">
                <path
                  d="M19 6h-2c0-2.76-2.24-5-5-5S7 3.24 7 6H5c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm-7-3c1.66 0 3 1.34 3 3H9c0-1.66 1.34-3 3-3zm7 17H5V8h14v12z" />
              </svg>
            </div>
            <span>Shopee</span>
          </div>
        </div>

        <label class="si-label">URL Produk <span id="mpPlatformLabel">Tokopedia</span></label>
        <input type="url" id="siMarketUrl" class="si-input" placeholder="https://www.tokopedia.com/toko-anda/produk-abc">

        <div
          style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:14px; padding:0.85rem 1rem; margin-top:1rem; font-size:0.78rem; color:#334155; display:flex; gap:0.6rem; align-items:flex-start; font-family:'Montserrat',sans-serif;">
          <svg width="18" height="18" fill="none" stroke="#1eb349" stroke-width="2" viewBox="0 0 24 24"
            style="flex-shrink:0;margin-top:1px;">
            <circle cx="12" cy="12" r="10" />
            <line x1="12" y1="8" x2="12" y2="12" />
            <line x1="12" y1="16" x2="12.01" y2="16" />
          </svg>
          <span>Import hanya untuk produk milik Anda sendiri. Data diproses langsung ke daftar impor.</span>
        </div>

        <button class="si-btn" id="siMarketBtn" onclick="runSiMarketScrape()">
          <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
            <polyline points="17 8 12 3 7 8" />
            <line x1="12" y1="3" x2="12" y2="15" />
          </svg>
          Import dari Marketplace
        </button>

        <div class="si-progress" id="siMarketProgress">
          <p style="font-size:0.78rem; color:#0f172a; font-weight: 500; margin-bottom:0.5rem; font-family:'Montserrat',sans-serif;"
            id="siMarketProgressText">Sedang membaca data marketplace...</p>
          <div class="si-progress-bar">
            <div class="si-progress-fill" id="siMarketProgressFill"></div>
          </div>
        </div>
        <div class="si-result" id="siMarketResult"></div>
      </div>

      {{-- TAB 4: LYNK.ID --}}
      <div class="si-tab-pane" id="si-lynk">

        {{-- LYNK.ID DESKTOP VIEW-SOURCE FLOW --}}
        <div
          style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:0.85rem; margin-bottom:1.2rem; display:flex; gap:0.75rem; align-items:flex-start;">
          <svg width="20" height="20" fill="none" stroke="#0284c7" stroke-width="2" viewBox="0 0 24 24"
            style="flex-shrink:0; margin-top:2px;">
            <rect x="2" y="3" width="20" height="14" rx="2" ry="2" />
            <line x1="8" y1="21" x2="16" y2="21" />
            <line x1="12" y1="17" x2="12" y2="21" />
          </svg>
          <div style="font-size:0.78rem; color:#334155; line-height:1.45;">
            <strong style="color:#0f172a; display:block; margin-bottom:0.25rem;">Impor Produk Lynk.id via Desktop /
              PC</strong>
            1. Masukkan URL &#8594; Klik <strong>Salin Link Source</strong>.<br>
            2. Buka tab baru &#8594; Paste URL &#8594; Tekan <strong>Ctrl+A &amp; Ctrl+C</strong>.<br>
            3. Tempel seluruh HTML ke kolom di bawah &#8594; Klik <strong>Import</strong>.
          </div>
        </div>

        {{-- STEP 1: INPUT URL --}}
        <div style="margin-bottom:1rem;">
          <label class="si-label" style="margin-bottom:0.3rem;display:block;">URL Produk Lynk.id</label>
          <div style="display:flex; gap:0.5rem; align-items:center;">
            <input type="url" id="siLynkUrl" class="si-input" style="margin-bottom:0; flex:1;"
              placeholder="https://lynk.id/username/slug">
            <button type="button" id="btnCopyViewSource" onclick="copyViewSource()"
              style="background:#e0f2fe; color:#0284c7; border:1px solid #bae6fd; padding:0.65rem 1rem; border-radius:12px; font-weight: 500; font-size:0.78rem; white-space:nowrap; cursor:pointer; display:flex; align-items:center; gap:0.4rem; flex-shrink:0;">
              <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71" />
                <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71" />
              </svg>
              Salin Link Source
            </button>
          </div>
          <div id="lynkCopyToast"
            style="display:none; margin-top:0.5rem; background:#f0fdf4; border:1px solid #bbf7d0; border-radius:10px; padding:0.6rem 0.9rem; font-size:0.78rem; color:#166534; font-weight:600; align-items:center; gap:0.5rem;">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
              <path d="M20 6L9 17l-5-5" />
            </svg>
            <span>Link disalin! Buka tab baru <b>(Ctrl+T)</b>, paste <b>(Ctrl+V)</b>, lalu <b>Ctrl+A &rarr; Ctrl+C</b>
              semua HTML.</span>
          </div>
        </div>

        {{-- STEP 2: PASTE SOURCE HTML --}}
        <div style="margin-bottom:1rem;">
          <label class="si-label" style="margin-bottom:0.3rem;display:block;">Paste Source HTML Lynk.id</label>
          <textarea id="siLynkHtmlCode" class="si-input"
            style="height:120px; padding:0.75rem; font-family:monospace; font-size:0.74rem;"
            placeholder="Tempel seluruh HTML dari Ctrl+A Ctrl+C di sini..."></textarea>
        </div>

        <button class="si-btn" id="siLynkBtn" onclick="runSiLynkScrape()">
          <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71" />
            <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71" />
          </svg>
          Import dari Lynk.id
        </button>

        <div class="si-progress" id="siLynkProgress">
          <p style="font-size:0.78rem; color:#0f172a; font-weight: 500; margin-bottom:0.5rem; font-family:'Montserrat',sans-serif;"
            id="siLynkProgressText">Membaca data produk dari Lynk.id...</p>
          <div class="si-progress-bar">
            <div class="si-progress-fill" id="siLynkProgressFill"></div>
          </div>
        </div>
        <div class="si-result" id="siLynkResult"></div>
      </div>

      {{-- Footer Banner --}}
      <div class="si-footer-banner">
        <svg width="16" height="16" fill="none" stroke="#1eb349" stroke-width="2.5" viewBox="0 0 24 24">
          <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z" />
        </svg>
        <span>Smart Import membaca daftar produk otomatis & impor langsung ke katalog.</span>
      </div>

    </div>
  </div>
  {{-- FLOATING ACTION BUTTON (SPEED DIAL - MOBILE ONLY) --}}
  <div class="prod-speeddial-wrap" id="prodSpeedDial">
    {{-- Backdrop overlay --}}
    <div class="prod-speeddial-backdrop" onclick="toggleProdSpeedDial(false)"></div>

    {{-- Menu Items (Slide up from behind FAB) --}}
    <div class="prod-speeddial-menu">
      {{-- 1. Smart Import --}}
      <button type="button" onclick="toggleProdSpeedDial(false); openSmartImport();" class="prod-speeddial-item"
        style="--item-index: 2;" title="Smart Import Produk">
        <span class="prod-speeddial-label">Smart Import</span>
        <span class="prod-speeddial-icon prod-icon-import">
          <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
            <polyline points="17 8 12 3 7 8" />
            <line x1="12" y1="3" x2="12" y2="15" />
          </svg>
        </span>
      </button>

      {{-- 2. Kelompok Produk --}}
      <a href="{{ route('creator.groups.index') }}" class="prod-speeddial-item" style="--item-index: 1;"
        title="Kelompok Produk">
        <span class="prod-speeddial-label">Kelompok Produk</span>
        <span class="prod-speeddial-icon prod-icon-group">
          <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z" />
          </svg>
        </span>
      </a>

      {{-- 3. Tambah Produk --}}
      <a href="{{ route('creator.products.create', request('from') ? ['from' => request('from')] : []) }}"
        class="prod-speeddial-item" style="--item-index: 0;" title="Tambah Produk">
        <span class="prod-speeddial-label">Tambah Produk</span>
        <span class="prod-speeddial-icon prod-icon-add">
          <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <line x1="12" y1="5" x2="12" y2="19" />
            <line x1="5" y1="12" x2="19" y2="12" />
          </svg>
        </span>
      </a>
    </div>

    {{-- Main Trigger Button (+) --}}
    <button type="button" class="prod-speeddial-trigger" id="prodSpeedDialTrigger" onclick="toggleProdSpeedDial()"
      title="Menu Tambah & Kelola" aria-label="Menu Aksi">
      <svg class="prod-speeddial-plus-icon" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.6"
        viewBox="0 0 24 24">
        <line x1="12" y1="5" x2="12" y2="19"></line>
        <line x1="5" y1="12" x2="19" y2="12"></line>
      </svg>
    </button>
  </div>

@endsection

@section('scripts')
  <script>
    // Speed Dial FAB
    function toggleProdSpeedDial(forceState) {
      var dial = document.getElementById('prodSpeedDial');
      if (!dial) return;
      if (typeof forceState === 'boolean') {
        if (forceState) dial.classList.add('open');
        else dial.classList.remove('open');
      } else {
        dial.classList.toggle('open');
      }
    }

    // Smart Import Modal
    function openSmartImport() {
      const el = document.getElementById('smartImportOverlay');
      if (!el) return;
      el.style.setProperty('display', 'flex', 'important');
      requestAnimationFrame(() => el.classList.add('open'));
    }
    function closeSmartImport(e) {
      const el = document.getElementById('smartImportOverlay');
      if (!el) return;
      if (!e || e.target === el || (e.target && e.target.classList && e.target.classList.contains('si-close'))) {
        el.classList.remove('open');
        setTimeout(() => {
          if (!el.classList.contains('open')) {
            el.style.setProperty('display', 'none', 'important');
          }
        }, 250);
      }
    }
    function switchSiTab(tab, el) {
      document.querySelectorAll('.si-tab').forEach(t => t.classList.remove('active'));
      document.querySelectorAll('.si-tab-pane').forEach(p => p.classList.remove('active'));
      el.classList.add('active');
      document.getElementById('si-' + tab).classList.add('active');
    }

    function previewSiMenuPhoto(e) {
      const file = e.target.files[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = ev => {
        document.getElementById('siPhotoPreviewImg').src = ev.target.result;
        document.getElementById('siPhotoPlaceholder').style.display = 'none';
        document.getElementById('siPhotoPreviewWrap').style.display = 'block';
      };
      reader.readAsDataURL(file);
    }

    function clearSiMenuPhoto(e) {
      if (e) e.stopPropagation();
      document.getElementById('siMenuPhotoFile').value = '';
      document.getElementById('siPhotoPreviewImg').src = '';
      document.getElementById('siPhotoPreviewWrap').style.display = 'none';
      document.getElementById('siPhotoPlaceholder').style.display = 'block';
    }

    // Marketplace selector
    let selectedMarketplace = 'tokopedia';
    function selectMarketplace(mp) {
      selectedMarketplace = mp;
      document.getElementById('srcTokopedia').classList.toggle('selected', mp === 'tokopedia');
      document.getElementById('srcShopee').classList.toggle('selected', mp === 'shopee');
      document.getElementById('mpPlatformLabel').textContent = mp === 'tokopedia' ? 'Tokopedia' : 'Shopee';
      document.getElementById('siMarketUrl').placeholder = mp === 'tokopedia'
        ? 'https://www.tokopedia.com/toko-anda/produk-abc'
        : 'https://shopee.co.id/toko-anda/produk-abc';
    }

    // Open the Scan Menu Result Table Modal (AI SCAN ONLY)
    function showScannedResultModal(items, categoryOverride) {
      closeSmartImport();
      document.getElementById('scan-menu-modal').style.display = 'flex';
      document.getElementById('scan-step-upload').style.display = 'none';
      document.getElementById('scan-step-loading').style.display = 'none';

      detectedMenuItems = items.map(it => {
        if (categoryOverride) it.category = categoryOverride;
        return it;
      });

      renderScanItemsTable();
      document.getElementById('scan-step-result').style.display = 'block';
      document.getElementById('btn-import-scanned').style.display = 'inline-flex';
      restoreImportBtn();
    }

    // Redirect to create form and pre-fill via sessionStorage
    function redirectToCreateWithData(item, productType) {
      item.product_type = productType || item.product_type || 'physical';
      sessionStorage.setItem('smart_imported_item', JSON.stringify(item));
      window.location.href = '{{ route("creator.products.create") }}?smart_import=1' + ('{{ request("from") }}' === 'pos' ? '&from=pos' : '');
    }

    // SCAN AI — process uploaded photo directly
    function runSiMenuScan() {
      const btn = document.getElementById('siMenuScanBtn');
      const photoFile = document.getElementById('siMenuPhotoFile').files[0];

      if (!photoFile) { alert('Silakan upload foto menu terlebih dahulu.'); return; }

      btn.disabled = true;
      document.getElementById('siMenuProgress').style.display = 'block';
      const csrfToken = '{{ csrf_token() }}';

      const fd = new FormData();
      fd.append('menu_image', photoFile);
      fd.append('_token', csrfToken);

      fetch('{{ route("creator.products.scan-menu") }}', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrfToken },
        body: fd
      })
        .then(res => res.json())
        .then(res => {
          btn.disabled = false;
          document.getElementById('siMenuProgress').style.display = 'none';
          if (res.success && res.items && res.items.length > 0) {
            showScannedResultModal(res.items, 'Makanan'); // → popup modal
          } else {
            alert(res.message || 'Gagal membaca menu dari foto. Pastikan foto jelas dan terang.');
          }
        })
        .catch(err => {
          btn.disabled = false;
          document.getElementById('siMenuProgress').style.display = 'none';
          alert('Gagal scan foto: ' + err.message);
        });
    }

    // TIKTOK SHOP — langsung redirect ke form produk
    function runSiTiktokScrape() {
      const url = document.getElementById('siTiktokUrl').value;
      if (!url) { alert('Masukkan URL produk TikTok Shop.'); return; }
      const btn = document.getElementById('siTiktokBtn');
      btn.disabled = true;
      document.getElementById('siTiktokProgress').style.display = 'block';
      document.getElementById('siTiktokProgressText').textContent = 'Membaca data produk dari TikTok...';
      const csrfToken = '{{ csrf_token() }}';

      fetch('{{ route("creator.products.scan-url") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
        body: JSON.stringify({ url: url, source: 'tiktokshop' })
      })
        .then(res => res.json())
        .then(res => {
          btn.disabled = false;
          document.getElementById('siTiktokProgress').style.display = 'none';
          if (res.success && res.items && res.items.length > 0) {
            redirectToCreateWithData(res.items[0], 'physical'); // → form produk langsung
          } else {
            alert(res.message || 'Gagal membaca data produk TikTok Shop.');
          }
        })
        .catch(err => {
          btn.disabled = false;
          document.getElementById('siTiktokProgress').style.display = 'none';
          alert('Terjadi kesalahan: ' + err.message);
        });
    }

    // MARKETPLACE (Tokopedia / Shopee) — langsung redirect ke form produk
    function runSiMarketScrape() {
      const url = document.getElementById('siMarketUrl').value;
      if (!url) { alert('Masukkan URL produk dari marketplace.'); return; }
      const btn = document.getElementById('siMarketBtn');
      btn.disabled = true;
      document.getElementById('siMarketProgress').style.display = 'block';
      document.getElementById('siMarketProgressText').textContent = 'Membaca data dari ' + (selectedMarketplace === 'tokopedia' ? 'Tokopedia' : 'Shopee') + '...';
      const csrfToken = '{{ csrf_token() }}';

      fetch('{{ route("creator.products.scan-url") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
        body: JSON.stringify({ url: url, source: selectedMarketplace })
      })
        .then(res => res.json())
        .then(res => {
          btn.disabled = false;
          document.getElementById('siMarketProgress').style.display = 'none';
          if (res.success && res.items && res.items.length > 0) {
            redirectToCreateWithData(res.items[0], 'physical'); // → form produk langsung
          } else {
            alert(res.message || 'Gagal membaca data produk Marketplace.');
          }
        })
        .catch(err => {
          btn.disabled = false;
          document.getElementById('siMarketProgress').style.display = 'none';
          alert('Terjadi kesalahan: ' + err.message);
        });
    }

    function strToBase64(str) {
      try {
        return btoa(encodeURIComponent(str).replace(/%([0-9A-F]{2})/g, function (match, p1) {
          return String.fromCharCode('0x' + p1);
        }));
      } catch (e) {
        return '';
      }
    }

    // ── Lynk.id: Salin link view-source ke clipboard
    function copyViewSource() {
      const url = document.getElementById('siLynkUrl').value.trim();
      if (!url) {
        alert('Masukkan URL Lynk.id terlebih dahulu.');
        return;
      }
      const vsUrl = 'view-source:' + url;
      navigator.clipboard.writeText(vsUrl).then(() => {
        const toast = document.getElementById('lynkCopyToast');
        toast.style.display = 'flex';
        const btn = document.getElementById('btnCopyViewSource');
        btn.style.background = '#dcfce7';
        btn.style.color = '#166534';
        btn.style.borderColor = '#bbf7d0';
        btn.innerHTML = `<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M20 6L9 17l-5-5"/></svg> Tersalin!`;
        setTimeout(() => {
          toast.style.display = 'none';
          btn.style.background = '#e0f2fe';
          btn.style.color = '#0284c7';
          btn.style.borderColor = '#bae6fd';
          btn.innerHTML = `<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg> Salin Link Source`;
        }, 4000);
      }).catch(() => {
        // fallback: prompt copy manual
        prompt('Salin URL ini lalu buka di tab baru:', vsUrl);
      });
    }

    // LYNK.ID — langsung redirect ke form produk sebagai Produk Digital
    async function runSiLynkScrape() {
      const urlVal = document.getElementById('siLynkUrl').value.trim();
      const htmlVal = document.getElementById('siLynkHtmlCode').value.trim();

      if (!urlVal && !htmlVal) {
        alert('Masukkan URL Lynk.id atau paste Source HTML terlebih dahulu.');
        return;
      }

      const btn = document.getElementById('siLynkBtn');
      btn.disabled = true;
      document.getElementById('siLynkProgress').style.display = 'block';
      const csrfToken = '{{ csrf_token() }}';

      let htmlPayload = htmlVal || '';
      let targetUrl = urlVal || 'https://lynk.id/imported-product';

      if (!htmlPayload && urlVal) {
        const proxies = [
          'https://api.allorigins.win/raw?url=' + encodeURIComponent(urlVal),
          'https://api.codetabs.com/v1/proxy?quest=' + encodeURIComponent(urlVal)
        ];
        for (const pUrl of proxies) {
          try {
            const resp = await fetch(pUrl, { signal: AbortSignal.timeout(2000) });
            if (resp.ok) {
              const txt = await resp.text();
              if (txt && txt.length > 500) {
                htmlPayload = txt;
                break;
              }
            }
          } catch (e) {
            // try next proxy
          }
        }
      }

      const b64Payload = htmlPayload ? strToBase64(htmlPayload) : '';

      fetch('{{ route("creator.products.scan-lynk") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
        body: JSON.stringify({ url: targetUrl, html_b64: b64Payload, source: 'lynk' })
      })
        .then(async res => {
          const text = await res.text();
          let resJson;
          try {
            resJson = JSON.parse(text);
          } catch (e) {
            throw new Error('Gagal membaca data produk. Silakan coba lagi.');
          }
          return resJson;
        })
        .then(res => {
          btn.disabled = false;
          document.getElementById('siLynkProgress').style.display = 'none';
          if (res.success && res.items && res.items.length > 0) {
            redirectToCreateWithData(res.items[0], 'external_link');
          } else {
            alert(res.message || 'Gagal membaca data produk Lynk.id.');
          }
        })
        .catch(err => {
          btn.disabled = false;
          document.getElementById('siLynkProgress').style.display = 'none';
          alert(err.message);
        });
    }

    // Interactive Live Status Toggle (Aktif / Arsip)
    document.addEventListener('DOMContentLoaded', function () {
      document.querySelectorAll('.form-toggle-status').forEach(form => {
        form.addEventListener('submit', function (e) {
          e.preventDefault();
          const btn = form.querySelector('button');
          btn.style.opacity = '0.5';
          btn.disabled = true;

          fetch(form.action, {
            method: 'POST',
            headers: {
              'X-CSRF-TOKEN': '{{ csrf_token() }}',
              'Accept': 'application/json'
            },
            body: new FormData(form)
          })
            .then(res => res.json())
            .then(data => {
              btn.style.opacity = '1';
              btn.disabled = false;
              if (data.success) {
                const isActive = data.is_active;
                const pid = form.dataset.productId;
                document.querySelectorAll(`.form-toggle-status[data-product-id="${pid}"]`).forEach(f => {
                  const b = f.querySelector('button');
                  if (b.classList.contains('status-toggle-pill')) {
                    b.className = 'status-toggle-pill ' + (isActive ? 'active' : 'archived');
                    b.title = isActive ? 'Status: Aktif. Klik untuk arsipkan produk ini' : 'Status: Diarsipkan. Klik untuk aktifkan produk ini kembali';
                    const label = b.querySelector('.status-label-text');
                    if (label) label.textContent = isActive ? 'Aktif' : 'Diarsipkan';
                  } else if (b.classList.contains('grid-status-btn')) {
                    b.className = 'grid-status-btn ' + (isActive ? 'active' : 'archived');
                    b.title = isActive ? 'Aktif. Klik untuk arsipkan' : 'Diarsipkan. Klik untuk aktifkan';
                    b.textContent = isActive ? 'Aktif' : 'Diarsipkan';
                  }
                });

                document.querySelectorAll(`.prod-item-chk[value="${pid}"]`).forEach(c => {
                  c.dataset.isActive = isActive ? '1' : '0';
                });

                // Update tab badge counters secara realtime
                const tabActiveBadge = document.querySelector('a.status-tab-btn[href*="status=active"] .tab-badge');
                const tabArchivedBadge = document.querySelector('a.status-tab-btn[href*="status=archived"] .tab-badge');
                if (tabActiveBadge && tabArchivedBadge) {
                  let curActive = parseInt(tabActiveBadge.textContent) || 0;
                  let curArchived = parseInt(tabArchivedBadge.textContent) || 0;
                  if (isActive) {
                    tabActiveBadge.textContent = curActive + 1;
                    tabArchivedBadge.textContent = Math.max(0, curArchived - 1);
                  } else {
                    tabActiveBadge.textContent = Math.max(0, curActive - 1);
                    tabArchivedBadge.textContent = curArchived + 1;
                  }
                }

                // Jika sedang di filter tab spesifik, hapus baris yang statusnya berubah
                const currentUrlParams = new URLSearchParams(window.location.search);
                const currentStatusTab = currentUrlParams.get('status');
                if ((currentStatusTab === 'active' && !isActive) || (currentStatusTab === 'archived' && isActive)) {
                  const row = document.getElementById(`prod-row-${pid}`);
                  const card = document.getElementById(`prod-card-${pid}`);
                  if (row) {
                    row.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                    row.style.opacity = '0';
                    row.style.transform = 'scale(0.95)';
                    setTimeout(() => row.remove(), 300);
                  }
                  if (card) {
                    card.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                    card.style.opacity = '0';
                    card.style.transform = 'scale(0.95)';
                    setTimeout(() => card.remove(), 300);
                  }
                }
              } else {
                alert(data.message || 'Gagal memperbarui status produk.');
              }
            })
            .catch(() => {
              btn.style.opacity = '1';
              btn.disabled = false;
              form.submit();
            });
        });
      });
    });

    // Skeleton view alignment & hide transition
    (function () {
      const prefView = localStorage.getItem('admin_services_view') || (window.innerWidth <= 768 ? 'grid' : 'list');
      const sList = document.getElementById('skel-list-container');
      const sGrid = document.getElementById('skel-grid-container');
      if (sList && sGrid) {
        if (prefView === 'grid') {
          sList.style.display = 'none';
          sGrid.style.display = 'grid';
        } else {
          sList.style.display = 'block';
          sGrid.style.display = 'none';
        }
      }

      function revealProducts() {
        const skel = document.getElementById('products-skeleton');
        const real = document.getElementById('products-real-content');
        if (skel) skel.style.display = 'none';
        if (real) real.style.opacity = '1';
      }

      if (document.readyState === 'complete' || document.readyState === 'interactive') {
        setTimeout(revealProducts, 40);
      } else {
        document.addEventListener('DOMContentLoaded', () => setTimeout(revealProducts, 40));
        window.addEventListener('load', () => setTimeout(revealProducts, 40));
      }
    })();

    // Bulk Checkbox & Action Dock Logic
    const selectedProductIds = new Set();
    let _bulkActionType = null;

    function handleProductCheck(chk) {
      const pid = parseInt(chk.value);
      if (chk.checked) {
        selectedProductIds.add(pid);
      } else {
        selectedProductIds.delete(pid);
      }
      syncProductVisuals(pid, chk.checked);
      updateBulkDock();
    }

    function syncProductVisuals(pid, isChecked) {
      document.querySelectorAll(`.prod-item-chk[value="${pid}"]`).forEach(c => c.checked = isChecked);

      const row = document.getElementById(`prod-row-${pid}`);
      if (row) {
        if (isChecked) row.classList.add('tr-selected');
        else row.classList.remove('tr-selected');
      }

      const card = document.getElementById(`prod-card-${pid}`);
      if (card) {
        if (isChecked) card.classList.add('card-selected');
        else card.classList.remove('card-selected');
      }
    }

    function toggleSelectAll(isChecked) {
      document.querySelectorAll('.prod-item-chk').forEach(chk => {
        const pid = parseInt(chk.value);
        if (isChecked) {
          selectedProductIds.add(pid);
        } else {
          selectedProductIds.delete(pid);
        }
        chk.checked = isChecked;
        syncProductVisuals(pid, isChecked);
      });
      updateBulkDock();
    }

    function deselectAllProducts() {
      selectedProductIds.clear();
      document.querySelectorAll('.prod-item-chk').forEach(c => {
        c.checked = false;
        syncProductVisuals(parseInt(c.value), false);
      });
      const selectAllList = document.getElementById('selectAllList');
      if (selectAllList) selectAllList.checked = false;
      updateBulkDock();
    }

    function updateBulkDock() {
      const dock = document.getElementById('bulkDockBar');
      const badge = document.getElementById('bulkCountBadge');
      const count = selectedProductIds.size;
      if (badge) badge.textContent = count;

      if (count > 0) {
        if (dock) dock.classList.add('visible');
      } else {
        if (dock) dock.classList.remove('visible');
      }

      const allCheckboxes = document.querySelectorAll('#view-list .prod-item-chk');
      const selectAllList = document.getElementById('selectAllList');
      if (selectAllList && allCheckboxes.length > 0) {
        selectAllList.checked = Array.from(allCheckboxes).every(c => c.checked);
      }
    }

    function confirmBulkAction(action) {
      const count = selectedProductIds.size;
      if (count === 0) {
        alert('Pilih minimal satu produk terlebih dahulu.');
        return;
      }

      _bulkActionType = action;
      _activeDeleteForm = 'bulk';

      const modalTitle = document.getElementById('delModalTitle');
      const modalDesc = document.getElementById('delModalDesc');
      const confirmBtn = document.getElementById('delConfirmBtn');
      const iconWrap = document.querySelector('.del-confirm-icon-wrap');

      if (action === 'delete') {
        modalTitle.textContent = `Hapus ${count} Produk?`;
        modalDesc.innerHTML = `Apakah Anda yakin ingin menghapus <b>${count} produk</b> yang dipilih? Tindakan ini permanen dan tidak dapat dibatalkan.`;
        confirmBtn.textContent = `Ya, Hapus (${count})`;
        confirmBtn.style.background = 'linear-gradient(135deg, #ef4444, #dc2626)';
        confirmBtn.style.boxShadow = '0 4px 14px rgba(239, 68, 68, 0.35)';
        if (iconWrap) {
          iconWrap.style.background = '#fef2f2';
          iconWrap.style.borderColor = '#fecaca';
          iconWrap.style.color = '#ef4444';
        }
      } else if (action === 'archive') {
        modalTitle.textContent = `Arsipkan ${count} Produk?`;
        modalDesc.innerHTML = `Apakah Anda yakin ingin mengarsipkan <b>${count} produk</b> yang dipilih? Produk tidak akan muncul di marketplace dan storefront pembeli.`;
        confirmBtn.textContent = `Ya, Arsipkan (${count})`;
        confirmBtn.style.background = 'linear-gradient(135deg, #f59e0b, #d97706)';
        confirmBtn.style.boxShadow = '0 4px 14px rgba(245, 158, 11, 0.35)';
        if (iconWrap) {
          iconWrap.style.background = '#fffbeb';
          iconWrap.style.borderColor = '#fde68a';
          iconWrap.style.color = '#f59e0b';
        }
      } else if (action === 'activate') {
        modalTitle.textContent = `Aktifkan ${count} Produk?`;
        modalDesc.innerHTML = `Apakah Anda yakin ingin mengaktifkan kembali <b>${count} produk</b> yang dipilih? Produk akan dapat dibeli kembali.`;
        confirmBtn.textContent = `Ya, Aktifkan (${count})`;
        confirmBtn.style.background = 'linear-gradient(135deg, #1eb349, #15803d)';
        confirmBtn.style.boxShadow = '0 4px 14px rgba(30, 179, 73, 0.35)';
        if (iconWrap) {
          iconWrap.style.background = '#f0fdf4';
          iconWrap.style.borderColor = '#bbf7d0';
          iconWrap.style.color = '#1eb349';
        }
      }

      confirmBtn.disabled = false;
      const delOverlay = document.getElementById('deleteConfirmOverlay');
      if (delOverlay) {
        delOverlay.style.setProperty('display', 'flex', 'important');
        requestAnimationFrame(() => delOverlay.classList.add('open'));
      }
    }

    function executeBulkActionConfirmed() {
      const confirmBtn = document.getElementById('delConfirmBtn');
      confirmBtn.disabled = true;
      confirmBtn.textContent = 'Memproses...';

      const ids = Array.from(selectedProductIds);

      fetch('{{ route("creator.products.bulk-action") }}', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}',
          'Accept': 'application/json'
        },
        body: JSON.stringify({
          action: _bulkActionType,
          ids: ids
        })
      })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            window.location.reload();
          } else {
            alert(data.message || 'Terjadi kesalahan saat memproses produk.');
            confirmBtn.disabled = false;
            closeDeleteModal();
          }
        })
        .catch(() => {
          // Fallback standard HTML form submit
          const form = document.createElement('form');
          form.method = 'POST';
          form.action = '{{ route("creator.products.bulk-action") }}';
          const csrf = document.createElement('input');
          csrf.type = 'hidden';
          csrf.name = '_token';
          csrf.value = '{{ csrf_token() }}';
          form.appendChild(csrf);

          const act = document.createElement('input');
          act.type = 'hidden';
          act.name = 'action';
          act.value = _bulkActionType;
          form.appendChild(act);

          ids.forEach(id => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'ids[]';
            input.value = id;
            form.appendChild(input);
          });

          document.body.appendChild(form);
          form.submit();
        });
    }

    // Interactive Product Delete Confirmation Modal
    let _activeDeleteForm = null;

    function openDeleteProductModal(btn, productName) {
      _activeDeleteForm = btn.closest('form');
      document.getElementById('delModalTitle').textContent = 'Hapus Produk?';
      document.getElementById('delModalDesc').innerHTML = 'Apakah Anda yakin ingin menghapus produk <b>"' + productName + '"</b>? Data yang dihapus tidak dapat dipulihkan.';
      const confirmBtn = document.getElementById('delConfirmBtn');
      confirmBtn.textContent = 'Ya, Hapus';
      confirmBtn.disabled = false;
      confirmBtn.style.background = 'linear-gradient(135deg, #ef4444, #dc2626)';
      confirmBtn.style.boxShadow = '0 4px 14px rgba(239, 68, 68, 0.35)';
      const iconWrap = document.querySelector('.del-confirm-icon-wrap');
      if (iconWrap) {
        iconWrap.style.background = '#fef2f2';
        iconWrap.style.borderColor = '#fecaca';
        iconWrap.style.color = '#ef4444';
      }
      const overlay = document.getElementById('deleteConfirmOverlay');
      if (overlay) {
        overlay.style.setProperty('display', 'flex', 'important');
        requestAnimationFrame(() => overlay.classList.add('open'));
      }
    }

    function openDeleteAllModal(count) {
      _activeDeleteForm = document.getElementById('form-destroy-all-products');
      document.getElementById('delModalTitle').textContent = 'Hapus Semua Produk?';
      document.getElementById('delModalDesc').innerHTML = 'Apakah Anda yakin ingin menghapus <b>SEMUA ' + count + ' PRODUK</b> digital Anda? Seluruh data produk akan dihapus secara permanen dan tidak dapat dipulihkan.';
      const confirmBtn = document.getElementById('delConfirmBtn');
      confirmBtn.textContent = 'Ya, Hapus Semua!';
      confirmBtn.disabled = false;
      confirmBtn.style.background = 'linear-gradient(135deg, #ef4444, #dc2626)';
      confirmBtn.style.boxShadow = '0 4px 14px rgba(239, 68, 68, 0.35)';
      const iconWrap = document.querySelector('.del-confirm-icon-wrap');
      if (iconWrap) {
        iconWrap.style.background = '#fef2f2';
        iconWrap.style.borderColor = '#fecaca';
        iconWrap.style.color = '#ef4444';
      }
      const overlay = document.getElementById('deleteConfirmOverlay');
      if (overlay) {
        overlay.style.setProperty('display', 'flex', 'important');
        requestAnimationFrame(() => overlay.classList.add('open'));
      }
    }

    function closeDeleteModal() {
      const overlay = document.getElementById('deleteConfirmOverlay');
      if (overlay) {
        overlay.classList.remove('open');
        setTimeout(() => {
          if (!overlay.classList.contains('open')) {
            overlay.style.setProperty('display', 'none', 'important');
          }
        }, 220);
      }
      _activeDeleteForm = null;
      _bulkActionType = null;
      const confirmBtn = document.getElementById('delConfirmBtn');
      if (confirmBtn) {
        confirmBtn.style.background = 'linear-gradient(135deg, #ef4444, #dc2626)';
        confirmBtn.style.boxShadow = '0 4px 14px rgba(239, 68, 68, 0.35)';
      }
      const iconWrap = document.querySelector('.del-confirm-icon-wrap');
      if (iconWrap) {
        iconWrap.style.background = '#fef2f2';
        iconWrap.style.borderColor = '#fecaca';
        iconWrap.style.color = '#ef4444';
      }
    }

    function executeDeleteConfirmed() {
      if (_activeDeleteForm === 'bulk') {
        executeBulkActionConfirmed();
      } else if (_activeDeleteForm) {
        const confirmBtn = document.getElementById('delConfirmBtn');
        confirmBtn.textContent = 'Menghapus...';
        confirmBtn.disabled = true;
        _activeDeleteForm.submit();
      }
    }

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') closeDeleteModal();
    });
  </script>
@endsection