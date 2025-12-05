<?php

/**
 * Authentication Helper Functions
 * 
 * Helper functions untuk authentication dan authorization
 */

if (!function_exists('isAdmin')) {
    /**
     * Check if current user is admin
     */
    function isAdmin(): bool
    {
        $user = session('user');
        return isset($user['role']) && $user['role'] === 'admin';
    }
}

if (!function_exists('isProgrammer')) {
    /**
     * Check if current user is programmer
     */
    function isProgrammer(): bool
    {
        $user = session('user');
        return isset($user['role']) && $user['role'] === 'programmer';
    }
}

if (!function_exists('isQC')) {
    /**
     * Check if current user is QC
     */
    function isQC(): bool
    {
        $user = session('user');
        return isset($user['role']) && $user['role'] === 'qc';
    }
}

if (!function_exists('getUserId')) {
    /**
     * Get current user ID
     */
    function getUserId(): ?int
    {
        $user = session('user');
        return $user['id'] ?? null;
    }
}

if (!function_exists('getUserRefId')) {
    /**
     * Get current user ref_id (programmer_id or qc_id)
     */
    function getUserRefId(): ?int
    {
        $user = session('user');
        return $user['ref_id'] ?? null;
    }
}

if (!function_exists('getUserRole')) {
    /**
     * Get current user role
     */
    function getUserRole(): ?string
    {
        $user = session('user');
        return $user['role'] ?? null;
    }
}

if (!function_exists('canAccessTask')) {
    /**
     * Check if user can access specific task
     */
    function canAccessTask(int $taskProgrammerId, int $taskQcId): bool
    {
        if (isAdmin()) {
            return true;
        }

        if (isProgrammer()) {
            return getUserRefId() === $taskProgrammerId;
        }

        if (isQC()) {
            return getUserRefId() === $taskQcId;
        }

        return false;
    }
}

if (!function_exists('canModifyTask')) {
    /**
     * Check if user can modify task
     */
    function canModifyTask(int $taskProgrammerId): bool
    {
        if (isAdmin()) {
            return true;
        }

        if (isProgrammer()) {
            return getUserRefId() === $taskProgrammerId;
        }

        return false;
    }
}

if (!function_exists('canUpdateTaskStatus')) {
    /**
     * Check if user can update task status
     */
    function canUpdateTaskStatus(int $taskQcId, ?string $currentStatus = null): bool
    {
        if (isAdmin()) {
            return true;
        }

        if (isQC()) {
            // QC can only update tasks assigned to them
            if (getUserRefId() !== $taskQcId) {
                return false;
            }

            // QC cannot update BELUM_DIKERJAKAN tasks
            if ($currentStatus === 'BELUM_DIKERJAKAN') {
                return false;
            }

            return true;
        }

        return false;
    }
}

