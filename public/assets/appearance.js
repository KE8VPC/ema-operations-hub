(()=>{
 const dock=document.querySelector('.app-top-dock');
 if(dock){const measure=()=>document.documentElement.style.setProperty('--hub-dock-height',dock.getBoundingClientRect().height+'px');measure();if(window.ResizeObserver)new ResizeObserver(measure).observe(dock);addEventListener('resize',measure);addEventListener('load',measure)}

 const form=document.querySelector('[data-appearance-form]'),frame=document.querySelector('[data-appearance-preview]');if(!form||!frame)return;
 const update=()=>{const theme=form.querySelector('[name="theme"]:checked')?.value||form.dataset.siteTheme,layout=form.querySelector('[name="layout"]').value;const url=new URL(frame.dataset.previewUrl,location.href);url.searchParams.set('theme',theme==='inherit'?form.dataset.siteTheme:theme);url.searchParams.set('layout',layout==='inherit'?form.dataset.siteLayout:layout);frame.src=url.href};
 form.querySelectorAll('[name="theme"],[name="layout"]').forEach(input=>input.addEventListener('change',update));
 document.querySelectorAll('[data-preview-width]').forEach(button=>button.addEventListener('click',()=>{frame.style.width=button.dataset.previewWidth==='auto'?'100%':button.dataset.previewWidth+'px';document.querySelectorAll('[data-preview-width]').forEach(item=>{item.setAttribute('aria-pressed',String(item===button));item.classList.toggle('btn-primary',item===button);item.classList.toggle('btn-outline-primary',item!==button)})}));
})();
