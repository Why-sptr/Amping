<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Qna;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QnaController extends Controller
{
    public function index(): View
    {
        return view('admins.qna.index', [
            'qnas' => Qna::with('activity')->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admins.qna.create-edit', [
            'activities' => Activity::orderBy('title')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'activity_id' => ['nullable', 'uuid', 'exists:activities,id'],
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string'],
        ]);

        Qna::create($validatedData);

        return redirect()
            ->route('admin.qnas.index')
            ->with('success', 'QnA created successfully.');
    }

    public function show(Qna $qna): View
    {
        $qna->load('activity');

        return view('admins.qna.show', compact('qna'));
    }

    public function edit(Qna $qna): View
    {
        return view('admins.qna.create-edit', [
            'qna' => $qna,
            'activities' => Activity::orderBy('title')->get(),
        ]);
    }

    public function update(Request $request, Qna $qna): RedirectResponse
    {
        $validatedData = $request->validate([
            'activity_id' => ['nullable', 'uuid', 'exists:activities,id'],
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string'],
        ]);

        $qna->update($validatedData);

        return redirect()
            ->route('admin.qnas.index')
            ->with('success', 'QnA updated successfully.');
    }

    public function destroy(Qna $qna): RedirectResponse
    {
        $qna->delete();

        return redirect()
            ->route('admin.qnas.index')
            ->with('success', 'QnA deleted successfully.');
    }
}
