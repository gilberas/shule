<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Student;
use App\Models\ClassLevel;
use App\Models\Stream;
use App\Models\AcademicYear;

class ManageStudents extends Component
{
    // Search & Filter state
    public $search = '';
    public $filterClassLevel = '';
    public $filterStream = '';
    public $filterStatus = '';

    // Modals & view states
    public $showCreateModal = false;
    public $showEditModal = false;
    public $showViewModal = false;
    public $showDeleteModal = false;
    public $studentToDeleteId = null;
    public $viewingStudent = null;

    // Feedback message
    public $successMessage = '';

    // Create form fields
    public $admissionNumber = '';
    public $firstName = '';
    public $lastName = '';
    public $email = '';
    public $dateOfBirth;
    public $address;
    public $parentName;
    public $parentContact;
    public $enrollmentDate;
    public $status = 'active';

    public $classLevelId;
    public $streamId;
    public $academicYearId;

    // Edit form fields
    public $editStudentId;
    public $editAdmissionNumber = '';
    public $editFirstName = '';
    public $editLastName = '';
    public $editEmail = '';
    public $editDateOfBirth;
    public $editAddress;
    public $editParentName;
    public $editParentContact;
    public $editEnrollmentDate;
    public $editStatus = 'active';
    public $editClassLevelId;
    public $editStreamId;
    public $editAcademicYearId;

    public function mount()
    {
        $this->enrollmentDate = now()->format('Y-m-d');
        $activeYear = AcademicYear::where('is_active', true)->first() ?? AcademicYear::first();
        if ($activeYear) {
            $this->academicYearId = $activeYear->id;
        }
    }

