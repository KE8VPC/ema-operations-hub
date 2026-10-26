<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\{Auth,HubSearch,HttpException,Request,View};

final class SearchController
{
    public function index(): void
    {
        Auth::requireLogin();
        header('Cache-Control: private, no-store');
        $query = $this->text('q');
        $type = $this->text('type');
        $agencyInput = $this->text('agency');
        if ($agencyInput !== '' && !ctype_digit($agencyInput)) throw new HttpException(422,'Enter a valid agency ID.');
        $agency = (int)$agencyInput;
        if ($agency && $agency !== \App\Core\SingleAgencyMode::organizationId()) throw new HttpException(403,'Search is limited to this installation’s agency.');
        $agency = 0; // AgencyScope fixes operational ownership; reference catalogs remain searchable.
        $agencies = HubSearch::agencies();
        $groups = HubSearch::search($query,$agency,$type);
        View::render('search',compact('query','type','agency','groups','agencies'));
    }
    private function text(string $key): string
    {
        $value = Request::input($key,'');
        if (!is_string($value)) throw new HttpException(422,'Search values must be text.');
        return mb_substr(trim($value),0,200);
    }
}
