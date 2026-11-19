/* =========================================================
   sky-weather.js — home dashboard sky/weather logic
   Requires: jQuery, W_USER_NAME global set by the view
   API: Open-Meteo (free, no key) — https://open-meteo.com
   ========================================================= */

var W_LAT = -8.0493;   // Kepanjen
var W_LON = 112.5693;  // East Java
var lightningTimer = null;
var WEATHER_DEV_PANEL = true;
var W_SUNRISE_MIN = null;
var W_SUNSET_MIN = null;
var W_MOON_PHASE_OVERRIDE = null;

/* ─── WMO Weather Code → description & icon ───────────────────────────── */

var WMO = {
  0:  {desc:'Cerah',              icon:'fa-sun'},
  1:  {desc:'Cerah Berawan',      icon:'fa-sun'},
  2:  {desc:'Berawan Sebagian',   icon:'fa-cloud-sun'},
  3:  {desc:'Mendung',            icon:'fa-cloud'},
  45: {desc:'Berkabut',           icon:'fa-smog'},
  48: {desc:'Kabut Tebal',        icon:'fa-smog'},
  51: {desc:'Gerimis Ringan',     icon:'fa-cloud-rain'},
  53: {desc:'Gerimis',            icon:'fa-cloud-rain'},
  55: {desc:'Gerimis Lebat',      icon:'fa-cloud-rain'},
  61: {desc:'Hujan Ringan',       icon:'fa-cloud-showers-heavy'},
  63: {desc:'Hujan',              icon:'fa-cloud-showers-heavy'},
  65: {desc:'Hujan Lebat',        icon:'fa-cloud-showers-heavy'},
  80: {desc:'Hujan Ringan',       icon:'fa-cloud-showers-heavy'},
  81: {desc:'Hujan Sedang',       icon:'fa-cloud-showers-heavy'},
  82: {desc:'Hujan Sangat Lebat', icon:'fa-cloud-showers-heavy'},
  95: {desc:'Hujan Petir',        icon:'fa-bolt'},
  96: {desc:'Petir & Hujan Es',   icon:'fa-bolt'},
  99: {desc:'Petir & Hujan Es Lebat', icon:'fa-bolt'}
};

function wmoInfo(code){
  return WMO[code] || {desc:'Tidak Diketahui', icon:'fa-cloud'};
}

/* ─── GREETING by time of day ─────────────────────────────────────────── */

function getHour(){ return new Date().getHours(); }

function _toMinuteOfDay(d){
  return d.getHours()*60 + d.getMinutes() + (d.getSeconds()/60);
}

function _hhmmToMinute(hhmm){
  if(!hhmm || typeof hhmm !== 'string') return null;
  var p = hhmm.split(':');
  if(p.length < 2) return null;
  var h = parseInt(p[0], 10), m = parseInt(p[1], 10);
  if(isNaN(h) || isNaN(m)) return null;
  return h*60 + m;
}

function _extractTimePart(iso){
  if(!iso || typeof iso !== 'string') return null;
  var t = iso.split('T');
  return t.length > 1 ? t[1].slice(0,5) : null;
}

function _getDaylightRange(){
  if(W_SUNRISE_MIN !== null && W_SUNSET_MIN !== null){
    return { sunrise: W_SUNRISE_MIN, sunset: W_SUNSET_MIN };
  }
  return { sunrise: 6*60, sunset: 18*60 };
}

function _calcMoonPhase(date){
  // Simple synodic-month approximation (good enough for UI phase label/shape).
  var synodicMonth = 29.53058867;
  var refNewMoon = Date.UTC(2000, 0, 6, 18, 14, 0);
  var days = (date.getTime() - refNewMoon) / 86400000;
  var phase = ((days % synodicMonth) + synodicMonth) % synodicMonth;
  var pct = phase / synodicMonth;
  var illum = (1 - Math.cos(2 * Math.PI * pct)) / 2;
  var label = 'Bulan Baru';
  if(pct < 0.0625 || pct >= 0.9375) label = 'Bulan Baru';
  else if(pct < 0.1875) label = 'Sabit Awal';
  else if(pct < 0.3125) label = 'Perbani Awal';
  else if(pct < 0.4375) label = 'Cembung Awal';
  else if(pct < 0.5625) label = 'Purnama';
  else if(pct < 0.6875) label = 'Cembung Akhir';
  else if(pct < 0.8125) label = 'Perbani Akhir';
  else label = 'Sabit Akhir';
  return { fraction: pct, illumination: illum, label: label };
}

