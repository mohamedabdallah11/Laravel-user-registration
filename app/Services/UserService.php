<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserService
{
    protected $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function listUsers()
    {
        return $this->userRepository->getAllPaginated();
    }

    public function storeUser(array $data)
    {
        $data['password'] = Hash::make($data['password']);

        if (isset($data['profile_picture'])) {
            $data['profile_picture'] = $data['profile_picture']->store('profiles', 'public');
        }

        return $this->userRepository->create($data);
    }

    public function updateUser(User $user, array $data)
    {
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        if (isset($data['profile_picture'])) {
            if ($user->profile_picture) {
                Storage::disk('public')->delete($user->profile_picture);
            }
            $data['profile_picture'] = $data['profile_picture']->store('profiles', 'public');
        }

        return $this->userRepository->update($user, $data);
    }

    public function deleteUser(User $user)
    {
        if ($user->profile_picture) {
            Storage::disk('public')->delete($user->profile_picture);
        }
        return $this->userRepository->delete($user);
    }
}
