// --- Manejo de Formularios de Login y Registro con Validaciones Mejoradas ---
document.addEventListener("DOMContentLoaded", function () {
    // --- Almacenamiento Local (Simulación de Base de Datos) ---
    let usuarios = JSON.parse(localStorage.getItem("usuarios")) || [];

    // --- Cargar datos de ejemplo si no hay usuarios ---
    if (usuarios.length === 0) {
        usuarios = [
            {
                nombre: "Administrador",
                usuario: "admin",
                contrasena: "admin123", // Credencial de prueba
            },
        ];
        localStorage.setItem("usuarios", JSON.stringify(usuarios));
    }

    // --- Elementos del DOM ---
    const loginForm = document.getElementById("loginFormElement");
    const registerForm = document.getElementById("registerFormElement");
    const loginMessageDiv = document.getElementById("loginMessage");
    const registerMessageDiv = document.getElementById("registerMessage");
    const loginDiv = document.getElementById("loginForm");
    const registerDiv = document.getElementById("registerForm");
    const showRegisterLink = document.getElementById("showRegister");
    const showLoginLink = document.getElementById("showLogin");

    // Función de utilidad para limpiar mensajes
    const clearMessages = () => {
        loginMessageDiv.innerHTML = "";
        registerMessageDiv.innerHTML = "";
    };

    // --- Lógica para el formulario de Login ---
    if (loginForm) {
        loginForm.addEventListener("submit", function (event) {
            event.preventDefault();

            const usuario = document.getElementById("usuario").value;
            const contrasena = document.getElementById("contrasena").value;

            clearMessages();

            // Buscar usuario solo por nombre de usuario y verificar la contraseña
            const usuarioEncontrado = usuarios.find(
                (u) => u.usuario === usuario && u.contrasena === contrasena
            );

            if (usuarioEncontrado) {
                // Caso de éxito
                loginMessageDiv.innerHTML = `<div class="success-message">¡Inicio de sesión exitoso! Bienvenido ${usuarioEncontrado.nombre}. Redirigiendo...</div>`;
                // Esperamos 2 segundos antes de redirigir
                const coleccionUrl = loginForm.dataset.coleccionUrl;

                // Esperamos 2 segundos antes de redirigir
                setTimeout(function () {
                    window.location.href = coleccionUrl; // Usamos la URL correcta
                }, 2000);
            } else {
                // Caso de error
                loginMessageDiv.innerHTML = `<div class="error-message">Usuario o contraseña incorrectos. Inténtalo de nuevo.</div>`;
            }
        });
    }

    // --- Lógica para el formulario de Registro (Simplificada) ---
    if (registerForm) {
        registerForm.addEventListener("submit", function (event) {
            event.preventDefault();

            // Solo necesitamos estos tres campos
            const nombre = document.getElementById("nombre").value;
            const usuario = document.getElementById("usuarioRegistro").value;
            const contrasena =
                document.getElementById("contrasenaRegistro").value;

            clearMessages();

            // 1. Validaciones básicas
            if (!nombre || !usuario || !contrasena) {
                registerMessageDiv.innerHTML = `<div class="error-message">Por favor, completa todos los campos.</div>`;
                return;
            }

            // 2. Verificar si el nombre de usuario ya existe
            const usuarioExistente = usuarios.find(
                (u) => u.usuario === usuario
            );
            if (usuarioExistente) {
                registerMessageDiv.innerHTML =
                    '<div class="error-message">El nombre de usuario ya está registrado</div>';
                return;
            }

            // 3. Guardar usuario (Caso de éxito)
            const nuevoUsuario = {
                nombre: nombre,
                usuario: usuario,
                contrasena: contrasena,
            };

            usuarios.push(nuevoUsuario);
            localStorage.setItem("usuarios", JSON.stringify(usuarios)); // ¡Guardamos en el almacenamiento local!

            // Mostrar mensaje de éxito y limpiar/redirigir
            registerMessageDiv.innerHTML = `<div class="success-message">¡Registro completado con éxito! Ahora puedes iniciar sesión.</div>`;

            // Limpiamos el formulario de registro y cambiamos al login
            setTimeout(function () {
                registerForm.reset();
                registerDiv.style.display = "none";
                loginDiv.style.display = "block";
                loginMessageDiv.innerHTML = `<div class="success-message">Usa tus nuevas credenciales para entrar.</div>`;
                registerMessageDiv.innerHTML = "";
            }, 2500);
        });
    }

    // --- Lógica para cambiar entre formularios (Conservada) ---
    if (showRegisterLink && showLoginLink && loginDiv && registerDiv) {
        showRegisterLink.addEventListener("click", () => {
            loginDiv.style.display = "none";
            registerDiv.style.display = "block";
            clearMessages();
        });

        showLoginLink.addEventListener("click", () => {
            registerDiv.style.display = "none";
            loginDiv.style.display = "block";
            clearMessages();
        });
    }
});
