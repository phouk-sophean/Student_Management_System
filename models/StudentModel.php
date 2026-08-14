<?php

class StudentModel
{
    private string $dataFile;

    public function __construct()
    {
        $this->dataFile = __DIR__ . '/../data/students.json';
    }

    public function getAll(): array
    {
        if (!file_exists($this->dataFile)) {
            return [];
        }
        $json = file_get_contents($this->dataFile);
        return json_decode($json, true) ?: [];
    }

    public function find(int $id): ?array
    {
        foreach ($this->getAll() as $student) {
            if ($student['id'] === $id) {
                return $student;
            }
        }
        return null;
    }

    public function create(string $name, int $age, string $grade): void
    {
        $students = $this->getAll();

        $newId = empty($students) ? 1 : max(array_column($students, 'id')) + 1;

        $students[] = [
            'id'    => $newId,
            'name'  => $name,
            'age'   => $age,
            'grade' => $grade,
        ];

        $this->save($students);
    }

    public function update(int $id, string $name, int $age, string $grade): void
    {
        $students = $this->getAll();

        foreach ($students as &$student) {
            if ($student['id'] === $id) {
                $student['name']  = $name;
                $student['age']   = $age;
                $student['grade'] = $grade;
            }
        }
        unset($student);

        $this->save($students);
    }

    public function delete(int $id): void
    {
        $students = $this->getAll();
        $students = array_filter($students, fn($s) => $s['id'] !== $id);
        $this->save(array_values($students));
    }

    private function save(array $students): void
    {
        file_put_contents($this->dataFile, json_encode($students, JSON_PRETTY_PRINT));
    }
}