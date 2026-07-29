<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>商品詳細</title>
</head>
<body>
    <h1>商品詳細</h1>

    <p><strong>商品名：</strong> {{ $product->product_name }}</p>
    
    @if($product->company)
        <p><strong>会社名：</strong> {{ $product->company->company_name }}</p>
    @endif

    <p><strong>価格：</strong> {{ $product->price }}円</p>
    <p><strong>在庫数：</strong> {{ $product->stock }}</p>
    <p><strong>説明：</strong> {{ nl2br(e($product->description)) }}</p>

    @if($product->img_path)
        <p><strong>画像：</strong><br>
            <img src="{{ asset('storage/' . $product->img_path) }}" alt="{{ $product->product_name }}" width="200">
        </p>
    @endif

    <br>

    <a href="{{ route('products.edit', $product->id) }}">編集する</a>

    <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="js-delete-form" style="display:inline;" onsubmit="return confirm('本当に削除しますか？');">
        @csrf
        @method('DELETE')
        <button type="submit">削除する</button>
    </form>

    <br><br>
    <a href="{{ route('products.index') }}">一覧に戻る</a>
</body>
</html>