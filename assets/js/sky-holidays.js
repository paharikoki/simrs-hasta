/* =========================================================
   sky-holidays.js — Indonesian special day decorations
   Pure CSS + inline SVG animations for the sky banner.
   Loaded BEFORE sky-weather.js (provides initHolidayBanner).
   =========================================================

   Priority: HOLIDAYS_YEAR (year-specific ranges) checked
   first so specific holidays override month-wide themes.
   ========================================================= */

/* Firework timeout IDs — tracked so we can kill them on FX reset */
var _fwTimers = [];

/* Dev test panel: set to false in production to skip init */
var HOLIDAY_DEV_PANEL = true;

/* ─────────────────────────────────────────────────────────
   1. SVG DECORATION BUILDERS
   ───────────────────────────────────────────────────────── */

function svgMosque(){
  return '<svg class="h-mosque" viewBox="0 0 200 100" preserveAspectRatio="xMidYMax meet" fill="currentColor">'
    // ── left minaret
    +'<rect x="2" y="8" width="9" height="92" rx="1"/>'
    +'<polygon points="6.5,0 1,8 12,8"/>'
    +'<rect x="0" y="22" width="13" height="2.5" rx="1"/>'
    +'<rect x="0" y="44" width="13" height="2" rx="1"/>'
    // ── right minaret
    +'<rect x="189" y="8" width="9" height="92" rx="1"/>'
    +'<polygon points="193.5,0 188,8 199,8"/>'
    +'<rect x="187" y="22" width="13" height="2.5" rx="1"/>'
    +'<rect x="187" y="44" width="13" height="2" rx="1"/>'
    // ── main body
    +'<rect x="16" y="62" width="168" height="38" rx="2"/>'
    // ── main dome
    +'<path d="M55,62 Q55,12 100,4 Q145,12 145,62 Z"/>'
    +'<circle cx="100" cy="3" r="2.5"/>'
    // ── left small dome
    +'<path d="M22,62 Q22,42 48,38 Q74,42 74,62 Z"/>'
    +'<circle cx="48" cy="37" r="1.8"/>'
    // ── right small dome
    +'<path d="M126,62 Q126,42 152,38 Q178,42 178,62 Z"/>'
    +'<circle cx="152" cy="37" r="1.8"/>'
    // ── arch entrance
    +'<path d="M86,100 L86,80 Q100,66 114,80 L114,100 Z" fill="rgba(0,0,0,0.15)"/>'
    // ── side windows
    +'<path d="M34,96 L34,82 Q42,74 50,82 L50,96 Z" fill="rgba(0,0,0,0.10)"/>'
    +'<path d="M150,96 L150,82 Q158,74 166,82 L166,96 Z" fill="rgba(0,0,0,0.10)"/>'
    +'</svg>';
}

function svgCrecentIslam(size){
  var s = size||40;
  return '<svg class="h-icrescent" style="top:48px;right:115px" viewBox="0 0 50 50" width="'+s+'" height="'+s+'">'
    +'<defs><mask id="hicm">'
    +'<circle cx="22" cy="22" r="18" fill="white"/>'
    +'<circle cx="30" cy="15" r="16" fill="black"/>'
    +'</mask></defs>'
    +'<circle cx="22" cy="22" r="18" fill="#FFD54F" mask="url(#hicm)"/>'
    +'<polygon points="38,8 39.5,12 43.5,12 40.2,14.8 41.4,19 38,16.5 34.6,19 35.8,14.8 32.5,12 36.5,12" fill="#FFD54F"/>'
    +'</svg>';
}

// Keep old name as alias (used nowhere but guard)
function svgCrescent(size){ return svgCrecentIslam(size); }

function svgTree(rightPx, h){
  var height = h || 85;
  var right  = (rightPx !== undefined) ? rightPx : 10;
  var ornColors = ['#E53935','#FFD700','#1E88E5','#00E676','#FF9100','#E040FB','#FFFFFF'];
  var ornaments = '';
  // Reduced to 8 spots for performance
  var spots = [
    {cx:35,cy:38},
    {cx:22,cy:56},{cx:48,cy:58},{cx:35,cy:54},
    {cx:16,cy:74},{cx:34,cy:72},{cx:50,cy:77},{cx:28,cy:82}
  ];
  for(var i=0;i<spots.length;i++){
    var r = (1.2+Math.random()*1.6).toFixed(1);
    var c = ornColors[Math.floor(Math.random()*ornColors.length)];
    var dur = (1.4+Math.random()*2).toFixed(1);
    var del = (Math.random()*3).toFixed(1);
    ornaments += '<circle cx="'+spots[i].cx+'" cy="'+spots[i].cy+'" r="'+r+'" fill="'+c+'" opacity=".9">';
    ornaments += '<animate attributeName="opacity" values=".3;1;.3" dur="'+dur+'s" begin="'+del+'s" repeatCount="indefinite"/>';
    ornaments += '</circle>';
  }
  return '<svg class="h-tree" style="right:'+right+'px" viewBox="0 0 70 110" height="'+height+'" preserveAspectRatio="xMidYMax meet">'
    +'<polygon class="h-tree-star" points="35,2 38,13 49,13 40,19 44,30 35,23 26,30 30,19 21,13 32,13" fill="#FFD700"/>'
    +'<polygon points="35,18 58,50 12,50" fill="#2d6a30"/>'
    +'<polygon points="35,34 62,68 8,68" fill="#1e5a28"/>'
    +'<polygon points="35,50 66,88 4,88" fill="#165220"/>'
    + ornaments
    +'<rect x="28" y="88" width="14" height="18" rx="2" fill="#5D4037"/>'
    +'</svg>';
}

function svgKetupat(){
  return '<svg class="h-ketupat" viewBox="0 0 32 52" width="22" height="36">'
    +'<line x1="16" y1="0" x2="16" y2="12" stroke="#A1887F" stroke-width="1.5"/>'
    +'<path d="M16,12 L28,26 L16,40 L4,26 Z" fill="#8BC34A" stroke="#689F38" stroke-width="1"/>'
    // weave pattern
    +'<line x1="10" y1="19" x2="22" y2="33" stroke="#689F38" stroke-width=".6"/>'
    +'<line x1="22" y1="19" x2="10" y2="33" stroke="#689F38" stroke-width=".6"/>'
    +'<line x1="16" y1="12" x2="16" y2="40" stroke="#689F38" stroke-width=".6"/>'
    +'<line x1="4" y1="26" x2="28" y2="26" stroke="#689F38" stroke-width=".6"/>'
    // tassel
    +'<line x1="16" y1="40" x2="14" y2="48" stroke="#A1887F" stroke-width="1"/>'
    +'<line x1="16" y1="40" x2="18" y2="48" stroke="#A1887F" stroke-width="1"/>'
    +'</svg>';
}

