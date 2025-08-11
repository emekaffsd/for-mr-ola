<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Comment;

class CommentController extends Controller
{
    public function create(Request $request){
        $validated = $request->validate([
            'comment' => 'required|string|max:255',
            'commented_by' => 'required|exists:users,id',
            'project_id' => 'required|exists:projects,id',
        ]);

        $response = Comment::create($validated);

        if(!$response){
            return redirect()->back()->with('error', 'Something went wrong.');
        }

        return redirect()->back()->with('success', 'Comment created successfully.');

    }

    public function update(Request $request, $id){
        $user = Auth::user();

        $validated = $request->validate([
            'comment' => 'required|string|max:255',
        ]);
        
        $comment = Comment::findOrFail($id);


        if($user->id != $comment->commented_by){
            return redirect()->back()->with('error', 'you cannot modify comment you did not create');
        }
        
        $comment->comment = $validated['comment'];

        $response = $comment->save();

        if(!$response){
            return redirect()->back()->with('error', 'Something went wrong.');
        }

        return redirect()->back()->with('success', 'Comment updated successfully.');

    }

    public function delete(Request $request, $id){
        $user = Auth::user();
        $comment = Comment::findOrFail($id);

        if($user->id != $comment->commented_by){
            return redirect()->back()->with('error', 'you cannot delete comment you did not create');
        }

        $response = $comment->delete();

        if(!$response){
            return redirect()->back()->with('error', 'Something went wrong.');
        }

        return redirect()->back()->with('success', 'Comment deleted successfully.');
    }
}
