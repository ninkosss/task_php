<main class="login-container">
    <h1 class="login">Вхід</h1>
    <form action="/login" method="POST">
        <label for="login">
            Логін
            <input type="text" id="login" name="login" placeholder="username">
        </label>
        <label for="email">
            Електронна пошта
            <input type="text" id="email" name="email" placeholder="user@gmail.com">
        </label>
        <label for="phone">
            Телефон
            <input type="text" id="phone" name="phone" placeholder="+380951235412">
        </label>
        <label for="password">
            Пароль
            <input type="password" id="password" name="password">
        </label>
        <button type="submit" class="contrast">Увійти</button>
    </form>
    <p style="text-align: center; margin-top: 1rem;">
        <a href="#">Забули пароль?</a> | <a href="/registration">Реєстрація</a>
    </p>
</main>

