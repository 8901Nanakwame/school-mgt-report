<?php
namespace App\Imports;

use App\Models\students;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\WithBatchInserts;

class importstudents implements
    ToModel,
    WithHeadingRow,
    SkipsEmptyRows,
    WithValidation,
    SkipsOnError,
    SkipsOnFailure,
    WithBatchInserts
{
    use SkipsErrors, SkipsFailures;

    public $schoolclasses_id;
    public $schools_id;

    public function __construct($schoolclasses_id, $schools_id)
    {
        $this->schoolclasses_id = $schoolclasses_id;
        $this->schools_id = $schools_id;
    }

    public function model(array $row)
    {
        return new students([
            'first_name'        => $row['first_name'],
            'last_name'         => $row['last_name'],
            'other_name'        => $row['other_name'],
            'gender'            => $row['gender'],
            'schools_id'        => $this->schools_id,
            'schoolclasses_id'  => $this->schoolclasses_id,
        ]);
    }

    public function rules(): array
    {
        return [
            '*.first_name' => ['required','string'],
            '*.last_name'  => ['required','string'],
        ];
    }

    public function uniqueBy()
    {
        return ['first_name', 'last_name', 'schoolclasses_id', 'schools_id'];
    }


       public function batchSize(): int
    {
        return 100;
    }

    public function customValidationMessages()
    {
        return [
            'first_name.required' => 'First name is required.',
            'last_name.required'  => 'Last name is required.',
        ];
    }
}
