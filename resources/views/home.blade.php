<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pulse Studios — Fashion Manufacturing Platform</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth;font-size:16px}
body{background:#FAF8F4;color:#1A1208;font-family:'DM Sans',sans-serif;overflow-x:hidden;line-height:1.6}
::-webkit-scrollbar{width:3px}
::-webkit-scrollbar-track{background:#FAF8F4}
::-webkit-scrollbar-thumb{background:#C9922A}
img{display:block;max-width:100%}
a{text-decoration:none;color:inherit}

/* ── CSS VARS ── */
:root{
  --ivory:#FAF8F4;
  --cream:#F3EFE8;
  --white:#FFFFFF;
  --espresso:#1A1208;
  --gold:#C9922A;
  --gold-light:#F5E4C0;
  --gold-mid:#E8C882;
  --stone:#8C7B6B;
  --stone-light:#C4B8AC;
  --border:rgba(26,18,8,0.09);
  --border-gold:rgba(201,146,42,0.3);
  --serif:'Cormorant Garamond',Georgia,serif;
  --sans:'DM Sans',sans-serif;
  --mono:'DM Mono',monospace;
}

/* ── GOLD RULE ── */
.rule{height:1px;background:linear-gradient(90deg,transparent,var(--gold-mid),transparent);border:none;margin:0}
.rule-v{width:1px;background:linear-gradient(180deg,transparent,var(--gold-mid),transparent)}

/* ── NAV ── */
nav{
  position:fixed;top:0;left:0;right:0;z-index:200;
  height:76px;
  display:flex;align-items:center;justify-content:space-between;
  padding:0 64px;
  background:rgba(250,248,244,0.92);
  backdrop-filter:blur(16px);
  border-bottom:1px solid var(--border);
  transition:background 0.3s,box-shadow 0.3s;
}
nav.scrolled{box-shadow:0 2px 24px rgba(26,18,8,0.06)}

.nav-logo{
  font-family:var(--serif);
  font-size:22px;font-weight:600;
  letter-spacing:0.04em;
  color:var(--espresso);
  display:flex;align-items:center;gap:10px;
}
.nav-logo-mark{
  width:32px;height:32px;
  border:1.5px solid var(--gold);
  border-radius:50%;
  display:flex;align-items:center;justify-content:center;
  position:relative;
}
.nav-logo-mark::after{
  content:'';
  width:8px;height:8px;
  border-radius:50%;
  background:var(--gold);
  animation:pulse-ring 2.4s ease-in-out infinite;
}
@keyframes pulse-ring{
  0%,100%{transform:scale(1);opacity:1}
  50%{transform:scale(0.6);opacity:0.5}
}

.nav-links{
  display:flex;gap:40px;list-style:none;
  font-size:13px;font-weight:400;letter-spacing:0.04em;
  color:var(--stone);
}
.nav-links a{transition:color 0.2s;position:relative}
.nav-links a::after{
  content:'';
  position:absolute;bottom:-4px;left:0;right:0;height:1px;
  background:var(--gold);
  transform:scaleX(0);transform-origin:left;
  transition:transform 0.3s;
}
.nav-links a:hover{color:var(--espresso)}
.nav-links a:hover::after{transform:scaleX(1)}

.nav-actions{display:flex;align-items:center;gap:12px}

/* ── BUTTONS ── */
.btn{
  font-family:var(--sans);
  font-size:12px;font-weight:500;
  letter-spacing:0.1em;text-transform:uppercase;
  border:none;cursor:pointer;
  display:inline-flex;align-items:center;gap:8px;
  transition:all 0.25s ease;
  white-space:nowrap;
}
.btn-ghost{
  padding:10px 22px;
  background:transparent;
  border:1px solid var(--border);
  color:var(--stone);
  border-radius:2px;
}
.btn-ghost:hover{border-color:var(--gold);color:var(--espresso)}
.btn-gold{
  padding:12px 28px;
  background:var(--espresso);
  color:var(--gold-light);
  border-radius:2px;
  border:1px solid var(--espresso);
}
.btn-gold:hover{background:var(--gold);color:var(--espresso);border-color:var(--gold)}
.btn-gold-outline{
  padding:16px 40px;
  background:transparent;
  border:1px solid var(--gold);
  color:var(--gold);
  border-radius:2px;
  font-size:12px;
}
.btn-gold-outline:hover{background:var(--gold);color:var(--white)}
.btn-large{
  padding:18px 52px;
  background:var(--espresso);
  color:var(--gold-light);
  border-radius:2px;
  font-size:12px;letter-spacing:0.12em;
  border:1px solid var(--espresso);
}
.btn-large:hover{background:var(--gold);color:var(--espresso);border-color:var(--gold)}
.btn-large-outline{
  padding:18px 52px;
  background:transparent;
  border:1px solid rgba(250,248,244,0.3);
  color:rgba(250,248,244,0.8);
  border-radius:2px;
  font-size:12px;letter-spacing:0.12em;
}
.btn-large-outline:hover{background:rgba(250,248,244,0.1);border-color:rgba(250,248,244,0.6);color:#FAF8F4}

/* ── HERO ── */
.hero{
  min-height:100vh;
  display:grid;grid-template-columns:1fr 1fr;
  padding-top:76px;
  position:relative;
}
.hero-left{
  display:flex;flex-direction:column;justify-content:center;
  padding:80px 64px 80px 64px;
  border-right:1px solid var(--border);
  position:relative;
}
.hero-eyebrow{
  font-family:var(--mono);
  font-size:11px;letter-spacing:0.16em;text-transform:uppercase;
  color:var(--gold);
  margin-bottom:32px;
  display:flex;align-items:center;gap:12px;
}
.hero-eyebrow::before{content:'';width:32px;height:1px;background:var(--gold)}
.hero-title{
  font-family:var(--serif);
  font-size:clamp(52px,6vw,88px);
  font-weight:300;
  line-height:1.0;
  letter-spacing:-0.01em;
  color:var(--espresso);
  margin-bottom:32px;
}
.hero-title em{
  font-style:italic;
  font-weight:300;
  color:var(--gold);
}
.hero-subtitle{
  font-size:16px;font-weight:300;
  color:var(--stone);
  line-height:1.75;
  max-width:400px;
  margin-bottom:48px;
}
.hero-actions{display:flex;gap:14px;align-items:center;margin-bottom:72px}
.hero-stats{
  display:flex;gap:0;
  border-top:1px solid var(--border);
  padding-top:32px;
}
.hero-stat{
  flex:1;
  padding-right:32px;
  border-right:1px solid var(--border);
  margin-right:32px;
}
.hero-stat:last-child{border-right:none;margin-right:0;padding-right:0}
.stat-val{
  font-family:var(--serif);
  font-size:36px;font-weight:600;
  color:var(--espresso);
  line-height:1;margin-bottom:6px;
}
.stat-lbl{
  font-family:var(--mono);
  font-size:10px;letter-spacing:0.12em;text-transform:uppercase;
  color:var(--stone-light);
}
.hero-right{
  position:relative;overflow:hidden;
}
.hero-img{
  width:100%;height:100%;
  object-fit:cover;object-position:center;
}
.hero-img-overlay{
  position:absolute;inset:0;
  background:linear-gradient(to right,rgba(250,248,244,0.18) 0%,transparent 40%);
}
.hero-badge{
  position:absolute;bottom:48px;left:48px;
  background:rgba(250,248,244,0.95);
  backdrop-filter:blur(12px);
  border:1px solid var(--border-gold);
  padding:20px 28px;
  border-radius:2px;
}
.hero-badge-val{
  font-family:var(--serif);
  font-size:28px;font-weight:600;
  color:var(--espresso);line-height:1;
}
.hero-badge-lbl{
  font-size:11px;color:var(--stone);margin-top:4px;
  font-family:var(--mono);letter-spacing:0.08em;text-transform:uppercase;
}

/* ── SECTION COMMONS ── */
.section-wrap{max-width:1280px;margin:0 auto;padding:0 64px}
.section-eyebrow{
  font-family:var(--mono);
  font-size:10px;letter-spacing:0.18em;text-transform:uppercase;
  color:var(--gold);
  margin-bottom:20px;
  display:flex;align-items:center;gap:12px;
}
.section-eyebrow::before{content:'';width:24px;height:1px;background:var(--gold)}
.section-title{
  font-family:var(--serif);
  font-size:clamp(34px,4vw,58px);
  font-weight:300;line-height:1.05;
  letter-spacing:-0.01em;
  color:var(--espresso);
  margin-bottom:18px;
}
.section-title em{font-style:italic;color:var(--gold)}
.section-body{
  font-size:16px;font-weight:300;
  color:var(--stone);
  line-height:1.75;
  max-width:520px;
}

/* ── TICKER ── */
.ticker-wrap{
  background:var(--espresso);
  padding:16px 0;overflow:hidden;
  border-top:1px solid rgba(201,146,42,0.2);
  border-bottom:1px solid rgba(201,146,42,0.2);
}
.ticker-track{display:flex;gap:0;width:max-content;animation:tick 28s linear infinite}
@keyframes tick{0%{transform:translateX(0)}100%{transform:translateX(-50%)}}
.ticker-item{
  display:flex;align-items:center;gap:20px;
  padding:0 32px;
  font-family:var(--mono);font-size:11px;
  letter-spacing:0.14em;text-transform:uppercase;
  color:rgba(245,228,192,0.55);
  white-space:nowrap;
}
.ticker-item .ti{font-size:14px;color:var(--gold);opacity:0.6}

/* ── CAPABILITIES ── */
.capabilities{padding:120px 0}
.caps-head{
  display:grid;grid-template-columns:1fr 1fr;
  gap:80px;align-items:end;
  margin-bottom:72px;
}
.caps-grid{
  display:grid;grid-template-columns:repeat(3,1fr);
  gap:1px;
  background:var(--border);
  border:1px solid var(--border);
}
.cap-card{
  background:var(--white);
  padding:0;overflow:hidden;
  transition:background 0.3s;
  cursor:pointer;
  display:flex;flex-direction:column;
}
.cap-card:hover{background:var(--ivory)}
.cap-card-img{
  height:220px;overflow:hidden;
  position:relative;
}
.cap-card-img img{
  width:100%;height:100%;
  object-fit:cover;object-position:center;
  transition:transform 0.6s ease;
}
.cap-card:hover .cap-card-img img{transform:scale(1.04)}
.cap-card-body{padding:28px 28px 32px}
.cap-card-icon{
  width:36px;height:36px;
  border:1px solid var(--border-gold);
  border-radius:50%;
  display:flex;align-items:center;justify-content:center;
  color:var(--gold);margin-bottom:16px;
  font-size:16px;
}
.cap-card-name{
  font-family:var(--serif);
  font-size:20px;font-weight:500;
  color:var(--espresso);margin-bottom:8px;
  line-height:1.2;
}
.cap-card-desc{font-size:13px;color:var(--stone);line-height:1.65;font-weight:300}

/* ── ADVANTAGES ── */
.advantages{
  padding:120px 0;
  background:var(--espresso);
  position:relative;overflow:hidden;
}
.advantages::before{
  content:'';
  position:absolute;
  top:0;left:0;right:0;bottom:0;
  background-image:
    linear-gradient(rgba(201,146,42,0.04) 1px,transparent 1px),
    linear-gradient(90deg,rgba(201,146,42,0.04) 1px,transparent 1px);
  background-size:80px 80px;
}
.adv-inner{position:relative;z-index:1}
.adv-eyebrow{
  font-family:var(--mono);font-size:10px;
  letter-spacing:0.18em;text-transform:uppercase;
  color:var(--gold);margin-bottom:20px;
  display:flex;align-items:center;gap:12px;
}
.adv-eyebrow::before{content:'';width:24px;height:1px;background:var(--gold)}
.adv-title{
  font-family:var(--serif);
  font-size:clamp(36px,4vw,60px);
  font-weight:300;line-height:1.05;
  color:var(--gold-light);
  margin-bottom:72px;
}
.adv-title em{font-style:italic;color:var(--gold)}
.adv-grid{
  display:grid;grid-template-columns:repeat(3,1fr);
  gap:1px;background:rgba(201,146,42,0.12);
  border:1px solid rgba(201,146,42,0.12);
}
.adv-card{
  background:var(--espresso);
  padding:48px 40px;
  position:relative;overflow:hidden;
  transition:background 0.3s;
}
.adv-card:hover{background:rgba(201,146,42,0.04)}
.adv-card::before{
  content:'';
  position:absolute;top:0;left:0;right:0;height:1px;
  background:var(--gold);
  transform:scaleX(0);transform-origin:left;
  transition:transform 0.4s ease;
}
.adv-card:hover::before{transform:scaleX(1)}
.adv-num{
  font-family:var(--serif);
  font-size:72px;font-weight:300;
  color:rgba(201,146,42,0.12);
  line-height:1;margin-bottom:24px;
  letter-spacing:-0.02em;
}
.adv-icon{
  width:48px;height:48px;
  border:1px solid rgba(201,146,42,0.25);
  border-radius:50%;
  display:flex;align-items:center;justify-content:center;
  color:var(--gold);font-size:20px;
  margin-bottom:24px;
}
.adv-name{
  font-family:var(--serif);
  font-size:22px;font-weight:500;
  color:var(--gold-light);margin-bottom:12px;
}
.adv-desc{font-size:14px;color:rgba(197,178,155,0.7);line-height:1.7;font-weight:300}

/* ── PLATFORM ── */
.platform{padding:120px 0}
.platform-head{text-align:center;margin-bottom:80px}
.platform-head .section-body{margin:0 auto}
.features-mosaic{
  display:grid;
  grid-template-columns:repeat(12,1fr);
  grid-template-rows:auto;
  gap:1px;
  background:var(--border);
  border:1px solid var(--border);
}
.feat{
  background:var(--white);
  padding:44px 40px;
  transition:background 0.3s;
  position:relative;overflow:hidden;
}
.feat:hover{background:var(--ivory)}
.feat::after{
  content:'';
  position:absolute;bottom:0;left:0;right:0;height:2px;
  background:linear-gradient(90deg,var(--gold),var(--gold-mid));
  transform:scaleX(0);transform-origin:left;
  transition:transform 0.4s;
}
.feat:hover::after{transform:scaleX(1)}
.feat-1{grid-column:span 4}
.feat-2{grid-column:span 4}
.feat-3{grid-column:span 4}
.feat-4{grid-column:span 6}
.feat-5{grid-column:span 6}
.feat-num{
  font-family:var(--mono);
  font-size:11px;letter-spacing:0.1em;
  color:var(--stone-light);margin-bottom:24px;
}
.feat-icon{
  width:44px;height:44px;
  border:1px solid var(--border-gold);
  border-radius:50%;
  display:flex;align-items:center;justify-content:center;
  color:var(--gold);font-size:18px;
  margin-bottom:20px;
}
.feat-title{
  font-family:var(--serif);
  font-size:21px;font-weight:500;
  color:var(--espresso);margin-bottom:12px;
  line-height:1.2;
}
.feat-body{font-size:13px;color:var(--stone);line-height:1.7;font-weight:300}
.feat-tag{
  display:inline-flex;align-items:center;gap:6px;
  margin-top:20px;
  font-family:var(--mono);
  font-size:10px;letter-spacing:0.1em;text-transform:uppercase;
  color:var(--gold);
  padding:5px 14px;
  border:1px solid var(--border-gold);
  border-radius:100px;
  background:var(--gold-light);
}

/* ── STEPS ── */
.steps-section{
  padding:120px 0;
  background:var(--cream);
  border-top:1px solid var(--border);
  border-bottom:1px solid var(--border);
}
.steps-head{margin-bottom:72px}
.steps-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:0;border:1px solid var(--border)}
.step{
  padding:48px 36px;
  background:var(--white);
  border-right:1px solid var(--border);
  position:relative;overflow:hidden;
  transition:background 0.3s;
}
.step:last-child{border-right:none}
.step:hover{background:var(--ivory)}
.step-num-bg{
  position:absolute;bottom:-10px;right:-10px;
  font-family:var(--serif);
  font-size:120px;font-weight:600;
  color:rgba(26,18,8,0.03);
  line-height:1;
  pointer-events:none;
  user-select:none;
}
.step-num{
  font-family:var(--mono);
  font-size:11px;letter-spacing:0.15em;
  color:var(--gold);margin-bottom:24px;
}
.step-icon{
  width:44px;height:44px;
  border:1px solid var(--border-gold);
  border-radius:50%;
  display:flex;align-items:center;justify-content:center;
  color:var(--gold);font-size:18px;
  margin-bottom:20px;
  background:var(--gold-light);
}
.step-title{
  font-family:var(--serif);
  font-size:20px;font-weight:500;
  color:var(--espresso);margin-bottom:12px;
  position:relative;z-index:1;
}
.step-desc{font-size:13px;color:var(--stone);line-height:1.65;font-weight:300;position:relative;z-index:1}

/* ── QUALITY ── */
.quality{padding:120px 0}
.quality-grid{
  display:grid;grid-template-columns:1fr 1fr;
  gap:0;border:1px solid var(--border);
}
.quality-left{
  padding:80px 64px;
  border-right:1px solid var(--border);
  display:flex;flex-direction:column;justify-content:center;
}
.quality-right{
  padding:0;overflow:hidden;
  position:relative;
}
.quality-right img{
  width:100%;height:100%;
  object-fit:cover;object-position:center;
  transition:transform 0.6s ease;
}
.quality-right:hover img{transform:scale(1.03)}
.quality-items{display:flex;flex-direction:column;gap:0;margin-top:48px}
.qi{
  display:flex;gap:20px;align-items:flex-start;
  padding:24px 0;
  border-bottom:1px solid var(--border);
  transition:background 0.2s;
}
.qi:last-child{border-bottom:none}
.qi-icon{
  width:40px;height:40px;flex-shrink:0;
  border:1px solid var(--border-gold);border-radius:50%;
  display:flex;align-items:center;justify-content:center;
  color:var(--gold);font-size:16px;
  background:var(--gold-light);
}
.qi-title{
  font-family:var(--serif);
  font-size:16px;font-weight:500;
  color:var(--espresso);margin-bottom:4px;
}
.qi-desc{font-size:13px;color:var(--stone);line-height:1.6;font-weight:300}

/* ── TESTIMONIALS ── */
.testimonials{
  padding:120px 0;
  background:var(--cream);
  border-top:1px solid var(--border);
}
.test-head{text-align:center;margin-bottom:72px}
.test-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1px;background:var(--border)}
.test-card{
  background:var(--white);
  padding:48px 40px;
  transition:background 0.3s;
  position:relative;
}
.test-card:hover{background:var(--ivory)}
.test-card::before{
  content:'"';
  font-family:var(--serif);
  font-size:120px;line-height:0.8;
  color:var(--gold-light);
  position:absolute;top:24px;right:32px;
  pointer-events:none;
}
.test-stars{display:flex;gap:4px;color:var(--gold);font-size:14px;margin-bottom:24px}
.test-text{
  font-family:var(--serif);
  font-size:17px;font-weight:300;font-style:italic;
  color:var(--espresso);line-height:1.7;
  margin-bottom:32px;
}
.test-divider{height:1px;background:var(--border);margin-bottom:24px}
.test-author{display:flex;align-items:center;gap:14px}
.test-avatar{
  width:44px;height:44px;border-radius:50%;
  border:1px solid var(--border-gold);
  overflow:hidden;flex-shrink:0;
  background:var(--gold-light);
  display:flex;align-items:center;justify-content:center;
  font-family:var(--serif);font-size:16px;font-weight:600;color:var(--gold);
}
.test-name{font-size:14px;font-weight:500;color:var(--espresso);margin-bottom:2px}
.test-brand{font-size:12px;color:var(--stone);font-family:var(--mono);letter-spacing:0.06em}

/* ── GALLERY STRIP ── */
.gallery-strip{overflow:hidden;height:280px;position:relative;background:var(--espresso)}
.gallery-track{
  display:flex;gap:0;
  height:100%;
  width:max-content;
  animation:gallery-slide 35s linear infinite;
}
@keyframes gallery-slide{0%{transform:translateX(0)}100%{transform:translateX(-50%)}}
.gallery-item{
  height:100%;width:280px;flex-shrink:0;overflow:hidden;
  border-right:1px solid rgba(201,146,42,0.15);
}
.gallery-item img{width:100%;height:100%;object-fit:cover;transition:transform 0.6s}
.gallery-item:hover img{transform:scale(1.05)}

/* ── FAQ ── */
.faq-section{padding:120px 0}
.faq-wrap{max-width:800px;margin:0 auto;padding:0 64px}
.faq-head{text-align:center;margin-bottom:64px}
.faq-item{border-bottom:1px solid var(--border)}
.faq-q{
  width:100%;background:none;border:none;
  color:var(--espresso);
  font-family:var(--serif);font-size:19px;font-weight:400;
  text-align:left;padding:28px 0;
  cursor:pointer;
  display:flex;justify-content:space-between;align-items:center;gap:16px;
  transition:color 0.2s;
}
.faq-q:hover{color:var(--gold)}
.faq-q .faq-chevron{
  width:28px;height:28px;border-radius:50%;
  border:1px solid var(--border-gold);
  display:flex;align-items:center;justify-content:center;
  color:var(--gold);font-size:14px;flex-shrink:0;
  transition:all 0.3s;background:var(--gold-light);
}
.faq-item.open .faq-q .faq-chevron{background:var(--gold);color:var(--white);transform:rotate(45deg)}
.faq-a{
  max-height:0;overflow:hidden;
  transition:max-height 0.45s cubic-bezier(0.4,0,0.2,1);
}
.faq-item.open .faq-a{max-height:200px;padding-bottom:28px}
.faq-a p{font-size:15px;color:var(--stone);line-height:1.75;font-weight:300}

/* ── CTA BANNER ── */
.cta-section{
  padding:140px 0;
  background:var(--espresso);
  position:relative;overflow:hidden;
}
.cta-bg-img{
  position:absolute;inset:0;z-index:0;
  opacity:0.08;
}
.cta-bg-img img{width:100%;height:100%;object-fit:cover}
.cta-inner{position:relative;z-index:1;text-align:center}
.cta-title{
  font-family:var(--serif);
  font-size:clamp(44px,6vw,80px);
  font-weight:300;line-height:1.0;
  color:var(--gold-light);
  margin-bottom:24px;
  letter-spacing:-0.01em;
}
.cta-title em{font-style:italic;color:var(--gold)}
.cta-sub{font-size:17px;font-weight:300;color:rgba(197,178,155,0.7);margin-bottom:48px;max-width:480px;margin-left:auto;margin-right:auto}
.cta-actions{display:flex;gap:14px;justify-content:center;flex-wrap:wrap}

/* ── FOOTER ── */
footer{
  background:var(--espresso);
  border-top:1px solid rgba(201,146,42,0.2);
  padding:72px 64px 40px;
}
.footer-inner{max-width:1280px;margin:0 auto}
.footer-top{
  display:grid;grid-template-columns:2fr 1fr 1fr 1fr;
  gap:64px;margin-bottom:64px;
  padding-bottom:48px;
  border-bottom:1px solid rgba(201,146,42,0.12);
}
.footer-logo{
  font-family:var(--serif);font-size:24px;font-weight:500;
  color:var(--gold-light);
  display:flex;align-items:center;gap:12px;margin-bottom:16px;
}
.footer-tagline{font-size:13px;color:rgba(197,178,155,0.5);line-height:1.6;font-weight:300;max-width:260px}
.footer-col h4{
  font-family:var(--mono);font-size:10px;
  letter-spacing:0.15em;text-transform:uppercase;
  color:var(--gold);margin-bottom:20px;
}
.footer-col ul{list-style:none;display:flex;flex-direction:column;gap:12px}
.footer-col a{font-size:13px;color:rgba(197,178,155,0.5);transition:color 0.2s;font-weight:300}
.footer-col a:hover{color:var(--gold-light)}
.footer-bottom{
  display:flex;justify-content:space-between;align-items:center;
  font-size:12px;color:rgba(197,178,155,0.3);
  font-family:var(--mono);letter-spacing:0.04em;
  flex-wrap:wrap;gap:12px;
}

/* ── REVEAL ── */
.reveal{
  opacity:0;transform:translateY(28px);
  transition:opacity 0.75s ease,transform 0.75s ease;
}
.reveal.visible{opacity:1;transform:translateY(0)}

/* ── BRAND BAR ── */
.brand-bar{
  padding:56px 0;
  border-top:1px solid var(--border);
  border-bottom:1px solid var(--border);
  background:var(--white);
}
.brand-bar-inner{
  max-width:1280px;margin:0 auto;padding:0 64px;
  display:flex;align-items:center;justify-content:space-between;gap:48px;
}
.brand-bar-label{
  font-family:var(--mono);font-size:10px;
  letter-spacing:0.18em;text-transform:uppercase;
  color:var(--stone-light);white-space:nowrap;flex-shrink:0;
}
.brand-logos{
  display:flex;align-items:center;gap:48px;flex:1;justify-content:center;
}
.brand-name{
  font-family:var(--serif);font-size:20px;font-weight:600;
  color:var(--stone-light);letter-spacing:0.04em;
  opacity:0.6;transition:opacity 0.2s;
}
.brand-name:hover{opacity:1;color:var(--espresso)}

/* ── RESPONSIVE ── */
@media(max-width:1024px){
  nav{padding:0 32px}
  .nav-links{display:none}
  .hero{grid-template-columns:1fr;min-height:auto}
  .hero-right{height:50vw}
  .hero-left{padding:64px 32px}
  .section-wrap{padding:0 32px}
  .caps-head{grid-template-columns:1fr;gap:24px}
  .caps-grid{grid-template-columns:repeat(2,1fr)}
  .adv-grid,.features-mosaic .feat-1,.features-mosaic .feat-2,.features-mosaic .feat-3,
  .features-mosaic .feat-4,.features-mosaic .feat-5{grid-column:span 12}
  .features-mosaic{grid-template-columns:1fr}
  .steps-grid,.test-grid,.quality-grid{grid-template-columns:1fr}
  .quality-right{height:300px}
  .footer-top{grid-template-columns:1fr 1fr;gap:32px}
  footer{padding:48px 32px 32px}
  .brand-bar-inner{flex-wrap:wrap;padding:0 32px}
  .faq-wrap{padding:0 32px}
}
@media(prefers-reduced-motion:reduce){
  *,*::before,*::after{animation:none!important;transition-duration:0.01ms!important}
}
</style>
</head>
<body>

<!-- NAV -->
<nav id="nav">
  <div class="nav-logo">
    <div class="nav-logo-mark"></div>
    Pulse Studios
  </div>
  <ul class="nav-links">
    <li><a href="#capabilities">Capabilities</a></li>
    <li><a href="#platform">Platform</a></li>
    <li><a href="#process">Process</a></li>
    <li><a href="#quality">Quality</a></li>
    <li><a href="#faq">FAQ</a></li>
  </ul>
  <div class="nav-actions">
    <a href="#" class="btn btn-ghost">Sign In</a>
    <a href="#" class="btn btn-gold">Get Started <i class="ti ti-arrow-right"></i></a>
  </div>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="hero-left">
    <div class="hero-eyebrow">Fashion Manufacturing Platform</div>
    <h1 class="hero-title">
      Craft.<br>
      <em>Source.</em><br>
      Deliver.
    </h1>
    <p class="hero-subtitle">Work with specialised factories, lower minimums, and flexible production — all through one connected platform built for the brands of tomorrow.</p>
    <div class="hero-actions">
      <a href="#" class="btn btn-large">Start Building Free</a>
      <a href="#process" class="btn btn-gold-outline">See How It Works</a>
    </div>
    <div class="hero-stats">
      <div class="hero-stat">
        <div class="stat-val">50–100</div>
        <div class="stat-lbl">Min. Order Qty</div>
      </div>
      <div class="hero-stat">
        <div class="stat-val">5–8</div>
        <div class="stat-lbl">Week Lead Time</div>
      </div>
      <div class="hero-stat">
        <div class="stat-val">30+</div>
        <div class="stat-lbl">Vetted Factories</div>
      </div>
    </div>
  </div>
  <div class="hero-right">
    <img class="hero-img" src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=1200&q=85&auto=format&fit=crop" alt="Fashion atelier with fabric swatches" loading="eager">
    <div class="hero-img-overlay"></div>
    <div class="hero-badge">
      <div class="hero-badge-val">400+</div>
      <div class="hero-badge-lbl">Brands Served Worldwide</div>
    </div>
  </div>
</section>

<hr class="rule">

<!-- TICKER -->
<div class="ticker-wrap">
  <div class="ticker-track" id="ticker">
    <span class="ticker-item"><i class="ti ti-scissors"></i> Cut &amp; Sew</span>
    <span class="ticker-item"><i class="ti ti-cloud"></i> Outerwear</span>
    <span class="ticker-item"><i class="ti ti-bolt"></i> Activewear</span>
    <span class="ticker-item"><i class="ti ti-color-swatch"></i> Custom Denim</span>
    <span class="ticker-item"><i class="ti ti-wave-square"></i> Knitwear</span>
    <span class="ticker-item"><i class="ti ti-adjustments"></i> Headwear</span>
    <span class="ticker-item"><i class="ti ti-palette"></i> Screen Print</span>
    <span class="ticker-item"><i class="ti ti-needle-thread"></i> Embroidery</span>
    <span class="ticker-item"><i class="ti ti-diamond"></i> Sublimation</span>
    <span class="ticker-item"><i class="ti ti-droplet"></i> Custom Dyeing</span>
    <span class="ticker-item"><i class="ti ti-scissors"></i> Cut &amp; Sew</span>
    <span class="ticker-item"><i class="ti ti-cloud"></i> Outerwear</span>
    <span class="ticker-item"><i class="ti ti-bolt"></i> Activewear</span>
    <span class="ticker-item"><i class="ti ti-color-swatch"></i> Custom Denim</span>
    <span class="ticker-item"><i class="ti ti-wave-square"></i> Knitwear</span>
    <span class="ticker-item"><i class="ti ti-adjustments"></i> Headwear</span>
    <span class="ticker-item"><i class="ti ti-palette"></i> Screen Print</span>
    <span class="ticker-item"><i class="ti ti-needle-thread"></i> Embroidery</span>
    <span class="ticker-item"><i class="ti ti-diamond"></i> Sublimation</span>
    <span class="ticker-item"><i class="ti ti-droplet"></i> Custom Dyeing</span>
  </div>
</div>

<!-- CAPABILITIES -->
<section class="capabilities" id="capabilities">
  <div class="section-wrap">
    <div class="caps-head reveal">
      <div>
        <div class="section-eyebrow">Manufacturing Capabilities</div>
        <h2 class="section-title">More Than Any Single<br><em>Factory Can Offer</em></h2>
      </div>
      <div>
        <p class="section-body">With 30+ factories in our network, Pulse Studios covers the full range of apparel manufacturing — from intimate 50-piece drops to 3,000+ unit production runs without compromise.</p>
        <a href="#" class="btn btn-gold" style="margin-top:28px">Explore All Capabilities <i class="ti ti-arrow-right"></i></a>
      </div>
    </div>
    <div class="caps-grid reveal">
      <div class="cap-card">
        <div class="cap-card-img">
          <img src="https://images.unsplash.com/photo-1586790170083-2f9ceadc732d?w=600&q=80&auto=format&fit=crop" alt="Cut and sew manufacturing" loading="lazy">
        </div>
        <div class="cap-card-body">
          <div class="cap-card-icon"><i class="ti ti-scissors" aria-hidden="true"></i></div>
          <div class="cap-card-name">Cut &amp; Sew</div>
          <div class="cap-card-desc">All clothing types from jersey, fleece, french terry, and waffle knit — covering the full range of essential styles and fits.</div>
        </div>
      </div>
      <div class="cap-card">
        <div class="cap-card-img">
          <img src="https://images.unsplash.com/photo-1551698618-1dfe5d97d256?w=600&q=80&auto=format&fit=crop" alt="Outerwear jacket manufacturing" loading="lazy">
        </div>
        <div class="cap-card-body">
          <div class="cap-card-icon"><i class="ti ti-cloud-rain" aria-hidden="true"></i></div>
          <div class="cap-card-name">Outerwear</div>
          <div class="cap-card-desc">Jackets and pants in nylon, polyester, or cotton twill and canvas fabrics engineered for performance and style.</div>
        </div>
      </div>
      <div class="cap-card">
        <div class="cap-card-img">
          <img src="https://images.unsplash.com/photo-1483721310020-03333e577078?w=600&q=80&auto=format&fit=crop" alt="Activewear performance fabric" loading="lazy">
        </div>
        <div class="cap-card-body">
          <div class="cap-card-icon"><i class="ti ti-bolt" aria-hidden="true"></i></div>
          <div class="cap-card-name">Activewear</div>
          <div class="cap-card-desc">Engineered for high-intensity training, running, and yoga. Built from technical performance fabrics that move with the body.</div>
        </div>
      </div>
      <div class="cap-card">
        <div class="cap-card-img">
          <img src="https://images.unsplash.com/photo-1542272604-787c3835535d?w=600&q=80&auto=format&fit=crop" alt="Denim manufacturing" loading="lazy">
        </div>
        <div class="cap-card-body">
          <div class="cap-card-icon"><i class="ti ti-wash" aria-hidden="true"></i></div>
          <div class="cap-card-name">Denim</div>
          <div class="cap-card-desc">Various washes and constructions — from raw selvedge to fully distressed and faded. Custom developments welcome.</div>
        </div>
      </div>
      <div class="cap-card">
        <div class="cap-card-img">
          <img src="https://images.unsplash.com/photo-1620799140408-edc6dcb6d633?w=600&q=80&auto=format&fit=crop" alt="Knitwear manufacturing" loading="lazy">
        </div>
        <div class="cap-card-body">
          <div class="cap-card-icon"><i class="ti ti-wave-square" aria-hidden="true"></i></div>
          <div class="cap-card-name">Knitwear</div>
          <div class="cap-card-desc">Custom gauge and construction knitwear including mohair, merino, and technical knit blends with full development support.</div>
        </div>
      </div>
      <div class="cap-card">
        <div class="cap-card-img">
          <img src="https://images.unsplash.com/photo-1521369909029-2afed882baee?w=600&q=80&auto=format&fit=crop" alt="Headwear caps manufacturing" loading="lazy">
        </div>
        <div class="cap-card-body">
          <div class="cap-card-icon"><i class="ti ti-diamond" aria-hidden="true"></i></div>
          <div class="cap-card-name">Headwear</div>
          <div class="cap-card-desc">Basecaps, dad caps, and 5-panel fits from high-quality woven fabrics. Full construction, colour, and brim options available.</div>
        </div>
      </div>
    </div>
  </div>
</section>

<hr class="rule">

<!-- GALLERY STRIP -->
<div class="gallery-strip">
  <div class="gallery-track" id="gallery">
    <div class="gallery-item"><img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&q=75&auto=format&fit=crop" alt="Fashion production" loading="lazy"></div>
    <div class="gallery-item"><img src="https://images.unsplash.com/photo-1565084888279-aca607ecce0c?w=400&q=75&auto=format&fit=crop" alt="Factory interior" loading="lazy"></div>
    <div class="gallery-item"><img src="https://images.unsplash.com/photo-1558769132-cb1aea458c5e?w=400&q=75&auto=format&fit=crop" alt="Garment quality check" loading="lazy"></div>
    <div class="gallery-item"><img src="https://images.unsplash.com/photo-1586790170083-2f9ceadc732d?w=400&q=75&auto=format&fit=crop" alt="Sewing detail" loading="lazy"></div>
    <div class="gallery-item"><img src="https://images.unsplash.com/photo-1551698618-1dfe5d97d256?w=400&q=75&auto=format&fit=crop" alt="Outerwear detail" loading="lazy"></div>
    <div class="gallery-item"><img src="https://images.unsplash.com/photo-1542272604-787c3835535d?w=400&q=75&auto=format&fit=crop" alt="Denim detail" loading="lazy"></div>
    <div class="gallery-item"><img src="https://images.unsplash.com/photo-1620799140408-edc6dcb6d633?w=400&q=75&auto=format&fit=crop" alt="Knitwear process" loading="lazy"></div>
    <div class="gallery-item"><img src="https://images.unsplash.com/photo-1483721310020-03333e577078?w=400&q=75&auto=format&fit=crop" alt="Performance fabric" loading="lazy"></div>
    <div class="gallery-item"><img src="https://images.unsplash.com/photo-1521369909029-2afed882baee?w=400&q=75&auto=format&fit=crop" alt="Cap production" loading="lazy"></div>
    <!-- duplicate for seamless loop -->
    <div class="gallery-item"><img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&q=75&auto=format&fit=crop" alt="Fashion production" loading="lazy"></div>
    <div class="gallery-item"><img src="https://images.unsplash.com/photo-1565084888279-aca607ecce0c?w=400&q=75&auto=format&fit=crop" alt="Factory interior" loading="lazy"></div>
    <div class="gallery-item"><img src="https://images.unsplash.com/photo-1558769132-cb1aea458c5e?w=400&q=75&auto=format&fit=crop" alt="Garment quality check" loading="lazy"></div>
    <div class="gallery-item"><img src="https://images.unsplash.com/photo-1586790170083-2f9ceadc732d?w=400&q=75&auto=format&fit=crop" alt="Sewing detail" loading="lazy"></div>
    <div class="gallery-item"><img src="https://images.unsplash.com/photo-1551698618-1dfe5d97d256?w=400&q=75&auto=format&fit=crop" alt="Outerwear detail" loading="lazy"></div>
    <div class="gallery-item"><img src="https://images.unsplash.com/photo-1542272604-787c3835535d?w=400&q=75&auto=format&fit=crop" alt="Denim detail" loading="lazy"></div>
    <div class="gallery-item"><img src="https://images.unsplash.com/photo-1620799140408-edc6dcb6d633?w=400&q=75&auto=format&fit=crop" alt="Knitwear process" loading="lazy"></div>
    <div class="gallery-item"><img src="https://images.unsplash.com/photo-1483721310020-03333e577078?w=400&q=75&auto=format&fit=crop" alt="Performance fabric" loading="lazy"></div>
    <div class="gallery-item"><img src="https://images.unsplash.com/photo-1521369909029-2afed882baee?w=400&q=75&auto=format&fit=crop" alt="Cap production" loading="lazy"></div>
  </div>
</div>

<!-- ADVANTAGES -->
<section class="advantages">
  <div class="section-wrap adv-inner">
    <div class="reveal">
      <div class="adv-eyebrow">Why Pulse Studios</div>
      <h2 class="adv-title">Supercharge Your<br><em>Sourcing.</em></h2>
    </div>
    <div class="adv-grid reveal">
      <div class="adv-card">
        <div class="adv-num">01</div>
        <div class="adv-icon"><i class="ti ti-rocket" aria-hidden="true"></i></div>
        <div class="adv-name">Faster Production</div>
        <div class="adv-desc">We instantly detect open factory capacity across our network, so you skip the waitlist and enter production without delay or uncertainty.</div>
      </div>
      <div class="adv-card">
        <div class="adv-num">02</div>
        <div class="adv-icon"><i class="ti ti-chart-line" aria-hidden="true"></i></div>
        <div class="adv-name">Real Market Pricing</div>
        <div class="adv-desc">Quotes benchmarked against 1,000+ similar orders and multiple supplier bids. Know you're paying exactly what the market costs — nothing more.</div>
      </div>
      <div class="adv-card">
        <div class="adv-num">03</div>
        <div class="adv-icon"><i class="ti ti-topology-star" aria-hidden="true"></i></div>
        <div class="adv-name">Everything In One Place</div>
        <div class="adv-desc">Cut &amp; sew, knitwear, denim, outerwear, caps, and more — every manufacturing capability accessible through a single connected platform.</div>
      </div>
    </div>
  </div>
</section>

<!-- PLATFORM -->
<section class="platform" id="platform">
  <div class="section-wrap">
    <div class="platform-head reveal">
      <div class="section-eyebrow">The Platform</div>
      <h2 class="section-title">One Digital Platform for<br><em>Global Production</em></h2>
      <p class="section-body">Manufacturing at the touch of a button. Extend your supply chain with virtually limitless capacity and specialised capabilities — all in one place.</p>
    </div>
    <div class="features-mosaic reveal">
      <div class="feat feat-1">
        <div class="feat-num">01 / 05</div>
        <div class="feat-icon"><i class="ti ti-pencil-plus" aria-hidden="true"></i></div>
        <div class="feat-title">Create Without Limits</div>
        <div class="feat-body">Build custom garments from scratch or use our curated library of fabrics and trims to move faster and reduce spec time significantly.</div>
        <div class="feat-tag"><i class="ti ti-color-swatch" aria-hidden="true"></i> Design Tool</div>
      </div>
      <div class="feat feat-2">
        <div class="feat-num">02 / 05</div>
        <div class="feat-icon"><i class="ti ti-message-dots" aria-hidden="true"></i></div>
        <div class="feat-title">Product-Linked Communication</div>
        <div class="feat-body">Every conversation stays attached to the product. Pin comments to tech packs so feedback and revisions never get lost in endless email chains.</div>
        <div class="feat-tag"><i class="ti ti-users" aria-hidden="true"></i> Collaboration</div>
      </div>
      <div class="feat feat-3">
        <div class="feat-num">03 / 05</div>
        <div class="feat-icon"><i class="ti ti-receipt" aria-hidden="true"></i></div>
        <div class="feat-title">Instant Free Quotes</div>
        <div class="feat-body">Get real-time price estimates as you build — including volume pricing across hubs and full landed cost comparison before you commit to anything.</div>
        <div class="feat-tag"><i class="ti ti-currency-pound" aria-hidden="true"></i> Pricing Engine</div>
      </div>
      <div class="feat feat-4">
        <div class="feat-num">04 / 05</div>
        <div class="feat-icon"><i class="ti ti-robot" aria-hidden="true"></i></div>
        <div class="feat-title">Co-Pilot AI Assistance</div>
        <div class="feat-body">Ask sourcing questions, get manufacturing guidance, or build full tech packs through a conversational workflow — from prompt to production-ready specifications. Our AI understands garment construction, fabric properties, and factory requirements so you never have to guess.</div>
        <div class="feat-tag"><i class="ti ti-sparkles" aria-hidden="true"></i> AI-Powered</div>
      </div>
      <div class="feat feat-5">
        <div class="feat-num">05 / 05</div>
        <div class="feat-icon"><i class="ti ti-satellite" aria-hidden="true"></i></div>
        <div class="feat-title">Live Production Tracking</div>
        <div class="feat-body">Track progress, monitor quality checkpoints, and get your products delivered reliably with full supply chain visibility. Every status update across every factory in one place — so you're never left wondering where your order is.</div>
        <div class="feat-tag"><i class="ti ti-map-pin" aria-hidden="true"></i> Real-Time Tracking</div>
      </div>
    </div>
  </div>
</section>

<!-- PROCESS -->
<section class="steps-section" id="process">
  <div class="section-wrap">
    <div class="steps-head reveal">
      <div class="section-eyebrow">The Process</div>
      <h2 class="section-title">Four Steps to<br><em>Production</em></h2>
    </div>
    <div class="steps-grid reveal">
      <div class="step">
        <div class="step-num-bg">01</div>
        <div class="step-num">STEP 01</div>
        <div class="step-icon"><i class="ti ti-search" aria-hidden="true"></i></div>
        <div class="step-title">Feasibility Check</div>
        <div class="step-desc">Instantly receive feedback on feasibility, estimated costs, and production timelines — before you've committed anything.</div>
      </div>
      <div class="step">
        <div class="step-num-bg">02</div>
        <div class="step-num">STEP 02</div>
        <div class="step-icon"><i class="ti ti-file-description" aria-hidden="true"></i></div>
        <div class="step-title">Tech Pack Creation</div>
        <div class="step-desc">Use preconfigured library assets or build fully custom specifications from scratch. Our co-pilot guides you through every field.</div>
      </div>
      <div class="step">
        <div class="step-num-bg">03</div>
        <div class="step-num">STEP 03</div>
        <div class="step-icon"><i class="ti ti-building-factory" aria-hidden="true"></i></div>
        <div class="step-title">Matching &amp; Pricing</div>
        <div class="step-desc">Receive instant quotes and start production with vetted, specialised suppliers matched exactly to your product requirements.</div>
      </div>
      <div class="step">
        <div class="step-num-bg">04</div>
        <div class="step-num">STEP 04</div>
        <div class="step-icon"><i class="ti ti-truck-delivery" aria-hidden="true"></i></div>
        <div class="step-title">Produce &amp; Track</div>
        <div class="step-desc">Track progress, monitor quality at every checkpoint, and receive your products delivered reliably and on schedule.</div>
      </div>
    </div>
  </div>
</section>

<!-- QUALITY -->
<section class="quality" id="quality">
  <div class="section-wrap">
    <div class="quality-grid reveal">
      <div class="quality-left">
        <div class="section-eyebrow">Quality Management</div>
        <h2 class="section-title">Fewer Rounds.<br><em>Better Results.</em></h2>
        <p class="section-body">A quality management system built to ensure you receive a high-quality garment to spec every single time — without the back-and-forth.</p>
        <div class="quality-items">
          <div class="qi">
            <div class="qi-icon"><i class="ti ti-checks" aria-hidden="true"></i></div>
            <div>
              <div class="qi-title">Full Quality Tracking</div>
              <div class="qi-desc">Documented approvals, inspections, and complete history across every production run.</div>
            </div>
          </div>
          <div class="qi">
            <div class="qi-icon"><i class="ti ti-clipboard-list" aria-hidden="true"></i></div>
            <div>
              <div class="qi-title">Standard Operating Procedures</div>
              <div class="qi-desc">SOPs enforced across all suppliers ensure consistent output regardless of factory location.</div>
            </div>
          </div>
          <div class="qi">
            <div class="qi-icon"><i class="ti ti-eye" aria-hidden="true"></i></div>
            <div>
              <div class="qi-title">Continuous Performance Monitoring</div>
              <div class="qi-desc">Vetted network with ongoing factory scoring — only the best remain in the network.</div>
            </div>
          </div>
          <div class="qi">
            <div class="qi-icon"><i class="ti ti-camera" aria-hidden="true"></i></div>
            <div>
              <div class="qi-title">Visual Approval Workflow</div>
              <div class="qi-desc">View and approve photos and inspection reports on Pulse Studios before anything ships.</div>
            </div>
          </div>
        </div>
      </div>
      <div class="quality-right">
        <img src="https://images.unsplash.com/photo-1558769132-cb1aea458c5e?w=900&q=85&auto=format&fit=crop" alt="Quality inspection inside a garment factory" loading="lazy">
      </div>
    </div>
  </div>
</section>

<hr class="rule">

<!-- BRAND BAR -->
<div class="brand-bar">
  <div class="brand-bar-inner reveal">
    <div class="brand-bar-label">Trusted by 400+ brands</div>
    <div class="brand-logos">
      <div class="brand-name">Basketcase</div>
      <div class="brand-name">Jet Set</div>
      <div class="brand-name">Araris</div>
      <div class="brand-name">Sona CPH</div>
      <div class="brand-name">Fitz Studio</div>
    </div>
  </div>
</div>

<!-- TESTIMONIALS -->
<section class="testimonials">
  <div class="section-wrap">
    <div class="test-head reveal">
      <div class="section-eyebrow">Client Testimonials</div>
      <h2 class="section-title">Brands That Trust<br><em>Pulse Studios</em></h2>
    </div>
    <div class="test-grid reveal">
      <div class="test-card">
        <div class="test-stars">
          <i class="ti ti-star-filled" aria-hidden="true"></i><i class="ti ti-star-filled" aria-hidden="true"></i><i class="ti ti-star-filled" aria-hidden="true"></i><i class="ti ti-star-filled" aria-hidden="true"></i><i class="ti ti-star-filled" aria-hidden="true"></i>
        </div>
        <div class="test-text">Pulse Studios cut our sampling time in half. The platform made communicating revisions seamless and we entered production faster than ever before.</div>
        <div class="test-divider"></div>
        <div class="test-author">
          <div class="test-avatar">BG</div>
          <div>
            <div class="test-name">Basketcase Gallery</div>
            <div class="test-brand">Custom Hoodies · Cut &amp; Sew</div>
          </div>
        </div>
      </div>
      <div class="test-card">
        <div class="test-stars">
          <i class="ti ti-star-filled" aria-hidden="true"></i><i class="ti ti-star-filled" aria-hidden="true"></i><i class="ti ti-star-filled" aria-hidden="true"></i><i class="ti ti-star-filled" aria-hidden="true"></i><i class="ti ti-star-filled" aria-hidden="true"></i>
        </div>
        <div class="test-text">The pricing transparency alone is worth it. We benchmarked against our old suppliers and saved 22% on our first run. The quality was better, too.</div>
        <div class="test-divider"></div>
        <div class="test-author">
          <div class="test-avatar">JS</div>
          <div>
            <div class="test-name">Jet Set</div>
            <div class="test-brand">Crewneck · Fleece Production</div>
          </div>
        </div>
      </div>
      <div class="test-card">
        <div class="test-stars">
          <i class="ti ti-star-filled" aria-hidden="true"></i><i class="ti ti-star-filled" aria-hidden="true"></i><i class="ti ti-star-filled" aria-hidden="true"></i><i class="ti ti-star-filled" aria-hidden="true"></i><i class="ti ti-star-filled" aria-hidden="true"></i>
        </div>
        <div class="test-text">As a knitwear brand, finding the right factory was always our biggest pain. Pulse matched us with a specialist we would never have found on our own.</div>
        <div class="test-divider"></div>
        <div class="test-author">
          <div class="test-avatar">AR</div>
          <div>
            <div class="test-name">Araris Studio</div>
            <div class="test-brand">Custom Knitwear · Mohair</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FAQ -->
<section class="faq-section" id="faq">
  <div class="faq-wrap">
    <div class="faq-head reveal">
      <div class="section-eyebrow" style="justify-content:center;display:flex">Frequently Asked</div>
      <h2 class="section-title" style="text-align:center">Common <em>Questions</em></h2>
    </div>
    <div class="faq-list">
      <div class="faq-item open">
        <button class="faq-q">What is your Minimum Order Quantity?<span class="faq-chevron"><i class="ti ti-plus"></i></span></button>
        <div class="faq-a"><p>Pulse Studios accepts orders starting from 50 units per style, with some variation depending on fabric type and construction complexity. Certain technical outerwear styles require a minimum of 100 units.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-q">Can I create clothing completely from scratch?<span class="faq-chevron"><i class="ti ti-plus"></i></span></button>
        <div class="faq-a"><p>Yes — our platform supports fully custom garment development from a blank canvas. You can upload your own designs, reference images, or use our curated fabric and trim library to build your tech pack.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-q">What do I need to get started?<span class="faq-chevron"><i class="ti ti-plus"></i></span></button>
        <div class="faq-a"><p>Just a concept. You don't need a completed tech pack to begin. Our co-pilot walks you through every step — from initial sketch to production-ready specifications.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-q">How much does it cost to use the platform?<span class="faq-chevron"><i class="ti ti-plus"></i></span></button>
        <div class="faq-a"><p>Creating an account and receiving quotes is completely free. You only pay when you start production — our fee is built into a transparent per-unit pricing model with no hidden costs.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-q">What are typical sampling and production timelines?<span class="faq-chevron"><i class="ti ti-plus"></i></span></button>
        <div class="faq-a"><p>Sampling typically takes 2–3 weeks. Full production runs are delivered within 5–8 weeks after sample approval. Rush production options are available for select capabilities.</p></div>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-section">
  <div class="cta-bg-img">
    <img src="https://images.unsplash.com/photo-1565084888279-aca607ecce0c?w=1800&q=60&auto=format&fit=crop" alt="" aria-hidden="true">
  </div>
  <div class="section-wrap cta-inner reveal">
    <div class="section-eyebrow adv-eyebrow" style="justify-content:center;margin-bottom:24px">Get Started Today</div>
    <h2 class="cta-title">Ready to Build Your<br><em>Collection?</em></h2>
    <p class="cta-sub">Join 400+ brands manufacturing smarter with the Pulse Studios factory network. Start for free — no commitment required.</p>
    <div class="cta-actions">
      <a href="#" class="btn btn-large">Start Building Free <i class="ti ti-arrow-right"></i></a>
      <a href="#" class="btn btn-large-outline">Talk to Sales</a>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="footer-inner">
    <div class="footer-top">
      <div>
        <div class="footer-logo">
          <div class="nav-logo-mark" style="border-color:rgba(201,146,42,0.4)"></div>
          Pulse Studios
        </div>
        <div class="footer-tagline">The connected platform for modern fashion manufacturing. Lower minimums, faster timelines, better results.</div>
      </div>
      <div class="footer-col">
        <h4>Platform</h4>
        <ul>
          <li><a href="#">Capabilities</a></li>
          <li><a href="#">Factory Network</a></li>
          <li><a href="#">Quality System</a></li>
          <li><a href="#">Pricing</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Company</h4>
        <ul>
          <li><a href="#">About Us</a></li>
          <li><a href="#">Blog</a></li>
          <li><a href="#">Careers</a></li>
          <li><a href="#">Press</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Support</h4>
        <ul>
          <li><a href="#">Documentation</a></li>
          <li><a href="#">Contact</a></li>
          <li><a href="#">Privacy Policy</a></li>
          <li><a href="#">Terms of Service</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <div>© 2026 Pulse Studios. All rights reserved.</div>
      <div>Crafted for fashion brands who move fast.</div>
    </div>
  </div>
</footer>

<script>
// ── SCROLL REVEAL ──
const ro = new IntersectionObserver(entries => {
  entries.forEach(e => { if(e.isIntersecting) e.target.classList.add('visible') })
}, { threshold: 0.08, rootMargin: '0px 0px -32px 0px' })
document.querySelectorAll('.reveal').forEach(el => ro.observe(el))

// ── STAGGER CHILDREN ──
document.querySelectorAll('.caps-grid .cap-card, .adv-grid .adv-card, .steps-grid .step, .test-grid .test-card').forEach((el,i) => {
  el.style.transitionDelay = (i * 90) + 'ms'
  el.classList.add('reveal')
  ro.observe(el)
})

// ── NAV SCROLL STATE ──
const nav = document.getElementById('nav')
window.addEventListener('scroll', () => {
  nav.classList.toggle('scrolled', window.scrollY > 60)
}, { passive: true })

// ── FAQ ACCORDION ──
document.querySelectorAll('.faq-q').forEach(btn => {
  btn.addEventListener('click', () => {
    const item = btn.closest('.faq-item')
    const isOpen = item.classList.contains('open')
    document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('open'))
    if (!isOpen) item.classList.add('open')
  })
})

// ── GALLERY PAUSE ON HOVER ──
const galleryTrack = document.getElementById('gallery')
if(galleryTrack){
  galleryTrack.addEventListener('mouseenter',() => galleryTrack.style.animationPlayState = 'paused')
  galleryTrack.addEventListener('mouseleave',() => galleryTrack.style.animationPlayState = 'running')
}

// ── NUMBER COUNTER ANIMATION ──
function animateCounter(el, target, suffix='') {
  let start = 0
  const duration = 1800
  const step = timestamp => {
    if(!start) start = timestamp
    const progress = Math.min((timestamp - start) / duration, 1)
    const ease = 1 - Math.pow(1 - progress, 3)
    const current = Math.floor(ease * target)
    el.textContent = current + suffix
    if(progress < 1) requestAnimationFrame(step)
  }
  requestAnimationFrame(step)
}

// trigger counters when hero stats enter view
const statsObs = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if(e.isIntersecting) {
      statsObs.unobserve(e.target)
      const statEls = document.querySelectorAll('.stat-val')
      const vals = [100, 8, 30]
      const suffixes = ['+', ' Wks', '+']
      statEls.forEach((el, i) => animateCounter(el, vals[i], suffixes[i]))
    }
  })
}, { threshold: 0.5 })

const heroStats = document.querySelector('.hero-stats')
if(heroStats) statsObs.observe(heroStats)
</script>
</body>
</html>