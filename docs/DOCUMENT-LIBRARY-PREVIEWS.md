# Document Library attachment previews

PDF, PNG, JPG and JPEG attachments now offer View and Download. View opens a Hub page with an embedded PDF or responsive image preview. Word, Excel and CSV files retain Download. PDF viewing uses the device browser; Open PDF in a new tab and Download remain available when embedded viewing is unsupported. No document is sent to an outside viewer or conversion service.

The reader and document management attachment lists both offer these controls. Managers and approvers can preview their authorized working drafts. Reader previews use the same approved-revision, organization and restricted-document checks as downloads. Each embedded file request repeats those checks. Unsupported types cannot be served inline. PDF responses support byte ranges. Downloads continue to use attachment delivery.

Upload all package contents into the site root and refresh Document Library. Module version is 0.5.2-alpha. No migration or new permission is required.

The r2 package fixes a preview data variable collision with the core module renderer that caused a 500 error before the PDF viewer loaded. It applies to PDF and image previews. Existing attachments do not need to be uploaded again.
