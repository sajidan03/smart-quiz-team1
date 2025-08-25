<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class QuizController extends Controller {
    public function getQuestions() {
        return response()->json(Question::all());
    }

    public function storeResult(Request $request) {
        $result = Result::create([
            'user_name' => $request->user_name,
            'answers' => json_encode($request->answers),
            'suggested_career' => $request->suggested_career,
        ]);
        return response()->json($result);
    }
}
