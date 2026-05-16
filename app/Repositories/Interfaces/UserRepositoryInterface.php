<?php

namespace App\Repositories\Interfaces;

interface UserRepositoryInterface
{
    /**
     * Get all users
     */
    public function getAll();

    /**
     * Get user by ID
     */
    public function getById($id);

    /**
     * Create a new user
     */
    public function create(array $data);

    /**
     * Update an existing user
     */
    public function update($id, array $data);

    /**
     * Delete a user
     */
    public function delete($id);
}
