<?php
/**
 * page-privacy.php — GDPR / Ochrana osobných údajov
 * Vytvor stránku s URL slug: ochrana-osobnych-udajov
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ochrana osobných údajov | ESGeneo</title>
  <?php wp_head(); ?>
  <style>
    *,*::before,*::after{box-sizing:border-box}
    body{margin:0;padding:0;background:#EEECEA;font-family:'DM Sans',Arial,sans-serif;color:#3D5440}
    a{color:#215C28}

    /* ── Navbar ── */
    .priv-nav{
      display:flex;align-items:center;justify-content:space-between;
      padding:14px 24px;background:#fff;
      border-bottom:1px solid #D8E6DA;
      position:sticky;top:0;z-index:100;
    }
    .priv-nav img{height:28px;width:auto;display:block}
    .priv-back{
      display:inline-flex;align-items:center;gap:6px;
      font-family:'Plus Jakarta Sans',sans-serif;
      font-size:13px;font-weight:600;
      color:#215C28;text-decoration:none;
      background:#E4F0E6;border:1.5px solid rgba(33,92,40,.15);
      border-radius:100px;padding:7px 14px;
      transition:background .2s;
    }
    .priv-back:hover{background:#d0e8d4}

    /* ── Hero ── */
    .priv-hero{max-width:700px;margin:0 auto;padding:44px 24px 28px}
    .priv-badge{
      display:inline-flex;align-items:center;gap:6px;
      background:#E4F0E6;border:1px solid rgba(33,92,40,.18);
      border-radius:100px;padding:5px 14px;
      font-family:'Plus Jakarta Sans',sans-serif;
      font-size:12px;font-weight:700;color:#215C28;
      letter-spacing:.04em;margin-bottom:16px;
    }
    .priv-title{
      font-family:'Plus Jakarta Sans',sans-serif;
      font-size:clamp(26px,5vw,38px);font-weight:800;
      color:#1A3D1A;line-height:1.15;
      letter-spacing:-1px;margin:0 0 10px;
    }
    .priv-meta{font-size:13px;color:#9AAD9C;margin:0}

    /* ── Content ── */
    .priv-content{max-width:700px;margin:0 auto 60px;padding:0 24px}
    .priv-card{
      background:#fff;border-radius:20px;
      border:1px solid #D8E6DA;
      overflow:hidden;
      box-shadow:0 4px 24px rgba(20,50,20,.07);
    }

    /* ── Section ── */
    .priv-section{padding:28px 32px}
    .priv-section+.priv-section{border-top:1px solid #D8E6DA}
    .priv-num{
      font-family:'Plus Jakarta Sans',sans-serif;
      font-size:10px;font-weight:700;
      letter-spacing:.18em;text-transform:uppercase;
      color:#215C28;opacity:.6;margin-bottom:7px;
    }
    .priv-section h2{
      font-family:'Plus Jakarta Sans',sans-serif;
      font-size:18px;font-weight:800;
      color:#1A3D1A;margin:0 0 14px;letter-spacing:-.3px;
    }
    .priv-section p{font-size:14px;line-height:1.75;margin:0 0 12px}
    .priv-section ul{list-style:none;padding:0;margin:0 0 14px}
    .priv-section ul li{
      font-size:14px;line-height:1.7;
      padding:4px 0 4px 20px;position:relative;
    }
    .priv-section ul li::before{
      content:'';position:absolute;left:0;top:13px;
      width:6px;height:6px;border-radius:50%;
      background:#215C28;opacity:.4;
    }

    /* ── Info box ── */
    .priv-info{
      background:#EFF7F1;border:1px solid rgba(33,92,40,.14);
      border-radius:12px;padding:12px 16px;margin-top:4px;
    }
    .priv-info p{font-size:13px!important;color:#215C28!important;margin:0!important}

    /* ── Contact ── */
    .priv-contact{
      display:flex;align-items:flex-start;gap:14px;
      background:#F5F4F1;border:1px solid #D8E6DA;
      border-radius:14px;padding:14px 18px;margin-top:14px;
    }
    .priv-contact-icon{font-size:18px;flex-shrink:0;margin-top:1px}
    .priv-contact-lbl{
      font-size:11px;font-weight:700;letter-spacing:.08em;
      text-transform:uppercase;color:#9AAD9C;margin-bottom:3px;
    }
    .priv-contact-val a{
      font-size:15px;font-weight:700;
      color:#215C28;text-decoration:none;
    }
    .priv-contact-val a:hover{text-decoration:underline}

    /* ── Rights grid ── */
    .priv-rights{
      display:grid;
      grid-template-columns:repeat(auto-fill,minmax(175px,1fr));
      gap:10px;margin-top:4px;
    }
    .priv-right{
      background:#F5F4F1;border:1px solid #D8E6DA;
      border-radius:14px;padding:14px 16px;
    }
    .priv-right-title{
      font-family:'Plus Jakarta Sans',sans-serif;
      font-size:13px;font-weight:700;
      color:#1A3D1A;margin-bottom:5px;
    }
    .priv-right-desc{font-size:12px;color:#6B7F6E;line-height:1.6}

    @media(max-width:540px){
      .priv-nav{padding:12px 16px}
      .priv-hero{padding:28px 16px 20px}
      .priv-content{padding:0 16px}
      .priv-section{padding:22px 20px}
      .priv-rights{grid-template-columns:1fr 1fr}
    }
  </style>
</head>
<body <?php body_class(); ?>>
<div class="priv-wrap">

  <!-- Navbar -->
  <nav class="priv-nav">
    <img src="<?php echo esc_url(get_template_directory_uri().'/assets/esgeneo.png'); ?>" alt="ESGeneo">
    <a class="priv-back" href="<?php echo esc_url(home_url('/')); ?>">
      <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
        <path d="M7.5 2L3 6l4.5 4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
      Späť na dotazník
    </a>
  </nav>

  <!-- Hero -->
  <div class="priv-hero">
    <div class="priv-badge">🔒 GDPR</div>
    <h1 class="priv-title">Ochrana osobných údajov</h1>
    <p class="priv-meta">Platné od 1. januára 2025 · ESGeneo s.r.o.</p>
  </div>

  <!-- Card -->
  <div class="priv-content">
    <div class="priv-card">

      <div class="priv-section">
        <div class="priv-num">01 — Prevádzkovateľ</div>
        <h2>Kto spracúva vaše údaje</h2>
        <p>Prevádzkovateľom osobných údajov je spoločnosť <strong>ESGeneo</strong> v spolupráci s <strong>CarbonFree</strong>. Ak máte akékoľvek otázky týkajúce sa spracovania vašich osobných údajov, môžete nás kontaktovať na adrese uvedenej nižšie.</p>
        <div class="priv-contact">
          <div class="priv-contact-icon">✉️</div>
          <div>
            <div class="priv-contact-lbl">Kontaktný e-mail</div>
            <div class="priv-contact-val"><a href="mailto:info@esgeneo.com">info@esgeneo.com</a></div>
          </div>
        </div>
      </div>

      <div class="priv-section">
        <div class="priv-num">02 — Rozsah údajov</div>
        <h2>Aké údaje zbierame</h2>
        <p>V rámci ESG dotazníka zbierame výlučne tieto údaje, ktoré nám poskytnete dobrovoľne:</p>
        <ul>
          <li>Názov firmy alebo vaše meno</li>
          <li>Veľkosť organizácie (kategória: do 50 / nad 50 zamestnancov)</li>
          <li>E-mailová adresa (len ak požiadate o zaslanie certifikátu)</li>
          <li>Odpovede na otázky ESG dotazníka a vypočítané skóre</li>
        </ul>
        <div class="priv-info">
          <p>ℹ️ Nevyžadujeme rodné číslo, adresu, telefón ani žiadne iné citlivé osobné údaje.</p>
        </div>
      </div>

      <div class="priv-section">
        <div class="priv-num">03 — Účel spracovania</div>
        <h2>Prečo vaše údaje spracúvame</h2>
        <p>Vaše údaje spracúvame výlučne na nasledovné účely:</p>
        <ul>
          <li>Zaslanie orientačného ESG certifikátu na vami zadanú e-mailovú adresu</li>
          <li>Interná štatistika a zlepšovanie kvality dotazníka (v anonymizovanej forme)</li>
          <li>Prípadná nadväzujúca komunikácia — len ak o ňu výslovne požiadate</li>
        </ul>
        <p>Vaše údaje <strong>nepredávame, neprenajímame ani nezdieľame</strong> s tretími stranami na marketingové ani iné účely.</p>
      </div>

      <div class="priv-section">
        <div class="priv-num">04 — Právny základ</div>
        <h2>Na akom základe spracúvame údaje</h2>
        <p>Spracúvanie vašich osobných údajov prebieha na základe <strong>vášho súhlasu</strong> (čl. 6 ods. 1 písm. a) nariadenia GDPR), ktorý udeľujete zaškrtnutím príslušného políčka v dotazníku. Súhlas je dobrovoľný a môžete ho kedykoľvek odvolať.</p>
      </div>

      <div class="priv-section">
        <div class="priv-num">05 — Doba uchovávania</div>
        <h2>Ako dlho údaje uchovávame</h2>
        <p>Osobné údaje uchovávame po dobu <strong>12 mesiacov</strong> od ich poskytnutia. Po uplynutí tejto doby sú automaticky vymazané, pokiaľ nám nevznikne zákonná povinnosť ich uchovávať dlhšie alebo pokiaľ nám neudelíte nový súhlas.</p>
      </div>

      <div class="priv-section">
        <div class="priv-num">06 — Vaše práva</div>
        <h2>Máte právo na</h2>
        <div class="priv-rights">
          <div class="priv-right">
            <div class="priv-right-title">📋 Prístup k údajom</div>
            <div class="priv-right-desc">Požiadať o informáciu, aké vaše údaje spracúvame.</div>
          </div>
          <div class="priv-right">
            <div class="priv-right-title">✏️ Opravu údajov</div>
            <div class="priv-right-desc">Požiadať o opravu nesprávnych alebo neúplných údajov.</div>
          </div>
          <div class="priv-right">
            <div class="priv-right-title">🗑️ Výmaz údajov</div>
            <div class="priv-right-desc">Požiadať o vymazanie vašich údajov („právo na zabudnutie").</div>
          </div>
          <div class="priv-right">
            <div class="priv-right-title">🚫 Odvolanie súhlasu</div>
            <div class="priv-right-desc">Kedykoľvek odvolať súhlas so spracúvaním bez sankcií.</div>
          </div>
          <div class="priv-right">
            <div class="priv-right-title">📦 Prenosnosť údajov</div>
            <div class="priv-right-desc">Získať vaše údaje v strojovo čitateľnom formáte.</div>
          </div>
          <div class="priv-right">
            <div class="priv-right-title">⚖️ Sťažnosť</div>
            <div class="priv-right-desc">Podať sťažnosť na Úrad na ochranu osobných údajov SR.</div>
          </div>
        </div>
        <p style="margin-top:16px;font-size:14px;line-height:1.75">Na uplatnenie ktoréhokoľvek z týchto práv nás kontaktujte na <a href="mailto:info@esgeneo.com" style="color:#215C28;font-weight:600;text-decoration:none">info@esgeneo.com</a>. Na vašu žiadosť odpovieme do 30 dní.</p>
      </div>

      <div class="priv-section">
        <div class="priv-num">07 — Cookies</div>
        <h2>Používame cookies?</h2>
        <p>Táto stránka <strong>nepoužíva sledovacie ani analytické cookies</strong>. Prípadné technické cookies (session) slúžia výlučne na správne fungovanie formulára a automaticky expirujú po zatvorení prehliadača.</p>
      </div>

      <div class="priv-section">
        <div class="priv-num">08 — Kontakt</div>
        <h2>Máte otázky?</h2>
        <p>Ak máte akékoľvek otázky alebo žiadosti týkajúce sa spracovania osobných údajov, neváhajte nás kontaktovať:</p>
        <div class="priv-contact">
          <div class="priv-contact-icon">✉️</div>
          <div>
            <div class="priv-contact-lbl">E-mail</div>
            <div class="priv-contact-val"><a href="mailto:info@esgeneo.com">info@esgeneo.com</a></div>
          </div>
        </div>
      </div>

    </div><!-- /priv-card -->
  </div><!-- /priv-content -->

</div><!-- /priv-wrap -->
<?php wp_footer(); ?>
</body>
</html>
