document.getElementById('enter').onclick = RegisterAuth;

function RegisterAuth() {
    console.log("qwqwqw")
    failed_url = "http://helper.my/register"
    let danger_symbol = ['\\', '/', ':', '=' , '"', "'"]
    let email_symbol = ['@', '']
    let login = document.querySelector('.log').value;
    let name = document.querySelector('.name').value;
    let surname = document.querySelector('.surname').value;
    let patronymic = document.querySelector('.patronymic').value;
    let email = document.querySelector('.email').value;
    let password = document.querySelector('.pass').value;
    if(Object.keys(password).length <=8) {
        alert("Вы ввели слишком короткий пароль")
        document.write(document.location.href);
        // document.location.href = failed_url;
    }
    for (let i = 0; i < Object.keys(danger_symbol).length; i++) {
        if(login.includes(danger_symbol[i])) {
            alert('Логин содержит недопустимый символ.');
            document.write(document.location.href);
            // document.location.href = failed_url;
        }
        if(password.includes(danger_symbol[i])) {
            alert('Пароль содержит недопустимый символ');
            document.write(document.location.href);
            // document.location.href = failed_url;
        }
        if(name.includes(danger_symbol[i])) {
            alert('Поле Name содержит недопустимый символ');
            document.write(document.location.href);
            // document.location.href = failed_url;
        }
        if(surname.includes(danger_symbol[i])) {
            alert('Поле Surname содержит недопустимый символ');
            document.write(document.location.href);
            // document.location.href = failed_url;
        }
        if(email.includes(danger_symbol[i])) {
            alert('Поле Email содержит недопустимый символ');
            document.write(document.location.href);
            // document.location.href = failed_url;
        }
    }

}
