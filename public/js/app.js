// Carrito con localStorage
function addToCart(producto) {
  let carrito = JSON.parse(localStorage.getItem('carrito') || '[]');
  const index = carrito.findIndex(i => i.id === producto.id);
  if (index >= 0) carrito[index].cantidad++;
  else carrito.push({ id: producto.id, nombre: producto.nombre, precio: producto.precio, cantidad: 1 });
  localStorage.setItem('carrito', JSON.stringify(carrito));
  updateCartCount();
  alert('✅ Producto agregado al carrito');
}

function updateCartCount() {
  const carrito = JSON.parse(localStorage.getItem('carrito') || '[]');
  const total = carrito.reduce((acc, i) => acc + i.cantidad, 0);
  const el = document.getElementById('cart-count');
  if (el) el.textContent = total;
}

updateCartCount();