<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;

class UserRepository implements UserRepositoryInterface
{
    /**
     * Get all users
     */
    public function getAll()
    {
        return User::all();
    }

    /**
     * Get user by ID
     */
    public function getById($id)
    {
        return User::findOrFail($id);
    }

    /**
     * Create a new user
     */
    public function create(array $data)
    {
        return User::create($data);
    }

    /**
     * Update an existing user
     */
    public function update($id, array $data)
    {
        $user = User::findOrFail($id);
        $user->update($data);
        return $user;
    }

    /**
     * Delete a user
     */
    public function delete($id)
    {
        $user = User::findOrFail($id);
        return $user->delete();
    }
}
