<!DOCTYPE html>
<html>
<head>
    <title>AI Shop Generator</title>
    <style>
        body {
            font-family: Arial;
            max-width: 600px;
            margin: 50px auto;
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
        }
        button {
            margin-top: 15px;
            padding: 10px 20px;
            background: black;
            color: white;
            border: none;
        }
    </style>
</head>
<body>

<h2>Tạo Website bán hàng bằng AI</h2>

<form method="POST" action="/generate">
    @csrf

    <label>Tên shop</label>
    <input type="text" name="name" required>

    <label>Loại sản phẩm</label>
    <input type="text" name="product" required>

    <label>Mô tả</label>
    <textarea name="description" required></textarea>

    <button type="submit">Tạo website</button>
</form>

</body>
</html>