<?php
/**
 * front-page.php — hlavná stránka s ESG dotazníkom
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Bezplatné ESG hodnotenie — zistite, kde stojíte v oblasti udržateľnosti za 3 minúty.">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<div class="app">

  <!-- =====================
       NAVBAR
  ===================== -->
  <nav class="navbar">
    <div class="nav-logo-wrap">
      <img src="<?php echo esc_url(get_template_directory_uri().'/assets/esgeneo.png'); ?>" alt="ESGeneo">
    </div>
    <button class="nav-back" id="backBtn" onclick="goBack()">
      <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
        <path d="M8.5 2L4 6.5L8.5 11" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
      Späť
    </button>
  </nav>

  <!-- =====================
       PROGRESS
  ===================== -->
  <div class="progress-wrap" id="progressWrap">
    <div class="p-top">
      <div class="p-section">
        <div class="p-dot" id="pDot"></div>
        <span id="pLabel">Environment</span>
      </div>
      <span class="p-step" id="pStep">Krok 1 z 3</span>
    </div>
    <div class="p-segs">
      <div class="seg" id="seg0"></div>
      <div class="seg" id="seg1"></div>
      <div class="seg" id="seg2"></div>
    </div>
  </div>

  <!-- =====================
       SCREENS
  ===================== -->
  <div class="screens">

    <!-- ==========================================
         SCREEN 0: INTRO
    ========================================== -->
    <div class="screen active" id="screen-0">

      <div class="pill fu d0" style="margin-bottom:24px">
        <div class="pill-icon">🌿</div>
        <span class="pill-text">ESGeneo × CarbonFree</span>
      </div>

      <h1 class="display fu d1">Zistite, kde stojíte<br>vo svete <em>ESG</em></h1>

      <p class="subtitle intro-sub fu d2">
        Jednoduchý dotazník, ktorý za pár minút ukáže, ako si vaša organizácia stojí
        v oblasti environmentu, sociálnej zodpovednosti a správy firmy.
      </p>

      <div class="pillar-row fu d3">
        <div class="pillar-card">
          <div class="p-icon p-icon-e">🌱</div>
          <div class="p-label p-e">Environment</div>
          <div class="p-count">8 otázok</div>
        </div>
        <div class="pillar-card">
          <div class="p-icon p-icon-s">🤝</div>
          <div class="p-label p-s">Social</div>
          <div class="p-count">6 otázok</div>
        </div>
        <div class="pillar-card">
          <div class="p-icon p-icon-g">⚖️</div>
          <div class="p-label p-g">Governance</div>
          <div class="p-count">4 otázky</div>
        </div>
      </div>

      <div class="meta-strip fu d4">
        <div class="meta-chip">
          <svg width="13" height="13" viewBox="0 0 13 13" fill="none"><circle cx="6.5" cy="6.5" r="5" stroke="currentColor" stroke-width="1.3"/><path d="M6.5 4V6.5L8 7.8" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg>
          ~3 minúty
        </div>
        <div class="meta-chip">
          <svg width="13" height="13" viewBox="0 0 13 13" fill="none"><path d="M2 6.5l3.5 3.5L11 3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
          18 otázok
        </div>
        <div class="meta-chip">
          <svg width="13" height="13" viewBox="0 0 13 13" fill="none"><rect x="1.5" y="2" width="10" height="9" rx="1.5" stroke="currentColor" stroke-width="1.3"/><path d="M1.5 5h10" stroke="currentColor" stroke-width="1.3"/></svg>
          Okamžitý výsledok
        </div>
        <div class="meta-chip">
          <svg width="13" height="13" viewBox="0 0 13 13" fill="none"><path d="M6.5 1.5v2M6.5 9.5v2M1.5 6.5h2M9.5 6.5h2M3.1 3.1l1.4 1.4M8.5 8.5l1.4 1.4M3.1 9.9l1.4-1.4M8.5 4.5l1.4-1.4" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg>
          GDPR compliant
        </div>
      </div>

      <div class="fu d5">
        <button class="btn btn-primary" onclick="goNext()">
          Začať hodnotenie
          <svg width="15" height="15" viewBox="0 0 15 15" fill="none"><path d="M2.5 7.5h10M8.5 3.5l4 4-4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
      </div>

      <!-- TEAM SECTION -->
      <div class="team-section fu d5" style="animation-delay:480ms">
        <div class="team-photo-wrap">
          <img src="<?php echo esc_url(get_template_directory_uri().'/assets/team-photo.jpg'); ?>" alt="Tím ESGeneo" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
          <div class="team-photo-placeholder" style="display:none">👥</div>
        </div>
        <div class="team-text">
          <div class="team-badge">
            <span class="team-badge-text">🌱 Náš tím</span>
          </div>
          <h3 class="team-title">
            Sme študenti, ktorým záleží<br>na <em>budúcnosti planéty</em>
          </h3>
          <p class="team-desc">
            ESGeneo vzniklo z presvedčenia, že každá firma — bez ohľadu na veľkosť — môže prispieť
            k udržateľnejšej budúcnosti. Sme tím mladých ľudí, ktorí spájajú nadšenie pre životné
            prostredie s praktickými nástrojmi pre firmy. Spolupracujeme s <strong>CarbonFree</strong>,
            aby sme vám priniesli hodnotenie ESG jednoducho, rýchlo a zrozumiteľne.
          </p>
        </div>
      </div>

    </div><!-- /screen-0 -->

    <!-- ==========================================
         SCREEN 1: LEAD FORM (bez emailu)
    ========================================== -->
    <div class="screen" id="screen-1">
      <div class="form-card">
        <div class="form-head">
          <h2 class="h2">Najprv pár základných<br>informácií</h2>
          <p class="subtitle" style="margin-top:7px; font-size:14px">
            Vaše údaje chránime a nezdieľame s tretími stranami.
          </p>
        </div>

        <div class="field">
          <label class="field-lbl" for="fName">Názov firmy alebo vaše meno *</label>
          <input class="field-inp" type="text" id="fName" placeholder="napr. Zelená s.r.o. alebo Ján Novák" autocomplete="organization">
        </div>

        <div class="field">
          <label class="field-lbl">Veľkosť organizácie *</label>
          <div class="size-grid">
            <label class="size-card" id="sc-small">
              <input type="radio" name="orgSize" value="small" onchange="pickSize('small')">
              <span class="size-emoji">🏠</span>
              <div class="size-name">Do 50 zamestnancov</div>
              <div class="size-sub">Malá firma alebo freelancer</div>
            </label>
            <label class="size-card" id="sc-large">
              <input type="radio" name="orgSize" value="large" onchange="pickSize('large')">
              <span class="size-emoji">🏢</span>
              <div class="size-name">Nad 50 zamestnancov</div>
              <div class="size-sub">Stredná alebo veľká firma</div>
            </label>
          </div>
        </div>

        <div class="field">
          <label class="gdpr-wrap" id="gdprWrap">
            <input type="checkbox" id="fGdpr" onchange="toggleGdpr()">
            <div class="check-box">
              <svg width="11" height="9" viewBox="0 0 11 9" fill="none">
                <path d="M1 4.5L4 7.5L10 1" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </div>
            <div class="gdpr-txt">
              Súhlasím so <a href="<?php echo esc_url(home_url('/privacy')); ?>" onclick="event.stopPropagation()">spracovaním osobných údajov</a> v súlade s GDPR.
              Vaše údaje budú použité výhradne na účely hodnotenia a prípadnej komunikácie.
            </div>
          </label>
        </div>

        <div class="form-actions">
          <button class="btn btn-primary" id="leadBtn" onclick="submitLead()" disabled>
            Pokračovať k dotazníku
            <svg width="15" height="15" viewBox="0 0 15 15" fill="none"><path d="M2.5 7.5h10M8.5 3.5l4 4-4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </button>
        </div>
      </div>
    </div>

    <!-- ==========================================
         SCREEN 2: ENVIRONMENT (všetky otázky)
    ========================================== -->
    <div class="screen" id="screen-2">
      <div class="q-header">
        <div class="pill" style="margin-bottom:0">
          <div class="pill-icon">🌱</div>
          <span class="pill-text">Environment — 8 otázok</span>
        </div>
      </div>
      <div class="q-blocks-card">

        <div class="q-block">
          <div class="q-num">Otázka 1 z 18</div>
          <div class="q-text">Sledujete spotrebu energie vo vašej organizácii?</div>
          <div class="answers" id="aw-1" data-qid="1"></div>
        </div><div class="q-divider"></div>

        <div class="q-block">
          <div class="q-num">Otázka 2 z 18</div>
          <div class="q-text">Využívate obnoviteľné zdroje energie (solar, vietor, zelená elektrina)?</div>
          <div class="answers" id="aw-2" data-qid="2"></div>
        </div><div class="q-divider"></div>

        <div class="q-block">
          <div class="q-num">Otázka 3 z 18</div>
          <div class="q-text">Aktívne triedite odpad a máte nastavený systém recyklácie?</div>
          <div class="answers" id="aw-3" data-qid="3"></div>
        </div><div class="q-divider"></div>

        <div class="q-block">
          <div class="q-num">Otázka 4 z 18</div>
          <div class="q-text">Máte zavedené konkrétne opatrenia na znižovanie množstva odpadu?</div>
          <div class="answers" id="aw-4" data-qid="4"></div>
        </div><div class="q-divider"></div>

        <div class="q-block">
          <div class="q-num">Otázka 5 z 18</div>
          <div class="q-text">Monitorujete alebo odhadujete uhlíkovú stopu vašej organizácie?</div>
          <div class="answers" id="aw-5" data-qid="5"></div>
        </div><div class="q-divider"></div>

        <div class="q-block">
          <div class="q-num">Otázka 6 z 18</div>
          <div class="q-text">Investujete do ekologických riešení alebo environmentálne šetrných technológií?</div>
          <div class="answers" id="aw-6" data-qid="6"></div>
        </div><div class="q-divider"></div>

        <div class="q-block">
          <div class="q-num">Otázka 7 z 18</div>
          <div class="q-text">Sledujete a optimalizujete spotrebu vody vo vašej prevádzke?</div>
          <div class="answers" id="aw-7" data-qid="7"></div>
        </div><div class="q-divider"></div>

        <div class="q-block">
          <div class="q-num">Otázka 8 z 18</div>
          <div class="q-text">Pri výbere dodávateľov zohľadňujete ich ekologický prístup?</div>
          <div class="answers" id="aw-8" data-qid="8"></div>
        </div>

        <div class="q-actions">
          <button class="btn btn-primary" id="nb-2" onclick="goNext()" disabled>
            Pokračovať — Social
            <svg width="15" height="15" viewBox="0 0 15 15" fill="none"><path d="M2.5 7.5h10M8.5 3.5l4 4-4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </button>
        </div>
      </div>
    </div>

    <!-- ==========================================
         SCREEN 3: SOCIAL (všetky otázky)
    ========================================== -->
    <div class="screen" id="screen-3">
      <div class="q-header">
        <div class="pill pill-s" style="margin-bottom:0">
          <div class="pill-icon">🤝</div>
          <span class="pill-text">Social — 6 otázok</span>
        </div>
      </div>
      <div class="q-blocks-card">

        <div class="q-block">
          <div class="q-num">Otázka 9 z 18</div>
          <div class="q-text">Dbáte na férové pracovné podmienky pre zamestnancov alebo spolupracovníkov?</div>
          <div class="answers" id="aw-9" data-qid="9"></div>
        </div><div class="q-divider"></div>

        <div class="q-block">
          <div class="q-num">Otázka 10 z 18</div>
          <div class="q-text">Podporujete miestnu komunitu alebo sa zapájate do charitatívnych aktivít?</div>
          <div class="answers" id="aw-10" data-qid="10"></div>
        </div><div class="q-divider"></div>

        <div class="q-block">
          <div class="q-num">Otázka 11 z 18</div>
          <div class="q-text">Máte nastavené bezpečné a zdravé pracovné prostredie pre všetkých?</div>
          <div class="answers" id="aw-11" data-qid="11"></div>
        </div><div class="q-divider"></div>

        <div class="q-block">
          <div class="q-num">Otázka 12 z 18</div>
          <div class="q-text">Investujete do vzdelávania a osobného rozvoja zamestnancov?</div>
          <div class="answers" id="aw-12" data-qid="12"></div>
        </div><div class="q-divider"></div>

        <div class="q-block">
          <div class="q-num">Otázka 13 z 18</div>
          <div class="q-text">Aktívne presadzujete diverzitu, rovnosť a inklúziu vo vašej organizácii?</div>
          <div class="answers" id="aw-13" data-qid="13"></div>
        </div><div class="q-divider"></div>

        <div class="q-block">
          <div class="q-num">Otázka 14 z 18</div>
          <div class="q-text">Komunikujete so zákazníkmi a partnermi otvorene a transparentne?</div>
          <div class="answers" id="aw-14" data-qid="14"></div>
        </div>

        <div class="q-actions">
          <button class="btn btn-gold" id="nb-3" onclick="goNext()" disabled>
            Pokračovať — Governance
            <svg width="15" height="15" viewBox="0 0 15 15" fill="none"><path d="M2.5 7.5h10M8.5 3.5l4 4-4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </button>
        </div>
      </div>
    </div>

    <!-- ==========================================
         SCREEN 4: GOVERNANCE (všetky otázky)
    ========================================== -->
    <div class="screen" id="screen-4">
      <div class="q-header">
        <div class="pill pill-g" style="margin-bottom:0">
          <div class="pill-icon">⚖️</div>
          <span class="pill-text">Governance — 4 otázky</span>
        </div>
      </div>
      <div class="q-blocks-card">

        <div class="q-block">
          <div class="q-num">Otázka 15 z 18</div>
          <div class="q-text">Máte jasne zdokumentované pravidlá, procesy a zodpovednosti vo firme?</div>
          <div class="answers" id="aw-15" data-qid="15"></div>
        </div><div class="q-divider"></div>

        <div class="q-block">
          <div class="q-num">Otázka 16 z 18</div>
          <div class="q-text">Pravidelne sledujete finančné zdravie a výkonnosť vašej organizácie?</div>
          <div class="answers" id="aw-16" data-qid="16"></div>
        </div><div class="q-divider"></div>

        <div class="q-block">
          <div class="q-num">Otázka 17 z 18</div>
          <div class="q-text">Strategicky investujete do dlhodobého rastu a rozvoja organizácie?</div>
          <div class="answers" id="aw-17" data-qid="17"></div>
        </div><div class="q-divider"></div>

        <div class="q-block">
          <div class="q-num">Otázka 18 z 18</div>
          <div class="q-text">Dôsledne dodržiavate platnú legislatívu a etické štandardy vo vašom odvetví?</div>
          <div class="answers" id="aw-18" data-qid="18"></div>
        </div>

        <div class="q-actions">
          <button class="btn btn-primary" id="nb-4" onclick="calcAndShow()" disabled>
            Zobraziť môj výsledok
            <svg width="15" height="15" viewBox="0 0 15 15" fill="none"><path d="M2.5 7.5h10M8.5 3.5l4 4-4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </button>
        </div>
      </div>
    </div>

    <!-- ==========================================
         SCREEN 5: RESULTS
    ========================================== -->
    <div class="screen" id="screen-5">

      <!-- Score header -->
      <div class="result-header">
        <div class="pill" id="r-badge">
          <div class="pill-icon" id="r-badge-icon">⭐</div>
          <span class="pill-text" id="r-badge-text">Výsledok</span>
        </div>

        <div class="gauge-wrap">
          <div class="gauge">
            <svg width="152" height="152" viewBox="0 0 152 152">
              <circle cx="76" cy="76" r="63" stroke="#E4EBE4" stroke-width="9" fill="none"/>
              <circle cx="76" cy="76" r="63"
                id="gaugeArc"
                stroke="#215C28" stroke-width="9" fill="none"
                stroke-linecap="round"
                stroke-dasharray="395.8" stroke-dashoffset="395.8"
                style="transition:stroke-dashoffset 1.3s cubic-bezier(.4,0,.2,1) .25s,stroke .5s"/>
            </svg>
            <div class="gauge-inner">
              <div class="gauge-pct" id="gaugePct">0%</div>
              <div class="gauge-sub">ESG skóre</div>
            </div>
          </div>
        </div>

        <h2 class="h2 r-title" id="r-title"></h2>
        <p class="r-desc" id="r-desc"></p>

        <!-- Informative disclaimer — on results screen -->
        <div class="result-disclaimer">
          ℹ️ Tento výsledok je informatívny a nepredstavuje oficiálne ESG hodnotenie ani certifikáciu.
          Slúži ako orientačný nástroj pre pochopenie vášho aktuálneho stavu v oblasti udržateľnosti.
        </div>
      </div>

      <!-- Breakdown by pillars -->
      <div class="breakdown-card">
        <div class="bd-title">Výsledok podľa pilierov</div>
        <div class="bd-row">
          <div class="bd-icon bd-icon-e">🌱</div>
          <div class="bd-info">
            <div class="bd-label">Environment</div>
            <div class="bd-track"><div class="bd-fill fill-e" id="bd-e"></div></div>
          </div>
          <div class="bd-pct" id="bp-e">0%</div>
        </div>
        <div class="bd-row">
          <div class="bd-icon bd-icon-s">🤝</div>
          <div class="bd-info">
            <div class="bd-label">Social</div>
            <div class="bd-track"><div class="bd-fill fill-s" id="bd-s"></div></div>
          </div>
          <div class="bd-pct" id="bp-s">0%</div>
        </div>
        <div class="bd-row">
          <div class="bd-icon bd-icon-g">⚖️</div>
          <div class="bd-info">
            <div class="bd-label">Governance</div>
            <div class="bd-track"><div class="bd-fill fill-g" id="bd-g"></div></div>
          </div>
          <div class="bd-pct" id="bp-g">0%</div>
        </div>
      </div>

      <!-- CTA + certificate email -->
      <div class="cta-card">
        <div class="cta-card-title" id="r-cta-title"></div>
        <p class="cta-card-desc" id="r-cta-desc"></p>
        <button class="btn btn-full" id="r-cta-btn"></button>

        <button class="cert-open-btn" onclick="openCertModal()">
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M8 1l1.8 4h4.2l-3.4 2.5 1.3 4L8 9l-3.9 2.5 1.3-4L2 5h4.2z" stroke="var(--green-btn)" stroke-width="1.5" stroke-linejoin="round" fill="none"/></svg>
          Získať ESG certifikát
        </button>
      </div>

      <p class="result-foot">
        Ďakujeme, že sa zaoberáte zelenou budúcnosťou. Kontaktujte nás na
        <a href="mailto:info@esgeneo.com">info@esgeneo.com</a>
      </p>

    </div><!-- /screen-5 -->

  </div><!-- /screens -->
</div><!-- /app -->

<!-- =============================================
     CERTIFICATE MODAL
============================================= -->
<div class="modal-overlay" id="certModal" onclick="handleModalBackdrop(event)">
  <div class="modal-box" id="certModalBox">

    <!-- Close -->
    <button class="modal-close" onclick="closeCertModal()" aria-label="Zavrieť">
      <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
        <path d="M1 1l10 10M11 1L1 11" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
      </svg>
    </button>

    <!-- Dark certificate card -->
    <div class="cert-card">
      <div class="cert-deco-dot"></div>

      <!-- Top row: ESGeneo logo left + CarbonFree badge right -->
      <div class="cert-top-row">
        <div class="cert-esgeneo-logo">
          <img src="<?php echo esc_url(get_template_directory_uri().'/assets/esgeneo.png'); ?>" alt="ESGeneo">
        </div>
        <div class="cert-cf-badge">
          <img src="<?php echo esc_url(get_template_directory_uri().'/assets/cistelogo.png'); ?>" alt="CarbonFree" style="height:20px!important;width:auto!important;max-width:90px!important;display:block!important;object-fit:contain!important">
          <span>CarbonFree</span>
        </div>
      </div>

      <!-- Certificate heading + company -->
      <div class="cert-headline">Orientačný ESG certifikát</div>
      <div class="cert-company-name" id="certCompanyName">—</div>

      <!-- Score + pillars -->
      <div class="cert-scores-row">
        <div class="cert-main-score">
          <div class="cert-score-num" id="certScoreNum">0%</div>
          <div class="cert-score-lbl">ESG skóre</div>
        </div>
        <div class="cert-pillars">
          <div class="cert-pillar-row">
            <div class="cert-pillar-icon">🌱</div>
            <div class="cert-pillar-track"><div class="cert-pillar-fill cert-pf-e" id="cpf-e"></div></div>
            <div class="cert-pillar-pct" id="cpp-e">0%</div>
          </div>
          <div class="cert-pillar-row">
            <div class="cert-pillar-icon">🤝</div>
            <div class="cert-pillar-track"><div class="cert-pillar-fill cert-pf-s" id="cpf-s"></div></div>
            <div class="cert-pillar-pct" id="cpp-s">0%</div>
          </div>
          <div class="cert-pillar-row">
            <div class="cert-pillar-icon">⚖️</div>
            <div class="cert-pillar-track"><div class="cert-pillar-fill cert-pf-g" id="cpf-g"></div></div>
            <div class="cert-pillar-pct" id="cpp-g">0%</div>
          </div>
        </div>
      </div>

      <!-- Level + meta -->
      <div class="cert-level-row">
        <div class="cert-level-badge" id="certLevelBadge">
          <span id="certLevelIcon">⭐</span>
          <span id="certLevelText">Výsledok</span>
        </div>
        <div class="cert-meta-right">
          <div class="cert-id" id="certIdNum">ESG-000000</div>
          <div class="cert-date" id="certDateStr">—</div>
        </div>
      </div>
    </div><!-- /cert-card -->

    <!-- Send section -->
    <div class="modal-send">
      <div class="modal-send-title">Pošleme vám certifikát e-mailom</div>
      <p class="modal-send-desc">Zadajte váš e-mail a dostanete tento orientačný ESG certifikát priamo do schránky.</p>
      <div class="modal-input-row">
        <input class="modal-email-inp" type="email" id="modalEmail" placeholder="vas@email.sk" autocomplete="email">
        <button class="modal-send-btn" onclick="sendCert()">
          Odoslať
          <svg width="13" height="13" viewBox="0 0 13 13" fill="none" style="margin-left:4px"><path d="M2 6.5h9M7 3l3.5 3.5L7 10" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
      </div>
      <div class="modal-cert-ok" id="modalCertOk">
        <svg width="18" height="18" viewBox="0 0 18 18" fill="none"><circle cx="9" cy="9" r="8" fill="#E4F0E6"/><path d="M5.5 9l2.5 2.5L12.5 6" stroke="#215C28" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
        Certifikát bol odoslaný!
      </div>
    </div><!-- /modal-send -->

  </div><!-- /modal-box -->
</div><!-- /certModal -->

<!-- ═══════════════════════════════════════════
     HIDDEN A4 CERTIFICATE PRINT TEMPLATE
     595×842 px = A4 at 72dpi
═══════════════════════════════════════════ -->
<div id="cert-pdf-wrap" style="position:fixed;left:-9999px;top:0;width:595px;height:842px;overflow:hidden;z-index:-1" aria-hidden="true">
  <div style="position:relative;width:595px;height:842px;overflow:hidden">

    <!-- SVG background (swapped per level) -->
    <img id="cert-pdf-bg" src="" width="595" height="842"
         style="position:absolute;top:0;left:0;width:595px;height:842px;display:block" alt="">

    <!-- ── Company name overlay (covers static path[3] at Y:347-374) ── -->
    <div style="position:absolute;left:37px;top:335px;width:512px;height:50px;background:#003211;display:flex;align-items:center;justify-content:center">
      <div id="cert-pdf-company"
           style="color:#fff;font-family:Arial,Helvetica,sans-serif;font-size:22px;font-weight:800;text-align:center;letter-spacing:-0.3px;max-width:500px;overflow:hidden;white-space:nowrap;text-overflow:ellipsis"></div>
    </div>

    <!-- ── Score overlay (covers static path[5] at Y:406-421) ── -->
    <div style="position:absolute;left:37px;top:395px;width:512px;height:38px;background:#003211;display:flex;align-items:center;justify-content:center;gap:8px">
      <span id="cert-pdf-score-num"
            style="color:#fff;font-family:Arial,Helvetica,sans-serif;font-size:28px;font-weight:800;letter-spacing:-1px"></span>
      <span style="color:rgba(255,255,255,0.5);font-family:Arial,Helvetica,sans-serif;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.1em;margin-top:4px">ESG skóre</span>
    </div>

    <!-- ── Progress bar E (full cover + dynamic fill) ── -->
    <div style="position:absolute;left:115px;top:507px;width:378px;height:13px;border-radius:6.5px;overflow:hidden">
      <div style="position:absolute;inset:0;background:#003211"></div>
      <div style="position:absolute;inset:0;background:rgba(255,255,255,0.1);border-radius:6.5px"></div>
      <div id="cert-pdf-bar-e" style="position:absolute;left:0;top:0;height:100%;background:#4AC31F;border-radius:6.5px;width:0"></div>
    </div>
    <!-- E % label (covers path[10] at X:511-536, Y:514-520) -->
    <div style="position:absolute;left:494px;top:505px;width:54px;height:22px;background:#003211;display:flex;align-items:center">
      <span id="cert-pdf-pct-e" style="color:#fff;font-family:Arial,sans-serif;font-size:11px;font-weight:700"></span>
    </div>

    <!-- ── Progress bar S ── -->
    <div style="position:absolute;left:115px;top:570px;width:378px;height:13px;border-radius:6.5px;overflow:hidden">
      <div style="position:absolute;inset:0;background:#003211"></div>
      <div style="position:absolute;inset:0;background:rgba(255,255,255,0.1);border-radius:6.5px"></div>
      <div id="cert-pdf-bar-s" style="position:absolute;left:0;top:0;height:100%;background:#FFB700;border-radius:6.5px;width:0"></div>
    </div>
    <!-- S % label (covers path[11] at X:511-536, Y:577-583) -->
    <div style="position:absolute;left:494px;top:568px;width:54px;height:22px;background:#003211;display:flex;align-items:center">
      <span id="cert-pdf-pct-s" style="color:#fff;font-family:Arial,sans-serif;font-size:11px;font-weight:700"></span>
    </div>

    <!-- ── Progress bar G ── -->
    <div style="position:absolute;left:115px;top:633px;width:378px;height:13px;border-radius:6.5px;overflow:hidden">
      <div style="position:absolute;inset:0;background:#003211"></div>
      <div style="position:absolute;inset:0;background:rgba(255,255,255,0.1);border-radius:6.5px"></div>
      <div id="cert-pdf-bar-g" style="position:absolute;left:0;top:0;height:100%;background:#7DC19E;border-radius:6.5px;width:0"></div>
    </div>
    <!-- G % label (covers path[12] at X:511-536, Y:640-646) -->
    <div style="position:absolute;left:494px;top:631px;width:54px;height:22px;background:#003211;display:flex;align-items:center">
      <span id="cert-pdf-pct-g" style="color:#fff;font-family:Arial,sans-serif;font-size:11px;font-weight:700"></span>
    </div>

    <!-- ── Date badge (covers path[6] at X:193-373, Y:745-762) ── -->
    <div style="position:absolute;left:176px;top:727px;width:224px;height:48px;background:rgba(0,50,17,0.97);border-radius:24px;display:flex;align-items:center;justify-content:center">
      <span id="cert-pdf-date" style="color:#fff;font-family:Arial,sans-serif;font-size:11px;font-weight:600;letter-spacing:0.02em;text-align:center"></span>
    </div>

  </div>
</div>

<script>
/* ============================================
   STATE
============================================ */
let cur = 0;
const TOTAL = 6; // screens 0-5
const ans = {};
const lead = { name: '', size: '' };
let gdprOn = false;

