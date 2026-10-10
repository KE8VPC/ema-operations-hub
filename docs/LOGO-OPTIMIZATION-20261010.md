# Agency and site logo optimization

Extract into the existing site root. No migration or logo re-upload is required.

Navigation requests a cached derivative with maximum long edge 256 pixels. Other logo views, including report headers, default to a 768-pixel maximum long edge. Aspect ratio and PNG/WebP transparency are retained. Originals remain in uploads for backups, recovery and future processing; cached variants are disposable and excluded from data backups.

Existing and new logos receive variants on first use. WebP compression is used when available, otherwise JPEG/PNG as appropriate. A derivative is served only if smaller than the original. The first request can include generation work; later requests reuse the disk copy. Cache identity includes source filename/path, size, modification time, variant and processing version. Navigation URLs use the unique original filename as their version, so replacement uploads invalidate the browser URL.

Versioned navigation logos cache for one hour. Unversioned report/preview URLs revalidate using an ETag, avoiding stale replacement logos. Private logos use private browser caching; explicitly configured public-home logos retain public caching. Site logos remain authenticated. Existing endpoint authorization is preserved.

GD is optional: unavailable GD/codec, inadequate memory, failed cache writes or failed decoding fall back to the original logo. Upload limits remain 2 MB and 4,000 by 4,000 pixels. The memory check is conservative; some very large images may remain unoptimized. Navigation and report derivatives never upscale images. The cache directory is protected storage/cache/branding-images.

Validation: four changed PHP files linted; 15 GD resizing, transparency, cache identity/reuse, unchanged-original and fallback checks passed, plus two checks without GD. Synthetic PNG: 8,004 bytes original, 2,088 navigation, 6,218 report. These are fixture results, not measurements of hosted agency logos. The older appearance test fixture could not run because its mock lacks the newer AgencyWorkspace dependency; no full appearance-suite pass is claimed.

Hosted checks: after upload, open an agency-branded page twice, check the report logo, then replace a test logo and confirm navigation updates. Inspect Network response size/cache behavior when available. Original recovery copies remain. Report image quality and actual DreamHost GD support require hosted acceptance.

GIS clarification recorded: the follow-up concern is large-layer load time. Future GIS work should profile viewport query time, geometry payload and browser rendering; this update does not move GIS storage or simplify boundaries.
