<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotesController extends Controller
{
    private $notes = [
        "Mohamed Alaoui" => 16,
        "Ahmed Bennani" => 14,
        "Rachida kich" => 6,
        "Aicha Saaoudi" => 19,
        "Noura Alaoui" => 7,
        "Samar Rhaoussi" => 13,
        "Aicha Siraj" => 10,
        "Samiha Hakim" => 9,
        "Mohamed Rami" => 17,
        "Sami Tazi" => 7,
        "Noura Tazi" => 14
    ];

    public function index()
    {
        $notes = $this->notes;

        arsort($notes);

        if (session()->has('result')) {
            $notes = session('result');
        }

        return view('notes', compact('notes'));
    }

    public function search(Request $request)
    {
        $rech = $request->txtRech;
        $result = [];

        foreach ($this->notes as $name => $note) {
            if (stripos($name, $rech) !== false) {
                $result[$name] = $note;
            }
        }

        arsort($result);

        return redirect()
            ->route('all')
            ->with('result', $result)
            ->withInput();
    }
}
