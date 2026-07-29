<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>商品登録</title>
</head>
<body>
    <h1>商品登録</h1>

    <!-- ファイルアップロードを行うため enctype="multipart/form-data" を指定 -->
    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>商品名：</label><br>
        <input type="text" name="product_name" value="{{ old('product_name') }}"><br><br>

        <label>会社名：</label><br>
        <select name="company_id">
            <option value="">選択してください</option>
            @foreach($companies as $company)
                <option value="{{ $company->id }}" {{ old('company_id') == $company->id ? 'selected' : '' }}>
                    {{ $company->company_name }}
                </option>
            @endforeach
        </select><br><br>

        <label>価格：</label><br>
        <input type="number" name="price" value="{{ old('price') }}"><br><br>

        <label>在庫数：</label><br>
        <input type="number" name="stock" value="{{ old('stock', 0) }}"><br><br>

        <label>説明：</label><br>
        <textarea name="description">{{ old('description') }}</textarea><br><br>

        <label>画像：</label><br>
        <input type="file" name="img_path"><br><br>

        <button type="submit">登録する</button>
    </form>

    <br>
    <a href="{{ route('products.index') }}">一覧に戻る</a>
</body>
</html>