<?php

namespace App\Http\Controllers;

use App\Helpers\Qs;
use App\Repositories\LocationRepo;
use App\Repositories\MyClassRepo;
use App\Models\Chapter;
use App\Models\Subject;
use Illuminate\Support\Facades\Auth;

class AjaxController extends Controller
{
    protected $loc, $my_class;

    public function __construct(LocationRepo $loc, MyClassRepo $my_class)
    {
        $this->loc = $loc;
        $this->my_class = $my_class;
    }

    /**
     * Get LGAs (Local Government Areas) for a specific State
     * AJAX endpoint called when user selects a State
     * 
     * @param int $state_id - The ID of the State
     * @return array - Array of LGA objects with id and name
     */
    public function get_lga($state_id)
    {
        // Fetch all LGAs for the given state_id from LocationRepo
        $lgas = $this->loc->getLGAs($state_id);
        
        // Map LGAs to simple array format for JSON response
        return $data = $lgas->map(function($q){
            return ['id' => $q->id, 'name' => $q->name];
        })->all();
    }

    public function get_class_sections($class_id)
    {
        $sections = $this->my_class->getClassSections($class_id);
        return $sections = $sections->map(function($q){
            return ['id' => $q->id, 'name' => $q->name];
        })->all();
    }

    public function get_class_subjects($class_id)
    {
        $sections = $this->my_class->getClassSections($class_id);
        $subjects = $this->my_class->findSubjectByClass($class_id);

        if(Qs::userIsTeacher()){
            $subjects = $this->my_class->findSubjectByTeacher(Auth::user()->id)->where('my_class_id', $class_id);
        }

        $d['sections'] = $sections->map(function($q){
            return ['id' => $q->id, 'name' => $q->name];
        })->all();
        $d['subjects'] = $subjects->map(function($q){
            return ['id' => $q->id, 'name' => $q->name];
        })->all();

        return $d;
    }

    /**
     * Get chapters for selected subject (used in paper creation)
     * Returns all chapters for the subject/class
     */
    public function get_chapters()
    {
        $subject_id = request()->input('subject_id');
        
        // Get subject to find its class
        $subject = Subject::find($subject_id);
        if (!$subject) {
            return response()->json(['error' => 'Subject not found'], 404);
        }

        // Get chapters for this subject
        $chapters = Chapter::where('subject_id', $subject_id)
            ->orderBy('chapter_number')
            ->get();

        return response()->json([
            'chapters' => $chapters,
            'success' => true
        ]);
    }

}
