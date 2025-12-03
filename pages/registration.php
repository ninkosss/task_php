<main class="login-container">
    <h1 class="login">Реєстрація</h1>
    <form action="/register" method="POST">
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
        <label for="password_confirm">
            Підтвердження пароля
            <input type="password" id="password_confirm" name="password_confirm">
        </label>
        <button type="submit" class="contrast">Зареєструватися</button>
    </form>
    <p style="text-align: center; margin-top: 1rem;">
        Вже маєте акаунт? <a href="/login">Увійти</a>
    </p>
</main>

