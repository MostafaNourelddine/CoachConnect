<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ClientRegistration;
use App\Models\Meal;
use App\Models\MealOption;
use App\Models\User;
use Illuminate\Http\Request;

// Assuming this is the user registration model

class MealController extends Controller
{
    public function index(Request $request)
    {
        $search  = $request->input('search');
        $user_id = $request->input('user_id'); // Add this line

        $users = User::orderBy('name')->get();

        $meals = Meal::with(['registration.user', 'options'])
            ->when($search, function ($query, $search) {
                $query->whereHas('options', function ($q) use ($search) {
                    $q->where('description', 'like', "%$search%");
                });
            })
            ->when($user_id, function ($query, $user_id) {
                $query->whereHas('registration.user', function ($q) use ($user_id) {
                    $q->where('id', $user_id);
                });
            })
            ->orderBy('meal_order')
            ->get();

        return view('Admin.Meal.index', compact('meals', 'search', 'users', 'user_id'));
    }

    public function create(Request $request)
    {
        $registrations   = ClientRegistration::with('user')->get();
        $users           = User::all(); // Add this line if needed in the view
        $registration_id = $request->query('registration_id', null);
        return view('Admin.Meal.create', compact('registrations', 'users', 'registration_id'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'registration_id' => 'required|exists:registrations,id',
            'meal_order'      => 'required|integer',
        ]);

        Meal::create([
            'registration_id' => $request->registration_id,
            'meal_order'      => $request->meal_order,
        ]);

        return redirect()->route('admin.meals.index')->with('success', 'Meal created successfully.');
    }

    public function edit(Meal $meal)
    {
        $meal->load('options', 'registration.user'); // preload related data

        $users         = User::all(); // or paginate/filter if needed
        $registrations = ClientRegistration::with('user')->get();

        return view('Admin.Meal.edit', compact('meal', 'users', 'registrations'));
    }

    public function update(Request $request, Meal $meal)
    {
        $request->validate([
            'registration_id' => 'required|exists:registrations,id',
            'meal_order'      => 'required|integer',
        ]);

        $meal->update([
            'registration_id' => $request->registration_id,
            'meal_order'      => $request->meal_order,
        ]);

        return redirect()->route('admin.meals.index')->with('success', 'Meal updated successfully.');
    }

    public function destroy(Meal $meal)
    {
        $meal->options()->delete(); // delete related options first
        $meal->delete();

        return redirect()->route('admin.meals.index')->with('success', 'Meal deleted.');
    }

    // Meal Option Handling
    public function storeOption(Request $request, Meal $meal)
    {
        $request->validate([
            'option_number' => 'required|integer',
            'description'   => 'required|string',
            'proteins'      => 'required|string',
            'calories'      => 'required|numeric',
            'gram'          => 'required|numeric',
        ]);

        $meal->options()->create([
            'option_number' => $request->option_number,
            'description'   => $request->description,
            'proteins'      => $request->proteins,
            'calories'      => $request->calories,
            'gram'          => $request->gram,
        ]);

        return back()->with('success', 'Option added successfully.');
    }

    public function updateOption(Request $request, MealOption $option)
    {
        $request->validate([
            'option_number' => 'required|integer',
            'description'   => 'required|string',
            'proteins'      => 'required|string',
            'calories'      => 'required|numeric',
            'gram'          => 'required|numeric',
        ]);

        $option->update([
            'option_number' => $request->option_number,
            'description'   => $request->description,
            'proteins'      => $request->proteins,
            'calories'      => $request->calories,
            'gram'          => $request->gram,
        ]);

        return back()->with('success', 'Option updated.');
    }

    public function destroyOption(MealOption $option)
    {
        $option->delete();
        return back()->with('success', 'Option deleted.');
    }
    public function createOption(Meal $meal)
    {
        $userName = $meal->user->name ?? 'Unknown';

        return view('Admin.Meal.createOption', compact('meal', 'userName'));
    }

}
