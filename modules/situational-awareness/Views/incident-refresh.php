<script>
(()=>{document.querySelectorAll('[data-incident-summary]').forEach(panel=>{
 const tile=panel.closest('[data-saw-tile]'),delay=Math.max(15,Number(tile.dataset.refresh)||300)*1000;
 const clear=message=>{panel.querySelector('[data-incident-active]').textContent='—';panel.querySelector('[data-incident-total]').textContent='—';panel.querySelector('[data-incident-message]').textContent=message;panel.querySelector('[data-incident-link]').hidden=true;};
 async function refresh(){const controller=new AbortController(),timer=setTimeout(()=>controller.abort(),10000);
 try{const response=await fetch(panel.dataset.summaryUrl,{credentials:'same-origin',cache:'no-store',redirect:'error',signal:controller.signal});if(!response.ok)throw Error();const data=await response.json();
 if(data.state!=='available'){clear(data.state==='restricted'?'Restricted · Counts not available':'Unavailable · Counts not available');return;}
 if(!Number.isInteger(data.active)||!Number.isInteger(data.total))throw Error();
 panel.querySelector('[data-incident-active]').textContent=data.active;panel.querySelector('[data-incident-total]').textContent=data.total;panel.querySelector('[data-incident-message]').textContent='Authorized incidents only · Updated '+data.updated;panel.querySelector('[data-incident-link]').hidden=false;
 }catch{clear('Refresh failed or session expired · Counts unavailable');}finally{clearTimeout(timer);setTimeout(refresh,delay);}}
 if(<?=!empty($autoRefresh)?'true':'false'?>)setTimeout(refresh,delay);
});})();
</script>
