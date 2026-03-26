<style>
    body {
        background: #fdfdf5;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
        color: #1a1a1a;
        /* Evita que aparezca la barra de desplazamiento horizontal */
        overflow-x: hidden; 
        width: 100vw;
    }

    #contenido {
        padding: 20px;
        width: 100%;
        box-sizing: border-box;
    }

    h1 {
        text-align: center;
        margin-top: 40px;
        text-transform: uppercase;
        letter-spacing: 2px;
    }

    /* GRID MEJORADO */
    .grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 40px;
        padding: 20px;
        max-width: 1200px;
        margin: 0 auto;
    }

    .card {
        background: white;
        padding: 20px;
        border-radius: 20px;
        text-align: center;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        transition: 0.3s;
    }

    .card img {
        width: 100%;
        height: 180px;
        object-fit: cover;
        border-radius: 15px;
    }

    /* BOTÓN FLOTANTE */
    #btnCarrito {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 1000;
        background: #a3ff00;
        padding: 12px 20px;
        border-radius: 50px;
        border: none;
        font-weight: bold;
        cursor: pointer;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    /* ESTO HACE QUE EL BOTÓN DESAPAREZCA AL ABRIR EL CARRITO */
    #btnCarrito.oculto {
        opacity: 0;
        pointer-events: none;
    }

    /* PANEL DEL CARRITO - AQUÍ ESTÁ EL TRUCO */
    #panelCarrito {
        position: fixed;
        top: 0;
        right: -400px; /* Bien lejos a la derecha */
        width: 350px;
        height: 100vh;
        background: white;
        padding: 30px;
        z-index: 2000;
        box-shadow: -10px 0 30px rgba(0,0,0,0.1);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        
        /* Hacemos que sea invisible para el navegador mientras está cerrado */
        visibility: hidden; 
        opacity: 0;
    }

    #panelCarrito.activo {
        right: 0;
        visibility: visible;
        opacity: 1;
    }

    /* ELEMENTOS INTERNOS */
    .item-carrito {
        border-bottom: 1px solid #eee;
        padding: 15px 0;
    }

    .btn-cerrar {
        background: #eee;
        border: none;
        width: 35px;
        height: 35px;
        border-radius: 50%;
        cursor: pointer;
    }
</style>

<button id="btnCarrito" onclick="toggleCarrito()">🛒 Ver carrito</button>

<div id="contenido">
    <h1>Tienda Virtual</h1>
    <div class="grid">
        @foreach ($products as $product)
            <div class="card">
                <img src="https://images.vexels.com/media/users/3/202262/isolated/preview/fda4845594941dfc5ada0e952cc3021d-ilustracion-de-la-planta-de-potus.png" alt="producto">
                <h3>{{ $product->name }}</h3>
                <p><strong>$ {{ number_format($product->price ?? 10, 2) }}</strong></p>
                <button onclick='agregarAlCarrito(@json($product))' 
                        style="background:#a3ff00; border:none; padding:10px 20px; border-radius:20px; cursor:pointer; font-weight:bold;">
                    Añadir
                </button>
            </div>
        @endforeach
    </div>
</div>

<div id="panelCarrito">
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h2>Mi Carrito</h2>
        <button class="btn-cerrar" onclick="toggleCarrito()">✕</button>
    </div>
    <div id="carrito"></div>
    <div style="margin-top:20px; border-top:2px solid #f5f5f5; padding-top:20px;">
    
    <h3 id="total">Total: $0</h3>

    <a href="/checkout" 
       style="
       display:block;
       width:100%;
       text-align:center;
       background:#4CAF50;
       color:white;
       padding:12px;
       border-radius:10px;
       text-decoration:none;
       font-weight:bold;
       margin-bottom:10px;
       ">
       Continuar al pago
    </a>

    <button onclick="vaciarCarrito()" 
        style="
        width:100%;
        padding:10px;
        background:#ff4444;
        color:white;
        border:none;
        border-radius:10px;
        cursor:pointer;
        ">
        Vaciar Carrito
    </button>

</div>
</div>

<script>
    let carrito = JSON.parse(localStorage.getItem("carrito")) || [];

    function toggleCarrito() {
        const panel = document.getElementById("panelCarrito");
        const btn = document.getElementById("btnCarrito");
        panel.classList.toggle("activo");
        btn.classList.toggle("oculto");
    }

    function agregarAlCarrito(product) {
        let pos = carrito.findIndex(p => p.id === product.id);
        if (pos !== -1) {
            carrito[pos].cantidad++;
        } else {
            product.cantidad = 1;
            carrito.push(product);
        }
        actualizarUI();
    }

    function eliminarDelCarrito(index) {
        carrito.splice(index, 1);
        actualizarUI();
    }

    function vaciarCarrito() {
        if(confirm("¿Vaciar todo?")) {
            carrito = [];
            actualizarUI();
        }
    }

    function actualizarUI() {
        localStorage.setItem("carrito", JSON.stringify(carrito));
        const div = document.getElementById("carrito");
        const totalElem = document.getElementById("total");
        let total = 0;

        div.innerHTML = carrito.length === 0 ? "<p>No hay productos</p>" : "";

        carrito.forEach((item, index) => {
            let sub = (item.price ?? 10) * item.cantidad;
            total += sub;
            div.innerHTML += `
                <div class="item-carrito">
                    <strong>${item.name}</strong> (x${item.cantidad})<br>
                    $${sub.toFixed(2)} 
                    <button onclick="eliminarDelCarrito(${index})" style="color:red; background:none; border:none; cursor:pointer; font-size:12px;">[Quitar]</button>
                </div>`;
        });
        totalElem.innerText = "Total: $" + total.toFixed(2);
    }

    actualizarUI();

 

</script>