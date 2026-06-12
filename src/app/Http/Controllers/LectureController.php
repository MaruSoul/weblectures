<?php

namespace App\Http\Controllers;

use App\Services\LectureRepository;

class LectureController extends Controller
{
    public function __construct(private LectureRepository $lectures)
    {
    }

    public function index()
    {
        return view('lectures.index', [
            'lectures' => $this->lectures->all(),
        ]);
    }

    public function show(string $slug)
    {
        $lecture = $this->lectures->findBySlug($slug);

        abort_if($lecture === null, 404);

        return view('lectures.show', [
            'lecture' => $lecture,
            'neighbours' => $this->lectures->neighbours($slug),
        ]);
    }
}
