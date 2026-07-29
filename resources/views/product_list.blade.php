<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>商品一覧</title>
</head>
<body>
    <h1>商品一覧</h1>

    <a href="{{ route('products.create') }}">新規登録</a>

    <ul>
        @foreach ($products as $product)
            <li>
                @if($product->img_path)
                    <img src="{{ asset('storage/' . $product->img_path) }}" alt="{{ $product->product_name }}" width="50">
                @endif
                
                <strong>{{ $product->product_name }}</strong> 
                @if($product->company)
                    （{{ $product->company->company_name }}）
                @endif
                - {{ $product->price }}円（在庫: {{ $product->stock }}）
                |
                <a href="{{ route('products.show', $product->id) }}">詳細</a>
                |
                <a href="{{ route('products.edit', $product->id) }}">編集</a>
            </li>
        @endforeach
    </ul>
</body>
</html>