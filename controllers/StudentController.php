<?php

require_once __DIR__ . '/../models/StudentModel.php';

class StudentController
{
    private StudentModel $model;
    private string $action;

    public function __construct(string $action = 'dashboard')
    {
        $this->model = new StudentModel();
        $this->action = $action;
    }

    public function dashboard(): void
    {
        $students = $this->model->getAll();

        $totalStudents = count($students);

        $gradeCounts = [];
        foreach ($students as $student) {
            $grade = $student['grade'];
            $gradeCounts[$grade] = ($gradeCounts[$grade] ?? 0) + 1;
        }

        $averageAge = $totalStudents > 0
            ? round(array_sum(array_column($students, 'age')) / $totalStudents, 1)
            : 0;

        $gradeAStudents = array_filter($students, fn($s) => $s['grade'] === 'A');
        usort($gradeAStudents, fn($a, $b) => $b['id'] <=> $a['id']);

        $totalGradeA = count($gradeAStudents);
        $recentStudents = array_slice($gradeAStudents, 0, 6);

        $action = $this->action;

        require __DIR__ . '/../views/dashboard.php';
    }

    // GET /?action=index  (supports ?search=, ?grade=, and modal reopen via ?modal=create|edit)
    public function index(): void
    {
        $students = $this->model->getAll();

        $search = trim($_GET['search'] ?? '');
        $gradeFilter = trim($_GET['grade'] ?? '');

        if ($search !== '') {
            $students = array_filter($students, function ($student) use ($search) {
                return stripos($student['name'], $search) !== false;
            });
        }

        if ($gradeFilter !== '') {
            $students = array_filter($students, function ($student) use ($gradeFilter) {
                return $student['grade'] === $gradeFilter;
            });
        }

        // Data used to re-open the modal (e.g. after a validation error)
        $modalType   = $_GET['modal'] ?? null; // 'create' or 'edit'
        $modalError  = $_GET['error'] ?? null;
        $modalId     = (int) ($_GET['id'] ?? 0);
        $modalValues = [
            'name'  => $_GET['name'] ?? '',
            'age'   => $_GET['age'] ?? '',
            'grade' => $_GET['grade_value'] ?? '',
        ];

        $action = $this->action;

        require __DIR__ . '/../views/index.php';
    }

    // POST /?action=create  (called from the modal form)
    public function create(): void
    {
        $name  = trim($_POST['name'] ?? '');
        $age   = trim($_POST['age'] ?? '');
        $grade = trim($_POST['grade'] ?? '');

        if ($name === '' || $age === '' || $grade === '') {
            $query = http_build_query([
                'action'      => 'index',
                'modal'       => 'create',
                'error'       => 'Please fill in all fields.',
                'name'        => $name,
                'age'         => $age,
                'grade_value' => $grade,
            ]);
            header('Location: index.php?' . $query);
            exit;
        }

        $this->model->create($name, (int) $age, $grade);
        header('Location: index.php?action=index');
        exit;
    }

    // POST /?action=edit&id=X  (called from the modal form)
    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $student = $this->model->find($id);

        if (!$student) {
            die('Student not found. <a href="index.php?action=index">Back to list</a>');
        }

        $name  = trim($_POST['name'] ?? '');
        $age   = trim($_POST['age'] ?? '');
        $grade = trim($_POST['grade'] ?? '');

        if ($name === '' || $age === '' || $grade === '') {
            $query = http_build_query([
                'action'      => 'index',
                'modal'       => 'edit',
                'id'          => $id,
                'error'       => 'Please fill in all fields.',
                'name'        => $name,
                'age'         => $age,
                'grade_value' => $grade,
            ]);
            header('Location: index.php?' . $query);
            exit;
        }

        $this->model->update($id, $name, (int) $age, $grade);
        header('Location: index.php?action=index');
        exit;
    }

    public function show(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $student = $this->model->find($id);

        if (!$student) {
            die('Student not found. <a href="index.php?action=index">Back to list</a>');
        }

        $action = $this->action;

        require __DIR__ . '/../views/show.php';
    }

    public function delete(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $this->model->delete($id);
        header('Location: index.php?action=index');
        exit;
    }
}