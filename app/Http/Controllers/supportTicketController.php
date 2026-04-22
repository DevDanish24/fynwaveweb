<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SupportTicket;
use App\Models\TicketResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Exception;
class SupportTicketController extends Controller
{
    public function index()
    {
        // Logic to display support tickets
        return view('user.support.supportTicket');
    }


public function store(Request $request)
{
    $isAppRequest = $request->input('source') === 'app';

    try {

        // 1️⃣ Validator
        $validator = Validator::make($request->all(), [
            'service'    => 'required|string',
            'txn_id'     => 'nullable|string',
            'remark'     => 'required|string',
            'date'       => 'nullable|date',
            'screenshot' => 'nullable|image|max:2048',
        ]);

        if ($validator->fails()) {

            if ($isAppRequest) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Validation error',
                    'errors'  => $validator->errors(),
                ], 422);
            }

            return back()
                ->withErrors($validator)
                ->withInput();
        }

        // 2️⃣ User ID (App / Web)
        $id = $isAppRequest ? $request->input('id') : session('id');

        if (!$id) {
            if ($isAppRequest) {
                return response()->json([
                    'status'  => false,
                    'message' => 'User not authenticated',
                ], 401);
            }

            return back()->with('error', 'User not authenticated');
        }

        // 3️⃣ File upload
        $path = null;
        if ($request->hasFile('screenshot')) {
            $path = $request->file('screenshot')
                ->storePublicly('tickets', 's3');
        }

        // 4️⃣ Create ticket
        SupportTicket::create([
            'user_id'    => $id,
            'service'    => $request->service,
            'txn_id'     => $request->txn_id,
            'remark'     => $request->remark,
            'date'       => $request->date,
            'screenshot' => $path,
        ]);

        // 5️⃣ Success response
        if ($isAppRequest) {
            return response()->json([
                'status'  => true,
                'message' => 'Support ticket submitted successfully',
            ], 200);
        }

        return back()->with('success', 'Support ticket submitted successfully!');

    } catch (\Exception $e) {

        Log::error('Support ticket creation failed', [
            'error'        => $e->getMessage(),
            'user_id'     => $request->input('id') ?? session('id'),
            'requestData' => $request->except('screenshot'),
        ]);

        if ($isAppRequest) {
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong while submitting the ticket',
            ], 500);
        }

        return back()->with(
            'error',
            'Something went wrong while submitting the ticket. Please try again.'
        );
    }
}

public function indexShow(Request $request)
{
    $query = SupportTicket::with('user');

    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('txn_id', 'like', "%$search%")
              ->orWhere('remark', 'like', "%$search%")
              ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%$search%"));
        });
    }

    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    if ($request->filled('from')) {
        $query->whereDate('created_at', '>=', $request->from);
    }

    if ($request->filled('to')) {
        $query->whereDate('created_at', '<=', $request->to);
    }

    $tickets = $query->latest()->paginate(10);

    return view('admin.support.index', compact('tickets'));
}

public function show($id)
{
    $ticket = SupportTicket::with(['user', 'responses.admin'])->findOrFail($id);
    return view('admin.support.show', compact('ticket'));
}

public function respond(Request $request, $id)
{
    try {
        $request->validate([
            'response' => 'required|string',
            'status' => 'required|in:in_progress,resolved,closed',
        ]);

        $ticket = SupportTicket::findOrFail($id);

        TicketResponse::create([
            'ticket_id' => $ticket->id,
            'admin_id' => auth()->id(),
            'response' => $request->response,
            'status' => $request->status,
            'action_date' => now(),
        ]);

        $ticket->update(['status' => $request->status]);

        return back()->with('success', 'Response submitted successfully.');
        
    } catch (Exception $e) {
        Log::error('Admin ticket response error: '.$e->getMessage(), [
            'admin_id' => auth()->id(),
            'ticket_id' => $id,
        ]);

        return back()->with('error', 'Something went wrong while submitting the response.');
    }
}

}
