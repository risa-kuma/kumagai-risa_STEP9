<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Mail\InquiryMail; // 【追加】インポート
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail; // 【追加】インポート

class InquiryController extends Controller
{
    /**
     * お問い合わせ画面を表示
     */
    public function index()
    {
        return view('inquiry');
    }

    /**
     * お問い合わせの送信・保存処理
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        try {
            // DBに保存
            Inquiry::create([
                'name'    => $validated['name'],
                'email'   => $validated['email'],
                'message' => $validated['message'],
            ]);

            // 2. メール送信処理を追加
            \Illuminate\Support\Facades\Mail::to('admin@example.com')->send(new \App\Mail\InquiryMail(
                $validated['name'],
                $validated['email'],
                $validated['message']
            ));
            // セッションに成功メッセージを持たせてリダイレクト
            return redirect()->to('/inquiry?sent=1')->with('success', 'お問い合わせを送信しました！');
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', '送信に失敗しました：' . $e->getMessage());
        }
    }
}