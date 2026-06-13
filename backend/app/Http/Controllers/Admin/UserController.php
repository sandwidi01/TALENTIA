<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UserController extends Controller
{
    /**
     * Liste des utilisateurs (gestion admin).
     */
    public function index(): AnonymousResourceCollection
    {
        return UserResource::collection(
            User::withCount('documents')->latest()->get()
        );
    }
}
