(() => {
 'use strict';
 const context=JSON.parse(document.currentScript.dataset.fieldContext);
 const read=()=>{try{return JSON.parse(localStorage.getItem(context.key)||'null');}catch{return null;}};
 const notify=()=>window.dispatchEvent(new Event('opshub-field-context-changed'));
 const send=()=>{if('serviceWorker' in navigator)navigator.serviceWorker.getRegistration(context.worker).then(r=>r?.active?.postMessage({type:'field-context',context:read()})).catch(()=>{});};
 const previous=read();
 try{if(!previous||previous.stamp<=context.stamp)localStorage.setItem(context.key,JSON.stringify(context));}catch{/* The field page refuses to open its queue without a readable context. */}
 window.OPSHUBFieldContext={read,check:expected=>{const active=read();if(!expected.scope||!active||active.scope!==expected.scope)throw new Error('This field tab belongs to a different account or agency. Reopen Field assessment in the current workspace. Pending drafts were preserved.');},send};
 addEventListener('storage',event=>{if(event.key===context.key){notify();send();}});
 addEventListener('pageshow',notify);addEventListener('focus',notify);
 document.addEventListener('visibilitychange',notify);
 document.addEventListener('submit',event=>{const action=new URL(event.target.action||location.href,location.href);if(action.origin===location.origin&&action.pathname===new URL('logout',context.worker.replace(/field-assessment\/?$/,'')).pathname){const active=read();if(active){try{localStorage.setItem(context.key,JSON.stringify({...active,scope:null}));}catch{}notify();send();}}});
 send();
})();
