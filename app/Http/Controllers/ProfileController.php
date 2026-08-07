<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect; // 追加
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Validation\Rule; // Ruleを使うとより安全です

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
    $user = $request->user();

    $request->validate([
        'name'       => ['required', 'string', 'max:255'],
        'name_kanji' => ['required', 'string', 'max:255'],
        'name_kana'  => ['required', 'string', 'max:255'],
        'email'      => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
    ]);

    $user->fill($request->only(['name', 'name_kanji', 'name_kana', 'email']));

    // メールアドレスが変更された場合のみ認証ステータスをリセットする
    if ($user->isDirty('email')) {
        $user->email_verified_at = null;
    }

    $user->save();

    // テストが期待しているリダイレクト先（/profile）に合わせて設定
    return redirect()->route('mypage.index')->with('status', 'profile-updated');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}