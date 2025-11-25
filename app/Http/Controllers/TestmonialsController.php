<?php

namespace App\Http\Controllers;

use App\Models\testmonials;
use App\Http\Requests\StoretestmonialsRequest;
use App\Http\Requests\UpdatetestmonialsRequest;
use Illuminate\Support\Facades\Storage;


class TestmonialsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     public function index()
    {
        $testmonials=testmonials::paginate(10);
        return view('admin.testmonials.index',get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('admin.testmonials.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoretestmonialsRequest $request)
    {
        $data=$request->validated();
          // image uploading 
        // 1- get image
        $image = $request->image;
        // 2- change it's current name
        $newImageName = time() . '-' . $image->getClientOriginalName();
        // 3- move image to my project
        $image->storeAs('testmonials', $newImageName, 'public');
        // 4- save new name to database record
        $data['image'] = $newImageName;
        testmonials::create($data);
        return to_route('admin.testmonials.index')->with('sucessfuly',__('keywords.create_successfuly'));
    }

    /**
     * Display the specified resource.
     */
    public function show(testmonials $testmonial)
    {
        return view('admin.testmonials.show',get_defined_vars());
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(testmonials $testmonial)
    {
       return view('admin.testmonials.edit',get_defined_vars());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatetestmonialsRequest $request, testmonials $testmonial)
    {
        $data=$request->validated();
        if ($request->hasFile('image')) {
                // image uploading 
                // 0- delete old image
                Storage::delete("public/testmonials/$testmonial->image");
                // 1- get image
                $image = $request->image;
                // 2- change it's current name
                $newImageName = time() . '-' . $image->getClientOriginalName();
                // 3- move image to my project
                $image->storeAs('testmonials', $newImageName, 'public');
                // 4- save new name to database record
                $data['image'] = $newImageName;
            }
        $testmonial->update($data);
        return to_route('admin.testmonials.index')->with('sucessfuly',__('keywords.update_successfuly'));
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(testmonials $testmonial)
    {
        Storage::delete("public/testmonials/$testmonial->image");
        $testmonial->delete();
         return to_route('admin.testmonials.index')->with('sucessfuly',__('keywords.deleted_successfuly'));
    }
}
