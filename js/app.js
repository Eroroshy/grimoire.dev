console.log("Grimoire.dev cargado");

document.querySelector("form").addEventListener("submit", function(e){

    let nombre = document.querySelector("[name='nombre']").value;
    let email = document.querySelector("[name='email']").value;

    if(nombre.length < 3){
        alert("El nombre está muy corto");
        e.preventDefault();
    }

    if(!email.includes("@")){
        alert("Correo inválido");
        e.preventDefault();
    }

});