function svgLanternChinese(){
  return '<svg class="h-lantern" viewBox="0 0 34 58" width="30" height="50">'
    +'<line x1="17" y1="0" x2="17" y2="10" stroke="#FFB300" stroke-width="1.2"/>'
    +'<rect x="12" y="9" width="10" height="4" rx="1" fill="#FFB300"/>'
    +'<ellipse cx="17" cy="32" rx="14" ry="19" fill="#D32F2F"/>'
    +'<ellipse cx="17" cy="32" rx="14" ry="19" fill="none" stroke="#FFB300" stroke-width=".6"/>'
    // ribs
    +'<line x1="17" y1="13" x2="17" y2="51" stroke="#FFB300" stroke-width=".5" opacity=".5"/>'
    +'<ellipse cx="17" cy="32" rx="8" ry="19" fill="none" stroke="#FFB300" stroke-width=".4" opacity=".4"/>'
    // bottom
    +'<rect x="14" y="50" width="6" height="3" rx="1" fill="#FFB300"/>'
    // tassel
    +'<line x1="17" y1="53" x2="17" y2="58" stroke="#FFB300" stroke-width="1"/>'
    +'</svg>';
}

/* ── Petasan renteng (firecracker string) — pure SVG graphic ── */
function svgPetasan(){
  var s = '<svg class="h-petasan" viewBox="0 0 30 140" width="22" height="105">';
  // main rope
  s += '<line x1="15" y1="0" x2="15" y2="140" stroke="#8D6E63" stroke-width="1" opacity=".6"/>';
  // firecrackers — 6 crackers along the string
  var cols = ['#D32F2F','#C62828','#E53935','#B71C1C','#D32F2F','#C62828'];
  for(var i=0; i<6; i++){
    var cy = 12 + i * 22;
    var side = (i % 2 === 0) ? -1 : 1;
    var ox = 15 + side * 5;
    // fuse line
    s += '<line x1="15" y1="'+cy+'" x2="'+ox+'" y2="'+(cy-3)+'" stroke="#555" stroke-width=".6"/>';
    // cracker body
    s += '<rect x="'+(ox-4)+'" y="'+(cy-2)+'" width="8" height="14" rx="2" fill="'+cols[i]+'"/>';
    // gold band top
    s += '<rect x="'+(ox-4)+'" y="'+(cy-1)+'" width="8" height="2.5" rx=".8" fill="#FFD54F"/>';
    // gold band bottom
    s += '<rect x="'+(ox-4)+'" y="'+(cy+9)+'" width="8" height="2.5" rx=".8" fill="#FFD54F"/>';
    // fuse tip
    s += '<line x1="'+ox+'" y1="'+(cy-2)+'" x2="'+ox+'" y2="'+(cy-6)+'" stroke="#888" stroke-width=".5"/>';
  }
  s += '</svg>';
  return s;
}

/* Fanoos — classic Islamic/Ramadan lantern (green body, gold accents) */
function svgLanternIslamic(){
  return '<svg class="h-ilantern" viewBox="0 0 28 56" width="28" height="52">'
    // hanging rope
    +'<line x1="14" y1="0" x2="14" y2="7" stroke="#A07830" stroke-width="1.5"/>'
    // pointed crown
    +'<polygon points="14,6 9,14 19,14" fill="#C8972A"/>'
    +'<rect x="7" y="13" width="14" height="3" rx="1.5" fill="#C8972A"/>'
    // body (wide in middle, tapers at top and bottom)
    +'<path d="M 9,16 Q 2,22 2,34 Q 2,42 9,44 L 19,44 Q 26,42 26,34 Q 26,22 19,16 Z" fill="#1a5c1a"/>'
    // inner warm glow
    +'<path d="M 9,16 Q 2,22 2,34 Q 2,42 9,44 L 19,44 Q 26,42 26,34 Q 26,22 19,16 Z" fill="#FFD700" opacity=".07"/>'
    // horizontal cage bands
    +'<line x1="2.5" y1="26" x2="25.5" y2="26" stroke="#C8972A" stroke-width=".8"/>'
    +'<line x1="2.5" y1="34" x2="25.5" y2="34" stroke="#C8972A" stroke-width=".8"/>'
    // crescent symbol (overlapping circles — no text, pure SVG geometry)
    +'<circle cx="12" cy="30" r="5" fill="#FFD700" opacity=".75"/>'
    +'<circle cx="14.7" cy="28.5" r="4.5" fill="#1a5c1a"/>'
    // small star near crescent horn
    +'<circle cx="19.5" cy="27" r="1.5" fill="#FFD700" opacity=".65"/>'
    // lower cap ring
    +'<rect x="7" y="43" width="14" height="3" rx="1.5" fill="#C8972A"/>'
    // bottom cone
    +'<polygon points="14,46 9,52 19,52" fill="#C8972A"/>'
    // tassel
    +'<line x1="12.5" y1="52" x2="11.5" y2="56" stroke="#9A6E20" stroke-width=".9"/>'
    +'<line x1="14"   y1="52" x2="14"   y2="56" stroke="#9A6E20" stroke-width=".9"/>'
    +'<line x1="15.5" y1="52" x2="16.5" y2="56" stroke="#9A6E20" stroke-width=".9"/>'
    +'</svg>';
}

function svgFlag(h){
  var hh = h||80;
  return '<svg class="h-flag" viewBox="0 0 90 120" height="'+hh+'" preserveAspectRatio="xMidYMax meet">'
    +'<rect x="2" y="0" width="3" height="120" rx="1" fill="#9E9E9E"/>'
    +'<circle cx="3.5" cy="3" r="4" fill="#FFD700"/>'
    +'<g class="h-flag-cloth">'
    +'<rect x="5" y="6" width="65" height="25" rx="1" fill="#FF1744"/>'
    +'<rect x="5" y="31" width="65" height="25" rx="1" fill="#FFFFFF"/>'
    +'</g></svg>';
}

