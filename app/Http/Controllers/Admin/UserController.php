<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use Illuminate\Database\QueryException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $user = $request->user();
            if (!($user && $user->isAdmin())) {
                abort(403, 'Unauthorized action.');
            }
            return $next($request);
        });
    }
    public function index()
    {
        $users = User::orderBy('name')->paginate(15)->withQueryString();

        return Inertia::render('Admin/Users/Index', [
            'users' => $users,
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Users/Create');
    }

    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        $startedAt = microtime(true);

        try {
            DB::beginTransaction();
            $user = User::create($data);
            DB::commit();
        } catch (QueryException $exception) {
            DB::rollBack();

            if ($field = $this->getDuplicateConstraintField($exception)) {
                $errors = [$field => [sprintf('A user with this %s already exists.', $field === 'username' ? 'username' : 'email')]];
                $message = $field === 'username' ? 'A user with this username already exists.' : 'A user with this email already exists.';

                return $request->expectsJson()
                    ? response()->json(['message' => $message, 'errors' => $errors], 409)
                    : back()->withErrors($errors)->withInput();
            }

            $this->logUserCreationFailure($request, $exception, $startedAt);
            throw $exception;
        } catch (\Throwable $exception) {
            DB::rollBack();
            $this->logUserCreationFailure($request, $exception, $startedAt);
            throw $exception;
        }

        try {
            // Keep audit/log and post-create side effects from crashing the request.
            // Example: event(new UserCreated($user));
        } catch (\Throwable $exception) {
            Log::warning('User created successfully but a post-create side effect failed.', [
                'user_id' => $user->id,
                'exception' => $exception->getMessage(),
            ]);
        }

        return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
    }

    private function getDuplicateConstraintField(QueryException $exception): ?string
    {
        $message = $exception->getMessage();

        if (str_contains($message, 'users_email_unique') || str_contains($message, 'Duplicate entry') && str_contains($message, 'email')) {
            return 'email';
        }

        if (str_contains($message, 'users_username_unique') || str_contains($message, 'Duplicate entry') && str_contains($message, 'username')) {
            return 'username';
        }

        return null;
    }

    private function logUserCreationFailure(Request $request, \Throwable $exception, float $startedAt): void
    {
        $durationMs = (int) ((microtime(true) - $startedAt) * 1000);
        $user = $request->user();

        Log::error('POST /admin/users failed with 500', [
            'route' => $request->method() . ' ' . $request->path(),
            'duration_ms' => $durationMs,
            'current_user' => $user ? ['id' => $user->id, 'email' => $user->email] : null,
            'payload' => $this->sanitizePayload($request),
            'exception' => [
                'class' => get_class($exception),
                'message' => $exception->getMessage(),
                'trace' => $exception->getTraceAsString(),
            ],
        ]);

        $this->alertOnFailureSpike();
    }

    private function sanitizePayload(Request $request): array
    {
        return Arr::except($request->only(['name', 'username', 'email', 'role']), ['password', 'password_confirmation']);
    }

    private function alertOnFailureSpike(): void
    {
        $cacheKey = 'admin.users.create.500.count';

        if (!Cache::has($cacheKey)) {
            Cache::put($cacheKey, 0, now()->addMinutes(10));
        }

        $count = Cache::increment($cacheKey);
        Cache::put($cacheKey, $count, now()->addMinutes(10));

        if ($count >= 5) {
            Log::alert('High 500 failure rate on POST /admin/users', [
                'window_minutes' => 10,
                'count' => $count,
            ]);
        }
    }

    public function show(User $user)
    {
        return Inertia::render('Admin/Users/Show', [
            'user' => $user,
        ]);
    }

    public function edit(User $user)
    {
        return Inertia::render('Admin/Users/Edit', [
            'user' => $user,
        ]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $user->update($data);
        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }
}
