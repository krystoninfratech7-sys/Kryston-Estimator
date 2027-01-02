<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\MasterSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    private const ALLOWED_KEYS = [
        'company', 'rates', 'extras', 'specs', 'payments',
        'marketRates', 'boqItems', 'internal', 'costing',
    ];

    public function updateMaster(Request $request, string $key)
    {
        if (!in_array($key, self::ALLOWED_KEYS, true)) {
            return response()->json(['message' => 'Invalid master setting key.'], 404);
        }

        $value = $request->except(['_token', '_method']);
        MasterSetting::updateOrCreate(
            ['setting_key' => $key],
            ['value_json' => $value, 'updated_by' => $request->user()->id]
        );

        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'update_master',
            'entity_type' => 'master_setting',
            'entity_id' => $key,
        ]);

        return response()->json(['ok' => true]);
    }

    public function listUsers()
    {
        return response()->json(
            User::select('id', 'username', 'name', 'role', 'is_active', 'must_change_password', 'created_at')
                ->orderBy('id')
                ->get()
                ->map(fn ($u) => [
                    'id' => $u->id,
                    'username' => $u->username,
                    'name' => $u->name ?? $u->username,
                    'role' => $u->role,
                    'active' => $u->is_active ? 1 : 0,
                    'must_change_password' => (bool) $u->must_change_password,
                ])
        );
    }

    public function createUser(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string|max:64|unique:users,username',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,staff',
        ]);

        $user = User::create([
            'name' => $data['username'],
            'username' => $data['username'],
            'email' => $data['username'] . '@kryston.local',
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'is_active' => true,
            'must_change_password' => true,
        ]);

        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'create_user',
            'entity_type' => 'user',
            'entity_id' => (string) $user->id,
            'details_json' => ['username' => $user->username, 'role' => $user->role],
        ]);

        return response()->json($user->only(['id', 'username', 'role', 'is_active', 'must_change_password']), 201);
    }

    public function updateUser(Request $request, User $user)
    {
        $data = $request->validate([
            'role' => 'sometimes|in:admin,staff',
            'is_active' => 'sometimes|boolean',
            'active' => 'sometimes|boolean',
            'password' => 'sometimes|string|min:8',
        ]);

        if (array_key_exists('active', $data) && !array_key_exists('is_active', $data)) {
            $data['is_active'] = (bool) $data['active'];
        }
        unset($data['active']);

        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
            $data['must_change_password'] = true;
        }

        $user->update($data);

        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'update_user',
            'entity_type' => 'user',
            'entity_id' => (string) $user->id,
        ]);

        return response()->json($user->only(['id', 'username', 'role', 'is_active', 'must_change_password']));
    }

    public function deleteUser(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return response()->json(['message' => 'You cannot delete your own account.'], 422);
        }

        $username = $user->username;
        $userId = $user->id;
        $user->delete();

        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'delete_user',
            'entity_type' => 'user',
            'entity_id' => (string) $userId,
            'details_json' => ['username' => $username],
        ]);

        return response()->json(['ok' => true]);
    }

    public function auditLogs()
    {
        $logs = AuditLog::leftJoin('users', 'audit_logs.user_id', '=', 'users.id')
            ->select('audit_logs.*', 'users.username as user_name')
            ->orderByDesc('audit_logs.id')
            ->limit(200)
            ->get()
            ->map(fn ($l) => [
                'id' => $l->id,
                'at' => $l->created_at?->format('Y-m-d H:i:s'),
                'user' => $l->user_name ?? 'system',
                'action' => $l->action,
                'item' => $l->entity_type . ($l->entity_id ? ' #' . $l->entity_id : ''),
            ]);
        return response()->json($logs);
    }
}