function svgQuran(){
  return '<svg class="h-quran" viewBox="0 0 50 40" width="50" height="40">'
    +'<rect x="5" y="4" width="40" height="32" rx="3" fill="#1B5E20"/>'
    +'<rect x="7" y="6" width="36" height="28" rx="2" fill="#2E7D32"/>'
    +'<path d="M25,10 L25,30" stroke="#FFD700" stroke-width=".6"/>'
    +'<path d="M12,8 Q25,15 38,8" fill="none" stroke="#FFD700" stroke-width=".5"/>'
    +'<path d="M12,32 Q25,25 38,32" fill="none" stroke="#FFD700" stroke-width=".5"/>'
    // ornament
    +'<circle cx="25" cy="20" r="5" fill="none" stroke="#FFD700" stroke-width=".6"/>'
    +'<circle cx="25" cy="20" r="2.5" fill="none" stroke="#FFD700" stroke-width=".4"/>'
    +'</svg>';
}

function svgSkylantern(){
  return '<svg class="h-skylantern" viewBox="0 0 24 36" width="20" height="30">'
    +'<ellipse cx="12" cy="14" rx="10" ry="12" fill="#FFA726" opacity=".85"/>'
    +'<ellipse cx="12" cy="14" rx="6" ry="8" fill="#FFD54F" opacity=".5"/>'
    +'<rect x="8" y="26" width="8" height="4" rx="1" fill="#E65100" opacity=".6"/>'
    +'<circle cx="12" cy="14" r="3" fill="#FFFF8D" opacity=".6"/>'
    +'</svg>';
}

function svgPetal(color){
  var c = color || '#FFFFFF';
  return '<svg class="h-petal" viewBox="0 0 14 14" width="12" height="12">'
    +'<ellipse cx="7" cy="5" rx="3" ry="5" fill="'+c+'" opacity=".85" transform="rotate(15 7 7)"/>'
    +'<ellipse cx="7" cy="5" rx="2.5" ry="4" fill="'+c+'" opacity=".6" transform="rotate(-20 7 7)"/>'
    +'</svg>';
}


/* ─────────────────────────────────────────────────────────
   2. FX PARTICLE BUILDERS
   ───────────────────────────────────────────────────────── */

function fxConfetti(box, n){
  var colors = ['#FF1744','#FFD600','#00E676','#2979FF','#FF9100','#D500F9'];
  var count = Math.min(n||14, 16);
  for(var i=0;i<count;i++){
    var d = document.createElement('div');
    d.className = 'h-confetti';
    d.style.left = (Math.random()*100)+'%';
    d.style.background = colors[Math.floor(Math.random()*colors.length)];
    d.style.animationDuration = (2+Math.random()*3).toFixed(1)+'s';
    d.style.animationDelay = (Math.random()*5).toFixed(1)+'s';
    d.style.width = (5+Math.random()*6)+'px';
    d.style.height = (8+Math.random()*8)+'px';
    box.appendChild(d);
  }
}

function fxSnow(box, n){
  var count = Math.min(n||14, 16);
  for(var i=0;i<count;i++){
    var d = document.createElement('div');
    d.className = 'h-snow';
    d.style.left = (Math.random()*100)+'%';
    var s = (3+Math.random()*5);
    d.style.width = s+'px'; d.style.height = s+'px';
    d.style.animationDuration = (3+Math.random()*4).toFixed(1)+'s';
    d.style.animationDelay = (Math.random()*6).toFixed(1)+'s';
    box.appendChild(d);
  }
}

function fxSparkle(box, n, color){
  var c = color||'#FFD700';
  var count = Math.min(n||12, 15);
  for(var i=0;i<count;i++){
    var d = document.createElement('div');
    d.className = 'h-sparkle';
    d.style.left = (Math.random()*100)+'%';
    d.style.top  = (Math.random()*100)+'%';
    var s = (2+Math.random()*3);
    d.style.width = s+'px'; d.style.height = s+'px';
    d.style.background = c;
    d.style.boxShadow  = '0 0 '+(3+Math.random()*4).toFixed(0)+'px '+c;
    d.style.animationDuration = (1.5+Math.random()*2.5).toFixed(1)+'s';
    d.style.animationDelay = (Math.random()*3).toFixed(1)+'s';
    box.appendChild(d);
  }
}

function fxPetal(box, n, color){
  var count = Math.min(n||12, 14);
  for(var i=0;i<count;i++){
    var wrap = document.createElement('div');
    wrap.style.cssText = 'position:absolute;top:-12px;left:'+(Math.random()*100)+'%;'
      +'animation:h-petalFall '+(3+Math.random()*3).toFixed(1)+'s linear '
      +(Math.random()*5).toFixed(1)+'s infinite;';
    wrap.innerHTML = svgPetal(color);
    box.appendChild(wrap);
  }
}

function fxLightray(box, n){
  var count = Math.min(n||5, 6);
  for(var i=0;i<count;i++){
    var d = document.createElement('div');
    d.className = 'h-ray';
    d.style.left = (10+Math.random()*80)+'%';
    d.style.width = (2+Math.random()*3)+'px';
    d.style.animationDuration = (2.5+Math.random()*3).toFixed(1)+'s';
    d.style.animationDelay = (Math.random()*4).toFixed(1)+'s';
    box.appendChild(d);
  }
}

function fxSkylantern(box, n){
  var count = Math.min(n||5, 6);
  for(var i=0;i<count;i++){
    var wrap = document.createElement('div');
    wrap.style.cssText = 'position:absolute;bottom:-50px;left:'+(10+Math.random()*80)+'%;'
      +'opacity:0;animation:h-skylanternRise '+(5+Math.random()*4).toFixed(1)+'s linear '
      +(Math.random()*6).toFixed(1)+'s infinite;';
    wrap.innerHTML = svgSkylantern();
    box.appendChild(wrap);
  }
}

function _cancelFireworks(){
  for(var i=0;i<_fwTimers.length;i++) clearTimeout(_fwTimers[i]);
  _fwTimers = [];
}

function fxFirework(box, n){
  var colors = ['#FF1744','#FFD600','#00E5FF','#FF9100','#E040FB','#76FF03'];
  var count = Math.min(n||3, 4); // cap at 4 for performance
  for(var i=0;i<count;i++){
    _launchFirework(box, colors, i*2.5);
  }
}

