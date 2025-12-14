document.addEventListener("DOMContentLoaded", () => {
  // Add to Cart
  document.querySelectorAll(".add-to-cart").forEach(button => {
    button.addEventListener("click", async () => {
      const id = button.dataset.productId;
      button.disabled = true;
      button.textContent = "Adding...";
      try {
        const res = await fetch("/IEMS_Project/api/cart_add.php", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({ id })
        });
        const data = await res.json();
        if (data.success) {
          button.textContent = "Added ✓";
          setTimeout(() => window.location.reload(), 800);
        } else {
          alert(data.error || "Error adding item.");
          button.disabled = false;
          button.textContent = "Add to Cart";
        }
      } catch (err) {
        alert("Network Error: " + err.message);
        button.disabled = false;
        button.textContent = "Add to Cart";
      }
    });
  });
});

// Remove from Cart
async function removeFromCart(productId) {
  if (!confirm("Remove this item from your cart?")) return;
  try {
    const res = await fetch("/IEMS_Project/api/cart_remove.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ id: productId })
    });
    const data = await res.json();
    if (data.success) {
      alert("Item removed!");
      location.reload();
    } else {
      alert("Error: " + data.error);
    }
  } catch (err) {
    alert("Network Error: " + err.message);
  }
}

// Update Quantity
async function updateCart(productId, quantity) {
  try {
    const res = await fetch("/IEMS_Project/api/cart_update.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ id: productId, quantity })
    });
    const data = await res.json();
    if (data.success) {
      console.log("Quantity updated");
      location.reload();
    } else {
      alert("Error: " + data.error);
    }
  } catch (err) {
    alert("Network Error: " + err.message);
  }
}
