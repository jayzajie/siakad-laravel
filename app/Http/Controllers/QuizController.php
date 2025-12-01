<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\QuizAttempt;
use App\Models\QuizAnswer;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuizController extends Controller
{
    // Guru: Manage quizzes
    public function index()
    {
        if (auth()->user()->isGuru()) {
            $quizzes = Quiz::where('guru_id', auth()->user()->guru->id)
                ->with('mataPelajaran')
                ->withCount('questions')
                ->latest()
                ->paginate(15);
        } else {
            $quizzes = Quiz::with('mataPelajaran')
                ->where('is_active', true)
                ->where('tanggal_selesai', '>=', now())
                ->latest()
                ->paginate(15);
        }

        return view('quiz.index', compact('quizzes'));
    }

    public function create()
    {
        $mapels = MataPelajaran::all();
        return view('quiz.create', compact('mapels'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'durasi_menit' => 'required|integer|min:1',
            'passing_score' => 'required|integer|min:0|max:100',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
        ]);

        $validated['guru_id'] = auth()->user()->guru->id;

        Quiz::create($validated);

        return redirect()->route('quiz.index')
            ->with('success', 'Quiz berhasil dibuat');
    }

    public function edit(Quiz $quiz)
    {
        $mapels = MataPelajaran::all();
        $quiz->load('questions');
        return view('quiz.edit', compact('quiz', 'mapels'));
    }

    public function update(Request $request, Quiz $quiz)
    {
        $validated = $request->validate([
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'durasi_menit' => 'required|integer|min:1',
            'passing_score' => 'required|integer|min:0|max:100',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'is_active' => 'boolean',
        ]);

        $quiz->update($validated);

        return redirect()->route('quiz.index')
            ->with('success', 'Quiz berhasil diupdate');
    }

    public function destroy(Quiz $quiz)
    {
        $quiz->delete();

        return redirect()->route('quiz.index')
            ->with('success', 'Quiz berhasil dihapus');
    }

    public function addQuestion(Quiz $quiz)
    {
        return view('quiz.add-question', compact('quiz'));
    }

    public function storeQuestion(Request $request, Quiz $quiz)
    {
        $validated = $request->validate([
            'pertanyaan' => 'required|string',
            'tipe' => 'required|in:multiple,essay',
            'pilihan_a' => 'required_if:tipe,multiple',
            'pilihan_b' => 'required_if:tipe,multiple',
            'pilihan_c' => 'required_if:tipe,multiple',
            'pilihan_d' => 'required_if:tipe,multiple',
            'jawaban_benar' => 'required_if:tipe,multiple|in:A,B,C,D',
            'poin' => 'required|integer|min:1',
        ]);

        $validated['quiz_id'] = $quiz->id;

        QuizQuestion::create($validated);

        return redirect()->route('quiz.add-question', $quiz)
            ->with('success', 'Soal berhasil ditambahkan');
    }

    // Siswa: Attempt quiz
    public function attempt(Quiz $quiz)
    {
        if (!$quiz->isAvailable()) {
            return back()->with('error', 'Quiz tidak tersedia saat ini');
        }

        $siswa = auth()->user()->siswa;
        
        // Check if already attempted
        $existingAttempt = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('siswa_id', $siswa->id)
            ->whereNotNull('finished_at')
            ->first();

        if ($existingAttempt) {
            return redirect()->route('quiz.results', $existingAttempt)
                ->with('info', 'Anda sudah mengerjakan quiz ini');
        }

        // Create new attempt
        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'siswa_id' => $siswa->id,
            'started_at' => now(),
        ]);

        $quiz->load('questions');

        return view('quiz.attempt', compact('quiz', 'attempt'));
    }

    public function submit(Request $request, QuizAttempt $attempt)
    {
        $validated = $request->validate([
            'answers' => 'required|array',
            'answers.*' => 'required|string',
        ]);

        DB::transaction(function () use ($validated, $attempt) {
            foreach ($validated['answers'] as $questionId => $jawaban) {
                $question = QuizQuestion::find($questionId);
                
                $isCorrect = $question->checkAnswer($jawaban);
                $poinDidapat = $isCorrect ? $question->poin : 0;

                QuizAnswer::create([
                    'attempt_id' => $attempt->id,
                    'question_id' => $questionId,
                    'jawaban' => $jawaban,
                    'is_correct' => $isCorrect,
                    'poin_didapat' => $poinDidapat,
                ]);
            }

            $attempt->finished_at = now();
            $attempt->save();
            $attempt->calculateScore();
        });

        return redirect()->route('quiz.results', $attempt)
            ->with('success', 'Quiz berhasil dikumpulkan');
    }

    public function results(QuizAttempt $attempt)
    {
        $attempt->load(['quiz.questions', 'answers.question', 'siswa.user']);
        return view('quiz.results', compact('attempt'));
    }
}
