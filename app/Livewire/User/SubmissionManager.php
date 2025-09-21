<?php

namespace App\Livewire\User;

use App\Models\Submission;
use App\Models\SubmissionCategory;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class SubmissionManager extends Component
{
    public $categoryId;
    public $categories;
    public $description;
    public $submissions;
    public $editingId = null;

    protected $rules = [
        'categoryId' => 'required|integer|exists:submission_categories,id',
        'description' => 'required|string|max:1000',
    ];

    public function save()
    {
        $this->validate();

        Submission::create([
            'user_id' => Auth::id(),
            'category_id' => $this->categoryId,
            'description' => $this->description,
            'status' => 'Pending',
        ]);

        session()->flash('message', 'Your submission has been sent successfully.');
        $this->reset(['categoryId', 'description']);
    }

    public function updated($property)
    {
        $this->validateOnly($property); // ✅ Real-time validation
    }

    public function edit($id)
    {
        $submission = Submission::find($id);
        $this->editingId = $submission->id;
        $this->description = $submission->description;
        $this->categoryId = $submission->category_id;
        $this->loadCategories();
    }

    public function delete($id)
    {
        $submission = Submission::find($id);
        if ($submission) {
            $submission->delete();
            $this->loadCategories();
        }
    }

    public function mount()
    {
        $this->loadCategories();
        $this->resetInput();
        $this->loadSubmissions();
    }

    public function loadCategories()
    {
        $this->categories = SubmissionCategory::where('is_active', true)->get();
    }

    public function loadSubmissions()
    {
        $this->submissions = Submission::where('user_id', Auth::id())->with('category')->latest()->get();
    }

    public function resetInput()
    {
        $this->editingId = null;
        $this->categoryId = null;
        $this->description = null;
    }

    public function render()
    {
        return view('livewire.user.submission-manager');
    }
}
