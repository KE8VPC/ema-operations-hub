(() => {
    'use strict';
    const root = document.querySelector('[data-passkeys]');
    if (!root) return;
    const status = root.querySelector('[data-passkey-status]');
    const supported = window.isSecureContext && window.PublicKeyCredential && navigator.credentials;
    const report = text => { if (status) status.textContent = text; };
    if (!supported) {
        root.querySelectorAll('[data-passkey-action]').forEach(control => { control.disabled = true; });
        report('Passkeys require a compatible browser and an HTTPS connection. Your existing sign-in method remains available.');
        return;
    }
    const bytes = text => {
        const value = text.replace(/-/g, '+').replace(/_/g, '/');
        return Uint8Array.from(atob(value + '='.repeat((4 - value.length % 4) % 4)), char => char.charCodeAt(0));
    };
    const encoded = buffer => {
        if (!buffer) return null;
        let binary = '';
        for (const value of new Uint8Array(buffer)) binary += String.fromCharCode(value);
        return btoa(binary).replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, '');
    };
    async function send(path, fields = {}) {
        const url = new URL(path, location.href);
        if (url.origin !== location.origin) throw new Error('The passkey endpoint must belong to this installation.');
        const body = new URLSearchParams({ _csrf: root.dataset.csrf, ...fields });
        const response = await fetch(url, { method: 'POST', credentials: 'same-origin', headers: { 'Accept': 'application/json' }, body });
        if (!(response.headers.get('content-type') || '').includes('application/json')) throw new Error('Your sign-in session changed. Reload this page and try again.');
        const result = await response.json();
        if (!response.ok || !result.ok) throw new Error(result.error || 'The passkey request was not accepted.');
        return result;
    }
    function options(publicKey) {
        publicKey.challenge = bytes(publicKey.challenge);
        if (publicKey.user) publicKey.user.id = bytes(publicKey.user.id);
        for (const key of ['excludeCredentials', 'allowCredentials']) {
            if (publicKey[key]) publicKey[key] = publicKey[key].map(item => ({ ...item, id: bytes(item.id) }));
        }
        return { publicKey };
    }
    function credential(value) {
        const response = { clientDataJSON: encoded(value.response.clientDataJSON) };
        if (value.response.attestationObject) response.attestationObject = encoded(value.response.attestationObject);
        else Object.assign(response, { authenticatorData: encoded(value.response.authenticatorData), signature: encoded(value.response.signature), userHandle: encoded(value.response.userHandle) });
        return JSON.stringify({ id: value.id, rawId: encoded(value.rawId), type: value.type, response });
    }
    root.addEventListener('submit', event => {
        if (event.target.matches('[data-passkey-form]')) {
            event.preventDefault();
            event.target.querySelector('[data-passkey-action]')?.click();
        }
    });
    let busy = false;
    root.addEventListener('click', async event => {
        const button = event.target.closest('[data-passkey-action]');
        if (!button || busy) return;
        event.preventDefault();
        const form = button.closest('form');
        if (form && !form.reportValidity()) return;
        const action = button.dataset.passkeyAction;
        const fields = form ? Object.fromEntries(new FormData(form).entries()) : {};
        busy = true;
        const controls = [...root.querySelectorAll('[data-passkey-action]')];
        controls.forEach(control => { control.disabled = true; });
        report(action === 'revoke' ? 'Removing this passkey…' : 'Follow your browser or device prompt. Biometrics and PINs stay with your device.');
        try {
            let result;
            if (action === 'register') {
                const start = await send(root.dataset.registerOptions, fields);
                form.querySelectorAll('[type=password], [name=code]').forEach(input => { input.value = ''; });
                const created = await navigator.credentials.create(options(start.publicKey));
                if (!created) throw new Error('No passkey was created.');
                result = await send(root.dataset.registerFinish, { credential: credential(created) });
            } else if (action === 'authenticate') {
                const start = await send(root.dataset.authenticationOptions);
                const found = await navigator.credentials.get(options(start.publicKey));
                if (!found) throw new Error('No passkey was selected.');
                result = await send(root.dataset.authenticationFinish, { credential: credential(found) });
            } else if (action === 'revoke') {
                result = await send(root.dataset.revoke, fields);
            } else throw new Error('Unknown passkey action.');
            const destination = new URL(result.redirect, location.href);
            if (destination.origin !== location.origin) throw new Error('The sign-in destination must belong to this installation.');
            location.assign(destination.href);
        } catch (error) {
            report(error.name === 'NotAllowedError' || error.name === 'AbortError'
                ? 'The passkey prompt was cancelled, timed out, or no suitable key was available. Try again or use your existing sign-in method.'
                : error.name === 'InvalidStateError'
                    ? 'This authenticator may already have a registered passkey. Use another device or key.'
                    : error.name === 'NotSupportedError'
                        ? 'This device or key does not support the required resident passkey and PIN/biometric verification.'
                        : error.message || 'The passkey request failed.');
            busy = false;
            controls.forEach(control => { control.disabled = false; });
        }
    });
})();
