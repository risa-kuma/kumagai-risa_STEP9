<?php

use App\Models\Company;

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('new users can register', function () {
    // 必須リレーションである会社データを作成
    $company = Company::factory()->create();

    $response = $this->post('/register', [
        'name' => 'Test User',
        'name_kanji' => 'テスト 太郎',
        'name_kana' => 'テスト タロウ',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'company_id' => $company->id,
    ]);

    // 【重要】もしバリデーションエラーがあったら詳細を表示する
    if ($response->getSession()->has('errors')) {
        dd($response->getSession()->get('errors')->toArray());
    }
    // 認証状態の確認
    $this->assertAuthenticated();
    
    // リダイレクト先を AuthenticatedSessionController で設定した products.index に修正
    $response->assertRedirect(route('products.index', absolute: false));
});