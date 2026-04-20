<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Models\User;
use App\Models\MyClass;
use App\Models\StudentClass;
use Illuminate\Support\Str;

class ClassLinkRosterSyncService
{
    protected $client;
    protected $accessToken;

    public function __construct()
    {
        $this->client = Http::baseUrl(config('services.classlink_roster.api_url'));
    }

    protected function getAccessToken()
    {
        $response = Http::post(config('services.classlink_roster.token_url'), [
            'client_id' => config('services.classlink_roster.client_id'),
            'client_secret' => config('services.classlink_roster.client_secret'),
            'grant_type' => 'client_credentials',
        ]);

        if ($response->successful()) {
            $this->accessToken = $response->json()['access_token'];
        } else {
            throw new \Exception('Failed to get ClassLink access token.');
        }
    }

    public function sync()
    {
        $this->getAccessToken();

        $this->syncUsers('teachers');
        $this->syncUsers('students');
        $this->syncClasses();
        $this->syncEnrollments();
    }

    protected function syncUsers($role)
    {
        $response = $this->client->withToken($this->accessToken)->get($role);

        if ($response->successful()) {
            foreach ($response->json()['users'] as $classlinkUser) {
                User::updateOrCreate(
                    ['classlink_id' => $classlinkUser['sourcedId']],
                    [
                        'first_name' => $classlinkUser['givenName'],
                        'last_name' => $classlinkUser['familyName'],
                        'email' => $classlinkUser['email'],
                        'role_id' => ($role == 'teachers') ? 1 : 2,
                        'password' => bcrypt(Str::random(16)),
                        'status' => 'active',
                        'user_type' => 'sso',
                        'sso_type' => 'classlink',
                    ]
                );
            }
        }
    }

    protected function syncClasses()
    {
        $response = $this->client->withToken($this->accessToken)->get('classes');

        if ($response->successful()) {
            foreach ($response->json()['classes'] as $classlinkClass) {
                MyClass::updateOrCreate(
                    ['classlink_id' => $classlinkClass['sourcedId']],
                    [
                        'name' => $classlinkClass['title'],
                        'description' => $classlinkClass['classCode'],
                        'status' => 'active',
                    ]
                );
            }
        }
    }

    protected function syncEnrollments()
    {
        $response = $this->client->withToken($this->accessToken)->get('enrollments');

        if ($response->successful()) {
            foreach ($response->json()['enrollments'] as $enrollment) {
                $user = User::where('classlink_id', $enrollment['userSourcedId'])->first();
                $class = MyClass::where('classlink_id', $enrollment['classSourcedId'])->first();

                if ($user && $class) {
                    StudentClass::updateOrCreate(
                        ['classlink_id' => $enrollment['sourcedId']],
                        [
                            'student_id' => $user->id,
                            'class_id' => $class->id,
                        ]
                    );
                }
            }
        }
    }
}