// Last computed result — used by certificate modal
const result = { pct: 0, ePct: 0, sPct: 0, gPct: 0, level: 1 };

// Which q-IDs belong to which question screen
const SCREEN_QIDS = {
  2: [1,2,3,4,5,6,7,8],
  3: [9,10,11,12,13,14],
  4: [15,16,17,18]
};

// 3 progress segments → screens 2,3,4
const SEG_META = {
  2: { idx:0, cls:'e', label:'Environment', dot:'#3A7D44' },
  3: { idx:1, cls:'s', label:'Social',      dot:'#D4941C' },
  4: { idx:2, cls:'g', label:'Governance',  dot:'#5A7A62' },
};

/* ============================================
   BUILD ANSWER CARDS
============================================ */
function buildAnswers() {
  document.querySelectorAll('.answers').forEach(wrap => {
    const qid = parseInt(wrap.dataset.qid);
    wrap.innerHTML = [
      { label: 'Áno',                   val: 2, pts: '2 b' },
      { label: 'Čiastočne / Plánujeme', val: 1, pts: '1 b' },
      { label: 'Nie',                   val: 0, pts: '0 b' },
    ].map(o => `
      <div class="ans" data-qid="${qid}" data-val="${o.val}"
           onclick="pickAns(${qid},${o.val},this.parentElement)">
        <div class="rdot"></div>
        <span>${o.label}</span>
        <span class="ans-pts">${o.pts}</span>
      </div>`).join('');
  });
}

