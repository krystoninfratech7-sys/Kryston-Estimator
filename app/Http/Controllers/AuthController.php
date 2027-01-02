<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\MasterSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('username', $data['username'])->first();

        if (!$user || !$user->is_active || !Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'Invalid username or password.'], 401);
        }

        Auth::login($user);
        $request->session()->regenerate();

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'login',
            'entity_type' => 'user',
            'entity_id' => (string) $user->id,
        ]);

        return response()->json([
            'user' => $this->formatUser($user),
            'csrf_token' => csrf_token(),
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'ok' => true,
            'csrf_token' => csrf_token(),
        ]);
    }

    public function me(Request $request)
    {
        $user = $request->user();
        $settings = MasterSetting::all()->pluck('value_json', 'setting_key')->toArray();

        if ($user->role !== 'admin') {
            unset($settings['internal'], $settings['costing']);
        }

        return response()->json([
            'user' => array_merge($this->formatUser($user), [
                'is_sso' => (bool) $request->session()->get('sso_login', false),
            ]),
            'master' => $settings,
        ]);
    }

    public function changePassword(Request $request)
    {
        if ($request->session()->get('sso_login', false)) {
            return response()->json(['message' => 'Password changes are managed by your CRM for SSO users.'], 403);
        }

        $data = $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8',
        ]);

        $user = $request->user();

        if (!Hash::check($data['current_password'], $user->password)) {
            return response()->json(['message' => 'Current password is incorrect.'], 422);
        }

        $user->password = Hash::make($data['new_password']);
        $user->must_change_password = false;
        $user->save();

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'change_password',
            'entity_type' => 'user',
            'entity_id' => (string) $user->id,
        ]);

        return response()->json(['ok' => true, 'user' => $this->formatUser($user)]);
    }

    private function formatUser(User $user): array
    {
        return [
            'id' => $user->id,
            'username' => $user->username,
            'name' => $user->name ?? $user->username,
            'role' => $user->role,
            'must_change_password' => (bool) $user->must_change_password,
        ];
    }

    public function sso(\Illuminate\Http\Request $request)
    {
        $secret = (string) (config('services.estimator.sso_secret') ?? env('ESTIMATOR_SSO_SECRET', ''));
        $token = (string) $request->query('token', '');
        if ($secret === '' || !str_contains($token, '.')) {
            abort(403, 'Invalid SSO token');
        }

        [$b64, $sig] = explode('.', $token, 2);
        $expected = hash_hmac('sha256', $b64, $secret);
        if (!hash_equals($expected, $sig)) {
            abort(403, 'Invalid SSO signature');
        }

        $json = base64_decode(strtr($b64, '-_', '+/'));
        $data = json_decode($json, true);
        if (!is_array($data) || empty($data['username']) || ($data['exp'] ?? 0) < time()) {
            abort(403, 'SSO token expired');
        }

        $role = in_array($data['role'] ?? '', ['admin', 'staff'], true) ? $data['role'] : 'staff';

        $user = User::where('username', $data['username'])->first();
        if (!$user) {
            $user = new User();
            $user->username = $data['username'];
            $user->email = str_contains($data['username'], '@') ? $data['username'] : ($data['username'] . '@kryston.local');
            $user->password = \Illuminate\Support\Facades\Hash::make(\Illuminate\Support\Str::random(32));
        }
        $user->name = $data['name'] ?? $data['username'];
        $user->role = $role;
        $user->is_active = true;
        $user->must_change_password = false;
        $user->save();

        \Illuminate\Support\Facades\Auth::login($user);
        $request->session()->regenerate();
        $request->session()->put('sso_login', true);

        return redirect('/');
    }
}
