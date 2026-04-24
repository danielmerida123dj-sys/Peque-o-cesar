function validarFormulario() {
    let nombre = document.getElementById("nombre").value.trim();
    let apellido = document.getElementById("apellido").value.trim();
    let email = document.getElementById("email").value.trim();
    let password = document.getElementById("password").value.trim();

    if (nombre === "" || apellido === "" || email === "" || password === "") {
        alert("Por favor, complete todos los campos");
        return false;
    }

    return true;
}