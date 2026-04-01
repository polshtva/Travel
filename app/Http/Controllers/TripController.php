<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TripController extends Controller
{
    /**
     * Отображает список всех путешествий пользователя
     */
    public function index()
    {
        $trips = Auth::user()->trips()->orderBy('start_date', 'desc')->get();
        return view('trips.index', compact('trips'));
    }

    /**
     * Показывает форму создания нового путешествия
     */
    public function create()
    {
        return view('trips.create');
    }

    /**
     * Сохраняет новое путешествие в базу данных
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'country' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'description' => 'nullable|string',
            'packing_list' => 'nullable|array',
            'places_to_visit' => 'nullable|array',
            'category' => 'required|string|in:relax,adventure,business,romance,family',
            'budget' => 'nullable|string|max:255',
            'accommodation' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['packing_list'] = json_encode($request->packing_list ?? []);
        $validated['places_to_visit'] = json_encode($request->places_to_visit ?? []);

        Trip::create($validated);

        return redirect()->route('dashboard')->with('success', 'Путешествие успешно создано!');
    }

    /**
     * Показывает конкретное путешествие
     */
    public function show(Trip $trip)
    {
        if ($trip->user_id !== Auth::id()) {
            abort(403, 'У вас нет доступа к этому путешествию');
        }

        return view('trips.show', compact('trip'));
    }

    /**
     * Показывает форму редактирования путешествия
     */
    public function edit(Trip $trip)
    {
        if ($trip->user_id !== Auth::id()) {
            abort(403, 'У вас нет доступа к этому путешествию');
        }

        return view('trips.edit', compact('trip'));
    }

    /**
     * Обновляет путешествие в базе данных
     */
    public function update(Request $request, Trip $trip)
    {
        if ($trip->user_id !== Auth::id()) {
            abort(403, 'У вас нет доступа к этому путешествию');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'country' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'description' => 'nullable|string',
            'packing_list' => 'nullable|array',
            'places_to_visit' => 'nullable|array',
            'category' => 'required|string',
            'budget' => 'nullable|string',
            'accommodation' => 'nullable|string',
            'notes' => 'nullable|string',
            'status' => 'required|string|in:planning,active,completed,cancelled',
        ]);

        $validated['packing_list'] = json_encode($request->packing_list ?? []);
        $validated['places_to_visit'] = json_encode($request->places_to_visit ?? []);

        $trip->update($validated);

        return redirect()->route('trips.show', $trip)->with('success', 'Путешествие обновлено!');
    }

    /**
     * Удаляет путешествие
     */
    public function destroy(Trip $trip)
    {
        if ($trip->user_id !== Auth::id()) {
            abort(403, 'У вас нет доступа к этому путешествию');
        }

        $trip->delete();

        return redirect()->route('dashboard')->with('success', 'Путешествие удалено');
    }
}
