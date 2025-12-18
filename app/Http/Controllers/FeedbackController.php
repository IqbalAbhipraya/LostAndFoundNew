<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Feedback; 
use Illuminate\Support\Facades\Validator; 
use illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    public function index()
    {
        // Fetch all feedback, latest first
        $feedbacks = Feedback::latest()->get(); 

        return view('adminPage.adminpage', compact('feedbacks'));
    }    
    public function create()
    {
        return view('feedback'); 
    }

    public function store(Request $request)
    {
        
        $validator = Validator::make($request->all(), [
            'name'    => 'nullable|string|max:255',
            'email'   => 'nullable|email|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string', 
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                        ->withErrors($validator)
                        ->withInput(); 
        }

        $feedbackData = $request->only([
            'name',
            'email',
            'subject',
            'message'
        ]);

        Feedback::create($feedbackData);
        return redirect()->route('dashboard')->with('success', 'Terima kasih! Feedback Anda telah terkirim.');
    }

    public function update(Request $request, $id)
    {
        $feedback = Feedback::findOrFail($id);
        // Toggle status: If Pending -> make Resolved, otherwise make Pending
        $feedback->status = $feedback->status === 'Pending' ? 'Resolved' : 'Pending';
        $feedback->save();

        return redirect()->back()->with('success', 'Feedback status updated!');
    }

    public function destroy($id)
    {
        $feedback = Feedback::findOrFail($id);
        $feedback->delete();

        return redirect()->back()->with('success', 'Feedback deleted successfully!');
    }
}