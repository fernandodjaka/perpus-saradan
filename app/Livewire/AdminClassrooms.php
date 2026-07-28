<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Classroom;
use Illuminate\Validation\Rule;

class AdminClassrooms extends Component
{
    use WithPagination;

    public $search = '';
    public $activeForm = false;
    public $isEditMode = false;
    public $classroomId = null;

    // Form fields
    public $grade = '';
    public $name = '';

    // Success/error messages
    public $message = '';
    public $messageType = ''; // 'success' or 'error'

    // Modal fields for Student list
    public $selectedClassroomForStudents = null;
    public $showStudentsModal = false;

    protected function rules()
    {
        return [
            'grade' => 'required|integer|in:10,11,12',
            'name' => [
                'required',
                'string',
                'max:50',
                Rule::unique('classrooms')
                    ->where(function ($query) {
                        return $query->where('grade', $this->grade)
                                     ->where('name', trim($this->name));
                    })
                    ->ignore($this->classroomId)
            ],
        ];
    }

    protected $messages = [
        'name.unique' => 'Kelas dengan tingkat dan nama tersebut sudah terdaftar.',
    ];

    public function showCreateForm()
    {
        $this->resetForm();
        $this->isEditMode = false;
        $this->activeForm = true;
    }

    public function showEditForm($id)
    {
        $this->resetForm();
        $classroom = Classroom::find($id);
        if (!$classroom) {
            $this->message = 'Kelas tidak ditemukan.';
            $this->messageType = 'error';
            return;
        }

        $this->classroomId = $classroom->id;
        $this->grade = $classroom->grade;
        $this->name = $classroom->name;

        $this->isEditMode = true;
        $this->activeForm = true;
    }

    public function saveClassroom()
    {
        $this->name = trim($this->name);
        $this->validate();

        $data = [
            'grade' => $this->grade,
            'name' => $this->name,
        ];

        if ($this->isEditMode) {
            $classroom = Classroom::find($this->classroomId);
            $classroom->update($data);
            $this->message = 'Kelas berhasil diperbarui!';
        } else {
            Classroom::create($data);
            $this->message = 'Kelas baru berhasil ditambahkan!';
        }

        $this->messageType = 'success';
        $this->activeForm = false;
        $this->resetForm();
    }

    public function deleteClassroom($id)
    {
        $classroom = Classroom::find($id);
        if ($classroom) {
            $classroom->delete();
            $this->message = 'Kelas berhasil dihapus.';
            $this->messageType = 'success';
        }
    }

    public function cancel()
    {
        $this->activeForm = false;
        $this->resetForm();
    }

    private function resetForm()
    {
        $this->reset(['classroomId', 'grade', 'name']);
        $this->resetErrorBag();
    }

    public function showStudents($id)
    {
        $this->selectedClassroomForStudents = Classroom::with('students.user')->find($id);
        $this->showStudentsModal = true;
    }

    public function closeStudentsModal()
    {
        $this->showStudentsModal = false;
        $this->selectedClassroomForStudents = null;
    }

    public function render()
    {
        $query = Classroom::query();

        if (!empty($this->search)) {
            $query->where(function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('grade', 'like', '%' . $this->search . '%');
            });
        }

        $classrooms = $query->orderBy('grade')->orderBy('name')->paginate(10);

        return view('livewire.admin-classrooms', [
            'classrooms' => $classrooms,
        ])->layout('layouts.app');
    }
}
