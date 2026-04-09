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
      const card = document.getElementById('certModalBox').querySelector('.cert-card');
      const pdfPromise = (async () => {
        const canvas = await html2canvas(card, {
          scale: 2, useCORS: true, allowTaint: true, backgroundColor: '#0D2B12', logging: false,
        });
        const { jsPDF } = window.jspdf;
        const pdf   = new jsPDF({ unit: 'mm', format: 'a4', orientation: 'portrait' });
        const pageW = pdf.internal.pageSize.getWidth();
        const margin = 15;
        const imgW  = pageW - margin * 2;
        const imgH  = (canvas.height / canvas.width) * imgW;
        pdf.addImage(canvas.toDataURL('image/png'), 'PNG', margin, margin, imgW, imgH);
        return pdf.output('datauristring').split(',')[1];
      })();
      const timeout = new Promise(resolve => setTimeout(() => resolve(''), 6000));
      pdfBase64 = await Promise.race([pdfPromise, timeout]);
    } catch (e) {
      console.warn('PDF generation skipped:', e);
    }
  }

  btn.textContent = 'Odosiela sa\u2026';

  const data = new FormData();
  data.append('action',  'esg_send_cert');
  data.append('nonce',   ESG_AJAX.nonce);
  data.append('email',   email);
  data.append('firma',   lead.name  || '');
  data.append('velkost', lead.size  || '');
  data.append('skore',   result.pct);
  data.append('e_skore', result.ePct);
  data.append('s_skore', result.sPct);
  data.append('g_skore', result.gPct);
  data.append('uroven',  result.level);
  if (pdfBase64) data.append('pdf_b64', pdfBase64);

  fetch(ESG_AJAX.url, { method: 'POST', body: data })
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