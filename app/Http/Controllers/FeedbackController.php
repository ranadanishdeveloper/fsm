<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{

    public function store(Request $request)
    {
        $feedback = new Feedback();
        $feedback->workorder_id = $request->wo_id;
        $feedback->user_id = auth()->user()->id;
        $feedback->date = now();
        $feedback->description = $request->description;
        $feedback->parent_id = parentId();
        $feedback->save();

        return redirect()->back()->with('success', __('Feedback successfully add.'));
    }

    public function attachmentDetail(Request $request, $id)
    {
        if (!empty($request->attachment)) {
            $noteFilenameWithExt = $request->file('attachment')->getClientOriginalName();
            $noteFilename = pathinfo($noteFilenameWithExt, PATHINFO_FILENAME);
            $noteExtension = $request->file('attachment')->getClientOriginalExtension();
            $noteFileName = $noteFilename . '_' . time() . '.' . $noteExtension;
            $directory = storage_path('upload/attachment');
            if (!file_exists($directory)) {
                mkdir($directory, 0777, true);
            }
            $request->file('attachment')->storeAs('upload/attachment/', $noteFileName);
        }

        $attachment = new Attachment();
        $attachment->title = $request->title;
        $attachment->workorder_id = decrypt($id);
        $attachment->user_id = auth()->user()->id;
        $attachment->date = now();
        $attachment->notes = $request->notes;
        $attachment->attachment = !empty($request->attachment) ? $noteFileName : '';
        $attachment->parent_id = \Auth::user()->id;
        $attachment->save();
        return redirect()->back()->with('success', __('Attachment successfully add.'));
    }
}