function _launchFirework(box, colors, baseDelay){
  var cx = 10+Math.random()*80;
  var boxH = box.offsetHeight || 130;
  var launchH = Math.round(boxH * (0.5 + Math.random()*0.35)); // 50-85% of container height
  var trailH  = 15+Math.random()*15;
  var launchDur = (0.7+Math.random()*0.4).toFixed(2);
  var burstDelay = (+launchDur + baseDelay).toFixed(2);
  var c = colors[Math.floor(Math.random()*colors.length)];

  // wrapper (full height of container)
  var wrap = document.createElement('div');
  wrap.className='h-fw-wrap';
  wrap.style.left = cx+'%';

  // trail (rocket going up from bottom)
  var trail = document.createElement('div');
  trail.className = 'h-fw-trail';
  trail.style.background = 'linear-gradient(to top,transparent,'+c+')';
  trail.style.setProperty('--launch-h', launchH+'px');
  trail.style.setProperty('--trail-h', trailH+'px');
  trail.style.animationDuration = launchDur+'s';
  trail.style.animationDelay = baseDelay+'s';
  wrap.appendChild(trail);

  // burst container — positioned from BOTTOM at launch peak
  var burst = document.createElement('div');
  burst.className = 'h-fw-burst';
  burst.style.bottom = launchH+'px';

  var dots = 10;
  for(var j=0;j<dots;j++){
    var angle = (j/dots)*Math.PI*2;
    var dist = 12+Math.random()*18;
    var dx = Math.cos(angle)*dist;
    var dy = Math.sin(angle)*dist - 5;
    var d = document.createElement('div');
    d.className = 'h-fw-dot';
    d.style.background = c;
    d.style.boxShadow = '0 0 4px '+c;
    d.style.setProperty('--dx', dx.toFixed(0)+'px');
    d.style.setProperty('--dy', dy.toFixed(0)+'px');
    d.style.animationDuration = (0.6+Math.random()*0.5).toFixed(2)+'s';
    d.style.animationDelay = burstDelay+'s';
    burst.appendChild(d);
  }
  wrap.appendChild(burst);
  box.appendChild(wrap);

  // repeat: re-launch after full cycle
  var cycle = (+burstDelay + 1.5) * 1000;
  var tid = setTimeout(function(){
    // remove expired timer from tracking array
    var idx = _fwTimers.indexOf(tid);
    if(idx > -1) _fwTimers.splice(idx, 1);
    // guard: stop if box was cleared or detached
    if(!box.parentNode || !wrap.parentNode) return;
    wrap.remove();
    _launchFirework(box, colors, 0);
  }, cycle);
  _fwTimers.push(tid);
}

function fxFire(box, n){
  var colors = ['#FF6D00','#FF9100','#FFD600','#FFAB00'];
  var count = Math.min(n||8, 10);
  for(var i=0;i<count;i++){
    var d = document.createElement('div');
    d.className = 'h-fire';
    d.style.left  = (70+Math.random()*25)+'%';
    d.style.background = colors[Math.floor(Math.random()*colors.length)];
    var s = (4+Math.random()*6);
    d.style.width = s+'px'; d.style.height = s+'px';
    d.style.animationDuration = (0.8+Math.random()*1.2).toFixed(1)+'s';
    d.style.animationDelay = (Math.random()*2).toFixed(1)+'s';
    box.appendChild(d);
  }
}

/* Crescent+star rendered in decor layer with inline positioning */
/* fxIcrescent removed — crescent is now a decor element positioned via inline style */


/* ─────────────────────────────────────────────────────────
   3. DECORATION COMPOSERS
   Each returns HTML for the .holiday-decor container.
   ───────────────────────────────────────────────────────── */

function _randomSpacedPositions(n, min, max, gap){
  var positions = [], attempts = 0;
  while(positions.length < n && attempts < 100){
    var p = min + Math.random()*(max-min);
    var ok = true;
    for(var k=0;k<positions.length;k++){ if(Math.abs(p-positions[k])<gap){ ok=false; break; } }
    if(ok) positions.push(Math.round(p));
    attempts++;
  }
  // fallback: evenly spaced
  if(positions.length < n){
    positions = [];
    var step = (max-min)/(n+1);
    for(var j=0;j<n;j++) positions.push(Math.round(min+step*(j+1)));
  }
  return positions;
}

function buildDecor(types){
  var html = '';
  for(var i=0; i<types.length; i++){
    switch(types[i]){
      case 'mosque':    html += svgMosque(); break;
      case 'icrescent': html += svgCrecentIslam(40); break;
      case 'crescent':  html += svgCrecentIslam(40); break;
      case 'ilantern':{
        var ilp = _randomSpacedPositions(3, 10, 250, 70);
        for(var a=0;a<3;a++){
          html += '<div style="position:absolute;top:0;right:'+ilp[a]+'px;animation-delay:'+(a*0.9)+'s" class="h-ilantern-wrap">'+svgLanternIslamic()+'</div>';
        }
        break;
      }
      case 'tree':{
        // 3 trees: big (right), medium (mid), small (left) — depth effect
        html += svgTree(188, 60);
        html += svgTree(100, 82);
        html += svgTree(0,  105);
        break;
      }
      case 'ketupat':{
        var kp = _randomSpacedPositions(3, 10, 250, 70);
        for(var c=0;c<3;c++){
          html += '<div style="position:absolute;top:0;right:'+kp[c]+'px;animation-delay:'+(c*0.8)+'s" class="h-ketupat-wrap">'+svgKetupat()+'</div>';
        }
        break;
      }
      case 'lantern':{
        var clp = _randomSpacedPositions(3, 10, 230, 65);
        for(var b=0;b<3;b++){
          html += '<div style="position:absolute;top:0;right:'+clp[b]+'px;animation-delay:'+(b*0.7)+'s" class="h-lantern-wrap">'+svgLanternChinese()+'</div>';
        }
        break;
      }
      case 'petasan':{
        var pp = _randomSpacedPositions(3, 5, 240, 60);
        for(var d=0;d<3;d++){
          html += '<div style="position:absolute;top:0;right:'+pp[d]+'px;animation-delay:'+(d*0.6)+'s" class="h-petasan-wrap">'+svgPetasan()+'</div>';
        }
        break;
      }
      case 'flag':      html += svgFlag(); break;
      case 'quran':     html += svgQuran(); break;
    }
  }
  return html;
}

function buildFx(types, container){
  for(var i=0; i<types.length; i++){
    var t = types[i];
    switch(t.name){
      case 'confetti':    fxConfetti(container, t.n); break;
      case 'snow':        fxSnow(container, t.n); break;
      case 'sparkle':     fxSparkle(container, t.n, t.color); break;
      case 'petal':       fxPetal(container, t.n, t.color); break;
      case 'lightray':    fxLightray(container, t.n); break;
      case 'skylantern':  fxSkylantern(container, t.n); break;
      case 'firework':    fxFirework(container, t.n); break;
      case 'fire':        fxFire(container, t.n); break;
    }
  }
}


