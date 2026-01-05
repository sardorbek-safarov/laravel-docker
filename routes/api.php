<?php


use Illuminate\Support\Facades\Route;
use App\Models\Job;

Route::get('/jobs', function () {
    return Job::with('employer')->paginate(10, ['title', 'employer_id'], 'page', 1);
});
Route::get('/jobs/:id', function (int $id) {
    return Job::find($id);
//    dd($id);
});


