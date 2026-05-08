const productForm = document.getElementById("product-form");
const formTitle = document.getElementById("form-title");
const formMessage = document.getElementById("form-message");
const resetBtn = document.getElementById("reset-btn");
const searchInput = document.getElementById("search-input");
const productList = document.getElementById("product-list");
const productDetail = document.getElementById("product-detail");

const idInput = document.getElementById("product-id");
const nameInput = document.getElementById("name");
const categoryInput = document.getElementById("category");
const priceInput = document.getElementById("price");
const stockInput = document.getElementById("stock");
const descriptionInput = document.getElementById("description");

let selectedProductId = null;

function setMessage(message, isError = false) {
  formMessage.textContent = message;
  formMessage.style.color = isError ? "#b91c1c" : "#7c2d12";
}

function resetForm() {
  productForm.reset();
  idInput.value = "";
  formTitle.textContent = "新增商品";
  setMessage("");
}

function fillForm(product) {
  idInput.value = String(product.id);
  nameInput.value = product.name;
  categoryInput.value = product.category;
  priceInput.value = product.price;
  stockInput.value = product.stock;
  descriptionInput.value = product.description;
  formTitle.textContent = "编辑商品";
  setMessage(`正在编辑商品：${product.name}`);
}

function renderDetail(product) {
  if (!product) {
    productDetail.className = "product-detail empty";
    productDetail.textContent = "请选择左侧商品查看详情";
    return;
  }

  productDetail.className = "product-detail";
  productDetail.innerHTML = `
    <span class="tag">${product.category}</span>
    <h3 class="detail-title">${product.name}</h3>
    <div class="detail-row">
      <strong>价格</strong>
      <span>¥${Number(product.price).toFixed(2)}</span>
    </div>
    <div class="detail-row">
      <strong>库存</strong>
      <span>${product.stock}</span>
    </div>
    <div class="detail-row">
      <strong>商品编号</strong>
      <span>#${product.id}</span>
    </div>
    <p class="detail-description">${product.description}</p>
  `;
}

async function request(url, options = {}) {
  const response = await fetch(url, {
    headers: {
      "Content-Type": "application/json"
    },
    ...options
  });

  const data = await response.json().catch(() => ({}));

  if (!response.ok) {
    throw new Error(data.message || "请求失败");
  }

  return data;
}

async function fetchProductDetail(id) {
  try {
    const product = await request(`/api/product.php?id=${id}`);
    selectedProductId = id;
    renderDetail(product);
    highlightSelectedCard();
  } catch (error) {
    renderDetail(null);
    setMessage(error.message, true);
  }
}

function highlightSelectedCard() {
  const cards = document.querySelectorAll(".product-card");
  cards.forEach((card) => {
    const isActive = Number(card.dataset.id) === selectedProductId;
    card.classList.toggle("active", isActive);
  });
}

function renderProductList(products) {
  if (!products.length) {
    productList.innerHTML = '<div class="empty-list">没有找到匹配的商品</div>';
    if (selectedProductId !== null) {
      renderDetail(null);
    }
    return;
  }

  productList.innerHTML = products
    .map((product) => {
      return `
        <article class="product-card" data-id="${product.id}">
          <div class="card-top">
            <h3>${product.name}</h3>
            <span class="tag">${product.category}</span>
          </div>
          <div class="card-meta">
            <span>价格：¥${Number(product.price).toFixed(2)}</span>
            <span>库存：${product.stock}</span>
          </div>
          <div class="card-actions">
            <button class="card-btn view-btn" data-id="${product.id}" type="button">查看</button>
            <button class="card-btn edit-btn" data-id="${product.id}" type="button">编辑</button>
            <button class="card-btn danger delete-btn" data-id="${product.id}" type="button">删除</button>
          </div>
        </article>
      `;
    })
    .join("");

  highlightSelectedCard();
}

async function loadProducts(keyword = "") {
  try {
    const query = keyword ? `?keyword=${encodeURIComponent(keyword)}` : "";
    const products = await request(`/api/products.php${query}`, {
      headers: {}
    });
    renderProductList(products);

    if (selectedProductId !== null) {
      const stillExists = products.some((product) => product.id === selectedProductId);
      if (!stillExists) {
        selectedProductId = null;
        renderDetail(null);
      }
    }
  } catch (error) {
    productList.innerHTML = `<div class="empty-list">${error.message}</div>`;
  }
}

productForm.addEventListener("submit", async (event) => {
  event.preventDefault();

  const payload = {
    name: nameInput.value.trim(),
    category: categoryInput.value.trim(),
    price: Number(priceInput.value),
    stock: Number(stockInput.value),
    description: descriptionInput.value.trim()
  };

  const productId = idInput.value.trim();
  const isEditing = Boolean(productId);

  try {
    const url = isEditing ? `/api/product.php?id=${productId}` : "/api/products.php";
    const method = isEditing ? "PUT" : "POST";
    const savedProduct = await request(url, {
      method,
      body: JSON.stringify(payload)
    });

    selectedProductId = savedProduct.id;
    await loadProducts(searchInput.value.trim());
    await fetchProductDetail(savedProduct.id);
    resetForm();
    setMessage(isEditing ? "商品更新成功" : "商品创建成功");
  } catch (error) {
    setMessage(error.message, true);
  }
});

resetBtn.addEventListener("click", () => {
  resetForm();
});

searchInput.addEventListener("input", (event) => {
  loadProducts(event.target.value.trim());
});

productList.addEventListener("click", async (event) => {
  const button = event.target.closest("button");
  if (!button) {
    const card = event.target.closest(".product-card");
    if (card) {
      await fetchProductDetail(Number(card.dataset.id));
    }
    return;
  }

  const productId = Number(button.dataset.id);

  if (button.classList.contains("view-btn")) {
    await fetchProductDetail(productId);
    return;
  }

  if (button.classList.contains("edit-btn")) {
    try {
      const product = await request(`/api/product.php?id=${productId}`);
      selectedProductId = productId;
      fillForm(product);
      renderDetail(product);
      highlightSelectedCard();
    } catch (error) {
      setMessage(error.message, true);
    }
    return;
  }

  if (button.classList.contains("delete-btn")) {
    const confirmed = window.confirm("确认删除这个商品吗？");
    if (!confirmed) {
      return;
    }

    try {
      await request(`/api/product.php?id=${productId}`, {
        method: "DELETE"
      });

      if (selectedProductId === productId) {
        selectedProductId = null;
        renderDetail(null);
      }

      await loadProducts(searchInput.value.trim());
      resetForm();
      setMessage("商品删除成功");
    } catch (error) {
      setMessage(error.message, true);
    }
  }
});

loadProducts();
renderDetail(null);
