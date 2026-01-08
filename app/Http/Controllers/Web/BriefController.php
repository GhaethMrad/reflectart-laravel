<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

use App\Models\Brief;
use Mpdf\Mpdf;
use Illuminate\Http\Request;
use App\Http\Requests\DeleteBriefsRequest;
use Illuminate\Support\Facades\Storage;

class BriefController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Brief::class, 'brief');
    }

    public function index()
    {
        $briefs = Brief::orderBy('created_at', 'desc')->get();

        return view('brief.index', compact('briefs'));
    }

    public function show(Brief $brief)
    {
        if ($brief->is_new) {
            $brief->is_new = false;
            $brief->save();
        }

        return view('brief.show', compact('brief'));
    }

    public function exportPdf(Brief $brief)
    {
        $mpdf = new Mpdf([
            'default_font' => 'arabic',
            'mode' => 'utf-8',
            'format' => 'A4',
            'orientation' => 'P'
        ]);

        $html = view('brief.pdf', compact('brief'))->render();

        $mpdf->WriteHTML($html);

        return $mpdf->Output('brief_' . $brief->id . '.pdf', 'D');
    }

    public function exportPdf_Desinger(Brief $brief)
    {
        $mpdf = new Mpdf([
            'default_font' => 'arabic',
            'mode' => 'utf-8',
            'format' => 'A4',
            'orientation' => 'P'
        ]);

        $html = view('brief.pdf_desinger', compact('brief'))->render();

        $mpdf->WriteHTML($html);

        return $mpdf->Output('brief_Desinger' . $brief->id . '.pdf', 'D');
    }

    public function delete(DeleteBriefsRequest $request)
    {
        $this->authorize('bulkDelete', Brief::class);

        try {
            $briefs = Brief::whereIn('id', $request->ids)->get();

            foreach ($briefs as $brief) {
                if ($brief->path_logo && file_exists(public_path($brief->path_logo))) {
                    unlink(public_path($brief->path_logo));
                }

                if ($brief->path_logo1 && file_exists(public_path($brief->path_logo1))) {
                    unlink(public_path($brief->path_logo1));
                }

                if ($brief->path_logo2 && file_exists(public_path($brief->path_logo2))) {
                    unlink(public_path($brief->path_logo2));
                }
            }

            Brief::whereIn('id', $request->ids)->delete();

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

}
