// 1. DETECTOR DE CACHÉ Y TOKEN
window.addEventListener('pageshow', function(event) {
    
    // Si la página viene de la memoria caché (botón atrás), recargamos
    if (event.persisted) {
        window.location.reload();
        return;
    }

    // Ocultamos el cuerpo por seguridad visual
    const cuerpo = document.getElementById('cuerpo');
    cuerpo.style.display = 'none';

    // Buscamos el token
    const token = localStorage.getItem('token');

    // CASO 1: NO HAY TOKEN (Intento de acceso ilegal)
    if (!token) {
        // CAMBIO AQUÍ: Redirigimos a tu archivo de error
        window.location.replace('no-permisos.html');
    } else {
        // CASO 2: HAY TOKEN, VALIDAMOS CON EL SERVIDOR
        fetch('api-protegida.php', {
            method: 'GET',
            headers: { 'Authorization': 'Bearer ' + token }
        })
        .then(res => {
            if (!res.ok) throw new Error("Token inválido");
            return res.json();
        })
        .then(data => {
            // ¡TODO BIEN! Mostramos la página
            cuerpo.style.display = 'block';
            document.getElementById('mensaje').innerText = "Hola, " + data.usuario;
            document.getElementById('hora').innerText = data.hora;
        })
        .catch(err => {
            // CASO 3: TOKEN FALSO O CADUCADO
            localStorage.removeItem('token');
            // CAMBIO AQUÍ: Redirigimos a tu archivo de error
            window.location.replace('no-permisos.html');
        });
    }
});

// 2. BOTÓN DE CERRAR SESIÓN
document.addEventListener('DOMContentLoaded', () => {
    const botonSalir = document.getElementById('logoutBtn');
    
    if (botonSalir) {
        botonSalir.addEventListener('click', () => {
            // Ocultamos la página antes de salir
            document.getElementById('cuerpo').style.display = 'none';
            
            localStorage.removeItem('token');
            
            // EL LOGOUT VOLUNTARIO SIGUE YENDO AL LOGIN (Correcto)
            window.location.replace('login.html');
        });
    }
});