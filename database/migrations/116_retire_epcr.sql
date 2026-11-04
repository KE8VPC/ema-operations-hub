-- Retire the removed module without deleting drafts, identifiers, permissions or audit history.
UPDATE modules SET is_enabled=0,updated_at=NOW() WHERE module_id='epcr';
UPDATE agency_module_preferences SET is_enabled=0,updated_at=NOW() WHERE module_id='epcr';
