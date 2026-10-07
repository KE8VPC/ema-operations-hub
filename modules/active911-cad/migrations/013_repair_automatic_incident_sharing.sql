-- Restore omitted automatic access on existing Active911 incidents.
-- Any existing share, including revoked or expired access, is preserved.
-- Only currently active automatic relationships that cover incident creation apply.
INSERT INTO incident_shares
  (incident_id,organization_id,access_level,share_source,reason,shared_by,shared_at,updated_at)
SELECT DISTINCT i.id,r.partner_organization_id,r.default_access_level,'agency_relationship',
  'Repaired missing automatic sharing for Active911 incident',i.created_by,NOW(),NOW()
FROM incidents i
JOIN agency_relationships r ON r.owner_organization_id=i.organization_id
JOIN organizations partner ON partner.id=r.partner_organization_id AND partner.is_active=1
WHERE i.voided_at IS NULL
  AND r.partner_organization_id<>i.organization_id
  AND r.automatic_share=1 AND r.is_active=1
  AND (r.starts_at IS NULL OR (r.starts_at<=NOW() AND r.starts_at<=i.created_at))
  AND (r.ends_at IS NULL OR r.ends_at>NOW())
  AND (i.is_restricted=0 OR r.allows_restricted=1)
  AND EXISTS (
    SELECT 1 FROM cad_incident_links l
    JOIN cad_events e ON e.id=l.cad_event_id
    JOIN cad_provider_profiles p ON p.id=e.provider_profile_id
    WHERE l.incident_id=i.id AND l.unlinked_at IS NULL AND p.provider_key='active911'
  )
  AND NOT EXISTS (
    SELECT 1 FROM incident_shares existing
    WHERE existing.incident_id=i.id AND existing.organization_id=r.partner_organization_id
  )
ON DUPLICATE KEY UPDATE incident_id=VALUES(incident_id);
