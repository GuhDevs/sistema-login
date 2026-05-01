const email = document.querySelector('input[name="email"]');
const senha = document.querySelector('input[name="senha"]');
const form = document.querySelector("form");

form.addEventListener("submit", (e) => {
    if (senha.value.length < 4) {
        e.preventDefault();
        alert("Senha muito curta");
    }
});

email.addEventListener("input", () => {
    if (!email.value.includes("@")) {
        email.style.borderColor = "red";
    } else {
        email.style.borderColor = "#3b82f6";
    }
});