function _moonPhaseFromPreset(v){
  var map = {
    'new':        { fraction: 0.00, illumination: 0.00, label: 'Bulan Baru' },
    'wax_cres':   { fraction: 0.12, illumination: 0.15, label: 'Sabit Awal' },
    'first_q':    { fraction: 0.25, illumination: 0.50, label: 'Perbani Awal' },
    'wax_gib':    { fraction: 0.38, illumination: 0.82, label: 'Cembung Awal' },
    'full':       { fraction: 0.50, illumination: 1.00, label: 'Purnama' },
    'wan_gib':    { fraction: 0.62, illumination: 0.82, label: 'Cembung Akhir' },
    'last_q':     { fraction: 0.75, illumination: 0.50, label: 'Perbani Akhir' },
    'wan_cres':   { fraction: 0.88, illumination: 0.15, label: 'Sabit Akhir' }
  };
  return map[v] || null;
}

function _setCelestialPosition(forcedHour){
  var now = new Date();
  var minuteNow = (forcedHour !== undefined) ? ((+forcedHour)*60 + 30) : _toMinuteOfDay(now);
  var range = _getDaylightRange();
  var sunrise = range.sunrise;
  var sunset = range.sunset;

  var sun = $('.sun');
  var moon = $('.moon');

  var isDay = minuteNow >= sunrise && minuteNow < sunset;
  var dayLen = Math.max(sunset - sunrise, 1);
  var nightLen = Math.max((24*60 - sunset) + sunrise, 1);

  if(isDay){
    var d = (minuteNow - sunrise) / dayLen;
    d = Math.max(0, Math.min(1, d));
    var sx = 8 + (84 * d);
    var sy = 62 - (42 * Math.sin(Math.PI * d));
    sun.css({ left: sx + '%', right: 'auto', top: sy + 'px' });
  } else {
    var nightPassed = minuteNow >= sunset ? (minuteNow - sunset) : ((24*60 - sunset) + minuteNow);
    var n = nightPassed / nightLen;
    n = Math.max(0, Math.min(1, n));
    var mx = 8 + (84 * n);
    var my = 62 - (40 * Math.sin(Math.PI * n));
    moon.css({ left: mx + '%', right: 'auto', top: my + 'px' });

    var ph = W_MOON_PHASE_OVERRIDE || _calcMoonPhase(now);
    var dark = Math.round((1 - ph.illumination) * 32);
    var waxing = ph.fraction < 0.5;
    var dir = waxing ? 1 : -1;
    moon.css('box-shadow', 'inset ' + (dir*dark) + 'px 0 0 rgba(0,0,0,0.55), 0 0 20px #fff');
    moon.attr('title', ph.label + ' (' + Math.round(ph.illumination * 100) + '%)');
  }
}

function setSky(forcedHour){
  var hour = (forcedHour !== undefined) ? forcedHour : getHour();
  var sky  = $("#sky-bg");
  var sun  = $(".sun");
  var moon = $(".moon");
  var stars= $(".stars");
  var name = (typeof W_USER_NAME !== 'undefined') ? W_USER_NAME : '';

  sun.css("opacity",0);
  moon.css("opacity",0);
  stars.css("opacity",0);

  var greet = "";

  if(hour>=5 && hour<10){
    sky.css("background","linear-gradient(#FFCF71,#87CEEB)");
    sun.css("opacity",1);
    greet = "Selamat Pagi " + name;
  }
  else if(hour>=10 && hour<16){
    sky.css("background","linear-gradient(#87CEEB,#B0E0FF)");
    sun.css("opacity",1);
    greet = "Selamat Siang " + name;
  }
  else if(hour>=16 && hour<18){
    sky.css("background","linear-gradient(#FFA07A,#FFDAB9)");
    sun.css("opacity",1);
    greet = "Selamat Sore " + name;
  }
  else{
    sky.css("background","linear-gradient(#0f2027,#203a43,#2c5364)");
    moon.css("opacity",1);
    stars.css("opacity",1);
    greet = "Selamat Malam " + name;
  }

  _setCelestialPosition(forcedHour);
  $("#greeting").text(greet);
}

