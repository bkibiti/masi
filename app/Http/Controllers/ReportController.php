<?php

namespace App\Http\Controllers;

use App\Services\GroupStatusReport;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Contracts\View\View;
use Symfony\Component\HttpFoundation\Response;

class ReportController extends Controller
{
    /** The list of reports. */
    public function index(): View
    {
        return view('reports.index');
    }

    /** MASI 2002 GROUP STATUS: one A4 page for members, today's position. Opens in the browser. */
    public function groupStatusPreview(GroupStatusReport $report): Response
    {
        return $this->groupStatusPdf($report)->stream($this->groupStatusFileName());
    }

    /** Same report, downloaded as a PDF file. */
    public function groupStatusDownload(GroupStatusReport $report): Response
    {
        return $this->groupStatusPdf($report)->download($this->groupStatusFileName());
    }

    private function groupStatusPdf(GroupStatusReport $report)
    {
        return PDF::loadView('reports.group_status_pdf', ['report' => $report->build()])->setPaper('a4', 'portrait')
            ->setOption('isFontSubsettingEnabled', true);
    }

    private function groupStatusFileName(): string
    {
        return 'MASI-2002-Group-Status-' . now('Africa/Dar_es_Salaam')->format('Y-m-d') . '.pdf';
    }
}
