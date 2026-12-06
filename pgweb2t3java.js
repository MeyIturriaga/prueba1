function crearprod(id, nombre, precio) {
    return {
        id: id,
        nombre: nombre,
        precio: precio,
        llamarhtml: document.getElementById(id),
        coincide: function(texto) {
            return this.llamarhtml.textContent.toLowerCase().includes(texto);
        },
        mostrar: function() {
            this.llamarhtml.style.display = "block";
        },
        ocultar: function() {
            this.llamarhtml.style.display = "none";
        }
    };
}

const productos = [
    crearprod("notebook", "Notebook Lenovo", 750000),
    crearprod("telefono", "iPhone", 500000),
    crearprod("tablet", "Tablet Apple", 600000),
    crearprod("mouse", "Mouse", 15000),
    crearprod("audifonos", "Audífonos", 30000),
    crearprod("teclado", "Teclado", 40000),
    crearprod("pesas", "Pesas", 20000),
    crearprod("pelota", "Pelota de fútbol", 10000)
];

const carrito = [];
let promodesc  = false;

productos.forEach(producto => {
    const boton = document.createElement("button");
    boton.textContent = "Agregar al carrito";
    boton.addEventListener("click", () => {
        carrito.push(producto);
        sumacarrito();
    });
    producto.llamarhtml.appendChild(boton);
});

document.getElementById("activar-promocion").addEventListener("click", () => {
    promodesc = true;
    document.getElementById("aviso-promocion").textContent =
        "Promocion activa, 10% de descuento aplicado al total del carrito.";
    sumacarrito();
});

function sumacarrito() {
    const subtotal = carrito.reduce((total, producto) => total + producto.precio, 0);
    const total = promodesc ? subtotal * 0.9 : subtotal;
    document.getElementById("resumen-carrito").textContent =
        `Productos: ${carrito.length} //// total $${total}`;
}

function buscar() {
    const texto = document.getElementById("busqueda-producto").value.trim().toLowerCase();
    let encontrados = 0;

    productos.forEach(producto => {
        if (producto.coincide(texto)) {
            producto.mostrar();
            encontrados++;
        } else {
            producto.ocultar();
        }
    });

    document.getElementById("sin-coincidencias").style.display =
        encontrados === 0 ? "block" : "none";
}