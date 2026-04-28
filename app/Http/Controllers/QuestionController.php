<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;
use Illuminate\Support\Facades\Auth;

class QuestionController extends Controller
{
    // Formulaire pour poser une question (étudiant)
    public function create()
    {
        return view('questions.create');
    }
    
    // Enregistrer une question (étudiant)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string|min:10',
        ]);
        
        Question::create([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'user_id' => Auth::id(),
            'status' => 'en_attente',
        ]);
        
        return redirect()->route('home')->with('success', 'Votre question a été soumise avec succès!');
    }
    
    // Liste des questions pour l'admin
    public function index()
    {
        $questions = Question::with(['user', 'answeredBy'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('admin.questions', compact('questions'));
    }
    
    // Formulaire de réponse à une question
    public function answer($id)
    {
        $question = Question::with('user')->findOrFail($id);
        return view('admin.answer-question', compact('question'));
    }
    
    // Enregistrer la réponse
    public function storeAnswer(Request $request, $id)
    {
        $question = Question::findOrFail($id);
        
        $validated = $request->validate([
            'answer' => 'required|string|min:10',
            'status' => 'required|string',
        ]);
        
        $question->update([
            'answer' => $validated['answer'],
            'status' => $validated['status'],
            'answered_by' => Auth::id(),
            'answered_at' => now(),
        ]);
        
        return redirect()->route('admin.questions')->with('success', 'Question traitée avec succès!');
    }
    
    // Supprimer une question
    public function destroy($id)
    {
        $question = Question::findOrFail($id);
        $question->delete();
        
        return redirect()->route('admin.questions')->with('success', 'Question supprimée avec succès!');
    }
}
