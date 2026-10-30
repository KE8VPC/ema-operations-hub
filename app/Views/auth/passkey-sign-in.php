<?php
use App\Core\{Csrf,Passkeys,Url,View};
if(Passkeys::available()):
?>
<div class="border-top pt-3 mt-3" data-passkeys data-csrf="<?=View::e(Csrf::token())?>" data-authentication-options="<?=View::e(Url::to('passkeys/authenticate/options'))?>" data-authentication-finish="<?=View::e(Url::to('passkeys/authenticate/finish'))?>">
    <button class="btn btn-outline-primary btn-lg w-100" type="button" data-passkey-action="authenticate">Sign in with a passkey or security key</button>
    <p class="small text-secondary mt-2 mb-0">Use a registered device or FIDO2 key with its biometric or PIN verification. Your password and authenticator sign-in remain available if configured.</p>
    <p class="small mt-2 mb-0" role="status" aria-live="polite" data-passkey-status></p>
</div>
<script src="<?=View::e(Url::to('public/assets/passkeys.js?v='.substr(hash_file('sha256',ROOT_PATH.'/public/assets/passkeys.js'),0,12)))?>" defer></script>
<?php endif;?>
