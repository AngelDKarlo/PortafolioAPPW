function precios(){
    const producto = document.getElementById("Holamundo");
    const precio = document.getElementById("precio");

    producto.addEventListener("change",()=>{
        let valor = producto.value;

        if(valor === "tel"){
            precio.innerText = "$10,000.00";
        }
        else if(valor === "laptop"){
            precio.innerText = "$20,000.00";
        }
        else if(valor === "PC"){
            precio.innerText = "$30,000.00";
        }
    });
}