document.getElementById('loginForm').addEventListener('submit', function(e) {
    e.preventDefault(); // Evitar recarga

    const user = document.getElementById('username').value;
    const pass = document.getElementById('password').value;

    fetch('login.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ username: user, password: pass })
    })
    .then(res => {
        if (!res.ok) throw new Error("Credenciales malas");
        return res.json();
    })
    .then(data => {
        // CÓDIGO LIMPIO: Guardamos y redirigimos sin molestar
        if (data.token) {
            localStorage.setItem('token', data.token);
            window.location.href = 'bienvenida.html';
        } else {
            throw new Error("El servidor no devolvió un token");
        }
    })
    .catch(err => {
        console.error(err);
        document.getElementById('error').innerText = "Usuario o contraseña incorrectos";
    });
});