<?php

namespace App\Services;

use Illuminate\Contracts\View\Factory as ViewFactory;
use Illuminate\Http\Response;

class PdfService
{
    public function __construct(private readonly ViewFactory $view)
    {
    }

    public function stream(string $view, array $data, string $filename): Response
    {
        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            return \Barryvdh\DomPDF\Facade\Pdf::loadView($view, $data)->stream($filename);
        }

        return response($this->view->make($view, $data)->render())
            ->header('Content-Type', 'text/html');
    }

    public function download(string $view, array $data, string $filename): Response
    {
        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            return \Barryvdh\DomPDF\Facade\Pdf::loadView($view, $data)->download($filename);
        }

        return response($this->view->make($view, $data)->render())
            ->header('Content-Disposition', 'attachment; filename="'.$filename.'.html"')
            ->header('Content-Type', 'text/html');
    }
}
