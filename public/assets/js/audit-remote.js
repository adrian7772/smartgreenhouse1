;(function(){
  async function latest(limit = 50){
    try{
      const res = await fetch(`/api/audit/latest?limit=${encodeURIComponent(limit)}`, {
        method: 'GET',
        credentials: 'same-origin',
        headers: {
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
        }
      });

      if(!res.ok){
        console.warn('Audit remote failed:', res.status);
        return [];
      }

      const json = await res.json();
      return json?.data || [];
    }catch(e){
      console.warn('Audit remote error:', e);
      return [];
    }
  }

  window.Audit = { latest };
})();