/* ─── STARS (created once) ─────────────────────────────────────────────── */

(function createStars(){
  var c = $(".stars"), buf = '';
  for(var i=0;i<60;i++){
    buf += '<div class="star" style="left:'+Math.random()*100+'%;top:'+Math.random()*100+'%"></div>';
  }
  c.html(buf);
})();

/* ─── RAIN — lightweight (max 25 drops, CSS-only, GPU) ────────────────── */

function createRain(count){
  var rain = document.querySelector(".rain");
  if(!rain) return;
  rain.innerHTML = "";
  count = Math.min(count || 15, 25);
  var frag = document.createDocumentFragment();
  for(var i=0;i<count;i++){
    var d = document.createElement("div");
    d.className = "drop";
    d.style.left = (Math.random()*100)+"%";
    d.style.animationDuration = (0.6+Math.random()*0.6)+"s";
    d.style.animationDelay = (Math.random()*1)+"s";
    frag.appendChild(d);
  }
  rain.appendChild(frag);
  rain.style.display = "block";
}

function stopRain(){
  var rain = document.querySelector(".rain");
  if(rain){ rain.style.display="none"; rain.innerHTML=""; }
}

/* ─── LIGHTNING — single setTimeout chain (very light) ────────────────── */

function startLightning(){
  stopLightning();
  function flash(){
    var el = document.querySelector(".lightning");
    if(!el) return;
    el.classList.add("flash");
    setTimeout(function(){ el.classList.remove("flash"); }, 200);
    lightningTimer = setTimeout(flash, 6000 + Math.random()*12000);
  }
  lightningTimer = setTimeout(flash, 2000 + Math.random()*5000);
}

function stopLightning(){
  if(lightningTimer){ clearTimeout(lightningTimer); lightningTimer=null; }
  var el = document.querySelector(".lightning");
  if(el) el.classList.remove("flash");
}

/* ─── SKY OVERLAY ─────────────────────────────────────────────────────── */

function darkenSky(a){ $(".sky-overlay").css("background","rgba(0,0,0,"+a+")"); }
function clearDarken(){ $(".sky-overlay").css("background","rgba(0,0,0,0)"); }

/* ─── APPLY WEATHER (WMO code) → SKY effects ──────────────────────────── */

function setCloudStyle(colorClass, opacity){
  $('.cloud').removeClass('cloud-rain cloud-storm').css('opacity', opacity);
  if(colorClass) $('.cloud').addClass(colorClass);
}

function applyWeather(wmoCode, temp){
  setSky();
  stopRain();
  stopLightning();
  clearDarken();

  var info = wmoInfo(wmoCode);

  // Thunderstorm (95, 96, 99)
  if(wmoCode>=95){
    setCloudStyle('cloud-storm', '');
    createRain(20);
    startLightning();
    darkenSky(0.35);
  }
  // Heavy rain / showers (65, 82)
  else if(wmoCode===65 || wmoCode===82){
    setCloudStyle('cloud-storm', '');
    createRain(20);
    darkenSky(0.25);
  }
  // Moderate rain (63, 81)
  else if(wmoCode===63 || wmoCode===81){
    setCloudStyle('cloud-rain', '');
    createRain(15);
    darkenSky(0.2);
  }
  // Light rain / showers (61, 80)
  else if(wmoCode===61 || wmoCode===80){
    setCloudStyle('cloud-rain', '');
    createRain(10);
    darkenSky(0.1);
  }
  // Drizzle (51, 53, 55)
  else if(wmoCode>=51 && wmoCode<=55){
    setCloudStyle('cloud-rain', '');
    createRain(6);
    darkenSky(0.08);
  }
  // Fog (45, 48)
  else if(wmoCode===45 || wmoCode===48){
    setCloudStyle('', 0.85);
    darkenSky(0.15);
  }
  // Overcast (3)
  else if(wmoCode===3){
    setCloudStyle('', 0.8);
    darkenSky(0.06);
  }
  // Partly cloudy (2)
  else if(wmoCode===2){
    setCloudStyle('', 0.55);
  }
  // Mainly clear (1)
  else if(wmoCode===1){
    setCloudStyle('', 0.35);
  }
  // Clear sky (0)
  else if(wmoCode===0){
    setCloudStyle('', 0.2);
  }
}

