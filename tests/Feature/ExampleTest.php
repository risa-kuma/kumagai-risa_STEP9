<?php

it('redirects guests to the login page', function () {
    // トップページにアクセス
    $response = $this->get('/');

    // ログインページ(302)へリダイレクトされることを確認
    $response->assertStatus(302);
    $response->assertRedirect(route('login'));
});