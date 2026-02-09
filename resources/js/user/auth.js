document.getElementById('enter').onclick = UserAuth;

function UserAuth() {bbb
    failed_url = "http://helper.my/auth"
    let danger_symbol = ['\\', '/', ':', '=' , '"', "'"]
    let login = document.querySelector('.log').value;
    let password = document.querySelector('.pass').value;
    if(Object.keys(password).length <=8) {
        alert("Вы ввели слишком короткий пароль")
        document.write(document.location.href);
        document.location.href = failed_url;

    }
    for (let i = 0; i < Object.keys(danger_symbol).length; i++) {
        if(login.includes(danger_symbol[i])) {
            alert('Логин содержит недопустимый символ.');
            document.write(document.location.href);
            document.location.href = failed_url;
        }
        if(password.includes(danger_symbol[i])) {
            alert('Пароль содержит недопустимый символ');
            document.write(document.location.href);
            document.location.href = failed_url;
        }
    }
}
