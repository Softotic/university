document.addEventListener('DOMContentLoaded', function () {
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    if (togglePassword && passwordInput) {
        togglePassword.addEventListener('click', function () {
            const type = passwordInput.type === 'password' ? 'text' : 'password';
            passwordInput.type = type;
            this.classList.toggle('fa-eye-slash');
        });
    }
});

let buttons = document.querySelectorAll(".button");
    buttons.forEach(btn => {
        btn.addEventListener("click", function (e) {
            let overlay = document.createElement("span");
            overlay.classList.add("overlay");
            this.appendChild(overlay);
            let xValue = e.clientX - this.offsetLeft;
            let yValue = e.clientY - this.offsetTop;
            overlay.style.left = `${xValue}px`;
            overlay.style.top = `${yValue}px`;
        });
    });
