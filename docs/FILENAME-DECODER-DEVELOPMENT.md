# Receiver filename decoder - local foundation

The side-effect-free FilenameDecoder supports TwoToneDetect and Tone Sentry,
including receiver + short-ID suffixes. It returns original filename, raw agency
key, normalized display agency, receiver, recording ID and application-local time.
A single suffix means recording ID; two suffixes mean receiver then ID. Other
conventions will need explicit profiles rather than guessed field meanings.

Core 1.3.41 / Pager Audio 1.4.0-beta now wires this decoder into the scanner and
System Administrator profile editor/preview. This is a local candidate pending
hosted upload and acceptance. TwoToneDetect defaults on; Tone Sentry is opt-in.

Implemented: declarative profile storage/editor, preview, enable/disable, per-profile
timezones, runtime overlap detection, normalized rule lookup with ambiguity review,
and scanner integration. Receiver labels never grant agency access. Existing
recording identities, content-duplicate checks, playback and retention are retained.
Previously imported malformed recordings will need an explicit safe reprocess
flow; a normal rescan may skip their existing fingerprints.

Date validation rejects impossible dates and spring-forward nonexistent local
times. Fall-back repeated-hour timestamps cannot identify which occurrence was
recorded without extra offset data; these recordings go to review without automatic
incident matching.

Local tests cover actual supplied filename, legacy format, UUID and no suffix,
agency normalization, leap dates, bad fields/paths, timezone conversion and invalid
timezone handling. No hosted imports, files, incidents or settings were changed.
