<?php

namespace App\Http\Controllers;

use App\Mail\InquiryMail;
use App\Models\Inquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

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
            Inquiry::create([
                'name'    => $validated['name'],
                'email'   => $validated['email'],
                'message' => $validated['message'],
            ]);

            Mail::to(config('mail.from.address'))
                ->send(new InquiryMail(
                    $validated['name'],
                    $validated['email'],
                    $validated['message']
                ));

            // ▼ 【修正】送信後の遷移先を仕様通りの商品一覧画面（products.index）に変更 ▼
            return redirect()
                ->route('products.index')
                ->with('success', 'お問い合わせを送信しました！');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', '送信に失敗しました：' . $e->getMessage());
        }
    }
}