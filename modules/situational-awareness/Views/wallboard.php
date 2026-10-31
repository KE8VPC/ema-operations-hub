<?php use App\Core\Url; ?>
<style>
    .saw-shell{min-height:100vh;min-height:100dvh;background:#071018;color:#e8f1f8;display:flex;flex-direction:column}
    .saw-status{display:grid;grid-template-columns:1fr auto 1fr;align-items:center;gap:.5rem;padding:.3rem .6rem;background:#111f2a;border-bottom:1px solid #385064;font-variant-numeric:tabular-nums}
    .saw-status-end{text-align:right}.saw-main{flex:1;display:grid;place-items:center;padding:.4rem}.saw-empty{max-width:50rem;text-align:center;border:1px solid #385064;border-radius:.75rem;background:#0e1b25;padding:clamp(1.5rem,4vw,3rem)}
    @media(max-width:700px){.saw-status{display:flex;flex-direction:column;align-items:flex-start;gap:.15rem}.saw-status-center{display:none}.saw-status-end{text-align:left;font-size:.85rem}}
</style>
<div class="saw-shell">
    <header class="saw-status">
        <div id="saw-local-time" aria-label="Local time">Local time</div>
        <strong class="saw-status-center"><?php if($formalStatus):?><span style="color:<?=\App\Core\View::e($formalStatus['level_color'])?>">●</span> <?=\App\Core\View::e($formalStatus['display_code'].' · '.$formalStatus['level_title'])?><?php else:?><?=\App\Core\View::e($dashboard['name']??'Situation Dashboard')?><?php endif;?></strong>
        <div class="saw-status-end"><span id="saw-utc-time">UTC</span> · <a class="link-light" href="<?=Url::to('situational-awareness')?>">Exit wallboard</a></div>
    </header>
    <main class="saw-main">
        <?php if(!$dashboard):?><section class="saw-empty" aria-labelledby="saw-empty-title">
            <div class="display-4 mb-3" aria-hidden="true">▦</div>
            <h1 id="saw-empty-title" class="h2">No dashboard available</h1>
            <p class="text-white-50 mb-0">Select an active dashboard to display.</p>
        </section><?php else:?><section class="w-100 align-self-stretch" aria-label="<?=\App\Core\View::e($dashboard['name'])?>"><?php \App\Core\View::renderModulePartial('situational-awareness','grid',['dashboard'=>$dashboard,'wallboard'=>true]);?></section><?php endif;?>
    </main>
</div>
<script>
(()=>{const local=document.getElementById('saw-local-time'),utc=document.getElementById('saw-utc-time'),update=()=>{const now=new Date();local.textContent=new Intl.DateTimeFormat(undefined,{weekday:'short',year:'numeric',month:'short',day:'numeric',hour:'2-digit',minute:'2-digit',second:'2-digit',timeZoneName:'short'}).format(now);utc.textContent=new Intl.DateTimeFormat('en-CA',{year:'numeric',month:'2-digit',day:'2-digit',hour:'2-digit',minute:'2-digit',second:'2-digit',hourCycle:'h23',timeZone:'UTC'}).format(now)+' UTC'};update();setInterval(update,1000)})();
</script>
