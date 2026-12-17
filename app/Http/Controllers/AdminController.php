<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $activeUsers = User::where('active', true)->count();
        $inactiveUsers = User::where('active', false)->count();

        $users = User::latest()->take(10)->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'activeUsers',
            'inactiveUsers',
            'users'
        ));
    }

    public function activate(User $user): RedirectResponse
    {
        abort_if($user->role === 'admin', 403);

        $user->active = true;
        $user->save();

        return redirect()->route('admin.dashboard')
            ->with('success', 'Conta ativada com sucesso!');
    }

    public function deactivate(User $user): RedirectResponse
    {
        abort_if($user->role === 'admin', 403);

        abort_if($user->id === auth()->id(), 403);

        $user->active = false;
        $user->save();

        return redirect()->route('admin.dashboard')
            ->with('success', 'Conta desativada com sucesso!');
    }

    public function edit(User $user)
    {
        abort_if($user->role === 'admin', 403);

        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        abort_if($user->role === 'admin', 403);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();

        return redirect()->route('admin.dashboard')
            ->with('success', 'Usuário atualizado com sucesso!');
    }

    public function destroy(User $user): RedirectResponse
    {
        abort_if($user->role === 'admin', 403);

        abort_if($user->id === auth()->id(), 403);

        DB::transaction(function () use ($user) {
            $attachments = $user->notes()
                ->with('attachments')
                ->get()
                ->pluck('attachments')
                ->flatten();

            foreach ($attachments as $attachment) {
                Storage::disk('private')->delete($attachment->file_path);
            }

            $user->delete();
        });

        return redirect()->route('admin.dashboard')
            ->with('success', 'Usuário excluído com sucesso!');
    }
}
