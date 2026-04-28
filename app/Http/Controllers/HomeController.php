<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ActionPlan;
use App\Models\Information;
use App\Models\User;
use App\Models\Question;

class HomeController extends Controller
{
    public function index()
    {
        // Rediriger vers login si non connecté
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        
        $actionPlans = ActionPlan::where('status', 'en_cours')->orderBy('start_date', 'desc')->take(3)->get();
        $informations = Information::where('published', true)->orderBy('published_at', 'desc')->take(3)->get();
        return view('home', compact('actionPlans', 'informations'));
    }

    public function actionPlans()
    {
        $actionPlans = ActionPlan::orderBy('start_date', 'desc')->get();
        return view('action-plans', compact('actionPlans'));
    }

    public function about()
    {
        return view('about');
    }

    public function adminDashboard()
    {
        $totalStudents = User::where('is_admin', false)->count();
        $totalActionPlans = ActionPlan::count();
        $totalInformations = Information::count();
        $recentStudents = User::where('is_admin', false)->orderBy('created_at', 'desc')->take(5)->get();
        $recentQuestions = Question::with('user')->orderBy('created_at', 'desc')->take(5)->get();
        $pendingQuestions = Question::where('status', 'en_attente')->count();
        
        return view('admin.dashboard', compact('totalStudents', 'totalActionPlans', 'totalInformations', 'recentStudents', 'recentQuestions', 'pendingQuestions'));
    }

    public function students()
    {
        $students = User::where('is_admin', false)->orderBy('created_at', 'desc')->get();
        return view('admin.students', compact('students'));
    }

    public function editStudent($id)
    {
        $student = User::findOrFail($id);
        return view('admin.edit-student', compact('student'));
    }

    public function updateStudent(Request $request, $id)
    {
        $student = User::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$id,
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'study_level' => 'nullable|string',
            'university' => 'nullable|string',
            'major' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $student->update($validated);
        return redirect()->route('admin.students')->with('success', 'Étudiant modifié avec succès.');
    }

    public function adminActionPlans()
    {
        $actionPlans = ActionPlan::orderBy('start_date', 'desc')->get();
        return view('admin.action-plans', compact('actionPlans'));
    }

    public function createActionPlan()
    {
        return view('admin.create-action-plan');
    }

    public function storeActionPlan(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|string',
        ]);

        ActionPlan::create($validated);
        return redirect()->route('admin.action.plans')->with('success', 'Plan d\'action créé avec succès.');
    }

    public function editActionPlan($id)
    {
        $actionPlan = ActionPlan::findOrFail($id);
        return view('admin.edit-action-plan', compact('actionPlan'));
    }

    public function updateActionPlan(Request $request, $id)
    {
        $actionPlan = ActionPlan::findOrFail($id);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|string',
        ]);

        $actionPlan->update($validated);
        return redirect()->route('admin.action.plans')->with('success', 'Plan d\'action modifié avec succès.');
    }

    public function deleteActionPlan($id)
    {
        $actionPlan = ActionPlan::findOrFail($id);
        $actionPlan->delete();
        return redirect()->route('admin.action.plans')->with('success', 'Plan d\'action supprimé avec succès.');
    }

    public function adminInformations()
    {
        $informations = Information::orderBy('created_at', 'desc')->get();
        return view('admin.informations', compact('informations'));
    }

    public function createInformation()
    {
        return view('admin.create-information');
    }

    public function storeInformation(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'published' => 'boolean',
        ]);

        $validated['published_at'] = $validated['published'] ? now() : null;
        Information::create($validated);
        return redirect()->route('admin.informations')->with('success', 'Information créée avec succès.');
    }

    public function editInformation($id)
    {
        $information = Information::findOrFail($id);
        return view('admin.edit-information', compact('information'));
    }

    public function updateInformation(Request $request, $id)
    {
        $information = Information::findOrFail($id);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'published' => 'boolean',
        ]);

        $validated['published_at'] = $validated['published'] ? now() : null;
        $information->update($validated);
        return redirect()->route('admin.informations')->with('success', 'Information modifiée avec succès.');
    }

    public function deleteInformation($id)
    {
        $information = Information::findOrFail($id);
        $information->delete();
        return redirect()->route('admin.informations')->with('success', 'Information supprimée avec succès.');
    }
}
