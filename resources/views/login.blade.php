<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Вход · Гик-барахолка</title>
    <link rel="stylesheet" href="/login.css">
</head>
<body>
<main>
    <section class="cover">
        <div class="brand">Гик-барахолка</div>
        <img src="/art/collection.svg" alt="">
        <div class="caption">Панель модератора</div>
    </section>
    <form method="post" action="/login">
        @csrf
        <h1>Вход в панель</h1>
        <label for="login">Телефон или почта</label>
        <input id="login" name="login" required autocomplete="username" autocapitalize="none"
               spellcheck="false" placeholder="moderator@geek.test"
               value="{{is_string(old('login')) ? old('login') : ''}}">
        <label for="password">Пароль</label>
        <div class="password">
            <input id="password" type="password" name="password" required autocomplete="current-password">
            <button type="button" id="toggle" aria-controls="password">Показать</button>
        </div>
        <div id="caps" hidden>Включён Caps Lock</div>
        @if($errors->any())
            <div role="alert">{{$errors->first()}}</div>
        @endif
        <button class="submit">Войти</button>
    </form>
</main>
<script>
    const password = document.querySelector('#password');
    const toggle = document.querySelector('#toggle');
    toggle.onclick = () => {
        const reveal = password.type === 'password';
        password.type = reveal ? 'text' : 'password';
        toggle.textContent = reveal ? 'Скрыть' : 'Показать';
    };
    password.onkeyup = event => {
        document.querySelector('#caps').hidden = !event.getModifierState('CapsLock');
    };
</script>
</body>
</html>
