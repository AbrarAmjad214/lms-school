<?php

namespace App\Policies;

use App\Models\Paper;
use App\User;

class PaperPolicy
{
    /**
     * Determine if the user can view any papers
     */
    public function viewAny(User $user)
    {
        return true;
    }

    /**
     * Determine if the user can view the paper
     */
    public function view(User $user, Paper $paper)
    {
        return true; // Anyone can view published papers
    }

    /**
     * Determine if the user can create papers
     */
    public function create(User $user)
    {
        return $user->user_type === 'teacher' || $user->user_type === 'admin' || $user->user_type === 'super_admin';
    }

    /**
     * Determine if the user can update the paper
     */
    public function update(User $user, Paper $paper)
    {
        // Only the creator or admins can update
        return $user->id === $paper->created_by || $user->user_type === 'admin' || $user->user_type === 'super_admin';
    }

    /**
     * Determine if the user can delete the paper
     */
    public function delete(User $user, Paper $paper)
    {
        // Only the creator or admins can delete
        return $user->id === $paper->created_by || $user->user_type === 'admin' || $user->user_type === 'super_admin';
    }

    /**
     * Determine if the user can edit the paper
     */
    public function edit(User $user, Paper $paper)
    {
        // Only the creator or admins can edit
        return $user->id === $paper->created_by || $user->user_type === 'admin' || $user->user_type === 'super_admin';
    }
}
