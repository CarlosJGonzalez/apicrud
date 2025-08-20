<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\NoteRequest;
use App\Http\Resources\NoteResource;
use Illuminate\Http\Resources\Json\JsonResource;

class NoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index():JsonResource
    {
        // $notes = Note::all();
        // return response()->json(
        //     $notes, 
        //     200
        // );
        return NoteResource::collection(Note::all());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function store( NoteRequest $request ):JsonResponse
    {
        $note = Note::create(
            $request->all()
        );

        return response()->json([
            'success' => true,
            'data'  => new NoteResource( $note )
        ], 201 );
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResource
    {
        $note = Note::findOrFail( $id );
        // return response()->json(
        //     $note,
        //     200
        // );
        return new NoteResource( $note );
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(NoteRequest $request, $id)
    {
        $note = Note::find( $id);
        $note->update([
            'title' => $request->title,
            'description' => $request->description
        ]);
        return response()->json([
            'success' => true,
            'data'  => new NoteResource( $note )
        ], 200 );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $result = Note::findOrFail($id)->delete();
        if( $result ){
            return response()->json([
                'success' => true
            ], 200 );
        }
        return response()->json([
            'success' => false
        ], 404 );
    }
}