function pickAns(qid, val, wrap) {
  ans[qid] = val;
  wrap.querySelectorAll('.ans').forEach(c => {
    c.classList.remove('sel-yes','sel-partial','sel-no');
    if (parseInt(c.dataset.val) === val)
      c.classList.add(val===2 ? 'sel-yes' : val===1 ? 'sel-partial' : 'sel-no');
  });
  checkDone(cur);
}

function checkDone(idx) {
  const qids = SCREEN_QIDS[idx];
  if (!qids) return;
  const btn = document.getElementById(`nb-${idx}`);
  if (btn) btn.disabled = !qids.every(q => ans[q] !== undefined);
}

/* ============================================
   NAVIGATION
============================================ */
function showScreen(to, dir = 1) {
  const prevEl = document.getElementById(`screen-${cur}`);
  const nextEl = document.getElementById(`screen-${to}`);

  prevEl.classList.remove('active');
  prevEl.classList.add('out');
  setTimeout(() => prevEl.classList.remove('out'), 450);

  nextEl.style.transform = dir > 0 ? 'translateX(28px)' : 'translateX(-28px)';
  nextEl.style.opacity = '0';
  nextEl.classList.add('active');
  requestAnimationFrame(() => requestAnimationFrame(() => {
    nextEl.style.transform = '';
    nextEl.style.opacity = '';
  }));

  cur = to;
  refreshUI();

  // Scroll to top on each step change
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function goNext() { if (cur < TOTAL - 1) showScreen(cur + 1, 1); }
function goBack() { if (cur > 1) showScreen(cur - 1, -1); }

function refreshUI() {
  const back = document.getElementById('backBtn');
  const pw   = document.getElementById('progressWrap');

  if (cur >= 2 && cur <= 4) {
    back.classList.add('show');
    pw.classList.add('show');
    updateProgress();
  } else {
    back.classList.remove('show');
    pw.classList.remove('show');
  }
}

function updateProgress() {
  const m = SEG_META[cur];
  if (!m) return;

  document.getElementById('pLabel').textContent = m.label;
  document.getElementById('pDot').style.background = m.dot;
  document.getElementById('pStep').textContent = `Krok ${m.idx + 1} z 3`;

  // 3 segments
  for (let i = 0; i < 3; i++) {
    const s   = i + 2; // screen 2,3,4
    const seg = document.getElementById(`seg${i}`);
    const cls = SEG_META[s].cls;
    seg.className = 'seg';
    if (s < cur)      seg.classList.add(`${cls}-done`);
    else if (s === cur) seg.classList.add(`${cls}-active`);
  }
}

/* ============================================
   LEAD FORM
============================================ */
function pickSize(val) {
  lead.size = val;
  document.getElementById('sc-small').classList.toggle('selected', val === 'small');
  document.getElementById('sc-large').classList.toggle('selected', val === 'large');
  checkLead();
}

function toggleGdpr() {
  gdprOn = document.getElementById('fGdpr').checked;
  document.getElementById('gdprWrap').classList.toggle('on', gdprOn);
  checkLead();
}

function checkLead() {
  const name = document.getElementById('fName').value.trim();
  document.getElementById('leadBtn').disabled = !(name && lead.size && gdprOn);
}

function submitLead() {
  lead.name = document.getElementById('fName').value.trim();
  goNext();
}

/* ============================================
   SCORING
============================================ */
function calcAndShow() {
  // E: q1-8  max raw=16 × weight 1.0  = max 16
  // S: q9-14 max raw=12 × weight 0.75 = max 9
  // G: q15-18 max raw=8 × weight 0.5  = max 4
  // Total max weighted = 29

  let eRaw=0, sRaw=0, gRaw=0;
  for (let i=1;  i<=8;  i++) eRaw += (ans[i]||0);
  for (let i=9;  i<=14; i++) sRaw += (ans[i]||0);
  for (let i=15; i<=18; i++) gRaw += (ans[i]||0);

  const total = eRaw*1.0 + sRaw*0.75 + gRaw*0.5;
  const pct   = Math.round((total / 29) * 100);
  const ePct  = Math.round((eRaw / 16) * 100);
  const sPct  = Math.round((sRaw / 12) * 100);
  const gPct  = Math.round((gRaw / 8)  * 100);
  const level = pct <= 33 ? 1 : pct <= 65 ? 2 : 3;

  // Store for modal
  result.pct = pct; result.ePct = ePct; result.sPct = sPct; result.gPct = gPct; result.level = level;

  renderResults(pct, ePct, sPct, gPct, level);
  showScreen(5, 1);

  // Auto-show certificate modal after a brief delay
  setTimeout(openCertModal, 1800);

  // ═══════════════════════════════════════════════════════
  // INTEGRATION POINT — odošlite dáta na backend:
  //
  // Option A – EmailJS:
  //   emailjs.send('SERVICE_ID','TEMPLATE_ID',{
  //     name: lead.name, size: lead.size,
  //     score: pct, eScore: ePct, sScore: sPct, gScore: gPct, level
  //   });
  //
  // Option B – Fetch API:
  //   fetch('https://api.esgeneo.com/leads', {
  //     method:'POST', headers:{'Content-Type':'application/json'},
  //     body: JSON.stringify({ ...lead, pct, ePct, sPct, gPct, level, answers:ans })
  //   });
  //
  // Option C – Zapier/Make webhook:
  //   fetch('https://hooks.zapier.com/hooks/catch/YOUR_ID/',{
  //     method:'POST', body: JSON.stringify({ ...lead, pct, level })
  //   });
  // ═══════════════════════════════════════════════════════
  console.log('ESG result:', { ...lead, pct, ePct, sPct, gPct, level });
}

const LEVELS = {
  1: {
    icon: '🌱', text: 'Začiatok cesty',
    title: 'Ste na začiatku svojej ESG cesty.',
    desc:  'Máte priestor nastaviť pevné základy udržateľnosti. Každý krok dopredu sa počíta — a ten prvý je ten najdôležitejší.',
    ctaTitle: 'Prvý krok k ESG',
    ctaDesc:  'Pomôžeme vám nastaviť prvé konkrétne kroky k udržateľnosti.',
    ctaLabel: 'Začať s ESG',
    ctaUrl:   '/kontakt',
    ctaCls:   'btn btn-outline btn-full',
    arc:      '#5A7A62',
  },
  2: {
    icon: '📈', text: 'Na správnej ceste',
    title: 'Ste na správnej ceste k udržateľnosti.',
    desc:  'Niektoré kroky už robíte, no stále máte priestor posunúť ESG na vyššiu úroveň.',
    ctaTitle: 'Posuňte ESG vyššie',
    ctaDesc:  'Pomôžeme vám premeniť vaše aktivity na funkčný ESG systém.',
    ctaLabel: 'Zlepšiť ESG stratégiu',
    ctaUrl:   '/kontakt',
    ctaCls:   'btn btn-gold btn-full',
    arc:      '#D4941C',
  },
  3: {
    icon: '⭐', text: 'Zodpovedná organizácia',
    title: 'Patríte medzi zodpovedné organizácie.',
    desc:  'Máte dobrý základ. Teraz je čas svoju udržateľnosť merať, reportovať a komunikovať svetu.',
    ctaTitle: 'Certifikujte váš úspech',
    ctaDesc:  'Pomôžeme vám s reportingom, certifikáciou a ďalším rastom ESG.',
    ctaLabel: 'Získať ESG certifikát',
    ctaUrl:   '/kontakt',
    ctaCls:   'btn btn-primary btn-full',
    arc:      '#215C28',
  },
};

function renderResults(pct, ePct, sPct, gPct, level) {
  const L = LEVELS[level];

  // Badge
  document.getElementById('r-badge-icon').textContent = L.icon;
  document.getElementById('r-badge-text').textContent = L.text;

  // Arc
  setTimeout(() => {
    document.getElementById('gaugeArc').style.stroke = L.arc;
    document.getElementById('gaugeArc').style.strokeDashoffset = 395.8 - (pct/100)*395.8;
  }, 200);

  // Animated counter
  animNum('gaugePct', 0, pct, 1100, '%');

  // Text
  document.getElementById('r-title').textContent    = L.title;
  document.getElementById('r-desc').textContent     = L.desc;
  document.getElementById('r-cta-title').textContent = L.ctaTitle;
  document.getElementById('r-cta-desc').textContent  = L.ctaDesc;

  const btn = document.getElementById('r-cta-btn');
  btn.className = L.ctaCls;
  btn.textContent = L.ctaLabel;
  btn.onclick = () => { window.location.href = L.ctaUrl; };

  // Bars
  setTimeout(() => {
    document.getElementById('bd-e').style.width = ePct + '%';
    document.getElementById('bd-s').style.width = sPct + '%';
    document.getElementById('bd-g').style.width = gPct + '%';
    document.getElementById('bp-e').textContent = ePct + '%';
    document.getElementById('bp-s').textContent = sPct + '%';
    document.getElementById('bp-g').textContent = gPct + '%';
  }, 400);
}

function animNum(id, from, to, dur, suffix = '') {
  const el = document.getElementById(id);
  const t0 = performance.now();
  const tick = now => {
    const p = Math.min((now - t0) / dur, 1);
    const e = p < 0.5 ? 2*p*p : -1+(4-2*p)*p;
    el.textContent = Math.round(from + (to - from) * e) + suffix;
    if (p < 1) requestAnimationFrame(tick);
  };
  requestAnimationFrame(tick);
}

/* ============================================
   CERTIFICATE MODAL
============================================ */
function openCertModal() {
  const L = LEVELS[result.level];

  // Populate company name
  document.getElementById('certCompanyName').textContent = lead.name || 'Vaša organizácia';

  // Score
  document.getElementById('certScoreNum').textContent = result.pct + '%';

  // Level badge
  document.getElementById('certLevelIcon').textContent = L.icon;
  document.getElementById('certLevelText').textContent = L.text;

  // Cert ID + date
  const id = 'ESG-' + Math.floor(100000 + Math.random() * 900000);
  const now = new Date();
  const dateStr = now.toLocaleDateString('sk-SK', { day:'2-digit', month:'long', year:'numeric' });
  document.getElementById('certIdNum').textContent = id;
  document.getElementById('certDateStr').textContent = dateStr;

  // Pillar bars (reset then animate)
  ['e','s','g'].forEach(k => {
    document.getElementById(`cpf-${k}`).style.width = '0%';
    document.getElementById(`cpp-${k}`).textContent = '0%';
  });

  // Open overlay
  document.getElementById('certModal').classList.add('open');
  document.body.style.overflow = 'hidden';

  // Animate bars after open transition
  setTimeout(() => {
    document.getElementById('cpf-e').style.width = result.ePct + '%';
    document.getElementById('cpf-s').style.width = result.sPct + '%';
    document.getElementById('cpf-g').style.width = result.gPct + '%';
    document.getElementById('cpp-e').textContent = result.ePct + '%';
    document.getElementById('cpp-s').textContent = result.sPct + '%';
    document.getElementById('cpp-g').textContent = result.gPct + '%';
  }, 320);
}

function closeCertModal() {
  document.getElementById('certModal').classList.remove('open');
  document.body.style.overflow = '';
}

function handleModalBackdrop(e) {
  if (e.target === document.getElementById('certModal')) closeCertModal();
}

/* ============================================
   POPULATE + CAPTURE CERTIFICATE PDF
============================================ */
async function buildCertPdf() {
  const themeUrl = '<?php echo esc_url( get_template_directory_uri() ); ?>';
  const bgImg = document.getElementById('cert-pdf-bg');

  // Load correct SVG background (level 1/2/3)
  bgImg.src = themeUrl + '/assets/cert-' + result.level + '.svg';
  await new Promise(resolve => {
    if (bgImg.complete && bgImg.naturalWidth > 0) { resolve(); return; }
    bgImg.onload  = resolve;
    bgImg.onerror = resolve;
    setTimeout(resolve, 5000);
  });

  // Populate dynamic content
  const now = new Date();
  const dateStr = now.toLocaleDateString('sk-SK', { day: '2-digit', month: 'long', year: 'numeric' });
  const certId  = 'ESG-' + Math.floor(100000 + Math.random() * 900000);

  document.getElementById('cert-pdf-company').textContent  = lead.name || '';
  document.getElementById('cert-pdf-score-num').textContent = result.pct + '%';
  document.getElementById('cert-pdf-bar-e').style.width    = (result.ePct / 100 * 378) + 'px';
  document.getElementById('cert-pdf-bar-s').style.width    = (result.sPct / 100 * 378) + 'px';
  document.getElementById('cert-pdf-bar-g').style.width    = (result.gPct / 100 * 378) + 'px';
  document.getElementById('cert-pdf-pct-e').textContent    = result.ePct + '%';
  document.getElementById('cert-pdf-pct-s').textContent    = result.sPct + '%';
  document.getElementById('cert-pdf-pct-g').textContent    = result.gPct + '%';
  document.getElementById('cert-pdf-date').textContent     = dateStr + ' · ' + certId;

  // Small delay to ensure layout is painted
  await new Promise(r => setTimeout(r, 120));

  // Capture with html2canvas
  const wrap = document.getElementById('cert-pdf-wrap');
  const canvas = await html2canvas(wrap, {
    scale: 1,
    useCORS: true,
    allowTaint: true,
    backgroundColor: '#003211',
    logging: false,
    width: 595,
    height: 842,
    x: 0,
    y: 0,
  });

  // Convert to PDF (A4: 210×297 mm)
  const { jsPDF } = window.jspdf;
  const pdf = new jsPDF({ unit: 'mm', format: 'a4', orientation: 'portrait' });
  pdf.addImage(canvas.toDataURL('image/png'), 'PNG', 0, 0, 210, 297);
  return pdf.output('datauristring').split(',')[1];
}

/* ============================================
   SEND CERTIFICATE (with PDF attachment)
============================================ */
async function sendCert() {
  const emailEl = document.getElementById('modalEmail');
  const email = emailEl.value.trim();
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
    emailEl.focus();
    return;
  }

  const btn = document.querySelector('.modal-send-btn');
  btn.disabled = true;

  let pdfBase64 = '';
  if (typeof html2canvas === 'function' && window.jspdf) {
    try {
      btn.textContent = 'Generuje PDF\u2026';
      const pdfPromise = buildCertPdf();
      const timeout    = new Promise(r => setTimeout(() => r(''), 12000));
      pdfBase64 = await Promise.race([pdfPromise, timeout]);
    } catch (e) {
      console.warn('PDF generation skipped:', e);
    }
  }

  btn.textContent = 'Odosiela sa\u2026';

  const ajaxUrl = (typeof ESG_AJAX !== 'undefined') ? ESG_AJAX.url : '/wp-admin/admin-ajax.php';
  const nonce   = (typeof ESG_AJAX !== 'undefined') ? ESG_AJAX.nonce : '';

  const data = new FormData();
  data.append('action',  'esg_send_cert');
  data.append('nonce',   nonce);
  data.append('email',   email);
  data.append('firma',   lead.name  || '');
  data.append('velkost', lead.size  || '');
  data.append('skore',   result.pct);
  data.append('e_skore', result.ePct);
  data.append('s_skore', result.sPct);
  data.append('g_skore', result.gPct);
  data.append('uroven',  result.level);
  if (pdfBase64) data.append('pdf_b64', pdfBase64);

  fetch(ajaxUrl, { method: 'POST', body: data })
    .then(r => r.json())
    .then(res => {
      if (res.success) {
        document.getElementById('modalCertOk').classList.add('show');
        btn.textContent = 'Odoslan\xe9 \u2713';
      } else {
        btn.textContent = 'Odosla\u0165';
        btn.disabled = false;
        alert('Chyba: ' + (res.data || 'Sk\xfaste znova.'));
      }
    })
    .catch(() => {
      btn.textContent = 'Odosla\u0165';
      btn.disabled = false;
      alert('Chyba pri odoslan\xed. Sk\xfaste znova.');
    });
}

/* ============================================
   INIT
============================================ */
document.addEventListener('DOMContentLoaded', () => {
  buildAnswers();
  document.getElementById('fName').addEventListener('input', checkLead);
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeCertModal();
  });
});
</script>
<?php wp_footer(); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
</body>
</html>
