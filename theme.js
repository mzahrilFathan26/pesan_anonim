// theme.js
(function(){
  const root = document.documentElement;
  const LS_THEME = 'ngl_theme';
  const LS_ACCENT = 'ngl_accent';

  function applyAccent(color){
    if (!color) return;
    root.style.setProperty('--accent', color);
  }

  function applyTheme(mode){
    // mode = 'dark' or 'light'
    if (mode === 'dark') {
      // load dark.css if not already
      if (!document.getElementById('dark-css')) {
        const l = document.createElement('link');
        l.rel = 'stylesheet';
        l.href = 'dark.css';
        l.id = 'dark-css';
        document.head.appendChild(l);
      }
      document.documentElement.classList.add('dark');
      localStorage.setItem(LS_THEME, 'dark');
    } else {
      const existing = document.getElementById('dark-css');
      if (existing) existing.remove();
      document.documentElement.classList.remove('dark');
      localStorage.setItem(LS_THEME, 'light');
    }
  }

  function initTheme(){
    // accent
    const accent = localStorage.getItem(LS_ACCENT);
    if (accent) applyAccent(accent);

    // theme
    const t = localStorage.getItem(LS_THEME) || (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
    applyTheme(t);
  }

  // expose to window
  window.NGLTheme = {
    init: initTheme,
    setAccent: function(color){
      localStorage.setItem(LS_ACCENT, color);
      applyAccent(color);
    },
    setDark: function(val){
      applyTheme(val ? 'dark' : 'light');
    },
    toggleDark: function(){
      const cur = localStorage.getItem(LS_THEME) === 'dark';
      applyTheme(cur ? 'light' : 'dark');
    },
    getAccent: function(){ return localStorage.getItem(LS_ACCENT); },
    getTheme: function(){ return localStorage.getItem(LS_THEME); }
  };

  // auto init
  document.addEventListener('DOMContentLoaded', initTheme);
})();
