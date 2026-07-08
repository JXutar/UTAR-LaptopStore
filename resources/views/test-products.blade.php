<!DOCTYPE html>
<html>
<head>
    <title>Test Products</title>
</head>
<body>
    <h1>Products</h1>
    @foreach ($products as $product)
        <div>
            @if ($product->image_path)
                <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}" style="width: 180px; height: auto; display: block; margin-bottom: 10px;">
            @endif
            <strong>{{ $product->name }}</strong><br>
            Category: {{ $product->category->name ?? 'No category' }}<br>
            Price: RM {{ number_format($product->price, 2) }}
        </div>
        <hr>
    @endforeach
</body>
</html>
