<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;
use Mpdf\Mpdf;
use App\Http\Requests\DeleteMessagesRequest;


class MessageController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Message::class, 'message');
    }

    public function index()
    {
        $messages = Message::orderBy('created_at', 'desc')->get();

        foreach ($messages as $m) {
            if ($m->is_new) {
                $m->is_new = false;
                $m->save();
            }
        }

        return view('tables.message.index', compact('messages'));
    }


    public function exportPdf()
    {
        $this->authorize('export', Message::class);

        $messages = Message::get();

        $mpdf = new Mpdf([
            'default_font' => 'arabic',
            'mode' => 'utf-8',
            'format' => 'A4',
            'orientation' => 'P'
        ]);

        $html = view('tables.message.pdf', compact('messages'))->render();

        $mpdf->WriteHTML($html);

        return $mpdf->Output('All_Messages' . '.pdf', 'D');
    }



    public function destroy(DeleteMessagesRequest $request)
    {
        $this->authorize('bulkDelete', Message::class);

        try {
            $messageIds = $request->input('message_ids', []);

            if (empty($messageIds)) {
                return response()->json(['success' => false, 'message' => 'No messages selected.']);
            }

            Message::whereIn('id', $messageIds)->delete();
            return response()->json(['success' => true, 'message' => 'Messages deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error deleting messages.']);
        }
    }
}
