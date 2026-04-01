import "./bootstrap";

// Получаем элементы
const show = document.getElementById("show");
const password = document.getElementById("password");
const confirmPass = document.getElementById("confirmPass");

show.addEventListener("change", () => {
    const type = show.checked ? "text" : "password";
    password.type = type;
    if (confirmPass) {
        confirmPass.type = type;
    }
});