/* ─────────────────────────────────────────────────────────
   4. HOLIDAY CALENDAR DATA
   ───────────────────────────────────────────────────────── */

/* Year-specific ranges (checked FIRST — overrides fixed) */
var HOLIDAYS_YEAR = [

  /* ── Ramadhan ──────────────────────────────────── */
  { from:'2024-03-11', to:'2024-04-09',
    label:'Ramadhan 1445 H',
    decor:['mosque','icrescent','ilantern'],
    fx:[{name:'sparkle',n:20,color:'#FFD700'}] },
  { from:'2025-03-01', to:'2025-03-30',
    label:'Ramadhan 1446 H',
    decor:['mosque','icrescent','ilantern'],
    fx:[{name:'sparkle',n:20,color:'#FFD700'}] },
  { from:'2026-02-18', to:'2026-03-19',
    label:'Ramadhan 1447 H',
    decor:['mosque','icrescent','ilantern'],
    fx:[{name:'sparkle',n:20,color:'#FFD700'}] },
  { from:'2027-02-07', to:'2027-03-09',
    label:'Ramadhan 1448 H',
    decor:['mosque','icrescent','ilantern'],
    fx:[{name:'sparkle',n:20,color:'#FFD700'}] },

  /* ── Nuzulul Quran (17 Ramadhan) ───────────────── */
  { from:'2024-03-27', to:'2024-03-27',
    label:'Nuzulul Quran',
    decor:['mosque','quran','ilantern'],
    fx:[{name:'lightray',n:10},{name:'sparkle',n:12,color:'#FFD700'}] },
  { from:'2025-03-17', to:'2025-03-17',
    label:'Nuzulul Quran',
    decor:['mosque','quran','ilantern'],
    fx:[{name:'lightray',n:10},{name:'sparkle',n:12,color:'#FFD700'}] },
  { from:'2026-03-06', to:'2026-03-06',
    label:'Nuzulul Quran',
    decor:['mosque','quran','ilantern'],
    fx:[{name:'lightray',n:10},{name:'sparkle',n:12,color:'#FFD700'}] },
  { from:'2027-02-23', to:'2027-02-23',
    label:'Nuzulul Quran',
    decor:['mosque','quran','ilantern'],
    fx:[{name:'lightray',n:10},{name:'sparkle',n:12,color:'#FFD700'}] },

  /* ── Idul Fitri ────────────────────────────────── */
  { from:'2024-04-10', to:'2024-04-11',
    label:'Idul Fitri 1445 H',
    decor:['mosque','ketupat','ilantern'],
    fx:[{name:'confetti',n:22},{name:'sparkle',n:15,color:'#FFD700'}] },
  { from:'2025-03-31', to:'2025-04-01',
    label:'Idul Fitri 1446 H',
    decor:['mosque','ketupat','ilantern'],
    fx:[{name:'confetti',n:22},{name:'sparkle',n:15,color:'#FFD700'}] },
  { from:'2026-03-20', to:'2026-03-21',
    label:'Idul Fitri 1447 H',
    decor:['mosque','ketupat','ilantern'],
    fx:[{name:'confetti',n:22},{name:'sparkle',n:15,color:'#FFD700'}] },
  { from:'2027-03-10', to:'2027-03-11',
    label:'Idul Fitri 1448 H',
    decor:['mosque','ketupat','ilantern'],
    fx:[{name:'confetti',n:22},{name:'sparkle',n:15,color:'#FFD700'}] },

  /* ── Idul Adha ─────────────────────────────────── */
  { from:'2024-06-17', to:'2024-06-17',
    label:'Idul Adha 1445 H',
    decor:['mosque','ilantern'],
    fx:[{name:'sparkle',n:18,color:'#FFD700'}] },
  { from:'2025-06-07', to:'2025-06-07',
    label:'Idul Adha 1446 H',
    decor:['mosque','ilantern'],
    fx:[{name:'sparkle',n:18,color:'#FFD700'}] },
  { from:'2026-05-27', to:'2026-05-27',
    label:'Idul Adha 1447 H',
    decor:['mosque','ilantern'],
    fx:[{name:'sparkle',n:18,color:'#FFD700'}] },
  { from:'2027-05-17', to:'2027-05-17',
    label:'Idul Adha 1448 H',
    decor:['mosque','ilantern'],
    fx:[{name:'sparkle',n:18,color:'#FFD700'}] },

  /* ── Maulid Nabi ───────────────────────────────── */
  { from:'2024-09-16', to:'2024-09-16',
    label:'Maulid Nabi Muhammad SAW',
    decor:['mosque','ilantern'],
    fx:[{name:'sparkle',n:20,color:'#69F0AE'}] },
  { from:'2025-09-05', to:'2025-09-05',
    label:'Maulid Nabi Muhammad SAW',
    decor:['mosque','ilantern'],
    fx:[{name:'sparkle',n:20,color:'#69F0AE'}] },
  { from:'2026-08-26', to:'2026-08-26',
    label:'Maulid Nabi Muhammad SAW',
    decor:['mosque','ilantern'],
    fx:[{name:'sparkle',n:20,color:'#69F0AE'}] },
  { from:'2027-08-15', to:'2027-08-15',
    label:'Maulid Nabi Muhammad SAW',
    decor:['mosque','ilantern'],
    fx:[{name:'sparkle',n:20,color:'#69F0AE'}] },

  /* ── Isra Mi'raj ───────────────────────────────── */
  { from:'2024-02-08', to:'2024-02-08',
    label:"Isra Mi'raj Nabi Muhammad",
    decor:['mosque','icrescent','ilantern'],
    fx:[{name:'sparkle',n:22,color:'#FFD700'},{name:'lightray',n:5}] },
  { from:'2025-01-27', to:'2025-01-27',
    label:"Isra Mi'raj Nabi Muhammad",
    decor:['mosque','icrescent','ilantern'],
    fx:[{name:'sparkle',n:22,color:'#FFD700'},{name:'lightray',n:5}] },
  { from:'2026-01-17', to:'2026-01-17',
    label:"Isra Mi'raj Nabi Muhammad",
    decor:['mosque','icrescent','ilantern'],
    fx:[{name:'sparkle',n:22,color:'#FFD700'},{name:'lightray',n:5}] },
  { from:'2027-01-06', to:'2027-01-06',
    label:"Isra Mi'raj Nabi Muhammad",
    decor:['mosque','icrescent','ilantern'],
    fx:[{name:'sparkle',n:22,color:'#FFD700'},{name:'lightray',n:5}] },

  /* ── Tahun Baru Hijriah ────────────────────────── */
  { from:'2024-07-07', to:'2024-07-07',
    label:'Tahun Baru Islam 1446 H',
    decor:['icrescent','ilantern'],
    fx:[{name:'sparkle',n:22,color:'#FFD700'}] },
  { from:'2025-06-27', to:'2025-06-27',
    label:'Tahun Baru Islam 1447 H',
    decor:['icrescent','ilantern'],
    fx:[{name:'sparkle',n:22,color:'#FFD700'}] },
  { from:'2026-06-17', to:'2026-06-17',
    label:'Tahun Baru Islam 1448 H',
    decor:['icrescent','ilantern'],
    fx:[{name:'sparkle',n:22,color:'#FFD700'}] },
  { from:'2027-06-06', to:'2027-06-06',
    label:'Tahun Baru Islam 1449 H',
    decor:['icrescent','ilantern'],
    fx:[{name:'sparkle',n:22,color:'#FFD700'}] },

  /* ── Imlek (±3 days = 7-day window) ────────────── */
  { from:'2024-02-07', to:'2024-02-13',
    label:'Tahun Baru Imlek 2575',
    decor:['lantern','petasan'],
    fx:[{name:'sparkle',n:15,color:'#FF6D00'}] },
  { from:'2025-01-26', to:'2025-02-01',
    label:'Tahun Baru Imlek 2576',
    decor:['lantern','petasan'],
    fx:[{name:'sparkle',n:15,color:'#FF6D00'}] },
  { from:'2026-02-14', to:'2026-02-20',
    label:'Tahun Baru Imlek 2577',
    decor:['lantern','petasan'],
    fx:[{name:'sparkle',n:15,color:'#FF6D00'}] },
  { from:'2027-02-03', to:'2027-02-09',
    label:'Tahun Baru Imlek 2578',
    decor:['lantern','petasan'],
    fx:[{name:'sparkle',n:15,color:'#FF6D00'}] },

  /* ── Cap Go Meh (15 days after Imlek) ──────────── */
  { from:'2024-02-24', to:'2024-02-24',
    label:'Cap Go Meh',
    decor:['lantern','petasan'],
    fx:[{name:'sparkle',n:18,color:'#FF6D00'},{name:'firework',n:2}] },
  { from:'2025-02-12', to:'2025-02-12',
    label:'Cap Go Meh',
    decor:['lantern','petasan'],
    fx:[{name:'sparkle',n:18,color:'#FF6D00'},{name:'firework',n:2}] },
  { from:'2026-03-04', to:'2026-03-04',
    label:'Cap Go Meh',
    decor:['lantern','petasan'],
    fx:[{name:'sparkle',n:18,color:'#FF6D00'},{name:'firework',n:2}] },
  { from:'2027-02-21', to:'2027-02-21',
    label:'Cap Go Meh',
    decor:['lantern','petasan'],
    fx:[{name:'sparkle',n:18,color:'#FF6D00'},{name:'firework',n:2}] },

  /* ── Nyepi (Hindu) ─────────────────────────────── */
  { from:'2024-03-11', to:'2024-03-11',
    label:'Hari Raya Nyepi 1946 Saka',
    decor:[],
    fx:[{name:'sparkle',n:40,color:'#FFFFFF'}] },
  { from:'2025-03-29', to:'2025-03-29',
    label:'Hari Raya Nyepi 1947 Saka',
    decor:[],
    fx:[{name:'sparkle',n:40,color:'#FFFFFF'}] },
  { from:'2026-03-19', to:'2026-03-19',
    label:'Hari Raya Nyepi 1948 Saka',
    decor:[],
    fx:[{name:'sparkle',n:40,color:'#FFFFFF'}] },
  { from:'2027-03-09', to:'2027-03-09',
    label:'Hari Raya Nyepi 1949 Saka',
    decor:[],
    fx:[{name:'sparkle',n:40,color:'#FFFFFF'}] },

  /* ── Galungan (Hindu) ──────────────────────────── */
  { from:'2024-01-17', to:'2024-01-17',
    label:'Hari Raya Galungan',
    decor:[],
    fx:[{name:'petal',n:14,color:'#E040FB'},{name:'sparkle',n:12,color:'#FFD700'}] },
  { from:'2024-08-14', to:'2024-08-14',
    label:'Hari Raya Galungan',
    decor:[],
    fx:[{name:'petal',n:14,color:'#E040FB'},{name:'sparkle',n:12,color:'#FFD700'}] },
  { from:'2025-03-12', to:'2025-03-12',
    label:'Hari Raya Galungan',
    decor:[],
    fx:[{name:'petal',n:14,color:'#E040FB'},{name:'sparkle',n:12,color:'#FFD700'}] },
  { from:'2025-10-08', to:'2025-10-08',
    label:'Hari Raya Galungan',
    decor:[],
    fx:[{name:'petal',n:14,color:'#E040FB'},{name:'sparkle',n:12,color:'#FFD700'}] },
  { from:'2026-05-06', to:'2026-05-06',
    label:'Hari Raya Galungan',
    decor:[],
    fx:[{name:'petal',n:14,color:'#E040FB'},{name:'sparkle',n:12,color:'#FFD700'}] },

  /* ── Waisak (Buddha) ───────────────────────────── */
  { from:'2024-05-23', to:'2024-05-23',
    label:'Hari Raya Waisak 2568 BE',
    decor:[],
    fx:[{name:'skylantern',n:8}] },
  { from:'2025-05-12', to:'2025-05-12',
    label:'Hari Raya Waisak 2569 BE',
    decor:[],
    fx:[{name:'skylantern',n:8}] },
  { from:'2026-05-31', to:'2026-05-31',
    label:'Hari Raya Waisak 2570 BE',
    decor:[],
    fx:[{name:'skylantern',n:8}] },
  { from:'2027-05-20', to:'2027-05-20',
    label:'Hari Raya Waisak 2571 BE',
    decor:[],
    fx:[{name:'skylantern',n:8}] },

  /* ── Jumat Agung (Kristen) ─────────────────────── */
  { from:'2024-03-29', to:'2024-03-29',
    label:'Jumat Agung',
    decor:[],
    fx:[{name:'lightray',n:8},{name:'sparkle',n:10,color:'#FFFFFF'}] },
  { from:'2025-04-18', to:'2025-04-18',
    label:'Jumat Agung',
    decor:[],
    fx:[{name:'lightray',n:8},{name:'sparkle',n:10,color:'#FFFFFF'}] },
  { from:'2026-04-03', to:'2026-04-03',
    label:'Jumat Agung',
    decor:[],
    fx:[{name:'lightray',n:8},{name:'sparkle',n:10,color:'#FFFFFF'}] },
  { from:'2027-03-26', to:'2027-03-26',
    label:'Jumat Agung',
    decor:[],
    fx:[{name:'lightray',n:8},{name:'sparkle',n:10,color:'#FFFFFF'}] },

  /* ── Paskah (Kristen) ──────────────────────────── */
  { from:'2024-03-31', to:'2024-03-31',
    label:'Hari Paskah',
    decor:[],
    fx:[{name:'lightray',n:6},{name:'sparkle',n:15,color:'#FFD700'}] },
  { from:'2025-04-20', to:'2025-04-20',
    label:'Hari Paskah',
    decor:[],
    fx:[{name:'lightray',n:6},{name:'sparkle',n:15,color:'#FFD700'}] },
  { from:'2026-04-05', to:'2026-04-05',
    label:'Hari Paskah',
    decor:[],
    fx:[{name:'lightray',n:6},{name:'sparkle',n:15,color:'#FFD700'}] },
  { from:'2027-03-28', to:'2027-03-28',
    label:'Hari Paskah',
    decor:[],
    fx:[{name:'lightray',n:6},{name:'sparkle',n:15,color:'#FFD700'}] },

  /* ── Kenaikan Yesus Kristus ────────────────────── */
  { from:'2024-05-09', to:'2024-05-09',
    label:'Kenaikan Yesus Kristus',
    decor:[],
    fx:[{name:'lightray',n:10},{name:'sparkle',n:10,color:'#FFFFFF'}] },
  { from:'2025-05-29', to:'2025-05-29',
    label:'Kenaikan Yesus Kristus',
    decor:[],
    fx:[{name:'lightray',n:10},{name:'sparkle',n:10,color:'#FFFFFF'}] },
  { from:'2026-05-14', to:'2026-05-14',
    label:'Kenaikan Yesus Kristus',
    decor:[],
    fx:[{name:'lightray',n:10},{name:'sparkle',n:10,color:'#FFFFFF'}] },
  { from:'2027-05-06', to:'2027-05-06',
    label:'Kenaikan Yesus Kristus',
    decor:[],
    fx:[{name:'lightray',n:10},{name:'sparkle',n:10,color:'#FFFFFF'}] },
];

