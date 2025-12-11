<?php

namespace App\Http\Controllers;

use App\Helpers\Qs;
use App\Repositories\UserRepo;
use App\Models\Exam;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    protected $user;
    public function __construct(UserRepo $user)
    {
        $this->middleware('auth');
        $this->user = $user;
    }


    public function index()
    {
        return redirect()->route('dashboard');
    }

    public function privacy_policy()
    {
        $data['app_name'] = config('app.name');
        $data['app_url'] = config('app.url');
        $data['contact_phone'] = Qs::getSetting('phone');
        return view('pages.other.privacy_policy', $data);
    }

    public function terms_of_use()
    {
        $data['app_name'] = config('app.name');
        $data['app_url'] = config('app.url');
        $data['contact_phone'] = Qs::getSetting('phone');
        return view('pages.other.terms_of_use', $data);
    }

    /**
     * Dashboard - Show appropriate dashboard based on user type
     * Each user type (Super Admin, Admin, Teacher, Student, Parent, Accountant) gets their own dashboard
     */
    public function dashboard()
    {
        $user = Auth::user();
        $user_type = $user->user_type;
        $data = [];

        // Add exam data to all users
        $data['exams'] = Exam::orderBy('id', 'DESC')->get();
        $data['total_exams'] = Exam::count();

        // Add common data for all users
        if(Qs::userIsTeamSAT()){
            $data['users'] = $this->user->getAll();
        }

        // Route to different dashboards based on user type
        switch($user_type) {
            case 'super_admin':
            case 'admin':
                // Admin/Super Admin dashboard
                return view('pages.admin.dashboard', $data);
                
            case 'teacher':
                // Teacher dashboard
                return view('pages.teacher.dashboard', $data);
                
            case 'student':
                // Student dashboard
                return view('pages.student.dashboard', $data);
                
            case 'parent':
                // Parent dashboard
                return view('pages.parent.dashboard', $data);
                
            case 'accountant':
                // Accountant dashboard
                return view('pages.accountant.dashboard', $data);
                
            default:
                // Default support team dashboard for other user types
                return view('pages.support_team.dashboard', $data);
        }
    }
}

