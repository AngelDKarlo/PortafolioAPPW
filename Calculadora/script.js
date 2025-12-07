let ecuasion = "";


function agregarNumero(value){
    let pantalla = document.getElementById("pantalla");

    pantalla.innerText += value;
    ecuasion.innerText += value;
}

function agregarOpeador(value){
    let pantalla = document.getElementById("pantalla");
    
    pantalla.innerText += value;
    ecuasion.innerText += value;
}

function calcular(){
    let ecuasionATexto = ecuasion.value;
    let prueba = document.getElementById("prueba");

    if(ecuasion == ""){
        prueba.innerText += "Essta vacio";
    }
    let datos = ecuasionATexto.split('');
    
    let numeros =[];
    let operadores = [];
    let numero;
    let nose1 = 0;
    let nose2 = 0;

    

    for(let i = 0; i < datos.length();i++){
        if(datos[i] == '*' || datos[i] == '/' || datos[i] == '+' || datos[i] == '-'){
            operadores[nose1] = datos[i];
            numeros[nose2] = numero;
            
            nose1++;
            nose2++;
        } else{
            numero *= datos[i];
        }
    }

    prueba.innerText += "Es;

}