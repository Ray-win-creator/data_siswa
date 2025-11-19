<?php

namespace App\Http\Controllers;

use App\Services\ExportSiswaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExportSiswaController extends Controller
{
    protected $exportService;

    public function __construct(ExportSiswaService $exportService)
    {
        $this->middleware('auth');
        $this->exportService = $exportService;
    }
    
    // Fungsi untuk memeriksa role
    private function checkRole($allowedRoles)
    {
        $user = Auth::user();
        if (!$user || !in_array($user->role, $allowedRoles)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }
    }

    public function exportExcel(Request $request)
    {
        $this->checkRole(['admin', 'guru']);
        $filters = $this->getFilters($request);
        return $this->exportService->exportToExcel($filters);
    }

    public function exportPdf(Request $request)
    {
        $this->checkRole(['admin', 'guru']);
        $filters = $this->getFilters($request);
        return $this->exportService->exportToPdf($filters);
    }

    public function exportWord(Request $request)
    {
        $this->checkRole(['admin', 'guru']);
        $filters = $this->getFilters($request);
        return $this->exportService->exportToWord($filters);
    }
    
    private function getFilters(Request $request)
    {
        return [
            'jurusan' => $request->get('jurusan'),
            'jenis_kelamin' => $request->get('jenis_kelamin'),
            'tanggal_lahir' => $request->get('tanggal_lahir'),
        ];
    }
}