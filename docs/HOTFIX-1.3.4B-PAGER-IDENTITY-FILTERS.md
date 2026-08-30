# 1.3.4b Pager Identity Mappings interface hotfix

The former Pending Pager Mappings page displayed every historical status, which made successfully approved records appear to remain pending. The page is now Pager Identity Mappings with Pending, Approved/mapped, Other dispositions, and All filters. Pending is the default. Approval therefore removes a record from the default view while preserving it in reviewed history.

This hotfix requires no database migration. Upload the controller and view over 1.3.4a, approve or map a pending test identity, and confirm it moves from Pending to Approved/mapped.
