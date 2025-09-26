<?php
namespace App\Http\Controllers;

use App\Models\ClientRegistration;
use App\Models\Expert;
use App\Models\Meal;
use App\Models\Program;
use App\Models\Review;
use App\Models\User;
use App\Models\Workout;
use App\Models\WorkoutDay;
use App\Models\WorkoutMove;
use Illuminate\Http\Request;

class AdminController extends Controller
{

    public function index()
    {
        return view('Admin.Login');
    }

    public function GetApplications()
    {
        $verifiedApplications = ClientRegistration::with('user')
            ->where('is_verified', 1)
            ->get();

        $rejectedApplications = ClientRegistration::with('user')
            ->whereNotNull('rejection_reason')
            ->where('is_verified', 0) // optional: exclude verified rejections if you want
            ->get();

        $pendingApplications = ClientRegistration::with('user')
            ->whereNull('rejection_reason')
            ->where('is_verified', 0)
            ->get();
        $applicationsCount = $pendingApplications->count();
        return view('Admin.Applications', [
            'verifiedApplications' => $verifiedApplications,
            'rejectedApplications' => $rejectedApplications,
            'pendingApplications'  => $pendingApplications,
            'applicationsCount'    => $applicationsCount,
        ]);

    }
    public function showRejectedApplications(Request $request)
    {
        $query = ClientRegistration::whereNotNull('rejection_reason')->with('user');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%$search%")
                    ->orWhereHas('user', fn($q) => $q->where('name', 'like', "%$search%"));
            });
        }

        if ($request->filter_updated !== null) {
            $query->where('is_updated', $request->filter_updated);
        }

        $rejectedRegistrations = $query->orderByDesc('updated_at')->get();

        return redirect()->route('admin.applications')->with('success', 'Rejected applications retrieved successfully.');
    }

    public function showVerifiedUserData($userId)
    {
        // Find the registration using user_id
        $registration = ClientRegistration::with([
            'user',
            'meals.options',
            'workoutDays.moves',
        ])->where('user_id', $userId)->latest()->firstOrFail();

        $meals       = $registration->meals()->orderBy('meal_order')->get();
        $workoutDays = $registration->workoutDays()->get();

        return view('Admin.Applications.VerifiedMeals', compact('meals', 'workoutDays', 'registration'));
    }

    public function ViewApplication($id)
    {
        $application = ClientRegistration::with('user')->find($id);

        // Assuming program_id is a foreign key in ClientRegistration
        $programName = null;
        if ($application && $application->program_id) {
            $programName = \App\Models\Program::where('id', $application->program_id)->value('title');
        }

        return view('Admin.ViewApplication', compact('application', 'programName'));
    }

    public function RejectApplication($id, Request $request)
    {
        $validate = $request->validate([
            'reason' => 'required',
        ]);
        $application                   = ClientRegistration::findOrFail($id);
        $application->rejection_reason = $validate['reason'];
        $application->is_updated       = false;
        $application->save();
        return redirect()->route('admin.applications')->with('success', 'Application rejected successfully.');

    }

    public function StoreMeals(Request $request, $id)
    {
        // Validate input
        $validated = $request->validate([
            'meals'                         => 'required|array',
            'meals.*.name'                  => 'required|string',
            'meals.*.options'               => 'required|array',
            'meals.*.options.*.description' => 'required|string',
            'meals.*.options.*.proteins'    => 'required|numeric',
            'meals.*.options.*.calories'    => 'required|numeric',
            'meals.*.options.*.grams'       => 'required|numeric',
            'user_id'                       => 'required|integer|exists:users,id',
        ]);

        $registration                   = ClientRegistration::findOrFail($id);
        $registration->rejection_reason = null;
        $registration->is_updated       = false;
        // Get current max meal_order for this registration
        $maxOrder = Meal::where('registration_id', $registration->id)->max('meal_order');
        if (is_null($maxOrder)) {
            $maxOrder = 0;
        }

        // Create new meals, incrementing meal_order from maxOrder + 1
        foreach ($validated['meals'] as $mealIndex => $mealData) {
            $mealOrder = $maxOrder + $mealIndex + 1;

            $meal = Meal::create([
                'registration_id' => $registration->id,
                'meal_order'      => $mealOrder,
                'name'            => $mealData['name'],
            ]);

            foreach ($mealData['options'] as $optionIndex => $option) {
                $meal->options()->create([
                    'option_number' => $optionIndex + 1,
                    'description'   => $option['description'],
                    'proteins'      => $option['proteins'],
                    'calories'      => $option['calories'],
                    'gram'          => $option['grams'],
                ]);
            }
        }

        // Mark registration verified
        $registration->update([
            'is_verified'      => 1,
            'rejection_reason' => "",
        ]);

        return redirect()->back()->with('success', ' meals added successfully.');
    }
    public function Verify($id, Request $request)
    {
        // Find the application by ID or fail
        $application = ClientRegistration::findOrFail($id);

        // When admin verifies:
        // - rejection_reason is cleared (null)
        // - is_updated is reset to false (0)
        // - You may want to set a verified flag if you have one, e.g., is_verified = true

        $application->rejection_reason = null;
        $application->is_updated       = false;

        // If you track verification status, e.g.:
        // $application->is_verified = true;

        $application->save();

        // Redirect back to the application view page or applications list with success message
        return redirect()->back()
            ->with('success', 'Application verified successfully.');
    }

    public function storeWorkoutPlan(Request $request, $id)
    {
        // Find the registration by the route parameter
        $registration                   = ClientRegistration::findOrFail($id);
        $registration->rejection_reason = null;
        $registration->is_updated       = false;
        // Validate the request, but no need for registration_id in the form because you get it from $id
        $validated = $request->validate([
            'workouts'                     => 'required|array',
            'workouts.*.day_name'          => 'required|string',
            'workouts.*.moves'             => 'required|array',
            'workouts.*.moves.*.name'      => 'required|string',
            'workouts.*.moves.*.sets'      => 'required|integer|min:0',
            'workouts.*.moves.*.reps'      => 'required|integer|min:0',
            'workouts.*.moves.*.video_url' => 'nullable|url',
        ]);

        // Find or create workout for this registration
        $workout = Workout::firstOrCreate(
            ['registration_id' => $registration->id],
            ['days_per_week' => count($validated['workouts'])]// optional default
        );

        // Delete existing workout days and moves for this workout if you want to replace old ones
        $workout->days()->each(function ($day) {
            $day->moves()->delete();
            $day->delete();
        });

        // Loop through workout days from validated data
        foreach ($validated['workouts'] as $dayData) {
            // Create workout day linked to this workout
            $day = WorkoutDay::create([
                'workout_id' => $workout->id,
                'day_name'   => $dayData['day_name'],
            ]);

            // Create moves for this day
            foreach ($dayData['moves'] as $moveData) {
                WorkoutMove::create([
                    'day_id'    => $day->id,
                    'name'      => $moveData['name'],
                    'sets'      => $moveData['sets'],
                    'reps'      => $moveData['reps'],
                    'video_url' => $moveData['video_url'] ?? null,
                ]);
            }
        }

        return redirect()->back()->with('success', 'Workout plan saved successfully.');
    }
    public function unreject($id)
    {
        $registration = ClientRegistration::findOrFail($id);

        // Set rejection_reason to null and mark as not updated (optional)
        $registration->rejection_reason = null;
        $registration->is_updated       = false; // Optional: reset update flag
        $registration->save();

        return redirect()->route('admin.applications.rejected')->with('success', 'Application has been unrejected.');
    }
    public function ViewVerifiedMeals(User $user)
    {
        $meals = Meal::with('options')->where('user_id', $user->id)->orderBy('meal_order')->get();

        return view('Admin.Applications.VerifiedMeals', compact('meals', 'user'));
    }
    public function dashboard()
    {
        $verifiedCount = ClientRegistration::where('is_verified', 1)->count();

        // 2. Rejected: rejection_reason is not null or not empty
        $rejectedCount = ClientRegistration::where(function ($query) {
            $query->whereNotNull('rejection_reason')
                ->where('rejection_reason', '!=', '');
        })->count();

        // 3. Pending: is_verified = 0 and rejection_reason is null or empty
        $pendingCount = ClientRegistration::where('is_verified', 0)
            ->where(function ($query) {
                $query->whereNull('rejection_reason')
                    ->orWhere('rejection_reason', '');
            })->count();
        $programCount = Program::count();
        $expertCount  = Expert::count();
        $mealCount    = Meal::count();
        // Reviews
        $verifiedReviewCount   = Review::where('is_verified', true)->count();
        $unverifiedReviewCount = Review::where('is_verified', false)->count();

        return view('admin.dashboard', compact(
            'pendingCount', 'verifiedCount', 'rejectedCount',
            'programCount', 'expertCount', 'mealCount',
            'verifiedReviewCount', 'unverifiedReviewCount'
        ));
    }

}
