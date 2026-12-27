<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{

    private function menu()
    {
        return [
            1 => ['name' => 'بيتزا بالجبنة', 'price' => 35, 'category' => 'pizza', 'ingredients' => 'جبنة موزاريال '],
            2 => ['name' => 'بيتزا خضار', 'price' => 55, 'category' => 'pizza', 'ingredients' => 'خضار'],
            3 => ['name' => 'برجر لحم', 'price' => 40, 'category' => 'burger', 'ingredients' => 'لحم مشوي مع جبنة'],
            4 => ['name' => 'برجر دجاج', 'price' => 32, 'category' => 'burger', 'ingredients' => 'دجاج مقرمش'],
            5 => ['name' => 'عصير برتقال', 'price' => 12, 'category' => 'drinks', 'ingredients' => 'عصير طبيعي'],
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
            return view('menu.index', ['menu' => $this->menu()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $menu = $this->menu();
        if (!isset($menu[$id])) {
            abort(404);
        }
        return view('menu.show', ['item' => $menu[$id]]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
