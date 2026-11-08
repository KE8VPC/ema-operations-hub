# Local authenticator QR generation

The enrollment page now loads qrcode-generator **2.0.4** from the installation's `public/assets/vendor/qrcode-generator-2.0.4/qrcode.js` path. The library is byte-identical to the previously configured jsDelivr asset and retains the same SHA-384 integrity value. There is no QR-library CDN request; the browser still needs access to OPSHUB itself. Manual setup-key entry remains available if the local script cannot load. Existing code verification, session/2FA requirements, CSRF and enrollment handlers are unchanged.

The reproducible `python tools/dev/vendor-qrcode.py` builder downloads the official versioned npm archive, verifies its registry SHA-512 and the page's existing SRI, and retains the MIT notice from the package's pinned source commit. The npm archive omits a standalone license file, so the builder retrieves that exact commit's license with a pinned SHA-256. Its manifest records source URLs, source commit, integrity values and per-file hashes. `.gitattributes` preserves these bytes, and the clean-install packager permits the new pinned vendor directory.

Sources:

- Official package: https://registry.npmjs.org/qrcode-generator/2.0.4
- Pinned MIT notice: https://raw.githubusercontent.com/kazuhikoarase/qrcode-generator/83b7e8fe3fddd3b0368dbafd6ce56995bd25e3c8/LICENSE

Validation: 87 local checks cover file/SRI integrity, QR rendering without external requests, unavailable-script/manual-key fallback, original code/CSRF validation, root and `/hub` installation paths, and desktop/tablet/phone layouts. All enrollment data in those tests is synthetic. No real authenticator enrollment or account change was performed. Device QR scanning and hosted enrollment remain separate acceptance checks.

The signed update advances confirmed hosted build **2026110515** to **2026110701**, adding three static vendor files and replacing only the enrollment view and build identity. There is no schema migration or authentication-policy change. Prepare and approve it through Application updates with the normal verified-backup workflow. No production files are changed by development or signing.

The earlier uncommitted About-page maintenance remains separate and is not included in this patch. The existing clean-install candidate ZIP is unchanged; a subsequent customer package must be rebuilt with the new build ID to contain this improvement. Existing About QR version/author/MIT wording remains valid because the library version and license did not change.
