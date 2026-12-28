@extends('layouts.app')

@section('content')
<script src="https://cdn.tailwindcss.com"></script>
<style>
.custom-scroll::-webkit-scrollbar {
    width: 6px;
}
.custom-scroll::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
}
    [x-cloak] { display: none !important; }


.pos-pressable {
    transition: transform 150ms ease, box-shadow 150ms ease, border-color 150ms ease, background-color 150ms ease, filter 150ms ease;
    will-change: transform;
}
.pos-pressable:hover {
    transform: translateY(-1px);
}
.pos-pressable:active {
    transform: translateY(1px) scale(0.985);
    filter: brightness(0.98);
}
.pos-product-card {
    transition: transform 170ms ease, box-shadow 170ms ease, border-color 170ms ease, background-color 170ms ease;
    will-change: transform;
    border-radius: 20px !important;
}
.pos-product-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 28px rgba(15,23,42,0.12) !important;
}
.pos-product-card:active {
    transform: translateY(1px) scale(0.985);
}

/* Emoji flotante decorativo en esquina superior derecha */
.pos-card-emoji {
    position: absolute;
    top: -8px;
    right: -6px;
    font-size: 54px;
    line-height: 1;
    opacity: 0.18;
    transform: rotate(14deg);
    transition: transform 220ms ease, opacity 220ms ease, font-size 220ms ease;
    pointer-events: none;
    z-index: 0;
    filter: drop-shadow(0 2px 4px rgba(0,0,0,0.08));
}
.pos-product-card:hover .pos-card-emoji {
    transform: rotate(-4deg) scale(1.15);
    opacity: 0.32;
}
.pos-card-pizza    { background: linear-gradient(135deg, #fff 55%, #fff8e1 100%); }
.pos-card-bebida   { background: linear-gradient(135deg, #fff 55%, #ecfeff 100%); }
.pos-card-directo  { background: linear-gradient(135deg, #fff 55%, #f5f3ff 100%); }

/* Botón Enviar Orden con shine */
.pos-enviar-btn {
    position: relative;
    overflow: hidden;
    background: linear-gradient(135deg, #fd7e14 0%, #ff9c3f 50%, #fd7e14 100%);
    background-size: 200% 100%;
    animation: pos-shine 3s linear infinite;
}
.pos-enviar-btn::after {
    content: '';
    position: absolute;
    top: 0; left: -100%;
    width: 50%; height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.35), transparent);
    animation: pos-sweep 2.5s ease-in-out infinite;
}
@keyframes pos-shine { 0% { background-position: 0% 0; } 100% { background-position: 200% 0; } }
@keyframes pos-sweep { 0% { left: -100%; } 60%, 100% { left: 150%; } }

/* Total hero */
.pos-total-hero {
    background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
    border-radius: 16px;
    padding: 14px 18px;
    display: flex; align-items: center; justify-content: space-between;
    box-shadow: 0 6px 18px rgba(30,41,59,0.15);
    margin-bottom: 12px;
}
.pos-total-hero .lbl-wrap { display: flex; flex-direction: column; gap: 2px; }
.pos-total-hero .lbl { font-size: 10px; font-weight: 900; letter-spacing: 0.18em; text-transform: uppercase; color: #94a3b8; line-height: 1; }
.pos-total-hero .lbl2 { font-size: 15px; font-weight: 900; color: #fff; }
.pos-total-hero .amount {
    font-size: 32px; font-weight: 900; line-height: 1;
    background: linear-gradient(135deg, #fbbf24, #fd7e14);
    -webkit-background-clip: text; background-clip: text;
    -webkit-text-fill-color: transparent;
}

/* ─── Accesos rápidos: tiles grandes ─── */
.pos-quick-bar {
    background: linear-gradient(135deg, #ffffff 0%, #fafbfc 100%);
    border: 1px solid rgba(226, 232, 240, 0.8);
    border-radius: 20px;
    padding: 10px 12px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
}
.pos-quick-label {
    display: flex; align-items: center; gap: 6px;
    font-size: 10px; font-weight: 900; letter-spacing: 0.18em;
    text-transform: uppercase; color: #94a3b8;
    margin-bottom: 8px; padding-left: 2px;
}
.pos-quick-dot {
    width: 6px; height: 6px; border-radius: 50%;
    background: linear-gradient(135deg, #fd7e14, #ffc107);
    box-shadow: 0 0 0 3px rgba(253, 126, 20, 0.15);
    animation: pos-pulse-dot 2.4s ease-in-out infinite;
}
@keyframes pos-pulse-dot {
    0%, 100% { box-shadow: 0 0 0 3px rgba(253,126,20,0.15); }
    50%      { box-shadow: 0 0 0 6px rgba(253,126,20,0.05); }
}
.pos-quick-scroll {
    display: grid;
    grid-template-columns: 1.55fr repeat(5, minmax(0, 1fr));
    gap: 8px;
    padding-bottom: 2px;
}
@media (max-width: 1100px) {
    .pos-quick-scroll { display: flex; overflow-x: auto; scrollbar-width: none; }
    .pos-quick-tile   { min-width: 140px; flex-shrink: 0; }
}
.pos-quick-scroll::-webkit-scrollbar { display: none; }

.pos-quick-tile {
    position: relative;
    display: flex; align-items: center; gap: 8px;
    min-width: 0;
    padding: 8px 10px 8px 8px;
    border-radius: 14px;
    border: 1.5px solid transparent;
    transition: transform 160ms ease, box-shadow 160ms ease, border-color 160ms ease, filter 160ms ease;
    cursor: pointer;
    overflow: hidden;
    text-align: left;
}
.pos-quick-tile:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.12);
    filter: brightness(1.04);
}
.pos-quick-tile:active { transform: translateY(1px) scale(0.98); }

.pos-tile-icon {
    font-size: 22px; line-height: 1;
    width: 34px; height: 34px;
    display: flex; align-items: center; justify-content: center;
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.4);
    backdrop-filter: blur(6px);
    flex-shrink: 0;
    filter: drop-shadow(0 1px 2px rgba(0,0,0,0.08));
}
.pos-tile-icon-sm {
    font-size: 17px; line-height: 1;
    width: 30px; height: 30px;
    display: flex; align-items: center; justify-content: center;
    border-radius: 9px;
    background: rgba(255, 255, 255, 0.5);
    flex-shrink: 0;
}
.pos-tile-text, .pos-tile-body { display: flex; flex-direction: column; min-width: 0; flex: 1; }
.pos-tile-label {
    font-size: 12px; font-weight: 900;
    line-height: 1.1;
    letter-spacing: 0.01em;
    white-space: nowrap;
    overflow: hidden; text-overflow: ellipsis;
}
.pos-tile-sub {
    font-size: 9px; font-weight: 700;
    opacity: 0.72; margin-top: 2px;
    letter-spacing: 0.03em;
    white-space: nowrap;
    overflow: hidden; text-overflow: ellipsis;
}
.pos-paq-num {
    width: 32px !important; height: 32px !important;
    border-radius: 10px !important;
    font-size: 16px !important;
    font-weight: 900 !important;
    box-shadow: 0 2px 6px rgba(217, 119, 6, 0.4) !important;
}
.pos-paq-num:hover { transform: scale(1.12) !important; box-shadow: 0 4px 10px rgba(217, 119, 6, 0.55) !important; }
.pos-paq-num:active { transform: scale(0.9) !important; }

/* ── Variantes por color ── */
.pos-tile-paq {
    background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
    border-color: rgba(251, 191, 36, 0.3);
}
.pos-tile-paq .pos-tile-label { color: #78350f; }
.pos-paq-num {
    width: 22px; height: 22px;
    border-radius: 7px;
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: white; font-size: 11px; font-weight: 900;
    display: flex; align-items: center; justify-content: center;
    transition: transform 120ms ease;
    box-shadow: 0 2px 4px rgba(217, 119, 6, 0.3);
}
.pos-paq-num:hover { transform: scale(1.1); }
.pos-paq-num:active { transform: scale(0.9); }

.pos-tile-magno {
    background: linear-gradient(135deg, #0f172a 0%, #334155 100%);
    border-color: rgba(100, 116, 139, 0.4);
    color: #f1f5f9;
}
.pos-tile-magno .pos-tile-sub { color: #fbbf24; }

.pos-tile-rect {
    background: linear-gradient(135deg, #fff7ed 0%, #fed7aa 100%);
    border-color: rgba(253, 126, 20, 0.3);
    color: #9a3412;
}
.pos-tile-rect .pos-tile-sub { color: #c2410c; }

.pos-tile-barra {
    background: linear-gradient(135deg, #ecfeff 0%, #a5f3fc 100%);
    border-color: rgba(23, 162, 184, 0.3);
    color: #164e63;
}
.pos-tile-barra .pos-tile-sub { color: #0891b2; }

.pos-tile-ing {
    background: linear-gradient(135deg, #fef2f2 0%, #fecaca 100%);
    border-color: rgba(253, 126, 20, 0.25);
    color: #7c2d12;
}
.pos-tile-ing .pos-tile-sub { color: #c2410c; }

.pos-tile-mitad {
    background: linear-gradient(135deg, #fce7f3 0%, #fbcfe8 100%);
    border-color: rgba(220, 53, 69, 0.3);
    color: #881337;
}
.pos-tile-mitad .pos-tile-sub { color: #be123c; }

.pos-tile-active {
    border-color: #fd7e14 !important;
    box-shadow: 0 0 0 3px rgba(253,126,20,0.15) !important;
}

/* Dark mode para accesos rápidos */
.app-dark .pos-quick-bar {
    background: linear-gradient(135deg, #0f1929 0%, #131c2e 100%);
    border-color: rgba(255,255,255,0.06);
}
.app-dark .pos-quick-label { color: #64748b; }
.app-dark .pos-tile-paq   { background: linear-gradient(135deg,#422006,#78350f); border-color: rgba(251,191,36,0.3); }
.app-dark .pos-tile-paq .pos-tile-label { color: #fcd34d; }
.app-dark .pos-tile-rect  { background: linear-gradient(135deg,#431407,#7c2d12); color: #fed7aa; }
.app-dark .pos-tile-barra { background: linear-gradient(135deg,#083344,#155e75); color: #a5f3fc; }
.app-dark .pos-tile-ing   { background: linear-gradient(135deg,#450a0a,#7c2d12); color: #fecaca; }
.app-dark .pos-tile-mitad { background: linear-gradient(135deg,#4c0519,#881337); color: #fbcfe8; }
.app-dark .pos-tile-icon, .app-dark .pos-tile-icon-sm { background: rgba(0,0,0,0.25); }

/* Empty state del carrito */
.pos-empty-cart {
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    padding: 40px 20px; text-align: center;
    animation: pos-fade-in 0.4s ease;
}
.pos-empty-emoji {
    font-size: 72px; line-height: 1;
    animation: pos-bounce 2.4s ease-in-out infinite;
    filter: drop-shadow(0 6px 10px rgba(253,126,20,0.2));
}
@keyframes pos-bounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-8px); }
}
@keyframes pos-fade-in { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: translateY(0); } }
/* Botón + circular en las cards */
.pos-add-btn {
    width: 34px; height: 34px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    font-size: 18px; font-weight: 900; line-height: 1;
    transition: transform 150ms ease, box-shadow 150ms ease;
}
.pos-add-btn:active { transform: scale(0.88); }
/* Chip de acceso rápido */
.pos-quick-chip {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 7px 14px;
    border-radius: 999px;
    font-size: 12px; font-weight: 800;
    white-space: nowrap;
    transition: transform 130ms ease, filter 130ms ease, box-shadow 130ms ease;
    box-shadow: 0 2px 8px rgba(0,0,0,0.10);
}
.pos-quick-chip:hover { transform: translateY(-1px); filter: brightness(1.06); box-shadow: 0 4px 14px rgba(0,0,0,0.14); }
.pos-quick-chip:active { transform: scale(0.96); filter: brightness(0.97); }
/* Tab de categoría estilo pill */
.pos-cat-pill {
    padding: 6px 14px;
    border-radius: 999px;
    font-size: 12px; font-weight: 800;
    white-space: nowrap;
    border: 1.5px solid transparent;
    transition: all 140ms ease;
}
.pos-cat-pill-inactive {
    background: #f1f5f9;
    color: #64748b;
    border-color: #e2e8f0;
}
.pos-cat-pill-inactive:hover {
    background: #e2e8f0;
    color: #334155;
}
.pos-cat-pill-active {
    background: #fd7e14;
    color: #fff;
    border-color: #fd7e14;
    box-shadow: 0 4px 14px rgba(253,126,20,0.30);
}
.pos-cat-pill-active-mariscos { background: #0ea5e9 !important; border-color: #0ea5e9 !important; box-shadow: 0 4px 14px rgba(14,165,233,0.28) !important; }
.pos-cat-pill-active-bebidas  { background: #17a2b8 !important; border-color: #17a2b8 !important; box-shadow: 0 4px 14px rgba(23,162,184,0.28) !important; }
.pos-cat-pill-active-snack    { background: #6366f1 !important; border-color: #6366f1 !important; box-shadow: 0 4px 14px rgba(99,102,241,0.28) !important; }
/* Dark mode para pills */
.app-dark .pos-cat-pill-inactive { background: rgba(255,255,255,0.07) !important; color: #94a3b8 !important; border-color: rgba(255,255,255,0.1) !important; }
.app-dark .pos-cat-pill-inactive:hover { background: rgba(255,255,255,0.13) !important; color: #e2e8f0 !important; border-color: rgba(255,255,255,0.18) !important; }
/* Buscador mejorado */
.pos-search-wrap {
    position: relative;
}
.pos-search-input {
    width: 100%;
    padding: 9px 36px 9px 36px;
    border-radius: 12px;
    border: 1.5px solid #e2e8f0;
    background: #f8fafc;
    font-size: 12px;
    font-weight: 600;
    color: #1e293b;
    outline: none;
    transition: border-color 150ms, box-shadow 150ms;
}
.pos-search-input:focus {
    border-color: #fd7e14;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(253,126,20,0.10);
}
.pos-search-input::placeholder { color: #94a3b8; font-weight: 500; }
.app-dark .pos-search-input { background: #1e293b !important; border-color: #334155 !important; color: #e2e8f0 !important; }
.app-dark .pos-search-input:focus { border-color: #fd7e14 !important; background: #0f172a !important; }
/* Card price tag */
.pos-price-tag { font-size: 17px; font-weight: 900; line-height: 1; color: #1e293b; }
.pos-choice-card {
    transition: transform 140ms ease, border-color 140ms ease, background-color 140ms ease, box-shadow 140ms ease;
    will-change: transform;
}
.pos-choice-card:hover {
    transform: translateY(-1px);
    box-shadow: 0 8px 18px rgba(15, 23, 42, 0.08);
}
.pos-choice-card:active {
    transform: scale(0.98);
}
.pos-modal-overlay {
    isolation: isolate;
    will-change: opacity;
}
.pos-modal-panel {
    backface-visibility: hidden;
    transform: translateZ(0);
    will-change: opacity, transform;
}
.app-dark .pos-magno-action {
    background-color: #374151 !important;
    border: 1px solid #64748b;
    color: #f9fafb !important;
    box-shadow: 0 8px 18px rgba(0, 0, 0, 0.22);
}
.app-dark .pos-magno-action:hover {
    background-color: #4b5563 !important;
}
.app-dark .pos-category-tab {
    background-color: #334155 !important;
    border: 1px solid #475569 !important;
    color: #e2e8f0 !important;
}
.app-dark .pos-category-tab:hover {
    background-color: #475569 !important;
    color: #ffffff !important;
}
.app-dark .pos-category-tab-active {
    background-color: #f97316 !important;
    border-color: #fb923c !important;
    color: #ffffff !important;
    box-shadow: 0 8px 18px rgba(249, 115, 22, 0.18);
}
.app-dark .pos-category-menu {
    background-color: #1e293b !important;
    border-color: #475569 !important;
}
.app-dark .pos-category-menu button {
    color: #e2e8f0 !important;
}
.app-dark .pos-category-menu button:hover {
    background-color: #334155 !important;
    color: #ffffff !important;
}
.app-dark .pos-qty-control {
    background-color: #334155 !important;
    border-color: #475569 !important;
}
.app-dark .pos-qty-button {
    background-color: #334155 !important;
    color: #f8fafc !important;
}
.app-dark .pos-qty-button:hover {
    background-color: #475569 !important;
}
.app-dark .pos-qty-value {
    background-color: #0f172a !important;
    border-color: #475569 !important;
    color: #ffffff !important;
}
.app-dark .pos-client-row:hover {
    background-color: #24324a !important;
}
.app-dark .pos-client-row:hover span:first-child {
    color: #ffffff !important;
}
.app-dark .pos-client-row:hover span:last-child {
    background-color: #0f172a !important;
    border-color: #4b5f7f !important;
    color: #ffffff !important;
}
.app-dark .pos-address-card {
    background-color: #111827 !important;
    border-color: #334155 !important;
}
.app-dark .pos-address-card:hover {
    background-color: #24324a !important;
}
.app-dark .pos-address-card.is-selected {
    background-color: #183a3d !important;
    border-color: #17a2b8 !important;
}
.app-dark .pos-address-card span {
    color: #e5e7eb !important;
}
.app-dark .pos-sent-badge {
    background-color: #2563eb !important;
    border-color: #93c5fd !important;
    color: #ffffff !important;
}
.app-dark .pos-cart-check {
    background-color: #1e293b !important;
    border-color: #94a3b8 !important;
}
.app-dark .pos-cart-check:checked {
    background-color: #fd7e14 !important;
    border-color: #fd7e14 !important;
}
.app-dark .pos-options-modal-panel {
    background-color: #111c2b !important;
    border: 1px solid rgba(255,255,255,0.08) !important;
    box-shadow: 0 24px 60px rgba(0,0,0,0.55) !important;
}
.app-dark .pos-options-modal-header {
    background-color: transparent !important;
    border-color: rgba(255,255,255,0.07) !important;
}
.app-dark .pos-options-modal-title {
    color: #f1f5f9 !important;
}
.app-dark .pos-options-modal-body {
    background-color: transparent !important;
}
.app-dark .pos-size-option {
    background-color: #1e2d3d !important;
    border-color: rgba(148,163,184,0.14) !important;
}
.app-dark .pos-size-option:hover {
    background-color: #243447 !important;
    border-color: #fd7e14 !important;
    box-shadow: 0 6px 18px rgba(253,126,20,0.15) !important;
}
.app-dark .pos-size-option span:first-child {
    color: #f1f5f9 !important;
}
/* Botón X del modal en dark */
.app-dark .pos-options-modal-panel .bg-slate-100,
.app-dark .rounded-\[2rem\] .bg-slate-100 {
    background-color: #1e2d3d !important;
    border-color: #334155 !important;
}
.app-dark .rounded-\[2rem\] .text-slate-400 { color: #94a3b8 !important; }
.app-dark .rounded-\[2rem\] .text-slate-800 { color: #f1f5f9 !important; }
.app-dark .rounded-\[2rem\] .border-slate-100 { border-color: rgba(255,255,255,0.07) !important; }
.pos-cart-flyer {
    position: fixed;
    left: 0;
    top: 0;
    z-index: 9999;
    pointer-events: none;
    max-width: min(220px, 72vw);
    padding: 0.65rem 0.85rem;
    border-radius: 999px;
    background: #ffc107;
    color: #111827;
    box-shadow: 0 16px 35px rgba(15, 23, 42, 0.18);
    font-size: 0.78rem;
    font-weight: 900;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    will-change: transform, opacity;
}
/* Dark mode cards nuevas */
.app-dark .pos-product-card {
    background-color: rgba(255,255,255,0.055) !important;
    background-image: none !important;
    border-color: rgba(255,255,255,0.09) !important;
    box-shadow: 0 1px 3px rgba(0,0,0,0.25) !important;
}
.app-dark .pos-product-card:hover {
    background-color: rgba(255,255,255,0.1) !important;
    border-color: rgba(255,255,255,0.18) !important;
    box-shadow: 0 4px 12px rgba(0,0,0,0.3) !important;
}
/* Gradientes propios por tipo en dark */
.app-dark .pos-card-pizza   { background-image: linear-gradient(135deg, rgba(255,193,7,0.04) 0%, rgba(253,126,20,0.10) 100%) !important; border-color: rgba(251,191,36,0.18) !important; }
.app-dark .pos-card-bebida  { background-image: linear-gradient(135deg, rgba(23,162,184,0.04) 0%, rgba(34,211,238,0.10) 100%) !important; border-color: rgba(34,211,238,0.18) !important; }
.app-dark .pos-card-directo { background-image: linear-gradient(135deg, rgba(124,58,237,0.04) 0%, rgba(167,139,250,0.10) 100%) !important; border-color: rgba(167,139,250,0.18) !important; }
.app-dark .pos-card-pizza:hover,
.app-dark .pos-card-bebida:hover,
.app-dark .pos-card-directo:hover { box-shadow: 0 8px 24px rgba(0,0,0,0.5) !important; }
/* Texto del nombre del producto en dark */
.app-dark .pos-product-card .text-\[\#212529\] { color: #f1f5f9 !important; }
/* Emoji más visible en dark */
.app-dark .pos-card-emoji { opacity: 0.35; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3)); }
.app-dark .pos-product-card:hover .pos-card-emoji { opacity: 0.55; }
/* Precio visible en dark */
.app-dark .pos-product-card .pos-price-tag { color: #e2e8f0 !important; }
/* Acento violeta en dark */
.app-dark .pos-product-card .bg-violet-400 { background-color: #7c3aed !important; }
/* Etiquetas de acción */
.app-dark .pos-product-card .text-amber-500 { color: #fbbf24 !important; }
.app-dark .pos-product-card .text-cyan-600  { color: #22d3ee !important; }
/* Botones + en dark */
.app-dark .pos-add-btn.bg-violet-500 { background-color: #7c3aed !important; }
.app-dark .pos-add-btn.bg-violet-600 { background-color: #6d28d9 !important; }
/* Contenedor buscador+categorías */
.app-dark .bg-white.rounded-2xl,
.app-dark .rounded-2xl.bg-white { background-color: #111c2b !important; border-color: #1e2d3d !important; }
/* Chip grupo paquetes en dark */
.app-dark .pos-paq-group { background: rgba(255,193,7,0.14) !important; border-color: rgba(255,193,7,0.35) !important; }
.app-dark .bg-amber-50 { background-color: rgba(255,193,7,0.14) !important; }
.app-dark .border-amber-200\/70 { border-color: rgba(255,193,7,0.35) !important; }
.app-dark .text-amber-600 { color: #fbbf24 !important; }
    .pos-pressable:active,
    .pos-product-card:active,
    .pos-choice-card:active {
        transform: none !important;
        filter: none !important;
    }
}

/* ── Redesign 3.0: two-tone POS layout ── */
/* Carrito: dark mode elevación */
.app-dark .pos-cart-panel {
    background: var(--app-dark-surface-soft, #182235) !important;
    border-color: rgba(255,255,255,0.08) !important;
    box-shadow: 0 20px 50px rgba(0,0,0,0.4), 0 2px 8px rgba(0,0,0,0.3) !important;
}
/* Área de búsqueda/filtros */
.pos-search-section {
    background: #ffffff;
    border-color: rgba(226,232,240,0.6);
}
.app-dark .pos-search-section {
    background: rgba(255,255,255,0.045) !important;
    border-color: rgba(255,255,255,0.09) !important;
}
/* Área interior del carrito (bg-[#f8f9fa]) */
.app-dark .pos-cart-items-bg {
    background: rgba(0,0,0,0.15) !important;
}


@media (max-width: 767px) {
    :is(
        [x-show="modalMagno"],
        [x-show="modalRectangular"],
        [x-show="modalBarra"],
        [x-show="modalMitades"],
        [x-show="modalPaq1"],
        [x-show="modalPaq2"],
        [x-show="modalPaq3"],
        [x-show="modalIngredientes"]
    ) {
        align-items: flex-end !important;
        padding: 0.5rem 0.5rem 0 !important;
    }

    :is(
        [x-show="modalMagno"],
        [x-show="modalRectangular"],
        [x-show="modalBarra"],
        [x-show="modalMitades"],
        [x-show="modalPaq1"],
        [x-show="modalPaq2"],
        [x-show="modalPaq3"],
        [x-show="modalIngredientes"]
    ) > div {
        width: 100% !important;
        height: calc(100dvh - 4.75rem) !important;
        max-height: calc(100dvh - 4.75rem) !important;
        border-radius: 18px 18px 0 0 !important;
    }

    :is(
        [x-show="modalMagno"],
        [x-show="modalRectangular"],
        [x-show="modalBarra"],
        [x-show="modalMitades"],
        [x-show="modalPaq1"],
        [x-show="modalPaq2"],
        [x-show="modalPaq3"],
        [x-show="modalIngredientes"]
    ) > div::before {
        content: "";
        display: block;
        width: 3rem;
        height: 0.35rem;
        margin: 0.5rem auto 0.35rem;
        border-radius: 999px;
        background: #d1d5db;
        flex: 0 0 auto;
    }

    :is(
        [x-show="modalMagno"],
        [x-show="modalRectangular"],
        [x-show="modalBarra"],
        [x-show="modalMitades"],
        [x-show="modalPaq3"]
    ) > div > div:nth-child(2) {
        display: block !important;
        overflow-y: auto !important;
        -webkit-overflow-scrolling: touch;
    }

    :is(
        [x-show="modalMagno"],
        [x-show="modalRectangular"],
        [x-show="modalBarra"],
        [x-show="modalMitades"],
        [x-show="modalPaq3"]
    ) > div > div:nth-child(2) > div {
        width: 100% !important;
        min-height: auto !important;
        overflow: visible !important;
        border-right: 0 !important;
    }

    :is(
        [x-show="modalMagno"],
        [x-show="modalRectangular"],
        [x-show="modalBarra"],
        [x-show="modalMitades"],
        [x-show="modalPaq3"]
    ) > div > div:nth-child(2) > div:first-child {
        padding: 1rem !important;
    }

    :is(
        [x-show="modalMagno"],
        [x-show="modalRectangular"],
        [x-show="modalBarra"],
        [x-show="modalMitades"],
        [x-show="modalPaq3"]
    ) > div > div:nth-child(2) > div:last-child {
        padding: 1rem !important;
    }

    :is(
        [x-show="modalMagno"],
        [x-show="modalRectangular"],
        [x-show="modalBarra"],
        [x-show="modalMitades"],
        [x-show="modalPaq1"],
        [x-show="modalPaq2"],
        [x-show="modalPaq3"],
        [x-show="modalIngredientes"]
    ) h2 {
        font-size: 1.15rem !important;
        line-height: 1.25 !important;
        padding-right: 2rem;
    }

    :is(
        [x-show="modalMagno"],
        [x-show="modalRectangular"],
        [x-show="modalBarra"],
        [x-show="modalMitades"],
        [x-show="modalPaq1"],
        [x-show="modalPaq2"],
        [x-show="modalPaq3"]
    ) .truncate {
        white-space: normal !important;
        overflow: visible !important;
        text-overflow: clip !important;
    }

    :is(
        [x-show="modalMagno"],
        [x-show="modalRectangular"],
        [x-show="modalBarra"],
        [x-show="modalMitades"],
        [x-show="modalPaq2"],
        [x-show="modalPaq3"]
    ) > div > div:nth-child(2) .overflow-hidden {
        overflow: visible !important;
    }

    :is(
        [x-show="modalMagno"],
        [x-show="modalRectangular"],
        [x-show="modalBarra"],
        [x-show="modalMitades"],
        [x-show="modalPaq2"],
        [x-show="modalPaq3"]
    ) > div > div:nth-child(2) .h-full {
        height: auto !important;
    }

    [x-show="modalPaq2"] > div > div:nth-child(2),
    [x-show="modalIngredientes"] > div > div:nth-child(2) {
        overflow-y: auto !important;
        -webkit-overflow-scrolling: touch;
    }

    [x-show="modalPaq2"] .paq2-body {
        display: block !important;
        padding: 1rem !important;
        overflow-y: auto !important;
    }

    [x-show="modalPaq2"] .paq2-body > * + * {
        margin-top: 1rem !important;
    }

    [x-show="modalPaq2"] .paq2-extra-grid,
    [x-show="modalPaq2"] .paq2-specialty-grid,
    [x-show="modalPaq2"] .paq2-ingredient-grid {
        max-height: none !important;
        overflow: visible !important;
        padding-right: 0 !important;
    }

    [x-show="modalPaq2"] .paq2-pizza-section {
        display: block !important;
        min-height: auto !important;
        padding-top: 1rem !important;
    }

    [x-show="modalPaq2"] .paq2-choice-card {
        min-height: 52px;
        display: flex;
        align-items: center;
        justify-content: center;
        line-height: 1.2;
    }

    [x-show="modalPaq2"] .paq2-footer {
        flex-shrink: 0;
        padding: 1rem !important;
        padding-bottom: calc(1rem + env(safe-area-inset-bottom, 0px)) !important;
    }

    .mobile-sheet-header {
        touch-action: pan-y;
        cursor: grab;
        user-select: none;
    }

    .pos-special-client-row {
        align-items: stretch !important;
        flex-direction: column !important;
    }

    .pos-special-client-input {
        width: 100% !important;
        min-width: 0 !important;
    }

    .pos-special-client-or {
        align-self: center;
        line-height: 1;
    }

    .pos-special-client-button {
        width: 100% !important;
        justify-content: center !important;
        white-space: normal !important;
    }

}

/* ── Dark mode: fix Tailwind hover bg on labels (todos los modales) ── */
/* hover:bg-gray-50 → casi blanco en dark */
.app-dark label.hover\:bg-gray-50:hover {
    background-color: rgba(255,255,255,0.09) !important;
    border-color: rgba(255,255,255,0.15) !important;
}
/* hover:bg-orange-50 → casi blanco en dark */
.app-dark label.hover\:bg-orange-50:hover {
    background-color: rgba(253,126,20,0.14) !important;
}
/* hover:bg-gray-200 en botones discount cuando inactive */
.app-dark .pos-discount-toggle button.hover\:bg-gray-200:hover {
    background-color: rgba(255,255,255,0.12) !important;
}

/* ── Modal cobrar: dark mode fixes ── */
/* Ingredient grid container */
.app-dark .pos-modal-ing-grid {
    background: rgba(0,0,0,0.25) !important;
    border-color: rgba(255,255,255,0.1) !important;
}
/* Ingredient row hover: override hover:bg-orange-50 (#fff7ed) */
.app-dark .pos-ing-label:hover {
    background: rgba(253,126,20,0.14) !important;
}
.app-dark .pos-ing-label span { color: #cbd5e1 !important; }

/* Discount toggle container */
.app-dark .pos-discount-toggle {
    background: rgba(0,0,0,0.25) !important;
}
.app-dark .pos-discount-toggle button {
    color: #94a3b8 !important;
}
/* Active colored buttons stay as-is; inactive hover */

/* Payment cards — selectable */
.pos-pago-card {
    border: 1.5px solid rgba(226,232,240,0.5);
    border-radius: 14px;
    overflow: hidden;
    transition: all 0.18s;
    background: white;
}
.pos-pago-card:hover { border-color: rgba(40,167,69,0.35); }
.pos-pago-card-on {
    border-color: #28a745 !important;
    background: rgba(40,167,69,0.05) !important;
    box-shadow: 0 0 0 3px rgba(40,167,69,0.08) !important;
}
.app-dark .pos-pago-card {
    background: rgba(255,255,255,0.05) !important;
    border-color: rgba(255,255,255,0.1) !important;
}
.app-dark .pos-pago-card:hover { border-color: rgba(40,167,69,0.45) !important; }
.app-dark .pos-pago-card-on {
    border-color: #28a745 !important;
    background: rgba(40,167,69,0.14) !important;
    box-shadow: 0 0 0 3px rgba(40,167,69,0.14) !important;
}
/* Icon badge */
.pos-pago-icon-wrap {
    width: 38px; height: 38px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
}
.pos-pago-green  { background: linear-gradient(135deg, #28a745, #20c997); }
.pos-pago-cyan   { background: linear-gradient(135deg, #17a2b8, #0dcaf0); }
.pos-pago-purple { background: linear-gradient(135deg, #6f42c1, #9d6fe8); }
/* Label */
.pos-pago-label { font-size: 14px; font-weight: 700; color: #374151; }
.app-dark .pos-pago-label { color: #e2e8f0 !important; }
/* Circle checkmark */
.pos-pago-check-circle {
    width: 22px; height: 22px;
    border-radius: 50%;
    border: 2px solid rgba(203,213,225,0.6);
    display: flex; align-items: center; justify-content: center;
    transition: all 0.18s;
}
.pos-pago-check-on { background: #28a745 !important; border-color: #28a745 !important; }
.app-dark .pos-pago-check-circle { border-color: rgba(255,255,255,0.22); }
/* Inputs inside cards */
.pos-pago-input {
    border: 1px solid rgba(226,232,240,0.6);
    border-radius: 8px;
    padding: 7px 10px;
    font-size: 13px;
    outline: none;
    transition: border-color 0.15s;
    background: rgba(255,255,255,0.8);
    color: #374151;
    width: 100%;
}
.pos-pago-input:focus { border-color: #28a745; box-shadow: 0 0 0 2px rgba(40,167,69,0.12); }
.app-dark .pos-pago-input {
    background: rgba(255,255,255,0.08) !important;
    border-color: rgba(255,255,255,0.15) !important;
    color: #f1f5f9 !important;
}
.app-dark .pos-pago-input::placeholder { color: #64748b !important; }
.app-dark .pos-pago-input:focus { border-color: #28a745 !important; }

/* Modal payment footer */
.app-dark .pos-modal-pago-footer {
    background: rgba(0,0,0,0.2) !important;
    border-color: rgba(255,255,255,0.08) !important;
}
/* Volver button dark mode */
.app-dark .pos-btn-secondary {
    background: rgba(255,255,255,0.08) !important;
    border-color: rgba(255,255,255,0.14) !important;
    color: #94a3b8 !important;
}
.app-dark .pos-btn-secondary:hover {
    background: rgba(255,255,255,0.14) !important;
    color: #e2e8f0 !important;
}
/* Disabled confirm button dark mode */
.app-dark button.bg-\[\#ced4da\] {
    background: rgba(255,255,255,0.08) !important;
    color: #4a5568 !important;
}


/* ── Mesa Selector Modal ── */
.pos-mapa-wrap {
    position: relative;
    width: 100%;
    padding-bottom: 84%;
    background: #0d1117;
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid rgba(255,255,255,.07);
    background-image:
        linear-gradient(rgba(255,255,255,.03) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,.03) 1px, transparent 1px);
    background-size: 40px 40px;
}
.pos-mesa-card {
    position: absolute;
    transform: translate(-50%, -50%);
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    gap: 4px; border-radius: 14px;
    border: 2px solid rgba(255,255,255,.12);
    background: rgba(255,255,255,.05);
    cursor: pointer; transition: all .2s; user-select: none;
    backdrop-filter: blur(4px); padding: 6px 8px;
}
.pos-mesa-card.libre { border-color: rgba(74,222,128,.35); background: rgba(74,222,128,.06); }
.pos-mesa-card.libre:hover { border-color: rgba(74,222,128,.7); background: rgba(74,222,128,.14); box-shadow: 0 0 20px rgba(74,222,128,.2); transform: translate(-50%,-50%) scale(1.07); }
.pos-mesa-card.ocupada { border-color: rgba(253,126,20,.55); background: rgba(253,126,20,.08); opacity: .6; cursor: not-allowed; }
.pos-mesa-card.portrait  { width: 7.2%; height: 0; padding-bottom: 15.5%; }
.pos-mesa-card.landscape { width: 14%;  height: 0; padding-bottom: 7.5%; }
.pos-mesa-card.wide      { width: 17%;  height: 0; padding-bottom: 8%; }
.pos-mesa-card.tall      { width: 7.8%; height: 0; padding-bottom: 17%; }
.pos-mesa-inner { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 2px; padding: 6px 4px; }
.pos-mesa-num  { font-size: clamp(10px,1.1vw,15px); font-weight:900; color:#e2e8f0; letter-spacing:.02em; line-height:1; }
.pos-mesa-dot  { width: clamp(5px,.5vw,7px); height: clamp(5px,.5vw,7px); border-radius:50%; margin-bottom:2px; }
.pos-mesa-sub  { font-size: clamp(7px,.75vw,9px); font-weight:700; color:rgba(253,126,20,.85); line-height:1.1; text-align:center; }
</style>

@if(!$cajaAbierta)
    <div class="w-full flex flex-col items-center justify-center min-h-[70vh]" x-data="{ modalAbrir: true }">
        <div class="bg-white rounded-[45px] shadow-2xl border border-gray-100 p-12 text-center max-w-lg">
            <div class="bg-amber-100 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-12 h-12 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
            </div>
            <h3 class="text-4xl font-black text-gray-900 mb-2 uppercase italic tracking-tighter">Turno Cerrado</h3>
            <p class="text-gray-500 mb-8 font-bold uppercase text-xs tracking-widest">Debes iniciar un nuevo turno para vender</p>
            
            <form action="{{ route('flujo.caja.abrir') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase mb-2 italic text-left ml-4">Monto Inicial en Caja ($)</label>
                    <input type="number" name="monto_inicial" step="0.01" placeholder="0.00" required 
                           class="w-full bg-gray-50 border-2 border-gray-100 rounded-2xl py-4 px-6 text-2xl font-black text-center focus:border-amber-400 focus:ring-0 transition-all">
                </div>
                <button type="submit" class="w-full bg-amber-400 hover:bg-amber-500 text-black font-black py-5 rounded-2xl shadow-lg shadow-amber-100 uppercase italic tracking-tighter transition-all active:scale-95">
                    Abrir Caja y Comenzar
                </button>
            </form>
        </div>
    </div>
@else

    <script>
        const dbPizzas = {!! json_encode($pizzas) !!};
        const dbMariscos = {!! json_encode($mariscos) !!};
        const dbBebidas = {!! json_encode($bebidas) !!}; 
        const dbDirectos = {!! json_encode($directos) !!};
        const dbPaquetes = {!! json_encode($paquetes) !!};
        const dbIngredientes = {!! json_encode($ingredientes) !!};
        const dbTamanosBase = {!! json_encode($tamanos_base) !!};
        const dbEspecialidades = {!! json_encode($especialidades_lista) !!};
        const dbCategoriasExtras = {!! json_encode($categorias_extras) !!}; 
        const dbMagnoPrice = parseFloat({!! json_encode($magno_precio) !!}); 
        const dbPreciosOrilla = {!! json_encode($precios_orilla) !!}; 
        
        let rawClientes = {!! json_encode($clientes) !!};
        const dbClientes = Array.isArray(rawClientes) ? rawClientes : Object.values(rawClientes || {});
        let rawDirs = {!! json_encode($direcciones) !!};
        const dbDirecciones = Array.isArray(rawDirs) ? rawDirs : Object.values(rawDirs || {});
    </script>


    <div class="w-full min-h-[calc(100dvh-95px)] lg:h-[calc(100vh-95px)] bg-[#f8f9fa] font-sans text-[#212529] flex flex-col max-lg:overflow-y-auto lg:overflow-hidden" x-data="posApp()">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 lg:gap-5 lg:h-full lg:min-h-0 p-3 lg:p-4">
            
            <div class="lg:col-span-8 flex flex-col gap-3 lg:h-full lg:min-h-0 py-1 lg:py-2 px-1">

                {{-- ── Accesos Rápidos ── --}}
                <div class="pos-quick-bar">
                    <div class="pos-quick-label">
                        <span class="pos-quick-dot"></span>
                        Accesos rápidos
                    </div>
                    <div class="pos-quick-scroll">
                        {{-- Paquetes --}}
                        <div class="pos-quick-tile pos-tile-paq">
                            <div class="pos-tile-icon-sm">📦</div>
                            <div class="pos-tile-body">
                                <span class="pos-tile-label">Paquetes</span>
                                <div class="flex gap-1 mt-0.5">
                                    <button @click="abrirPaquete(1)" class="pos-paq-num">1</button>
                                    <button @click="abrirPaquete(2)" class="pos-paq-num">2</button>
                                    <button @click="abrirPaquete(3)" class="pos-paq-num">3</button>
                                </div>
                            </div>
                        </div>

                        <button @click="abrirMagnoGeneral(); openExtras = false" class="pos-quick-tile pos-tile-magno">
                            <div class="pos-tile-icon">🏆</div>
                            <div class="pos-tile-text">
                                <span class="pos-tile-label">Magno</span>
                            </div>
                        </button>

                        <button @click="abrirRectangularGeneral()" :class="modalRectangular ? 'pos-tile-active' : ''" class="pos-quick-tile pos-tile-rect">
                            <div class="pos-tile-icon">🟧</div>
                            <div class="pos-tile-text">
                                <span class="pos-tile-label">Rectangular</span>
                            </div>
                        </button>

                        <button @click="abrirBarraGeneral()" :class="modalBarra ? 'pos-tile-active' : ''" class="pos-quick-tile pos-tile-barra">
                            <div class="pos-tile-icon">🍕</div>
                            <div class="pos-tile-text">
                                <span class="pos-tile-label">Barra</span>
                            </div>
                        </button>

                        <button @click="abrirModalIngredientes()" class="pos-quick-tile pos-tile-ing">
                            <div class="pos-tile-icon">🧂</div>
                            <div class="pos-tile-text">
                                <span class="pos-tile-label">Por Ing.</span>
                                <span class="pos-tile-sub">A tu gusto</span>
                            </div>
                        </button>

                        <button @click="modalMitades = true; mitSel = []; mitTam = null; showIngs = false; tempIngs = [];"
                                :class="modalMitades ? 'pos-tile-active' : ''" class="pos-quick-tile pos-tile-mitad">
                            <div class="pos-tile-icon">⚡</div>
                            <div class="pos-tile-text">
                                <span class="pos-tile-label">Mitad y Mitad</span>
                                <span class="pos-tile-sub">2 sabores</span>
                            </div>
                        </button>
                    </div>
                </div>

                {{-- ── Buscador + Categorías ── --}}
                <div class="pos-search-section rounded-2xl border border-slate-200/50 p-3 flex flex-col gap-3 shrink-0">

                    {{-- Buscador --}}
                    <div class="pos-search-wrap">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 pointer-events-none">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </span>
                        <input type="text" x-model="search" placeholder="Buscar producto..." class="pos-search-input">
                        <button x-show="search.length > 0" @click="search = ''" x-cloak
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-700 transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    {{-- Pills de categoría --}}
                    <div class="flex gap-1.5 overflow-x-auto pb-0.5" style="scrollbar-width:none;">
                        <button @click="cat = 12; view = 'pizzas'"
                                :class="cat === 12 ? 'pos-cat-pill pos-cat-pill-active' : 'pos-cat-pill pos-cat-pill-inactive'">
                            🍕 Pizzas
                        </button>
                        <button @click="cat = 2; view = 'pizzas'"
                                :class="cat === 2 ? 'pos-cat-pill pos-cat-pill-active pos-cat-pill-active-mariscos' : 'pos-cat-pill pos-cat-pill-inactive'">
                            🦐 Mariscos
                        </button>

                        <template x-for="catEx in dbCategoriasExtras" :key="catEx.id_cat">
                            <button @click="cat = parseInt(catEx.id_cat); view = 'otros'; openExtras = false;"
                                    :class="cat === parseInt(catEx.id_cat) ? 'pos-cat-pill pos-cat-pill-active pos-cat-pill-active-snack' : 'pos-cat-pill pos-cat-pill-inactive'"
                                    x-text="getCatIcon(catEx.descripcion)">
                            </button>
                        </template>

                        <button @click="cat = 1; view = 'bebidas'"
                                :class="cat === 1 ? 'pos-cat-pill pos-cat-pill-active pos-cat-pill-active-bebidas' : 'pos-cat-pill pos-cat-pill-inactive'">
                            🥤 Bebidas
                        </button>
                    </div>
                </div>


                <div class="max-lg:h-auto lg:flex-1 overflow-y-auto scrollbar-hide pb-6 pt-2">

                    {{-- PIZZAS --}}
                    <div x-show="view === 'pizzas'" class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-3 content-start pr-1">
                        <template x-for="p in getListaTamanos()" :key="p.nombre">
                            <button @click="abrirOpciones(p)"
                                    class="pos-product-card pos-card-pizza relative bg-white border border-amber-200/60 p-4 pt-6 flex flex-col justify-between text-left min-h-[130px] shadow-sm hover:border-amber-400 group overflow-hidden">
                                <div class="pos-card-emoji">🍕</div>
                                <span class="font-black text-[#212529] text-[14px] sm:text-[15px] leading-tight uppercase pr-1 relative z-10" x-text="p.nombre"></span>
                                <div class="mt-auto pt-3 flex items-center justify-between relative z-10">
                                    <span class="text-[11px] font-black text-amber-600 uppercase tracking-wide">Ver opciones</span>
                                    <span class="pos-add-btn bg-gradient-to-br from-[#ffc107] to-[#fd7e14] text-white shadow-md group-hover:shadow-lg">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"/></svg>
                                    </span>
                                </div>
                            </button>
                        </template>
                    </div>

                    {{-- BEBIDAS --}}
                    <div x-show="view === 'bebidas'" class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-3 content-start pr-1" x-cloak>
                        <template x-for="b in getListaBebidas()" :key="'beb_'+b.nombre">
                            <button @click="abrirBebida(b)"
                                    class="pos-product-card pos-card-bebida relative bg-white border border-cyan-200/60 p-4 pt-6 flex flex-col justify-between text-left min-h-[130px] shadow-sm hover:border-cyan-400 group overflow-hidden">
                                <div class="pos-card-emoji">🥤</div>
                                <span class="font-black text-[#212529] text-[14px] sm:text-[15px] leading-tight uppercase pr-1 relative z-10" x-text="b.nombre"></span>
                                <div class="mt-auto pt-3 flex items-center justify-between relative z-10">
                                    <span class="text-[11px] font-black text-cyan-600 uppercase tracking-wide">Elegir tamaño</span>
                                    <span class="pos-add-btn bg-gradient-to-br from-cyan-400 to-[#17a2b8] text-white shadow-md group-hover:shadow-lg">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"/></svg>
                                    </span>
                                </div>
                            </button>
                        </template>
                    </div>

                    {{-- DIRECTOS (Snacks, hamburguesas, alitas, etc.) --}}
                    <div x-show="view === 'otros'" class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-3 content-start pr-1" x-cloak>
                        <template x-for="p in getListaDirectos()" :key="p.id">
                            <button @click="addDirecto(p, $event)"
                                    class="pos-product-card pos-card-directo relative bg-white border border-violet-200/60 p-4 pt-6 flex flex-col justify-between text-left min-h-[130px] shadow-sm hover:border-violet-400 group overflow-hidden">
                                <div class="pos-card-emoji" x-text="getDirectoEmoji(cat)"></div>
                                <span class="font-black text-[#212529] text-[14px] sm:text-[15px] leading-tight uppercase pr-1 relative z-10" x-text="p.nombre"></span>
                                <div class="mt-auto pt-3 flex items-center justify-between relative z-10">
                                    <span class="pos-price-tag" x-text="'$' + parseFloat(p.precio).toFixed(2)"></span>
                                    <span class="pos-add-btn bg-gradient-to-br from-violet-400 to-violet-600 text-white shadow-md group-hover:shadow-lg">+</span>
                                </div>
                            </button>
                        </template>
                    </div>
                </div>
            </div>


            <div x-ref="cartPanel" class="pos-cart-panel lg:col-span-4 bg-white rounded-3xl shadow-xl border border-gray-100/80 flex flex-col lg:h-full lg:min-h-0 max-lg:mt-4 pb-20 lg:pb-0 overflow-hidden">
                <div class="h-1.5 bg-gradient-to-r from-[#fd7e14] to-[#ffc107] shrink-0"></div>

                <div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center shrink-0">
                    <div>
                        <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-0.5">Mesa / Orden</p>
                        <h2 class="text-[22px] font-black text-[#212529] leading-none flex items-center gap-2">
                            <span x-text="id_venta_edit ? 'Editando #' + id_venta_edit : 'Pedido Actual'"></span>
                            <span x-show="id_venta_edit" x-cloak class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                        </h2>
                        <p x-show="cartGroups.length === 0" class="text-[#6c757d] text-[12px] mt-1">Toca un producto para empezar</p>
                    </div>
                    <div x-show="cartGroups.length > 0" x-cloak
                         class="relative w-11 h-11 rounded-2xl bg-gradient-to-br from-[#fd7e14] to-[#e36b0c] text-white flex items-center justify-center font-black text-[15px] shadow-lg shadow-orange-500/30">
                        <span x-text="cart.reduce((s,i) => s + i.qty, 0)"></span>
                        <span class="absolute -top-1 -right-1 w-3 h-3 bg-green-400 rounded-full border-2 border-white animate-pulse"></span>
                    </div>
                </div>


                <div class="pos-cart-items-bg max-lg:max-h-[50vh] lg:flex-1 overflow-y-auto px-5 py-4 space-y-4 scrollbar-hide bg-[#f8f9fa]">

                    {{-- Empty state --}}
                    <div x-show="cartGroups.length === 0" x-cloak class="pos-empty-cart">
                        <div class="pos-empty-emoji mb-4">🛒</div>
                        <p class="text-[#212529] text-[16px] font-black mb-1">Tu pedido está vacío</p>
                        <p class="text-[#6c757d] text-[13px] font-semibold mb-5">Elige productos del menú para empezar</p>
                        <div class="flex flex-wrap items-center justify-center gap-2 text-[11px] font-black uppercase tracking-wider">
                            <span class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-700">🍕 Pizzas</span>
                            <span class="px-2.5 py-1 rounded-full bg-rose-100 text-rose-700">🍗 Alitas</span>
                            <span class="px-2.5 py-1 rounded-full bg-cyan-100 text-cyan-700">🥤 Bebidas</span>
                        </div>
                    </div>

                    <template x-for="(group, gIdx) in cartGroups" :key="group.id_grupo">
                        <div>
                            <template x-if="group.type === 'pizza_pair'">
                                <div class="bg-white border-2 rounded-xl shadow-sm mb-4 overflow-hidden" :style="pizzaPairShellStyle(group)">
                                    <div class="px-4 py-2.5 flex justify-between items-center" :style="pizzaPairHeaderStyle(group)">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-5 h-5" :style="pizzaPairHeaderTextStyle(group)" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                            <h3 class="font-black text-[14px]" :style="pizzaPairHeaderTextStyle(group)" x-text="pizzaPairHeaderLabel(group)"></h3>
                                        </div>
                                        <button @click="eliminarGrupo(group)" class="p-1.5 rounded-md transition-colors" :style="pizzaPairDeleteStyle(group)" title="Borrar grupo completo">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </div>
                                    
                                    <div class="p-3 space-y-3">
                                        <template x-for="(p, idx) in group.items" :key="p.item.unique_key">
                                            <div class="relative border border-gray-200 bg-white rounded-lg p-3 shadow-[0_2px_4px_rgba(0,0,0,0.02)]">
                                                <div class="flex justify-between items-start mb-3">
                                                    <div class="pr-8 flex items-center gap-2">
                                                        <h4 class="font-black text-[#212529] text-[15px] leading-tight" x-text="p.item.variante || p.item.nombre_base"></h4>
                                                        <span x-show="p.item.is_old" class="pos-sent-badge text-[10px] bg-gray-200 text-gray-500 px-1.5 py-0.5 rounded font-bold uppercase tracking-wider border border-transparent">Enviado</span>
                                                    </div>
                                                    <button @click="eliminarItemByUid(p.item.uid)" class="text-gray-400 hover:text-red-500 bg-gray-50 hover:bg-red-50 p-1.5 rounded transition-colors absolute right-3 top-3">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                    </button>
                                                </div>
                                                <div class="flex justify-between items-center pt-2.5 border-t border-gray-100">
                                                    <label class="flex items-center gap-2 text-[13px] font-bold text-gray-600 cursor-pointer hover:text-[#fd7e14] transition-colors">
                                                        <input type="checkbox" :checked="p.item.orilla_queso" @change="toggleOrilla(p.item.uid, $event.target.checked)" class="pos-cart-check rounded border-gray-300 text-[#fd7e14] focus:ring-[#fd7e14] w-4 h-4">
                                                        Orilla Queso <span class="text-[#fd7e14]" x-text="'+$' + p.item.precio_orilla"></span>
                                                    </label>
                                                    <span class="text-[16px] font-black text-[#212529]" x-text="'$' + p.item.precioFinal.toFixed(2)"></span>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                    <div class="px-4 py-3 bg-gray-50 text-right border-t border-gray-200">
                                        <span class="text-gray-500 text-[12px] font-bold uppercase mr-2 tracking-wider">Subtotal:</span>
                                        <span class="font-black text-[#212529] text-[20px]" x-text="'$' + group.subtotal.toFixed(2)"></span>
                                    </div>
                                </div>
                            </template>

                            <template x-if="group.type === 'normal'">
                                <div class="bg-white border-2 rounded-xl shadow-sm mb-4 overflow-hidden" :style="cartItemShellStyle(group.item)">
                                    <div class="px-4 py-2.5 flex justify-between items-center" :style="cartItemHeaderStyle(group.item)">
                                        <div class="flex items-center gap-2 min-w-0" :style="cartItemHeaderTextStyle(group.item)">
                                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                            <h3 class="font-black text-[14px] leading-tight truncate" x-text="cartItemHeaderLabel(group.item)"></h3>
                                        </div>
                                        <button @click="eliminarItemByUid(group.item.uid)" class="p-1.5 rounded-md transition-colors" :style="cartItemDeleteStyle(group.item)" title="Borrar producto">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 10-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                                        </button>
                                    </div>

                                    <div class="p-3 space-y-3 bg-white">
                                        <div class="relative border border-gray-200 bg-white rounded-lg p-3 shadow-[0_2px_4px_rgba(0,0,0,0.02)]">
                                            <div class="flex items-center gap-3 mb-2">
                                                <div class="pos-qty-control flex items-center bg-[#e9ecef] rounded border border-gray-200">
                                                    <button @click="group.item.qty > 1 ? updateNormalQty(group.item, -1) : null" class="pos-qty-button w-7 h-7 font-bold text-[#495057] hover:bg-gray-300 flex items-center justify-center">-</button>
                                                    <span class="pos-qty-value w-8 h-7 flex justify-center items-center font-bold text-[#212529] bg-white border-x border-gray-200 text-[13px]" x-text="group.item.qty"></span>
                                                    <button @click="updateNormalQty(group.item, 1)" class="pos-qty-button w-7 h-7 font-bold text-[#495057] hover:bg-gray-300 flex items-center justify-center">+</button>
                                                </div>
                                                <span class="text-[12px] text-[#6c757d] font-medium" x-text="'| Base: $' + parseFloat(group.item.precioBase).toFixed(2)"></span>
                                                <span x-show="group.item.is_old" class="pos-sent-badge text-[10px] bg-gray-200 text-gray-500 px-1.5 py-0.5 rounded font-bold uppercase tracking-wider ml-1 border border-transparent">Enviado</span>
                                            </div>

                                            <div x-show="group.item.variante" class="bg-[#f8f9fa] border border-gray-200 rounded-[6px] p-2 mt-2">
                                                <span class="text-[12px] text-[#495057] block font-bold whitespace-pre-wrap" x-text="group.item.variante"></span>
                                            </div>

                                            <template x-if="group.item.is_magno || group.item.col === 'id_rec' || group.item.col === 'id_barr'">
                                                <label class="flex items-center gap-2 text-[12px] text-[#495057] cursor-pointer mt-2 w-max bg-white px-2 py-1 rounded border border-gray-200 shadow-sm hover:bg-gray-50">
                                                    <input type="checkbox" x-model="group.item.orilla_queso" @change="if(group.item.orilla_queso) fixPrecioOrilla(group.item); if(group.item.is_old) group.item.is_old = false; recalc()" class="pos-cart-check rounded border-gray-300 text-[#fd7e14] focus:ring-[#fd7e14] w-3.5 h-3.5">Orilla de queso <span class="font-bold text-[#fd7e14]" x-text="'+$' + (group.item.precio_orilla || dbPreciosOrilla.familiar)"></span>
                                                </label>
                                            </template>

                                            <template x-if="group.item.refresco_600 !== undefined">
                                                <label class="flex items-center gap-2 text-[12px] text-[#495057] cursor-pointer mt-2 w-max bg-white px-2 py-1 rounded border border-gray-200 shadow-sm hover:bg-gray-50">
                                                    <input type="checkbox" x-model="group.item.refresco_600" @change="if(group.item.is_old) group.item.is_old = false; recalc()" class="pos-cart-check rounded border-gray-300 text-[#17a2b8] focus:ring-[#17a2b8] w-3.5 h-3.5">+600ml <span class="font-bold text-[#17a2b8]">+$10</span>
                                                </label>
                                            </template>

                                            <template x-if="group.item.tipo === 'paq'">
                                                <div class="mt-2 bg-[#f8f9fa] p-2.5 rounded-[8px] border border-gray-200 shadow-inner">
                                                    <span class="text-[11px] font-black text-gray-500 uppercase tracking-widest block mb-2">Elegir Orilla Rellena (+$<span x-text="group.item.precio_orilla"></span>)</span>
                                                    <div class="space-y-1.5">
                                                        <template x-for="(pz, pIdx) in group.item.pizzas_paq" :key="pIdx">
                                                            <label class="flex items-center gap-2 text-[12px] font-bold text-gray-700 cursor-pointer bg-white px-2.5 py-2 rounded shadow-sm border border-gray-100 hover:border-amber-400 transition-colors">
                                                                <input type="checkbox" x-model="pz.orilla" @change="recalcPaqOrillas(group.item)" class="pos-cart-check rounded border-gray-300 text-[#fd7e14] focus:ring-[#fd7e14] w-4 h-4">
                                                                <span x-text="pz.nombre"></span>
                                                            </label>
                                                        </template>
                                                    </div>
                                                    <div x-show="group.item.extra_paq" class="mt-2 pt-2 border-t border-gray-200 text-[12px] font-bold text-slate-700 px-1">
                                                        <span class="text-amber-500 mr-1">+</span> <span x-text="group.item.extra_paq"></span>
                                                    </div>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                    <div class="px-4 py-3 bg-gray-50 text-right border-t border-gray-200">
                                        <span class="text-gray-500 text-[12px] font-bold uppercase mr-2 tracking-wider">Subtotal:</span>
                                        <span class="font-black text-[#212529] text-[20px]" x-text="'$' + group.subtotal.toFixed(2)"></span>
                                    </div>
                                </div>
                            </template>

                        </div>
                    </template>
                </div>


                <div
                    class="p-4 border-t border-gray-100 bg-white lg:rounded-b-3xl shadow-[0_-4px_14px_-1px_rgba(0,0,0,0.16)] shrink-0 max-lg:fixed max-lg:bottom-0 max-lg:left-0 max-lg:w-full max-lg:z-40 max-lg:pb-[calc(1rem+env(safe-area-inset-bottom,0px))] max-lg:rounded-t-[18px] max-lg:transition-transform max-lg:duration-300 max-lg:ease-out"
                    :class="mobilePayOpen ? 'max-lg:translate-y-0' : 'max-lg:translate-y-[calc(100%-76px)]'"
                    @touchstart.passive="mobilePayTouchStartY = $event.touches[0].clientY"
                    @touchend.passive="let mobilePayDiff = mobilePayTouchStartY - $event.changedTouches[0].clientY; if (mobilePayDiff > 35) mobilePayOpen = true; if (mobilePayDiff < -35) { mobilePayOpen = false; openServicio = false; }"
                >
                    <button type="button" @click="mobilePayOpen = !mobilePayOpen; if(!mobilePayOpen) openServicio = false" class="lg:hidden w-full flex justify-center pb-3 -mt-1" aria-label="Mostrar u ocultar panel de pago">
                        <span class="w-12 h-1.5 rounded-full bg-gray-300"></span>
                    </button>

                    {{-- Total --}}
                    <div x-ref="payTarget" class="max-lg:min-h-[36px]" @click="mobilePayOpen = true">
                        <div class="pos-total-hero w-full cursor-pointer">
                            <div class="lbl-wrap">
                                <span class="lbl">Total a cobrar</span>
                                <span class="lbl2">Total</span>
                            </div>
                            <span class="amount" x-text="'$' + getGranTotal().toFixed(2)"></span>
                        </div>
                    </div>

                    {{-- Botón comentarios --}}
                    <button @click="modalComentarios = true"
                            class="w-full bg-[#f8f9fa] border border-gray-200 hover:bg-[#e9ecef] text-[#495057] py-2.5 rounded-xl font-bold text-[13px] flex justify-center items-center gap-2 mb-3 transition-colors">
                        <svg class="w-4 h-4 text-[#6c757d]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        Agregar comentarios
                    </button>

                    {{-- Inputs mesa / nombre --}}
                    <div class="mb-3 h-10 flex gap-2" x-show="servicio === 1 || servicio === 2" x-cloak>
                        <button x-show="servicio === 1" type="button"
                                @click="abrirSelectorMesa()"
                                class="w-1/3 h-full bg-white border-2 rounded-xl px-3 text-[13px] font-black transition-all shadow-sm flex items-center justify-center gap-1.5 shrink-0"
                                :class="mesa ? 'border-[#fd7e14] text-[#fd7e14]' : 'border-gray-300 text-gray-400 hover:border-[#fd7e14] hover:text-[#fd7e14]'">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
                            <span x-text="mesa ? 'Mesa ' + mesa : 'Mesa'"></span>
                        </button>
                        <input type="text" x-model="nombreClienteMesa" :class="servicio === 1 ? 'w-2/3' : 'w-full'" placeholder="Nombre del cliente *" class="h-full bg-white border border-gray-300 rounded-xl py-2 px-3 text-[14px] font-bold focus:outline-none focus:border-[#fd7e14] shadow-sm">
                    </div>

                    {{-- Selector servicio + Enviar Orden --}}
                    <div class="flex h-[50px] relative gap-2">
                        {{-- Botón selector --}}
                        <button @click="openServicio = !openServicio"
                                class="h-full bg-[#fd7e14] hover:bg-[#e36b0c] text-white font-bold text-[13px] flex justify-between items-center px-4 rounded-xl border-none transition-colors shadow-sm w-[46%] shrink-0">
                            <div class="flex items-center gap-2">
                                <svg x-show="servicio === 3" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                                <svg x-show="servicio === 1" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <svg x-show="servicio === 2" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                <svg x-show="servicio === 4" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                <span x-text="nomServicio()"></span>
                            </div>
                            <svg class="w-3.5 h-3.5 transition-transform shrink-0" :class="openServicio ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                        </button>

                        {{-- Dropdown servicio --}}
                        <div x-show="openServicio" @click.away="openServicio = false" x-cloak
                             class="absolute bottom-full left-0 w-[240px] mb-2 bg-white border border-gray-200 rounded-2xl shadow-2xl z-50 py-1 overflow-hidden">
                            <button @click="servicio = 3; openServicio = false" class="w-full text-left px-5 py-3 text-[14px] flex items-center gap-3 transition-colors border-b border-gray-100" :class="servicio === 3 ? 'text-[#fd7e14] font-black bg-orange-50' : 'text-[#495057] font-bold hover:bg-gray-50'">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                                A Domicilio
                            </button>
                            <button @click="servicio = 1; openServicio = false" class="w-full text-left px-5 py-3 text-[14px] flex items-center gap-3 transition-colors border-b border-gray-100" :class="servicio === 1 ? 'text-[#fd7e14] font-black bg-orange-50' : 'text-[#495057] font-bold hover:bg-gray-50'">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Comer Aquí
                            </button>
                            <button @click="servicio = 2; openServicio = false" class="w-full text-left px-5 py-3 text-[14px] flex items-center gap-3 transition-colors border-b border-gray-100" :class="servicio === 2 ? 'text-[#fd7e14] font-black bg-orange-50' : 'text-[#495057] font-bold hover:bg-gray-50'">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                Para Llevar
                            </button>
                            <button @click="servicio = 4; openServicio = false" class="w-full text-left px-5 py-3 text-[14px] flex items-center gap-3 transition-colors" :class="servicio === 4 ? 'text-[#17a2b8] font-black bg-cyan-50' : 'text-[#495057] font-bold hover:bg-gray-50'">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                Pedido Especial
                            </button>
                        </div>

                        {{-- Botón Enviar Orden --}}
                        <button @click="procesarOrden()"
                                :disabled="cart.length === 0 || isProcessing"
                                :class="(cart.length === 0 || isProcessing)
                                    ? 'bg-[#fd7e14]/40 text-white cursor-not-allowed'
                                    : (servicio === 4
                                        ? 'bg-[#17a2b8] hover:bg-[#138496] text-white shadow-lg shadow-cyan-500/30'
                                        : 'pos-enviar-btn text-white shadow-lg shadow-orange-500/40')"
                                class="relative flex-1 h-full font-black text-[15px] rounded-xl transition-all active:scale-[0.98]">
                            <span class="relative z-10 flex items-center justify-center gap-2">
                                <template x-if="!isProcessing && cart.length > 0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 5l7 7-7 7M5 12h14"/></svg>
                                </template>
                                <span x-text="isProcessing ? 'Enviando...' : (id_venta_edit ? 'Guardar Cambios' : (servicio === 4 ? 'Programar Especial' : 'Enviar Orden'))"></span>
                            </span>
                        </button>
                    </div>
            </div>
        </div>

        {{-- MODALES DE PRODUCTOS OCULTOS --}}
        
        <div x-show="modalComentarios" x-cloak class="fixed inset-0 bg-black/40 z-[100] flex items-center justify-center p-4 backdrop-blur-sm">
            <div class="bg-white rounded-xl shadow-2xl w-[400px] flex flex-col overflow-hidden" @click.away="modalComentarios = false">
                <div class="p-5 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                    <h2 class="text-[18px] font-bold text-[#212529]">Comentarios del Pedido</h2>
                    <button @click="modalComentarios = false" class="text-gray-400 hover:text-black font-bold text-xl">&times;</button>
                </div>
                <div class="p-5 bg-white">
                    <textarea x-model="comentariosGeneralesTemp" rows="4" placeholder="Ej. Sin cebolla, extra servilletas..." class="w-full border border-gray-300 rounded-[8px] p-3 text-[14px] focus:outline-none focus:border-[#fd7e14]"></textarea>
                </div>
                <div class="p-5 bg-gray-50 border-t border-gray-100 flex justify-end gap-3">
                    <button @click="modalComentarios = false" class="px-4 py-2 bg-white border border-gray-300 rounded text-gray-600 font-bold">Cancelar</button>
                    <button @click="guardarComentarios()" class="px-4 py-2 bg-[#fd7e14] text-white rounded font-bold shadow-sm">Guardar</button>
                </div>
            </div>
        </div>



        <div x-show="modalOpc" x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-6"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-180"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 translate-y-8"
             class="pos-modal-overlay fixed inset-0 bg-black/40 z-[100] flex items-center justify-center p-4 backdrop-blur-sm">
            <div class="pos-modal-panel pos-options-modal-panel bg-white rounded-[2rem] shadow-2xl w-full max-w-sm flex flex-col overflow-hidden" @click.away="modalOpc = false">
                {{-- Header estilo Mr. Feg --}}
                <div class="pos-options-modal-header px-6 pt-6 pb-4 border-b border-slate-100 flex justify-between items-start">
                    <div>
                        <h2 class="pos-options-modal-title text-xl font-black text-slate-800 tracking-tight" x-text="opcItem?.nombre"></h2>
                        <p class="text-[10px] font-black text-[#fd7e14] uppercase tracking-widest mt-0.5">Selecciona el tamaño</p>
                    </div>
                    <button @click="modalOpc = false" class="pos-pressable w-9 h-9 flex items-center justify-center rounded-xl bg-slate-100 hover:bg-rose-50 text-slate-400 hover:text-rose-500 border border-slate-200 transition-all ml-3 shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="pos-options-modal-body p-5 space-y-2.5 max-h-[60vh] overflow-y-auto scrollbar-hide">
                    <template x-for="t in opcItem?.tamanos" :key="t.id">
                        <button @click="addOpc(t, $event)" class="pos-choice-card pos-size-option w-full flex justify-between items-center bg-white border border-slate-200 rounded-2xl px-5 py-4 hover:border-[#fd7e14] hover:ring-2 hover:ring-[#fd7e14]/20 hover:shadow-sm transition-all active:scale-[0.98] outline-none">
                            <span class="font-bold text-slate-800 text-[15px]" x-text="cleanSize(t.tamano)"></span>
                            <span class="font-black text-[#fd7e14] text-[16px]" x-text="'$' + parseFloat(t.precio).toFixed(2)"></span>
                        </button>
                    </template>
                </div>
            </div>
        </div>

        <div x-show="modalBebida" x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-6"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-180"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 translate-y-8"
             class="pos-modal-overlay fixed inset-0 bg-black/40 z-[100] flex items-center justify-center p-4 backdrop-blur-sm">
            <div class="pos-modal-panel bg-white rounded-[2rem] shadow-2xl w-full max-w-sm flex flex-col overflow-hidden" @click.away="modalBebida = false">
                <div class="px-6 pt-6 pb-4 border-b border-slate-100 flex justify-between items-start">
                    <div>
                        <h2 class="text-xl font-black text-slate-800 tracking-tight" x-text="bebidaItem?.nombre"></h2>
                        <p class="text-[10px] font-black text-[#17a2b8] uppercase tracking-widest mt-0.5">Selecciona el tamaño</p>
                    </div>
                    <button @click="modalBebida = false" class="pos-pressable w-9 h-9 flex items-center justify-center rounded-xl bg-slate-100 hover:bg-rose-50 text-slate-400 hover:text-rose-500 border border-slate-200 transition-all ml-3 shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="p-5 space-y-2.5 max-h-[60vh] overflow-y-auto scrollbar-hide">
                    <template x-for="opc in bebidaItem?.opciones" :key="opc.id">
                        <button @click="addBebida(opc, $event)" class="pos-choice-card w-full flex justify-between items-center bg-white border border-slate-200 rounded-2xl px-5 py-4 hover:border-[#17a2b8] hover:ring-2 hover:ring-[#17a2b8]/20 hover:shadow-sm transition-all active:scale-[0.98] outline-none">
                            <span class="font-bold text-slate-800 text-[15px]" x-text="opc.tamano"></span>
                            <span class="font-black text-[#17a2b8] text-[16px]" x-text="'$' + parseFloat(opc.precio).toFixed(2)"></span>
                        </button>
                    </template>
                </div>
            </div>
        </div>

        {{-- MODAL MAGNO CON INGREDIENTES --}}

        <div x-show="modalMagno" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-6" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-180" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-8" class="fixed inset-0 bg-black/40 z-[100] flex items-center justify-center p-4 backdrop-blur-sm">
            <div class="bg-white rounded-xl shadow-2xl w-[700px] flex flex-col h-[85vh] overflow-hidden" @click.away="modalMagno = false">
                <div
                    class="mobile-sheet-header bg-[#212529] p-5 flex justify-between items-center text-white"
                    @touchstart.passive="productModalTouchStartY = $event.touches[0].clientY"
                    @touchend.passive="if (($event.changedTouches[0].clientY - productModalTouchStartY) > 45) modalMagno = false"
                >

                    <h2 class="text-xl font-bold flex items-center gap-2">Magno</h2>
                    <button @click="modalMagno = false" class="hover:text-gray-300 font-bold text-2xl leading-none">&times;</button>
                </div>
                <div class="flex flex-col md:flex-row flex-1 overflow-hidden">
                    <div class="w-full md:w-[60%] p-6 overflow-y-auto border-r border-gray-100 space-y-6 bg-[#f8f9fa] scrollbar-hide flex flex-col">
                        <div class="grid grid-cols-2 gap-2 shrink-0">
                            <template x-for="i in 2">
                                <div class="border-2 rounded-[8px] p-3 text-center transition-all h-[60px] flex items-center justify-center relative" 
                                     :class="magnoSel[i-1] ? 'border-[#212529] bg-gray-100' : 'border-dashed border-gray-300 bg-white'">
                                    <template x-if="magnoSel[i-1]">
                                        <div class="w-full flex justify-between items-center px-1">
                                            <span class="text-[12px] font-bold text-[#212529] truncate" x-text="magnoSel[i-1]"></span>
                                            <button @click="removeMagnoEsp(i-1)" class="text-red-500 font-bold ml-1">&times;</button>
                                        </div>
                                    </template>
                                </div>
                            </template>
                        </div>
                        
                        <div class="flex-1 flex flex-col min-h-0 pt-4">
                            <div class="mb-3 flex rounded-md overflow-hidden border border-gray-300 bg-white shrink-0">
                                <button @click="showIngs = false" :class="!showIngs ? 'bg-[#212529] text-white font-bold' : 'text-gray-600'" class="flex-1 py-1.5 text-[12px] transition-colors">Especialidades</button>
                                <button @click="showIngs = true" :class="showIngs ? 'bg-[#212529] text-white font-bold' : 'text-gray-600'" class="flex-1 py-1.5 text-[12px] transition-colors">Por Ingrediente</button>
                            </div>
                            
                            <div x-show="!showIngs" class="grid grid-cols-2 gap-2 overflow-y-auto pr-1 scrollbar-hide pb-2">
                                <template x-for="esp in dbEspecialidades" :key="esp.id_esp">
                                    <button @click="addMagnoEsp(esp.nombre)" :disabled="magnoSel.length >= 2" class="pos-choice-card border rounded-[8px] p-2.5 text-[12px] font-bold text-left bg-white text-gray-700 hover:border-black disabled:opacity-50 transition-colors" x-text="esp.nombre"></button>
                                </template>
                            </div>
                            
                            <div x-show="showIngs" x-cloak class="flex flex-col h-full overflow-hidden">
                                <div class="grid grid-cols-2 gap-1.5 overflow-y-auto pr-1 mb-2 flex-1 scrollbar-hide">
                                    <template x-for="ing in dbIngredientes" :key="ing.id_ingrediente">
                                        <label class="flex items-center gap-1.5 cursor-pointer text-[11px] font-bold text-gray-600 p-1.5 border border-gray-100 rounded hover:bg-gray-50 bg-white transition-colors">
                                            <input type="checkbox" :value="ing.ingrediente" x-model="tempIngs" class="w-3.5 h-3.5 text-black rounded border-gray-300 focus:ring-black">
                                            <span x-text="ing.ingrediente" class="truncate leading-tight"></span>
                                        </label>
                                    </template>
                                </div>
                                <button @click="if(tempIngs.length > 0) { addMagnoEsp(tempIngs.join(', ')); tempIngs=[]; showIngs=false; }" :disabled="tempIngs.length === 0 || magnoSel.length >= 2" class="pos-pressable w-full bg-[#212529] hover:bg-black text-white font-bold py-2 rounded-[6px] text-[12px] disabled:opacity-50 transition-colors shadow-sm shrink-0">
                                    Añadir Personalizada
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="w-full md:w-[40%] bg-white p-6 flex flex-col justify-between">
                        <div>
                            <h3 class="text-[18px] font-black text-black border-b border-gray-200 pb-3 mb-5">Resumen Magno</h3>
                            <div class="bg-gray-50 border border-gray-200 rounded-[8px] p-4 text-[13px] font-bold text-gray-700 whitespace-pre-wrap leading-relaxed" x-text="formatearMagnoPreview()"></div>
                            <div class="mt-3 bg-gray-50 border border-gray-200 px-3 py-2 rounded font-bold text-[12px] text-gray-700 flex items-center gap-2">
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                Incluye 1 Refresco de 2L
                            </div>
                        </div>
                        <div class="mt-6 text-center">
                            <div class="flex justify-between items-end mb-4">
                                <span class="text-gray-500 text-[14px] font-bold">Total</span>
                                <span class="font-black text-[#28a745] text-[26px] leading-none" x-text="'$' + (magnoItem ? parseFloat(magnoItem.precio).toFixed(2) : '0.00')"></span>
                            </div>
                            <button @click="addMagno($event)" :disabled="magnoSel.length !== 2" :class="magnoSel.length !== 2 ? 'bg-[#ced4da] text-gray-500 cursor-not-allowed' : 'bg-[#212529] text-white hover:bg-black'" class="pos-pressable w-full font-bold py-3.5 rounded-[8px] text-[14px] transition-all mb-2">Añadir al Carrito</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- MODAL RECTANGULAR CON INGREDIENTES --}}

        <div x-show="modalRectangular" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-6" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-180" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-8" class="fixed inset-0 bg-black/40 z-[100] flex items-center justify-center p-4 backdrop-blur-sm">
            <div class="bg-white rounded-xl shadow-2xl w-[700px] flex flex-col h-[85vh] overflow-hidden" @click.away="modalRectangular = false">
                <div
                    class="mobile-sheet-header bg-[#fd7e14] p-5 flex justify-between items-center text-white"
                    @touchstart.passive="productModalTouchStartY = $event.touches[0].clientY"
                    @touchend.passive="if (($event.changedTouches[0].clientY - productModalTouchStartY) > 45) modalRectangular = false"
                >

                    <h2 class="text-xl font-bold">Pizza Rectangular (4 Cuartos)</h2>
                    <button @click="modalRectangular = false" class="hover:text-gray-200 font-bold text-2xl leading-none">&times;</button>
                </div>
                <div class="flex flex-col md:flex-row flex-1 overflow-hidden">
                    <div class="w-full md:w-[60%] p-6 overflow-y-auto border-r border-gray-100 bg-[#f8f9fa] scrollbar-hide flex flex-col">
                        <div class="grid grid-cols-2 gap-2 shrink-0">
                            <template x-for="i in 4">
                                <div class="border-2 rounded-[8px] p-3 text-center transition-all h-[60px] flex items-center justify-center relative" :class="rectSel[i-1] ? 'border-[#fd7e14] bg-orange-50' : 'border-dashed border-gray-300 bg-white'">
                                    <template x-if="rectSel[i-1]">
                                        <div class="w-full flex justify-between items-center px-1">
                                            <span class="text-[12px] font-bold text-[#fd7e14] truncate" x-text="rectSel[i-1]"></span>
                                            <button @click="removeRectEsp(i-1)" class="text-red-500 font-bold ml-1">&times;</button>
                                        </div>
                                    </template>
                                </div>
                            </template>
                        </div>

                        <div class="flex-1 flex flex-col min-h-0 pt-4">
                            <div class="mb-3 flex rounded-md overflow-hidden border border-gray-300 bg-white shrink-0">
                                <button @click="showIngs = false" :class="!showIngs ? 'bg-[#fd7e14] text-white font-bold' : 'text-gray-600'" class="flex-1 py-1.5 text-[12px] transition-colors">Especialidades</button>
                                <button @click="showIngs = true" :class="showIngs ? 'bg-[#fd7e14] text-white font-bold' : 'text-gray-600'" class="flex-1 py-1.5 text-[12px] transition-colors">Por Ingrediente</button>
                            </div>
                            <div x-show="!showIngs" class="grid grid-cols-2 gap-2 overflow-y-auto pr-1 scrollbar-hide pb-2">
                                <template x-for="esp in dbEspecialidades" :key="esp.id_esp">
                                    <button @click="addRectEsp(esp.nombre)" :disabled="rectSel.length >= 4" class="pos-choice-card border rounded-[8px] p-2.5 text-[12px] font-bold text-left bg-white text-gray-700 hover:border-orange-400 disabled:opacity-50 transition-colors" x-text="esp.nombre"></button>
                                </template>
                            </div>
                            <div x-show="showIngs" x-cloak class="flex flex-col h-full overflow-hidden">
                                <div class="grid grid-cols-2 gap-1.5 overflow-y-auto pr-1 mb-2 flex-1 scrollbar-hide">
                                    <template x-for="ing in dbIngredientes" :key="ing.id_ingrediente">
                                        <label class="flex items-center gap-1.5 cursor-pointer text-[11px] font-bold text-gray-600 p-1.5 border border-gray-100 rounded hover:bg-gray-50 bg-white transition-colors">
                                            <input type="checkbox" :value="ing.ingrediente" x-model="tempIngs" class="w-3.5 h-3.5 text-[#fd7e14] rounded border-gray-300 focus:ring-[#fd7e14]">
                                            <span x-text="ing.ingrediente" class="truncate leading-tight"></span>
                                        </label>
                                    </template>
                                </div>
                                <button @click="if(tempIngs.length > 0) { addRectEsp(tempIngs.join(', ')); tempIngs=[]; showIngs=false; }" :disabled="tempIngs.length === 0 || rectSel.length >= 4" class="pos-pressable w-full bg-[#fd7e14] hover:bg-[#e36b0c] text-white font-bold py-2 rounded-[6px] text-[12px] disabled:opacity-50 transition-colors shadow-sm shrink-0">
                                    Añadir Personalizada
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="w-full md:w-[40%] bg-white p-6 flex flex-col justify-between">
                        <div>
                            <h3 class="text-[18px] font-black text-black border-b border-gray-200 pb-3 mb-5">Resumen</h3>
                            <div class="bg-gray-50 border border-gray-200 rounded-[8px] p-4 text-[13px] font-bold text-gray-700 whitespace-pre-wrap leading-relaxed" x-text="formatearCuartosPreview()"></div>
                        </div>
                        <div class="mt-6 text-center">
                            <div class="flex justify-between items-end mb-4">
                                <span class="text-gray-500 text-[14px] font-bold">Total</span>
                                <span class="font-black text-[#28a745] text-[26px]" x-text="'$' + (rectItem ? parseFloat(rectItem.precio).toFixed(2) : '0.00')"></span>
                            </div>
                            <button @click="addRectangular($event)" :disabled="rectSel.length !== 4" :class="rectSel.length !== 4 ? 'bg-[#ced4da] text-gray-500 cursor-not-allowed' : 'bg-[#fd7e14] text-white hover:bg-[#e36b0c]'" class="pos-pressable w-full font-bold py-3.5 rounded-[8px] text-[14px]">Añadir</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- MODAL BARRA CON INGREDIENTES --}}

        <div x-show="modalBarra" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-6" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-180" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-8" class="fixed inset-0 bg-black/40 z-[100] flex items-center justify-center p-4 backdrop-blur-sm">
            <div class="bg-white rounded-xl shadow-2xl w-[700px] flex flex-col h-[85vh] overflow-hidden" @click.away="modalBarra = false">
                <div
                    class="mobile-sheet-header bg-[#17a2b8] p-5 flex justify-between items-center text-white"
                    @touchstart.passive="productModalTouchStartY = $event.touches[0].clientY"
                    @touchend.passive="if (($event.changedTouches[0].clientY - productModalTouchStartY) > 45) modalBarra = false"
                >

                    <h2 class="text-xl font-bold">Pizza de Barra (2 Mitades)</h2>
                    <button @click="modalBarra = false" class="hover:text-gray-200 font-bold text-2xl leading-none">&times;</button>
                </div>
                <div class="flex flex-col md:flex-row flex-1 overflow-hidden">
                    <div class="w-full md:w-[60%] p-6 overflow-y-auto border-r border-gray-100 bg-[#f8f9fa] scrollbar-hide flex flex-col">
                        <div class="grid grid-cols-2 gap-2 shrink-0">
                            <template x-for="i in 2">
                                <div class="border-2 rounded-[8px] p-3 text-center transition-all h-[60px] flex items-center justify-center relative" :class="barraSel[i-1] ? 'border-[#17a2b8] bg-cyan-50' : 'border-dashed border-gray-300 bg-white'">
                                    <template x-if="barraSel[i-1]">
                                        <div class="w-full flex justify-between items-center px-1">
                                            <span class="text-[12px] font-bold text-[#17a2b8]" x-text="barraSel[i-1]"></span>
                                            <button @click="removeBarraEsp(i-1)" class="text-red-500 font-bold ml-1">&times;</button>
                                        </div>
                                    </template>
                                </div>
                            </template>
                        </div>

                        <div class="flex-1 flex flex-col min-h-0 pt-4">
                            <div class="mb-3 flex rounded-md overflow-hidden border border-gray-300 bg-white shrink-0">
                                <button @click="showIngs = false" :class="!showIngs ? 'bg-[#17a2b8] text-white font-bold' : 'text-gray-600'" class="flex-1 py-1.5 text-[12px] transition-colors">Especialidades</button>
                                <button @click="showIngs = true" :class="showIngs ? 'bg-[#17a2b8] text-white font-bold' : 'text-gray-600'" class="flex-1 py-1.5 text-[12px] transition-colors">Por Ingrediente</button>
                            </div>
                            <div x-show="!showIngs" class="grid grid-cols-2 gap-2 overflow-y-auto pr-1 scrollbar-hide pb-2">
                                <template x-for="esp in dbEspecialidades" :key="esp.id_esp">
                                    <button @click="addBarraEsp(esp.nombre)" :disabled="barraSel.length >= 2" class="pos-choice-card border rounded-[8px] p-2.5 text-[12px] font-bold text-left bg-white text-gray-700 hover:border-[#17a2b8] disabled:opacity-50 transition-colors" x-text="esp.nombre"></button>
                                </template>
                            </div>
                            <div x-show="showIngs" x-cloak class="flex flex-col h-full overflow-hidden">
                                <div class="grid grid-cols-2 gap-1.5 overflow-y-auto pr-1 mb-2 flex-1 scrollbar-hide">
                                    <template x-for="ing in dbIngredientes" :key="ing.id_ingrediente">
                                        <label class="flex items-center gap-1.5 cursor-pointer text-[11px] font-bold text-gray-600 p-1.5 border border-gray-100 rounded hover:bg-gray-50 bg-white transition-colors">
                                            <input type="checkbox" :value="ing.ingrediente" x-model="tempIngs" class="w-3.5 h-3.5 text-[#17a2b8] rounded border-gray-300 focus:ring-[#17a2b8]">
                                            <span x-text="ing.ingrediente" class="truncate leading-tight"></span>
                                        </label>
                                    </template>
                                </div>
                                <button @click="if(tempIngs.length > 0) { addBarraEsp(tempIngs.join(', ')); tempIngs=[]; showIngs=false; }" :disabled="tempIngs.length === 0 || barraSel.length >= 2" class="pos-pressable w-full bg-[#17a2b8] hover:bg-[#138496] text-white font-bold py-2 rounded-[6px] text-[12px] disabled:opacity-50 transition-colors shadow-sm shrink-0">
                                    Añadir Personalizada
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="w-full md:w-[40%] bg-white p-6 flex flex-col justify-between">
                        <div>
                            <h3 class="text-[18px] font-black text-black border-b border-gray-200 pb-3 mb-5">Resumen Barra</h3>
                            <div class="bg-gray-50 border border-gray-200 rounded-[8px] p-4 text-[13px] font-bold text-gray-700 whitespace-pre-wrap leading-relaxed" x-text="formatearMediosPreview()"></div>
                        </div>
                        <div class="mt-6 text-center">
                            <div class="flex justify-between items-end mb-4">
                                <span class="text-gray-500 text-[14px] font-bold">Total</span>
                                <span class="font-black text-[#28a745] text-[26px]" x-text="'$' + (barraItem ? parseFloat(barraItem.precio).toFixed(2) : '0.00')"></span>
                            </div>
                            <button @click="addBarra($event)" :disabled="barraSel.length !== 2" :class="barraSel.length !== 2 ? 'bg-[#ced4da] text-gray-500 cursor-not-allowed' : 'bg-[#17a2b8] text-white hover:bg-[#138496]'" class="pos-pressable w-full font-bold py-3.5 rounded-[8px] text-[14px]">Añadir</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- MODAL MITADES (STANDALONE) CON INGREDIENTES --}}

        <div x-show="modalMitades" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-6" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-180" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-8" class="fixed inset-0 bg-black/40 z-[100] flex items-center justify-center p-4 backdrop-blur-sm">
            <div class="bg-white rounded-xl shadow-2xl w-[750px] flex flex-col h-[85vh] overflow-hidden" @click.away="modalMitades = false">
                <div
                    class="mobile-sheet-header bg-[#dc3545] p-5 flex justify-between items-center text-white"
                    @touchstart.passive="productModalTouchStartY = $event.touches[0].clientY"
                    @touchend.passive="if (($event.changedTouches[0].clientY - productModalTouchStartY) > 45) modalMitades = false"
                ><h2 class="text-xl font-bold">Mitades</h2><button @click="modalMitades = false" class="hover:text-gray-200 font-bold text-2xl leading-none">&times;</button></div>

                <div class="flex flex-col md:flex-row flex-1 overflow-hidden">
                    <div class="w-full md:w-[65%] p-6 overflow-y-auto border-r border-gray-100 bg-[#f8f9fa] scrollbar-hide flex flex-col">
                        <div class="grid grid-cols-2 lg:grid-cols-3 gap-3 shrink-0">
                            <template x-for="tam in dbTamanosBase" :key="tam.id_tamañop">
                                <button @click="mitTam = tam; mitSel = []" :class="mitTam?.id_tamañop === tam.id_tamañop ? 'border-red-500 bg-red-50 shadow' : 'border-gray-200 bg-white'" class="pos-choice-card border rounded-[8px] py-4 text-center">
                                    <span class="block font-bold text-black text-[14px]" x-text="cleanSize(tam.tamano)"></span>
                                </button>
                            </template>
                        </div>
                        
                        <div x-show="mitTam" x-transition class="flex-1 flex flex-col min-h-0 pt-4 mt-2 border-t border-gray-200">
                            <div class="mb-3 flex rounded-md overflow-hidden border border-gray-300 bg-white shrink-0">
                                <button @click="showIngs = false" :class="!showIngs ? 'bg-[#dc3545] text-white font-bold' : 'text-gray-600'" class="flex-1 py-1.5 text-[12px] transition-colors">Especialidades</button>
                                <button @click="showIngs = true" :class="showIngs ? 'bg-[#dc3545] text-white font-bold' : 'text-gray-600'" class="flex-1 py-1.5 text-[12px] transition-colors">Por Ingrediente</button>
                            </div>
                            
                            <div x-show="!showIngs" class="grid grid-cols-2 lg:grid-cols-3 gap-2 overflow-y-auto pr-1 scrollbar-hide pb-2">
                                <template x-for="esp in dbEspecialidades" :key="esp.id_esp">
                                    <button @click="toggleMitad(esp.nombre)" :class="mitSel.includes(esp.nombre) ? 'border-red-500 bg-red-50 text-red-700' : 'bg-white border-gray-200 text-gray-700'" class="pos-choice-card border rounded-[8px] p-2.5 text-[12px] font-bold text-left shadow-sm transition-colors" x-text="esp.nombre"></button>
                                </template>
                            </div>
                            
                            <div x-show="showIngs" x-cloak class="flex flex-col h-full overflow-hidden">
                                <div class="grid grid-cols-2 lg:grid-cols-3 gap-1.5 overflow-y-auto pr-1 mb-2 flex-1 scrollbar-hide">
                                    <template x-for="ing in dbIngredientes" :key="ing.id_ingrediente">
                                        <label class="flex items-center gap-1.5 cursor-pointer text-[11px] font-bold text-gray-600 p-1.5 border border-gray-100 rounded hover:bg-gray-50 bg-white transition-colors">
                                            <input type="checkbox" :value="ing.ingrediente" x-model="tempIngs" class="w-3.5 h-3.5 text-[#dc3545] rounded border-gray-300 focus:ring-[#dc3545]">
                                            <span x-text="ing.ingrediente" class="truncate leading-tight"></span>
                                        </label>
                                    </template>
                                </div>
                                <button @click="if(tempIngs.length > 0) { addMitadEsp(tempIngs.join(', ')); tempIngs=[]; showIngs=false; }" :disabled="tempIngs.length === 0 || mitSel.length >= 2" class="pos-pressable w-full bg-[#dc3545] hover:bg-red-700 text-white font-bold py-2 rounded-[6px] text-[12px] disabled:opacity-50 transition-colors shadow-sm shrink-0">
                                    Añadir Personalizada
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="w-full md:w-[35%] bg-white p-6 flex flex-col justify-between">
                        <div>
                            <h3 class="text-[18px] font-black text-black border-b border-gray-200 pb-3 mb-5">Resumen</h3>
                            <div class="space-y-2">
                                <div class="border rounded-[8px] p-3 text-[12px]" :class="!mitSel[0] ? 'text-gray-400 border-dashed bg-gray-50' : 'text-black font-bold border-gray-200 bg-white'" x-text="mitSel[0] ? '1/2 ' + mitSel[0] : 'Selecciona primera mitad'"></div>
                                <div class="border rounded-[8px] p-3 text-[12px]" :class="!mitSel[1] ? 'text-gray-400 border-dashed bg-gray-50' : 'text-black font-bold border-gray-200 bg-white'" x-text="mitSel[1] ? '2/2 ' + mitSel[1] : 'Selecciona segunda mitad'"></div>
                            </div>
                        </div>
                        <div class="mt-6 text-center">
                            <div class="flex justify-between items-end mb-4">
                                <span class="text-gray-500 text-[14px] font-bold">Total</span>
                                <span class="font-black text-[#28a745] text-[26px] leading-none" x-text="'$' + (mitTam ? parseFloat(mitTam.precio).toFixed(2) : '0.00')"></span>
                            </div>
                            <button @click="addMitad($event)" :disabled="mitSel.length !== 2 || !mitTam" :class="(mitSel.length !== 2 || !mitTam) ? 'bg-[#ced4da] text-gray-500 cursor-not-allowed' : 'bg-[#dc3545] text-white hover:bg-red-700'" class="pos-pressable w-full font-bold py-3.5 rounded-[8px] text-[14px]">Añadir</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- MODAL PAQUETE 1 --}}

        <div x-show="modalPaq1" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-6" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-180" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-8" class="fixed inset-0 bg-black/40 z-[100] flex items-center justify-center p-4 backdrop-blur-sm">
            <div class="bg-white rounded-xl shadow-2xl w-[450px] flex flex-col max-h-[90vh] overflow-hidden" @click.away="modalPaq1 = false">
                <div
                    class="mobile-sheet-header p-6 pb-4 relative border-b border-gray-100 bg-[#ffc107]"
                    @touchstart.passive="productModalTouchStartY = $event.touches[0].clientY"
                    @touchend.passive="if (($event.changedTouches[0].clientY - productModalTouchStartY) > 45) modalPaq1 = false"
                >

                    <button @click="modalPaq1 = false" class="absolute top-4 right-4 text-black/60 hover:text-black font-bold text-2xl">&times;</button>
                    <h2 class="text-2xl font-black text-black mb-1">Paquete 1</h2>
                </div>
                <div class="p-6 bg-[#f8f9fa] overflow-y-auto scrollbar-hide flex-1">
                    <ul class="list-disc pl-5 text-[14px] font-medium text-gray-600 mb-4 mt-0">
                        <li>2 Pizzas Grandes (Haw/Pep)</li>
                        <li>1 Refresco de 2L Jarrito</li>
                    </ul>

                    <label class="flex items-center gap-2 mt-2 mb-4 cursor-pointer bg-white border border-gray-200 p-2.5 rounded-[8px] shadow-sm w-max">
                        <input type="checkbox" x-model="paq1MitadesMode" @change="paq1Pizzas=[]; paq1Halves=[]" class="rounded border-gray-300 text-[#fd7e14] focus:ring-[#fd7e14] w-4 h-4">
                        <span class="text-[13px] font-bold text-gray-700">Armar Pizzas Mitad y Mitad</span>
                    </label>

                    <div x-show="!paq1MitadesMode">
                        <div class="grid grid-cols-2 gap-2 mb-5">
                            <template x-for="i in 2">
                                <div class="border-2 rounded-[8px] p-2 text-center h-[55px] flex items-center justify-center relative" :class="paq1Pizzas[i-1] ? 'border-[#ffc107] bg-[#fff9c4]' : 'border-dashed border-gray-300 bg-white'">
                                    <template x-if="paq1Pizzas[i-1]">
                                        <div class="w-full flex justify-between items-center px-1">
                                            <span class="text-[11px] font-bold text-[#212529]" x-text="paq1Pizzas[i-1]"></span>
                                            <button @click="removePaq1Esp(i-1)" class="text-red-500 font-bold text-[12px]">&times;</button>
                                        </div>
                                    </template>
                                </div>
                            </template>
                        </div>
                        <div class="grid grid-cols-2 gap-2 border border-gray-100 rounded-lg p-2 bg-white">
                            <button @click="addPaq1Esp('HAWAIANA')" :disabled="paq1Pizzas.length >= 2" class="pos-choice-card border rounded-[8px] p-3 text-[13px] font-bold text-center text-black shadow-sm disabled:opacity-50 hover:border-[#ffc107] hover:bg-[#fffde7]">HAWAIANA</button>
                            <button @click="addPaq1Esp('PEPPERONI')" :disabled="paq1Pizzas.length >= 2" class="pos-choice-card border rounded-[8px] p-3 text-[13px] font-bold text-center text-black shadow-sm disabled:opacity-50 hover:border-[#ffc107] hover:bg-[#fffde7]">PEPPERONI</button>
                        </div>
                    </div>

                    <div x-show="paq1MitadesMode" x-cloak>
                        <div class="grid grid-cols-2 gap-4 mb-5">
                            <template x-for="piz in 2">
                                <div class="bg-gray-100 border border-gray-200 rounded p-1.5 space-y-1">
                                    <div class="text-center text-[11px] font-black text-gray-500 uppercase">Pizza <span x-text="piz"></span></div>
                                    <template x-for="mit in 2">
                                        <div class="border-2 rounded-[6px] p-1.5 h-[35px] flex items-center justify-center bg-white" :class="paq1Halves[((piz-1)*2) + (mit-1)] ? 'border-[#ffc107] bg-[#fff9c4]' : 'border-dashed border-gray-300'">
                                            <template x-if="paq1Halves[((piz-1)*2) + (mit-1)]">
                                                <div class="w-full flex justify-between items-center px-1">
                                                    <span class="text-[10px] font-bold text-black truncate" x-text="paq1Halves[((piz-1)*2) + (mit-1)]"></span>
                                                    <button @click="removePaq1Esp(((piz-1)*2) + (mit-1))" class="text-red-500 font-black text-[12px] ml-1">&times;</button>
                                                </div>
                                            </template>
                                        </div>
                                    </template>
                                </div>
                            </template>
                        </div>
                        <div class="grid grid-cols-2 gap-2 border border-gray-100 rounded-lg p-2 bg-white">
                            <button @click="addPaq1Esp('HAWAIANA')" :disabled="paq1Halves.length >= 4" class="pos-choice-card border rounded-[8px] p-3 text-[13px] font-bold text-center text-black shadow-sm disabled:opacity-50 hover:border-[#ffc107] hover:bg-[#fffde7]">HAWAIANA</button>
                            <button @click="addPaq1Esp('PEPPERONI')" :disabled="paq1Halves.length >= 4" class="pos-choice-card border rounded-[8px] p-3 text-[13px] font-bold text-center text-black shadow-sm disabled:opacity-50 hover:border-[#ffc107] hover:bg-[#fffde7]">PEPPERONI</button>
                        </div>
                    </div>

                </div>
                <div class="p-5 flex gap-3 border-t border-gray-100 bg-white items-center justify-between">
                    <span class="font-black text-[#28a745] text-[20px] mb-0" x-text="'$' + (paqObj ? parseFloat(paqObj.precio).toFixed(2) : '0.00')"></span>
                    <button @click="addPaq1($event)" :disabled="paq1MitadesMode ? paq1Halves.length !== 4 : paq1Pizzas.length !== 2" :class="(paq1MitadesMode ? paq1Halves.length !== 4 : paq1Pizzas.length !== 2) ? 'opacity-50' : ''" class="pos-pressable bg-[#ffc107] hover:bg-[#e0a800] text-[#212529] font-bold py-3 px-6 rounded-lg text-[14px]">Agregar</button>
                </div>
            </div>
        </div>

        {{-- MODAL PAQUETE 2 — Diseño 2 columnas igual al Paquete 3 --}}

        <div x-show="modalPaq2" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-6" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-180" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-8" class="fixed inset-0 bg-black/40 z-[100] flex items-center justify-center p-2 sm:p-4 backdrop-blur-sm">
            <div class="bg-white rounded-xl shadow-2xl w-full max-w-[600px] flex flex-col h-[92vh] sm:h-[85vh] overflow-hidden" @click.away="modalPaq2 = false">

                {{-- HEADER --}}
                <div
                    class="mobile-sheet-header p-6 relative border-b border-gray-100 bg-[#ffc107] shrink-0"
                    @touchstart.passive="productModalTouchStartY = $event.touches[0].clientY"
                    @touchend.passive="if (($event.changedTouches[0].clientY - productModalTouchStartY) > 45) modalPaq2 = false"
                >
                    <h2 class="text-2xl font-black text-black mb-1">Paquete 2</h2>
                    <button @click="modalPaq2 = false" class="absolute top-4 right-4 text-black/60 hover:text-black font-bold text-2xl">&times;</button>
                </div>

                {{-- BODY: 2 columnas --}}
                <div class="flex flex-row flex-1 overflow-hidden">

                    {{-- COLUMNA IZQUIERDA — Selección --}}
                    <div class="w-[58%] p-3 sm:p-5 overflow-y-auto border-r border-gray-100 bg-[#f8f9fa] scrollbar-hide flex flex-col gap-3 sm:gap-4">

                        {{-- Paso 1: Hamburguesa o Alitas --}}
                        <div class="shrink-0">
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">1. Elige Hamburguesa o Alitas</p>
                            <div class="flex rounded-md overflow-hidden border border-gray-300 bg-white mb-2">
                                <button @click="paq2Tipo = 'hamb'; paq2Extra = ''" :class="paq2Tipo === 'hamb' ? 'bg-black text-white font-bold' : 'text-gray-600'" class="flex-1 py-2 text-[13px]">Hamburguesa</button>
                                <button @click="paq2Tipo = 'alitas'; paq2Extra = ''" :class="paq2Tipo === 'alitas' ? 'bg-black text-white font-bold' : 'text-gray-600'" class="flex-1 py-2 text-[13px]">Alitas</button>
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <template x-for="p in dbDirectos.filter(d => { return paq2Tipo === 'hamb' ? (d.cat === 6 && d.nombre.toLowerCase().includes('sencilla')) : (d.cat === 5); })" :key="p.id">
                                    <button @click="paq2Extra = p.nombre" :class="paq2Extra === p.nombre ? 'border-[#ffc107] bg-[#fff9c4]' : 'bg-white border-gray-200'" class="pos-choice-card border rounded-[8px] p-3 text-[13px] font-bold transition-all hover:border-[#ffc107]">
                                        <span x-text="p.nombre"></span>
                                    </button>
                                </template>
                            </div>
                        </div>

                        {{-- Paso 2: Pizza --}}
                        <div class="flex-1 flex flex-col min-h-0 pt-3 border-t border-gray-200">
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 shrink-0">2. Elige la Pizza Grande</p>

                            {{-- Checkbox mitad y mitad --}}
                            <label class="flex items-center gap-2 mb-2 cursor-pointer bg-white border border-gray-200 p-2.5 rounded-[8px] shadow-sm shrink-0">
                                <input type="checkbox" x-model="paq2MitadesMode" @change="paq2MitadesArr=[]; paq2Pizza=''" class="rounded border-gray-300 text-[#fd7e14] focus:ring-[#fd7e14] w-4 h-4">
                                <span class="text-[13px] font-bold text-gray-700">Hacer pizza Mitad y Mitad</span>
                            </label>

                            {{-- Tabs Especialidades / Por Ingrediente --}}
                            <div class="mb-2 flex rounded-md overflow-hidden border border-gray-300 bg-white shrink-0">
                                <button @click="showIngs = false" :class="!showIngs ? 'bg-[#ffc107] text-[#212529] font-black' : 'text-gray-600'" class="flex-1 py-1.5 text-[12px] transition-colors">Especialidades</button>
                                <button @click="showIngs = true" :class="showIngs ? 'bg-[#ffc107] text-[#212529] font-black' : 'text-gray-600'" class="flex-1 py-1.5 text-[12px] transition-colors">Por Ingrediente</button>
                            </div>

                            {{-- Tab Especialidades --}}
                            <div x-show="!showIngs" class="flex flex-col min-h-0 flex-1">
                                {{-- Modo normal: selección única --}}
                                <div x-show="!paq2MitadesMode" class="grid grid-cols-2 gap-2 overflow-y-auto pr-1 scrollbar-hide pb-2">
                                    <template x-for="esp in dbEspecialidades" :key="esp.id_esp">
                                        <button @click="addPaq2Esp(esp.nombre)" :class="paq2Pizza === esp.nombre ? 'border-[#ffc107] bg-[#fff9c4]' : 'bg-white border-gray-200'" class="pos-choice-card border rounded-[8px] p-2.5 text-[12px] font-bold hover:border-amber-400 transition-colors" x-text="esp.nombre"></button>
                                    </template>
                                </div>
                                {{-- Modo mitad y mitad --}}
                                <div x-show="paq2MitadesMode" x-cloak class="flex flex-col h-full min-h-0">
                                    <div class="grid grid-cols-2 gap-2 overflow-y-auto pr-1 scrollbar-hide pb-2 flex-1">
                                        <template x-for="esp in dbEspecialidades" :key="esp.id_esp">
                                            <button @click="addPaq2Esp(esp.nombre)" :disabled="paq2MitadesArr.length >= 2" class="pos-choice-card border rounded-[8px] p-2.5 text-[12px] font-bold bg-white hover:border-amber-400 disabled:opacity-50 transition-colors" x-text="esp.nombre"></button>
                                        </template>
                                    </div>
                                </div>
                            </div>

                            {{-- Tab Por Ingrediente --}}
                            <div x-show="showIngs" x-cloak class="flex flex-col h-full min-h-0">
                                <div class="grid grid-cols-2 gap-1.5 overflow-y-auto pr-1 mb-2 flex-1 scrollbar-hide bg-white border border-gray-100 rounded-lg p-2">
                                    <template x-for="ing in dbIngredientes" :key="ing.id_ingrediente">
                                        <label class="flex items-center gap-1.5 cursor-pointer text-[11px] font-bold text-gray-600 p-1.5 border border-gray-100 rounded hover:bg-gray-50 bg-white transition-colors">
                                            <input type="checkbox" :value="ing.ingrediente" x-model="tempIngs" class="w-3.5 h-3.5 text-amber-500 rounded border-gray-300 focus:ring-amber-500">
                                            <span x-text="ing.ingrediente" class="truncate leading-tight"></span>
                                        </label>
                                    </template>
                                </div>
                                <button @click="if(tempIngs.length > 0) { addPaq2Esp(tempIngs.join(', ')); tempIngs=[]; showIngs=false; }" :disabled="tempIngs.length === 0 || (paq2MitadesMode ? paq2MitadesArr.length >= 2 : false)" class="pos-pressable w-full bg-[#ffc107] hover:bg-[#e0a800] text-[#212529] font-bold py-2 rounded-[6px] text-[12px] disabled:opacity-50 transition-colors shadow-sm shrink-0">
                                    Añadir Personalizada
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- COLUMNA DERECHA — Resumen del paquete --}}
                    <div class="w-[42%] bg-white p-3 sm:p-5 flex flex-col justify-between overflow-y-auto scrollbar-hide">
                        <div>
                            <h3 class="text-[13px] sm:text-[14px] font-black text-black border-b border-gray-200 pb-2 mb-3">Contenido del Paquete</h3>
                            <ul class="list-disc pl-4 text-[12px] font-medium text-gray-500 mb-4">
                                <li>1 Hamburguesa o Alitas</li>
                                <li>1 Pizza Grande</li>
                                <li>1 Refresco de 2L Jarrito</li>
                            </ul>

                            {{-- Slot: Hamburguesa / Alitas --}}
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1.5">Hamburguesa / Alitas</p>
                            <div class="border-2 rounded-[8px] p-2 text-center h-[50px] flex items-center justify-center mb-3"
                                :class="paq2Extra ? 'border-[#ffc107] bg-[#fff9c4]' : 'border-dashed border-gray-300 bg-gray-50'">
                                <template x-if="paq2Extra">
                                    <div class="w-full flex justify-between items-center px-1">
                                        <span class="text-[11px] font-bold text-[#212529] truncate" x-text="paq2Extra"></span>
                                        <button @click="paq2Extra = ''" class="text-red-500 font-black text-[14px] ml-1">&times;</button>
                                    </div>
                                </template>
                                <template x-if="!paq2Extra">
                                    <span class="text-[10px] font-bold text-gray-400">Sin seleccionar</span>
                                </template>
                            </div>

                            {{-- Slot: Pizza --}}
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1.5">Pizza Grande</p>

                            {{-- Modo normal --}}
                            <div x-show="!paq2MitadesMode" class="border-2 rounded-[8px] p-2 text-center h-[50px] flex items-center justify-center"
                                :class="paq2Pizza ? 'border-[#ffc107] bg-[#fff9c4]' : 'border-dashed border-gray-300 bg-gray-50'">
                                <template x-if="paq2Pizza">
                                    <div class="w-full flex justify-between items-center px-1">
                                        <span class="text-[11px] font-bold text-[#212529] truncate" x-text="paq2Pizza"></span>
                                        <button @click="paq2Pizza = ''" class="text-red-500 font-black text-[14px] ml-1">&times;</button>
                                    </div>
                                </template>
                                <template x-if="!paq2Pizza">
                                    <span class="text-[10px] font-bold text-gray-400">Pizza vacía</span>
                                </template>
                            </div>

                            {{-- Modo mitad y mitad --}}
                            <div x-show="paq2MitadesMode" x-cloak class="space-y-2">
                                <template x-for="i in 2">
                                    <div class="border-2 rounded-[8px] p-2 text-center h-[45px] flex items-center justify-center relative"
                                        :class="paq2MitadesArr[i-1] ? 'border-[#ffc107] bg-[#fff9c4]' : 'border-dashed border-gray-300 bg-gray-50'">
                                        <template x-if="paq2MitadesArr[i-1]">
                                            <div class="w-full flex justify-between items-center px-1">
                                                <span class="text-[11px] font-bold text-[#212529] truncate" x-text="'1/2 ' + paq2MitadesArr[i-1]"></span>
                                                <button @click="removePaq2Mitad(i-1)" class="text-red-500 font-bold text-[12px] ml-1">&times;</button>
                                            </div>
                                        </template>
                                        <template x-if="!paq2MitadesArr[i-1]">
                                            <span class="text-[10px] font-bold text-gray-400" x-text="'Mitad ' + i + ' vacía'"></span>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </div>

                        {{-- Footer con precio y botón --}}
                        <div class="mt-6">
                            <div class="flex justify-between items-end mb-4">
                                <span class="text-gray-500 text-[14px] font-bold">Total</span>
                                <span class="font-black text-[#28a745] text-[26px]" x-text="'$' + (paqObj ? parseFloat(paqObj.precio).toFixed(2) : '0.00')"></span>
                            </div>
                            <button @click="addPaq2($event)"
                                :disabled="!paq2Extra || (!paq2MitadesMode && !paq2Pizza) || (paq2MitadesMode && paq2MitadesArr.length !== 2)"
                                :class="(!paq2Extra || (!paq2MitadesMode && !paq2Pizza) || (paq2MitadesMode && paq2MitadesArr.length !== 2)) ? 'bg-[#ced4da] text-gray-500 cursor-not-allowed' : 'bg-[#ffc107] hover:bg-[#e0a800] text-black'"
                                class="pos-pressable w-full font-bold py-3.5 rounded-[8px] text-[14px] transition-colors">
                                Añadir al Carrito
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- MODAL PAQUETE 3 ACTUALIZADO PARA PIZZAS TOTALMENTE MIXTAS --}}

        <div x-show="modalPaq3" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-6" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-180" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-8" class="fixed inset-0 bg-black/40 z-[100] flex items-center justify-center p-4 backdrop-blur-sm">
            <div class="bg-white rounded-xl shadow-2xl w-full max-w-[600px] flex flex-col h-[92vh] sm:h-[85vh] overflow-hidden" @click.away="modalPaq3 = false">
                <div
                    class="mobile-sheet-header p-6 relative border-b border-gray-100 bg-[#ffc107] shrink-0"
                    @touchstart.passive="productModalTouchStartY = $event.touches[0].clientY"
                    @touchend.passive="if (($event.changedTouches[0].clientY - productModalTouchStartY) > 45) modalPaq3 = false"
                >

                    <h2 class="text-2xl font-black text-black mb-1">Paquete 3</h2>
                    <button @click="modalPaq3 = false" class="absolute top-4 right-4 text-black/60 hover:text-black font-bold text-2xl">&times;</button>
                </div>
                
                <div class="flex flex-row flex-1 overflow-hidden">
                    <div class="w-[58%] p-3 sm:p-6 overflow-y-auto border-r border-gray-100 bg-[#f8f9fa] scrollbar-hide flex flex-col">
                        
                        <div class="mb-3 flex rounded-md overflow-hidden border border-gray-300 bg-white shrink-0">
                            <button @click="paqTab = 'esp'" :class="paqTab === 'esp' ? 'bg-[#ffc107] text-[#212529] font-black' : 'text-gray-600'" class="flex-1 py-1.5 text-[12px] transition-colors">Enteras</button>
                            <button @click="paqTab = 'mitades'" :class="paqTab === 'mitades' ? 'bg-[#ffc107] text-[#212529] font-black' : 'text-gray-600'" class="flex-1 py-1.5 text-[12px] transition-colors">Mitades</button>
                            <button @click="paqTab = 'ings'" :class="paqTab === 'ings' ? 'bg-[#ffc107] text-[#212529] font-black' : 'text-gray-600'" class="flex-1 py-1.5 text-[12px] transition-colors">Por Ing.</button>
                        </div>

                        <div x-show="paqTab === 'esp'" class="grid grid-cols-2 gap-2 overflow-y-auto pr-1 scrollbar-hide pb-2">
                            <template x-for="esp in dbEspecialidades" :key="esp.id_esp">
                                <button @click="if(paq3Pizzas.length < 3) paq3Pizzas.push(esp.nombre)" :disabled="paq3Pizzas.length >= 3" class="pos-choice-card border rounded-[8px] p-2.5 text-[12px] font-bold text-left bg-white text-gray-700 hover:border-amber-400 disabled:opacity-50 transition-colors" x-text="esp.nombre"></button>
                            </template>
                        </div>

                        <div x-show="paqTab === 'mitades'" x-cloak class="flex flex-col h-full min-h-0">
                            <div class="grid grid-cols-2 gap-2 mb-2 shrink-0">
                                <template x-for="i in 2">
                                    <div class="border-2 rounded-[8px] p-2 text-center h-[40px] flex items-center justify-center relative" :class="paqTempMitades[i-1] ? 'border-[#ffc107] bg-[#fff9c4]' : 'border-dashed border-gray-300 bg-white'">
                                        <span class="text-[10px] font-bold text-[#212529] truncate" x-text="paqTempMitades[i-1] ? paqTempMitades[i-1] : 'Mitad ' + i"></span>
                                        <button x-show="paqTempMitades[i-1]" @click="paqTempMitades.splice(i-1, 1)" class="absolute right-1 text-red-500 font-bold text-[12px]">&times;</button>
                                    </div>
                                </template>
                            </div>
                            <div class="grid grid-cols-2 gap-2 overflow-y-auto pr-1 scrollbar-hide pb-2 flex-1">
                                <template x-for="esp in dbEspecialidades" :key="esp.id_esp">
                                    <button @click="if(paqTempMitades.length < 2) paqTempMitades.push(esp.nombre)" :disabled="paqTempMitades.length >= 2 || paq3Pizzas.length >= 3" class="pos-choice-card border rounded-[8px] p-2 text-[12px] font-medium text-left text-black shadow-sm disabled:opacity-50 hover:border-[#ffc107] hover:bg-[#fffde7]" x-text="esp.nombre"></button>
                                </template>
                            </div>
                            <button @click="paq3Pizzas.push(paqTempMitades.join(' / ')); paqTempMitades = [];" :disabled="paqTempMitades.length !== 2 || paq3Pizzas.length >= 3" class="pos-pressable w-full bg-[#212529] hover:bg-black text-white font-bold py-2 rounded-[6px] text-[12px] disabled:opacity-50 transition-colors shadow-sm mt-2 shrink-0">
                                Agregar Pizza Mitades al Paquete
                            </button>
                        </div>

                        <div x-show="paqTab === 'ings'" x-cloak class="flex flex-col h-full min-h-0">
                            <div class="grid grid-cols-2 gap-1.5 overflow-y-auto pr-1 mb-2 flex-1 scrollbar-hide border border-gray-100 rounded-lg p-2 bg-white">
                                <template x-for="ing in dbIngredientes" :key="ing.id_ingrediente">
                                    <label class="flex items-center gap-1.5 cursor-pointer text-[11px] font-bold text-gray-600 p-1.5 border border-gray-100 rounded hover:bg-gray-50 bg-white transition-colors">
                                        <input type="checkbox" :value="ing.ingrediente" x-model="tempIngs" class="w-3.5 h-3.5 text-[#ffc107] rounded border-gray-300 focus:ring-[#ffc107]">
                                        <span x-text="ing.ingrediente" class="truncate leading-tight"></span>
                                    </label>
                                </template>
                            </div>
                            <button @click="if(tempIngs.length > 0) { paq3Pizzas.push('Ings: ' + tempIngs.join(', ')); tempIngs=[]; }" :disabled="tempIngs.length === 0 || paq3Pizzas.length >= 3" class="pos-pressable w-full bg-[#212529] hover:bg-black text-white font-bold py-2 rounded-[6px] text-[12px] disabled:opacity-50 transition-colors shadow-sm shrink-0">
                                Agregar Personalizada al Paquete
                            </button>
                        </div>
                    </div>

                    <div class="w-[42%] bg-white p-3 sm:p-6 flex flex-col justify-between overflow-y-auto scrollbar-hide">
                        <div>
                            <h3 class="text-[13px] sm:text-[14px] font-black text-black border-b border-gray-200 pb-2 mb-3">Pizzas del Paquete</h3>
                            <ul class="list-disc pl-4 text-[11px] sm:text-[12px] font-medium text-gray-600 mb-3 mt-0">
                                <li>3 Pizzas Grandes</li>
                                <li>1 Refresco de 2L Jarrito</li>
                            </ul>
                            <div class="space-y-2">
                                <template x-for="i in 3">
                                    <div class="border-2 rounded-[8px] p-2 text-center h-[50px] flex items-center justify-center relative" :class="paq3Pizzas[i-1] ? 'border-[#ffc107] bg-[#fff9c4]' : 'border-dashed border-gray-300 bg-gray-50'">
                                        <template x-if="paq3Pizzas[i-1]">
                                            <div class="w-full flex justify-between items-center px-1">
                                                <span class="text-[10px] font-bold text-[#212529] leading-tight" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;" x-text="paq3Pizzas[i-1]"></span>
                                                <button @click="paq3Pizzas.splice(i-1, 1)" class="text-red-500 font-black text-[14px] ml-0.5">&times;</button>
                                            </div>
                                        </template>
                                        <template x-if="!paq3Pizzas[i-1]">
                                            <span class="text-[10px] font-bold text-gray-400">Pizza <span x-text="i"></span> vacía</span>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </div>
                        
                        <div class="mt-6 text-center">
                            <div class="flex justify-between items-end mb-4">
                                <span class="text-gray-500 text-[14px] font-bold">Total</span>
                                <span class="font-black text-[#28a745] text-[26px]" x-text="'$' + (paqObj ? parseFloat(paqObj.precio).toFixed(2) : '0.00')"></span>
                            </div>
                            <button @click="addPaq3($event)" :disabled="paq3Pizzas.length !== 3" :class="paq3Pizzas.length !== 3 ? 'bg-[#ced4da] text-gray-500 cursor-not-allowed' : 'bg-[#ffc107] hover:bg-[#e0a800] text-black'" class="pos-pressable w-full font-bold py-3.5 rounded-[8px] text-[14px] transition-colors">
                                Añadir al Carrito
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>


       <div x-show="modalIngredientes" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-6" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-180" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-8" class="fixed inset-0 bg-black/40 z-[100] flex items-center justify-center p-4 backdrop-blur-sm">
        <div class="bg-white rounded-xl shadow-2xl w-[600px] flex flex-col h-[85vh] overflow-hidden" @click.away="modalIngredientes = false">
            <div
                class="mobile-sheet-header bg-[#fd7e14] p-5 flex justify-between items-center text-white"
                @touchstart.passive="productModalTouchStartY = $event.touches[0].clientY"
                @touchend.passive="if (($event.changedTouches[0].clientY - productModalTouchStartY) > 45) modalIngredientes = false"
            >

                <h2 class="text-xl font-bold">Armar por Ingrediente (Pizza Completa)</h2>
                <button @click="modalIngredientes = false" class="hover:text-orange-200 font-bold text-2xl leading-none">&times;</button>
            </div>
            
            <div class="flex-1 overflow-y-auto p-6 bg-[#f8f9fa] space-y-5 scrollbar-hide">
                <div>
                    <div class="text-[12px] font-black text-gray-400 uppercase tracking-widest mb-2">1. Selecciona el tamaño</div>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        <template x-for="tam in dbTamanosBase" :key="tam.id_tamañop">
                            <button @click="ingTam = tam" :class="ingTam?.id_tamañop === tam.id_tamañop ? 'border-orange-500 bg-orange-50 shadow' : 'border-gray-200 bg-white'" class="pos-choice-card border rounded-[8px] py-4 text-center transition-all">
                                <span class="block font-bold text-black text-[14px]" x-text="cleanSize(tam.tamano)"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <div x-show="ingTam" x-transition>
                    <div class="text-[12px] font-black text-gray-400 uppercase tracking-widest mb-2">2. Elige los ingredientes</div>
                    
                    <div class="flex border-b border-gray-200 mb-4 bg-white rounded-t-lg overflow-hidden">
                        <button @click="ingModo = 'completa'" :class="ingModo === 'completa' ? 'border-[#fd7e14] text-[#fd7e14] bg-orange-50/50' : 'border-transparent text-gray-500 hover:text-gray-700 hover:bg-gray-50'" class="flex-1 py-3 font-bold text-sm border-b-2 transition-all">Completa</button>
                        <button @click="ingModo = 'mitad1'" :class="ingModo === 'mitad1' ? 'border-[#fd7e14] text-[#fd7e14] bg-orange-50/50' : 'border-transparent text-gray-500 hover:text-gray-700 hover:bg-gray-50'" class="flex-1 py-3 font-bold text-sm border-b-2 transition-all">Mitad 1</button>
                        <button @click="ingModo = 'mitad2'" :class="ingModo === 'mitad2' ? 'border-[#fd7e14] text-[#fd7e14] bg-orange-50/50' : 'border-transparent text-gray-500 hover:text-gray-700 hover:bg-gray-50'" class="flex-1 py-3 font-bold text-sm border-b-2 transition-all">Mitad 2</button>
                    </div>

                    <div class="mb-3 relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </span>
                        <input type="text" x-model="searchIng" placeholder="Buscar ingrediente..." class="w-full pl-9 pr-3 py-2.5 border border-gray-300 rounded-[8px] text-[13px] font-medium focus:outline-none focus:border-[#fd7e14]">
                    </div>

                    <div class="pos-modal-ing-grid grid grid-cols-2 sm:grid-cols-3 gap-2 bg-white border border-gray-200 rounded-[8px] p-4 shadow-sm min-h-[150px] max-h-[220px] overflow-y-auto scrollbar-hide">
                        <template x-for="ing in getIngredientesFiltrados()" :key="ing.id_ingrediente">
                            <label class="pos-ing-label flex items-center gap-2 cursor-pointer text-[13px] text-[#495057] font-medium p-1.5 hover:bg-orange-50 rounded transition-colors">
                                <template x-if="ingModo === 'completa'">
                                    <input type="checkbox" :value="ing.ingrediente" x-model="ingSel" class="rounded border-gray-300 text-[#fd7e14] focus:ring-[#fd7e14] w-4 h-4">
                                </template>
                                <template x-if="ingModo === 'mitad1'">
                                    <input type="checkbox" :value="ing.ingrediente" x-model="ingMitad1" class="rounded border-gray-300 text-[#fd7e14] focus:ring-[#fd7e14] w-4 h-4">
                                </template>
                                <template x-if="ingModo === 'mitad2'">
                                    <input type="checkbox" :value="ing.ingrediente" x-model="ingMitad2" class="rounded border-gray-300 text-[#fd7e14] focus:ring-[#fd7e14] w-4 h-4">
                                </template>
                                <span x-text="ing.ingrediente"></span>
                            </label>
                        </template>
                    </div>

                    <div x-show="ingModo !== 'completa'" class="mt-4 flex gap-3">
                        <div class="flex-1 bg-white border border-gray-200 rounded-lg p-3 shadow-sm">
                            <div class="text-[10px] font-black text-gray-400 uppercase mb-1">Mitad 1</div>
                            <div class="text-[12px] font-bold text-orange-600 leading-tight" x-text="ingMitad1.length > 0 ? ingMitad1.join(', ') : 'SÓLO QUESO'"></div>
                        </div>
                        <div class="flex-1 bg-white border border-gray-200 rounded-lg p-3 shadow-sm">
                            <div class="text-[10px] font-black text-gray-400 uppercase mb-1">Mitad 2</div>
                            <div class="text-[12px] font-bold text-orange-600 leading-tight" x-text="ingMitad2.length > 0 ? ingMitad2.join(', ') : 'SÓLO QUESO'"></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="p-5 border-t border-gray-100 bg-white">
                <div class="flex justify-between items-center mb-4">
                    <span class="text-gray-500 font-bold">Total a cobrar:</span>
                    <span class="font-black text-[#28a745] text-2xl" x-text="'$' + (ingTam ? parseFloat(ingTam.precio).toFixed(2) : '0.00')"></span>
                </div>
                <button @click="addIngrediente($event)" :disabled="!ingresoValido()" :class="!ingresoValido() ? 'bg-[#ced4da] text-white cursor-not-allowed' : 'bg-[#fd7e14] hover:bg-[#e36b0c] text-white shadow-md active:scale-95'" class="pos-pressable w-full font-black uppercase italic tracking-widest py-4 rounded-[8px] text-[13px] transition-all">Añadir a la Orden</button>
            </div>
        </div>
    </div>

    <div x-show="modalCliente" x-cloak class="fixed inset-0 bg-black/40 z-[100] flex items-center justify-center p-4 backdrop-blur-sm">
        <div class="bg-white rounded-xl shadow-2xl w-[900px] max-w-[95vw] flex flex-col max-h-[95vh] overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50 shrink-0">
                <h2 class="text-3xl font-black text-gray-800 flex items-center gap-3">
                    <svg class="w-8 h-8 text-[#fd7e14]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                    <span x-text="soloClienteMode ? 'Buscar Cliente' : 'Dirección de Entrega'"></span>
                </h2>
                <button @click="modalCliente = false; if(servicio === 4) modalEspecial = true;" class="text-gray-400 hover:text-black font-bold text-4xl leading-none">&times;</button>
            </div>
            
            <div class="flex-1 overflow-y-auto p-8 lg:p-10 bg-white space-y-8">
                <div class="relative">
                    <div class="flex justify-between items-end mb-3">
                        <label class="block text-[18px] font-bold text-gray-700">Seleccionar Cliente *</label>
                        <button x-show="!clienteFormVisible && !clienteSeleccionado" @click="toggleFormNuevoCliente()" class="bg-[#ffc107] hover:bg-[#e0a800] text-black font-black px-6 py-2.5 rounded-[8px] text-[16px] flex items-center gap-2 shadow-sm whitespace-nowrap transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M8 9a3 3 0 100-6 3 3 0 000 6zM8 11a6 6 0 016 6H2a6 6 0 016-6zM16 7a1 1 0 10-2 0v1h-1a1 1 0 100 2h1v1a1 1 0 102 0v-1h1a1 1 0 100-2h-1V7z"></path></svg>
                            Nuevo Cliente
                        </button>
                    </div>

                    <div x-show="!clienteSeleccionado && !clienteFormVisible" class="space-y-3">
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </span>
                            <input type="text" 
                                   x-model="searchClienteText" 
                                   placeholder="Escribe el nombre o teléfono del cliente..." 
                                   autocomplete="off"
                                   class="w-full border-2 border-gray-300 rounded-[8px] py-4 pl-12 pr-5 text-[20px] font-medium focus:border-[#fd7e14] focus:ring-4 focus:ring-orange-100 focus:outline-none transition-all">
                        </div>
                        
                        <div class="bg-white border border-gray-200 rounded-[8px] shadow-inner max-h-[300px] overflow-y-auto">
                            <template x-if="getClientesFiltrados().length === 0">
                                <div class="px-5 py-8 text-[16px] text-gray-500 italic text-center bg-gray-50">
                                    No se encontraron clientes en la base de datos.<br><span class="font-bold">Haz clic en "Nuevo Cliente" para registrarlo.</span>
                                </div>
                            </template>

                            <template x-for="cl in getClientesFiltrados()" :key="cl.id_cliente || cl.id_clie || Math.random()">
                                <div @click="seleccionarCliente(cl)" class="pos-client-row px-6 py-4 hover:bg-orange-50 cursor-pointer border-b border-gray-100 last:border-0 flex justify-between items-center transition-colors">
                                    <span class="font-bold text-[18px] text-gray-800" x-text="getClienteNombre(cl)"></span>
                                    <span class="text-[15px] text-gray-600 font-bold bg-gray-100 border border-gray-200 px-3 py-1.5 rounded-md shadow-sm" x-text="getClienteTelefono(cl)"></span>
                                </div>
                            </template>
                        </div>
                    </div>

                    <div x-show="clienteSeleccionado && !clienteFormVisible" class="bg-green-50 border border-green-200 p-6 rounded-[8px] flex justify-between items-center transition-all">
                        <div>
                            <span class="text-[13px] font-bold text-green-600 uppercase tracking-wider mb-1 block">Cliente Seleccionado</span>
                            <span class="font-black text-[24px] text-green-800 block leading-none" x-text="getClienteNombre(clienteSeleccionado)"></span>
                            <span class="text-[18px] text-green-700 font-bold block mt-2" x-text="'Tel: ' + getClienteTelefono(clienteSeleccionado)"></span>
                        </div>
                        <button @click="clienteSeleccionado = null; direccionesCliente = []; dirSeleccionada = null; searchClienteText='';" class="text-red-600 bg-red-100 px-6 py-3 rounded-lg font-bold hover:bg-red-200 transition-colors text-[16px]">Cambiar Cliente</button>
                    </div>

                    <div x-show="clienteFormVisible" class="bg-gray-50 p-6 rounded-[8px] border border-gray-200 space-y-4">
                        <div class="flex justify-between items-center border-b border-gray-200 pb-3">
                            <h4 class="font-black text-[18px] text-gray-800">Registrar Nuevo Cliente</h4>
                            <button @click="toggleFormNuevoCliente()" class="text-gray-500 hover:text-red-500 font-bold text-[15px] bg-white border border-gray-300 px-3 py-1.5 rounded">Cancelar</button>
                        </div>
                        <div class="flex gap-4">
                            <div class="flex-1">
                                <label class="block text-[15px] font-bold text-gray-600 mb-2">Nombre *</label>
                                <input type="text" x-model="nuevoClienteData.nombre" class="w-full border border-gray-300 rounded-[8px] py-3 px-4 text-[16px] focus:border-[#fd7e14] focus:outline-none">
                            </div>
                            <div class="flex-1">
                                <label class="block text-[15px] font-bold text-gray-600 mb-2">Apellidos *</label>
                                <input type="text" x-model="nuevoClienteData.apellido" class="w-full border border-gray-300 rounded-[8px] py-3 px-4 text-[16px] focus:border-[#fd7e14] focus:outline-none">
                            </div>
                        </div>
                        <div>
                            <label class="block text-[15px] font-bold text-gray-600 mb-2">Teléfono *</label>
                            <input type="text" x-model="nuevoClienteData.telefono" class="w-full border border-gray-300 rounded-[8px] py-3 px-4 text-[16px] focus:border-[#fd7e14] focus:outline-none">
                        </div>
                    </div>
                </div>

                <div x-show="(clienteSeleccionado || clienteFormVisible) && !soloClienteMode" class="pt-6 border-t border-gray-200 transition-all">
                    <div class="flex justify-between items-center mb-4">
                        <label class="block text-[16px] font-bold text-gray-700">Dirección de Entrega (Opcional si es a recoger) *</label>
                        <button @click="dirFormVisible = !dirFormVisible; dirSeleccionada = null" class="bg-[#ffc107] hover:bg-[#e0a800] text-black font-bold px-5 py-2.5 rounded-[6px] text-[15px] flex items-center gap-1 shadow-sm transition-colors">
                            + Nueva Dirección
                        </button>
                    </div>

                    <div x-show="!dirFormVisible && direccionesCliente.length > 0" class="space-y-3 max-h-60 overflow-y-auto pr-1">
                        <template x-for="dir in direccionesCliente" :key="dir.id_direccion || dir.id_dir || Math.random()">
                            <label class="block cursor-pointer">
                                <div class="pos-address-card border rounded-[8px] p-5 transition-colors" :class="dirSeleccionada === (dir.id_direccion || dir.id_dir) ? 'is-selected border-2 border-[#fd7e14] bg-orange-50 shadow-md' : 'border-gray-200 hover:bg-gray-50'">
                                    <div class="flex items-start gap-4">
                                        <input type="radio" :value="dir.id_direccion || dir.id_dir" x-model="dirSeleccionada" class="mt-1 text-[#fd7e14] focus:ring-[#fd7e14] w-6 h-6">
                                        <div class="text-[15px] text-gray-700 leading-snug">
                                            <span class="font-black block text-[18px] text-black mb-1.5" x-text="dir.calle || dir.Calle || 'Sin calle'"></span>
                                            <span class="block text-gray-600 mb-1" x-text="'Manzana: ' + (dir.manzana||dir.Manzana||'-') + ' | Lote: ' + (dir.lote||dir.Lote||'-')"></span>
                                            <span class="block text-gray-600 font-medium" x-text="'Colonia: ' + (dir.colonia||dir.Colonia||'-')"></span>
                                            <span class="block text-gray-500 italic mt-2 bg-white px-3 py-1.5 border border-gray-200 rounded" x-show="dir.referencia || dir.Referencia" x-text="'Referencia: ' + (dir.referencia || dir.Referencia)"></span>
                                        </div>
                                    </div>
                                </div>
                            </label>
                        </template>
                    </div>
                    <div x-show="!dirFormVisible && direccionesCliente.length === 0 && !clienteFormVisible" class="text-center p-8 border-2 border-dashed border-gray-300 rounded-[8px] text-[16px] text-gray-500 font-medium bg-gray-50">
                        Este cliente no tiene direcciones guardadas.<br>Haz clic en "+ Nueva Dirección".
                    </div>

                    <div x-show="dirFormVisible" class="bg-gray-50 p-6 rounded-[8px] border border-gray-200 space-y-4 mt-3">
                        <h4 class="font-black text-[18px] text-gray-800 border-b border-gray-200 pb-3">Registrar Nueva Dirección</h4>
                        <div>
                            <label class="block text-[15px] font-bold text-gray-600 mb-2">Calle *</label>
                            <input type="text" x-model="nuevaDirData.calle" class="w-full border border-gray-300 rounded-[8px] py-3 px-4 text-[16px] focus:border-[#fd7e14] focus:outline-none">
                        </div>
                        <div class="flex gap-4">
                            <div class="flex-1">
                                <label class="block text-[15px] font-bold text-gray-600 mb-2">Manzana</label>
                                <input type="text" x-model="nuevaDirData.manzana" class="w-full border border-gray-300 rounded-[8px] py-3 px-4 text-[16px] focus:border-[#fd7e14] focus:outline-none">
                            </div>
                            <div class="flex-1">
                                <label class="block text-[15px] font-bold text-gray-600 mb-2">Lote</label>
                                <input type="text" x-model="nuevaDirData.lote" class="w-full border border-gray-300 rounded-[8px] py-3 px-4 text-[16px] focus:border-[#fd7e14] focus:outline-none">
                            </div>
                        </div>
                        <div>
                            <label class="block text-[15px] font-bold text-gray-600 mb-2">Colonia</label>
                            <input type="text" x-model="nuevaDirData.colonia" class="w-full border border-gray-300 rounded-[8px] py-3 px-4 text-[16px] focus:border-[#fd7e14] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[15px] font-bold text-gray-600 mb-2">Referencia</label>
                            <textarea x-model="nuevaDirData.referencia" rows="2" class="w-full border border-gray-300 rounded-[8px] py-3 px-4 text-[16px] focus:border-[#fd7e14] focus:outline-none resize-none"></textarea>
                        </div>
                    </div>

                </div>
            </div>

            <div class="p-6 flex gap-4 bg-gray-50 border-t border-gray-200 shrink-0">
                <button @click="modalCliente = false; nuevoClienteData = {nombre:'',apellido:'',telefono:''}; nuevaDirData = {calle:'',manzana:'',lote:'',colonia:'',referencia:''}; clienteFormVisible = false; dirFormVisible = false; clienteSeleccionado = null; direccionesCliente = []; dirSeleccionada = null; if(servicio === 4) modalEspecial = true;" class="flex-1 bg-white border border-gray-300 hover:bg-gray-100 text-gray-700 font-bold py-4 rounded-[8px] text-[18px] transition-colors">Cancelar / Volver</button>
                <button x-show="!soloClienteMode" @click="confirmarDomicilio()" :disabled="!esDomicilioValido() || guardandoCliente" :class="!esDomicilioValido() || guardandoCliente ? 'bg-[#fd7e14]/55 text-white/85 cursor-not-allowed' : 'bg-[#fd7e14] hover:bg-[#e36b0c] text-white shadow-md'" class="flex-1 font-black py-4 rounded-[8px] text-[18px] transition-colors flex items-center justify-center gap-2">
                    <svg x-show="guardandoCliente" class="animate-spin w-5 h-5 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                    <span x-text="guardandoCliente ? 'Guardando...' : 'Confirmar Dirección'"></span>
                </button>
                <button x-show="soloClienteMode" @click="confirmarSoloCliente()" :disabled="!esClienteValido()" :class="!esClienteValido() ? 'bg-[#17a2b8]/50 text-white/80 cursor-not-allowed' : 'bg-[#17a2b8] hover:bg-[#138496] text-white shadow-md'" class="flex-1 font-black py-4 rounded-[8px] text-[18px] transition-colors">Confirmar Cliente</button>
            </div>
        </div>
    </div>

    <div x-show="modalEspecial" x-cloak class="fixed inset-0 bg-black/40 z-[100] flex items-center justify-center p-4 backdrop-blur-sm">
        <div class="bg-white rounded-[35px] shadow-2xl w-[500px] max-w-full flex flex-col overflow-hidden" @click.away="modalEspecial = false">
            
            <div class="bg-[#17a2b8] p-6 flex justify-between items-center text-white relative">
                <h2 class="text-xl font-black italic uppercase tracking-tighter">Programar Pedido Especial</h2>
                <button @click="modalEspecial = false" class="hover:rotate-90 transition-transform font-black text-2xl leading-none">&times;</button>
            </div>
            
            <div class="p-8 space-y-5 overflow-y-auto max-h-[70vh] custom-scroll bg-white">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-1 italic">Fecha de Entrega *</label>
                        <input type="date" x-model="espData.fecha" class="w-full border-2 border-slate-100 rounded-xl py-3 px-4 font-bold focus:border-[#17a2b8] outline-none transition-all">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-1 italic">Hora de Entrega *</label>
                        <input type="time" x-model="espData.hora" class="w-full border-2 border-slate-100 rounded-xl py-3 px-4 font-bold focus:border-[#17a2b8] outline-none transition-all">
                    </div>
                </div>

                <div class="bg-gray-50 p-4 rounded-2xl border border-gray-100">
                    <label class="block text-[10px] font-black text-slate-400 uppercase mb-3 italic">Información del Cliente *</label>
                    
                    <div x-show="clienteSeleccionado || clienteFormVisible" class="bg-green-50 border border-green-200 p-3 rounded-xl flex justify-between items-center">
                        <div>
                            <span class="text-[10px] font-black text-green-600 uppercase block mb-0.5">Cliente en Base de Datos</span>
                            <span class="font-black text-green-800 block text-sm" x-text="clienteSeleccionado ? getClienteNombre(clienteSeleccionado) : nuevoClienteData.nombre"></span>
                        </div>
                        <button @click="modalEspecial = false; abrirModalCliente(true);" class="text-[10px] font-bold text-green-700 underline uppercase px-2 py-1">Cambiar</button>
                    </div>
                    
                    <div x-show="!clienteSeleccionado && !clienteFormVisible" class="pos-special-client-row flex items-center gap-2">
                        <input type="text" x-model="espData.nombre" placeholder="Nombre (Paso rápido)" class="pos-special-client-input flex-1 border-2 border-slate-200 rounded-xl py-3 px-4 font-bold text-sm focus:border-[#17a2b8] outline-none transition-all">
                        <span class="pos-special-client-or text-sm font-bold text-slate-400 italic">Ó</span>
                        <button @click="modalEspecial = false; abrirModalCliente(true);" class="pos-special-client-button bg-[#17a2b8] hover:bg-[#138496] text-white px-4 py-3 rounded-xl font-black text-[11px] uppercase tracking-wider flex items-center gap-1 shadow-sm whitespace-nowrap transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            Buscar / Reg.
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 italic">Método de Entrega *</label>
                    <div class="grid grid-cols-2 gap-2">
                        <button @click="espData.modo = 'recoger'" :class="espData.modo === 'recoger' ? 'bg-[#17a2b8] text-white shadow-inner' : 'bg-slate-100 text-slate-400 hover:bg-slate-200'" class="py-3 rounded-xl font-black uppercase text-[11px] italic transition-all">Recoger en Tienda</button>
                        <button @click="espData.modo = 'domicilio';" :class="espData.modo === 'domicilio' ? 'bg-[#17a2b8] text-white shadow-inner' : 'bg-slate-100 text-slate-400 hover:bg-slate-200'" class="py-3 rounded-xl font-black uppercase text-[11px] italic transition-all">A Domicilio</button>
                    </div>
                </div>

                <div x-show="espData.modo === 'domicilio'" x-transition class="mt-3 bg-cyan-50 border-2 border-dashed border-cyan-200 p-4 rounded-xl">
                    <label class="block text-[10px] font-black text-cyan-600 uppercase mb-2 italic">Domicilio de Entrega *</label>

                    <div x-show="!clienteSeleccionado && !clienteFormVisible" class="text-[11px] text-red-500 font-bold bg-white p-2 rounded border border-red-200">
                        ⚠️ Para enviar a domicilio, debes usar el botón "Buscar / Reg." arriba para asignar un cliente.
                    </div>

                    <div x-show="clienteSeleccionado || clienteFormVisible" class="space-y-3">
                        <div x-show="direccionesCliente.length > 0 && !dirFormVisible" class="space-y-2 max-h-32 overflow-y-auto custom-scroll pr-1">
                            <template x-for="dir in direccionesCliente" :key="dir.id_direccion || dir.id_dir">
                                <label class="flex items-start gap-2 p-2 bg-white rounded-lg border cursor-pointer transition-colors" :class="dirSeleccionada === (dir.id_direccion || dir.id_dir) ? 'border-[#17a2b8] shadow-sm' : 'border-cyan-100 hover:border-[#17a2b8]'">
                                    <input type="radio" :value="dir.id_direccion || dir.id_dir" x-model="dirSeleccionada" class="mt-1 text-[#17a2b8] focus:ring-[#17a2b8]">
                                    <div class="text-[11px] leading-tight text-gray-700">
                                        <span class="font-bold block text-black" x-text="dir.calle || dir.Calle"></span>
                                        <span x-text="'Col: ' + (dir.colonia || dir.Colonia || '-')"></span>
                                    </div>
                                </label>
                            </template>
                        </div>
                        
                        <div x-show="direccionesCliente.length === 0 && !dirFormVisible" class="text-[11px] text-slate-500 font-bold text-center bg-white p-2 rounded">
                            El cliente no tiene direcciones guardadas.
                        </div>

                        <button x-show="!dirFormVisible" @click="dirFormVisible = true; dirSeleccionada = null" type="button" class="w-full bg-white border border-[#17a2b8] text-[#17a2b8] font-bold py-2 rounded-lg text-[11px] uppercase transition-colors hover:bg-cyan-50">
                            + Agregar Nuevo Domicilio
                        </button>

                        <div x-show="dirFormVisible" class="bg-white p-3 rounded-lg border border-cyan-200 space-y-2">
                            <input type="text" x-model="nuevaDirData.calle" placeholder="Calle *" class="w-full border border-gray-300 rounded py-1.5 px-2 text-[11px] focus:border-[#17a2b8] outline-none">
                            <div class="flex gap-2">
                                <input type="text" x-model="nuevaDirData.manzana" placeholder="Manzana" class="w-1/2 border border-gray-300 rounded py-1.5 px-2 text-[11px] focus:border-[#17a2b8] outline-none">
                                <input type="text" x-model="nuevaDirData.lote" placeholder="Lote" class="w-1/2 border border-gray-300 rounded py-1.5 px-2 text-[11px] focus:border-[#17a2b8] outline-none">
                            </div>
                            <input type="text" x-model="nuevaDirData.colonia" placeholder="Colonia" class="w-full border border-gray-300 rounded py-1.5 px-2 text-[11px] focus:border-[#17a2b8] outline-none">
                            <input type="text" x-model="nuevaDirData.referencia" placeholder="Referencia" class="w-full border border-gray-300 rounded py-1.5 px-2 text-[11px] focus:border-[#17a2b8] outline-none">
                            
                            <button @click="dirFormVisible = false" type="button" class="w-full bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold py-1.5 rounded text-[10px] uppercase transition-colors">Cancelar Nueva Dirección</button>
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100">
                    <div class="flex justify-between items-end mb-4">
                        <span class="text-[10px] font-black text-slate-400 uppercase italic">Dejar <span x-text="id_venta_edit ? 'Nuevo Abono' : 'Anticipo'"></span> (Opcional)</span>
                        <div class="text-right bg-slate-50 px-4 py-2 rounded-xl border border-slate-100">
                            <span class="text-[10px] font-black text-slate-400 uppercase italic block leading-none mb-1">Total Pedido</span>
                            <span class="text-2xl font-black text-black leading-none" x-text="'$' + getGranTotal().toFixed(2)"></span>
                        </div>
                    </div>

                    <div x-show="total_pagado_previamente > 0" class="mb-4 bg-green-50 border border-green-200 p-3 rounded-xl flex justify-between items-center">
                        <span class="text-[11px] font-black text-green-700 uppercase">Abonado Previamente:</span>
                        <span class="text-lg font-black text-green-800" x-text="'$' + total_pagado_previamente.toFixed(2)"></span>
                    </div>

                    <div class="space-y-2.5">
                        <div class="flex items-center gap-3">
                            <label class="w-20 text-[11px] font-black text-slate-500 uppercase">Efectivo $</label>
                            <input type="number" step="0.1" min="0" x-model.number="espData.anticipo_efectivo" placeholder="0.00" class="flex-1 bg-white border-2 border-slate-200 rounded-xl py-2 px-3 text-lg font-black text-[#28a745] focus:outline-none focus:border-[#28a745] transition-colors">
                        </div>
                        <div class="flex items-center gap-3">
                            <label class="w-20 text-[11px] font-black text-slate-500 uppercase">Tarjeta $</label>
                            <input type="number" step="0.1" min="0" x-model.number="espData.anticipo_tarjeta" placeholder="0.00" class="flex-1 bg-white border-2 border-slate-200 rounded-xl py-2 px-3 text-lg font-black text-[#28a745] focus:outline-none focus:border-[#28a745] transition-colors">
                        </div>
                        <div class="flex items-center gap-3">
                            <label class="w-20 text-[11px] font-black text-slate-500 uppercase">Transf. $</label>
                            <div class="flex-1 flex gap-2">
                                <input type="number" step="0.1" min="0" x-model.number="espData.anticipo_transferencia" placeholder="0.00" class="w-1/2 bg-white border-2 border-slate-200 rounded-xl py-2 px-3 text-lg font-black text-[#28a745] focus:outline-none focus:border-[#28a745] transition-colors">
                                <input type="text" x-model="espData.referencia_transferencia" placeholder="Ref." class="w-1/2 bg-white border-2 border-slate-200 rounded-xl py-2 px-3 text-sm font-bold text-slate-600 focus:outline-none focus:border-[#17a2b8] transition-colors">
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 p-3 rounded-xl border flex justify-between items-center transition-colors" :class="(getAnticipoTotal() + total_pagado_previamente) > getGranTotal() ? 'bg-red-50 border-red-200' : 'bg-green-50 border-green-200'">
                        <span class="text-[11px] font-black uppercase" :class="(getAnticipoTotal() + total_pagado_previamente) > getGranTotal() ? 'text-red-700' : 'text-green-700'" x-text="id_venta_edit ? 'Nuevo Abono:' : 'Total Anticipo:'"></span>
                        <span class="text-xl font-black" :class="(getAnticipoTotal() + total_pagado_previamente) > getGranTotal() ? 'text-red-700' : 'text-green-700'" x-text="'$' + getAnticipoTotal().toFixed(2)"></span>
                    </div>
                    <p class="text-[10px] text-red-500 font-bold mt-2 text-center" x-show="(getAnticipoTotal() + total_pagado_previamente) > getGranTotal()">Los abonos superan el total de las pizzas</p>
                </div>
            </div>

            <div class="p-6 bg-white border-t border-slate-50 flex gap-3 shadow-inner">
                <button @click="modalEspecial = false" class="flex-1 font-black py-4 rounded-2xl text-[14px] uppercase italic text-slate-400 bg-slate-50 hover:bg-slate-100 transition-all">Cancelar</button>
                <button @click="confirmarEspecial()" :disabled="!isEspValido() || isProcessing" :class="!isEspValido() || isProcessing ? 'bg-[#17a2b8]/50 text-white/80' : 'bg-[#17a2b8] hover:bg-[#138496] text-white shadow-xl'" class="flex-1 font-black py-4 rounded-2xl text-[14px] uppercase italic transition-all">
                    <span x-show="!isProcessing" x-text="id_venta_edit ? 'Actualizar Especial' : 'Programar Especial'"></span>
                    <span x-show="isProcessing">Guardando...</span>
                </button>
            </div>
        </div>
    </div>

    </div>

    {{-- Modal Selector de Mesa (Mapa Visual) --}}
    <div x-show="modalSelectorMesa" x-cloak
         class="fixed inset-0 bg-black/70 z-[160] flex items-center justify-center p-4 backdrop-blur-sm"
         @click.self="modalSelectorMesa = false">
        <div class="bg-[#0d1117] rounded-2xl shadow-2xl w-full max-w-2xl overflow-hidden border border-white/[.07]">
            {{-- Header --}}
            <div class="flex items-center justify-between px-5 py-4 border-b border-white/[.06]">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#fd7e14] to-[#ffc107] flex items-center justify-center text-lg shrink-0">🍕</div>
                    <div>
                        <h2 class="text-base font-black text-gray-100 leading-none">Seleccionar Mesa</h2>
                        <p class="text-[10px] text-gray-500 font-bold mt-0.5 uppercase tracking-widest">Toca una mesa libre</p>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-3 text-[10px] font-bold text-gray-500 uppercase tracking-wide">
                        <span class="flex items-center gap-1.5"><span class="inline-block w-2.5 h-2.5 rounded-full bg-green-400 opacity-70"></span>Libre</span>
                        <span class="flex items-center gap-1.5"><span class="inline-block w-2.5 h-2.5 rounded-full bg-orange-400"></span>Ocupada</span>
                    </div>
                    <button @click="modalSelectorMesa = false" class="w-8 h-8 rounded-xl bg-white/[.07] hover:bg-white/[.12] flex items-center justify-center transition-colors">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            </div>
            {{-- Mapa --}}
            <div class="p-4">
                <div class="pos-mapa-wrap" x-ref="mapaSelector">
                    @php
                        $mapaLayout = [
                             1 => [20.8, 10.2, 'portrait',  0],
                             2 => [41.2, 10.2, 'portrait',  0],
                             3 => [62.6, 10.0, 'portrait',  0],
                             4 => [76.8, 32.6, 'portrait', -15],
                             5 => [80.2, 52.3, 'landscape', 0],
                             6 => [30.7, 29.8, 'portrait',  0],
                             7 => [51.9, 29.8, 'portrait',  0],
                             8 => [51.9, 52.9, 'portrait',  0],
                             9 => [51.9, 73.3, 'portrait',  0],
                            10 => [51.7, 92.4, 'wide',      0],
                            11 => [ 5.7, 36.6, 'tall',      0],
                        ];
                    @endphp
                    @foreach($mapaLayout as $num => [$left, $top, $size, $rot])
                        @php
                            $style = "left:{$left}%;top:{$top}%;" . ($rot ? "transform:translate(-50%,-50%) rotate({$rot}deg);" : '');
                        @endphp
                        <div class="pos-mesa-card {{ $size }}"
                             style="{{ $style }}"
                             :class="estadoMesas[{{ $num }}] ? 'ocupada' : 'libre'"
                             @click="seleccionarMesa({{ $num }})">
                            <div class="pos-mesa-inner">
                                <div class="pos-mesa-dot" :class="estadoMesas[{{ $num }}] ? 'bg-orange-400' : 'bg-green-400 opacity-70'"></div>
                                <span class="pos-mesa-num">{{ $num }}</span>
                                <template x-if="estadoMesas[{{ $num }}]">
                                    <span class="pos-mesa-sub" x-text="estadoMesas[{{ $num }}].nombreClie || 'Ocupada'"></span>
                                </template>
                            </div>
                        </div>
                    @endforeach
                </div>
                <p class="text-center text-[11px] text-gray-600 font-bold mt-3">
                    <span x-text="Object.keys(estadoMesas).length"></span> ocupadas ·
                    <span x-text="11 - Object.keys(estadoMesas).length"></span> libres
                </p>
            </div>
        </div>
    </div>

    <div x-show="modalCortesia" x-cloak class="fixed inset-0 bg-black/60 z-[150] flex items-center justify-center p-4 backdrop-blur-sm"
         @keydown.enter.window="if(modalCortesia) confirmarCortesia()">
        <div class="bg-white rounded-2xl shadow-2xl w-[380px]" @click.away="modalCortesia = false; _pendingCortesia = null;">
            <div class="bg-amber-500 p-5 rounded-t-2xl flex justify-between items-center text-white">
                <div>
                    <p class="text-[10px] font-black uppercase tracking-widest opacity-80">Autorización Requerida</p>
                    <h3 class="font-black text-[18px] uppercase italic tracking-wide leading-tight">Aplicar Descuento</h3>
                </div>
                <button @click="modalCortesia = false; _pendingCortesia = null;" class="font-black text-2xl leading-none hover:text-amber-200 transition-colors">&times;</button>
            </div>
            <div class="p-6 space-y-4">
                <p class="text-sm text-gray-600 font-medium leading-relaxed">
                    Para aplicar un descuento del <strong class="text-amber-600" x-text="_pendingCortesia + '%'"></strong>
                    se necesita la contraseña de un administrador.
                </p>
                <div>
                    <label class="block text-[10px] font-black text-gray-500 uppercase tracking-widest mb-2">Contraseña de Administrador</label>
                    <input type="password"
                           x-model="cortesiaPassInput"
                           @keydown.enter="confirmarCortesia()"
                           placeholder="Contraseña..."
                           class="w-full border-2 border-gray-200 rounded-xl py-3 px-4 text-[14px] font-bold focus:outline-none focus:border-amber-400 transition-colors">
                    <p x-show="cortesiaPassError" x-text="cortesiaPassError" class="text-red-500 text-xs font-bold mt-2" x-cloak></p>
                </div>
            </div>
            <div class="p-5 bg-gray-50 rounded-b-2xl flex gap-3 border-t border-gray-100">
                <button @click="modalCortesia = false; _pendingCortesia = null;"
                        class="flex-1 font-bold text-gray-500 bg-white border border-gray-200 rounded-xl py-3 hover:bg-gray-100 transition-colors">
                    Cancelar
                </button>
                <button @click="confirmarCortesia()"
                        class="flex-1 font-black bg-amber-500 hover:bg-amber-600 text-white rounded-xl py-3 uppercase italic tracking-wide transition-colors">
                    Confirmar
                </button>
            </div>
        </div>
    </div>

    <div x-show="modalPago" x-cloak class="fixed inset-0 bg-black/40 z-[100] flex items-center justify-center p-4 backdrop-blur-sm">
            <div class="bg-white rounded-2xl shadow-2xl w-[450px] flex flex-col overflow-hidden" @click.away="modalPago = false">
                <div class="bg-[#28a745] p-5 flex justify-between items-center text-white">
                    <h2 class="text-xl font-black uppercase italic tracking-wider">Cobrar Pedido</h2>
                    <button @click="modalPago = false" class="hover:text-green-200 font-black text-2xl leading-none">&times;</button>
                </div>
                
                <div class="p-6 bg-white space-y-4">
                    <div class="text-center p-4 bg-gray-50 rounded-xl border border-gray-100 relative">
                        <p class="text-[11px] font-black text-gray-400 uppercase tracking-widest mb-1">Total a Cobrar</p>
                        <p class="text-4xl font-black text-[#28a745]" x-text="'$' + getGranTotal().toFixed(2)"></p>
                        
                        <div x-show="cortesia > 0" class="absolute top-2 right-2 bg-red-100 text-red-600 text-[10px] font-black px-2 py-1 rounded uppercase">
                            - <span x-text="cortesia"></span>% Desc.
                        </div>
                    </div>

                    <div x-show="total_pagado_previamente > 0" class="bg-green-50 border border-green-200 p-3 rounded-xl flex justify-between items-center">
                        <span class="text-[11px] font-black text-green-700 uppercase">Pagado Previamente:</span>
                        <span class="text-lg font-black text-green-800" x-text="'$' + total_pagado_previamente.toFixed(2)"></span>
                    </div>

                    <div class="pos-discount-toggle flex gap-2 bg-gray-100 p-1.5 rounded-lg">
                        <button @click="cortesia = 0; autoFillAfterCortesia()" :class="cortesia === 0 ? 'bg-slate-700 text-white shadow-sm' : 'text-gray-400 hover:text-gray-200'" class="flex-1 py-2 rounded-lg font-black text-[11px] tracking-wide transition-all">Sin Desc.</button>
                        <button @click="pedirCortesia(40)" :class="cortesia === 40 ? 'bg-blue-600 text-white shadow-sm shadow-blue-900/40' : 'text-gray-400 hover:text-gray-200'" class="flex-1 py-2 rounded-lg font-black text-[11px] tracking-wide transition-all">40% Empl.</button>
                        <button @click="pedirCortesia(100)" :class="cortesia === 100 ? 'bg-red-600 text-white shadow-sm shadow-red-900/40' : 'text-gray-400 hover:text-gray-200'" class="flex-1 py-2 rounded-lg font-black text-[11px] tracking-wide transition-all">100% Cort.</button>
                    </div>

                    <div x-show="cortesia !== 100" class="space-y-3 pt-2">
                        <label class="block text-[11px] font-black text-gray-600 uppercase mb-2">Métodos de Pago</label>
                        
                        {{-- Efectivo --}}
                        <label class="pos-pago-card block cursor-pointer select-none" :class="pagos.efectivo.activo ? 'pos-pago-card-on' : ''">
                            <input type="checkbox" x-model="pagos.efectivo.activo" @change="autoFillPago('efectivo')" class="sr-only">
                            <div class="flex items-center gap-3 p-3.5">
                                <div class="pos-pago-icon-wrap pos-pago-green shrink-0">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                </div>
                                <span class="pos-pago-label flex-1">Efectivo</span>
                                <div class="pos-pago-check-circle" :class="pagos.efectivo.activo ? 'pos-pago-check-on' : ''">
                                    <svg x-show="pagos.efectivo.activo" class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                </div>
                            </div>
                            <div x-show="pagos.efectivo.activo" x-transition class="px-3.5 pb-3.5 flex gap-2">
                                <input type="number" step="0.1" min="0" x-model.number="pagos.efectivo.monto" placeholder="Monto $" class="pos-pago-input w-1/2">
                                <input type="number" step="0.1" min="0" x-model.number="pagos.efectivo.entregado" placeholder="Recibido $" class="pos-pago-input w-1/2">
                            </div>
                        </label>

                        {{-- Tarjeta --}}
                        <label class="pos-pago-card block cursor-pointer select-none" :class="pagos.tarjeta.activo ? 'pos-pago-card-on' : ''">
                            <input type="checkbox" x-model="pagos.tarjeta.activo" @change="autoFillPago('tarjeta')" class="sr-only">
                            <div class="flex items-center gap-3 p-3.5">
                                <div class="pos-pago-icon-wrap pos-pago-cyan shrink-0">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                </div>
                                <span class="pos-pago-label flex-1">Tarjeta</span>
                                <div class="pos-pago-check-circle" :class="pagos.tarjeta.activo ? 'pos-pago-check-on' : ''">
                                    <svg x-show="pagos.tarjeta.activo" class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                </div>
                            </div>
                            <div x-show="pagos.tarjeta.activo" x-transition class="px-3.5 pb-3.5">
                                <input type="number" step="0.1" min="0" x-model.number="pagos.tarjeta.monto" placeholder="Monto $" class="pos-pago-input w-full">
                            </div>
                        </label>

                        {{-- Transferencia --}}
                        <label class="pos-pago-card block cursor-pointer select-none" :class="pagos.transferencia.activo ? 'pos-pago-card-on' : ''">
                            <input type="checkbox" x-model="pagos.transferencia.activo" @change="autoFillPago('transferencia')" class="sr-only">
                            <div class="flex items-center gap-3 p-3.5">
                                <div class="pos-pago-icon-wrap pos-pago-purple shrink-0">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                </div>
                                <span class="pos-pago-label flex-1">Transferencia</span>
                                <div class="pos-pago-check-circle" :class="pagos.transferencia.activo ? 'pos-pago-check-on' : ''">
                                    <svg x-show="pagos.transferencia.activo" class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                </div>
                            </div>
                            <div x-show="pagos.transferencia.activo" x-transition class="px-3.5 pb-3.5 flex gap-2">
                                <input type="number" step="0.1" min="0" x-model.number="pagos.transferencia.monto" placeholder="Monto $" class="pos-pago-input w-1/2">
                                <input type="text" x-model="pagos.transferencia.referencia" placeholder="Referencia" class="pos-pago-input w-1/2">
                            </div>
                        </label>
                    </div>

                    <div x-show="cortesia !== 100" class="mt-4 p-3 rounded-xl border flex justify-between items-center transition-colors" :class="faltaPagar() === 0 ? 'bg-green-50 border-green-200' : (faltaPagar() < 0 ? 'bg-red-50 border-red-200' : 'bg-orange-50 border-orange-200')">
                        <span class="text-[11px] font-black uppercase" :class="faltaPagar() === 0 ? 'text-green-700' : (faltaPagar() < 0 ? 'text-red-700' : 'text-orange-700')" x-text="faltaPagar() > 0 ? 'Falta Cobrar:' : (faltaPagar() < 0 ? 'Excede:' : 'Completado')"></span>
                        <span class="text-xl font-black" :class="faltaPagar() === 0 ? 'text-green-700' : (faltaPagar() < 0 ? 'text-red-700' : 'text-orange-700')" x-text="Math.abs(faltaPagar()).toFixed(2)"></span>
                    </div>
                </div>

                <div class="pos-modal-pago-footer p-5 bg-gray-50 border-t border-gray-100 flex gap-3">
                    <button @click="modalPago = false; if(servicio === 3) abrirModalCliente(false, true);" class="pos-btn-secondary flex-1 font-bold text-gray-500 bg-white border border-gray-200 rounded-xl py-3 transition-colors">Volver</button>
                    <button @click="procesarOrdenFinal(false)" :disabled="!pagosValidos() || isProcessing" :class="!pagosValidos() || isProcessing ? 'bg-[#ced4da] text-gray-500' : 'bg-[#28a745] hover:bg-[#218838] text-white shadow-lg shadow-green-900/30'" class="flex-2 font-black rounded-xl py-3.5 uppercase italic disabled:opacity-50 transition-all text-[13px] tracking-wide">
                        <span x-show="!isProcessing">Confirmar Pago</span>
                        <span x-show="isProcessing">Procesando...</span>
                    </button>
                </div>
            </div>
        </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('posApp', () => ({
                openServicio: false,
                openExtras: false,

                mobilePayOpen: false,
                mobilePayTouchStartY: 0,
                productModalTouchStartY: 0,
                cat: 12, view: 'pizzas', search: '', cart: {!! json_encode($cart_preloaded ?? []) !!}, cartGroups: [], 
                servicio: {{ $venta_edit->tipo_servicio ?? 3 }}, 
                mesa: '{{ $venta_edit->mesa ?? '' }}', 
                nombreClienteMesa: '{{ $venta_edit->nombreClie ?? '' }}',
                id_venta_edit: {{ $venta_edit->id_venta ?? 'null' }},
                esAdmin: {{ (auth()->check() && auth()->user()->id_ca == 1) ? 'true' : 'false' }},
                modalAdminPass: false,
                adminPasswordInput: '',
                adminPassError: '',
                modalCortesia: false,
                modalSelectorMesa: false,
                estadoMesas: {},
                cargandoMesas: false,
                _pendingCortesia: null,
                cortesiaPassInput: '',
                cortesiaPassError: '',
                _pendingEsAbierta: false,
                comentariosGenerales: '{{ $venta_edit->comentarios ?? '' }}', comentariosGeneralesTemp: '', modalComentarios: false,
                modalOpc: false, opcItem: null,

                cortesia: 0, 

                showIngs: false, tempIngs: [],

                modalPaq1: false, paq1Pizzas: [], paq1MitadesMode: false, paq1Halves: [], paqObj: null,
                modalPaq2: false, paq2Tipo: 'hamb', paq2Extra: '', paq2Pizza: '', paq2MitadesMode: false, paq2MitadesArr: [],
                modalPaq3: false, paq3Pizzas: [], paq3MitadesMode: false, paq3Halves: [],
                modalIngredientes: false, ingTam: null, ingSel: [], searchIng: '',ingModo: 'completa',ingMitad1: [],ingMitad2: [],
                modalMitades: false, mitTam: null, mitSel: [],
                modalRectangular: false, rectItem: null, rectSel: [],
                modalBarra: false, barraItem: null, barraSel: [],
                modalBebida: false, bebidaItem: null,
                modalMagno: false, magnoItem: null, magnoSel: [],

                modalCliente: false, 
                soloClienteMode: false, // <-- NUEVA VARIABLE
                modalPago: false,
                isProcessing: false,
                searchClienteText: '', showClientesList: false,
                clienteSeleccionado: null, direccionesCliente: [], dirSeleccionada: null,
                clienteFormVisible: false, dirFormVisible: false, guardandoCliente: false,
                nuevoClienteData: { nombre: '', apellido: '', telefono: '' }, 
                nuevaDirData: { calle: '', manzana: '', lote: '', colonia: '', referencia: '' },

                // Listas reactivas — Alpine detecta cambios y refresca el dropdown automáticamente
                listaClientes: dbClientes,
                listaDirecciones: dbDirecciones,

                pagos: {
                    efectivo: { activo: false, monto: null, entregado: null },
                    tarjeta: { activo: false, monto: null },
                    transferencia: { activo: false, monto: null, referencia: '' }
                },
                
                pagosPreviosRAW: {!! json_encode($pagos_edit ?? []) !!},
                total_pagado_previamente: 0,
                domicilioPrevio: {!! json_encode($domicilio_edit ?? null) !!},
                pespecialPrevio: {!! json_encode($pespecial_edit ?? null) !!},

                init() {
                    if(this.cart && this.cart.length > 0) {
                        this.actualizarCarrito();
                    }
                    
                    if (this.domicilioPrevio) {
                        let clie = this.listaClientes.find(c => c.id_clie == this.domicilioPrevio.id_clie || c.id_cliente == this.domicilioPrevio.id_clie);
                        if (clie) {
                            this.seleccionarCliente(clie);
                            this.dirSeleccionada = this.domicilioPrevio.id_dir;
                        }
                    }

                    if(this.pagosPreviosRAW && this.pagosPreviosRAW.length > 0) {
                        this.total_pagado_previamente = this.pagosPreviosRAW.reduce((sum, p) => sum + parseFloat(p.monto), 0);
                    }

                    if (this.pespecialPrevio) {
                        let fParts = this.pespecialPrevio.fecha_entrega.split(' ');
                        this.espData.fecha = fParts[0];
                        this.espData.hora = fParts[1] ? fParts[1].substring(0, 5) : '';
                        this.espData.modo = this.pespecialPrevio.id_dir ? 'domicilio' : 'recoger';
                    }
                },

                // Mapa de nombre de categoría → emoji
                getDirectoEmoji(catId) {
                    const catEx = (typeof dbCategoriasExtras !== 'undefined' ? dbCategoriasExtras : []).find(c => parseInt(c.id_cat) === parseInt(catId));
                    if (!catEx) return '🍽️';
                    const icono = this.getCatIcon(catEx.descripcion) || '';
                    const m = icono.match(/^(\p{Extended_Pictographic})/u);
                    return m ? m[1] : '🍽️';
                },
                getCatIcon(nombre) {
                    const n = (nombre || '').toLowerCase().trim();
                    const mapa = {
                        'alitas':         '🍗 Alitas',
                        'ord. alitas':    '🍗 Alitas',
                        'hamburguesas':   '🍔 Hamburguesas',
                        'hamburguesa':    '🍔 Hamburguesas',
                        'costillas':      '🥩 Costillas',
                        'ord. costillas': '🥩 Costillas',
                        'papas':          '🍟 Papas',
                        'ord. papas':     '🍟 Papas',
                        'spaguetty':      '🍝 Spaguetty',
                        'spaghetti':      '🍝 Spaguetty',
                        'espagueti':      '🍝 Espagueti',
                        'especialidades': '⭐ Especialidades',
                        'mariscos':       '🦐 Mariscos',
                        'bebidas':        '🥤 Bebidas',
                        'refrescos':      '🥤 Refrescos',
                        'pizzas':         '🍕 Pizzas',
                        'rectangular':    '🍕 Rectangular',
                        'barra':          '🍕 Barra',
                        'magno':          '🍕 Magno',
                        'boneless':       '🍗 Boneless',
                        'snacks':         '🍿 Snacks',
                        'postres':        '🍰 Postres',
                        'ensaladas':      '🥗 Ensaladas',
                    };
                    // Buscar coincidencia exacta primero, luego parcial
                    if (mapa[n]) return mapa[n];
                    for (const [key, val] of Object.entries(mapa)) {
                        if (n.includes(key) || key.includes(n)) return val;
                    }
                    // Si no hay coincidencia, devolver con emoji genérico
                    return '🍽️ ' + nombre;
                },

                getListaTamanos() {
                    let d = this.cat === 12 ? dbPizzas : (this.cat === 2 ? dbMariscos : []);
                    if(this.search) d = d.filter(i => i.nombre.toLowerCase().includes(this.search.toLowerCase()));
                    return d;
                },
                getListaDirectos() {
                    let d = dbDirectos.filter(i => i.cat === this.cat);
                    if(this.search) d = d.filter(i => i.nombre.toLowerCase().includes(this.search.toLowerCase()));
                    return d;
                },
                getListaBebidas() {
                    let d = dbBebidas;
                    if(this.search) d = d.filter(i => i.nombre.toLowerCase().includes(this.search.toLowerCase()));
                    return d;
                },
                
                getClienteNombre(cl) {
                    let nom = cl.nombre || cl.Nombre || '';
                    let ape = cl.apellido || cl.Apellido || '';
                    if (!nom && cl.cliente) nom = cl.cliente;
                    return (nom + ' ' + ape).trim() || 'Sin Nombre';
                },

                getClientesFiltrados() {
                    let listaSegura = Array.isArray(this.listaClientes) ? this.listaClientes : [];
                    if(!this.searchClienteText || this.searchClienteText.trim() === '') return listaSegura; 
                    let txt = this.searchClienteText.toLowerCase().trim();
                    return listaSegura.filter(c => {
                        let nom = (c.nombre || c.Nombre || '').toLowerCase();
                        let ape = (c.apellido || c.Apellido || '').toLowerCase();
                        let tel = (c.telefono || c.Telefono || '').toLowerCase();
                        let full = (nom + ' ' + ape).trim();
                        return full.includes(txt) || tel.includes(txt);
                    });
                },
                getClienteTelefono(cl) {
                    return cl.telefono || cl.Telefono || cl.celular || cl.numero || 'Sin Teléfono';
                },
                
                abrirOpciones(item) { this.opcItem = item; this.modalOpc = true; },
                abrirBebida(item) { this.bebidaItem = item; this.modalBebida = true; },
                generateUID() { return Math.random().toString(36).substr(2, 9); },

                cleanSize(str) {
                    if (!str) return '';
                    let s = str.toLowerCase();
                    if(s.includes('chica')) return 'Chica';
                    if(s.includes('mediana') || s.includes('media')) return 'Mediana';
                    if(s.includes('grande')) return 'Grande';
                    if(s.includes('familiar')) return 'Familiar';
                    return str; 
                },

                getPrecioOrilla(nombreBase) {
                    let n = nombreBase.toLowerCase();
                    if(n.includes('chica')) return dbPreciosOrilla.chica;
                    if(n.includes('mediana') || n.includes('media')) return dbPreciosOrilla.mediana;
                    if(n.includes('grande')) return dbPreciosOrilla.grande;
                    if(n.includes('familiar')) return dbPreciosOrilla.familiar;
                    return dbPreciosOrilla.chica; 
                },

                fixPrecioOrilla(item) {
                    if (item.precio_orilla && item.precio_orilla > 0) return;
                    if (item.tipo === 'paq') {
                        item.precio_orilla = dbPreciosOrilla.grande;
                    } else if (item.is_magno || item.col === 'id_rec' || item.col === 'id_barr') {
                        item.precio_orilla = dbPreciosOrilla.familiar; 
                    } else {
                        let cTam = this.cleanSize(item.nombre_base);
                        item.precio_orilla = this.getPrecioOrilla(cTam);
                    }
                },

                cartItemTone(item) {
                    if (!item) return 'default';
                    const name = (item.nombre_base || '').toLowerCase();

                    if (item.visual_tone) return item.visual_tone;
                    if (item.tipo === 'paq' || item.col === 'id_paquete') return 'package';
                    if (item.is_magno || item.col === 'id_magno' || name.includes('magno')) return 'magno';
                    if (item.col === 'id_rec' || name.includes('rectangular')) return 'rectangular';
                    if (item.col === 'id_barr' || name.includes('barra')) return 'barra';
                    if (item.col === 'id_refresco' || name.includes('refresco') || name.includes('jarrito')) return 'drink';
                    if (
                        name.includes('alita') ||
                        name.includes('hamburguesa') ||
                        name.includes('costilla') ||
                        name.includes('papa') ||
                        name.includes('espagueti')
                    ) return 'snack';
                    if (item.tipo === 'directo') return 'snack';
                    return 'default';
                },

                cartItemToneColors(item) {
                    const tone = this.cartItemTone(item);
                    const colors = {
                        package: { main: '#ffc107', text: '#111827', soft: '#fff8db', deleteBg: 'rgba(255,255,255,0.22)', deleteText: '#7a5200' },
                        magno: { main: '#343a40', text: '#ffffff', soft: '#f1f5f9', deleteBg: 'rgba(255,255,255,0.16)', deleteText: '#ffffff' },
                        rectangular: { main: '#fd7e14', text: '#ffffff', soft: '#fff4e8', deleteBg: 'rgba(255,255,255,0.18)', deleteText: '#ffffff' },
                        barra: { main: '#17a2b8', text: '#ffffff', soft: '#e9fbfd', deleteBg: 'rgba(255,255,255,0.18)', deleteText: '#ffffff' },
                        drink: { main: '#17a2b8', text: '#ffffff', soft: '#e9fbfd', deleteBg: 'rgba(255,255,255,0.18)', deleteText: '#ffffff' },
                        snack: { main: '#3b82f6', text: '#ffffff', soft: '#eff6ff', deleteBg: 'rgba(255,255,255,0.18)', deleteText: '#ffffff' },
                        default: { main: '#cbd5e1', text: '#212529', soft: '#ffffff', deleteBg: '#fee2e2', deleteText: '#dc3545' }
                    };
                    return colors[tone] || colors.default;
                },

                cartItemShellStyle(item) {
                    const colors = this.cartItemToneColors(item);
                    return {
                        borderColor: colors.main,
                        backgroundColor: colors.soft
                    };
                },

                cartItemHeaderStyle(item) {
                    return {
                        backgroundColor: this.cartItemToneColors(item).main
                    };
                },

                cartItemHeaderTextStyle(item) {
                    return {
                        color: this.cartItemToneColors(item).text
                    };
                },

                cartItemDeleteStyle(item) {
                    const colors = this.cartItemToneColors(item);
                    return {
                        backgroundColor: colors.deleteBg,
                        color: colors.deleteText
                    };
                },

                pizzaPairTone(group) {
                    const items = Array.isArray(group?.items) ? group.items : [];
                    const hasMitades = items.some(entry => {
                        const item = entry?.item || {};
                        const name = (item.nombre_base || '').toLowerCase();
                        return item.tipo === 'piz_mitad' || name.includes('mitad y mitad');
                    });
                    return hasMitades ? 'mitades' : 'default';
                },

                pizzaPairToneColors(group) {
                    const palette = {
                        mitades: { main: '#dc3545', text: '#ffffff', deleteBg: 'rgba(255,255,255,0.18)', deleteText: '#ffffff', border: '#dc3545' },
                        default: { main: '#fbbf24', text: '#111827', deleteBg: 'rgba(255,255,255,0.22)', deleteText: '#7a5200', border: '#fbbf24' }
                    };
                    return palette[this.pizzaPairTone(group)] || palette.default;
                },

                pizzaPairShellStyle(group) {
                    const colors = this.pizzaPairToneColors(group);
                    return {
                        borderColor: colors.border
                    };
                },

                pizzaPairHeaderStyle(group) {
                    return {
                        backgroundColor: this.pizzaPairToneColors(group).main
                    };
                },

                pizzaPairHeaderTextStyle(group) {
                    return {
                        color: this.pizzaPairToneColors(group).text
                    };
                },

                pizzaPairDeleteStyle(group) {
                    const colors = this.pizzaPairToneColors(group);
                    return {
                        backgroundColor: colors.deleteBg,
                        color: colors.deleteText
                    };
                },

                pizzaPairHeaderLabel(group) {
                    return this.pizzaPairTone(group) === 'mitades'
                        ? 'Mitad y Mitad ' + group.size
                        : 'Pizzas ' + group.size;
                },

                cartItemHeaderLabel(item) {
                    if (!item) return '';
                    if (item.is_magno || item.col === 'id_magno') return 'Magno';
                    if (item.col === 'id_rec') return 'Pizza Rectangular';
                    if (item.col === 'id_barr') return 'Pizza de Barra';
                    if (item.tipo === 'paq') return item.nombre_base;
                    return item.nombre_base;
                },

                actualizarCarrito() {
                    let pizzasFlat = [];
                    let normals = [];

                    this.cart.forEach((cItem, index) => {
                        if (cItem.es_pizza && !cItem.is_magno) { 
                            let baseSize = this.cleanSize(cItem.nombre_base).toUpperCase();
                            cItem.subtotalBase = cItem.precioBase;
                            cItem.subtotal = cItem.precioBase + (cItem.orilla_queso ? cItem.precio_orilla : 0);
                            cItem.descuentoPromo = 0;
                            cItem.precioFinal = cItem.precioBase;

                            if (baseSize !== '') {
                                for (let i = 0; i < cItem.qty; i++) {
                                    let cloneUID = cItem.uid + '_' + i;
                                    pizzasFlat.push({ cartIndex: index, size: baseSize, price: cItem.precioBase, item: { ...cItem, unique_key: cloneUID } });
                                }
                            }
                        } else {
                            cItem.subtotalBase = cItem.precioBase * cItem.qty;
                            let extraOrillasPaq = (cItem.orillas_qty || 0) * (cItem.precio_orilla || 0) * cItem.qty;
                            let extraOrillaUnica = (cItem.orilla_queso ? cItem.precio_orilla * cItem.qty : 0);
                            let extraRefresco = (cItem.refresco_600 ? 10 * cItem.qty : 0);
                            cItem.subtotal = cItem.subtotalBase + extraOrillaUnica + extraOrillasPaq + extraRefresco;
                            cItem.descuentoPromo = 0;
                            cItem.precioFinal = cItem.precioBase + (cItem.orilla_queso ? cItem.precio_orilla : 0) + ((cItem.orillas_qty || 0) * (cItem.precio_orilla || 0)) + (cItem.refresco_600 ? 10 : 0);
                            normals.push({ cartIndex: index, item: cItem });
                        }
                    });

                    let grouped = pizzasFlat.reduce((acc, p) => {
                        acc[p.size] = acc[p.size] || [];
                        acc[p.size].push(p);
                        return acc;
                    }, {});

                    this.cartGroups = [];

                    for (let size in grouped) {
                        let pArr = grouped[size];
                        pArr.sort((a, b) => b.price - a.price);

                        for (let i = 0; i < pArr.length; i += 2) {
                            let p1 = pArr[i];
                            let p2 = pArr[i + 1];

                            let groupItems = [p1];
                            let subGroup = p1.price + (p1.item.orilla_queso ? p1.item.precio_orilla : 0);
                            p1.item.precioCobrado = p1.price;
                            p1.item.precioFinal = p1.item.precioCobrado + (p1.item.orilla_queso ? p1.item.precio_orilla : 0);

                            if (p2) {
                                p2.item.descuentoPromo += p2.price; 
                                p2.item.subtotal -= p2.price;
                                p2.item.precioCobrado = 0;
                                p2.item.precioFinal = 0 + (p2.item.orilla_queso ? p2.item.precio_orilla : 0);
                                subGroup += (p2.item.orilla_queso ? p2.item.precio_orilla : 0);
                                groupItems.push(p2);
                                this.cartGroups.push({ id_grupo: this.generateUID(), type: 'pizza_pair', size: this.cleanSize(size), items: groupItems, subtotal: subGroup });
                            } else {
                                let desc = p1.price * 0.40;
                                p1.item.descuentoPromo += desc;
                                p1.item.subtotal -= desc;
                                p1.item.precioCobrado = p1.price - desc;
                                p1.item.precioFinal = p1.item.precioCobrado + (p1.item.orilla_queso ? p1.item.precio_orilla : 0);
                                subGroup -= desc;
                                this.cartGroups.push({ id_grupo: this.generateUID(), type: 'pizza_pair', size: this.cleanSize(size), items: groupItems, subtotal: subGroup });
                            }
                        }
                    }

                    normals.forEach(n => {
                        this.cartGroups.push({
                            id_grupo: this.generateUID(),
                            type: 'normal', cIdx: n.cartIndex, item: n.item, subtotal: n.item.subtotal
                        });
                    });
                },

                getCartAnimationTarget() {
                    const cartPanel = this.$refs.cartPanel;
                    const payTarget = this.$refs.payTarget;
                    const isVisible = (el) => {
                        if (!el) return false;
                        const rect = el.getBoundingClientRect();
                        return rect.width > 0 && rect.height > 0 && rect.bottom > 0 && rect.right > 0 && rect.top < window.innerHeight && rect.left < window.innerWidth;
                    };

                    if (isVisible(cartPanel)) return cartPanel;
                    if (isVisible(payTarget)) return payTarget;
                    return cartPanel || payTarget || null;
                },

                animateToCart(event, label = 'Agregado') {
                    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

                    const source = event?.currentTarget || event?.target;
                    const target = this.getCartAnimationTarget();
                    if (!source || !target) return;

                    const sourceRect = source.getBoundingClientRect();
                    const targetRect = target.getBoundingClientRect();
                    if (!sourceRect.width || !sourceRect.height || !targetRect.width || !targetRect.height) return;

                    const flyer = document.createElement('div');
                    flyer.className = 'pos-cart-flyer';
                    flyer.textContent = '+ ' + label;
                    document.body.appendChild(flyer);

                    const flyerRect = flyer.getBoundingClientRect();
                    const startX = sourceRect.left + sourceRect.width / 2 - flyerRect.width / 2;
                    const startY = sourceRect.top + sourceRect.height / 2 - flyerRect.height / 2;
                    const endX = targetRect.left + targetRect.width / 2 - flyerRect.width / 2;
                    const endY = targetRect.top + Math.min(targetRect.height / 2, 70) - flyerRect.height / 2;
                    const liftY = Math.min(startY, endY) - 45;

                    if (!flyer.animate) {
                        flyer.style.transform = `translate3d(${endX}px, ${endY}px, 0) scale(0.55)`;
                        flyer.style.opacity = '0';
                        setTimeout(() => flyer.remove(), 280);
                        return;
                    }

                    flyer.animate([
                        { transform: `translate3d(${startX}px, ${startY}px, 0) scale(1)`, opacity: 0.95 },
                        { transform: `translate3d(${(startX + endX) / 2}px, ${liftY}px, 0) scale(0.92)`, opacity: 0.9, offset: 0.55 },
                        { transform: `translate3d(${endX}px, ${endY}px, 0) scale(0.55)`, opacity: 0 }
                    ], {
                        duration: 680,
                        easing: 'cubic-bezier(.22,.8,.25,1)',
                        fill: 'forwards'
                    }).onfinish = () => flyer.remove();

                    if (target.animate) {
                        target.animate([
                            { boxShadow: '0 0 0 rgba(255, 193, 7, 0)' },
                            { boxShadow: '0 0 0 5px rgba(255, 193, 7, 0.28)' },
                            { boxShadow: '0 0 0 rgba(255, 193, 7, 0)' }
                        ], {
                            duration: 520,
                            easing: 'ease-out'
                        });
                    }
                },

                addPizzaToMainCart(obj, event = null, label = 'Pizza') {
                    this.cart.push({ ...obj, qty: 1, uid: this.generateUID() });
                    this.actualizarCarrito();
                    this.animateToCart(event, label);
                },

                addOpc(t, event = null) {
                    let cTam = this.cleanSize(t.tamano);
                    let nomFull = (this.cat === 12 ? 'Pizza ' : 'Mariscos ') + cTam;
                    this.addPizzaToMainCart({
                        db_id: t.id, col: (this.cat === 12 ? 'id_pizza' : 'id_maris'), tipo: 'pizza_normal', es_pizza: true, is_magno: false,
                        nombre_base: nomFull, variante: this.opcItem.nombre, precioBase: parseFloat(t.precio),
                        orilla_queso: false, precio_orilla: this.getPrecioOrilla(cTam)
                    }, event, this.opcItem.nombre);
                    this.modalOpc = false;
                },

                addBebida(opc, event = null) {
                    let nomFull = this.bebidaItem.nombre + ' ' + opc.tamano;
                    let idx = this.cart.findIndex(i => i.db_id === opc.id && i.col === 'id_refresco' && !i.is_old);
                    if(idx > -1) { this.cart[idx].qty++; } 
                    else { this.cart.push({ db_id: opc.id, col: 'id_refresco', tipo: 'directo', nombre_base: nomFull, variante: '', precioBase: parseFloat(opc.precio), qty: 1, es_pizza: false, is_magno: false, uid: this.generateUID() }); }
                    this.actualizarCarrito();
                    this.animateToCart(event, nomFull);
                    this.modalBebida = false;
                },

                abrirMagnoGeneral() {
                    let precioMagno = dbMagnoPrice && dbMagnoPrice > 150 ? parseFloat(dbMagnoPrice) : 260.00; 
                    this.magnoItem = { id: null, col: 'id_pizza', nombre: 'Magno', precio: precioMagno };
                    this.magnoSel = [];
                    this.showIngs = false; 
                    this.tempIngs = [];
                    this.modalMagno = true;
                },
                addMagnoEsp(esp) { if(this.magnoSel.length < 2) this.magnoSel.push(esp); },
                removeMagnoEsp(index) { this.magnoSel.splice(index, 1); },
                formatearMagnoPreview() {
                    if(this.magnoSel.length === 0) return 'Sin especialidades';
                    let counts = {};
                    this.magnoSel.forEach(x => counts[x] = (counts[x] || 0) + 1);
                    let parts = [];
                    for(let k in counts) { parts.push(counts[k] + '/2 ' + k); }
                    return parts.join(' / ');
                },
                addMagno(event = null) {
                    let pb = parseFloat(this.magnoItem.precio);
                    let varianteFinal = this.formatearMagnoPreview();
                    let idx = this.cart.findIndex(i => i.is_magno && i.variante === varianteFinal && !i.orilla_queso && !i.is_old);
                    if(idx > -1) { this.cart[idx].qty++; } 
                    else { this.cart.push({ db_id: null, col: 'id_magno', tipo: 'directo', nombre_base: 'Magno', variante: varianteFinal, medios: this.magnoSel, precioBase: pb, qty: 1, es_pizza: false, is_magno: true, orilla_queso: false, precio_orilla: dbPreciosOrilla.familiar, uid: this.generateUID() }); }
                    this.actualizarCarrito();
                    this.animateToCart(event, 'Magno');
                    this.modalMagno = false;
                },

                abrirRectangularGeneral() {
                    let baseItem = dbDirectos.find(d => d.cat === 11);
                    if(!baseItem) return alert('No hay pizzas rectangulares configuradas en la base de datos.');
                    this.rectItem = { id: baseItem.id, col: baseItem.col, nombre: 'Pizza Rectangular', precio: baseItem.precio };
                    this.rectSel = [];
                    this.showIngs = false; 
                    this.tempIngs = [];
                    this.modalRectangular = true;
                },
                addRectEsp(esp) { if(this.rectSel.length < 4) this.rectSel.push(esp); },
                removeRectEsp(index) { this.rectSel.splice(index, 1); },
                formatearCuartosPreview() {
                    if(this.rectSel.length === 0) return 'Sin especialidades';
                    let counts = {};
                    this.rectSel.forEach(x => counts[x] = (counts[x] || 0) + 1);
                    let parts = [];
                    for(let k in counts) { parts.push(counts[k] + '/4 ' + k); }
                    return parts.join(', ');
                },
                addRectangular(event = null) {
                    let pb = parseFloat(this.rectItem.precio);
                    let varianteFinal = this.formatearCuartosPreview();
                    let idx = this.cart.findIndex(i => i.db_id === this.rectItem.id && i.variante === varianteFinal && !i.is_old);
                    if(idx > -1) { this.cart[idx].qty++; } 
                    else { this.cart.push({ db_id: this.rectItem.id, col: this.rectItem.col, tipo: 'directo', nombre_base: this.rectItem.nombre, variante: varianteFinal, cuartos: this.rectSel, precioBase: pb, qty: 1, es_pizza: false, is_magno: false, uid: this.generateUID(), orilla_queso: false, precio_orilla: dbPreciosOrilla.familiar }); }
                    this.actualizarCarrito();
                    this.animateToCart(event, this.rectItem.nombre);
                    this.modalRectangular = false;
                },

                addBarra(event = null) {
                    let pb = parseFloat(this.barraItem.precio);
                    let varianteFinal = this.formatearMediosPreview();
                    let idx = this.cart.findIndex(i => i.db_id === this.barraItem.id && i.variante === varianteFinal && !i.is_old);
                    if(idx > -1) { this.cart[idx].qty++; } 
                    else { this.cart.push({ db_id: this.barraItem.id, col: this.barraItem.col, tipo: 'directo', nombre_base: this.barraItem.nombre, variante: varianteFinal, medios: this.barraSel, precioBase: pb, qty: 1, es_pizza: false, is_magno: false, uid: this.generateUID(), orilla_queso: false, precio_orilla: dbPreciosOrilla.familiar }); }
                    this.actualizarCarrito();
                    this.animateToCart(event, this.barraItem.nombre);
                    this.modalBarra = false;
                },

                abrirBarraGeneral() {
                    let baseItem = dbDirectos.find(d => d.cat === 10);
                    if(!baseItem) return alert('No hay pizzas de barra configuradas en la base de datos.');
                    this.barraItem = { id: baseItem.id, col: baseItem.col, nombre: 'Pizza de Barra', precio: baseItem.precio };
                    this.barraSel = [];
                    this.showIngs = false; 
                    this.tempIngs = [];
                    this.modalBarra = true;
                },
                addBarraEsp(esp) { if(this.barraSel.length < 2) this.barraSel.push(esp); },
                removeBarraEsp(index) { this.barraSel.splice(index, 1); },
                formatearMediosPreview() {
                    if(this.barraSel.length === 0) return 'Sin especialidades';
                    let counts = {};
                    this.barraSel.forEach(x => counts[x] = (counts[x] || 0) + 1);
                    let parts = [];
                    for(let k in counts) { parts.push(counts[k] + '/2 ' + k); }
                    return parts.join(', ');
                },

                addDirecto(p, event = null) {
                    if(p.cat === 11) return this.abrirRectangularGeneral();
                    if(p.cat === 10) return this.abrirBarraGeneral();

                    const tieneRefresco = [5, 6, 7].includes(p.cat);

                    if (tieneRefresco) {
                        // Cada unidad va en su propia fila para que el checkbox de 600ml sea independiente
                        this.cart.push({ db_id: p.id, col: p.col, tipo: 'directo', nombre_base: p.nombre, variante: '', precioBase: parseFloat(p.precio), qty: 1, es_pizza: false, is_magno: false, uid: this.generateUID(), visual_tone: 'snack', refresco_600: false });
                    } else {
                        let idx = this.cart.findIndex(i => i.db_id === p.id && i.col === p.col && !i.es_pizza && !i.is_old);
                        if(idx > -1) { this.cart[idx].qty++; }
                        else { this.cart.push({ db_id: p.id, col: p.col, tipo: 'directo', nombre_base: p.nombre, variante: '', precioBase: parseFloat(p.precio), qty: 1, es_pizza: false, is_magno: false, uid: this.generateUID(), visual_tone: 'snack' }); }
                    }
                    this.actualizarCarrito();
                    this.animateToCart(event, p.nombre);
                },

                abrirPaquete(id) {
                    this.paqObj = dbPaquetes.find(p => p.id_paquete === id);
                    this.paqTab = 'esp'; // Seleccionamos la pestaña de "Enteras" por defecto
                    this.showIngs = false; 
                    this.tempIngs = [];
                    
                    if(id === 1) { 
                        this.paq1Pizzas = []; 
                        this.paq1MitadesMode = false; 
                        this.paq1Halves = []; 
                        this.modalPaq1 = true; 
                    }
                    if(id === 2) { 
                        this.paq2Tipo = 'hamb'; 
                        this.paq2Extra = ''; 
                        this.paq2Pizza = ''; 
                        this.paq2MitadesMode = false; 
                        this.paq2MitadesArr = []; 
                        this.modalPaq2 = true; 
                    }
                    if(id === 3) { 
                        this.paq3Pizzas = []; 
                        this.paqTempMitades = []; 
                        this.modalPaq3 = true; 
                    }
                },

                addPaq(id, pizzas_arr, extra_str, event = null) {
                    let pb = parseFloat(this.paqObj.precio);
                    let maxPizzas = id === 1 ? 2 : (id === 2 ? 1 : 3);
                    this.cart.push({ db_id: id, col: 'id_paquete', tipo: 'paq', nombre_base: 'Paquete '+id, pizzas_paq: pizzas_arr, extra_paq: extra_str, precioBase: pb, qty: 1, es_pizza: false, is_magno: false, uid: this.generateUID(), orillas_qty: 0, max_orillas: maxPizzas, precio_orilla: dbPreciosOrilla.grande }); 
                    this.actualizarCarrito();
                    this.animateToCart(event, 'Paquete ' + id);
                },

                addPaq1Esp(esp) {
                    if(this.paq1MitadesMode) { if(this.paq1Halves.length < 4) this.paq1Halves.push(esp); } 
                    else { if(this.paq1Pizzas.length < 2) this.paq1Pizzas.push(esp); }
                },
                removePaq1Esp(index) {
                    if(this.paq1MitadesMode) this.paq1Halves.splice(index, 1);
                    else this.paq1Pizzas.splice(index, 1);
                },
                addPaq1(event = null) {
                    let pizzasFinales = [];
                    if(this.paq1MitadesMode) {
                        if(this.paq1Halves.length < 4) return alert("Por favor selecciona las 4 mitades.");
                        pizzasFinales = [{nombre: this.paq1Halves[0] + ' / ' + this.paq1Halves[1], orilla: false}, {nombre: this.paq1Halves[2] + ' / ' + this.paq1Halves[3], orilla: false}];
                    } else {
                        if(this.paq1Pizzas.length < 2) return alert("Por favor selecciona las 2 pizzas completas.");
                        pizzasFinales = this.paq1Pizzas.map(p => ({nombre: p, orilla: false}));
                    }
                    this.addPaq(1, pizzasFinales, '', event);
                    this.paq1Pizzas = []; this.paq1Halves = [];
                    this.modalPaq1 = false; 
                },

                addPaq2Esp(esp) {
                    if (this.paq2MitadesMode) { if (this.paq2MitadesArr.length < 2) this.paq2MitadesArr.push(esp); } 
                    else { this.paq2Pizza = esp; }
                },
                removePaq2Mitad(index) { this.paq2MitadesArr.splice(index, 1); },
                addPaq2(event = null) {
                    let nombrePizza = this.paq2MitadesMode ? (this.paq2MitadesArr[0] + ' / ' + this.paq2MitadesArr[1]) : this.paq2Pizza;
                    let pizzas = [{nombre: nombrePizza, orilla: false}];
                    this.addPaq(2, pizzas, this.paq2Extra, event);
                    this.modalPaq2 = false; 
                },

                addPaq3Esp(esp) { 
                    if(this.paq3Pizzas.length < 3) this.paq3Pizzas.push(esp);
                },
                
                removePaq3Esp(index) { 
                    this.paq3Pizzas.splice(index, 1); 
                },
                
                addPaq3(event = null) {
                    if (this.paq3Pizzas.length < 3) return alert("Por favor agrega las 3 pizzas al paquete.");
                    
                    let pizzasFinales = this.paq3Pizzas.map(p => ({nombre: p, orilla: false}));
                    
                    this.addPaq(3, pizzasFinales, '', event);
                    this.paq3Pizzas = []; 
                    this.paqTempMitades = [];
                    this.modalPaq3 = false; 
                },

                recalcPaqOrillas(item) {
                    item.orillas_qty = item.pizzas_paq.filter(p => p.orilla).length;
                    if(item.orillas_qty > 0) this.fixPrecioOrilla(item);
                    if(item.is_old) {
                        item.is_old = false;
                    }
                    this.actualizarCarrito();
                },

                toggleMitad(nom) { 
                    let idx = this.mitSel.indexOf(nom); 
                    if(idx > -1) this.mitSel.splice(idx, 1); 
                    else if(this.mitSel.length < 2) this.mitSel.push(nom); 
                },
                addMitadEsp(esp) { 
                    if(this.mitSel.length < 2) this.mitSel.push(esp); 
                },
                addMitad(event = null) {
                    let cTam = this.cleanSize(this.mitTam.tamano);
                    let nomFull = 'Mitad y Mitad ' + cTam;
                    this.addPizzaToMainCart({ db_id: null, col: 'id_pizza', tipo: 'piz_mitad', nombre_base: nomFull, variante: this.mitSel[0] + ' / ' + this.mitSel[1], precioBase: parseFloat(this.mitTam.precio), es_pizza: true, is_magno: false, orilla_queso: false, precio_orilla: this.getPrecioOrilla(cTam), mitad1: this.mitSel[0], mitad2: this.mitSel[1], tamano: this.mitTam.tamano }, event, nomFull);
                    this.modalMitades = false; this.mitTam = null; this.mitSel = [];
                },
                
                getIngredientesFiltrados() {
                    if(!this.searchIng || this.searchIng.trim() === '') return dbIngredientes;
                    let s = this.searchIng.toLowerCase().trim();
                    return dbIngredientes.filter(i => (i.ingrediente || '').toLowerCase().includes(s));
                },

                abrirModalIngredientes() {
                    this.ingTam = null;
                    this.ingSel = [];
                    this.ingMitad1 = [];
                    this.ingMitad2 = [];
                    this.ingModo = 'completa';
                    this.searchIng = '';
                    this.modalIngredientes = true;
                },

                ingresoValido() {
                    if (!this.ingTam) return false;
                    if (this.ingModo === 'completa' && this.ingSel.length === 0) return false;
                    if (this.ingModo !== 'completa' && this.ingMitad1.length === 0 && this.ingMitad2.length === 0) return false;
                    return true;
                },

                addIngrediente(event = null) {
                    if(!this.ingresoValido()) return;

                    let strVariante = '';
                    let extrasArray = [];

                    if (this.ingModo === 'completa') {
                        strVariante = this.ingSel.join(', ');
                        extrasArray = this.ingSel;
                    } else {
                        let m1 = this.ingMitad1.length > 0 ? this.ingMitad1.join(', ') : 'QUESO';
                        let m2 = this.ingMitad2.length > 0 ? this.ingMitad2.join(', ') : 'QUESO';
                        
                        strVariante = m1 + ' / ' + m2;
                        extrasArray = [strVariante];
                    }

                    this.cart.push({
                        tipo: 'piz_ing', 
                        es_pizza: true,
                        nombre_base: this.ingTam.tamano,
                        variante: strVariante,
                        precioBase: parseFloat(this.ingTam.precio), 
                        qty: 1, 
                        uid: this.generateUID(),
                        orilla_queso: false, 
                        precio_orilla: this.getPrecioOrilla(this.ingTam.tamano),
                        ingredientes_extra: extrasArray
                    });
                    
                    this.actualizarCarrito();
                    this.animateToCart(event, 'Personalizada');
                    this.modalIngredientes = false;
                },
                precioPizzaIngredientes() { return !this.ingTam ? 0 : parseFloat(this.ingTam.precio); }, 
                addIng() {
                    let cTam = this.cleanSize(this.ingTam.tamano);
                    let nomFull = 'Personalizada ' + cTam;
                    let varFinal = '';
                    let arrExtra = [];

                    if(this.ingModo === 'completa') {
                        varFinal = 'Ings: ' + this.ingSel.join(', ');
                        arrExtra = this.ingSel;
                    } else {
                        let m1 = this.ingMitad1.length > 0 ? this.ingMitad1.join(', ') : 'QUESO';
                        let m2 = this.ingMitad2.length > 0 ? this.ingMitad2.join(', ') : 'QUESO';
                        varFinal = m1 + ' / ' + m2;
                        arrExtra = [varFinal];
                    }

                    this.addPizzaToMainCart({ 
                        db_id: this.ingTam.id_tamañop, 
                        col: 'id_pizza', 
                        tipo: 'piz_ing', 
                        nombre_base: nomFull, 
                        variante: varFinal, 
                        precioBase: this.precioPizzaIngredientes(), 
                        es_pizza: true, 
                        is_magno: false, 
                        orilla_queso: false, 
                        precio_orilla: this.getPrecioOrilla(cTam), 
                        ingredientes_extra: arrExtra 
                    });
                    
                    this.modalIngredientes = false; 
                    this.ingTam = null; 
                    this.ingSel = [];
                    this.ingMitad1 = [];
                    this.ingMitad2 = [];
                },

                recalc() { this.actualizarCarrito(); },
                toggleOrilla(uid, checked) {
                    let idx = this.cart.findIndex(c => c.uid === uid);
                    if(idx > -1) {
                        this.cart[idx].orilla_queso = checked;
                        this.cart[idx].orillas_qty = checked ? this.cart[idx].qty : 0; 
                        
                        if(checked) this.fixPrecioOrilla(this.cart[idx]); 

                        if(this.cart[idx].is_old) {
                            this.cart[idx].is_old = false;
                        }
                    }
                    this.actualizarCarrito();
                },
                
                eliminarItemByUid(uid) {
                    let idx = this.cart.findIndex(c => c.uid === uid);
                    if(idx > -1) {
                        if (this.cart[idx].es_pizza && !this.cart[idx].is_magno && this.cart[idx].qty > 1) {
                            this.cart[idx].qty--;
                        } else {
                            this.cart.splice(idx, 1);
                        }
                    }
                    this.actualizarCarrito();
                },

                eliminarGrupo(group) {
                    group.items.forEach(p => {
                        let idx = this.cart.findIndex(c => c.uid === p.item.uid);
                        if (idx > -1) {
                            if (this.cart[idx].qty > 1) {
                                this.cart[idx].qty--;
                            } else {
                                this.cart.splice(idx, 1);
                            }
                        }
                    });
                    this.actualizarCarrito();
                },

                updateNormalQty(item, mod) {
                    // Si el usuario quiere sumar (+) un artículo que ya fue enviado a cocina (old)
                    if(item.is_old && mod > 0) {
                        let clone = JSON.parse(JSON.stringify(item));
                        clone.qty = 1;
                        clone.is_old = false;
                        clone.uid = this.generateUID();
                        if ('refresco_600' in clone) clone.refresco_600 = false; // sin herencia de 600ml

                        // Productos con refresco siempre van en fila propia; los demás se agrupan
                        let idxNuevo = this.cart.findIndex(c => c.db_id === clone.db_id && c.col === clone.col && c.variante === clone.variante && !c.is_old);
                        if (idxNuevo > -1 && clone.tipo === 'directo' && !('refresco_600' in clone)) {
                            this.cart[idxNuevo].qty += 1;
                        } else {
                            this.cart.push(clone);
                        }
                        this.actualizarCarrito();
                        return;
                    }

                    // Sumar (+) en carrito: si el item tiene refresco, crea fila nueva limpia
                    if (mod > 0 && 'refresco_600' in item) {
                        let clone = JSON.parse(JSON.stringify(item));
                        clone.qty = 1;
                        clone.refresco_600 = false;
                        clone.uid = this.generateUID();
                        this.cart.push(clone);
                        this.actualizarCarrito();
                        return;
                    }

                    // Comportamiento normal (restar, o sumar para productos sin refresco)
                    let idx = this.cart.findIndex(c => c.uid === item.uid);
                    if(idx > -1) {
                        this.cart[idx].qty += mod;
                        if(this.cart[idx].qty < 1) this.cart[idx].qty = 1;
                    }
                    this.actualizarCarrito();
                },

                abrirModalComentarios() { this.comentariosGeneralesTemp = this.comentariosGenerales; this.modalComentarios = true; },
                guardarComentarios() { this.comentariosGenerales = this.comentariosGeneralesTemp; this.modalComentarios = false; },
                
                getTotal() { return this.cartGroups.reduce((s, g) => s + g.subtotal, 0); },
                getGranTotal() {
                    let t = this.getTotal();
                    let descontado = t - (t * (this.cortesia / 100));
                    return this.cortesia > 0 ? Math.ceil(descontado) : descontado;
                },
                
                nomServicio() { 
                    if(this.servicio === 1) return 'Comer Aqui';
                    if(this.servicio === 2) return 'Para Llevar';
                    if(this.servicio === 3) return 'A Domicilio';
                    if(this.servicio === 4) return 'Pedido Especial'; 
                    return 'Seleccionar'; 
                },

                // --- MODIFICADO: AHORA RECIBE EL PARÁMETRO soloCliente ---
                abrirModalCliente(soloCliente = false, preservarDatos = false) {
                    this.soloClienteMode = soloCliente;
                    
                    // Si ya hay datos en progreso (cliente form o cliente seleccionado),
                    // no reseteamos — el usuario vuelve desde el modal de pago
                    if (!preservarDatos) {
                        this.clienteSeleccionado = null;
                        this.searchClienteText = '';
                        this.direccionesCliente = [];
                        this.dirSeleccionada = null;
                        this.clienteFormVisible = false;
                        this.dirFormVisible = false;
                        this.nuevoClienteData = { nombre: '', apellido: '', telefono: '' }; 
                        this.nuevaDirData = { calle: '', manzana: '', lote: '', colonia: '', referencia: '' };
                    }
                    this.modalCliente = true;
                },

                toggleFormNuevoCliente() {
                    this.clienteFormVisible = !this.clienteFormVisible;
                    if(this.clienteFormVisible) {
                        this.clienteSeleccionado = null;
                        this.searchClienteText = '';
                        this.direccionesCliente = [];
                        this.dirSeleccionada = null;
                    }
                },
                seleccionarCliente(cl) {
                    this.clienteSeleccionado = cl;
                    this.searchClienteText = this.getClienteNombre(cl);
                    this.showClientesList = false;
                    this.clienteFormVisible = false;
                    this.dirFormVisible = false;
                    
                    let idClieBuscar = cl.id_clie ?? cl.id_cliente ?? cl.id ?? null;
                    this.direccionesCliente = idClieBuscar !== null
                        ? this.listaDirecciones.filter(d => d.id_clie == idClieBuscar)
                        : [];
                    
                    if(this.direccionesCliente.length > 0) {
                        this.dirSeleccionada = this.direccionesCliente[0].id_direccion || this.direccionesCliente[0].id_dir;
                    } else {
                        this.dirSeleccionada = null;
                    }
                },
                
                // --- NUEVO: VALIDA SOLO CLIENTE ---
                esClienteValido() {
                    if (this.clienteFormVisible) {
                        return this.nuevoClienteData.nombre.trim() !== '' && 
                               this.nuevoClienteData.apellido.trim() !== '' && 
                               this.nuevoClienteData.telefono.trim() !== '';
                    }
                    return this.clienteSeleccionado !== null;
                },
                confirmarSoloCliente() {
                    if (this.esClienteValido()) {
                        this.modalCliente = false;
                        if (this.servicio === 4) this.modalEspecial = true;
                    }
                },

                esDomicilioValido() {
                    if (this.clienteFormVisible) {
                        // AQUÍ TAMBIÉN BLOQUEAMOS SI FALTA EL APELLIDO O TELÉFONO
                        if(!this.nuevoClienteData.nombre || !this.nuevoClienteData.apellido || !this.nuevoClienteData.telefono) return false;
                        
                        if(!this.dirFormVisible && this.direccionesCliente.length === 0) {
                            this.dirFormVisible = true;
                        }
                    } else {
                        if(!this.clienteSeleccionado) return false;
                    }
                    if(this.dirFormVisible) {
                        if(!this.nuevaDirData.calle) return false;
                    } else {
                        if(!this.dirSeleccionada) return false;
                    }
                    return true;
                },
                async confirmarDomicilio() {
                    if (!this.esDomicilioValido()) return;

                    // Si el cliente ya fue guardado en la DB (tiene id_clie real), saltamos el guardado
                    if (this.clienteFormVisible && !this.nuevoClienteData.id_clie) {
                        // Guardar cliente (y dirección si aplica) en la DB antes de avanzar
                        this.guardandoCliente = true;
                        try {
                            const payload = {
                                nombre:   this.nuevoClienteData.nombre,
                                apellido: this.nuevoClienteData.apellido,
                                telefono: this.nuevoClienteData.telefono,
                            };
                            // Si también tiene dirección nueva, la mandamos en la misma petición
                            if (this.dirFormVisible && this.nuevaDirData.calle) {
                                payload.calle      = this.nuevaDirData.calle;
                                payload.manzana    = this.nuevaDirData.manzana || '';
                                payload.lote       = this.nuevaDirData.lote || '';
                                payload.colonia    = this.nuevaDirData.colonia || '';
                                payload.referencia = this.nuevaDirData.referencia || '';
                            }

                            const res = await fetch('{{ route("pos.cliente.rapido") }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json',
                                },
                                body: JSON.stringify(payload),
                            }).then(r => r.json());

                            if (!res.success) throw new Error(res.error || 'Error al guardar cliente');

                            // Guardar el id_clie real para que procesarOrdenFinal lo use como cliente existente
                            this.nuevoClienteData.id_clie = res.cliente.id_clie;

                            // Registrar el cliente en dbClientes para que aparezca en búsquedas futuras
                            if (!this.listaClientes.find(c => c.id_clie == res.cliente.id_clie)) {
                                this.listaClientes.push(res.cliente);
                            }

                            // Si se guardó la dirección, actualizar el estado
                            if (res.direccion) {
                                this.nuevaDirData.id_dir = res.direccion.id_dir;
                                if (!this.listaDirecciones.find(d => d.id_dir == res.direccion.id_dir)) {
                                    this.listaDirecciones.push(res.direccion);
                                }
                            }

                        } catch (e) {
                            this.guardandoCliente = false;
                            alert('No se pudo guardar el cliente: ' + e.message);
                            return;
                        }
                        this.guardandoCliente = false;

                    } else if (this.clienteSeleccionado && this.dirFormVisible && this.nuevaDirData.calle && !this.nuevaDirData.id_dir) {
                        // Cliente ya existe pero la dirección es nueva — guardarla sola
                        this.guardandoCliente = true;
                        const idClie = this.clienteSeleccionado.id_clie ?? this.clienteSeleccionado.id_cliente;
                        try {
                            const res = await fetch(`{{ url('/venta/pos/direccion-rapida') }}/${idClie}`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json',
                                },
                                body: JSON.stringify(this.nuevaDirData),
                            }).then(r => r.json());

                            if (!res.success) throw new Error(res.error || 'Error al guardar dirección');

                            this.nuevaDirData.id_dir = res.direccion.id_dir;
                            if (!this.listaDirecciones.find(d => d.id_dir == res.direccion.id_dir)) {
                                this.listaDirecciones.push(res.direccion);
                            }

                        } catch (e) {
                            this.guardandoCliente = false;
                            alert('No se pudo guardar la dirección: ' + e.message);
                            return;
                        }
                        this.guardandoCliente = false;
                    }

                    // Avanzar al siguiente paso
                    this.modalCliente = false;
                    if (this.servicio === 4) {
                        this.modalEspecial = true;
                    } else {
                        this.abrirModalPago();
                    }
                },

                abrirModalPago() {
                    this.cortesia = 0; 
                    this.pagos = {
                        efectivo: { activo: false, monto: null, entregado: null },
                        tarjeta: { activo: false, monto: null },
                        transferencia: { activo: false, monto: null, referencia: '' }
                    };
                    this.modalPago = true;
                },
                autoFillPago(tipo) {
                    if(this.pagos[tipo].activo) {
                        let falta = this.faltaPagar();
                        if(falta > 0) {
                            this.pagos[tipo].monto = falta;
                        }
                    } else {
                        this.pagos[tipo].monto = null;
                    }
                },
                autoFillAfterCortesia() {
                    if(this.cortesia === 100) {
                        this.pagos.efectivo.activo = false; this.pagos.efectivo.monto = null; this.pagos.efectivo.entregado = null;
                        this.pagos.tarjeta.activo = false; this.pagos.tarjeta.monto = null;
                        this.pagos.transferencia.activo = false; this.pagos.transferencia.monto = null;
                    } else {
                        ['efectivo', 'tarjeta', 'transferencia'].forEach(t => {
                            if(this.pagos[t].activo) {
                                this.pagos[t].monto = null; 
                                this.autoFillPago(t);
                            }
                        });
                    }
                },
                getTotalPagarInputs() {
                    let pE = this.pagos.efectivo.activo ? parseFloat(this.pagos.efectivo.monto || 0) : 0;
                    let pT = this.pagos.tarjeta.activo ? parseFloat(this.pagos.tarjeta.monto || 0) : 0;
                    let pTr = this.pagos.transferencia.activo ? parseFloat(this.pagos.transferencia.monto || 0) : 0;
                    return pE + pT + pTr;
                },
                
                faltaPagar() {
                    let diff = this.getGranTotal() - this.total_pagado_previamente - this.getTotalPagarInputs();
                    return parseFloat(diff.toFixed(2));
                },
                
                pagosValidos() {
                    if(this.faltaPagar() !== 0) return false;
                    if(this.getGranTotal() === 0) return true; // 100% Cortesía
                    
                    if(this.getTotalPagarInputs() === 0 && this.faltaPagar() === 0) return true;

                    if(!this.pagos.efectivo.activo && !this.pagos.tarjeta.activo && !this.pagos.transferencia.activo) return false;
                    if(this.pagos.transferencia.activo && (!this.pagos.transferencia.referencia || this.pagos.transferencia.referencia.trim() === '')) return false;
                    return true;
                },

                procesarOrden() {
                    if(this.servicio === 1) {
                        if(!this.mesa || !this.nombreClienteMesa.trim()) return alert("El número de mesa y el nombre del cliente son obligatorios.");
                        this.procesarOrdenFinal(true); 
                    } else if(this.servicio === 2) {
                        if(!this.nombreClienteMesa.trim()) return alert("El nombre del cliente es obligatorio para llevar.");
                        this.abrirModalPago(); 
                    } else if(this.servicio === 3) {
                        if (this.id_venta_edit && this.domicilioPrevio) {
                            this.abrirModalPago(); 
                        } else {
                            // Preservar datos si ya hay un formulario en progreso
                            const hayDatosEnProgreso = this.clienteFormVisible || this.clienteSeleccionado;
                            this.abrirModalCliente(false, hayDatosEnProgreso);
                        }
                    } else if(this.servicio === 4) {
                        this.abrirModalEspecial();
                    }
                },

                confirmarAdminPass() {
                    if (!this.adminPasswordInput) {
                        this.adminPassError = 'Ingresa la contraseña.';
                        return;
                    }
                    this.adminPassError = '';
                    this.modalAdminPass = false;
                    this.procesarOrdenFinal(this._pendingEsAbierta);
                },

                async abrirSelectorMesa() {
                    this.cargandoMesas = true;
                    this.modalSelectorMesa = true;
                    try {
                        const r = await fetch('/mesas/estado');
                        this.estadoMesas = await r.json();
                    } catch(e) { this.estadoMesas = {}; }
                    this.cargandoMesas = false;
                },

                seleccionarMesa(num) {
                    if (this.estadoMesas[num]) return; // ocupada, no seleccionar
                    this.mesa = num;
                    this.modalSelectorMesa = false;
                },

                pedirCortesia(valor) {
                    this._pendingCortesia = valor;
                    // Si ya es admin, no hace falta pedir contraseña — el backend lo autoriza automáticamente
                    if (this.esAdmin) {
                        this.adminPasswordInput = '';
                        this.cortesia = valor;
                        this._pendingCortesia = null;
                        this.$nextTick(() => {
                            this.modalPago = true;
                            this.autoFillAfterCortesia();
                        });
                        return;
                    }
                    this.cortesiaPassInput = '';
                    this.cortesiaPassError = '';
                    this.modalCortesia = true;
                },

                async confirmarCortesia() {
                    if (!this.cortesiaPassInput.trim()) {
                        this.cortesiaPassError = 'Ingresa la contraseña de administrador.';
                        return;
                    }

                    // Verificar contraseña con el backend ANTES de aplicar el descuento
                    try {
                        const res = await fetch("{{ route('ventas.verificar_admin') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({ admin_password: this.cortesiaPassInput })
                        });
                        const data = await res.json();

                        if (!data.ok) {
                            this.cortesiaPassError = data.message || 'Contraseña incorrecta.';
                            this.cortesiaPassInput = '';
                            return;
                        }
                    } catch (e) {
                        this.cortesiaPassError = 'Error al verificar. Intenta de nuevo.';
                        return;
                    }

                    // Contraseña válida: aplicar cortesía
                    this.adminPasswordInput = this.cortesiaPassInput;
                    this.cortesia = this._pendingCortesia;
                    this._pendingCortesia = null;
                    this.modalCortesia = false;
                    this.$nextTick(() => {
                        this.modalPago = true;
                        this.autoFillAfterCortesia();
                    });
                },

procesarOrdenFinal(esAbierta = false) {
    // Se eliminó el bloque if(this.id_venta_edit && !this.esAdmin...) que abría el modal

    if(!esAbierta && !this.pagosValidos()) return;
    this.isProcessing = true;

    let cartPayload = [];
    this.cartGroups.forEach(g => {
        if(g.type === 'pizza_pair') {
            g.items.forEach(p => { cartPayload.push({ ...p.item, precioFinal: p.item.precioFinal, qty: 1 }); });
        } else {
            cartPayload.push({ ...g.item, precioFinal: g.item.precioFinal });
        }
    });

    let pagosToSend = [];
    if(!esAbierta) {
        this.pagosPreviosRAW.forEach(p => {
            pagosToSend.push({ 
                id_metpago: p.id_metpago, 
                monto: p.monto, 
                referencia: p.referencia || '', 
                entregado: p.referencia || p.monto 
            });
        });

        if(this.pagos.efectivo.activo && this.pagos.efectivo.monto > 0) {
            pagosToSend.push({ id_metpago: 2, monto: this.pagos.efectivo.monto, entregado: this.pagos.efectivo.entregado || this.pagos.efectivo.monto });
        }
        if(this.pagos.tarjeta.activo && this.pagos.tarjeta.monto > 0) {
            pagosToSend.push({ id_metpago: 1, monto: this.pagos.tarjeta.monto }); 
        }
        if(this.pagos.transferencia.activo && this.pagos.transferencia.monto > 0) {
            pagosToSend.push({ id_metpago: 3, monto: this.pagos.transferencia.monto, referencia: this.pagos.transferencia.referencia });
        }
    }

    let baseComments = this.comentariosGenerales.replace(/ \| CORTESÍA \d+%/ig, '').replace(/CORTESÍA \d+%/ig, '').replace(/ \| CORTESIA \d+%/ig, '').replace(/CORTESIA \d+%/ig, '').replace(/ \| DESCUENTO \d+%/ig, '').replace(/DESCUENTO \d+%/ig, '').trim();
    if (baseComments.endsWith('|')) baseComments = baseComments.slice(0, -1).trim();
    
    let finalComments = baseComments + (this.cortesia > 0 ? (baseComments ? " | " : "") + "DESCUENTO " + this.cortesia + "%" : "");

    let reqBody = {
        _token: '{{ csrf_token() }}', 
        tipo_servicio: this.servicio, 
        mesa: this.mesa, 
        nombre_cliente: this.nombreClienteMesa,
        comentarios: finalComments, 
        total: this.getGranTotal(), 
        carrito: cartPayload,
        pagos: pagosToSend,
        id_venta_edit: this.id_venta_edit,
        cortesia: this.cortesia,
        admin_password: this.adminPasswordInput
    };

    if(this.servicio === 3) {
        if(this.clienteFormVisible) {
            // Si ya se guardó en la DB (tiene id_clie real), mandarlo como cliente existente
            if (this.nuevoClienteData.id_clie) {
                reqBody.id_clie = this.nuevoClienteData.id_clie;
            } else {
                reqBody.nuevo_cliente = this.nuevoClienteData;
            }
        } else {
            reqBody.id_clie = this.clienteSeleccionado ? (this.clienteSeleccionado.id_cliente || this.clienteSeleccionado.id_clie) : null;
        }

        if(this.dirFormVisible) {
            // Si la dirección ya fue guardada en la DB, mandar el id
            if (this.nuevaDirData.id_dir) {
                reqBody.id_dir = this.nuevaDirData.id_dir;
            } else {
                reqBody.nueva_direccion = this.nuevaDirData;
            }
        } else {
            reqBody.id_dir = this.dirSeleccionada;
        }
    }

    // Abrir la ventana ANTES del fetch (sincrónico dentro del click handler).
    // Chrome/PWA bloquea window.open() si se llama desde un callback async.
    const ticketWidth = 420, ticketHeight = 700;
    const ticketLeft = Math.round((window.screen.width / 2) - (ticketWidth / 2));
    const ticketTop  = Math.round((window.screen.height / 2) - (ticketHeight / 2));
    let ticketWindow = window.open('about:blank', 'TicketPizzetos', `width=${ticketWidth},height=${ticketHeight},left=${ticketLeft},top=${ticketTop},menubar=no,toolbar=no,location=no,status=no,scrollbars=yes`);

    fetch("{{ route('ventas.pos.store') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify(reqBody)
    }).then(async r => {
        if(!r.ok) { throw new Error("Error del servidor: " + r.status); }
        return r.json();
    }).then(res => {
        if(res.success) { 
            if (res.nuevo_cliente) {
                const existeClie = this.listaClientes.find(c => (c.id_clie || c.id_cliente) == res.nuevo_cliente.id_clie);
                if (!existeClie) {
                    this.listaClientes.push(res.nuevo_cliente);
                }
            }
            if (res.nueva_direccion) {
                const existeDir = this.listaDirecciones.find(d => (d.id_dir || d.id_direccion) == res.nueva_direccion.id_dir);
                if (!existeDir) {
                    this.listaDirecciones.push(res.nueva_direccion);
                }
            }
            this.cart = []; 
            this.actualizarCarrito(); 
            this.mesa = ''; 
            this.nombreClienteMesa = ''; 
            this.comentariosGenerales = '';
            this.comentariosGeneralesTemp = ''; 
            this.cortesia = 0;
            this.modalPago = false;
            
            this.clienteSeleccionado = null;
            this.searchClienteText = '';
            this.direccionesCliente = [];
            this.dirSeleccionada = null;
            this.clienteFormVisible = false;
            this.dirFormVisible = false;
            this.nuevoClienteData = { nombre: '', apellido: '', telefono: '' };
            this.nuevaDirData = { calle: '', manzana: '', lote: '', colonia: '', referencia: '' };

            let urlTicket = '/venta/pos/ticket/' + res.id_venta;
            if (this.id_venta_edit) { urlTicket += '?solo_nuevos=1'; }

            // Navegar la ventana ya abierta (se abrió antes del fetch para evitar el popup blocker)
            if (ticketWindow && !ticketWindow.closed) {
                ticketWindow.location.href = urlTicket;
            } else {
                // Fallback por si la ventana fue cerrada o bloqueada
                const w = 420, h = 700;
                window.open(urlTicket, 'TicketPizzetos', `width=${w},height=${h},left=${Math.round((screen.width-w)/2)},top=${Math.round((screen.height-h)/2)},menubar=no,toolbar=no,location=no,status=no,scrollbars=yes`);
            }
            
            if(this.id_venta_edit) {
                @php $fromParam = $from ?? ''; @endphp
                const redirectUrl = '{{ $fromParam }}' === 'mesas'
                    ? '{{ route("mesas.index") }}'
                    : '{{ route("ventas.resume") }}';
                setTimeout(() => { window.location.href = redirectUrl; }, 1500);
            } else {
                this.isProcessing = false;
            }
        } else {
            this.isProcessing = false;
            if (res.requiere_admin) {
                // Contraseña de admin inválida — volver a pedir
                this.adminPasswordInput = '';
                this.cortesiaPassInput = '';
                this.cortesiaPassError = 'Contraseña incorrecta. Intenta de nuevo.';
                this._pendingCortesia = this.cortesia;
                this.cortesia = 0;
                this.modalCortesia = true;
                this.modalPago = false;
            } else if (res.mesa_ocupada) {
                this.mesa = '';
                this.abrirSelectorMesa();
                if (ticketWindow && !ticketWindow.closed) ticketWindow.close();
            } else {
                alert("Error al guardar: " + res.message);
                if (ticketWindow && !ticketWindow.closed) ticketWindow.close();
            }
        }
    }).catch(e => {
        alert("Ocurrió un error. Intenta de nuevo.\n" + e.message);
        this.isProcessing = false;
        // Cerrar la ventana en blanco si el fetch falló
        if (ticketWindow && !ticketWindow.closed) ticketWindow.close();
    });
},

                espData: {
                    fecha: '',
                    hora: '',
                    nombre: '',
                    modo: 'recoger', 
                    anticipo_efectivo: null,
                    anticipo_tarjeta: null,
                    anticipo_transferencia: null,
                    referencia_transferencia: ''
                },

                getAnticipoTotal() {
                    let e = parseFloat(this.espData.anticipo_efectivo) || 0;
                    let t = parseFloat(this.espData.anticipo_tarjeta) || 0;
                    let tr = parseFloat(this.espData.anticipo_transferencia) || 0;
                    return e + t + tr;
                },

                modalEspecial: false,

                isEspValido() {
                    if (!this.espData.fecha || !this.espData.hora) return false;
                    
                    let hasClient = this.clienteSeleccionado || this.clienteFormVisible || this.espData.nombre.trim();
                    if (!hasClient) return false;

                    let requiresDbClient = this.espData.modo === 'domicilio';
                    if (requiresDbClient && !this.clienteSeleccionado && !this.clienteFormVisible) return false;
                    if (requiresDbClient && !this.dirSeleccionada && !this.dirFormVisible) return false;
                    
                    let totalAcumulado = this.getAnticipoTotal() + this.total_pagado_previamente;
                    if (totalAcumulado < 0 || totalAcumulado > this.getGranTotal()) return false;
                    
                    if ((parseFloat(this.espData.anticipo_transferencia) || 0) > 0 && !this.espData.referencia_transferencia.trim()) return false;

                    return true;
                },

                abrirModalEspecial() {
                    if(this.cart.length === 0) return alert('Agrega productos primero.');
                    this.espData.nombre = this.nombreClienteMesa;
                    this.modalEspecial = true;
                },

                getDireccionResumen() {
                    if (!this.dirSeleccionada) return '';
                    let dir = this.listaDirecciones.find(d => (d.id_direccion || d.id_dir) == this.dirSeleccionada);
                    return dir ? `${dir.calle || dir.Calle}, Col. ${dir.colonia || dir.Colonia}` : '';
                },

                async confirmarEspecial() {
                    if(!this.isEspValido()) return;
                    this.isProcessing = true;
                    
                    this.procesarPedidoEspecialFinal();
                },

                async procesarPedidoEspecialFinal() {
                    let cartPayload = [];
                    this.cartGroups.forEach(g => {
                        if(g.type === 'pizza_pair') {
                            g.items.forEach(p => { cartPayload.push({ ...p.item, precioFinal: p.item.precioFinal, qty: 1 }); });
                        } else {
                            cartPayload.push({ ...g.item, precioFinal: g.item.precioFinal });
                        }
                    });

                    let pagosAnticipo = [];
                    if ((parseFloat(this.espData.anticipo_efectivo) || 0) > 0) pagosAnticipo.push({ id_metpago: 2, monto: parseFloat(this.espData.anticipo_efectivo) });
                    if ((parseFloat(this.espData.anticipo_tarjeta) || 0) > 0) pagosAnticipo.push({ id_metpago: 1, monto: parseFloat(this.espData.anticipo_tarjeta) });
                    if ((parseFloat(this.espData.anticipo_transferencia) || 0) > 0) pagosAnticipo.push({ id_metpago: 3, monto: parseFloat(this.espData.anticipo_transferencia), referencia: this.espData.referencia_transferencia });

                    let finalName = this.espData.nombre;
                    if (this.clienteSeleccionado) finalName = this.getClienteNombre(this.clienteSeleccionado);
                    else if (this.clienteFormVisible) finalName = this.nuevoClienteData.nombre;

                    let reqBody = {
                        _token: '{{ csrf_token() }}',
                        id_venta_edit: this.id_venta_edit,
                        nombre_cliente: finalName,
                        comentarios: this.comentariosGenerales,
                        total: this.getGranTotal(),
                        anticipo: this.getAnticipoTotal(),
                        pagos_anticipo: pagosAnticipo,
                        fecha_entrega: this.espData.fecha + ' ' + this.espData.hora,
                        carrito: cartPayload
                    };

                    if (this.clienteFormVisible) reqBody.nuevo_cliente = this.nuevoClienteData;
                    else reqBody.id_clie = this.clienteSeleccionado ? (this.clienteSeleccionado.id_cliente || this.clienteSeleccionado.id_clie) : null;

                    if (this.espData.modo === 'domicilio') {
                        if (this.dirFormVisible) reqBody.nueva_direccion = this.nuevaDirData;
                        else reqBody.id_dir = this.dirSeleccionada;
                    }

                    try {
                        let response = await fetch("{{ route('especiales.store') }}", {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                            body: JSON.stringify(reqBody)
                        });
                        
                        let res = await response.json();
                        if(res.success) {
                            let urlTicket = '/venta/pos/ticket/' + res.id_venta + '?solo_nuevos=1';
                            const w = 420; const h = 700; const l = (window.screen.width/2)-(w/2); const t = (window.screen.height/2)-(h/2);
                            window.open(urlTicket, 'TicketEspecial', `width=${w},height=${h},left=${l},top=${t},menubar=no,toolbar=no,location=no,status=no,scrollbars=yes`);

                            alert("¡Pedido Especial # " + res.id_venta + (this.id_venta_edit ? " Actualizado!" : " Guardado!"));
                            if(this.id_venta_edit) {
                                window.location.href = "{{ route('especiales.index') }}";
                            } else {
                                window.location.reload(); 
                            }
                        } else {
                            alert("Error: " + res.message);
                        }
                    } catch (e) {
                        alert("Error de conexión");
                    } finally {
                        this.isProcessing = false;
                    }
                }

            }));
        });
    </script>
@endif

@endsection