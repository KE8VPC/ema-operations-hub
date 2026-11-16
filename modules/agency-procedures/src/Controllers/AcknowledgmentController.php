<?php
declare(strict_types=1);

namespace Modules\AgencyProcedures\Controllers;

use App\Core\{Auth, HttpException, Request, View};
use Modules\AgencyProcedures\{AcknowledgmentReport, Procedures};

final class AcknowledgmentController
{
    public function index(): void
    {
        Auth::requirePermission('procedures.view');
        Auth::requirePermission('procedures.manage');
        $id = filter_var(Request::input('id'), FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
        if (!$id) {
            throw new HttpException(404, 'Document not found.');
        }
        $document = Procedures::document($id, false, false);
        $page = filter_var(Request::input('page'), FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) ?: 1;
        $report = AcknowledgmentReport::forDocument($document, $page);
        View::renderModule('agency-procedures', 'acknowledgments', compact('document', 'report'));
    }
}
