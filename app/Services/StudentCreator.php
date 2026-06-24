<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StudentCreator
{
    /**
     * User and academic profile must be created together to avoid orphan records.
     *
     * @param  array{name:string,email:string,password:string,course_id:int,rm:string,class_name:string}  $data
     */
    public function create(array $data): StudentProfile
    {
        return DB::transaction(function () use ($data): StudentProfile {
            $user = User::query()->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => UserRole::Aluno,
                'is_active' => true,
            ]);

            return StudentProfile::query()->create([
                'user_id' => $user->id,
                'course_id' => $data['course_id'],
                'rm' => $data['rm'],
                'class_name' => $data['class_name'],
            ]);
        });
    }
}