/* ─── FETCH WEATHER — Open-Meteo (free, no key) ──────────────────────── */

function fetchWeather(){
  // Try localStorage cache (10 min)
  try{
    var raw = localStorage.getItem('rshh_weather');
    if(raw){
      var cache = JSON.parse(raw);
      if(Date.now() - cache.ts < 10*60*1000){
        applyWeather(cache.code, cache.temp);
        return;
      }
    }
  }catch(e){}

  // Call Open-Meteo API
  $.ajax({
    url: 'https://api.open-meteo.com/v1/forecast',
    data: {
      latitude:  W_LAT,
      longitude: W_LON,
      current_weather: true,
      daily: 'sunrise,sunset',
      timezone: 'Asia/Jakarta'
    },
    dataType: 'json',
    timeout: 8000,
    success: function(res){
      if(res && res.current_weather){
        var cw = res.current_weather;
        var code = cw.weathercode;
        var temp = Math.round(cw.temperature);
        if(res.daily && res.daily.sunrise && res.daily.sunset && res.daily.sunrise.length && res.daily.sunset.length){
          var sr = _hhmmToMinute(_extractTimePart(res.daily.sunrise[0]));
          var ss = _hhmmToMinute(_extractTimePart(res.daily.sunset[0]));
          if(sr !== null && ss !== null){
            W_SUNRISE_MIN = sr;
            W_SUNSET_MIN = ss;
          }
        }
        try{
          localStorage.setItem('rshh_weather', JSON.stringify({
            ts: Date.now(), code: code, temp: temp, sunrise: W_SUNRISE_MIN, sunset: W_SUNSET_MIN
          }));
        }catch(e){}
        applyWeather(code, temp);
      }
    },
    error: function(){
      setSky();
    }
  });
}

/* ─── TEST PANEL (weather/time) — hidden when holiday panel exists ───── */

