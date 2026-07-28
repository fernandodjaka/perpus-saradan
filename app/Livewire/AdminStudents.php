<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Student;
use App\Models\User;
use App\Models\Classroom;
use Illuminate\Validation\Rule;

class AdminStudents extends Component
{
    use WithPagination;
    use WithFileUploads;

    public $search = '';
    public $selectedGrade = ''; // '', '10', '11', '12'
    public $selectedClassroom = ''; // '', classroom_id
    public $activeForm = false;
    public $isEditMode = false;
    
    // Identifiers
    public $studentId = null;
    public $userId = null;

    // File import properties
    public $importFile = null;
    public $showImportModal = false;

    // Form fields
    public $name = '';
    public $email = '';
    public $password = '';
    public $nisn = '';
    public $classroom_id = '';
    public $phone_number = '';
    public $address = '';
    public $max_borrow_limit = 3;

    // Success/error messages
    public $message = '';
    public $messageType = ''; // 'success' or 'error'

    protected function rules()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($this->userId),
            ],
            'nisn' => [
                'required',
                'string',
                'max:20',
                Rule::unique('students', 'nisn')->ignore($this->studentId),
            ],
            'classroom_id' => 'required|exists:classrooms,id',
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'max_borrow_limit' => 'required|integer|min:1|max:10',
        ];

        if ($this->isEditMode) {
            $rules['password'] = 'nullable|string|min:8';
        } else {
            $rules['password'] = 'required|string|min:8';
        }

        return $rules;
    }

    public function updatingSearch() { $this->resetPage(); }
    public function updatingSelectedGrade() { $this->resetPage(); $this->selectedClassroom = ''; }
    public function updatingSelectedClassroom() { $this->resetPage(); }

    public function showCreateForm()
    {
        $this->resetForm();
        $this->isEditMode = false;
        $this->activeForm = true;
    }

    public function showEditForm($id)
    {
        $this->resetForm();
        $student = Student::with('user')->find($id);
        if (!$student) {
            $this->message = 'Siswa tidak ditemukan.';
            $this->messageType = 'error';
            return;
        }

        $this->studentId = $student->id;
        $this->userId = $student->user_id;

        $this->name = $student->user->name;
        $this->email = $student->user->email;
        $this->nisn = $student->nisn;
        $this->classroom_id = $student->classroom_id;
        $this->phone_number = $student->phone_number;
        $this->address = $student->address;
        $this->max_borrow_limit = $student->max_borrow_limit;

        $this->isEditMode = true;
        $this->activeForm = true;
    }

    public function saveStudent()
    {
        $this->validate();

        if ($this->isEditMode) {
            // Update User
            $user = User::find($this->userId);
            $userData = [
                'name' => $this->name,
                'email' => $this->email,
            ];
            if (!empty($this->password)) {
                $userData['password'] = bcrypt($this->password);
            }
            $user->update($userData);

            // Update Student
            $student = Student::find($this->studentId);
            $student->update([
                'classroom_id' => $this->classroom_id,
                'nisn' => $this->nisn,
                'phone_number' => $this->phone_number,
                'address' => $this->address,
                'max_borrow_limit' => $this->max_borrow_limit,
            ]);

            $this->message = 'Data siswa berhasil diperbarui!';
        } else {
            // Create User
            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => bcrypt($this->password),
                'role' => 'student',
            ]);

            // Create Student
            Student::create([
                'user_id' => $user->id,
                'classroom_id' => $this->classroom_id,
                'nisn' => $this->nisn,
                'phone_number' => $this->phone_number,
                'address' => $this->address,
                'max_borrow_limit' => $this->max_borrow_limit,
            ]);

            $this->message = 'Siswa baru berhasil ditambahkan!';
        }

        $this->messageType = 'success';
        $this->activeForm = false;
        $this->resetForm();
    }

    public function deleteStudent($id)
    {
        $student = Student::find($id);
        if ($student) {
            // Deleting the user will cascade delete the student record
            $user = User::find($student->user_id);
            if ($user) {
                $user->delete();
            } else {
                $student->delete();
            }
            $this->message = 'Data siswa berhasil dihapus.';
            $this->messageType = 'success';
        }
    }

    public function cancel()
    {
        $this->activeForm = false;
        $this->resetForm();
    }

    public function showImport()
    {
        $this->reset(['importFile']);
        $this->showImportModal = true;
    }

    public function closeImport()
    {
        $this->showImportModal = false;
        $this->reset(['importFile']);
    }

    public function importStudents()
    {
        $this->validate([
            'importFile' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $path = $this->importFile->getRealPath();
        $file = fopen($path, 'r');

        // Detect separator
        $headerLine = fgets($file);
        $separator = ';';
        if (strpos($headerLine, ';') === false && strpos($headerLine, ',') !== false) {
            $separator = ',';
        }
        rewind($file);

        // Read header
        $headers = fgetcsv($file, 0, $separator);
        if ($headers && isset($headers[0])) {
            $headers[0] = preg_replace('/[\x{FEFF}\x{FFFE}]/u', '', $headers[0]);
        }

        $importedCount = 0;
        $skippedCount = 0;

        while (($row = fgetcsv($file, 0, $separator)) !== false) {
            if (count($row) < count($headers)) {
                continue;
            }
            $data = array_combine($headers, array_slice($row, 0, count($headers)));

            if (empty($data['nama']) || empty($data['email']) || empty($data['nisn']) || empty($data['tingkat_kelas']) || empty($data['nama_kelas'])) {
                $skippedCount++;
                continue;
            }

            // Check if email or NISN already exists
            if (User::where('email', trim($data['email']))->exists() || Student::where('nisn', trim($data['nisn']))->exists()) {
                $skippedCount++;
                continue;
            }

            // Get or create classroom
            $grade = (int)trim($data['tingkat_kelas']);
            $className = trim($data['nama_kelas']);
            
            // Validate grade is valid
            if (!in_array($grade, [10, 11, 12])) {
                $skippedCount++;
                continue;
            }

            $classroom = Classroom::firstOrCreate([
                'grade' => $grade,
                'name' => $className
            ]);

            // Create User (default password is 'password')
            $user = User::create([
                'name' => trim($data['nama']),
                'email' => trim($data['email']),
                'password' => bcrypt('password'),
                'role' => 'student',
            ]);

            // Create Student
            Student::create([
                'user_id' => $user->id,
                'classroom_id' => $classroom->id,
                'nisn' => trim($data['nisn']),
                'phone_number' => !empty($data['nomor_hp']) ? trim($data['nomor_hp']) : null,
                'address' => !empty($data['alamat']) ? trim($data['alamat']) : null,
                'max_borrow_limit' => !empty($data['limit_pinjam']) ? (int)$data['limit_pinjam'] : 3,
            ]);

            $importedCount++;
        }

        fclose($file);

        $this->closeImport();
        $this->message = "Berhasil mengimpor {$importedCount} siswa. (Dilewati/Sudah Ada/Tidak Valid: {$skippedCount})";
        $this->messageType = 'success';
    }

    private function resetForm()
    {
        $this->reset([
            'studentId', 'userId', 'name', 'email', 'password', 'nisn', 
            'classroom_id', 'phone_number', 'address', 'max_borrow_limit'
        ]);
        $this->resetErrorBag();
    }

    public function render()
    {
        $query = Student::with(['user', 'classroom']);

        // Search filter
        if (!empty($this->search)) {
            $query->where(function($q) {
                $q->where('nisn', 'like', '%' . $this->search . '%')
                  ->orWhereHas('user', function($userQuery) {
                      $userQuery->where('name', 'like', '%' . $this->search . '%')
                               ->orWhere('email', 'like', '%' . $this->search . '%');
                  });
            });
        }

        // Grade filter
        if (!empty($this->selectedGrade)) {
            $query->whereHas('classroom', function($classQuery) {
                $classQuery->where('grade', $this->selectedGrade);
            });
        }

        // Classroom filter
        if (!empty($this->selectedClassroom)) {
            $query->where('classroom_id', $this->selectedClassroom);
        }

        $students = $query->latest()->paginate(10);

        // Fetch classrooms filtered by selected grade for the filter dropdown
        $filterClassroomsQuery = Classroom::query();
        if (!empty($this->selectedGrade)) {
            $filterClassroomsQuery->where('grade', $this->selectedGrade);
        }
        $filterClassrooms = $filterClassroomsQuery->orderBy('grade')->orderBy('name')->get();

        // Fetch all classrooms for the create/edit form dropdown
        $allClassrooms = Classroom::orderBy('grade')->orderBy('name')->get();

        return view('livewire.admin-students', [
            'students' => $students,
            'filterClassrooms' => $filterClassrooms,
            'allClassrooms' => $allClassrooms,
        ])->layout('layouts.app');
    }
}
