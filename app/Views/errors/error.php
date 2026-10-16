<?php use App\Core\{Url,View}; ?>
<div class="text-center py-5">
 <div class="display-1 fw-bold text-secondary"><?=View::e($status)?></div>
 <h1 class="h3"><?=View::e($pageTitle)?></h1>
 <p class="text-secondary"><?=View::e($message)?></p>
 <a class="btn btn-primary" href="<?=View::e(Url::to(!empty($signedIn)?'dashboard':''))?>">Go home</a>
 <?php if(empty($signedIn)):?><a class="btn btn-outline-primary" href="<?=View::e(Url::to('login'))?>">Sign in</a><?php endif;?>
</div>
