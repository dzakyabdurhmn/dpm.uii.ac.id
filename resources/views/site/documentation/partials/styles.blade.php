<style>
    .doc-page, .doc-detail { color: rgba(255,255,255,.85); }
    .doc-wrap { width: min(1180px, calc(100% - 40px)); margin: 0 auto; }
    .doc-hero { background: #001E43; color: #fff; border-bottom: 1px solid rgba(255,255,255,.1); }
    .doc-hero-inner { padding: 68px 0 62px; }
    .doc-eyebrow { margin: 0 0 10px; color: rgba(255,255,255,.7); font-size: 12px; font-weight: 700; letter-spacing: .16em; text-transform: uppercase; }
    .doc-hero h1 { margin: 0; color: #fff; font-size: clamp(32px, 5vw, 52px); font-weight: 800; letter-spacing: -1.4px; line-height: 1.08; }
    .doc-hero-copy { max-width: 720px; margin: 14px 0 0; color: rgba(255,255,255,.82); font-size: 15px; line-height: 1.85; }
    .doc-section { padding: 46px 0 72px; background: #001E43; }
    .doc-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; }
    .doc-card { display: flex; flex-direction: column; overflow: hidden; border: 1px solid rgba(255,255,255,.1); border-radius: 10px; background: #001A3A; color: rgba(255,255,255,.85); transition: border-color .25s, background .25s, transform .25s, box-shadow .25s; box-shadow: 0 30px 60px -40px rgba(0,0,0,.9); }
    .doc-card:hover { border-color: rgba(255,255,255,.38); background: #002451; color: #fff; transform: translateY(-4px); box-shadow: 0 40px 70px -40px rgba(0,0,0,.95); }
    .doc-card-media { position: relative; width: 100%; height: 210px; overflow: hidden; background: radial-gradient(circle at top, rgba(255,255,255,.08), transparent 70%), #001E43; }
    .doc-card-media::after { content: ''; position: absolute; inset: 0; background: linear-gradient(180deg, rgba(0,30,67,0) 42%, rgba(0,26,58,.92) 100%); pointer-events: none; }
    .doc-card-media img { position: relative; z-index: 1; width: 100%; height: 100%; object-fit: cover; transition: transform .45s ease; }
    .doc-card:hover .doc-card-media img { transform: scale(1.04); }
    .doc-card-media-placeholder { position: relative; z-index: 1; display: grid; place-items: center; width: 100%; height: 100%; color: rgba(255,255,255,.36); }
    .doc-card-media-placeholder svg, .doc-empty > svg { width: 42px; height: 42px; }
    .doc-card-count svg { width: 13px; height: 13px; }
    .doc-gallery-note svg { flex: 0 0 16px; width: 16px; height: 16px; margin-top: 3px; color: #F2B31A; }
    .doc-related-thumb svg { width: 22px; height: 22px; }
    .doc-card-count { position: absolute; z-index: 2; top: 12px; right: 12px; display: inline-flex; align-items: center; gap: 6px; padding: 6px 10px; border: 1px solid rgba(255,255,255,.22); border-radius: 999px; background: rgba(0,22,51,.78); color: #fff; font-size: 10px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; backdrop-filter: blur(6px); }
    .doc-card-body { display: flex; flex: 1; flex-direction: column; gap: 10px; padding: 20px 24px 24px; }
    .doc-card-body h2 { margin: 0; color: #fff; font-size: 19px; font-weight: 800; line-height: 1.4; }
    .doc-card-desc { display: -webkit-box; overflow: hidden; margin: 0; color: rgba(255,255,255,.72); font-size: 13px; line-height: 1.85; -webkit-box-orient: vertical; -webkit-line-clamp: 3; }
    .doc-card-footer { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-top: auto; padding-top: 14px; border-top: 1px solid rgba(255,255,255,.09); color: rgba(255,255,255,.64); font-size: 11px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; }
    .doc-card-footer span:last-child { color: #F2B31A; font-size: 16px; letter-spacing: 0; }
    .doc-empty { padding: 52px 24px; border: 1px dashed rgba(255,255,255,.2); border-radius: 12px; background: rgba(255,255,255,.025); text-align: center; }
    .doc-empty > svg { margin: 0 auto; color: rgba(255,255,255,.35); }
    .doc-empty h2 { margin: 14px 0 4px; color: #fff; font-size: 20px; font-weight: 800; }
    .doc-empty p { margin: 0; color: rgba(255,255,255,.62); font-size: 14px; }
    .doc-breadcrumb { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; color: rgba(255,255,255,.6); font-size: 12px; }
    .doc-breadcrumb a { color: rgba(255,255,255,.8); }
    .doc-breadcrumb a:hover { color: #fff; }
    .doc-detail-meta { display: flex; flex-wrap: wrap; gap: 10px 16px; margin-top: 16px; color: rgba(255,255,255,.66); font-size: 12px; }
    .doc-detail-meta span + span::before { content: '·'; margin-right: 16px; color: rgba(255,255,255,.38); }
    .doc-detail-body { padding: 0 0 64px; background: #001E43; }
    .doc-detail-description { margin: -26px 0 0; padding: 24px 28px; border: 1px solid rgba(255,255,255,.12); border-radius: 10px; background: #001A3A; color: rgba(255,255,255,.82); font-size: 15px; line-height: 1.9; box-shadow: 0 30px 60px rgba(0,0,0,.35); position: relative; z-index: 1; }
    .doc-gallery-head { display: flex; flex-wrap: wrap; align-items: end; justify-content: space-between; gap: 16px; margin: 48px 0 18px; }
    .doc-gallery-head h2 { margin: 4px 0 0; color: #fff; font-size: clamp(22px, 3vw, 30px); font-weight: 800; }
    .doc-gallery-head p { margin: 0; color: rgba(255,255,255,.6); font-size: 13px; }
    .doc-gallery-total { display: inline-flex; align-items: center; padding: 8px 12px; border: 1px solid rgba(255,255,255,.14); border-radius: 999px; background: rgba(255,255,255,.04); color: rgba(255,255,255,.72); font-size: 10px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
    .doc-gallery-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 14px; }
    .doc-photo { position: relative; display: block; overflow: hidden; aspect-ratio: 4 / 3; border: 1px solid rgba(255,255,255,.12); border-radius: 10px; background: #001633; box-shadow: 0 30px 55px -42px rgba(0,0,0,.95); }
    .doc-photo img { display: block; width: 100%; height: 100%; object-fit: cover; transition: transform .55s cubic-bezier(.2,.7,.3,1); }
    .doc-photo-shade { position: absolute; inset: 0; background: linear-gradient(180deg, rgba(0,10,24,0) 48%, rgba(0,10,24,.82) 100%); opacity: .58; transition: opacity .3s; pointer-events: none; }
    .doc-photo-hint { position: absolute; bottom: 13px; left: 14px; display: inline-flex; align-items: center; gap: 7px; color: #fff; font-size: 10px; font-weight: 700; letter-spacing: .13em; text-transform: uppercase; opacity: 0; transform: translateY(6px); transition: opacity .3s, transform .3s; }
    .doc-photo-hint svg { width: 13px; height: 13px; }
    .doc-photo-badge { position: absolute; z-index: 2; top: 12px; left: 12px; padding: 5px 9px; border: 1px solid rgba(242,179,26,.45); border-radius: 999px; background: rgba(0,22,51,.82); color: #F2B31A; font-size: 9px; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; backdrop-filter: blur(6px); }
    .doc-photo-play { position: absolute; z-index: 2; inset: 0; display: grid; place-items: center; pointer-events: none; }
    .doc-photo-play > span { display: grid; place-items: center; width: 56px; height: 56px; border: 1px solid rgba(255,255,255,.3); border-radius: 999px; background: rgba(0,10,24,.48); color: #fff; backdrop-filter: blur(6px); transition: background .25s, color .25s, transform .25s; }
    .doc-photo-play svg { width: 22px; height: 22px; margin-left: 3px; }
    .doc-photo-video .doc-photo-shade { opacity: .74; }
    .doc-photo-file-icon { position: absolute; inset: 0; display: grid; place-items: center; color: rgba(255,255,255,.35); }
    .doc-photo-file-icon svg { width: 54px; height: 54px; }
    .doc-photo-file img { position: relative; z-index: 1; }
    .doc-photo:hover img, .doc-photo:focus-visible img { transform: scale(1.045); }
    .doc-photo-video:hover .doc-photo-play > span, .doc-photo-video:focus-visible .doc-photo-play > span { background: #F2B31A; color: #001E43; transform: scale(1.08); }
    .doc-photo:hover .doc-photo-shade, .doc-photo:focus-visible .doc-photo-shade { opacity: 1; }
    .doc-photo:hover .doc-photo-hint, .doc-photo:focus-visible .doc-photo-hint { opacity: 1; transform: translateY(0); }
    .doc-photo:focus-visible { outline: 2px solid #F2B31A; outline-offset: 3px; }
    .doc-gallery-empty { padding: 56px 24px; border: 1px dashed rgba(255,255,255,.16); border-radius: 12px; background: rgba(0,22,51,.62); text-align: center; }
    .doc-gallery-empty > svg { width: 42px; height: 42px; margin: 0 auto; color: rgba(255,255,255,.35); }
    .doc-gallery-empty h2 { margin: 14px 0 0; color: #fff; font-size: 20px; font-weight: 800; }
    .doc-gallery-empty p { max-width: 620px; margin: 8px auto 0; color: rgba(255,255,255,.6); font-size: 14px; line-height: 1.8; }
    .doc-gallery-empty strong { color: rgba(255,255,255,.86); font-weight: 700; }
    .doc-lightbox { position: fixed; inset: 0; z-index: 10000; display: flex; align-items: center; justify-content: center; padding: 22px; background: rgba(0,7,18,.94); backdrop-filter: blur(10px); }
    .doc-lightbox[hidden] { display: none; }
    .doc-lightbox-stage { position: relative; display: flex; flex-direction: column; width: 100%; max-width: 1180px; min-width: 0; max-height: 100%; gap: 14px; }
    .doc-lightbox-frame { position: relative; display: grid; place-items: center; min-height: 0; flex: 1; overflow: hidden; border: 1px solid rgba(255,255,255,.12); border-radius: 12px; background: #001022; box-shadow: 0 40px 100px rgba(0,0,0,.65); }
    .doc-lightbox-frame img { display: block; width: auto; height: auto; max-width: 100%; max-height: calc(100vh - 190px); object-fit: contain; }
    .doc-lightbox-player { display: grid; place-items: center; width: 100%; height: min(68vh, 620px); background: #000; }
    .doc-lightbox-player[hidden] { display: none; }
    .doc-lightbox-player iframe { display: block; width: 100%; height: 100%; border: 0; background: #000; }
    .doc-lightbox-loader { position: absolute; width: 34px; height: 34px; border: 3px solid rgba(255,255,255,.16); border-top-color: #F2B31A; border-radius: 999px; animation: docSpin .75s linear infinite; pointer-events: none; }
    .doc-lightbox-loader[hidden] { display: none; }
    @keyframes docSpin { to { transform: rotate(360deg); } }
    .doc-lightbox-close { position: absolute; z-index: 2; top: 12px; right: 12px; display: grid; place-items: center; width: 40px; height: 40px; border: 1px solid rgba(255,255,255,.18); border-radius: 999px; background: rgba(0,10,24,.72); color: #fff; cursor: pointer; backdrop-filter: blur(8px); transition: background .2s, border-color .2s; }
    .doc-lightbox-close:hover { border-color: rgba(255,255,255,.4); background: rgba(0,22,51,.94); }
    .doc-lightbox-close svg { width: 18px; height: 18px; }
    .doc-lightbox-footer { display: flex; align-items: center; justify-content: space-between; gap: 14px; padding: 0 2px; }
    .doc-lightbox-nav { display: grid; place-items: center; flex: 0 0 44px; width: 44px; height: 44px; border: 1px solid rgba(255,255,255,.18); border-radius: 999px; background: rgba(255,255,255,.04); color: #fff; cursor: pointer; transition: background .2s, border-color .2s; }
    .doc-lightbox-nav:hover { border-color: rgba(255,255,255,.4); background: rgba(255,255,255,.1); }
    .doc-lightbox-nav svg { width: 20px; height: 20px; }
    .doc-lightbox-nav:disabled { opacity: .35; cursor: default; }
    .doc-lightbox-meta { min-width: 0; flex: 1; text-align: center; }
    .doc-lightbox-meta p { overflow: hidden; margin: 0; color: #fff; font-size: 13px; font-weight: 700; line-height: 1.5; text-overflow: ellipsis; white-space: nowrap; }
    .doc-lightbox-meta span { display: block; margin-top: 3px; color: rgba(255,255,255,.55); font-size: 10px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; }

    .doc-related { padding: 48px 0 70px; border-top: 1px solid rgba(255,255,255,.1); background: #001633; }
    .doc-related-head { display: flex; align-items: end; justify-content: space-between; gap: 16px; margin-bottom: 20px; }
    .doc-related-head h2 { margin: 0; color: #fff; font-size: clamp(22px, 3vw, 28px); font-weight: 800; }
    .doc-related-head a { color: rgba(255,255,255,.7); font-size: 12px; font-weight: 600; }
    .doc-related-head a:hover { color: #fff; }
    .doc-related-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
    .doc-related-card { display: flex; gap: 14px; align-items: center; padding: 12px; border: 1px solid rgba(255,255,255,.1); border-radius: 8px; background: #001A3A; transition: border-color .2s, background .2s, transform .2s; }
    .doc-related-card:hover { border-color: rgba(255,255,255,.32); background: #002451; transform: translateY(-2px); }
    .doc-related-thumb { flex: 0 0 66px; width: 66px; height: 54px; overflow: hidden; border-radius: 6px; background: rgba(255,255,255,.05); }
    .doc-related-thumb img { width: 100%; height: 100%; object-fit: cover; }
    .doc-related-thumb span { display: grid; place-items: center; width: 100%; height: 100%; color: rgba(255,255,255,.32); }
    .doc-related-card h3 { margin: 0; color: #fff; font-size: 14px; font-weight: 700; line-height: 1.5; }
    @media (max-width: 1080px) { .doc-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } .doc-related-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 640px) {
        .doc-wrap { width: min(100% - 28px, 1180px); }
        .doc-hero-inner { padding: 48px 0 52px; }
        .doc-section { padding: 34px 0 52px; }
        .doc-grid, .doc-related-grid { grid-template-columns: 1fr; gap: 16px; }
        .doc-card-media { height: 190px; }
        .doc-card-body { padding: 18px 20px 22px; }
        .doc-detail-description { margin-top: -18px; padding: 20px; }
        .doc-gallery-head { margin-top: 36px; }
        .doc-gallery-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
        .doc-photo { aspect-ratio: 1 / 1; }
        .doc-photo-hint { display: none; }
        .doc-gallery-empty { padding: 40px 20px; }
        .doc-lightbox { padding: 8px; }
        .doc-lightbox-frame { border-radius: 8px; }
        .doc-lightbox-frame img { max-height: calc(100vh - 175px); }
        .doc-lightbox-player { height: min(58vh, 440px); }
        .doc-photo-play > span { width: 46px; height: 46px; }
        .doc-photo-play svg { width: 18px; height: 18px; }
        .doc-lightbox-stage { gap: 10px; }
        .doc-lightbox-close { top: 8px; right: 8px; }
        .doc-lightbox-footer { gap: 10px; }
        .doc-lightbox-nav { flex-basis: 40px; width: 40px; height: 40px; }
    }
</style>
