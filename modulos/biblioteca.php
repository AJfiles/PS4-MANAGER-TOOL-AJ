<?php
/**
 * ====================================================================
 * GOLD HEN SUITE PRO 🚀 (PS5/PS4) - COMPONENTE CAPA BIBLIOTECA
 * Mantenido por AJ · Basado en proyecto original de SeBaS · RUTA: modulos/biblioteca.php
 * ====================================================================
 */
?>
<style>
    .pill-modern { border: 1px solid rgba(255, 255, 255, 0.05); background: rgba(255, 255, 255, 0.02); color: #9ca3af; transition: all 0.25s ease; }
    .pill-modern.active { border-color: #22d3ee; background: linear-gradient(135deg, rgba(34,211,238,0.1) 0%, rgba(147,51,234,0.1) 100%); color: #22d3ee; box-shadow: 0 0 15px rgba(34,211,238,0.15); }

    .grid-card-modern { position:relative; border: 1px solid rgba(255, 255, 255, 0.03); background: #0b0f19; transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1); aspect-ratio: .82; }
    .grid-card-modern.library-installed, .ps4-box-case.library-installed { border: 2px solid rgba(52, 211, 153, .85); box-shadow:0 0 12px rgba(52,211,153,.12); }
    .grid-card-modern.library-not-installed, .ps4-box-case.library-not-installed { border: 2px solid rgba(248, 113, 113, .95); box-shadow: 0 0 14px rgba(248, 113, 113, .14); }
    .grid-card-modern.library-unverified, .ps4-box-case.library-unverified { border: 2px solid rgba(251, 191, 36, .65); }
    .library-status-badge { position: absolute; top: 8px; right: 8px; z-index: 20; padding: 3px 6px; border: 1px solid rgba(248, 113, 113, .72); border-radius: 999px; background: rgba(69, 10, 10, .82); color: #fecaca; font-size: 8px; font-weight: 900; letter-spacing: .06em; text-transform: uppercase; white-space: nowrap; }
    .library-status-badge.library-status-unverified { border-color:rgba(251,191,36,.65);background:rgba(69,45,10,.84);color:#fde68a; }
    .library-group-separator { grid-column:1 / -1; display:flex; align-items:center; gap:.65rem; padding:.65rem .35rem .35rem; margin-top:.35rem; border-bottom:1px solid rgba(148,163,184,.2); color:#a5f3fc; font:900 9px/1.2 ui-monospace,monospace; letter-spacing:.14em; text-transform:uppercase; }
    .library-group-separator::after { content:""; height:1px; flex:1; background:linear-gradient(90deg,rgba(34,211,238,.24),transparent); }
    .library-group-not-installed { color:#fca5a5; border-color:rgba(248,113,113,.28); }
    .library-group-not-installed::after { background:linear-gradient(90deg,rgba(248,113,113,.26),transparent); }
    .library-group-unverified { color:#fcd34d; border-color:rgba(251,191,36,.25); }
    .library-group-unverified::after { background:linear-gradient(90deg,rgba(251,191,36,.24),transparent); }
    .library-carousel-group { display:block; margin:0 auto .4rem; color:#6ee7b7; font:900 8px/1.2 ui-monospace,monospace; letter-spacing:.18em; text-align:center; }
    .library-carousel-group.library-group-not-installed { color:#fca5a5; }
    .library-carousel-group.library-group-unverified { color:#fcd34d; }
    .grid-card-modern:active { transform: scale(0.96); border-color: #22d3ee/30; }

    /* 🪐 MOTOR 3D FLUIDO Y ADAPTABLE */
    .carousel-viewport-master {
        position: relative;
        width: 100%;
        max-width: 800px;
        flex: 1; 
        min-height: 240px; 
        display: flex;
        justify-content: center;
        align-items: center;
        perspective: 1200px;
        -webkit-perspective: 1200px;
        overflow: hidden;
        touch-action: none; 
    }

    .glow-background-master {
        position: absolute;
        width: 280px;
        height: 280px;
        background: radial-gradient(circle, rgba(0, 162, 255, 0.6) 0%, rgba(0, 114, 230, 0.2) 40%, rgba(0,0,0,0) 70%);
        border-radius: 50%;
        z-index: 1;
        pointer-events: none;
        mix-blend-mode: screen;
        filter: blur(10px);
        opacity: 0.85;
        transition: background 0.22s ease;
    }

    .carousel-track-master {
        position: relative;
        width: var(--library-card-width, 145px);
        height: var(--library-card-height, 200px);
        transform-style: preserve-3d;
        -webkit-transform-style: preserve-3d;
        z-index: 2;
        contain: layout style;
        will-change: transform;
    }

    .library-carousel-nav { position: absolute; top: 50%; z-index: 120; width: 40px; height: 40px; border-radius: 50%; transform: translateY(-50%); border: 1px solid rgba(255,255,255,.14); background: rgba(3,8,18,.72); color: #a5f3fc; display: flex; align-items: center; justify-content: center; transition: background .2s, transform .2s; }
    .library-carousel-nav:hover { background: rgba(6,182,212,.25); transform: translateY(-50%) scale(1.08); }

    .ps4-box-case {
        position: absolute;
        width: var(--library-card-width, 145px);
        height: var(--library-card-height, 200px);
        background-color: #12151e;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
        transition: transform 0.22s cubic-bezier(0.2, 0.8, 0.2, 1), opacity 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease, visibility 0s linear 0.18s;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        border: 1px solid rgba(255, 255, 255, 0.05);
        transform-style: preserve-3d;
        -webkit-transform-style: preserve-3d;
        will-change: transform, opacity;
        contain: layout paint style;
        backface-visibility:hidden;
        -webkit-backface-visibility:hidden;
    }
    .carousel-track-master .ps4-box-case {
        transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.28s ease, box-shadow 0.28s ease, border-color 0.28s ease;
    }
    .ps4-img-art { backface-visibility: hidden; -webkit-backface-visibility: hidden; }
    .ps4-img-art.library-image-failed { visibility: hidden; }
    @media (prefers-reduced-motion: reduce) { .ps4-box-case, .glow-background-master { transition:none !important; } }
    .ps4-box-case .library-status-badge { top: 30px; right: 6px; }
    .ps4-box-case.library-not-installed .library-status-badge { top:auto; right:7px; bottom:7px; }

    .ps4-box-case.active {
        border-width: 2px;
        border-style: solid;
        border-color: rgba(0, 210, 255, 0.5);
        box-shadow: 0 0 35px rgba(0, 162, 255, 0.8), 0 15px 40px rgba(0, 0, 0, 0.7);
    }
    .ps4-box-case.library-installed.active { border-color:rgba(52,211,153,.95); box-shadow:0 0 24px rgba(52,211,153,.28),0 15px 40px rgba(0,0,0,.7); }
    .ps4-box-case.library-not-installed.active { border-color:rgba(248,113,113,1); box-shadow:0 0 24px rgba(248,113,113,.3),0 15px 40px rgba(0,0,0,.7); }
    .ps4-box-case.library-unverified.active { border-color:rgba(251,191,36,.95); box-shadow:0 0 24px rgba(251,191,36,.24),0 15px 40px rgba(0,0,0,.7); }
    .ps4-box-case.carousel-near { visibility:visible; transition-delay:0s; will-change:transform,opacity; }
    .ps4-box-case.carousel-far { opacity:0 !important; pointer-events:none !important; }

    .ps4-top-ribbon {
        background: linear-gradient(180deg, #0056c6 0%, #003780 100%);
        height: 22px;
        display: flex;
        align-items: center;
        padding: 0 8px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        z-index: 10;
        position: relative;
    }
    .ps4-ribbon-text { font-size: 8px; font-weight: 800; font-family: 'Outfit'; text-transform: uppercase; margin-left: 4px; letter-spacing: 1px; color: white; }
    
    .ps4-img-art { flex: 1; width: 100%; min-height:0; object-fit: contain; object-position:center; padding: .2rem; background: radial-gradient(ellipse at 50% 38%,rgba(39,65,100,.35),rgba(9,14,24,.98) 78%); position: relative; }

    .sinc-overlay { background: rgba(3, 5, 11, 0.9); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px); }
    
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: rgba(255,255,255,0.02); border-radius: 4px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(34, 211, 238, 0.3); border-radius: 4px; }

    .library-neon-scrollbar { scrollbar-width: thin; scrollbar-color: rgba(34,211,238,.75) rgba(255,255,255,.035); }
    .library-neon-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
    .library-neon-scrollbar::-webkit-scrollbar-track { background: rgba(255,255,255,.035); border-radius: 8px; }
    .library-neon-scrollbar::-webkit-scrollbar-thumb {
        border: 1px solid rgba(255,255,255,.35); border-radius: 8px;
        background: linear-gradient(180deg,#22d3ee 0%,#3b82f6 42%,#c026d3 72%,#ef4444 100%);
        box-shadow: 0 0 7px rgba(34,211,238,.75),0 0 12px rgba(239,68,68,.38);
    }
    .library-action-row { min-height: 58px; }
    #sheet-content-card { max-height: min(92dvh, 900px); }
    #library-columns-menu { box-shadow: 0 14px 40px rgba(0,0,0,.7),0 0 18px rgba(34,211,238,.12); }

    body.layout-desktop #layer-biblioteca { padding: clamp(20px, 2.5vw, 38px); }
    body.layout-desktop #library-header, body.layout-desktop #library-content { width: min(100%, 1500px); margin-inline: auto; }
    body.layout-desktop #library-header { gap: 18px; }
    body.layout-desktop #library-header h2 { font-size: 2rem; }
    body.layout-desktop #library-header button { font-size: 11px; }
    body.layout-desktop #library-header #library-sync-status { font-size: 11px; }
    body.layout-desktop #library-header #engine-search { font-size: 15px; }
    body.layout-desktop #library-header #badge-total-txt,
    body.layout-desktop #library-header #label-filtro-actual,
    body.layout-desktop #library-header #label-orden-actual { font-size: 11px; }
    body.layout-desktop #library-content { margin-top: 14px; }
    body.layout-desktop #container-view-grid { padding: 4px 8px 112px; }
    body.layout-desktop #dom-grid-target { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
    body.layout-desktop .grid-card-modern { aspect-ratio: .82; border-radius: 20px; padding: 8px; }
    body.layout-desktop .grid-card-modern p { font-size: 12px; padding-top: 9px; }
    body.layout-desktop #container-view-3d { padding-top: 12px; }
    body.layout-desktop .carousel-viewport-master { width: min(100%, 1200px); min-height: clamp(330px, 43vh, 520px); margin-inline: auto; }
    body.layout-desktop #dom-3d-target,
    body.layout-desktop .ps4-box-case { --library-card-width: 220px; --library-card-height: 300px; }
    body.layout-desktop #text-title-3d { font-size: 24px; }
    body.layout-desktop #text-cusa-3d,
    body.layout-desktop #text-version-3d { font-size: 12px; }
    body.layout-desktop #container-view-3d > div:last-child { max-width: 760px; margin: 14px auto 24px; }
    body.layout-desktop #container-view-3d > div:last-child button { min-height: 78px; }
    body.layout-desktop #container-view-3d > div:last-child button span { font-size: 10px; }
    body.layout-desktop .library-carousel-nav { width: 48px; height: 48px; font-size: 15px; }
    @media (max-width: 1150px) {
        body.layout-desktop #dom-grid-target { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
        body.layout-desktop #library-header h2 { font-size: 1.6rem; }
    }
</style>

<div id="layer-biblioteca" class="app-layer flex flex-col p-4 h-screen w-full overflow-hidden bg-[#060913]">
    
    <div id="library-header" class="w-full flex flex-col gap-3 shrink-0 pt-1 z-30">
        <div class="flex flex-col gap-2 w-full">
                <div class="flex justify-between items-center w-full">
                <h2 class="text-2xl font-black tracking-tighter uppercase text-white">Biblioteca</h2>
                <button onclick="volverAlLauncher()" aria-label="Volver al menú" class="w-8 h-8 rounded-xl bg-white/[0.02] border border-white/5 flex items-center justify-center active:scale-95 transition-all">
                    <i class="fa-solid fa-house text-gray-400 text-xs"></i>
                </button>
            </div>
            <div class="flex items-center gap-2 w-full">
                <button id="btn-toggle-library-view" type="button" aria-label="Cambiar entre cuadrícula y carrusel" aria-pressed="false" onclick="conmutarModoVista()" class="h-9 px-3 rounded-xl bg-white/[0.02] border border-white/5 flex items-center justify-center gap-2 active:scale-95 transition-all text-[9px] font-black uppercase tracking-widest text-cyan-300">
                    <i class="fa-solid fa-cube text-cyan-400" id="icono-vista"></i> Cambiar vista
                </button>
                <div class="relative flex-1 min-w-0">
                    <button id="btn-library-columns" type="button" onclick="toggleMenuColumnasBiblioteca()" aria-expanded="false" aria-controls="library-columns-menu" class="h-9 w-full px-3 rounded-xl bg-cyan-500/10 border border-cyan-400/25 flex items-center justify-center gap-2 active:scale-95 transition-all text-[9px] font-black uppercase tracking-widest text-cyan-100">
                        <i class="fa-solid fa-table-cells-large text-cyan-300"></i><span id="library-columns-label">Vista · 2 columnas</span><i class="fa-solid fa-chevron-down text-[8px] opacity-70"></i>
                    </button>
                    <div id="library-columns-menu" class="hidden absolute right-0 top-11 z-[80] min-w-40 rounded-xl border border-cyan-400/20 bg-[#08111f] p-1.5">
                        <button type="button" data-library-columns="2" onclick="establecerColumnasBiblioteca(2)" class="w-full rounded-lg px-3 py-2 text-left text-[10px] font-bold text-gray-200 hover:bg-cyan-400/10">2 columnas</button>
                        <button type="button" data-library-columns="3" onclick="establecerColumnasBiblioteca(3)" class="w-full rounded-lg px-3 py-2 text-left text-[10px] font-bold text-gray-200 hover:bg-cyan-400/10">3 columnas</button>
                        <button type="button" data-library-columns="4" onclick="establecerColumnasBiblioteca(4)" class="w-full rounded-lg px-3 py-2 text-left text-[10px] font-bold text-gray-200 hover:bg-cyan-400/10">4 columnas</button>
                        <button type="button" data-library-columns="5" onclick="establecerColumnasBiblioteca(5)" class="w-full rounded-lg px-3 py-2 text-left text-[10px] font-bold text-gray-200 hover:bg-cyan-400/10">5 columnas</button>
                    </div>
                </div>
                <span class="text-[8px] text-gray-500 hidden sm:inline">Verde: instalado · rojo: no instalado</span>
            </div>
        </div>

        <div class="relative w-full h-10 bg-black/40 border border-white/5 rounded-xl overflow-hidden focus-within:border-cyan-500/40 shadow-inner flex items-center">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 text-gray-600 text-[11px]"></i>
            <input type="text" id="engine-search" oninput="ejecutarFiltroGlobal()" placeholder="Buscar por título o CUSA..." class="w-full h-full bg-transparent pl-9 pr-12 text-[12px] font-bold text-white outline-none">
            <button onclick="forzarSincronizacionManual()" class="absolute right-2 w-7 h-7 rounded-lg bg-cyan-500/10 border border-cyan-500/20 flex items-center justify-center text-cyan-400 active:scale-95 transition-all">
                <i class="fa-solid fa-rotate-right text-[10px]"></i>
            </button>
        </div>

        <div class="flex items-center justify-between w-full gap-2 mt-1">
            <button onclick="abrirModalFiltro()" class="flex-1 h-9 bg-white/[0.02] border border-white/5 rounded-xl flex items-center justify-between px-3 active:scale-95 transition-all">
                <div class="flex items-center gap-2 overflow-hidden">
                    <i class="fa-solid fa-layer-group text-cyan-400 text-[10px] shrink-0"></i>
                    <span id="label-filtro-actual" class="text-[9px] font-black uppercase tracking-widest text-white truncate">TODOS</span>
                </div>
                <i class="fa-solid fa-chevron-down text-gray-500 text-[9px] shrink-0 ml-1"></i>
            </button>
            
            <button onclick="abrirModalOrden()" class="flex-1 h-9 bg-white/[0.02] border border-white/5 rounded-xl flex items-center justify-between px-3 active:scale-95 transition-all">
                <div class="flex items-center gap-2 overflow-hidden">
                    <i id="icono-orden-actual" class="fa-solid fa-arrow-down-a-z text-emerald-400 text-[10px] shrink-0"></i>
                    <span id="label-orden-actual" class="text-[9px] font-black uppercase tracking-widest text-white truncate">Nombre A-Z</span>
                </div>
                <i class="fa-solid fa-chevron-down text-gray-500 text-[9px] shrink-0 ml-1"></i>
            </button>
        </div>
        
        <div class="flex items-center justify-start w-full px-1">
            <span class="text-gray-500 text-[8px] font-black uppercase tracking-widest">Estado: <span id="badge-total-txt" class="text-cyan-400">0 Títulos</span></span>
            <span id="library-sync-status" class="ml-3 text-[8px] font-bold text-cyan-300" aria-live="polite"></span>
        </div>
    </div>

    <div id="library-content" class="flex-grow w-full relative overflow-hidden mt-1 flex flex-col">
        
        <div id="container-view-grid" class="absolute inset-0 overflow-y-auto library-neon-scrollbar w-full h-full pb-28 hidden overscroll-contain" style="-webkit-overflow-scrolling:touch">
            <div id="dom-grid-target" class="grid grid-cols-2 gap-3 w-full"></div>
        </div>

        <div id="container-view-3d" class="absolute inset-0 w-full h-full flex flex-col justify-start pt-6 overflow-y-auto overscroll-contain touch-pan-y library-neon-scrollbar" style="-webkit-overflow-scrolling:touch">
            
            <div class="carousel-viewport-master shrink-0" id="swipe-touch-zone">
                <div class="glow-background-master" id="dom-glow-target"></div>
                <div id="dom-3d-target" class="carousel-track-master"></div>
                <button type="button" onclick="moverCarruselBiblioteca(-1)" aria-label="Juego anterior" class="library-carousel-nav left-2" title="Anterior"><i class="fa-solid fa-chevron-left"></i></button>
                <button type="button" onclick="moverCarruselBiblioteca(1)" aria-label="Siguiente juego" class="library-carousel-nav right-2" title="Siguiente"><i class="fa-solid fa-chevron-right"></i></button>
            </div>
            
            <div class="w-full shrink-0 flex flex-col items-center mt-4 mb-20 z-20" id="carousel-selected-actions">
                <h3 id="text-title-3d" class="text-[16px] font-black uppercase text-white truncate w-full px-4 text-center tracking-widest drop-shadow-md">---</h3>
                <p class="mt-1 text-[8px] text-gray-500 text-center">← / → para recorrer · Enter o centro para abrir · desliza hacia abajo para acciones</p>
                
                <div class="flex flex-col items-center gap-1 mt-1.5">
                    <span id="text-install-group-3d" class="library-carousel-group">INSTALADOS EN PS4</span>
                    <div class="flex gap-2">
                    <span id="text-cusa-3d" class="px-2 py-0.5 rounded border border-white/5 bg-[#0a0e14] text-[9px] font-mono font-bold text-cyan-400 tracking-widest">---</span>
                    <span id="text-version-3d" class="px-2 py-0.5 rounded border border-white/5 bg-[#0a0e14] text-[9px] font-mono font-bold text-gray-400 tracking-widest">---</span>
                    <span id="text-install-state-3d" class="px-2 py-0.5 rounded border border-emerald-400/20 bg-emerald-400/5 text-[8px] font-bold text-emerald-200 tracking-wider">ESTADO SIN VERIFICAR</span>
                    </div>
                </div>

                <div class="w-[80%] h-px bg-white/5 my-4"></div>

                <div id="library-carousel-tools" class="w-full max-w-md px-2 mb-2 flex flex-col gap-2">
                    <button type="button" data-library-launch-button onclick="abrirJuegoDesdeBiblioteca(juegoSeleccionadoLocal)" class="w-full py-2.5 px-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 flex items-center justify-center gap-2 text-emerald-300 font-black text-[9px] uppercase tracking-widest hover:bg-emerald-500/20 active:scale-95 transition-all shadow-lg disabled:opacity-50 disabled:cursor-not-allowed">
                        <i class="fa-solid fa-play text-emerald-400"></i> Abrir en PS4
                    </button>
                    <p data-library-launch-feedback class="min-h-4 text-center text-[8px] text-gray-400" aria-live="polite"></p>
                    <div class="flex flex-col gap-2">
                        <button onclick="ejecutarAccionRapidaJuego('editar_portada')" class="library-action-row flex items-center gap-3 rounded-xl border border-violet-400/20 bg-violet-500/[.07] px-3 py-2.5 text-left text-[10px] font-bold text-violet-100"><i class="fa-solid fa-wand-magic-sparkles w-5 text-center text-violet-300"></i><span>Editar portada</span><i class="fa-solid fa-chevron-right ml-auto text-violet-300/60"></i></button>
                        <button onclick="ejecutarAccionRapidaJuego('dlcs')" class="library-action-row flex items-center gap-3 rounded-xl border border-blue-400/20 bg-blue-500/[.07] px-3 py-2.5 text-left text-[10px] font-bold text-blue-100"><i class="fa-solid fa-puzzle-piece w-5 text-center text-blue-300"></i><span>Gestionar DLCs / Updates</span><i class="fa-solid fa-chevron-right ml-auto text-blue-300/60"></i></button>
                        <button onclick="abrirPluginsParaJuego(juegoSeleccionadoLocal.id)" class="library-action-row flex items-center gap-3 rounded-xl border border-fuchsia-400/20 bg-fuchsia-500/[.06] px-3 py-2.5 text-left text-[10px] font-bold text-fuchsia-100"><i class="fa-solid fa-plug w-5 text-center text-fuchsia-300"></i><span>Plugins</span><i class="fa-solid fa-chevron-right ml-auto text-fuchsia-300/60"></i></button>
                        <button onclick="abrirHerramientaJuego('parches-juego', juegoSeleccionadoLocal)" class="library-action-row flex items-center gap-3 rounded-xl border border-violet-400/20 bg-violet-500/[.06] px-3 py-2.5 text-left text-[10px] font-bold text-violet-100"><i class="fa-solid fa-wand-magic-sparkles w-5 text-center text-violet-300"></i><span>Parches</span><i class="fa-solid fa-chevron-right ml-auto text-violet-300/60"></i></button>
                        <button onclick="abrirHerramientaJuego('savegames', juegoSeleccionadoLocal)" class="library-action-row flex items-center gap-3 rounded-xl border border-cyan-400/20 bg-cyan-500/[.06] px-3 py-2.5 text-left text-[10px] font-bold text-cyan-100"><i class="fa-solid fa-floppy-disk w-5 text-center text-cyan-300"></i><span>Partidas</span><i class="fa-solid fa-chevron-right ml-auto text-cyan-300/60"></i></button>
                        <button onclick="abrirHerramientaJuego('capturas', juegoSeleccionadoLocal)" class="library-action-row flex items-center gap-3 rounded-xl border border-pink-400/20 bg-pink-500/[.06] px-3 py-2.5 text-left text-[10px] font-bold text-pink-100"><i class="fa-solid fa-images w-5 text-center text-pink-300"></i><span>Capturas</span><i class="fa-solid fa-chevron-right ml-auto text-pink-300/60"></i></button>
                        <button onclick="abrirControlAppsParaJuego(juegoSeleccionadoLocal)" class="library-action-row flex items-center gap-3 rounded-xl border border-emerald-400/20 bg-emerald-500/[.06] px-3 py-2.5 text-left text-[10px] font-bold text-emerald-100"><i class="fa-solid fa-gamepad w-5 text-center text-emerald-300"></i><span>Control de Apps</span><i class="fa-solid fa-chevron-right ml-auto text-emerald-300/60"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="modal-sincronizacion-progreso" class="fixed inset-0 z-[500] sinc-overlay hidden flex items-center justify-center p-6 opacity-0 transition-opacity duration-300">
    <div class="glass-premium w-full max-w-sm rounded-[2.5rem] p-6 shadow-2xl flex flex-col items-center border border-white/10 bg-[#070b14]/90 modal-pop relative">
        <button onclick="minimizarSincronizacionModal()" title="Minimizar sincronización" aria-label="Minimizar sincronización" class="absolute top-4 right-4 w-8 h-8 rounded-full bg-white/5 border border-white/10 text-gray-400 hover:text-white hover:bg-white/10 flex items-center justify-center active:scale-90 transition-all cursor-pointer z-10">
            <i class="fa-solid fa-window-minimize -translate-y-1 text-xs"></i>
        </button>
        <div class="w-12 h-12 rounded-full border border-cyan-500/20 bg-cyan-500/5 flex items-center justify-center text-cyan-400 text-lg mb-3"><i class="fa-brands fa-playstation animate-pulse"></i></div>
        <h3 id="sinc-modal-title" class="text-xs font-black tracking-widest text-cyan-400 uppercase">Sincronizando</h3>
        <p id="sinc-modal-text" class="text-[9px] font-mono text-gray-400 uppercase tracking-wider text-center mt-1 truncate max-w-xs">Estableciendo Socket...</p>
        <div class="w-full bg-white/5 border border-white/5 h-2 rounded-full overflow-hidden mt-4 relative"><div id="sinc-modal-bar" class="absolute left-0 top-0 h-full bg-gradient-to-r from-cyan-500 to-purple-500 rounded-full transition-all duration-200" style="width: 0%;"></div></div>
        <div class="flex justify-between items-center w-full mt-2 text-[8px] font-black uppercase tracking-widest text-gray-500"><span id="sinc-modal-percentage">0%</span><span id="sinc-modal-bytes">0 / 0 Analizados</span></div>
        <button onclick="abortarSincronizacionDesdeBoton()" class="w-full py-2 rounded-xl border border-red-500/20 bg-red-500/10 text-red-400 font-black tracking-widest text-[9px] uppercase mt-4 active:scale-95 transition-all">Cancelar</button>
    </div>
</div>

<!-- Widget flotante minimizado de sincronización de biblioteca -->
<div id="biblioteca-sync-floating-pill" onclick="restaurarSincronizacionModal()" title="Clic para restaurar progreso" class="hidden fixed bottom-6 right-6 z-[450] bg-[#0c1222]/95 border border-cyan-500/40 rounded-2xl px-4 py-3 shadow-[0_10px_30px_rgba(0,0,0,0.8)] backdrop-blur-md cursor-pointer hover:scale-105 active:scale-95 transition-all items-center gap-3">
    <div class="w-8 h-8 rounded-full bg-cyan-500/10 border border-cyan-500/30 flex items-center justify-center text-cyan-400 text-sm shrink-0">
        <i class="fa-solid fa-arrows-rotate fa-spin"></i>
    </div>
    <div class="flex flex-col min-w-0">
        <div class="flex items-center gap-2">
            <span class="text-[9px] font-black uppercase tracking-wider text-cyan-300 truncate" id="sync-pill-title">Sincronizando</span>
            <span class="text-[8px] font-mono text-gray-400 font-bold" id="sync-pill-percentage">0%</span>
        </div>
        <span class="text-[8px] font-mono text-gray-400 truncate max-w-[150px]" id="sync-pill-text">Analizando...</span>
    </div>
    <div class="w-6 h-6 rounded-lg bg-white/5 flex items-center justify-center text-gray-400 text-[10px] ml-1 shrink-0">
        <i class="fa-solid fa-up-right-and-down-left-from-center"></i>
    </div>
</div>

<div id="modal-nueva-categoria" class="fixed inset-0 z-[800] sinc-overlay hidden flex items-center justify-center p-6 opacity-0 transition-opacity duration-300">
    <div class="glass-premium w-full max-w-xs rounded-[2rem] p-5 shadow-2xl flex flex-col bg-[#070b14]/90 modal-pop">
        <h3 class="text-xs font-black tracking-widest text-cyan-400 uppercase mb-3">Nueva Categoría</h3>
        <div class="w-full h-10 bg-black/60 border border-white/10 rounded-xl overflow-hidden shadow-inner flex items-center px-3 focus-within:border-cyan-500/40"><input type="text" id="input-nueva-cat" placeholder="EJ: FAVORITOS..." class="w-full h-full bg-transparent text-[11px] font-black tracking-widest uppercase text-white outline-none"></div>
        <div class="flex gap-2 w-full mt-4 text-[9px] font-black tracking-widest uppercase"><button onclick="cerrarModalNuevaCategoria()" class="flex-1 py-2.5 rounded-xl border border-white/5 bg-white/5 text-gray-400">Cerrar</button><button onclick="crearCategoriaProcesar()" class="flex-1 py-2.5 rounded-xl bg-cyan-600 text-white shadow-lg">Crear</button></div>
    </div>
</div>

<div id="modal-filtro-categorias" onclick="cerrarModalFiltro()" class="fixed inset-0 z-[600] bg-black/60 backdrop-blur-sm hidden flex items-end justify-center opacity-0 transition-opacity duration-300">
    <div id="modal-filtro-content" onclick="event.stopPropagation()" class="w-full max-w-[400px] bg-[#0d131f] rounded-t-[2rem] border-t border-white/10 p-6 transform translate-y-full transition-transform duration-300 flex flex-col shadow-[0_-10px_40px_rgba(0,0,0,0.9)] pb-8">
        <div class="w-12 h-1.5 bg-white/20 rounded-full mx-auto mb-5"></div>
        <h3 class="text-[11px] font-black tracking-widest text-gray-400 uppercase mb-4 text-center">Filtrar por Categoría</h3>
        <div id="lista-filtros-custom" class="flex flex-col gap-2 max-h-[40vh] overflow-y-auto custom-scrollbar pr-2"></div>
        <button onclick="abrirModalNuevaCategoria()" class="mt-4 w-full h-12 rounded-xl bg-cyan-500/10 border border-cyan-500/20 flex items-center justify-center gap-2 text-cyan-400 text-[10px] font-black uppercase tracking-widest active:scale-[0.98] transition-all hover:bg-cyan-500/20"><i class="fa-solid fa-plus"></i> Añadir Categoría</button>
    </div>
</div>

<div id="modal-orden-custom" onclick="cerrarModalOrden()" class="fixed inset-0 z-[600] bg-black/60 backdrop-blur-sm hidden flex items-end justify-center opacity-0 transition-opacity duration-300">
    <div id="modal-orden-content" onclick="event.stopPropagation()" class="w-full max-w-[400px] bg-[#0d131f] rounded-t-[2rem] border-t border-white/10 p-6 transform translate-y-full transition-transform duration-300 flex flex-col shadow-[0_-10px_40px_rgba(0,0,0,0.9)] pb-8">
        <div class="w-12 h-1.5 bg-white/20 rounded-full mx-auto mb-5"></div>
        <h3 class="text-[11px] font-black tracking-widest text-gray-400 uppercase mb-4 text-center">Criterio de Orden</h3>
        <div id="lista-orden-custom" class="flex flex-col gap-2 pr-2"></div>
    </div>
</div>

<div id="modal-confirmar-eliminar" onclick="cerrarModalConfirmarEliminar()" class="fixed inset-0 z-[999] bg-black/80 backdrop-blur-sm hidden flex items-center justify-center p-6 opacity-0 transition-opacity duration-300">
    <div onclick="event.stopPropagation()" class="glass-premium w-full max-w-xs rounded-[2rem] p-6 shadow-2xl flex flex-col items-center bg-[#070b14]/95 border border-red-500/20 transform scale-95 transition-transform duration-300" id="modal-confirmar-content">
        <div class="w-12 h-12 rounded-full bg-red-500/10 flex items-center justify-center text-red-400 text-xl mb-4 border border-red-500/20"><i class="fa-solid fa-triangle-exclamation"></i></div>
        <h3 class="text-[13px] font-black tracking-widest text-white uppercase text-center mb-2">Eliminar Categoría</h3>
        <p id="texto-confirmar-eliminar" class="text-[10px] text-gray-400 text-center mb-6 leading-relaxed px-2">¿Seguro?</p>
        <div class="flex gap-3 w-full">
            <button onclick="cerrarModalConfirmarEliminar()" class="flex-1 py-3 rounded-xl border border-white/10 bg-white/5 text-[10px] font-black tracking-widest uppercase text-gray-300 active:scale-95 transition-all hover:bg-white/10">Cancelar</button>
            <button onclick="ejecutarEliminacionCategoriaPendiente()" class="flex-1 py-3 rounded-xl bg-red-600/80 border border-red-500/50 text-[10px] font-black tracking-widest uppercase text-white active:scale-95 transition-all shadow-[0_0_15px_rgba(220,38,38,0.4)]">Eliminar</button>
        </div>
    </div>
</div>

<div id="sheet-detalles-juego" onclick="cerrarBottomSheet(event)" class="fixed inset-0 z-[500] bg-black/80 backdrop-blur-md hidden flex items-center justify-center p-4 opacity-0 transition-opacity duration-300">
    <div id="sheet-content-card" onclick="event.stopPropagation()" class="relative w-full max-w-[400px] rounded-[2rem] border border-white/10 overflow-hidden shadow-[0_20px_60px_rgba(0,0,0,0.9)] transform scale-95 transition-transform duration-300 flex flex-col bg-[#050810]">
        <button onclick="cerrarFichaJuego()" aria-label="Cerrar ficha del juego" class="absolute top-4 right-4 z-30 w-9 h-9 rounded-full bg-black/50 border border-white/15 text-white flex items-center justify-center hover:bg-red-500/30 active:scale-90 transition-all"><i class="fa-solid fa-xmark"></i></button>
        
        <div id="panel-bg-blur" class="absolute top-0 left-0 right-0 h-[220px] bg-cover bg-center opacity-30 blur-md pointer-events-none transition-all duration-500"></div>
        <div class="absolute top-0 left-0 right-0 h-[220px] bg-gradient-to-b from-[#050810]/10 via-[#050810]/70 to-[#050810] pointer-events-none"></div>

        <div class="relative z-10 flex-1 overflow-y-auto px-6 py-7 library-neon-scrollbar flex flex-col gap-4 overscroll-contain" style="-webkit-overflow-scrolling:touch">
            <div class="flex gap-5 items-center">
                <div id="panel-avatar-art" class="w-[120px] h-[160px] rounded-2xl border border-white/10 bg-cover bg-center shrink-0 shadow-[0_15px_30px_rgba(0,0,0,0.6)]"></div>
                <div class="flex flex-col flex-1 min-w-0">
                    <h2 id="panel-game-title" class="text-[18px] font-black uppercase text-white leading-tight drop-shadow-md">---</h2>
                    <span id="panel-game-cusa" class="text-[13px] font-mono font-black text-cyan-400 tracking-widest mt-1.5 uppercase">---</span>
                    <p id="panel-game-version" class="text-[12px] font-medium text-gray-300 uppercase tracking-widest mt-1">---</p>
                    <p id="panel-game-install-status" class="text-[9px] font-bold text-amber-200 mt-1">Estado no confirmado por FTP</p>
                    <p id="panel-game-storage-location" class="text-[9px] text-cyan-200/80 mt-1">Ubicación sin verificar</p>
                </div>
            </div>

            <div id="library-installed-tools">
            <div class="w-full max-w-md mx-auto flex flex-col gap-1 mb-2">
                <button type="button" data-library-launch-button onclick="abrirJuegoDesdeBiblioteca(juegoSeleccionadoLocal)" class="w-full py-3 px-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 flex items-center justify-center gap-2 text-emerald-300 font-black text-[10px] uppercase tracking-widest hover:bg-emerald-500/20 active:scale-[.98] transition-all shadow-lg disabled:opacity-50 disabled:cursor-not-allowed">
                    <i class="fa-solid fa-play text-emerald-400"></i> Abrir en PS4
                </button>
                <p data-library-launch-feedback class="min-h-4 text-center text-[8px] text-gray-400" aria-live="polite"></p>
            </div>
            <div class="w-full flex flex-col gap-2 mt-1">
                <span class="text-[9px] font-black tracking-widest text-gray-500 uppercase">Ubicado en categoría:</span>
                <button onclick="abrirSelectorCategoriasCustom()" class="w-full h-12 bg-[#0b121c]/80 border border-white/10 rounded-xl flex items-center justify-between px-4 focus-within:border-cyan-500/30 transition-colors shadow-lg active:scale-[0.98]">
                    <span id="label-categoria-actual" class="text-[12px] font-black uppercase tracking-widest text-cyan-400">---</span>
                    <i class="fa-solid fa-chevron-down text-gray-500 text-[11px]"></i>
                </button>
            </div>

            <div class="flex flex-col gap-2 w-full">
                <button onclick="ejecutarAccionRapidaJuego('editar_portada')" class="library-action-row flex items-center gap-3 rounded-xl border border-violet-400/20 bg-violet-500/[.07] px-3 py-2.5 text-left text-[10px] font-bold text-violet-100"><i class="fa-solid fa-wand-magic-sparkles w-5 text-center text-violet-300"></i><span>Editar portada</span><i class="fa-solid fa-chevron-right ml-auto text-violet-300/60"></i></button>
                <button onclick="ejecutarAccionRapidaJuego('dlcs')" class="library-action-row flex items-center gap-3 rounded-xl border border-blue-400/20 bg-blue-500/[.07] px-3 py-2.5 text-left text-[10px] font-bold text-blue-100"><i class="fa-solid fa-puzzle-piece w-5 text-center text-blue-300"></i><span>Gestionar DLCs / Updates</span><i class="fa-solid fa-chevron-right ml-auto text-blue-300/60"></i></button>
                <button onclick="abrirPluginsParaJuego(juegoSeleccionadoLocal.id)" class="library-action-row flex items-center gap-3 rounded-xl border border-fuchsia-400/20 bg-fuchsia-500/[.06] px-3 py-2.5 text-left text-[10px] font-bold text-fuchsia-100"><i class="fa-solid fa-plug w-5 text-center text-fuchsia-300"></i><span>Plugins</span><i class="fa-solid fa-chevron-right ml-auto text-fuchsia-300/60"></i></button>
                <button onclick="abrirHerramientaJuego('parches-juego', juegoSeleccionadoLocal)" class="library-action-row flex items-center gap-3 rounded-xl border border-violet-400/20 bg-violet-500/[.06] px-3 py-2.5 text-left text-[10px] font-bold text-violet-100"><i class="fa-solid fa-wand-magic-sparkles w-5 text-center text-violet-300"></i><span>Parches</span><i class="fa-solid fa-chevron-right ml-auto text-violet-300/60"></i></button>
                <button onclick="abrirHerramientaJuego('savegames', juegoSeleccionadoLocal)" class="library-action-row flex items-center gap-3 rounded-xl border border-cyan-400/20 bg-cyan-500/[.06] px-3 py-2.5 text-left text-[10px] font-bold text-cyan-100"><i class="fa-solid fa-floppy-disk w-5 text-center text-cyan-300"></i><span>Partidas</span><i class="fa-solid fa-chevron-right ml-auto text-cyan-300/60"></i></button>
                <button onclick="abrirHerramientaJuego('capturas', juegoSeleccionadoLocal)" class="library-action-row flex items-center gap-3 rounded-xl border border-pink-400/20 bg-pink-500/[.06] px-3 py-2.5 text-left text-[10px] font-bold text-pink-100"><i class="fa-solid fa-images w-5 text-center text-pink-300"></i><span>Capturas</span><i class="fa-solid fa-chevron-right ml-auto text-pink-300/60"></i></button>
                <button onclick="abrirControlAppsParaJuego(juegoSeleccionadoLocal)" class="library-action-row flex items-center gap-3 rounded-xl border border-emerald-400/20 bg-emerald-500/[.06] px-3 py-2.5 text-left text-[10px] font-bold text-emerald-100"><i class="fa-solid fa-gamepad w-5 text-center text-emerald-300"></i><span>Control de Apps</span><i class="fa-solid fa-chevron-right ml-auto text-emerald-300/60"></i></button>
            </div>
            </div>
                <div id="library-residual-storage" class="hidden rounded-2xl border border-amber-400/20 bg-amber-400/5 p-3">
                    <button type="button" onclick="bibliotecaAnalizarDatosResiduales()" class="w-full rounded-xl border border-amber-300/20 bg-amber-300/10 px-3 py-2 text-left text-[10px] font-bold text-amber-100"><i class="fa-solid fa-magnifying-glass-chart mr-2"></i>Ver datos residuales y espacio</button>
                    <p class="mt-2 text-[8px] leading-relaxed text-gray-400">Consulta carpetas asociadas a este CUSA y partidas por perfil. Es una lectura FTP; no elimina ni modifica archivos.</p>
                    <div id="library-residual-storage-results" class="mt-2 max-h-48 space-y-1 overflow-y-auto text-[9px] text-gray-300" aria-live="polite"></div>
                </div>
        </div>
    </div>
</div>

<div id="modal-library-profile-choice" onclick="resolverPerfilDeLanzamientoBiblioteca('')" class="hidden fixed inset-0 z-[980] bg-black/75 backdrop-blur-sm items-center justify-center p-4">
    <div onclick="event.stopPropagation()" role="dialog" aria-modal="true" aria-labelledby="library-profile-choice-title" class="w-full max-w-sm rounded-2xl border border-cyan-400/20 bg-[#07101c] p-5 shadow-[0_0_35px_rgba(34,211,238,.15)]">
        <div class="flex items-center gap-3 mb-3"><i class="fa-solid fa-user-shield text-cyan-300 text-lg"></i><h3 id="library-profile-choice-title" class="text-sm font-black uppercase tracking-wider text-white">Perfil para abrir</h3></div>
        <p id="library-profile-choice-description" class="mb-3 text-[10px] leading-relaxed text-gray-400"></p>
        <select id="library-profile-choice-select" class="w-full rounded-xl border border-white/10 bg-[#0b121c] px-3 py-3 text-xs text-white outline-none focus:border-cyan-400/50"></select>
        <label class="mt-3 flex items-center gap-2 text-[9px] text-gray-400"><input id="library-profile-choice-remember" type="checkbox" checked class="accent-cyan-400"> Recordar este perfil en este dispositivo</label>
        <div class="mt-4 flex gap-2"><button type="button" onclick="resolverPerfilDeLanzamientoBiblioteca('')" class="flex-1 rounded-xl border border-white/10 bg-white/5 py-2.5 text-[10px] font-black uppercase text-gray-300">Cancelar</button><button id="library-profile-choice-confirm" type="button" onclick="resolverPerfilDeLanzamientoBiblioteca()" class="flex-1 rounded-xl border border-cyan-400/30 bg-cyan-500/15 py-2.5 text-[10px] font-black uppercase text-cyan-100">Continuar</button></div>
    </div>
</div>

<div id="modal-selector-categorias-custom" onclick="cerrarSelectorCategoriasCustom(event)" class="fixed inset-0 z-[700] bg-black/60 backdrop-blur-sm hidden flex items-end justify-center opacity-0 transition-opacity duration-300">
    <div id="modal-selector-categorias-content" onclick="event.stopPropagation()" class="w-full max-w-[400px] bg-[#0d131f] rounded-t-[2rem] border-t border-white/10 p-6 transform translate-y-full transition-transform duration-300 flex flex-col shadow-[0_-10px_40px_rgba(0,0,0,0.9)] pb-8">
        <div class="w-12 h-1.5 bg-white/20 rounded-full mx-auto mb-5"></div>
        <h3 class="text-[11px] font-black tracking-widest text-gray-400 uppercase mb-4 text-center">Mover a Categoría</h3>
        <div id="lista-categorias-custom-game" class="flex flex-col gap-2 max-h-[40vh] overflow-y-auto custom-scrollbar pr-2"></div>
    </div>
</div>

<div id="modal-dlc-update" onclick="cerrarModalDLC()" class="fixed inset-0 z-[800] bg-black/80 backdrop-blur-md hidden flex items-center justify-center p-4 opacity-0 transition-opacity duration-300">
    <div id="modal-dlc-content" onclick="event.stopPropagation()" class="relative w-full max-w-[400px] rounded-[2rem] border border-white/10 overflow-hidden shadow-[0_20px_60px_rgba(0,0,0,0.9)] transform scale-95 transition-transform duration-300 flex flex-col bg-[#050810]">
        
        <div id="dlc-bg-blur" class="absolute top-0 left-0 right-0 h-[150px] bg-cover bg-center opacity-30 blur-md pointer-events-none transition-all duration-500"></div>
        <div class="absolute top-0 left-0 right-0 h-[150px] bg-gradient-to-b from-[#050810]/10 via-[#050810]/80 to-[#050810] pointer-events-none"></div>

        <div class="relative z-10 flex flex-col p-6">
            <div class="flex justify-between items-start mb-4">
                <div class="flex flex-col">
                    <h3 class="text-[10px] font-black tracking-widest text-blue-400 uppercase mb-1">Gestor de Contenido</h3>
                    <h2 id="dlc-game-title" class="text-[16px] font-black uppercase text-white leading-tight drop-shadow-md truncate max-w-[250px]">---</h2>
                    <span id="dlc-game-cusa" class="text-[10px] font-mono font-black text-gray-400 tracking-widest mt-1 uppercase">---</span>
                </div>
                <div class="flex items-center gap-2">
                    <button onclick="forzarRecargaDLCs()" class="w-8 h-8 rounded-full bg-blue-500/10 flex items-center justify-center text-blue-400 backdrop-blur-md active:rotate-180 transition-all border border-blue-500/20 shadow-lg shrink-0"><i class="fa-solid fa-rotate-right text-xs"></i></button>
                    <button onclick="cerrarModalDLC()" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-white backdrop-blur-md active:scale-90 transition-all border border-white/20 shadow-lg shrink-0"><i class="fa-solid fa-xmark text-sm"></i></button>
                </div>
            </div>

            <div id="dlc-loader" class="w-full py-10 flex flex-col items-center justify-center text-blue-500 opacity-60">
                <i class="fa-solid fa-satellite-dish animate-pulse text-3xl mb-3"></i>
                <p class="text-[10px] font-mono tracking-widest uppercase">Calculando pesos...</p>
            </div>

            <div id="dlc-data-container" class="hidden flex flex-col gap-5 overflow-y-auto custom-scrollbar max-h-[50vh] pr-2">
                <div class="flex flex-col gap-2">
                    <span class="text-[9px] font-black tracking-widest text-gray-500 uppercase">Estado del Update:</span>
                    <div id="dlc-update-box" class="flex items-center gap-4 p-4 rounded-2xl bg-[#0b121c]/80 border border-white/5 shadow-lg"></div>
                </div>

                <div class="flex flex-col gap-2">
                    <div class="flex justify-between items-center">
                        <span class="text-[9px] font-black tracking-widest text-gray-500 uppercase">DLCs Instalados:</span>
                        <span id="dlc-count-badge" class="text-[9px] font-black tracking-widest text-blue-400 bg-blue-500/10 px-2 py-0.5 rounded-md">0</span>
                    </div>
                    <div id="dlc-list-box" class="flex flex-col gap-2"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="modal-confirmar-eliminar-contenido" onclick="cerrarModalEliminarContenido()" class="fixed inset-0 z-[999] bg-black/80 backdrop-blur-md hidden flex items-center justify-center p-6 opacity-0 transition-opacity duration-300">
    <div onclick="event.stopPropagation()" class="glass-premium w-full max-w-xs rounded-[2rem] p-6 shadow-2xl flex flex-col items-center bg-[#070b14]/95 border border-red-500/30 transform scale-95 transition-transform duration-300" id="modal-content-eliminar-contenido">
        
        <div class="relative w-16 h-16 rounded-full bg-red-500/10 flex items-center justify-center text-red-500 text-2xl mb-4 border border-red-500/30 shadow-[0_0_20px_rgba(239,68,68,0.2)]">
            <div class="absolute inset-0 rounded-full border border-red-500/50 animate-ping opacity-20"></div>
            <i class="fa-solid fa-fire-flame-curved"></i>
        </div>
        
        <h3 class="text-[14px] font-black tracking-widest text-white uppercase text-center mb-1">Peligro Crítico</h3>
        <p class="text-[10px] text-red-400 font-mono tracking-widest uppercase text-center mb-3">Borrado de Consola</p>
        
        <p id="texto-confirmar-contenido" class="text-[11px] text-gray-400 text-center mb-6 leading-relaxed px-2">
            ¿Estás seguro de eliminar el archivo <br>
            <span id="nombre-contenido-eliminar" class="text-white font-black text-[10px] bg-white/10 px-2 py-1 rounded-md mt-2 inline-block border border-white/10">---</span><br>
            <span class="text-[8px] text-red-500/70 mt-2 block tracking-widest">Esta acción es irreversible por FTP.</span>
        </p>
        
        <div class="flex gap-3 w-full">
            <button onclick="cerrarModalEliminarContenido()" class="flex-1 py-3 rounded-xl border border-white/10 bg-white/5 text-[10px] font-black tracking-widest uppercase text-gray-300 active:scale-95 transition-all hover:bg-white/10">Cancelar</button>
            <button onclick="ejecutarEliminacionContenidoFTP()" class="flex-1 py-3 rounded-xl bg-gradient-to-r from-red-600 to-red-800 border border-red-500/50 text-[10px] font-black tracking-widest uppercase text-white active:scale-95 transition-all shadow-[0_0_20px_rgba(220,38,38,0.5)] flex items-center justify-center gap-2">
                <i id="icono-btn-eliminar" class="fa-solid fa-skull"></i> Borrar
            </button>
        </div>
    </div>
</div>
