<?php use App\Core\{Auth,View};if(Auth::isSystemAdmin()&&!\App\Core\SingleAgencyMode::enabled()):?><p class="text-secondary">This installation uses its configured agency.</p><?php endif;?>
