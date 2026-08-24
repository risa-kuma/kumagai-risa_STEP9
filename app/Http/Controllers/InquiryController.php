<?php

namespace App\Http\Controllers;

use App\Mail\InquiryMail;
use App\Models\Inquiry;
use App\Http\Requests\InquiryStoreRequest; // 1. 追加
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
    // 2. 引数を Request から InquiryStoreRequest に変更
    public function store(InquiryStoreRequest $request)
    {
        // 3. バリデーションはFormRequest側で行われるため、validate() の記述は不要
        $validated = $request->validated();

        try {
            Inquiry::createInquiry($validated);

            Mail::to(config('mail.from.address'))
                ->send(new InquiryMail(
                    $validated['name'],
                    $validated['email'],
                    $validated['message']
                ));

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