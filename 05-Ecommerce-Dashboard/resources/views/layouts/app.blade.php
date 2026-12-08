<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">E-Commerce Admin</a>
            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('users.index') }}">Users</a>
                <a class="nav-link" href="{{ route('products.index') }}">Products</a>
                <a class="nav-link" href="{{ route('categories.index') }}">Categories</a>
                <a class="nav-link" href="{{ route('sellers.index') }}">Sellers</a>
                <a class="nav-link" href="{{ route('orders.index') }}">Orders</a>
            </div>
        </div>
    </nav>
    <div class="container">
        @if($errors->any())<div class="alert alert-danger"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        @yield('content')
    </div>
<script>
document.querySelectorAll('input[type=file][name=image]').forEach(input=>{
 input.addEventListener('change',()=>{const img=input.parentElement.querySelector('.upload-preview')||input.nextElementSibling;if(!img||!input.files[0])return; if(img.dataset.url) URL.revokeObjectURL(img.dataset.url);img.dataset.url=URL.createObjectURL(input.files[0]);img.src=img.dataset.url;img.style.display='block';});
});
</script></body>
</html>
