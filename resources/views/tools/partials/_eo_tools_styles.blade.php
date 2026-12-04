<style>
    .convert-page-wrapper {
        max-width: 1140px;
        margin: 0 auto;
        padding: 7rem 1.25rem 4rem;
        font-family: 'Montserrat', sans-serif;
        color: #1e293b;
    }

    /* Breadcrumbs */
    .convert-breadcrumb-container {
        margin-bottom: 1.25rem;
    }
    .convert-breadcrumb ol {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.45rem;
        list-style: none;
        padding: 0;
        margin: 0;
        font-size: 0.8rem;
        font-weight: 500;
        color: #64748b;
    }
    .convert-breadcrumb a {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        color: #64748b;
        text-decoration: none;
        transition: color 0.15s ease;
    }
    .convert-breadcrumb a:hover { color: #1eb349; }
    .convert-breadcrumb .breadcrumb-separator { color: #cbd5e1; }
    .convert-breadcrumb .active span { color: #0f172a; font-weight: 700; }

    /* EO Tools Quick Switcher */
    .eo-tools-switcher {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        justify-content: center;
        margin: 0 auto 1.75rem;
        padding: 0.5rem;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        max-width: 980px;
    }
    .eo-tool-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.5rem 0.9rem;
        border-radius: 10px;
        font-size: 0.78rem;
        font-weight: 600;
        color: #475569;
        text-decoration: none;
        background: transparent;
        border: 1px solid transparent;
        transition: all 0.15s ease;
        white-space: nowrap;
    }
    .eo-tool-pill:hover {
        background: #ffffff;
        color: #0f172a;
        border-color: #cbd5e1;
    }
    .eo-tool-pill.active {
        background: linear-gradient(135deg, #475569, #1e293b);
        color: #ffffff;
        border-color: #1e293b;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.2);
    }

    /* Hero Section */
    .convert-hero {
        text-align: center;
        max-width: 800px;
        margin: 0 auto 2rem;
    }
    .convert-hero-title {
        font-size: 2.05rem;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.25;
        margin-bottom: 0.75rem;
        letter-spacing: -0.02em;
    }
    .convert-hero-desc {
        font-size: 0.94rem;
        color: #64748b;
        line-height: 1.6;
        margin: 0 auto;
    }

    /* Main Card */
    .convert-main-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
        padding: 1.75rem;
        margin-bottom: 3rem;
    }

    /* Sub-panels & Form Controls */
    .eo-panel {
        background: #f8fafc;
        border: 1px solid #edf2f7;
        border-radius: 14px;
        padding: 1.25rem;
        margin-bottom: 1.25rem;
    }
    .eo-panel-title {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.75rem;
        margin-bottom: 1rem;
    }
    .eo-label {
        display: flex;
        align-items: center;
        gap: 0.45rem;
        font-size: 0.85rem;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
    }
    .eo-label svg { color: #1eb349; flex-shrink: 0; }
    .eo-sub-label {
        display: block;
        font-size: 0.72rem;
        font-weight: 600;
        color: #64748b;
        margin-bottom: 0.35rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .eo-input,
    .eo-select,
    .eo-textarea {
        width: 100%;
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        border-radius: 10px;
        padding: 0.58rem 0.75rem;
        font-size: 0.84rem;
        font-weight: 600;
        font-family: 'Montserrat', sans-serif;
        color: #1e293b;
        outline: none;
        transition: all 0.15s ease;
    }
    .eo-input:focus,
    .eo-select:focus,
    .eo-textarea:focus {
        border-color: #1eb349;
        box-shadow: 0 0 0 3px rgba(30, 179, 73, 0.15);
    }

    /* Grids */
    .eo-grid-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; }
    .eo-grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; }
    .eo-grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 0.9rem; }

    /* Stat Cards */
    .eo-stat-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 1rem 1.1rem;
    }
    .eo-stat-card.highlight {
        background: linear-gradient(135deg, #f0fdf4, #ecfdf5);
        border-color: #bbf7d0;
    }
    .eo-stat-card.warn {
        background: #fef2f2;
        border-color: #fecaca;
    }
    .eo-stat-label {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
        margin-bottom: 0.35rem;
    }
    .eo-stat-val {
        font-size: 1.25rem;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.2;
        word-break: break-word;
    }
    .eo-stat-card.highlight .eo-stat-val { color: #15803d; }
    .eo-stat-card.warn .eo-stat-val { color: #b91c1c; }
    .eo-stat-sub {
        font-size: 0.74rem;
        color: #64748b;
        margin-top: 0.25rem;
    }

    /* Buttons (matched to convert-file) */
    .eo-btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        background: linear-gradient(135deg, #1eb349, #a5cf37);
        color: #ffffff;
        border: none;
        padding: 0.62rem 1.15rem;
        border-radius: 10px;
        font-size: 0.82rem;
        font-weight: 700;
        font-family: 'Montserrat', sans-serif;
        cursor: pointer;
        text-decoration: none;
        box-shadow: 0 3px 10px rgba(30, 179, 73, 0.28);
        transition: transform 0.15s, box-shadow 0.15s;
    }
    .eo-btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 5px 14px rgba(30, 179, 73, 0.38);
    }
    .eo-btn-secondary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        background: #ffffff;
        color: #334155;
        border: 1.5px solid #cbd5e1;
        padding: 0.56rem 1rem;
        border-radius: 10px;
        font-size: 0.8rem;
        font-weight: 700;
        font-family: 'Montserrat', sans-serif;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.15s ease;
    }
    .eo-btn-secondary:hover {
        border-color: #1eb349;
        color: #15803d;
        background: #f0fdf4;
    }
    .eo-btn-danger {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.35rem;
        background: #ffffff;
        color: #dc2626;
        border: 1.5px solid #fecaca;
        padding: 0.45rem 0.75rem;
        border-radius: 8px;
        font-size: 0.76rem;
        font-weight: 700;
        font-family: 'Montserrat', sans-serif;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .eo-btn-danger:hover {
        background: #fef2f2;
        border-color: #f87171;
    }
    .eo-btn-preset {
        padding: 0.42rem 0.8rem;
        border-radius: 8px;
        font-size: 0.76rem;
        font-weight: 700;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #475569;
        cursor: pointer;
        font-family: 'Montserrat', sans-serif;
        transition: all 0.15s ease;
    }
    .eo-btn-preset:hover,
    .eo-btn-preset.active {
        border-color: #1eb349;
        background: #f0fdf4;
        color: #15803d;
    }

    /* Action Toolbar */
    .eo-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 1rem;
    }
    .eo-toolbar-group {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.5rem;
    }

    /* Responsive Tables */
    .eo-table-wrap {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #ffffff;
        -webkit-overflow-scrolling: touch;
    }
    .eo-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.82rem;
        min-width: 640px;
    }
    .eo-table th {
        background: #f8fafc;
        color: #0f172a;
        font-weight: 700;
        text-align: left;
        padding: 0.75rem 0.85rem;
        border-bottom: 1.5px solid #e2e8f0;
        font-size: 0.74rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        white-space: nowrap;
    }
    .eo-table td {
        padding: 0.65rem 0.85rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .eo-table tr:last-child td { border-bottom: none; }

    /* Pills & Badges */
    .eo-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        padding: 0.22rem 0.6rem;
        border-radius: 999px;
        font-size: 0.71rem;
        font-weight: 700;
    }
    .eo-badge-green { background: #dcfce7; color: #15803d; }
    .eo-badge-slate { background: #f1f5f9; color: #475569; }
    .eo-badge-amber { background: #fef3c7; color: #b45309; }
    .eo-badge-blue  { background: #dbeafe; color: #1d4ed8; }
    .eo-badge-red   { background: #fee2e2; color: #b91c1c; }

    /* Range Slider */
    .custom-range-slider {
        width: 100%;
        height: 6px;
        border-radius: 99px;
        background: #cbd5e1;
        outline: none;
        -webkit-appearance: none;
    }
    .custom-range-slider::-webkit-slider-thumb {
        -webkit-appearance: none;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: #1eb349;
        cursor: pointer;
        border: 2px solid #ffffff;
        box-shadow: 0 2px 6px rgba(30, 179, 73, 0.45);
    }

    /* BuyleTIX Subtle Footer Banner inside Tools */
    .eo-tix-cta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
        background: linear-gradient(135deg, #f0fdf4, #f8fafc);
        border: 1px solid #bbf7d0;
        border-radius: 16px;
        padding: 1.25rem 1.5rem;
        margin-bottom: 3rem;
    }
    .eo-tix-cta-text h3 {
        font-size: 1.02rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 0.25rem;
    }
    .eo-tix-cta-text p {
        font-size: 0.82rem;
        color: #475569;
        margin: 0;
    }

    /* SEO Content Sections (Matched to convert-file) */
    .section-title {
        font-size: 1.45rem;
        font-weight: 800;
        color: #0f172a;
        text-align: center;
        margin-bottom: 0.5rem;
        letter-spacing: -0.01em;
    }
    .section-subtitle {
        font-size: 0.88rem;
        color: #64748b;
        text-align: center;
        max-width: 650px;
        margin: 0 auto 2rem;
    }
    .convert-guide-section { margin-bottom: 3.5rem; }
    .guide-steps-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.25rem;
    }
    .guide-step-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 1.5rem;
        position: relative;
        text-align: center;
    }
    .step-num-badge {
        position: absolute; top: 1rem; left: 1rem;
        width: 26px; height: 26px; border-radius: 50%;
        background: #f1f5f9; color: #475569;
        font-size: 0.8rem; font-weight: 800;
        display: flex; align-items: center; justify-content: center;
    }
    .step-icon {
        width: 52px; height: 52px; border-radius: 12px;
        background: #f0fdf4; color: #1eb349;
        display: flex; align-items: center; justify-content: center;
        margin: 0.5rem auto 1rem;
    }
    .step-title { font-size: 1rem; font-weight: 700; color: #0f172a; margin-bottom: 0.45rem; }
    .step-desc { font-size: 0.82rem; color: #64748b; line-height: 1.55; margin: 0; }

    .convert-features-section { margin-bottom: 3.5rem; }
    .features-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1rem;
    }
    .feature-card {
        background: #f8fafc;
        border: 1px solid #edf2f7;
        border-radius: 14px;
        padding: 1.25rem;
    }
    .feature-icon {
        width: 44px; height: 44px; border-radius: 10px;
        background: #ffffff; border: 1px solid #e2e8f0; color: #1eb349;
        display: flex; align-items: center; justify-content: center;
        margin-bottom: 0.85rem;
    }
    .feature-card h4 { font-size: 0.92rem; font-weight: 700; color: #0f172a; margin-bottom: 0.35rem; }
    .feature-card p { font-size: 0.78rem; color: #64748b; line-height: 1.55; margin: 0; }

    .convert-faq-section { max-width: 820px; margin: 0 auto; }
    .faq-accordion-list { display: flex; flex-direction: column; gap: 0.75rem; }
    .faq-item {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 1rem 1.25rem;
        transition: all 0.2s ease;
    }
    .faq-item[open] { border-color: #cbd5e1; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03); }
    .faq-question {
        font-size: 0.92rem; font-weight: 700; color: #0f172a;
        cursor: pointer; list-style: none;
        display: flex; align-items: center; justify-content: space-between; gap: 0.75rem;
    }
    .faq-question::-webkit-details-marker { display: none; }
    .faq-icon { color: #94a3b8; transition: transform 0.2s ease; flex-shrink: 0; }
    .faq-item[open] .faq-icon { transform: rotate(180deg); color: #1eb349; }
    .faq-answer {
        margin-top: 0.75rem; padding-top: 0.75rem;
        border-top: 1px solid #f1f5f9;
        font-size: 0.84rem; color: #64748b; line-height: 1.6;
    }

    /* Toast feedback */
    .eo-toast {
        position: fixed;
        bottom: 1.25rem;
        right: 1.25rem;
        z-index: 9999;
        background: #0f172a;
        color: #ffffff;
        padding: 0.7rem 1.15rem;
        border-radius: 12px;
        font-size: 0.82rem;
        font-weight: 600;
        font-family: 'Montserrat', sans-serif;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.25);
        opacity: 0;
        transform: translateY(10px);
        pointer-events: none;
        transition: all 0.2s ease;
    }
    .eo-toast.show { opacity: 1; transform: translateY(0); }

    /* Mobile-First Responsive Breakpoints */
    @media (max-width: 900px) {
        .eo-grid-4 { grid-template-columns: repeat(2, 1fr); }
        .eo-grid-3 { grid-template-columns: 1fr; }
        .guide-steps-grid { grid-template-columns: 1fr; }
        .features-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 640px) {
        .convert-page-wrapper { padding: 5.75rem 0.85rem 3rem; }
        .convert-hero-title { font-size: 1.48rem; }
        .convert-main-card { padding: 1.1rem; border-radius: 16px; }
        .eo-panel { padding: 0.95rem; }
        .eo-grid-2, .eo-grid-4, .features-grid { grid-template-columns: 1fr; }
        .eo-tools-switcher {
            justify-content: flex-start;
            flex-wrap: nowrap;
            overflow-x: auto;
            padding: 0.45rem;
            -webkit-overflow-scrolling: touch;
        }
        .eo-toolbar { flex-direction: column; align-items: stretch; }
        .eo-toolbar-group { justify-content: flex-start; }
        .eo-tix-cta { padding: 1rem; }
    }
    @media print {
        header, footer, nav, .convert-breadcrumb-container, .eo-tools-switcher, .eo-tix-cta, .convert-seo-content, .no-print {
            display: none !important;
        }
        .convert-page-wrapper { padding: 0; max-width: 100%; }
        .convert-main-card { border: none; box-shadow: none; padding: 0; }
    }
</style>