function _initWeatherTestPanel(){
  if(!WEATHER_DEV_PANEL) return;
  if(document.getElementById('wtp_panel')) return;
  // Holiday panel has priority; never show two dev panels together.
  if(document.getElementById('htp_panel')) return;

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
    {code:95, temp:22, label:'Hujan Petir'}
  ];

  var wOpts = '<option value="">-- Cuaca --</option>';
  for(var i=0;i<wxList.length;i++){
    wOpts += '<option value="'+i+'">'+wxList[i].label+'</option>';
  }

  var mOpts = ''
    +'<option value="">-- Fase Bulan --</option>'
    +'<option value="new">Bulan Baru</option>'
    +'<option value="wax_cres">Sabit Awal</option>'
    +'<option value="first_q">Perbani Awal</option>'
    +'<option value="wax_gib">Cembung Awal</option>'
    +'<option value="full">Purnama</option>'
    +'<option value="wan_gib">Cembung Akhir</option>'
    +'<option value="last_q">Perbani Akhir</option>'
    +'<option value="wan_cres">Sabit Akhir</option>';

  var panel = document.createElement('div');
  panel.id = 'wtp_panel';
  panel.className = 'wtp-panel';
  panel.innerHTML =
    '<button class="wtp-toggle" id="wtp_toggle" title="Dev: Preview Cuaca">'
    +'<i class="fa fa-cloud"></i>'
    +'</button>'
    +'<div class="wtp-body" id="wtp_body" style="display:none">'
    +'<input id="wtp_time" type="time" step="60" title="Simulasi waktu" value="06:00" />'
    +'<span class="wtp-sep"></span>'
    +'<select id="wtp_weather" title="Simulasi cuaca">'+wOpts+'</select>'
    +'<span class="wtp-sep"></span>'
    +'<select id="wtp_moon" title="Simulasi fase bulan">'+mOpts+'</select>'
    +'<button class="wtp-btn wtp-btn-reset" id="wtp_reset" title="Reset">&#10005;</button>'
    +'</div>';

  var skybg = document.getElementById('sky-bg');
  if(!skybg) return;
  skybg.appendChild(panel);

  document.getElementById('wtp_toggle').onclick = function(){
    var body = document.getElementById('wtp_body');
    body.style.display = body.style.display === 'none' ? 'flex' : 'none';
  };

  document.getElementById('wtp_time').onchange = function(){
    var v = this.value || '';
    if(v){
      var p = v.split(':');
      var h = parseInt(p[0], 10);
      var m = parseInt(p[1] || '0', 10);
      if(isNaN(h)) return;
      if(isNaN(m)) m = 0;
      // Dev override of sky cycle based on selected hour.
      W_SUNRISE_MIN = 6*60;
      W_SUNSET_MIN = 18*60;
      setSky(h + (m/60));
    }
  };

  document.getElementById('wtp_weather').onchange = function(){
    var v = this.value;
    if(v === '') return;
    var wx = wxList[+v];
    applyWeather(wx.code, wx.temp);
  };

  document.getElementById('wtp_moon').onchange = function(){
    var preset = this.value;
    W_MOON_PHASE_OVERRIDE = preset ? _moonPhaseFromPreset(preset) : null;

    // Keep preview in night mode so moon phase is visible.
    var tv = document.getElementById('wtp_time').value || '20:00';
    var pp = tv.split(':');
    var th = parseInt(pp[0], 10);
    if(isNaN(th) || (th >= 5 && th < 18)){
      th = 20;
      document.getElementById('wtp_time').value = '20:00';
    }
    setSky(th);
  };

  document.getElementById('wtp_reset').onclick = function(){
    document.getElementById('wtp_time').value = '06:00';
    document.getElementById('wtp_weather').value = '';
    document.getElementById('wtp_moon').value = '';
    W_MOON_PHASE_OVERRIDE = null;
    fetchWeather();
  };
}

/* ─── INIT ─────────────────────────────────────────────────────────────── */

$(function(){
  try{
    var raw = localStorage.getItem('rshh_weather');
    if(raw){
      var cache = JSON.parse(raw);
      if(typeof cache.sunrise === 'number' && typeof cache.sunset === 'number'){
        W_SUNRISE_MIN = cache.sunrise;
        W_SUNSET_MIN = cache.sunset;
      }
    }
  }catch(e){}

  setSky();
  fetchWeather();
  if(typeof initHolidayBanner === 'function') initHolidayBanner();
  _initWeatherTestPanel();

  // Reposition sun/moon on exact minute boundaries.
  function scheduleSkyMinuteTick(){
    var now = new Date();
    var msToNextMinute = (60 - now.getSeconds()) * 1000 - now.getMilliseconds();
    setTimeout(function(){
      setSky();
      setInterval(setSky, 60000);
    }, msToNextMinute);
  }
  scheduleSkyMinuteTick();

  // Fetch weather every 10 min, aligned to real clock (:00, :10, :20, ...)
  function scheduleWeather(){
    var now  = new Date();
    var msec = now.getSeconds()*1000 + now.getMilliseconds();
    var min  = now.getMinutes();
    var next = (Math.ceil((min+0.001)/10)*10 - min)*60*1000 - msec;
    setTimeout(function(){
      fetchWeather();
      setInterval(fetchWeather, 10*60*1000);
    }, next);
  }
  scheduleWeather();
});
