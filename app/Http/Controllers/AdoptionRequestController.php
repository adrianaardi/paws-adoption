<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\AdoptionRequest;
use App\Models\AdoptionVote;
use App\Models\Animal;

class AdoptionRequestController extends Controller
{
    public function index()
    {
        // load requests + vote counts for table
        $requests = AdoptionRequest::with('animal')
            ->withCount([
                'votes as approved_votes_count' => fn($q) => $q->where('decision','approve'),
                'votes as denied_votes_count'   => fn($q) => $q->where('decision','deny'),
            ])
            ->latest()
            ->get();

        // map of this user's vote: [adoption_request_id => 'approve'|'deny']
        $userVotes = AdoptionVote::where('user_id', Auth::id())
            ->pluck('decision','adoption_request_id');

        return view('adoptions.index', compact('requests','userVotes'));
    }

    public function show($id)
    {
        // (optional) if your show page uses it
        $adoption = AdoptionRequest::with('animal')->findOrFail($id);
        return view('adoptions.show', compact('adoption'));
    }

    public function create($animal_id)
    {
        $animal = Animal::findOrFail($animal_id);
        return view('adoptions.create', compact('animal'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'animal_id'       => 'required|exists:animals,id',
            'applicant_name'  => 'required|string|max:255',
            'email'           => 'required|email',
            'phone'           => 'required|string|max:20',
            'reason'          => 'required|string|max:1000',
        ]);

        $adoption = AdoptionRequest::create(
            $validated + ['status' => 'pending']
        );

        return redirect('/animals')
            ->with('success', 'Your adoption request has been submitted successfully. We will contact you if shortlisted.');
    }

    // STAFF "Approve" button = cast/replace vote=approve; auto-finalize at 3
   public function approve($id, Request $request)
{
    $adoption = AdoptionRequest::findOrFail($id);

    if ($adoption->status !== 'pending') {
        return back()->with('success', 'This request is already finalized.');
    }

    // Record or update vote
    AdoptionVote::updateOrCreate(
        [
            'adoption_request_id' => $adoption->id,
            'user_id' => $request->user()->id
        ],
        ['decision' => 'approve']
    );

    // 🔴 IMPORTANT: re-check approvals via fresh query
    $approvedCount = AdoptionVote::where('adoption_request_id', $adoption->id)
        ->where('decision', 'approve')
        ->count();

    if ($approvedCount >= 3) {
        $adoption->update(['status' => 'approved']);

        // ✅ Update correct column name
        Animal::where('id', $adoption->animal_id)
            ->update(['animal_status' => 'adopted']);

        return back()->with(
            'success',
            'Approved (reached 3 approvals). Animal marked as Adopted.'
        );
    }

    return back()->with('success', 'Your approval vote has been recorded.');
}


    // STAFF "Deny" button = cast/replace vote=deny; (optional auto-deny)
    public function deny($id, Request $request)
    {
        $adoption = AdoptionRequest::findOrFail($id);

        if ($adoption->status !== 'pending') {
            return back()->with('success','This request is already finalized.');
        }

        AdoptionVote::updateOrCreate(
            ['adoption_request_id' => $adoption->id, 'user_id' => $request->user()->id],
            ['decision' => 'deny']
        );

        // If you want auto-deny at 3, uncomment:
         if ($adoption->deniedVotesCount() >= 3) {
             $adoption->update(['status' => 'denied']);
             return back()->with('success','Denied (reached 3 denies).');
         }

        return back()->with('success','Your deny vote has been recorded.');
    }
}
