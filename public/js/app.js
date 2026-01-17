/* ===================================================
   MODAL LOGIN
   =================================================== */

function openLogin() {
    const modal = document.getElementById("loginModal");
    if (modal) modal.style.display = "flex";
}

function closeLogin() {
    const modal = document.getElementById("loginModal");
    if (modal) modal.style.display = "none";
}

// Cerrar modal al hacer clic fuera
window.addEventListener("click", function (event) {
    const modal = document.getElementById("loginModal");
    if (event.target === modal) closeLogin();
});


/* ===================================================
   UTILIDADES DE FORMULARIOS
   =================================================== */

// Solo permitir letras
function soloLetras(input) {
    input.value = input.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '');
}

// Mostrar mensaje de error bajo input
function mostrarError(input, mensaje) {
    let error = input.nextElementSibling;

    if (!error || !error.classList.contains("input-error")) {
        error = document.createElement("small");
        error.classList.add("input-error");
        error.style.color = "red";
        error.style.fontSize = "11px";
        input.after(error);
    }

    error.innerText = mensaje;
}

// Limpiar error
function limpiarError(input) {
    const error = input.nextElementSibling;
    if (error && error.classList.contains("input-error")) {
        error.remove();
    }
}


/* ===================================================
   LÓGICA PRINCIPAL
   =================================================== */

document.addEventListener("DOMContentLoaded", function () {

    /* ---------- MENU RESPONSIVE ---------- */
    const toggle = document.querySelector('.menu-toggle');
    const menu = document.querySelector('.nav-menu');
    if (toggle && menu) {
        toggle.addEventListener('click', () => menu.classList.toggle('active'));
    }

    /* ---------- LÓGICA DE CHECKBOXES Y BOTÓN ---------- */
    const check1 = document.getElementById("check1");
    const check2 = document.getElementById("check2");
    const btnRegistro = document.getElementById("btnRegistro");

    function validarCheckboxes() {
        if (check1 && check2 && btnRegistro) {
            const ambosAceptados = check1.checked && check2.checked;
            btnRegistro.disabled = !ambosAceptados;
            
            // Ajuste visual dinámico
            if (ambosAceptados) {
                btnRegistro.style.opacity = "1";
                btnRegistro.style.cursor = "pointer";
            } else {
                btnRegistro.style.opacity = "0.5";
                btnRegistro.style.cursor = "not-allowed";
            }
        }
    }

    if (check1 && check2) {
        check1.addEventListener("change", validarCheckboxes);
        check2.addEventListener("change", validarCheckboxes);
        validarCheckboxes(); // Ejecutar al cargar por si el navegador recordó los checks
    }

    /* ---------- MOSTRAR / OCULTAR CONTRASEÑA ---------- */
    const toggleIcons = document.querySelectorAll(".toggle-password");
    toggleIcons.forEach(icon => {
        icon.addEventListener("click", () => {
            const inputId = icon.getAttribute("data-target");
            const input = document.getElementById(inputId);
            if (!input) return;

            if (input.type === "password") {
                input.type = "text";
                icon.classList.replace("fa-eye", "fa-eye-slash");
            } else {
                input.type = "password";
                icon.classList.replace("fa-eye-slash", "fa-eye");
            }
        });
    });

    /* ---------- VALIDACIONES EN TIEMPO REAL ---------- */
    const nombre = document.getElementById("nombre");
    const apellido = document.getElementById("apellido");
    const email = document.getElementById("email");
    const password = document.getElementById("password");
    const confirmPassword = document.getElementById("password_confirmation");

    if (nombre) nombre.addEventListener("input", () => soloLetras(nombre));
    if (apellido) apellido.addEventListener("input", () => soloLetras(apellido));

    if (email) {
        email.addEventListener("blur", () => {
            if (email.value !== "" && !email.value.includes("@")) {
                email.style.border = "1px solid red";
                mostrarError(email, "Correo inválido");
            } else {
                email.style.border = "";
                limpiarError(email);
            }
        });
    }

    if (confirmPassword && password) {
        const validarPassword = () => {
            if (confirmPassword.value === "") {
                confirmPassword.style.border = "";
            } else if (confirmPassword.value !== password.value) {
                confirmPassword.style.border = "1px solid red";
            } else {
                confirmPassword.style.border = "1px solid green";
            }
        };
        confirmPassword.addEventListener("input", validarPassword);
        password.addEventListener("input", validarPassword);
    }

    /* ---------- BOTÓN REGISTRO (EFECTO LOADING) ---------- */
    const form = document.querySelector('form[action*="registro"]');
    if (form && btnRegistro) {
        form.addEventListener("submit", function (e) {
            // Solo si el botón no está deshabilitado
            if (!btnRegistro.disabled) {
                btnRegistro.disabled = true;
                btnRegistro.innerText = "Registrando...";
                btnRegistro.style.opacity = "0.7";
            }
        });
    }
});

