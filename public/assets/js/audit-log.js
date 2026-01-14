// public/assets/js/audit-log.js
;(function(){
  const KEY = 'sg_audit_logs';
  const MAX = 100;

  // utilitas waktu
  const nowISO = () => new Date().toISOString();

  // ambil data
  function load(){
    try { return JSON.parse(localStorage.getItem(KEY) || '[]'); }
    catch(e){ return []; }
  }

  // simpan data
  function save(rows){
    try { localStorage.setItem(KEY, JSON.stringify(rows)); } catch(e){}
  }

  // tambah log baru
  function addLog(log){
    const rows = load();
    log.created_at = log.created_at || nowISO();
    rows.push(log);
    if(rows.length > MAX) rows.splice(0, rows.length - MAX);
    save(rows);
    window.dispatchEvent(new CustomEvent('audit:updated'));
  }

  // ambil N terakhir
  function latest(limit = 10){
    const rows = load().slice().sort((a,b)=>b.created_at.localeCompare(a.created_at));
    return rows.slice(0, limit);
  }

  // buat data dummy (seed)
  function seed(){
    const base = Date.now();
    const data = [
      { device: 'Pompa', from: false, to: true, actor: 'System', source: 'Auto', created_at: new Date(base - 60000).toISOString() },
      { device: 'Kipas', from: true, to: false, actor: 'User', source: 'Manual', created_at: new Date(base - 120000).toISOString() },
      { device: 'Lampu', from: false, to: true, actor: 'Admin', source: 'Manual', created_at: new Date(base - 180000).toISOString() },
    ];
    localStorage.setItem(KEY, JSON.stringify(data));
    window.dispatchEvent(new CustomEvent('audit:updated'));
  }

  // hapus semua
  function clear(){
    localStorage.removeItem(KEY);
    window.dispatchEvent(new CustomEvent('audit:updated'));
  }

  // global API
  window.AuditDummy = { addLog, latest, seed, clear };
})();
