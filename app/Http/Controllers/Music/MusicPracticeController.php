<?php

namespace App\Http\Controllers\Music;

use App\Http\Controllers\Shared\Ministry\PracticeController;
use App\Http\Requests\Music\StoreMusicPracticeRequest;
use App\Http\Requests\Shared\Ministry\PracticeAttendanceRequest;
use App\Http\Services\Music\MusicPracticeService;
use App\Models\Music\MusicPractice;

class MusicPracticeController extends PracticeController
{
    public function __construct(MusicPracticeService $practiceService)
    {
        parent::__construct($practiceService);
    }

    public function store(StoreMusicPracticeRequest $request)
    {
        return $this->saved($this->practiceService->create($request->validated()), 'Practice Successfully Created');
    }

    public function show(MusicPractice $practice)
    {
        return $this->showPractice($practice);
    }

    public function edit(MusicPractice $practice)
    {
        return $this->form($practice);
    }

    public function update(StoreMusicPracticeRequest $request, MusicPractice $practice)
    {
        return $this->saved($this->practiceService->update($practice, $request->validated()), 'Practice Successfully Updated');
    }

    public function attendance(PracticeAttendanceRequest $request, MusicPractice $practice)
    {
        $this->practiceService->saveAttendance($practice, $request->validated('attendance'));

        return $this->saved($practice, 'Attendance Successfully Saved');
    }

    public function destroy(MusicPractice $practice)
    {
        return $this->remove($practice);
    }
}
