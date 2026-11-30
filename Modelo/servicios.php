<?php
require_once __DIR__ . '/../Config/Sesion.php';
$conn = obtenerConexion();

$sql = "SELECT * FROM servicios ORDER BY tipoS"; // Ordenar los servicios por tipo
$resultado = mysqli_query($conn, $sql);

$prevTipo = null;

// Función para obtener el stock disponible de un servicio específico
function obtenerStockDisponible($servicio_id)
{
    global $conn;
    $stmt = mysqli_prepare($conn, "SELECT stock_disponible FROM servicios WHERE id_servicio = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $servicio_id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        if ($res && $fila = mysqli_fetch_assoc($res)) {
            mysqli_stmt_close($stmt);
            return (int)$fila['stock_disponible'];
        }
        mysqli_stmt_close($stmt);
    }
    return 0;
}

// Función para actualizar el stock disponible de un servicio específico
function actualizarStockDisponible($servicio_id, $nuevo_stock)
{
    global $conn;
    $stmt = mysqli_prepare($conn, "UPDATE servicios SET stock_disponible = ? WHERE id_servicio = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ii", $nuevo_stock, $servicio_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}
?>

<div id="carrito-container">
    <div id="carrito-icon" onclick="toggleCarrito()">🛒</div>
    <h3>Detalle de compras</h3>

    <form id="form-compra" action="../Modelo/carrito.php" method="post">
        <div id="carrito-content">

            <!-- El contenido del carrito se mostrará aquí -->
        </div>
        <button id="btn-comprar" type="submit">Comprar</button>
    </form>

</div>
<?php
while ($servicio = mysqli_fetch_assoc($resultado)) {
    $stock_disponible = $servicio['stock_disponible'];
    $tipo_actual = $servicio['tipoS'];

    if ($tipo_actual !== $prevTipo) {
        // Mostrar el tipo solo cuando cambia
        $prevTipo = $tipo_actual;
?>
        <div class="category-container">
            <h2 class="title"><?php echo $tipo_actual; ?></h2>
            <hr>
        </div>
    <?php
    }
    ?>
    <div class="product-container">
        <div class="container">
            <img src="../Img/<?php echo $servicio['imagen']; ?>" alt="<?php echo $servicio['nombre']; ?>" class="product-image">
            <div class="product-details">
                <div class="product-name"><?php echo $servicio['nombre']; ?></div>
                <div class="product-description"><?php echo $servicio['descripcion']; ?></div>
                <div class="product-price">$<?php echo $servicio['precio']; ?></div>
                <div class="product-stock">Stock Disponible: <?php echo $stock_disponible; ?></div>
                <div class="quantity-selector">
                    <label class="quantity-label">Cantidad:</label>
                    <input class="quantity-input" type="number" min="1" max="<?php echo $stock_disponible; ?>" value="1">
                    <button class="increment-button" onclick="incrementQuantity(this)">+</button>
                </div>
                <button class="add-to-cart-button" onclick="addToCart(<?php echo $servicio['id_servicio']; ?>, '<?php echo $servicio['nombre']; ?>', <?php echo $servicio['precio']; ?>, <?php echo $stock_disponible; ?>)">Añadir al carrito</button>
            </div>
        </div>
    </div>

    <div id="stock-message" class="stock-message">
        <span class="close-btn" onclick="closeMessage()">&times;</span>
        <p id="stock-message-content"></p>
    </div>

<?php
}
?>

<script>
    /*CARRITO */

    // Variable global para almacenar el precio total
    var precioTotal = 0;

    function calcularTotalCarrito() {
        var total = 0;
        var carritoItems = document.querySelectorAll('.carrito-item');
        carritoItems.forEach(function(item) {
            var precio = parseFloat(item.dataset.precio);
            var cantidad = parseInt(item.querySelector('.carrito-cantidad').innerText);
            total += precio * cantidad;
        });
        return total;
    }

    var cantidadAgregada = {};

    function addToCart(id_servicio, nombre, precio, stock_disponible) {
        // Obtener la cantidad seleccionada por el usuario
        var cantidadSeleccionada = parseInt(event.target.closest('.product-details').querySelector('.quantity-input').value);

        // Establecer la cantidad predeterminada en 1 si no se proporciona ninguna cantidad
        cantidadSeleccionada = isNaN(cantidadSeleccionada) || cantidadSeleccionada <= 0 ? 1 : cantidadSeleccionada;

        // Verificar si el producto ya está en el carrito
        var carritoItems = document.querySelectorAll('.carrito-item');
        var productoExistente = Array.from(carritoItems).find(item => item.dataset.nombre === nombre);

        // Verificar si la cantidad seleccionada excede el límite permitido (20)
        if (productoExistente) {
            var cantidadActual = parseInt(productoExistente.querySelector('.carrito-cantidad').innerText);
            var totalCantidad = cantidadActual + cantidadSeleccionada;
            if (totalCantidad > 20) {
                showStockMessage("Solo puedes comprar hasta 20 unidades de este producto.");
                return; // No se agrega el producto al carrito si excede el límite
            }
        } else {
            if (cantidadSeleccionada > 20) {
                showStockMessage("Solo puedes comprar hasta 20 unidades de este producto.");
                return; // No se agrega el producto al carrito si excede el límite
            }
        }

        // Verificar si la cantidad seleccionada es mayor que cero y si hay stock disponible
        if (cantidadSeleccionada > 0 && cantidadSeleccionada <= stock_disponible) {
            if (productoExistente) {
                // Si el producto ya está en el carrito, incrementar la cantidad
                var cantidadActual = parseInt(productoExistente.querySelector('.carrito-cantidad').innerText);
                var nuevaCantidad = cantidadActual + cantidadSeleccionada;
                // Verificar si la nueva cantidad excede el stock disponible
                if (nuevaCantidad <= stock_disponible) {
                    productoExistente.querySelector('.carrito-cantidad').innerText = nuevaCantidad;
                    productoExistente.querySelector('.carrito-precio').innerText = `$${(nuevaCantidad * precio).toFixed(2)}`;
                } else {
                    showStockMessage("No hay suficiente stock disponible");
                    return; // No se agrega el producto al carrito si no hay suficiente stock
                }
            } else {
                // Si el producto no está en el carrito, añadirlo
                var totalProducto = cantidadSeleccionada * precio;
                var carritoContent = document.getElementById('carrito-content');
                var nuevoItem = document.createElement('div');
                nuevoItem.classList.add('carrito-item', 'carrito-item-added');
                nuevoItem.dataset.nombre = nombre;
                nuevoItem.dataset.precio = precio;
                nuevoItem.dataset.id_servicio = id_servicio; // Añadir el id_servicio como un atributo de datos
                nuevoItem.innerHTML = `
                <span class="carrito-nombre">${nombre}</span>
                <span class="carrito-cantidad">${cantidadSeleccionada}</span>
                <span class="carrito-precio">$${totalProducto.toFixed(2)}</span>
                <button class="eliminar-btn" onclick="eliminarItem(this)">Eliminar</button>
            `;
                carritoContent.appendChild(nuevoItem);
            }

            // Actualizar el precio total
            precioTotal = calcularTotalCarrito();
            // Actualizar el texto del botón "Comprar"
            document.getElementById('btn-comprar').textContent = `Comprar - Total: $${precioTotal.toFixed(2)}`;
            document.getElementById('btn-comprar').style.display = 'block';

            // Actualizar la cantidad del producto en el formulario
            var inputHidden = document.querySelector(`input[name="productos[]"][value*='${id_servicio}']`);
            if (inputHidden) {
                var cantidadActual = parseInt(inputHidden.dataset.cantidad);
                inputHidden.dataset.cantidad = cantidadActual + cantidadSeleccionada;
                inputHidden.value = JSON.stringify({
                    id_servicio: id_servicio,
                    nombre: nombre,
                    precio: precio,
                    cantidad: cantidadActual + cantidadSeleccionada,
                    total: parseFloat(inputHidden.dataset.total) + totalProducto
                });
            } else {
                // Si el producto no está en el formulario, agregar un nuevo campo oculto
                var inputHidden = document.createElement('input');
                inputHidden.type = 'hidden';
                inputHidden.name = 'productos[]';
                inputHidden.value = JSON.stringify({
                    id_servicio: id_servicio,
                    nombre: nombre,
                    precio: precio,
                    cantidad: cantidadSeleccionada,
                    total: totalProducto
                });
                inputHidden.dataset.cantidad = cantidadSeleccionada;
                inputHidden.dataset.total = totalProducto;
                document.getElementById('form-compra').appendChild(inputHidden);
            }
        } else {
            // Mostrar un mensaje de error si la cantidad seleccionada es cero o si no hay suficiente stock disponible
            var errorMessage = cantidadSeleccionada === 0 ? "Seleccione al menos un producto para agregar al carrito." : "No hay suficiente stock disponible.";
            showStockMessage(errorMessage);
        }

        // Reiniciar el campo de cantidad a 1 después de agregar un producto
        event.target.closest('.product-details').querySelector('.quantity-input').value = 1;
    }

    function incrementQuantity(button) {
        const quantityInput = button.previousElementSibling;
        const stockAvailable = parseInt(quantityInput.getAttribute('max'));
        const currentQuantity = parseInt(quantityInput.value);

        if (currentQuantity < stockAvailable) {
            quantityInput.value = currentQuantity + 1;
        }
    }


    function eliminarItem(botonEliminar) {
        var item = botonEliminar.parentNode;
        var nombre = item.dataset.nombre;
        var precio = parseFloat(item.dataset.precio);
        var cantidad = parseInt(item.querySelector('.carrito-cantidad').innerText);
        var totalProducto = precio * cantidad;

        // Actualizar el precio total
        precioTotal -= totalProducto;
        // Actualizar el texto del botón "Comprar"
        document.getElementById('btn-comprar').textContent = `Comprar - Total: $${precioTotal.toFixed(2)}`;

        // Eliminar el elemento del DOM
        item.parentNode.removeChild(item);
    }



    // Función para eliminar un elemento del carrito
    function eliminarItem(botonEliminar) {
        var item = botonEliminar.parentNode;
        var nombre = item.dataset.nombre;
        var precio = parseFloat(item.dataset.precio);
        var cantidad = parseInt(item.querySelector('.carrito-cantidad').innerText);
        var totalProducto = precio * cantidad;

        // Actualizar el precio total
        precioTotal -= totalProducto;
        // Actualizar el texto del botón "Comprar"
        document.getElementById('btn-comprar').textContent = `Comprar - Total: $${precioTotal.toFixed(2)}`;

        // Eliminar el elemento del DOM
        item.parentNode.removeChild(item);
    }



    // Función para alternar la visibilidad del contenido del carrito
    function toggleCarrito() {
        var carritoContent = document.getElementById('carrito-content');
        if (carritoContent.style.display === 'block') {
            carritoContent.style.display = 'none';
        } else {
            carritoContent.style.display = 'block';
        }
    }


    /*/////////////// */
    function showStockMessage(message) {
        const stockMessage = document.getElementById('stock-message');
        const stockMessageContent = document.getElementById('stock-message-content');
        stockMessageContent.textContent = message;
        stockMessage.style.display = 'block';
    }

    function closeMessage() {
        const stockMessage = document.getElementById('stock-message');
        stockMessage.style.display = 'none';
    }

    function incrementQuantity(button) {
        var input = button.parentNode.querySelector('.quantity-input');
        var currentValue = parseInt(input.value);
        var maxValue = parseInt(input.max);

        if (currentValue < maxValue) {
            input.value = currentValue + 1;
        }
    }
</script>

<style>
    /*////////////////////// */
    /*///CARRITO //////*/
    /*///////////////////// */
    /* Estilos de ejemplo para el contenedor del carrito */
    #carrito-container {
        position: fixed;
        top: 100px;
        right: 20px;
        width: 250px;
        background-color: #f2f2f2;
        border: 1px solid #ccc;
        padding: 10px;
        text-align: center;
        border-radius: 20px;
    }


    #carrito-icon {
        cursor: pointer;
        font-size: 24px;
        margin-bottom: 5px;
        display: inline-block;
        margin: 0 auto;
    }


    #carrito-content {
        display: none;
        margin-top: 10px;
        text-align: left;
        margin-bottom: 10px;


    }

    /* Estilos de ejemplo para cada ítem del carrito */
    .carrito-item {
        padding: 5px;
        font-size: 14px;
        display: flex;
        flex-direction: column;
        margin-bottom: 10px;
    }

    /* Estilos de ejemplo para ítems agregados al carrito */
    .carrito-item-added {
        background-color: #d3f2c4;
        border-radius: 10px;
    }

    strong {
        text-transform: uppercase;
    }

    #btn-comprar {
        background-color: #b74add;
        color: white;
        padding: 10px;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        display: none;
        text-align: center;
        margin: 0 auto;
    }

    /*////////////////////// */
    /*///MENSAJE ALERT STOCK */
    /*///////////////////// */

    .stock-message {
        display: none;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background-color: #f0f0f0;
        border: 1px solid #ccc;
        border-radius: 10px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        padding: 30px 50px;
        z-index: 9999;
        max-width: 380px;
        text-align: center;
    }

    .stock-message p {
        margin: 0;
        color: #333;
        font-size: 16px;
        line-height: 1.5;
    }

    .close-btn {
        color: #48216c;
        font-size: 26px;
        font-weight: bold;
        cursor: pointer;
        position: absolute;
        top: 8px;
        right: 16px;
    }

    .close-btn:hover {
        color: #683697;
    }

    /* Agrega transiciones para un efecto suave */
    .stock-message {
        animation: fadeIn 0.3s ease-in-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }
</style>