/* Fixed annual holidays / ranges (checked AFTER year-specific) */
var HOLIDAYS_FIXED = [

  // Natal season: Dec 20 – Dec 31
  { from:'12-20', to:'12-31',
    label:'Selamat Natal',
    decor:['tree'],
    fx:[{name:'snow',n:24}] },

  // HUT RI: entire August
  { from:'08-01', to:'08-31',
    label:'Dirgahayu Republik Indonesia',
    decor:['flag'],
    fx:[{name:'confetti',n:18}] },

  // Tahun Baru: Jan 1
  { from:'01-01', to:'01-01',
    label:'Selamat Tahun Baru',
    decor:[],
    fx:[{name:'firework',n:4},{name:'confetti',n:20}] },

  // Hari Kartini: Apr 21
  { from:'04-21', to:'04-21',
    label:'Selamat Hari Kartini',
    decor:[],
    fx:[{name:'petal',n:20,color:'#FFFFFF'}] },

  // Hari Buruh: May 1
  { from:'05-01', to:'05-01',
    label:'Hari Buruh Internasional',
    decor:[],
    fx:[{name:'sparkle',n:15,color:'#FF1744'}] },

  // Hari Lahir Pancasila: Jun 1
  { from:'06-01', to:'06-01',
    label:'Hari Lahir Pancasila',
    decor:['flag'],
    fx:[{name:'sparkle',n:12,color:'#FFD700'}] },

  // Hari Sumpah Pemuda: Oct 28
  { from:'10-28', to:'10-28',
    label:'Hari Sumpah Pemuda',
    decor:['flag'],
    fx:[{name:'sparkle',n:15,color:'#FF1744'}] },

  // Hari Pahlawan: Nov 10
  { from:'11-10', to:'11-10',
    label:'Hari Pahlawan',
    decor:['flag'],
    fx:[{name:'fire',n:14},{name:'sparkle',n:10,color:'#FF6D00'}] },

  // Hari Ibu: Dec 22
  { from:'12-22', to:'12-22',
    label:'Selamat Hari Ibu',
    decor:[],
    fx:[{name:'petal',n:16,color:'#F48FB1'}] },
];


