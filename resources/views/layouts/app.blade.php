<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Мой блог на Laravel')</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; background: #f4f4f4; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        header { background: #2c3e50; color: white; padding: 1rem 0; margin-bottom: 2rem; }
        header h1 { text-align: center; }
        nav { background: #34495e; padding: 0.5rem 0; }
        nav ul { list-style: none; display: flex; justify-content: center; }
        nav ul li { margin: 0 15px; }
        nav ul li a { color: white; text-decoration: none; padding: 5px 10px; border-radius: 3px; }
        nav ul li a:hover { background: #1acfabff; }
        .content { background: white; padding: 2rem; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-bottom: 2rem; }
        footer { text-align: center; padding: 1rem 0; margin-top: 2rem; color: #7f8c8d; }
        .alert { padding: 15px; margin: 10px 0; border-radius: 4px; }
        .alert-success { background: #768f85ff; color: #155724; border: 1px solid #c3e6cb; }
        .btn { display: inline-block; padding: 10px 20px; background: #3498db; color: white; text-decoration: none; border-radius: 4px; border: none; cursor: pointer; }
        .btn:hover { background: #4b29e2ff; }
        .btn-success { background: #27ae60; }
        .btn-success:hover { background: #229954; }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <h1>Мой первый блог на Laravel</h1>
        </div>
    </header>

    <nav>
        <div class="container">
            <ul>
                <li><a href="/">Главная</a></li>
                <li><a href="/posts">Все посты</a></li>
                <li><a href="/posts/create">Создать пост</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <main class="content">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <footer>
        <div class="container">
            <p>дело сделано</p>
        </div>
    </footer>
</body>
</html>
