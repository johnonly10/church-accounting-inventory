<?php

namespace App\Http\Controllers\Dance;

use App\Http\Controllers\Shared\Ministry\PracticeController;
use App\Http\Requests\Dance\StoreDancePracticeRequest;
use App\Http\Requests\Shared\Ministry\PracticeAttendanceRequest;
use App\Http\Services\Dance\DancePracticeService;
use App\Models\Dance\DancePractice;

class DancePracticeController extends PracticeController
{
    public function __construct(DancePracticeService $practiceService)
    {
        parent::__construct($practiceService);
    }

    public function store(StoreDancePracticeRequest $request)
    {
        return $this->saved($this->practiceService->create($request->validated()), 'Practice Successfully Created');
    }

    public function show(DancePractice $practice)
    {
        return $this->showPractice($practice);
    }

    public function edit(DancePractice $practice)
    {
        return $this->form($practice);
    }

    public function update(StoreDancePracticeRequest $request, DancePractice $practice)
    {
        return $this->saved($this->practiceService->update($practice, $request->validated()), 'Practice Successfully Updated');
    }

    public function attendance(PracticeAttendanceRequest $request, DancePractice $practice)
    {
        $this->practiceService->saveAttendance($practice, $request->validated('attendance'));

        return $this->saved($practice, 'Attendance Successfully Saved');
    }

    public function destroy(DancePractice $practice)
    {
        return $this->remove($practice);
    }
}