/* ─────────────────────────────────────────────────────────
   5. DATE MATCHING
   ───────────────────────────────────────────────────────── */

function _hts(y,m,d){ return new Date(y,m-1,d).getTime(); }

function getTodayHoliday(){
  var now = new Date();
  var y = now.getFullYear(), m = now.getMonth()+1, d = now.getDate();
  var today = new Date(y, m-1, d).getTime();

  // Year-specific first (more specific wins)
  for(var i=0;i<HOLIDAYS_YEAR.length;i++){
    var h = HOLIDAYS_YEAR[i];
    var fp = h.from.split('-'), tp = h.to.split('-');
    if(today >= _hts(+fp[0],+fp[1],+fp[2]) && today <= _hts(+tp[0],+tp[1],+tp[2]))
      return h;
  }

  // Fixed annual
  for(var j=0;j<HOLIDAYS_FIXED.length;j++){
    var f = HOLIDAYS_FIXED[j];
    var fp2 = f.from.split('-'), tp2 = f.to.split('-');
    if(today >= _hts(y,+fp2[0],+fp2[1]) && today <= _hts(y,+tp2[0],+tp2[1]))
      return f;
  }
  return null;
}


/* ─────────────────────────────────────────────────────────
   6. RENDER HELPER — shared by initHolidayBanner + test panel
   ───────────────────────────────────────────────────────── */

