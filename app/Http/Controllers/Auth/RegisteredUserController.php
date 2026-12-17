<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\PoinCalculator;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nomor_induk' => ['required', 'string', 'max:30', 'unique:'.User::class],
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'kelas' => ['nullable', 'string', 'max:10'],
            'bidang_minat' => ['nullable', Rule::in(array_merge(PoinCalculator::BIDANG_LIST, ['Sains', 'Seni', 'Olahraga', 'Lainnya']))],
            'email' => ['nullable', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'nomor_induk' => $request->nomor_induk,
            'nama_lengkap' => $request->nama_lengkap,
            'kelas' => $request->kelas,
            'bidang_minat' => $request->bidang_minat,
            'email' => $request->email ?: null,
            'password' => Hash::make($request->password),
        ]);

        $user->assignRole('siswa');

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
