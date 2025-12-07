function calcularImc(){
    let peso = parseFloat(document.getElementById("peso").value);
    let altura = parseFloat(document.getElementById("altura").value);
    let resultado = document.getElementById("resultado");
    let imagen = document.getElementById("imcImg");
    if(isNaN(peso) || isNaN(altura) || altura <= 0) {
        resultado.innerText = "Por favor ingresa valores válidos.";
        imagen.setAttribute("src", "img/imc.jpg");
        return;
    }
    let imc = peso / (altura * altura);
    resultado.innerText = "Tu IMC es: " + imc.toFixed(2);
    if(imc < 18.5) {
        imagen.setAttribute("src", "img/infrapeso.png");
    } else if(imc < 25) {
        imagen.setAttribute("src", "img/normal.png");
    } else if(imc < 30) {
        imagen.setAttribute("src", "img/sobrepeso.png");
    } else if(imc < 35) {
        imagen.setAttribute("src", "img/obesidad.png");
    } else {
        imagen.setAttribute("src", "img/obesidadM.png");
    }
}