function _renderHoliday(h){
  var labelPrefix = /^(Selamat|Dirgahayu|Hari)/.test(h.label) ? '' : 'Selamat ';
  $('#holiday_label').text(labelPrefix + h.label);
  $('#holiday_decor').empty().html(h.decor && h.decor.length ? buildDecor(h.decor) : '');
  // kill any lingering firework timeout chains before clearing FX DOM
  _cancelFireworks();
  var fxEl = document.getElementById('holiday_fx');
  fxEl.innerHTML = '';
  if(h.fx && h.fx.length) buildFx(h.fx, fxEl);
  $('#holiday_banner').show();
  // shift sun/moon left so decor doesn't overlap them
  var hasDecor = h.decor && h.decor.length > 0;
  $('#sky-bg').toggleClass('h-active', hasDecor);
}


/* ─────────────────────────────────────────────────────────
   7. INIT — called from sky-weather.js
   ───────────────────────────────────────────────────────── */

function initHolidayBanner(){
  var h = getTodayHoliday();
  if(!h){
    $('#holiday_banner').hide();
  } else {
    _renderHoliday(h);
  }
  if(HOLIDAY_DEV_PANEL) _initHolidayTestPanel();
}


/* ─────────────────────────────────────────────────────────
   8. TEST PANEL — preview all holiday animations
   ───────────────────────────────────────────────────────── */

function _buildHolidayList(){
  var seen = {}, list = [];
  var all = HOLIDAYS_YEAR.concat(HOLIDAYS_FIXED);
  for(var i=0;i<all.length;i++){
    var h = all[i];
    if(!seen[h.label]){
      seen[h.label] = true;
      list.push(h);
    }
  }
  return list;
}

function _initHolidayTestPanel(){
  if(document.getElementById('htp_panel')) return;

  var list = _buildHolidayList();

  /* ── Holiday options ── */
  var hOpts = '<option value="">-- Hari Raya --</option>';
  for(var i=0;i<list.length;i++){
    hOpts += '<option value="'+i+'">'+list[i].label+'</option>';
  }

  /* ── Time options ── */
  var timeSlots = [
    {h:6,  label:'Pagi (06:00)'},
    {h:11, label:'Siang (11:00)'},
    {h:16, label:'Sore (16:00)'},
    {h:20, label:'Malam (20:00)'},
  ];
  var tOpts = '<option value="">-- Waktu --</option>';
  for(var j=0;j<timeSlots.length;j++){
    tOpts += '<option value="'+timeSlots[j].h+'">'+timeSlots[j].label+'</option>';
  }

  /* ── Weather options ── */
  var wxList = [
    {code:0,  temp:32, label:'Cerah'},
    {code:1,  temp:31, label:'Cerah Berawan'},
    {code:2,  temp:30, label:'Berawan Sebagian'},
    {code:3,  temp:29, label:'Mendung'},
    {code:45, temp:27, label:'Berkabut'},
    {code:53, temp:26, label:'Gerimis'},
    {code:61, temp:25, label:'Hujan Ringan'},
    {code:63, temp:24, label:'Hujan'},
    {code:65, temp:23, label:'Hujan Lebat'},
    {code:95, temp:22, label:'Hujan Petir'},
  ];
  var wOpts = '<option value="">-- Cuaca --</option>';
  for(var k=0;k<wxList.length;k++){
    wOpts += '<option value="'+k+'">'+wxList[k].label+'</option>';
  }

  var panel = document.createElement('div');
  panel.id  = 'htp_panel';
  panel.className = 'htp-panel';
  panel.innerHTML =
    '<button class="htp-toggle" id="htp_toggle" title="Dev: Preview Animasi">'
    +'<svg viewBox="0 0 20 20" width="14" height="14" fill="currentColor">'
    +'<path d="M10 13a3 3 0 100-6 3 3 0 000 6z"/>'
    +'<path fill-rule="evenodd" d="M10 2a8 8 0 100 16A8 8 0 0010 2zm0 1.5a6.5 6.5 0 110 13 6.5 6.5 0 010-13z" clip-rule="evenodd"/>'
    +'</svg>'
    +'</button>'
    +'<div class="htp-body" id="htp_body" style="display:none">'
    // Holiday group
    +'<select id="htp_select">'+hOpts+'</select>'
    +'<button class="htp-btn" id="htp_preview" title="Preview hari raya">&#9654;</button>'
    // Divider
    +'<span class="htp-sep"></span>'
    // Time group
    +'<select id="htp_time" title="Simulasi waktu">'+tOpts+'</select>'
    // Divider
    +'<span class="htp-sep"></span>'
    // Weather group
    +'<select id="htp_weather" title="Simulasi cuaca">'+wOpts+'</select>'
    // Reset
    +'<button class="htp-btn htp-btn-reset" id="htp_reset" title="Reset semua">&#10005;</button>'
    +'</div>';

  var skybg = document.getElementById('sky-bg');
  if(skybg) skybg.appendChild(panel);

  /* Toggle open/close */
  document.getElementById('htp_toggle').onclick = function(){
    var body = document.getElementById('htp_body');
    body.style.display = body.style.display === 'none' ? 'flex' : 'none';
  };

  /* Holiday preview on button click */
  document.getElementById('htp_preview').onclick = function(){
    var idx = document.getElementById('htp_select').value;
    if(idx === '') return;
    _renderHoliday(list[+idx]);
  };

  /* Time — apply immediately on change */
  document.getElementById('htp_time').onchange = function(){
    var v = this.value;
    if(v !== '' && typeof setSky === 'function') setSky(+v);
  };

  /* Weather — apply immediately on change */
  document.getElementById('htp_weather').onchange = function(){
    var v = this.value;
    if(v === '') return;
    var wx = wxList[+v];
    if(typeof applyWeather === 'function') applyWeather(wx.code, wx.temp);
  };

  /* Reset all — back to real state */
  document.getElementById('htp_reset').onclick = function(){
    // Kill firework loops before clearing
    _cancelFireworks();
    // Reset holiday
    $('#holiday_decor').empty();
    $('#holiday_fx').empty();
    var real = getTodayHoliday();
    if(real){ _renderHoliday(real); } else { $('#holiday_banner').hide(); $('#sky-bg').removeClass('h-active'); }
    document.getElementById('htp_select').value = '';
    // Reset time + weather (fetchWeather re-applies real sky + weather)
    if(typeof fetchWeather === 'function') fetchWeather();
    document.getElementById('htp_time').value    = '';
    document.getElementById('htp_weather').value = '';
  };
}
