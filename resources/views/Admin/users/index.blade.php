<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manajemen User — MONTALA</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/sitalang.css') }}">
<style>
  :root{
    /* ===== MONTALA Forestry Palette: Forest, Sage, Cream & Gold ===== */
    --mt-forest-deep: #13281E;
    --mt-forest:      #1C3B2C;
    --mt-forest-mid:  #274F3B;
    --mt-sage:        #4E7862;
    --mt-sage-soft:   #E7EFEA;
    --mt-sage-border: #C5D7CC;

    --mt-cream:       #F5F1E6;
    --mt-cream-soft:  #FAF8F2;
    --mt-cream-card:  #FCFBF7;
    --mt-surface:     #FFFFFF;
    --mt-border:      #E5DEC9;
    --mt-border-soft: #EFEAE0;

    --mt-gold:        #C59029;
    --mt-gold-dark:   #A37317;
    --mt-gold-light:  #E0B457;
    --mt-gold-bg:     #FBF2DC;
    --mt-gold-border: #EAD6A4;

    --mt-ink:         #182920;
    --mt-ink-soft:    #4A5B51;
    --mt-ink-muted:   #728278;

    --mt-admin:       #9F3B30;
    --mt-admin-bg:    #FCECE9;
    --mt-admin-bd:    #F1C8C3;

    --mt-kph:         #255B75;
    --mt-kph-bg:      #E7F2F7;
    --mt-kph-bd:      #C2DCE9;

    --mt-asper:       #2B6B52;
    --mt-asper-bg:    #E4F2EB;
    --mt-asper-bd:    #BDDCCF;

    --mt-krph:        #9B6A12;
    --mt-krph-bg:     #FBF2DC;
    --mt-krph-bd:     #EAD49F;

    --mt-mandor:      #4A6B3A;
    --mt-mandor-bg:   #ECF3E6;
    --mt-mandor-bd:   #C8DEC0;

    --mt-ok:          #1E6B42;
    --mt-ok-bg:       #E3F3EA;
    --mt-warn:        #A05419;
    --mt-warn-bg:     #FBEAD9;
    --mt-danger:      #B8382B;
    --mt-danger-bg:   #FCECE9;

    --mt-shadow-sm:   0 1px 2px rgba(19, 40, 30, 0.04), 0 2px 8px rgba(19, 40, 30, 0.04);
    --mt-shadow-md:   0 4px 16px rgba(19, 40, 30, 0.07), 0 1px 3px rgba(19, 40, 30, 0.05);
    --mt-shadow-lg:   0 20px 48px rgba(13, 28, 20, 0.24);
  }

  html{ font-size: 16px; }
  body{
    background: var(--mt-cream);
    color: var(--mt-ink);
    font-family: 'Inter', sans-serif;
    margin: 0;
  }

  /* ===== Layout Shell ===== */
  .mt-shell{
    display: flex;
    min-height: 100vh;
    background: var(--mt-cream);
  }

  /* ===== Sidebar ===== */
  .mt-sidebar{
    width: 272px;
    flex-shrink: 0;
    background: linear-gradient(180deg, var(--mt-forest) 0%, var(--mt-forest-deep) 100%);
    color: #DCE7DF;
    display: flex;
    flex-direction: column;
    position: sticky;
    top: 0;
    height: 100vh;
    padding: 18px 16px;
    border-right: 1px solid rgba(224, 180, 87, 0.16);
    box-shadow: 4px 0 24px rgba(13, 28, 20, 0.12);
    z-index: 60;
    transition: width .22s ease, padding .22s ease, transform .24s ease;
    overflow: visible;
  }
  .mt-sidebar::before{
    content: "";
    position: absolute;
    inset: 0;
    background-image:
      radial-gradient(circle at 85% 18%, rgba(224, 180, 87, 0.08) 0%, transparent 45%),
      radial-gradient(circle at 15% 78%, rgba(78, 120, 98, 0.18) 0%, transparent 50%);
    pointer-events: none;
  }

  /* Desktop collapse button on sidebar edge (like SIGAP) */
  .mt-collapse-btn{
    position: absolute;
    top: 38px;
    right: -13px;
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background: var(--mt-surface);
    border: 1px solid var(--mt-border);
    color: var(--mt-forest);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: var(--mt-shadow-sm);
    z-index: 65;
    transition: transform .2s ease, background .15s ease, color .15s ease;
  }
  .mt-collapse-btn:hover{
    background: var(--mt-gold-bg);
    border-color: var(--mt-gold-border);
    color: var(--mt-gold-dark);
  }
  .mt-collapse-btn svg{
    width: 14px;
    height: 14px;
    transition: transform .22s ease;
  }

  /* Collapsed desktop sidebar state */
  .mt-shell.sidebar-collapsed .mt-sidebar{
    width: 84px;
    padding: 18px 12px;
  }
  .mt-shell.sidebar-collapsed .mt-collapse-btn svg{
    transform: rotate(180deg);
  }
  .mt-shell.sidebar-collapsed .mt-brand-text,
  .mt-shell.sidebar-collapsed .mt-nav-label,
  .mt-shell.sidebar-collapsed .mt-nav-text,
  .mt-shell.sidebar-collapsed .mt-nav-badge,
  .mt-shell.sidebar-collapsed .mt-forest-card,
  .mt-shell.sidebar-collapsed .mt-user-info,
  .mt-shell.sidebar-collapsed .mt-user-chevron,
  .mt-shell.sidebar-collapsed .mt-sidebar-copy{
    display: none;
  }
  .mt-shell.sidebar-collapsed .mt-brand-card{
    padding: 10px;
    justify-content: center;
  }
  .mt-shell.sidebar-collapsed .mt-nav-item{
    justify-content: center;
    padding: 12px;
  }
  .mt-shell.sidebar-collapsed .mt-user-chip{
    justify-content: center;
    padding: 8px;
  }
  .mt-shell.sidebar-collapsed .um-account-menu{
    left: 12px;
    right: auto;
    min-width: 210px;
  }

  /* Identity card at top of sidebar */
  .mt-brand-card{
    position: relative;
    z-index: 1;
    background: var(--mt-cream-soft);
    border: 1px solid rgba(255,255,255,0.65);
    border-radius: 16px;
    padding: 14px 14px;
    display: flex;
    align-items: center;
    gap: 12px;
    box-shadow: 0 8px 20px rgba(10, 22, 16, 0.22);
    margin-bottom: 24px;
  }
  .mt-brand-logo{
    width: 42px;
    height: 42px;
    border-radius: 12px;
    background: linear-gradient(145deg, var(--mt-forest) 0%, var(--mt-forest-deep) 100%);
    border: 1.5px solid rgba(224, 180, 87, 0.45);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    box-shadow: inset 0 1px 0 rgba(255,255,255,0.12);
  }
  .mt-brand-logo svg{
    width: 24px;
    height: 24px;
  }
  .mt-brand-text{
    min-width: 0;
  }
  .mt-brand-title{
    font-family: 'Space Grotesk', sans-serif;
    font-size: 17px;
    font-weight: 700;
    color: var(--mt-forest-deep);
    letter-spacing: 0.03em;
    line-height: 1.15;
    display: flex;
    align-items: center;
    gap: 6px;
  }
  .mt-brand-dot{
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: var(--mt-gold);
    display: inline-block;
  }
  .mt-brand-sub{
    font-size: 11px;
    line-height: 1.35;
    color: var(--mt-ink-soft);
    margin-top: 3px;
    font-weight: 500;
  }

  /* Nav Group */
  .mt-nav-group{
    position: relative;
    z-index: 1;
    margin-bottom: 20px;
  }
  .mt-nav-label{
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    color: #93AE9D;
    padding: 0 10px;
    margin: 0 0 10px;
  }
  .mt-nav-item{
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 11px 13px;
    border-radius: 12px;
    text-decoration: none;
    color: #D7E5DC;
    font-size: 14px;
    font-weight: 600;
    transition: background .16s ease, color .16s ease, transform .14s ease;
    position: relative;
    margin-bottom: 4px;
  }
  .mt-nav-item svg{
    width: 19px;
    height: 19px;
    flex-shrink: 0;
  }
  .mt-nav-item:hover{
    background: rgba(255, 255, 255, 0.08);
    color: #FFFFFF;
  }
  .mt-nav-item.active{
    background: linear-gradient(135deg, rgba(78, 120, 98, 0.55) 0%, rgba(49, 86, 67, 0.85) 100%);
    color: #FFFFFF;
    border: 1px solid rgba(224, 180, 87, 0.34);
    box-shadow: 0 6px 16px rgba(10, 22, 16, 0.22);
  }
  .mt-nav-item.active::before{
    content: "";
    position: absolute;
    left: 0;
    top: 8px;
    bottom: 8px;
    width: 3.5px;
    border-radius: 0 4px 4px 0;
    background: var(--mt-gold-light);
  }
  .mt-nav-badge{
    margin-left: auto;
    font-size: 11px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 999px;
    background: rgba(224, 180, 87, 0.2);
    color: #F6DC9E;
    border: 1px solid rgba(224, 180, 87, 0.3);
  }

  /* Subtle forestry identity card in middle-bottom of sidebar */
  .mt-forest-card{
    position: relative;
    z-index: 1;
    margin-top: auto;
    margin-bottom: 14px;
    padding: 14px;
    border-radius: 14px;
    background: linear-gradient(155deg, rgba(255,255,255,0.06) 0%, rgba(255,255,255,0.02) 100%);
    border: 1px solid rgba(197, 215, 204, 0.14);
    overflow: hidden;
  }
  .mt-forest-card-top{
    display: flex;
    align-items: center;
    gap: 9px;
    margin-bottom: 6px;
  }
  .mt-forest-pill-icon{
    width: 28px;
    height: 28px;
    border-radius: 8px;
    background: rgba(224, 180, 87, 0.16);
    color: var(--mt-gold-light);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .mt-forest-pill-icon svg{ width: 15px; height: 15px; }
  .mt-forest-card strong{
    display: block;
    font-family: 'Space Grotesk', sans-serif;
    font-size: 12.5px;
    color: #F3EFE4;
    font-weight: 600;
  }
  .mt-forest-card span{
    display: block;
    font-size: 11.5px;
    color: #9FB7A8;
    line-height: 1.45;
  }

  /* Sidebar Footer: Admin Profile & Account Menu */
  .um-sidebar-foot{
    position: relative;
    z-index: 20;
    padding-top: 12px;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
  }
  .mt-user-chip{
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 10px 11px;
    border-radius: 13px;
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.1);
    cursor: pointer;
    transition: background .15s ease, border-color .15s ease;
    width: 100%;
    text-align: left;
  }
  .mt-user-chip:hover{
    background: rgba(255, 255, 255, 0.11);
    border-color: rgba(224, 180, 87, 0.32);
  }
  .mt-user-av{
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: linear-gradient(135deg, var(--mt-gold) 0%, var(--mt-gold-dark) 100%);
    color: #FFFFFF;
    font-family: 'Space Grotesk', sans-serif;
    font-weight: 700;
    font-size: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
  }
  .mt-user-info{
    min-width: 0;
    flex: 1;
  }
  .mt-user-info p{
    margin: 0;
    font-size: 13.5px;
    font-weight: 600;
    color: #FFFFFF;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .mt-user-info span{
    display: block;
    font-size: 11.5px;
    color: #A8BFB0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .mt-user-chevron{
    width: 16px;
    height: 16px;
    color: #A8BFB0;
    flex-shrink: 0;
  }
  .mt-sidebar-copy{
    margin: 10px 4px 0;
    font-size: 10.5px;
    color: #7D9988;
    text-align: center;
  }

  /* Account dropdown */
  .um-account-menu{
    display: none;
    position: absolute;
    bottom: calc(100% + 8px);
    left: 0;
    right: 0;
    background: var(--mt-cream-soft);
    border: 1px solid var(--mt-border);
    border-radius: 14px;
    box-shadow: var(--mt-shadow-lg);
    overflow: hidden;
    z-index: 30;
    padding: 6px;
  }
  .um-account-menu.open{ display: block; }
  .um-account-menu button,
  .um-account-menu a{
    display: flex;
    align-items: center;
    gap: 11px;
    width: 100%;
    padding: 10px 12px;
    border: none;
    background: none;
    border-radius: 9px;
    text-align: left;
    font-family: 'Inter', sans-serif;
    font-size: 13.5px;
    font-weight: 600;
    color: var(--mt-ink);
    cursor: pointer;
    text-decoration: none;
    transition: background .14s ease;
  }
  .um-account-menu button:hover,
  .um-account-menu a:hover{
    background: #FFFFFF;
  }
  .um-account-menu .menu-icon{
    width: 30px;
    height: 30px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .um-account-menu .menu-icon svg{ width: 15px; height: 15px; }
  .um-account-menu .icon-password{ background: var(--mt-gold-bg); color: var(--mt-gold-dark); }
  .um-account-menu .icon-logout{ background: var(--mt-danger-bg); color: var(--mt-danger); }
  .um-account-menu .logout-item{
    color: var(--mt-danger);
    margin-top: 4px;
    border-top: 1px solid var(--mt-border-soft);
    border-radius: 0 0 9px 9px;
    padding-top: 11px;
  }

  /* ===== Main Column & Clean Top Header ===== */
  .mt-main-wrap{
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
  }
  .mt-topbar{
    background: var(--mt-surface);
    border-bottom: 1px solid var(--mt-border);
    padding: 16px 32px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    position: sticky;
    top: 0;
    z-index: 40;
  }
  .mt-topbar-left{
    display: flex;
    align-items: center;
    gap: 14px;
    min-width: 0;
  }
  .mt-mobile-menu-btn{
    display: none;
    width: 40px;
    height: 40px;
    border-radius: 10px;
    border: 1px solid var(--mt-border);
    background: var(--mt-cream-soft);
    color: var(--mt-forest);
    align-items: center;
    justify-content: center;
    cursor: pointer;
    flex-shrink: 0;
  }
  .mt-mobile-menu-btn svg{ width: 20px; height: 20px; }
  .mt-topbar-title h1{
    font-family: 'Space Grotesk', sans-serif;
    font-size: 22px;
    font-weight: 700;
    margin: 0;
    color: var(--mt-forest-deep);
    line-height: 1.2;
  }
  .mt-topbar-title p{
    margin: 3px 0 0;
    font-size: 13px;
    color: var(--mt-ink-muted);
    line-height: 1.4;
  }
  .mt-topbar-right{
    display: flex;
    align-items: center;
    gap: 10px;
    flex-shrink: 0;
  }
  .mt-topbar-user{
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 6px 12px 6px 7px;
    border-radius: 999px;
    background: var(--mt-cream-soft);
    border: 1px solid var(--mt-border);
  }
  .mt-topbar-av{
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: var(--mt-forest);
    color: #FFFFFF;
    font-family: 'Space Grotesk', sans-serif;
    font-weight: 700;
    font-size: 12.5px;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .mt-topbar-user-meta{
    line-height: 1.25;
  }
  .mt-topbar-user-meta strong{
    display: block;
    font-size: 13px;
    color: var(--mt-ink);
    font-weight: 600;
  }
  .mt-topbar-user-meta span{
    display: block;
    font-size: 11px;
    color: var(--mt-ink-muted);
  }
  .mt-topbar-icon-btn{
    width: 38px;
    height: 38px;
    border-radius: 10px;
    border: 1px solid var(--mt-border);
    background: var(--mt-surface);
    color: var(--mt-ink-soft);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: background .15s ease, color .15s ease, border-color .15s ease;
  }
  .mt-topbar-icon-btn:hover{
    background: var(--mt-danger-bg);
    color: var(--mt-danger);
    border-color: var(--mt-admin-bd);
  }
  .mt-topbar-icon-btn svg{ width: 17px; height: 17px; }

  /* ===== Main Page Container ===== */
  .um-page{
    width: 100%;
    max-width: 1260px;
    margin: 0 auto;
    padding: 26px 32px 44px;
    box-sizing: border-box;
  }

  /* Alerts */
  .mt-alert{
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 13px 16px;
    border-radius: 12px;
    font-size: 13.5px;
    font-weight: 500;
    margin-bottom: 20px;
    border: 1px solid transparent;
  }
  .mt-alert-left{ display: flex; align-items: center; gap: 10px; }
  .mt-alert svg{ width: 18px; height: 18px; flex-shrink: 0; }
  .mt-alert.success{ background: var(--mt-ok-bg); color: var(--mt-ok); border-color: #B9DEC7; }
  .mt-alert.error{ background: var(--mt-danger-bg); color: var(--mt-danger); border-color: #ECC0BA; }
  .mt-alert-close{
    background: none;
    border: none;
    color: inherit;
    opacity: .65;
    cursor: pointer;
    font-size: 16px;
    padding: 2px 6px;
  }
  .mt-alert-close:hover{ opacity: 1; }

  /* ===== Stat Cards ===== */
  .um-stats{
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 24px;
  }
  .um-stat{
    background: var(--mt-surface);
    border: 1px solid var(--mt-border);
    border-radius: 16px;
    padding: 18px 20px;
    box-shadow: var(--mt-shadow-sm);
    position: relative;
    overflow: hidden;
    transition: transform .15s ease, box-shadow .15s ease;
  }
  .um-stat:hover{
    transform: translateY(-2px);
    box-shadow: var(--mt-shadow-md);
  }
  .um-stat::before{
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3.5px;
  }
  .um-stat.forest::before{ background: var(--mt-forest); }
  .um-stat.gold::before{ background: var(--mt-gold); }
  .um-stat.sage::before{ background: var(--mt-sage); }
  .um-stat.terracotta::before{ background: var(--mt-admin); }

  .um-stat-top{
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 12px;
  }
  .um-stat .label{
    font-size: 13px;
    font-weight: 600;
    color: var(--mt-ink-soft);
    margin: 0;
  }
  .um-stat-icon{
    width: 38px;
    height: 38px;
    border-radius: 11px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .um-stat-icon svg{ width: 19px; height: 19px; }
  .um-stat.forest .um-stat-icon{ background: var(--mt-sage-soft); color: var(--mt-forest); }
  .um-stat.gold .um-stat-icon{ background: var(--mt-gold-bg); color: var(--mt-gold-dark); }
  .um-stat.sage .um-stat-icon{ background: var(--mt-asper-bg); color: var(--mt-asper); }
  .um-stat.terracotta .um-stat-icon{ background: var(--mt-admin-bg); color: var(--mt-admin); }

  .um-stat-mid{
    display: flex;
    align-items: baseline;
    gap: 8px;
  }
  .um-stat .num{
    font-family: 'Space Grotesk', sans-serif;
    font-size: 30px;
    font-weight: 700;
    color: var(--mt-forest-deep);
    line-height: 1;
  }
  .um-stat .sub-total{
    font-size: 12px;
    color: var(--mt-ink-muted);
    font-weight: 500;
  }
  .um-stat .pill{
    display: inline-flex;
    align-items: center;
    gap: 5px;
    margin-top: 12px;
    border-radius: 999px;
    padding: 4px 10px;
    font-size: 11.5px;
    font-weight: 600;
    background: var(--mt-cream-soft);
    color: var(--mt-ink-soft);
    border: 1px solid var(--mt-border-soft);
  }
  .um-stat.forest .pill{ background: var(--mt-ok-bg); color: var(--mt-ok); border-color: #C7E6D3; }
  .um-stat.gold .pill{ background: var(--mt-gold-bg); color: var(--mt-gold-dark); border-color: var(--mt-gold-border); }
  .um-stat.sage .pill{ background: var(--mt-asper-bg); color: var(--mt-asper); border-color: var(--mt-asper-bd); }
  .um-stat.terracotta .pill{ background: var(--mt-admin-bg); color: var(--mt-admin); border-color: var(--mt-admin-bd); }

  /* ===== Role Tabs ===== */
  .um-tabs-wrap{
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 18px;
    gap: 12px;
    flex-wrap: wrap;
  }
  .um-tabs{
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px;
    background: #EAE4D4;
    border: 1px solid var(--mt-border);
    border-radius: 14px;
    overflow-x: auto;
    max-width: 100%;
    scrollbar-width: none;
  }
  .um-tabs::-webkit-scrollbar{ display: none; }
  .um-tab{
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 16px;
    white-space: nowrap;
    font-family: 'Space Grotesk', sans-serif;
    font-weight: 600;
    font-size: 13.5px;
    border: 1px solid transparent;
    border-radius: 10px;
    cursor: pointer;
    background: transparent;
    color: var(--mt-ink-soft);
    transition: all .15s ease;
  }
  .um-tab:hover{
    background: rgba(255, 255, 255, 0.55);
    color: var(--mt-forest-deep);
  }
  .um-tab.active{
    background: var(--mt-forest);
    color: #FFFFFF;
    border-color: rgba(224, 180, 87, 0.35);
    box-shadow: 0 3px 10px rgba(19, 40, 30, 0.2);
  }
  .um-tab-dot{
    width: 8px;
    height: 8px;
    border-radius: 50%;
    flex-shrink: 0;
  }
  .um-tab-count{
    font-family: 'JetBrains Mono', monospace;
    font-size: 11.5px;
    font-weight: 600;
    padding: 2px 7px;
    border-radius: 999px;
    background: rgba(19, 40, 30, 0.08);
    color: var(--mt-ink-soft);
  }
  .um-tab.active .um-tab-count{
    background: rgba(224, 180, 87, 0.24);
    color: #FCE6B0;
  }

  /* ===== Main Table Panel (SIGAP-inspired clean white container) ===== */
  .um-tab-panel{ display: none; }
  .um-tab-panel.active{ display: block; }

  .um-panel{
    background: var(--mt-surface);
    border: 1px solid var(--mt-border);
    border-radius: 18px;
    box-shadow: var(--mt-shadow-sm);
    overflow: hidden;
  }
  .um-panel-head{
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    padding: 20px 24px;
    border-bottom: 1px solid var(--mt-border-soft);
    background: linear-gradient(180deg, #FFFFFF 0%, var(--mt-cream-card) 100%);
  }
  .um-panel-title-wrap{
    display: flex;
    align-items: center;
    gap: 12px;
  }
  .um-panel-badge-icon{
    width: 38px;
    height: 38px;
    border-radius: 11px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .um-panel-badge-icon svg{ width: 18px; height: 18px; }
  .badge-admin{ background: var(--mt-admin-bg); color: var(--mt-admin); border: 1px solid var(--mt-admin-bd); }
  .badge-kph{ background: var(--mt-kph-bg); color: var(--mt-kph); border: 1px solid var(--mt-kph-bd); }
  .badge-asper{ background: var(--mt-asper-bg); color: var(--mt-asper); border: 1px solid var(--mt-asper-bd); }
  .badge-krph{ background: var(--mt-krph-bg); color: var(--mt-krph); border: 1px solid var(--mt-krph-bd); }
  .badge-mandor{ background: var(--mt-mandor-bg); color: var(--mt-mandor); border: 1px solid var(--mt-mandor-bd); }

  .um-panel-head h3{
    font-family: 'Space Grotesk', sans-serif;
    font-size: 17px;
    font-weight: 700;
    margin: 0;
    color: var(--mt-forest-deep);
  }
  .um-panel-sub{
    font-size: 12.5px;
    color: var(--mt-ink-muted);
    margin: 2px 0 0;
  }

  .um-panel-head-right{
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
  }

  /* Search & Filter Inputs */
  .um-search{
    position: relative;
    display: inline-flex;
    align-items: center;
  }
  .um-search .um-search-icon{
    position: absolute;
    left: 13px;
    top: 50%;
    transform: translateY(-50%);
    width: 15px;
    height: 15px;
    color: var(--mt-ink-muted);
    pointer-events: none;
  }
  .um-search input,
  .um-filter-select{
    height: 40px;
    min-height: 40px;
    border: 1px solid var(--mt-border);
    border-radius: 10px;
    padding: 0 34px 0 38px;
    font-family: 'Inter', sans-serif;
    font-size: 13.5px;
    font-weight: 500;
    background: var(--mt-cream-soft);
    color: var(--mt-ink);
    width: 245px;
    box-sizing: border-box;
    transition: border-color .15s ease, background .15s ease, box-shadow .15s ease;
  }
  .um-search input::placeholder{ color: var(--mt-ink-muted); font-weight: 400; }
  .um-search input:focus,
  .um-filter-select:focus{
    outline: none;
    border-color: var(--mt-gold);
    background: #FFFFFF;
    box-shadow: 0 0 0 3px rgba(197, 144, 41, 0.14);
  }
  .um-search-clear{
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    width: 20px;
    height: 20px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: var(--mt-ink-muted);
    text-decoration: none;
    font-size: 12px;
    background: rgba(19, 40, 30, 0.06);
  }
  .um-search-clear:hover{
    background: rgba(19, 40, 30, 0.12);
    color: var(--mt-ink);
  }

  .um-filter-wrap{
    position: relative;
    display: inline-flex;
    align-items: center;
  }
  .um-filter-wrap svg{
    position: absolute;
    left: 12px;
    width: 15px;
    height: 15px;
    color: var(--mt-ink-muted);
    pointer-events: none;
  }
  .um-filter-select{
    width: 200px;
    padding: 0 30px 0 34px;
    cursor: pointer;
    appearance: none;
    background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="%234A5B51" stroke-width="2.2"><polyline points="6 9 12 15 18 9"/></svg>');
    background-repeat: no-repeat;
    background-position: right 11px center;
  }

  /* Primary Add Button */
  .um-btn-tambah{
    display: inline-flex;
    align-items: center;
    gap: 8px;
    height: 40px;
    background: linear-gradient(135deg, var(--mt-forest) 0%, var(--mt-forest-mid) 100%);
    color: #FFFFFF;
    border: 1px solid rgba(224, 180, 87, 0.35);
    border-radius: 10px;
    padding: 0 18px;
    font-family: 'Inter', sans-serif;
    font-weight: 600;
    font-size: 13.5px;
    cursor: pointer;
    white-space: nowrap;
    box-shadow: 0 3px 10px rgba(19, 40, 30, 0.18);
    transition: transform .12s ease, box-shadow .15s ease, background .15s ease;
  }
  .um-btn-tambah svg{
    width: 16px;
    height: 16px;
    color: var(--mt-gold-light);
    flex-shrink: 0;
  }
  .um-btn-tambah:hover{
    background: linear-gradient(135deg, var(--mt-forest-mid) 0%, var(--mt-forest) 100%);
    box-shadow: 0 6px 16px rgba(19, 40, 30, 0.24);
    transform: translateY(-1px);
  }

  /* ===== Table ===== */
  .um-table-wrap{
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
  }
  table.um-table{
    width: 100%;
    border-collapse: collapse;
    min-width: 680px;
  }
  table.um-table thead th{
    text-align: left;
    font-family: 'Inter', sans-serif;
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--mt-ink-muted);
    background: var(--mt-cream-soft);
    padding: 13px 20px;
    border-bottom: 1px solid var(--mt-border);
    white-space: nowrap;
  }
  table.um-table thead th:last-child{
    text-align: right;
    width: 168px;
  }
  table.um-table tbody td{
    padding: 14px 20px;
    border-bottom: 1px solid var(--mt-border-soft);
    font-size: 14px;
    color: var(--mt-ink);
    vertical-align: middle;
  }
  table.um-table tbody tr{
    transition: background .12s ease;
  }
  table.um-table tbody tr:hover{
    background: var(--mt-cream-card);
  }
  table.um-table tbody tr:last-child td{
    border-bottom: none;
  }

  .um-user{
    display: flex;
    align-items: center;
    gap: 12px;
  }
  .um-avatar{
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #FFFFFF;
    font-family: 'Space Grotesk', sans-serif;
    font-weight: 700;
    font-size: 12.5px;
    flex-shrink: 0;
    letter-spacing: 0.02em;
  }
  .um-user-name{
    font-weight: 600;
    color: var(--mt-forest-deep);
    font-size: 14px;
  }
  .um-username{
    font-family: 'JetBrains Mono', monospace;
    font-size: 12.5px;
    color: var(--mt-ink-soft);
    background: var(--mt-cream-soft);
    border: 1px solid var(--mt-border-soft);
    padding: 3px 9px;
    border-radius: 7px;
    display: inline-block;
  }

  .um-role-badge{
    display: inline-flex;
    align-items: center;
    padding: 4px 11px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
    border: 1px solid transparent;
  }
  .um-role-ADMIN{ background: var(--mt-admin-bg); color: var(--mt-admin); border-color: var(--mt-admin-bd); }
  .um-role-KPH{ background: var(--mt-kph-bg); color: var(--mt-kph); border-color: var(--mt-kph-bd); }
  .um-role-ASPER{ background: var(--mt-asper-bg); color: var(--mt-asper); border-color: var(--mt-asper-bd); }
  .um-role-KRPH{ background: var(--mt-krph-bg); color: var(--mt-krph); border-color: var(--mt-krph-bd); }

  .um-wilayah{
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-size: 13.5px;
    color: var(--mt-ink-soft);
    font-weight: 500;
  }
  .um-wilayah-dot{
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: var(--mt-sage);
    flex-shrink: 0;
  }
  .um-wilayah-empty{
    color: #AAB5AE;
    font-size: 13.5px;
  }

  .um-status{
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 11px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
  }
  .um-status::before{
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
  }
  .um-status.on{ background: var(--mt-ok-bg); color: var(--mt-ok); }
  .um-status.on::before{ background: var(--mt-ok); }
  .um-status.off{ background: var(--mt-warn-bg); color: var(--mt-warn); }
  .um-status.off::before{ background: var(--mt-warn); }

  .um-actions{
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 8px;
  }
  .um-btn-edit,
  .um-btn-del{
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    height: 33px;
    padding: 0 12px;
    border-radius: 8px;
    font-family: 'Inter', sans-serif;
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
    transition: all .14s ease;
  }
  .um-btn-edit svg,
  .um-btn-del svg{ width: 13.5px; height: 13.5px; flex-shrink: 0; }
  .um-btn-edit{
    background: var(--mt-sage-soft);
    color: var(--mt-forest);
    border: 1px solid var(--mt-sage-border);
  }
  .um-btn-edit:hover{
    background: var(--mt-forest);
    color: #FFFFFF;
    border-color: var(--mt-forest);
  }
  .um-btn-del{
    background: var(--mt-danger-bg);
    color: var(--mt-danger);
    border: 1px solid var(--mt-admin-bd);
  }
  .um-btn-del:hover{
    background: var(--mt-danger);
    color: #FFFFFF;
    border-color: var(--mt-danger);
  }

  /* Empty state */
  .um-empty{
    padding: 46px 24px;
    text-align: center;
    color: var(--mt-ink-muted);
  }
  .um-empty-icon{
    width: 48px;
    height: 48px;
    border-radius: 14px;
    background: var(--mt-cream-soft);
    border: 1px solid var(--mt-border);
    color: var(--mt-ink-muted);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 12px;
  }
  .um-empty-icon svg{ width: 22px; height: 22px; }
  .um-empty p{ margin: 0; font-size: 14px; font-weight: 500; color: var(--mt-ink-soft); }
  .um-empty small{ display: block; margin-top: 4px; font-size: 12.5px; color: var(--mt-ink-muted); }

  /* Pagination */
  .um-pagination{
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    padding: 15px 24px;
    border-top: 1px solid var(--mt-border-soft);
    background: var(--mt-cream-card);
  }
  .um-pagination .info{ font-size: 13px; color: var(--mt-ink-muted); font-weight: 500; }
  .um-page-btns{ display: flex; gap: 8px; }
  .um-btn-page{
    display: inline-flex;
    align-items: center;
    gap: 5px;
    border: 1px solid var(--mt-border);
    border-radius: 9px;
    padding: 7px 14px;
    font-size: 13px;
    font-weight: 600;
    color: var(--mt-forest);
    text-decoration: none;
    background: #FFFFFF;
    transition: background .14s ease, border-color .14s ease;
  }
  .um-btn-page:hover:not(.disabled){
    background: var(--mt-sage-soft);
    border-color: var(--mt-sage-border);
  }
  .um-btn-page.disabled{
    color: #AAB5AE;
    cursor: not-allowed;
    background: var(--mt-cream-soft);
  }

  /* ===== Modals ===== */
  .um-modal-overlay{
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(16, 33, 24, 0.56);
    backdrop-filter: blur(2px);
    z-index: 1000;
    align-items: flex-start;
    justify-content: center;
    padding: 48px 18px;
    overflow-y: auto;
  }
  .um-modal-overlay.open{ display: flex; }
  .um-modal{
    background: var(--mt-surface);
    border: 1px solid var(--mt-border);
    border-radius: 18px;
    max-width: 470px;
    width: 100%;
    padding: 26px 28px;
    box-shadow: var(--mt-shadow-lg);
    position: relative;
  }
  .um-modal h3{
    font-family: 'Space Grotesk', sans-serif;
    margin: 0 0 4px;
    font-size: 20px;
    color: var(--mt-forest-deep);
  }
  .um-modal .sub{
    color: var(--mt-ink-muted);
    font-size: 13px;
    margin: 0 0 20px;
  }
  .um-modal .field{ margin-bottom: 14px; }
  .um-modal .field label{
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: var(--mt-ink);
    margin-bottom: 6px;
  }
  .um-modal .field input[type=text],
  .um-modal .field input[type=password],
  .um-modal .field select{
    width: 100%;
    min-height: 42px;
    border: 1px solid var(--mt-border);
    border-radius: 10px;
    padding: 9px 13px;
    font-family: 'Inter', sans-serif;
    font-size: 14px;
    background: var(--mt-cream-soft);
    color: var(--mt-ink);
    box-sizing: border-box;
    transition: border-color .15s ease, background .15s ease, box-shadow .15s ease;
  }
  .um-modal .field input[type=text]:focus,
  .um-modal .field input[type=password]:focus,
  .um-modal .field select:focus{
    outline: none;
    border-color: var(--mt-gold);
    background: #FFFFFF;
    box-shadow: 0 0 0 3px rgba(197, 144, 41, 0.14);
  }
  .um-role-readonly{
    padding: 10px 13px;
    background: var(--mt-gold-bg);
    border: 1px solid var(--mt-gold-border);
    border-radius: 10px;
    font-size: 13.5px;
    font-weight: 700;
    color: var(--mt-gold-dark);
  }
  .um-checkbox-label{
    display: inline-flex !important;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    font-weight: 600 !important;
    margin-bottom: 0 !important;
  }
  .um-checkbox-label input[type=checkbox]{
    width: 16px !important;
    height: 16px !important;
    min-height: 16px !important;
    accent-color: var(--mt-forest);
    margin: 0;
  }
  .um-modal-actions{
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 22px;
    padding-top: 16px;
    border-top: 1px solid var(--mt-border-soft);
  }
  .um-btn-cancel{
    background: var(--mt-cream-soft);
    border: 1px solid var(--mt-border);
    border-radius: 10px;
    padding: 10px 18px;
    cursor: pointer;
    font-family: 'Inter', sans-serif;
    font-size: 13.5px;
    font-weight: 600;
    color: var(--mt-ink-soft);
  }
  .um-btn-cancel:hover{ background: #EAE4D4; }
  .um-btn-save{
    background: linear-gradient(135deg, var(--mt-forest) 0%, var(--mt-forest-mid) 100%);
    color: #FFFFFF;
    border: 1px solid rgba(224, 180, 87, 0.35);
    border-radius: 10px;
    padding: 10px 22px;
    font-family: 'Inter', sans-serif;
    font-weight: 600;
    cursor: pointer;
    font-size: 13.5px;
  }
  .um-btn-save:hover{
    background: var(--mt-forest-deep);
  }
  .um-close-x{
    position: absolute;
    top: 16px;
    right: 16px;
    width: 32px;
    height: 32px;
    border-radius: 9px;
    border: 1px solid var(--mt-border-soft);
    background: var(--mt-cream-soft);
    font-size: 15px;
    cursor: pointer;
    color: var(--mt-ink-muted);
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .um-close-x:hover{
    background: var(--mt-border-soft);
    color: var(--mt-ink);
  }

  /* ===== Mobile Backdrop & Responsive Breakpoints ===== */
  .mt-sidebar-backdrop{
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(13, 28, 20, 0.5);
    z-index: 55;
  }
  .mt-sidebar-backdrop.open{ display: block; }

  @media (max-width: 1150px){
    .um-stats{ grid-template-columns: repeat(2, minmax(0, 1fr)); }
  }
  @media (max-width: 960px){
    .mt-sidebar{
      position: fixed;
      left: 0;
      top: 0;
      bottom: 0;
      transform: translateX(-100%);
      width: 272px !important;
    }
    .mt-sidebar.mobile-open{
      transform: translateX(0);
    }
    .mt-collapse-btn{ display: none; }
    .mt-mobile-menu-btn{ display: inline-flex; }
    .mt-topbar{ padding: 14px 18px; }
    .um-page{ padding: 20px 18px 36px; }
    .mt-topbar-user-meta{ display: none; }
    .mt-topbar-user{ padding: 4px; }
  }
  @media (max-width: 680px){
    .um-panel-head{ padding: 16px 18px; }
    .um-panel-head-right{ width: 100%; }
    .um-search, .um-search input, .um-filter-wrap, .um-filter-select{ width: 100%; }
    .um-btn-tambah{ width: 100%; justify-content: center; }
    .um-pagination{ padding: 14px 18px; }
  }
  @media (max-width: 520px){
    .um-stats{ grid-template-columns: 1fr; }
    .mt-topbar-title p{ display: none; }
  }
</style>
</head>
<body>

@php
  $userNama = auth()->user()->nama ?? 'Admin';
  $userRole = auth()->user()->role ?? 'ADMIN';
  $userInitials = collect(explode(' ', trim($userNama)))
    ->filter()
    ->map(fn($w) => mb_substr($w, 0, 1))
    ->take(2)
    ->implode('');
  if ($userInitials === '') {
    $userInitials = 'AD';
  }
@endphp

<div class="mt-shell" id="mtShell">
  <div class="mt-sidebar-backdrop" id="sidebarBackdrop" onclick="mtCloseMobileSidebar()"></div>

  <!-- ===== Sidebar (SIGAP-inspired structure, MONTALA forestry identity) ===== -->
  <aside class="mt-sidebar" id="mtSidebar">
    <button type="button" class="mt-collapse-btn" onclick="mtToggleDesktopSidebar()" title="Perkecil / perluas sidebar" aria-label="Toggle sidebar">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
    </button>

    <!-- Card Identitas di Bagian Atas -->
    <div class="mt-brand-card">
      <div class="mt-brand-logo" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none">
          <path d="M12 2.5L5.5 11.5H9.5L6.5 17.5H17.5L14.5 11.5H18.5L12 2.5Z" fill="#E0B457"/>
          <rect x="11" y="17.5" width="2" height="4" rx="1" fill="#FAF8F2"/>
        </svg>
      </div>
      <div class="mt-brand-text">
        <div class="mt-brand-title">MONTALA <span class="mt-brand-dot"></span></div>
        <div class="mt-brand-sub">Monitoring Naik Talang · KPH Kediri</div>
      </div>
    </div>

    <!-- Menu Utama -->
    <div class="mt-nav-group">
      <p class="mt-nav-label">Menu Utama</p>
      <a href="{{ route('admin.users.index') }}" class="mt-nav-item active" title="Manajemen User">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
          <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
          <circle cx="9" cy="7" r="4"/>
          <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
          <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
        </svg>
        <span class="mt-nav-text">Manajemen User</span>
        <span class="mt-nav-badge">{{ $totalAkun }}</span>
      </a>
    </div>

    <!-- Info Kesatuan Kehutanan -->
    <div class="mt-forest-card">
      <div class="mt-forest-card-top">
        <div class="mt-forest-pill-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 22v-7"/>
            <path d="M9 22h6"/>
            <path d="M12 3L5 12h4l-2 5h10l-2-5h4L12 3z"/>
          </svg>
        </div>
        <div>
          <strong>Perum Perhutani</strong>
          <span>KPH Kediri · Administrasi Sistem</span>
        </div>
      </div>
    </div>

    <!-- Profil Admin di Bagian Bawah -->
    <div class="um-sidebar-foot">
      <div class="um-account-menu" id="accountMenu">
        <button type="button" onclick="umOpenChangePassword()">
          <span class="menu-icon icon-password">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
          </span>
          Ubah Password
        </button>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="logout-item">
            <span class="menu-icon icon-logout">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            </span>
            Logout
          </button>
        </form>
      </div>

      <button type="button" class="mt-user-chip" onclick="umToggleAccountMenu()" title="Menu akun admin">
        <div class="mt-user-av">{{ strtoupper($userInitials) }}</div>
        <div class="mt-user-info">
          <p>{{ $userNama }}</p>
          <span>{{ $userRole }} · Kelola akun</span>
        </div>
        <svg class="mt-user-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="18 15 12 9 6 15"/></svg>
      </button>
      <p class="mt-sidebar-copy">© {{ date('Y') }} MONTALA · KPH Kediri</p>
    </div>
  </aside>

  <!-- ===== Main Content Column ===== -->
  <div class="mt-main-wrap">

    <!-- Clean Top Header -->
    <header class="mt-topbar">
      <div class="mt-topbar-left">
        <button type="button" class="mt-mobile-menu-btn" onclick="mtOpenMobileSidebar()" aria-label="Buka menu navigasi">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
        <div class="mt-topbar-title">
          <h1>Manajemen User</h1>
          <p>Kelola akun Admin, KPH, Asper, KRPH, dan Mandor pada sistem MONTALA</p>
        </div>
      </div>

      <div class="mt-topbar-right">
        <div class="mt-topbar-user">
          <div class="mt-topbar-av">{{ strtoupper($userInitials) }}</div>
          <div class="mt-topbar-user-meta">
            <strong>{{ $userNama }}</strong>
            <span>Administrator Sistem</span>
          </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" style="margin:0;">
          @csrf
          <button type="submit" class="mt-topbar-icon-btn" title="Keluar dari sistem" aria-label="Logout">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
          </button>
        </form>
      </div>
    </header>

    <main class="um-page">

      @if (session('status'))
        <div class="mt-alert success" id="alertStatus">
          <div class="mt-alert-left">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            <span>{{ session('status') }}</span>
          </div>
          <button type="button" class="mt-alert-close" onclick="this.closest('.mt-alert').remove()" aria-label="Tutup">✕</button>
        </div>
      @endif

      @if ($errors->any())
        <div class="mt-alert error" id="alertError">
          <div class="mt-alert-left">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <span>{{ $errors->first() }}</span>
          </div>
          <button type="button" class="mt-alert-close" onclick="this.closest('.mt-alert').remove()" aria-label="Tutup">✕</button>
        </div>
      @endif

      <!-- ===== Stat Cards ===== -->
      <div class="um-stats">
        <div class="um-stat forest">
          <div class="um-stat-top">
            <p class="label">Akun Aktif</p>
            <div class="um-stat-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            </div>
          </div>
          <div class="um-stat-mid">
            <div class="num">{{ $akunAktif }}</div>
            <span class="sub-total">/ {{ $totalAkun }} total</span>
          </div>
          <span class="pill">Dapat login</span>
        </div>

        <div class="um-stat gold">
          <div class="um-stat-top">
            <p class="label">KRPH</p>
            <div class="um-stat-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            </div>
          </div>
          <div class="um-stat-mid">
            <div class="num">{{ $totalKrph }}</div>
          </div>
          <span class="pill">Input data lapangan</span>
        </div>

        <div class="um-stat sage">
          <div class="um-stat-top">
            <p class="label">Asper</p>
            <div class="um-stat-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
            </div>
          </div>
          <div class="um-stat-mid">
            <div class="num">{{ $totalAsper }}</div>
          </div>
          <span class="pill">Monitoring BKPH</span>
        </div>

        <div class="um-stat terracotta">
          <div class="um-stat-top">
            <p class="label">KPH &amp; Admin</p>
            <div class="um-stat-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            </div>
          </div>
          <div class="um-stat-mid">
            <div class="num">{{ $totalKphAdmin }}</div>
          </div>
          <span class="pill">Akses manajerial</span>
        </div>
      </div>

      <!-- ===== Role Tabs ===== -->
      <div class="um-tabs-wrap">
        <div class="um-tabs" role="tablist">
          <button type="button" class="um-tab active" data-tab="admin" onclick="umSwitchTab('admin')">
            <span class="um-tab-dot" style="background:var(--mt-admin);"></span>
            Admin
            <span class="um-tab-count">{{ $adminUsers->total() }}</span>
          </button>
          <button type="button" class="um-tab" data-tab="kph" onclick="umSwitchTab('kph')">
            <span class="um-tab-dot" style="background:var(--mt-kph);"></span>
            KPH
            <span class="um-tab-count">{{ $kphUsers->total() }}</span>
          </button>
          <button type="button" class="um-tab" data-tab="asper" onclick="umSwitchTab('asper')">
            <span class="um-tab-dot" style="background:var(--mt-asper);"></span>
            Asper
            <span class="um-tab-count">{{ $asperUsers->total() }}</span>
          </button>
          <button type="button" class="um-tab" data-tab="krph" onclick="umSwitchTab('krph')">
            <span class="um-tab-dot" style="background:var(--mt-krph);"></span>
            KRPH
            <span class="um-tab-count">{{ $krphUsers->total() }}</span>
          </button>
          <button type="button" class="um-tab" data-tab="mandor" onclick="umSwitchTab('mandor')">
            <span class="um-tab-dot" style="background:var(--mt-mandor);"></span>
            Mandor
            <span class="um-tab-count">{{ $mandorList->count() }}</span>
          </button>
        </div>
      </div>

      <!-- ===== Tab: Admin ===== -->
      <div class="um-tab-panel active" id="um-panel-admin">
        <div class="um-panel">
          <div class="um-panel-head">
            <div class="um-panel-title-wrap">
              <div class="um-panel-badge-icon badge-admin">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
              </div>
              <div>
                <h3>Daftar Admin</h3>
                <p class="um-panel-sub">{{ $adminUsers->total() }} akun terdaftar pada peran Admin</p>
              </div>
            </div>
            <div class="um-panel-head-right">
              <form method="GET">
                <input type="hidden" name="tab" value="admin">
                <div class="um-search">
                  <svg class="um-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                  <input type="text" name="q_admin" value="{{ request('q_admin') }}" placeholder="Cari nama atau username...">
                  @if (request('q_admin'))
                    <a href="{{ route('admin.users.index', ['tab' => 'admin']) }}" class="um-search-clear" title="Hapus pencarian">✕</a>
                  @endif
                </div>
              </form>
              <button type="button" class="um-btn-tambah" onclick="umOpenCreate('ADMIN')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Tambah Admin
              </button>
            </div>
          </div>

          <div class="um-table-wrap">
            <table class="um-table">
              <thead>
                <tr><th>Nama</th><th>Username</th><th>Peran</th><th>Wilayah</th><th>Status</th><th>Aksi</th></tr>
              </thead>
              <tbody>
                @forelse ($adminUsers as $u)
                @php $initials = collect(explode(' ', $u->nama))->filter()->map(fn($w) => mb_substr($w,0,1))->take(2)->implode(''); @endphp
                <tr>
                  <td>
                    <div class="um-user">
                      <div class="um-avatar" style="background:var(--mt-admin);">{{ strtoupper($initials ?: 'AD') }}</div>
                      <span class="um-user-name">{{ $u->nama }}</span>
                    </div>
                  </td>
                  <td><span class="um-username">{{ $u->username }}</span></td>
                  <td><span class="um-role-badge um-role-ADMIN">Admin</span></td>
                  <td><span class="um-wilayah-empty">—</span></td>
                  <td><span class="um-status {{ $u->status_aktif ? 'on' : 'off' }}">{{ $u->status_aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                  <td>
                    <div class="um-actions">
                      <button type="button" class="um-btn-edit"
                        onclick="umOpenEdit({ id: {{ $u->id_user }}, nama: {{ Js::from($u->nama) }}, username: {{ Js::from($u->username) }}, role: 'ADMIN', id_rph: null, id_bkph: null, status_aktif: {{ $u->status_aktif ? 'true' : 'false' }} })">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        Edit
                      </button>
                      @if ($u->id_user !== auth()->id())
                      <form method="POST" action="{{ route('admin.users.destroy', $u->id_user) }}" onsubmit="return confirm('Hapus user ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="um-btn-del">
                          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
                          Hapus
                        </button>
                      </form>
                      @endif
                    </div>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="6">
                    <div class="um-empty">
                      <div class="um-empty-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></div>
                      <p>Tidak ada admin ditemukan.</p>
                      <small>Coba ubah kata kunci pencarian atau tambah akun baru.</small>
                    </div>
                  </td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>

          @if ($adminUsers->hasPages())
          <div class="um-pagination">
            <span class="info">Halaman {{ $adminUsers->currentPage() }} dari {{ $adminUsers->lastPage() }} · {{ $adminUsers->total() }} admin</span>
            <div class="um-page-btns">
              @if ($adminUsers->onFirstPage())
                <span class="um-btn-page disabled">‹ Sebelumnya</span>
              @else
                <a href="{{ $adminUsers->appends(['tab' => 'admin'])->previousPageUrl() }}" class="um-btn-page">‹ Sebelumnya</a>
              @endif
              @if ($adminUsers->hasMorePages())
                <a href="{{ $adminUsers->appends(['tab' => 'admin'])->nextPageUrl() }}" class="um-btn-page">Selanjutnya ›</a>
              @else
                <span class="um-btn-page disabled">Selanjutnya ›</span>
              @endif
            </div>
          </div>
          @endif
        </div>
      </div>

      <!-- ===== Tab: KPH ===== -->
      <div class="um-tab-panel" id="um-panel-kph">
        <div class="um-panel">
          <div class="um-panel-head">
            <div class="um-panel-title-wrap">
              <div class="um-panel-badge-icon badge-kph">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
              </div>
              <div>
                <h3>Daftar KPH</h3>
                <p class="um-panel-sub">{{ $kphUsers->total() }} akun terdaftar pada peran KPH</p>
              </div>
            </div>
            <div class="um-panel-head-right">
              <form method="GET">
                <input type="hidden" name="tab" value="kph">
                <div class="um-search">
                  <svg class="um-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                  <input type="text" name="q_kph" value="{{ request('q_kph') }}" placeholder="Cari nama atau username...">
                  @if (request('q_kph'))
                    <a href="{{ route('admin.users.index', ['tab' => 'kph']) }}" class="um-search-clear" title="Hapus pencarian">✕</a>
                  @endif
                </div>
              </form>
              <button type="button" class="um-btn-tambah" onclick="umOpenCreate('KPH')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Tambah KPH
              </button>
            </div>
          </div>

          <div class="um-table-wrap">
            <table class="um-table">
              <thead>
                <tr><th>Nama</th><th>Username</th><th>Peran</th><th>Wilayah</th><th>Status</th><th>Aksi</th></tr>
              </thead>
              <tbody>
                @forelse ($kphUsers as $u)
                @php $initials = collect(explode(' ', $u->nama))->filter()->map(fn($w) => mb_substr($w,0,1))->take(2)->implode(''); @endphp
                <tr>
                  <td>
                    <div class="um-user">
                      <div class="um-avatar" style="background:var(--mt-kph);">{{ strtoupper($initials ?: 'KP') }}</div>
                      <span class="um-user-name">{{ $u->nama }}</span>
                    </div>
                  </td>
                  <td><span class="um-username">{{ $u->username }}</span></td>
                  <td><span class="um-role-badge um-role-KPH">KPH</span></td>
                  <td><span class="um-wilayah-empty">—</span></td>
                  <td><span class="um-status {{ $u->status_aktif ? 'on' : 'off' }}">{{ $u->status_aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                  <td>
                    <div class="um-actions">
                      <button type="button" class="um-btn-edit"
                        onclick="umOpenEdit({ id: {{ $u->id_user }}, nama: {{ Js::from($u->nama) }}, username: {{ Js::from($u->username) }}, role: 'KPH', id_rph: null, id_bkph: null, status_aktif: {{ $u->status_aktif ? 'true' : 'false' }} })">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        Edit
                      </button>
                      <form method="POST" action="{{ route('admin.users.destroy', $u->id_user) }}" onsubmit="return confirm('Hapus user ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="um-btn-del">
                          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
                          Hapus
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="6">
                    <div class="um-empty">
                      <div class="um-empty-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></div>
                      <p>Tidak ada KPH ditemukan.</p>
                      <small>Coba ubah kata kunci pencarian atau tambah akun baru.</small>
                    </div>
                  </td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>

          @if ($kphUsers->hasPages())
          <div class="um-pagination">
            <span class="info">Halaman {{ $kphUsers->currentPage() }} dari {{ $kphUsers->lastPage() }} · {{ $kphUsers->total() }} KPH</span>
            <div class="um-page-btns">
              @if ($kphUsers->onFirstPage())
                <span class="um-btn-page disabled">‹ Sebelumnya</span>
              @else
                <a href="{{ $kphUsers->appends(['tab' => 'kph'])->previousPageUrl() }}" class="um-btn-page">‹ Sebelumnya</a>
              @endif
              @if ($kphUsers->hasMorePages())
                <a href="{{ $kphUsers->appends(['tab' => 'kph'])->nextPageUrl() }}" class="um-btn-page">Selanjutnya ›</a>
              @else
                <span class="um-btn-page disabled">Selanjutnya ›</span>
              @endif
            </div>
          </div>
          @endif
        </div>
      </div>

      <!-- ===== Tab: Asper ===== -->
      <div class="um-tab-panel" id="um-panel-asper">
        <div class="um-panel">
          <div class="um-panel-head">
            <div class="um-panel-title-wrap">
              <div class="um-panel-badge-icon badge-asper">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
              </div>
              <div>
                <h3>Daftar Asper</h3>
                <p class="um-panel-sub">{{ $asperUsers->total() }} akun terdaftar pada peran Asper (BKPH)</p>
              </div>
            </div>
            <div class="um-panel-head-right">
              <form method="GET">
                <input type="hidden" name="tab" value="asper">
                <div class="um-search">
                  <svg class="um-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                  <input type="text" name="q_asper" value="{{ request('q_asper') }}" placeholder="Cari nama atau username...">
                  @if (request('q_asper'))
                    <a href="{{ route('admin.users.index', ['tab' => 'asper']) }}" class="um-search-clear" title="Hapus pencarian">✕</a>
                  @endif
                </div>
              </form>
              <button type="button" class="um-btn-tambah" onclick="umOpenCreate('ASPER')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Tambah Asper
              </button>
            </div>
          </div>

          <div class="um-table-wrap">
            <table class="um-table">
              <thead>
                <tr><th>Nama</th><th>Username</th><th>Peran</th><th>Wilayah</th><th>Status</th><th>Aksi</th></tr>
              </thead>
              <tbody>
                @forelse ($asperUsers as $u)
                @php $initials = collect(explode(' ', $u->nama))->filter()->map(fn($w) => mb_substr($w,0,1))->take(2)->implode(''); @endphp
                <tr>
                  <td>
                    <div class="um-user">
                      <div class="um-avatar" style="background:var(--mt-asper);">{{ strtoupper($initials ?: 'AS') }}</div>
                      <span class="um-user-name">{{ $u->nama }}</span>
                    </div>
                  </td>
                  <td><span class="um-username">{{ $u->username }}</span></td>
                  <td><span class="um-role-badge um-role-ASPER">Asper</span></td>
                  <td>
                    @if ($u->bkph->nama_bkph ?? false)
                      <span class="um-wilayah"><span class="um-wilayah-dot"></span>{{ $u->bkph->nama_bkph }}</span>
                    @else
                      <span class="um-wilayah-empty">—</span>
                    @endif
                  </td>
                  <td><span class="um-status {{ $u->status_aktif ? 'on' : 'off' }}">{{ $u->status_aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                  <td>
                    <div class="um-actions">
                      <button type="button" class="um-btn-edit"
                        onclick="umOpenEdit({ id: {{ $u->id_user }}, nama: {{ Js::from($u->nama) }}, username: {{ Js::from($u->username) }}, role: 'ASPER', id_rph: null, id_bkph: {{ Js::from($u->id_bkph) }}, status_aktif: {{ $u->status_aktif ? 'true' : 'false' }} })">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        Edit
                      </button>
                      <form method="POST" action="{{ route('admin.users.destroy', $u->id_user) }}" onsubmit="return confirm('Hapus user ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="um-btn-del">
                          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
                          Hapus
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="6">
                    <div class="um-empty">
                      <div class="um-empty-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></div>
                      <p>Tidak ada asper ditemukan.</p>
                      <small>Coba ubah kata kunci pencarian atau tambah akun baru.</small>
                    </div>
                  </td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>

          @if ($asperUsers->hasPages())
          <div class="um-pagination">
            <span class="info">Halaman {{ $asperUsers->currentPage() }} dari {{ $asperUsers->lastPage() }} · {{ $asperUsers->total() }} asper</span>
            <div class="um-page-btns">
              @if ($asperUsers->onFirstPage())
                <span class="um-btn-page disabled">‹ Sebelumnya</span>
              @else
                <a href="{{ $asperUsers->appends(['tab' => 'asper'])->previousPageUrl() }}" class="um-btn-page">‹ Sebelumnya</a>
              @endif
              @if ($asperUsers->hasMorePages())
                <a href="{{ $asperUsers->appends(['tab' => 'asper'])->nextPageUrl() }}" class="um-btn-page">Selanjutnya ›</a>
              @else
                <span class="um-btn-page disabled">Selanjutnya ›</span>
              @endif
            </div>
          </div>
          @endif
        </div>
      </div>

      <!-- ===== Tab: KRPH ===== -->
      <div class="um-tab-panel" id="um-panel-krph">
        <div class="um-panel">
          <div class="um-panel-head">
            <div class="um-panel-title-wrap">
              <div class="um-panel-badge-icon badge-krph">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
              </div>
              <div>
                <h3>Daftar KRPH</h3>
                <p class="um-panel-sub">{{ $krphUsers->total() }} akun terdaftar pada peran KRPH</p>
              </div>
            </div>
            <div class="um-panel-head-right">
              <form method="GET">
                <input type="hidden" name="tab" value="krph">
                <div class="um-search">
                  <svg class="um-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                  <input type="text" name="q_krph" value="{{ request('q_krph') }}" placeholder="Cari nama atau username...">
                  @if (request('q_krph'))
                    <a href="{{ route('admin.users.index', ['tab' => 'krph']) }}" class="um-search-clear" title="Hapus pencarian">✕</a>
                  @endif
                </div>
              </form>
              <button type="button" class="um-btn-tambah" onclick="umOpenCreate('KRPH')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Tambah KRPH
              </button>
            </div>
          </div>

          <div class="um-table-wrap">
            <table class="um-table">
              <thead>
                <tr><th>Nama</th><th>Username</th><th>Peran</th><th>Wilayah</th><th>Status</th><th>Aksi</th></tr>
              </thead>
              <tbody>
                @forelse ($krphUsers as $u)
                @php $initials = collect(explode(' ', $u->nama))->filter()->map(fn($w) => mb_substr($w,0,1))->take(2)->implode(''); @endphp
                <tr>
                  <td>
                    <div class="um-user">
                      <div class="um-avatar" style="background:var(--mt-gold);">{{ strtoupper($initials ?: 'KR') }}</div>
                      <span class="um-user-name">{{ $u->nama }}</span>
                    </div>
                  </td>
                  <td><span class="um-username">{{ $u->username }}</span></td>
                  <td><span class="um-role-badge um-role-KRPH">KRPH</span></td>
                  <td>
                    @if ($u->rph->bkph->nama_bkph ?? false)
                      <span class="um-wilayah"><span class="um-wilayah-dot"></span>{{ $u->rph->bkph->nama_bkph }}@if($u->rph->nama_rph ?? false) · {{ $u->rph->nama_rph }}@endif</span>
                    @else
                      <span class="um-wilayah-empty">—</span>
                    @endif
                  </td>
                  <td><span class="um-status {{ $u->status_aktif ? 'on' : 'off' }}">{{ $u->status_aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                  <td>
                    <div class="um-actions">
                      <button type="button" class="um-btn-edit"
                        onclick="umOpenEdit({ id: {{ $u->id_user }}, nama: {{ Js::from($u->nama) }}, username: {{ Js::from($u->username) }}, role: 'KRPH', id_rph: {{ Js::from($u->id_rph) }}, id_bkph: null, status_aktif: {{ $u->status_aktif ? 'true' : 'false' }} })">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        Edit
                      </button>
                      <form method="POST" action="{{ route('admin.users.destroy', $u->id_user) }}" onsubmit="return confirm('Hapus user ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="um-btn-del">
                          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
                          Hapus
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="6">
                    <div class="um-empty">
                      <div class="um-empty-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></div>
                      <p>Tidak ada KRPH ditemukan.</p>
                      <small>Coba ubah kata kunci pencarian atau tambah akun baru.</small>
                    </div>
                  </td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>

          @if ($krphUsers->hasPages())
          <div class="um-pagination">
            <span class="info">Halaman {{ $krphUsers->currentPage() }} dari {{ $krphUsers->lastPage() }} · {{ $krphUsers->total() }} KRPH</span>
            <div class="um-page-btns">
              @if ($krphUsers->onFirstPage())
                <span class="um-btn-page disabled">‹ Sebelumnya</span>
              @else
                <a href="{{ $krphUsers->appends(['tab' => 'krph'])->previousPageUrl() }}" class="um-btn-page">‹ Sebelumnya</a>
              @endif
              @if ($krphUsers->hasMorePages())
                <a href="{{ $krphUsers->appends(['tab' => 'krph'])->nextPageUrl() }}" class="um-btn-page">Selanjutnya ›</a>
              @else
                <span class="um-btn-page disabled">Selanjutnya ›</span>
              @endif
            </div>
          </div>
          @endif
        </div>
      </div>

      <!-- ===== Tab: Mandor ===== -->
      <div class="um-tab-panel" id="um-panel-mandor">
        <div class="um-panel">
          <div class="um-panel-head">
            <div class="um-panel-title-wrap">
              <div class="um-panel-badge-icon badge-mandor">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
              </div>
              <div>
                <h3>Daftar Mandor</h3>
                <p class="um-panel-sub">{{ $mandorList->count() }} mandor tercatat pada wilayah RPH</p>
              </div>
            </div>
            <div class="um-panel-head-right">
              <form method="GET" id="mandorFilterForm" style="margin:0;">
                <input type="hidden" name="tab" value="mandor">
                <div class="um-filter-wrap">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                  <select name="rph_filter" class="um-filter-select" onchange="document.getElementById('mandorFilterForm').submit()" aria-label="Filter wilayah RPH">
                    <option value="">Semua RPH</option>
                    @foreach ($rphList as $rph)
                      <option value="{{ $rph->id_rph }}" {{ request('rph_filter') == $rph->id_rph ? 'selected' : '' }}>{{ $rph->nama_rph }}</option>
                    @endforeach
                  </select>
                </div>
              </form>
              <div class="um-search">
                <svg class="um-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" id="mandorQuickSearch" placeholder="Cari nama mandor..." oninput="mmFilterRows(this.value)">
              </div>
              <button type="button" class="um-btn-tambah" onclick="mmOpenCreate()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Tambah Mandor
              </button>
            </div>
          </div>

          <div class="um-table-wrap">
            <table class="um-table" id="mandorTable">
              <thead>
                <tr><th>Nama</th><th>RPH</th><th>Status</th><th>Aksi</th></tr>
              </thead>
              <tbody>
                @forelse ($mandorList as $m)
                @php $mInitials = collect(explode(' ', $m->nama_mandor))->filter()->map(fn($w) => mb_substr($w,0,1))->take(2)->implode(''); @endphp
                <tr class="mandor-row" data-search="{{ mb_strtolower($m->nama_mandor . ' ' . ($m->rph->nama_rph ?? '')) }}">
                  <td>
                    <div class="um-user">
                      <div class="um-avatar" style="background:var(--mt-mandor);">{{ strtoupper($mInitials ?: 'MD') }}</div>
                      <span class="um-user-name">{{ $m->nama_mandor }}</span>
                    </div>
                  </td>
                  <td>
                    @if ($m->rph->nama_rph ?? false)
                      <span class="um-wilayah"><span class="um-wilayah-dot"></span>{{ $m->rph->nama_rph }}</span>
                    @else
                      <span class="um-wilayah-empty">—</span>
                    @endif
                  </td>
                  <td><span class="um-status {{ $m->status_aktif ? 'on' : 'off' }}">{{ $m->status_aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                  <td>
                    <div class="um-actions">
                      <button type="button" class="um-btn-edit"
                        onclick="mmOpenEdit({
                          id: {{ $m->id_mandor }},
                          nama_mandor: {{ Js::from($m->nama_mandor) }},
                          id_rph: {{ Js::from($m->id_rph) }},
                          status_aktif: {{ $m->status_aktif ? 'true' : 'false' }}
                        })">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        Edit
                      </button>
                      <form method="POST" action="{{ route('admin.mandor.destroy', $m->id_mandor) }}" onsubmit="return confirm('Hapus mandor ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="um-btn-del">
                          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
                          Hapus
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="4">
                    <div class="um-empty">
                      <div class="um-empty-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
                      <p>Belum ada mandor.</p>
                      <small>Klik tombol "+ Tambah Mandor" untuk menambahkan data baru.</small>
                    </div>
                  </td>
                </tr>
                @endforelse
                <tr id="mandorSearchEmpty" style="display:none;">
                  <td colspan="4">
                    <div class="um-empty">
                      <div class="um-empty-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></div>
                      <p>Mandor tidak ditemukan.</p>
                      <small>Tidak ada mandor yang cocok dengan kata kunci tersebut.</small>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

    </main>
  </div>
</div>

<!-- Modal: Tambah pengguna -->
<div class="um-modal-overlay" id="modal-create">
  <div class="um-modal">
    <button type="button" class="um-close-x" onclick="umClose('modal-create')" aria-label="Tutup">✕</button>
    <h3 id="c_title">Tambah pengguna</h3>
    <p class="sub" id="c_subtitle">Buat akun baru.</p>
    <form method="POST" action="{{ route('admin.users.store') }}">
      @csrf
      <input type="hidden" id="c_role" name="role" value="ADMIN">
      <div class="field">
        <label>Peran</label>
        <div class="um-role-readonly" id="c_role_label">Admin</div>
      </div>
      <div class="field">
        <label for="c_nama">Nama</label>
        <input type="text" id="c_nama" name="nama" value="{{ old('nama') }}" placeholder="Nama lengkap">
      </div>
      <div class="field">
        <label for="c_username">Username</label>
        <input type="text" id="c_username" name="username" value="{{ old('username') }}" placeholder="Contoh: krph.kalipang">
      </div>
      <div class="field">
        <label for="c_password">Password</label>
        <input type="password" id="c_password" name="password" placeholder="Minimal 8 karakter">
      </div>
      <div class="field" id="c_rphField">
        <label for="c_id_rph">Wilayah Kerja (RPH)</label>
        <select id="c_id_rph" name="id_rph">
          <option value="">— pilih RPH —</option>
          @foreach ($rphList as $rph)
            <option value="{{ $rph->id_rph }}" {{ old('id_rph') == $rph->id_rph ? 'selected' : '' }}>{{ $rph->nama_rph }}</option>
          @endforeach
        </select>
      </div>
      <div class="field" id="c_bkphField">
        <label for="c_id_bkph">Wilayah Kerja (BKPH)</label>
        <select id="c_id_bkph" name="id_bkph">
          <option value="">— pilih BKPH —</option>
          @foreach ($bkphList as $bkph)
            <option value="{{ $bkph->id_bkph }}" {{ old('id_bkph') == $bkph->id_bkph ? 'selected' : '' }}>{{ $bkph->nama_bkph }}</option>
          @endforeach
        </select>
      </div>
      <div class="field">
        <label class="um-checkbox-label"><input type="checkbox" name="status_aktif" value="1" checked> Akun Aktif</label>
      </div>
      <div class="um-modal-actions">
        <button type="button" class="um-btn-cancel" onclick="umClose('modal-create')">Batal</button>
        <button type="submit" class="um-btn-save">Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal: Edit pengguna -->
<div class="um-modal-overlay" id="modal-edit">
  <div class="um-modal">
    <button type="button" class="um-close-x" onclick="umClose('modal-edit')" aria-label="Tutup">✕</button>
    <h3>Edit pengguna</h3>
    <p class="sub">Perbarui data akun pengguna.</p>
    <form method="POST" id="editForm" action="">
      @csrf
      @method('PUT')
      <input type="hidden" name="id_user" id="e_id_user">
      <div class="field">
        <label for="e_nama">Nama</label>
        <input type="text" id="e_nama" name="nama">
      </div>
      <div class="field">
        <label for="e_username">Username</label>
        <input type="text" id="e_username" name="username">
      </div>
      <div class="field">
        <label for="e_password">Password baru (kosongkan jika tidak diubah)</label>
        <input type="password" id="e_password" name="password" placeholder="••••••••">
      </div>
      <div class="field">
        <label for="e_role">Peran</label>
        <select id="e_role" name="role" onchange="umToggleWilayah('e', this.value)">
          <option value="KRPH">KRPH</option>
          <option value="ASPER">Asper</option>
          <option value="KPH">KPH</option>
          <option value="ADMIN">Admin</option>
        </select>
      </div>
      <div class="field" id="e_rphField">
        <label for="e_id_rph">Wilayah Kerja (RPH)</label>
        <select id="e_id_rph" name="id_rph">
          <option value="">— pilih RPH —</option>
          @foreach ($rphList as $rph)
            <option value="{{ $rph->id_rph }}">{{ $rph->nama_rph }}</option>
          @endforeach
        </select>
      </div>
      <div class="field" id="e_bkphField">
        <label for="e_id_bkph">Wilayah Kerja (BKPH)</label>
        <select id="e_id_bkph" name="id_bkph">
          <option value="">— pilih BKPH —</option>
          @foreach ($bkphList as $bkph)
            <option value="{{ $bkph->id_bkph }}">{{ $bkph->nama_bkph }}</option>
          @endforeach
        </select>
      </div>
      <div class="field">
        <label class="um-checkbox-label"><input type="checkbox" id="e_status_aktif" name="status_aktif" value="1"> Akun Aktif</label>
      </div>
      <div class="um-modal-actions">
        <button type="button" class="um-btn-cancel" onclick="umClose('modal-edit')">Batal</button>
        <button type="submit" class="um-btn-save">Update</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal: Ubah Password (akun sendiri) -->
<div class="um-modal-overlay" id="modal-password">
  <div class="um-modal">
    <button type="button" class="um-close-x" onclick="umClose('modal-password')" aria-label="Tutup">✕</button>
    <h3>Ubah Password</h3>
    <p class="sub">Perbarui password akun Anda sendiri.</p>
    <form method="POST" action="{{ route('admin.password.update') }}">
      @csrf
      @method('PUT')
      <div class="field">
        <label for="p_current">Password saat ini</label>
        <input type="password" id="p_current" name="current_password">
      </div>
      <div class="field">
        <label for="p_new">Password baru</label>
        <input type="password" id="p_new" name="password">
      </div>
      <div class="field">
        <label for="p_confirm">Konfirmasi password baru</label>
        <input type="password" id="p_confirm" name="password_confirmation">
      </div>
      <div class="um-modal-actions">
        <button type="button" class="um-btn-cancel" onclick="umClose('modal-password')">Batal</button>
        <button type="submit" class="um-btn-save">Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal: Tambah mandor -->
<div class="um-modal-overlay" id="modal-mandor-create">
  <div class="um-modal">
    <button type="button" class="um-close-x" onclick="umClose('modal-mandor-create')" aria-label="Tutup">✕</button>
    <h3>Tambah mandor</h3>
    <p class="sub">Buat data mandor baru untuk sebuah RPH.</p>
    <form method="POST" action="{{ route('admin.mandor.store') }}">
      @csrf
      <div class="field">
        <label for="mc_nama_mandor">Nama mandor</label>
        <input type="text" id="mc_nama_mandor" name="nama_mandor" value="{{ old('nama_mandor') }}" placeholder="Nama lengkap mandor">
      </div>
      <div class="field">
        <label for="mc_id_rph">RPH</label>
        <select id="mc_id_rph" name="id_rph">
          <option value="">— pilih RPH —</option>
          @foreach ($rphList as $rph)
            <option value="{{ $rph->id_rph }}" {{ old('id_rph') == $rph->id_rph ? 'selected' : '' }}>{{ $rph->nama_rph }}</option>
          @endforeach
        </select>
      </div>
      <div class="field">
        <label class="um-checkbox-label"><input type="checkbox" name="status_aktif" value="1" checked> Mandor Aktif</label>
      </div>
      <div class="um-modal-actions">
        <button type="button" class="um-btn-cancel" onclick="umClose('modal-mandor-create')">Batal</button>
        <button type="submit" class="um-btn-save">Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal: Edit mandor -->
<div class="um-modal-overlay" id="modal-mandor-edit">
  <div class="um-modal">
    <button type="button" class="um-close-x" onclick="umClose('modal-mandor-edit')" aria-label="Tutup">✕</button>
    <h3>Edit mandor</h3>
    <p class="sub">Perbarui data mandor.</p>
    <form method="POST" id="mandorEditForm" action="">
      @csrf
      @method('PUT')
      <div class="field">
        <label for="me_nama_mandor">Nama mandor</label>
        <input type="text" id="me_nama_mandor" name="nama_mandor">
      </div>
      <div class="field">
        <label for="me_id_rph">RPH</label>
        <select id="me_id_rph" name="id_rph">
          <option value="">— pilih RPH —</option>
          @foreach ($rphList as $rph)
            <option value="{{ $rph->id_rph }}">{{ $rph->nama_rph }}</option>
          @endforeach
        </select>
      </div>
      <div class="field">
        <label class="um-checkbox-label"><input type="checkbox" id="me_status_aktif" name="status_aktif" value="1"> Mandor Aktif</label>
      </div>
      <div class="um-modal-actions">
        <button type="button" class="um-btn-cancel" onclick="umClose('modal-mandor-edit')">Batal</button>
        <button type="submit" class="um-btn-save">Update</button>
      </div>
    </form>
  </div>
</div>

<script>
  const umUpdateUrlTemplate = "{{ route('admin.users.update', ['user' => '__ID__']) }}";
  const mmUpdateUrlTemplate = "{{ route('admin.mandor.update', ['mandor' => '__ID__']) }}";

  const umRoleLabels = { ADMIN: 'Admin', KPH: 'KPH', ASPER: 'Asper', KRPH: 'KRPH' };
  const umRoleTitles = {
    ADMIN: 'Tambah admin', KPH: 'Tambah KPH', ASPER: 'Tambah asper', KRPH: 'Tambah KRPH'
  };

  // ===== Sidebar Desktop Collapse & Mobile Drawer =====
  function mtToggleDesktopSidebar(){
    const shell = document.getElementById('mtShell');
    const collapsed = shell.classList.toggle('sidebar-collapsed');
    try { localStorage.setItem('montala_admin_sidebar_collapsed', collapsed ? '1' : '0'); } catch (e) {}
  }

  (function(){
    try {
      if (localStorage.getItem('montala_admin_sidebar_collapsed') === '1' && window.innerWidth > 960) {
        document.getElementById('mtShell').classList.add('sidebar-collapsed');
      }
    } catch (e) {}
  })();

  function mtOpenMobileSidebar(){
    document.getElementById('mtSidebar').classList.add('mobile-open');
    document.getElementById('sidebarBackdrop').classList.add('open');
  }

  function mtCloseMobileSidebar(){
    document.getElementById('mtSidebar').classList.remove('mobile-open');
    document.getElementById('sidebarBackdrop').classList.remove('open');
  }

  // ===== Tab switching =====
  function umSwitchTab(tab){
    document.querySelectorAll('.um-tab').forEach(function(btn){
      btn.classList.toggle('active', btn.dataset.tab === tab);
    });
    document.querySelectorAll('.um-tab-panel').forEach(function(panel){
      panel.classList.toggle('active', panel.id === 'um-panel-' + tab);
    });
  }

  // Buka tab sesuai query string ?tab=... saat halaman dimuat
  (function(){
    const params = new URLSearchParams(window.location.search);
    const initialTab = params.get('tab');
    if (initialTab && document.getElementById('um-panel-' + initialTab)) {
      umSwitchTab(initialTab);
    }
  })();

  // ===== Modal: Tambah pengguna =====
  function umOpenCreate(role){
    document.getElementById('c_role').value = role;
    document.getElementById('c_role_label').textContent = umRoleLabels[role] || role;
    document.getElementById('c_title').textContent = umRoleTitles[role] || 'Tambah pengguna';
    document.getElementById('c_subtitle').textContent = 'Buat akun baru dengan peran ' + (umRoleLabels[role] || role) + '.';
    umToggleWilayah('c', role);
    document.getElementById('modal-create').classList.add('open');
  }

  function umOpenChangePassword(){
    umToggleAccountMenu(false);
    mtCloseMobileSidebar();
    document.getElementById('modal-password').classList.add('open');
  }

  function umOpenEdit(u){
    document.getElementById('editForm').action = umUpdateUrlTemplate.replace('__ID__', u.id);
    document.getElementById('e_id_user').value = u.id;
    document.getElementById('e_nama').value = u.nama;
    document.getElementById('e_username').value = u.username;
    document.getElementById('e_password').value = '';
    document.getElementById('e_role').value = u.role;
    document.getElementById('e_id_rph').value = u.id_rph ?? '';
    document.getElementById('e_id_bkph').value = u.id_bkph ?? '';
    document.getElementById('e_status_aktif').checked = !!u.status_aktif;
    umToggleWilayah('e', u.role);
    document.getElementById('modal-edit').classList.add('open');
  }

  function umClose(id){ document.getElementById(id).classList.remove('open'); }

  function umToggleWilayah(prefix, role){
    document.getElementById(prefix + '_rphField').style.display  = (role === 'KRPH')  ? 'block' : 'none';
    document.getElementById(prefix + '_bkphField').style.display = (role === 'ASPER') ? 'block' : 'none';
  }

  function umToggleAccountMenu(forceState){
    const menu = document.getElementById('accountMenu');
    if (typeof forceState === 'boolean') {
      menu.classList.toggle('open', forceState);
    } else {
      menu.classList.toggle('open');
    }
  }

  // ===== Mandor =====
  function mmOpenCreate(){ document.getElementById('modal-mandor-create').classList.add('open'); }

  function mmOpenEdit(m){
    document.getElementById('mandorEditForm').action = mmUpdateUrlTemplate.replace('__ID__', m.id);
    document.getElementById('me_nama_mandor').value = m.nama_mandor;
    document.getElementById('me_id_rph').value = m.id_rph ?? '';
    document.getElementById('me_status_aktif').checked = !!m.status_aktif;
    document.getElementById('modal-mandor-edit').classList.add('open');
  }

  function mmFilterRows(keyword){
    const q = (keyword || '').trim().toLowerCase();
    const rows = document.querySelectorAll('#mandorTable tbody tr.mandor-row');
    let visibleCount = 0;
    rows.forEach(function(row){
      const match = q === '' || (row.dataset.search || '').includes(q);
      row.style.display = match ? '' : 'none';
      if (match) visibleCount++;
    });
    const emptyRow = document.getElementById('mandorSearchEmpty');
    if (emptyRow) {
      emptyRow.style.display = (rows.length > 0 && visibleCount === 0) ? '' : 'none';
    }
  }

  // Close account dropdown when clicking outside
  document.addEventListener('click', function(e){
    const footer = document.querySelector('.um-sidebar-foot');
    if (footer && !footer.contains(e.target)) {
      document.getElementById('accountMenu').classList.remove('open');
    }
  });

  // Close modals on overlay click
  document.querySelectorAll('.um-modal-overlay').forEach(function(overlay){
    overlay.addEventListener('click', function(e){
      if (e.target === overlay) overlay.classList.remove('open');
    });
  });

  // Close on Escape
  document.addEventListener('keydown', function(e){
    if (e.key === 'Escape'){
      document.querySelectorAll('.um-modal-overlay.open').forEach(o => o.classList.remove('open'));
      document.getElementById('accountMenu').classList.remove('open');
      mtCloseMobileSidebar();
    }
  });

  // Re-open the right modal + tab after a failed validation (old input present)
  @if ($errors->any())
    (function(){
      const oldRole = @json(old('role'));
      @if (old('id_user'))
        umSwitchTab((oldRole || 'ADMIN').toLowerCase());
        umOpenEdit({
          id: {{ (int) old('id_user') }},
          nama: @json(old('nama')),
          username: @json(old('username')),
          role: oldRole,
          id_rph: @json(old('id_rph')),
          id_bkph: @json(old('id_bkph')),
          status_aktif: {{ old('status_aktif') ? 'true' : 'false' }}
        });
      @elseif (old('nama_mandor') !== null)
        umSwitchTab('mandor');
        mmOpenCreate();
      @elseif (old('current_password') !== null || (old('password') !== null && old('nama') === null))
        document.getElementById('modal-password').classList.add('open');
      @else
        umSwitchTab((oldRole || 'ADMIN').toLowerCase());
        umOpenCreate(oldRole || 'ADMIN');
      @endif
    })();
  @endif
</script>
</body>
</html>