    public function render()
    {
        $query = Student::with(['classLevel', 'stream', 'academicYear']);

        if (!empty(trim($this->search))) {
            $term = '%' . trim($this->search) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('first_name', 'like', $term)
                  ->orWhere('last_name', 'like', $term)
                  ->orWhere('email', 'like', $term)
                  ->orWhere('admission_number', 'like', $term)
                  ->orWhere('parent_name', 'like', $term)
                  ->orWhere('parent_contact', 'like', $term);
            });
        }

        if (!empty($this->filterClassLevel)) {
            $query->where('class_level_id', $this->filterClassLevel);
        }

        if (!empty($this->filterStream)) {
            $query->where('stream_id', $this->filterStream);
        }

        if (!empty($this->filterStatus)) {
            $query->where('status', $this->filterStatus);
        }

        $totalStudents = Student::count();
        $activeStudents = Student::where('status', 'active')->count();
        $inactiveStudents = Student::where('status', 'inactive')->count();
        $graduatedStudents = Student::where('status', 'graduated')->count();

        return view('livewire.manage-students', [
            'students' => $query->latest()->get(),
            'classLevels' => ClassLevel::orderBy('display_order')->get(),
            'streams' => Stream::with('classLevel')->get(),
            'academicYears' => AcademicYear::orderBy('display_order')->get(),
            'stats' => [
                'total' => $totalStudents,
                'active' => $activeStudents,
                'inactive' => $inactiveStudents,
                'graduated' => $graduatedStudents,
            ],
        ]);
    }

    public function openCreateModal()
    {
        $this->resetCreateFields();
        $this->enrollmentDate = now()->format('Y-m-d');
        $activeYear = AcademicYear::where('is_active', true)->first() ?? AcademicYear::first();
        if ($activeYear) {
            $this->academicYearId = $activeYear->id;
        }
        $this->admissionNumber = 'STD-' . date('Y') . '-' . str_pad(Student::count() + 1, 4, '0', STR_PAD_LEFT);
        $this->showCreateModal = true;
        $this->showEditModal = false;
        $this->showViewModal = false;
        $this->showDeleteModal = false;
    }

    public function closeModal()
    {
        $this->showCreateModal = false;
        $this->showEditModal = false;
        $this->showViewModal = false;
        $this->showDeleteModal = false;
        $this->studentToDeleteId = null;
        $this->viewingStudent = null;
    }

    public function clearFilters()
    {
        $this->search = '';
        $this->filterClassLevel = '';
        $this->filterStream = '';
        $this->filterStatus = '';
    }

    public function dismissAlert()
    {
        $this->successMessage = '';
    }

    public function store()
    {
        $this->validate([
            'firstName' => 'required|string|max:100',
            'lastName' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'enrollmentDate' => 'required|date',
            'parentName' => 'required|string|max:150',
            'parentContact' => 'required|string|max:50',
            'classLevelId' => 'required',
            'streamId' => 'required',
            'academicYearId' => 'required',
        ]);

        $admissionNum = $this->admissionNumber ?: 'STD-' . date('Y') . '-' . str_pad(Student::count() + 1, 4, '0', STR_PAD_LEFT);

        Student::create([
            'admission_number' => $admissionNum,
            'class_level_id' => $this->classLevelId,
            'stream_id' => $this->streamId,
            'academic_year_id' => $this->academicYearId,
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'email' => $this->email,
            'date_of_birth' => $this->dateOfBirth,
            'address' => $this->address,
            'parent_name' => $this->parentName,
            'parent_contact' => $this->parentContact,
            'enrollment_date' => $this->enrollmentDate,
            'status' => $this->status ?: 'active',
        ]);

        $this->resetCreateFields();
        $this->showCreateModal = false;
        $this->successMessage = 'Student enrolled successfully!';

        if (method_exists($this, 'dispatch')) {
            $this->dispatch('alert', 'Student enrolled successfully!');
        }
    }

    public function viewStudent($id)
    {
        $this->viewingStudent = Student::with(['classLevel', 'stream', 'academicYear'])->find($id);
        $this->showViewModal = true;
    }

    public function editStudent($id)
    {
        $student = Student::find($id);
        if (!$student) return;

        $this->editStudentId = $student->id;
        $this->editAdmissionNumber = $student->admission_number ?? '';
        $this->editFirstName = $student->first_name;
        $this->editLastName = $student->last_name;
        $this->editEmail = $student->email;
        $this->editDateOfBirth = $student->date_of_birth ? \Carbon\Carbon::parse($student->date_of_birth)->format('Y-m-d') : null;
        $this->editAddress = $student->address;
        $this->editParentName = $student->parent_name;
        $this->editParentContact = $student->parent_contact;
        $this->editEnrollmentDate = $student->enrollment_date ? \Carbon\Carbon::parse($student->enrollment_date)->format('Y-m-d') : null;
        $this->editStatus = $student->status;
        $this->editClassLevelId = $student->class_level_id;
        $this->editStreamId = $student->stream_id;
        $this->editAcademicYearId = $student->academic_year_id;

        $this->showEditModal = true;
        $this->showViewModal = false;
    }

    public function update()
    {
        $this->validate([
            'editFirstName' => 'required|string|max:100',
            'editLastName' => 'required|string|max:100',
            'editEmail' => 'required|email|max:150',
            'editClassLevelId' => 'required',
            'editStreamId' => 'required',
            'editAcademicYearId' => 'required',
        ]);

        $student = Student::find($this->editStudentId);
        if ($student) {
            $student->update([
                'admission_number' => $this->editAdmissionNumber ?: $student->admission_number,
                'class_level_id' => $this->editClassLevelId,
                'stream_id' => $this->editStreamId,
                'academic_year_id' => $this->editAcademicYearId,
                'first_name' => $this->editFirstName,
                'last_name' => $this->editLastName,
                'email' => $this->editEmail,
                'date_of_birth' => $this->editDateOfBirth,
                'address' => $this->editAddress,
                'parent_name' => $this->editParentName,
                'parent_contact' => $this->editParentContact,
                'enrollment_date' => $this->editEnrollmentDate,
                'status' => $this->editStatus,
            ]);
        }

        $this->resetInput();
        $this->showEditModal = false;
        $this->successMessage = 'Student updated successfully!';

        if (method_exists($this, 'dispatch')) {
            $this->dispatch('alert', 'Student updated successfully!');
        }
    }

    public function confirmDelete($id)
    {
        $this->studentToDeleteId = $id;
        $this->showDeleteModal = true;
    }

    public function deleteConfirmed()
    {
        if ($this->studentToDeleteId) {
            $this->deleteStudent($this->studentToDeleteId);
            $this->studentToDeleteId = null;
            $this->showDeleteModal = false;
        }
    }

    public function deleteStudent($id)
    {
        $student = Student::find($id);
        if ($student) {
            $student->delete();
        }
        $this->successMessage = 'Student deleted successfully!';
        if (method_exists($this, 'dispatch')) {
            $this->dispatch('alert', 'Student deleted successfully!');
        }
    }

    public function resetCreateFields()
    {
        $this->reset([
            'admissionNumber', 'firstName', 'lastName', 'email', 'dateOfBirth',
            'address', 'parentName', 'parentContact', 'enrollmentDate', 'status',
            'classLevelId', 'streamId', 'academicYearId'
        ]);
        $this->status = 'active';
    }

    public function resetInput()
    {
        $this->editStudentId = null;
        $this->editAdmissionNumber = '';
        $this->editFirstName = '';
        $this->editLastName = '';
        $this->editEmail = '';
        $this->editDateOfBirth = null;
        $this->editAddress = '';
        $this->editParentName = '';
        $this->editParentContact = '';
        $this->editEnrollmentDate = null;
        $this->editStatus = 'active';
        $this->editClassLevelId = null;
        $this->editStreamId = null;
        $this->editAcademicYearId = null;
    }
}
