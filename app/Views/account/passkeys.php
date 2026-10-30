<?php use App\Core\{Csrf,Url,View};?>
<section class="card shadow-sm mt-4" data-passkeys data-csrf="<?=View::e(Csrf::token())?>"
 data-register-options="<?=View::e(Url::to('account/passkeys/options'))?>" data-register-finish="<?=View::e(Url::to('account/passkeys/register'))?>"
 data-authentication-options="<?=View::e(Url::to('passkeys/authenticate/options'))?>" data-authentication-finish="<?=View::e(Url::to('passkeys/authenticate/finish'))?>"
 data-revoke="<?=View::e(Url::to('account/passkeys/revoke'))?>">
 <div class="card-body">
  <h2 class="h5">Passkeys and security keys</h2>
  <p>Sign in without typing a password or authenticator code using a registered device or FIDO2 security key. Its PIN or biometric verification is required. Biometric data stays on the device; OPSHUB stores the public credential.</p>
  <?php if(!$passkeysAvailable):?>
   <p class="alert alert-info mb-0">Passkeys are not available yet. Apply the passkey database update and confirm the installation's public HTTPS address and PHP requirements. Existing sign-in is unchanged.</p>
  <?php else:?>
   <p class="small text-secondary">Keep a second passkey or configure an authenticator app and recovery codes before relying on a single device. A password alone does not bypass a registered passkey. Passkeys belong to this site's hostname; a new hostname requires registration there.</p>
   <?php if($passkeys):?><button class="btn btn-outline-primary mb-3" type="button" data-passkey-action="authenticate">Verify an existing passkey</button><?php endif;?>
   <p class="small text-secondary">For credential changes, enter your current password. If you have not recently verified a passkey or authenticator, also enter a fresh authenticator code or verify an existing passkey above.</p>
   <?php if(!$passkeys):?><p>No passkeys registered.</p><?php endif;?>
   <div class="list-group mb-3">
    <?php foreach($passkeys as $key):?><article class="list-group-item">
     <h3 class="h6 mb-1 text-break"><?=View::e($key['label'])?></h3>
     <p class="small text-secondary mb-1">Registered (UTC): <?=View::e($key['created_at_utc'])?> · Last used (UTC): <?=View::e($key['last_used_at_utc']??'Not used for sign-in yet')?></p>
     <details class="mt-2"><summary>Remove this passkey</summary>
      <p class="small mt-2">This revokes the credential and signs out all sessions. The registration record remains for account-security history. Other registered passkeys and the configured authenticator remain available.</p>
      <form method="post" action="<?=View::e(Url::to('account/passkeys/revoke'))?>" data-passkey-form>
       <?=Csrf::field()?><input type="hidden" name="id" value="<?=(int)$key['id']?>">
       <label class="form-label" for="remove-passkey-password-<?=(int)$key['id']?>">Current password</label><input id="remove-passkey-password-<?=(int)$key['id']?>" class="form-control mb-2" type="password" name="current_password" autocomplete="current-password" maxlength="4096" required>
       <label class="form-label" for="remove-passkey-code-<?=(int)$key['id']?>">Fresh authenticator code, if needed</label><input id="remove-passkey-code-<?=(int)$key['id']?>" class="form-control mb-2" name="code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code">
       <button class="btn btn-outline-danger" type="submit" data-passkey-action="revoke">Remove passkey and sign out</button>
      </form>
     </details>
    </article><?php endforeach;?>
   </div>
   <details class="border rounded p-3"><summary>Add a passkey or security key</summary>
    <form class="mt-3" method="post" action="<?=View::e(Url::to('account/passkeys/options'))?>" data-passkey-form>
     <?=Csrf::field()?>
     <label class="form-label" for="passkey-label">Name for this passkey</label><input class="form-control mb-3" id="passkey-label" name="label" maxlength="120" autocomplete="off" placeholder="For example: work laptop or backup security key" required>
     <label class="form-label" for="passkey-password">Current password</label><input class="form-control mb-3" id="passkey-password" type="password" name="current_password" autocomplete="current-password" maxlength="4096" required>
     <label class="form-label" for="passkey-code">Fresh authenticator code, if needed</label><input class="form-control mb-3" id="passkey-code" name="code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code">
     <button class="btn btn-primary" type="submit" data-passkey-action="register">Register passkey or security key</button>
    </form>
   </details>
  <?php endif;?>
  <p class="small mt-3 mb-0" role="status" aria-live="polite" data-passkey-status></p>
 </div>
</section>
<?php if($passkeysAvailable):?><script src="<?=View::e(Url::to('public/assets/passkeys.js?v='.substr(hash_file('sha256',ROOT_PATH.'/public/assets/passkeys.js'),0,12)))?>" defer></script><?php endif;?>
