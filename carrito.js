document.addEventListener("DOMContentLoaded", () => {
    const cartContainer = document.querySelector(".cart-items");
    const subtotalElement = document.getElementById("subtotalPrice");
    const shippingElement = document.getElementById("shippingCost");
    const discountElement = document.getElementById("discountAmount");
    const totalElement = document.getElementById("totalPrice");
    const selectDireccion = document.getElementById("selectDireccion");
    const tipoCliente = document.getElementById("tipoCliente");
    const btnVaciar = document.getElementById("clearCart");
    const btnPedido = document.getElementById("makeOrder");

    let cart = JSON.parse(localStorage.getItem("cart")) || [];

    function renderCart() {
        cartContainer.innerHTML = "";
        let subtotal = 0;

        if (cart.length === 0) {
            cartContainer.innerHTML = "<p>🛍️ Tu carrito está vacío.</p>";
            subtotalElement.textContent = "0.00";
            calcularTotal();
            return;
        }

        cart.forEach((item, index) => {
            subtotal += item.precio * item.cantidad;
            cartContainer.innerHTML += `
                <div class="cart-item d-flex align-items-center justify-content-between border p-2 mb-2 rounded bg-light">
                    <div class="d-flex align-items-center">
                        <img src="${item.imagen}" alt="${item.nombre}" class="cart-img me-3" style="width: 80px; height: 80px; object-fit: cover;">
                        <div>
                            <strong>${item.nombre}</strong><br>
                            <span>Q${item.precio.toFixed(2)} c/u</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <button class="btn btn-danger btn-sm me-2" onclick="updateQuantity(${index}, -1)">-</button>
                        <span>${item.cantidad}</span>
                        <button class="btn btn-primary btn-sm ms-2" onclick="updateQuantity(${index}, 1)">+</button>
                    </div>
                    <button class="btn btn-danger btn-sm" onclick="removeItem(${index})">Eliminar</button>
                </div>`;
        });

        subtotalElement.textContent = subtotal.toFixed(2);
        calcularTotal();
    }

    window.updateQuantity = function (index, change) {
        cart[index].cantidad += change;
        if (cart[index].cantidad <= 0) cart.splice(index, 1);
        localStorage.setItem("cart", JSON.stringify(cart));
        renderCart();
    };

    window.removeItem = function (index) {
        cart.splice(index, 1);
        localStorage.setItem("cart", JSON.stringify(cart));
        renderCart();
    };

    function calcularTotal() {
        let subtotal = parseFloat(subtotalElement.textContent);
        let envio = obtenerEnvio();
        let descuento = 0;

        if (tipoCliente.value === "Empresa/Compra por mayor") {
            const totalProductos = cart.reduce((acc, item) => acc + item.cantidad, 0);
            if (totalProductos >= 6) descuento = subtotal * 0.15;
        }

        const total = subtotal + envio - descuento;
        shippingElement.textContent = envio.toFixed(2);
        discountElement.textContent = descuento.toFixed(2);
        totalElement.textContent = total.toFixed(2);
    }

    function obtenerEnvio() {
        if (!selectDireccion.value) return 0;
        const precio = selectDireccion.options[selectDireccion.selectedIndex].text.match(/Q(\d+)/);
        return precio ? parseFloat(precio[1]) : 0;
    }

    selectDireccion.addEventListener("change", calcularTotal);
    tipoCliente.addEventListener("change", calcularTotal);

    btnVaciar.addEventListener("click", () => {
        if (confirm("¿Deseas vaciar el carrito?")) {
            localStorage.removeItem("cart");
            cart = [];
            renderCart();
        }
    });

    btnPedido.addEventListener("click", async () => {
        const nombre = document.getElementById("nombreCliente").value.trim();
        const telefono = document.getElementById("telefonoCliente").value.trim();
        const direccionEspecifica = document.getElementById("direccionEspecifica").value.trim();
        const municipio = selectDireccion.value;
        const tipo = tipoCliente.value;

        if (!nombre || !telefono || !direccionEspecifica || !municipio || !tipo) {
            alert("⚠️ Por favor, completa todos los campos.");
            return;
        }

        if (cart.length === 0) {
            alert("🛒 Tu carrito está vacío.");
            return;
        }

        const subtotal = parseFloat(subtotalElement.textContent);
        const envio = parseFloat(shippingElement.textContent);
        const descuento = parseFloat(discountElement.textContent);
        const total = parseFloat(totalElement.textContent);

        // 🔹 Corrección: municipio ahora es un campo independiente
        const pedido = {
            productos: cart,
            total,
            direccion: direccionEspecifica,
            nombre,
            telefono,
            municipio,
            tipo_cliente: tipo
        };

        try {
            const response = await fetch("guardar_pedido.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(pedido)
            });

            const resultado = await response.json();

            if (resultado.success) {
                const numeroTelefono = "40790247";
                let mensaje = `🧾 *Nuevo Pedido Day-Fresh*\n\n👤 *Cliente:* ${nombre}\n📞 *Teléfono:* ${telefono}\n🏠 *Dirección:* ${direccionEspecifica}, ${municipio}\n💳 *Tipo:* ${tipo}\n\n🛍️ *Productos:*\n`;

                cart.forEach(p => {
                    mensaje += `• ${p.nombre} - ${p.aroma || "-"} - ${p.cantidad} x Q${p.precio}\n`;
                });

                mensaje += `\n📦 *Subtotal:* Q${subtotal}\n🚚 *Envío:* Q${envio}\n🎁 *Descuento:* Q${descuento}\n💰 *Total:* Q${total}\n\n Hola necesito estos productos 🌿`;

                const url = `https://wa.me/${numeroTelefono}?text=${encodeURIComponent(mensaje)}`;
                alert("✅ Pedido realizado con éxito. Serás dirigido a WhatsApp.");
                window.open(url, "_blank");

                localStorage.removeItem("cart");
                cart = [];
                renderCart();
                document.getElementById("formCliente").reset();
            } else {
                alert("❌ Error al guardar el pedido: " + resultado.message);
            }
        } catch (error) {
            console.error("Error al enviar datos:", error);
            alert("❌ No se pudo conectar con el servidor.");
        }
    });

    renderCart();
});
