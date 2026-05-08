const productForm = document.getElementById("product-form");
const formTitle = document.getElementById("form-title");
const formMessage = document.getElementById("form-message");
const resetBtn = document.getElementById("reset-btn");
const searchInput = document.getElementById("search-input");
const productList = document.getElementById("product-list");
const productDetail = document.getElementById("product-detail");
const imagePreview = document.getElementById("image-preview");
const imageInput = document.getElementById("image");
const loginOverlay = document.getElementById("login-overlay");
const loginForm = document.getElementById("login-form");
const loginUsername = document.getElementById("login-username");
const loginPassword = document.getElementById("login-password");
const loginMessage = document.getElementById("login-message");
const passwordOverlay = document.getElementById("password-overlay");
const passwordForm = document.getElementById("password-form");
const currentPasswordInput = document.getElementById("current-password");
const newPasswordInput = document.getElementById("new-password");
const passwordMessage = document.getElementById("password-message");
const cancelPasswordBtn = document.getElementById("cancel-password-btn");
const changePasswordBtn = document.getElementById("change-password-btn");
const adminUser = document.getElementById("admin-user");
const logoutBtn = document.getElementById("logout-btn");
const formPanel = document.getElementById("form-panel");

const idInput = document.getElementById("product-id");
const nameInput = document.getElementById("name");
const categoryInput = document.getElementById("category");
const priceInput = document.getElementById("price");
const stockInput = document.getElementById("stock");
const descriptionInput = document.getElementById("description");

let selectedProductId = null;
let authUser = null;

function setLoginMessage(message, isError = false) {
  loginMessage.textContent = message;
  loginMessage.style.color = isError ? "#b91c1c" : "#7c2d12";
}

function setMessage(message, isError = false) {
  formMessage.textContent = message;
  formMessage.style.color = isError ? "#b91c1c" : "#7c2d12";
}

function setPasswordMessage(message, isError = false) {
  passwordMessage.textContent = message;
  passwordMessage.style.color = isError ? "#b91c1c" : "#7c2d12";
}

function updateAuthView() {
  const isLoggedIn = Boolean(authUser);
  loginOverlay.classList.toggle("hidden", isLoggedIn);
  adminUser.textContent = isLoggedIn ? `已登录：${authUser.username}` : "未登录";
  logoutBtn.style.display = isLoggedIn ? "inline-flex" : "none";
  changePasswordBtn.style.display = isLoggedIn ? "inline-flex" : "none";
  formPanel.classList.toggle("hidden-panel", !isLoggedIn);
}

function updateImagePreview(imageUrl = "", file = null) {
  if (file) {
    const objectUrl = URL.createObjectURL(file);
    imagePreview.className = "image-preview";
    imagePreview.innerHTML = `<img src="${objectUrl}" alt="商品预览图" />`;
    return;
  }

  if (imageUrl) {
    imagePreview.className = "image-preview";
    imagePreview.innerHTML = `<img src="${imageUrl}" alt="商品图片" />`;
    return;
  }

  imagePreview.className = "image-preview empty";
  imagePreview.textContent = "暂未选择图片";
}

function resetForm() {
  productForm.reset();
  idInput.value = "";
  formTitle.textContent = "新增商品";
  setMessage("");
  updateImagePreview();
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
  updateImagePreview(product.image_url || "");
}

function renderDetail(product) {
  if (!product) {
    productDetail.className = "product-detail empty";
    productDetail.textContent = "请选择左侧商品查看详情";
    return;
  }

  productDetail.className = "product-detail";
  productDetail.innerHTML = `
    ${product.image_url ? `<img class="product-image" src="${product.image_url}" alt="${product.name}" />` : ""}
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
  const headers = { ...(options.headers || {}) };
  const isFormData = options.body instanceof FormData;

  if (!isFormData && !headers["Content-Type"]) {
    headers["Content-Type"] = "application/json";
  }

  const response = await fetch(url, {
    credentials: "include",
    ...options,
    headers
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
          ${product.image_url ? `<img class="product-image" src="${product.image_url}" alt="${product.name}" />` : ""}
          <div class="card-meta">
            <span>价格：¥${Number(product.price).toFixed(2)}</span>
            <span>库存：${product.stock}</span>
          </div>
          <div class="card-actions">
            <button class="card-btn view-btn" data-id="${product.id}" type="button">查看</button>
            ${authUser ? `<button class="card-btn edit-btn" data-id="${product.id}" type="button">编辑</button>` : ""}
            ${authUser ? `<button class="card-btn danger delete-btn" data-id="${product.id}" type="button">删除</button>` : ""}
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
      const stillExists = products.some((product) => Number(product.id) === selectedProductId);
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

  const payload = new FormData();
  payload.append("name", nameInput.value.trim());
  payload.append("category", categoryInput.value.trim());
  payload.append("price", priceInput.value.trim());
  payload.append("stock", stockInput.value.trim());
  payload.append("description", descriptionInput.value.trim());

  if (imageInput.files[0]) {
    payload.append("image", imageInput.files[0]);
  }

  const productId = idInput.value.trim();
  const isEditing = Boolean(productId);

  try {
    const url = isEditing ? `/api/product.php?id=${productId}` : "/api/products.php";
    const savedProduct = await request(url, {
      method: "POST",
      body: payload,
      headers: isEditing ? { "X-HTTP-Method-Override": "PUT" } : {}
    });

    selectedProductId = Number(savedProduct.id);
    await loadProducts(searchInput.value.trim());
    await fetchProductDetail(Number(savedProduct.id));
    resetForm();
    setMessage(isEditing ? "商品更新成功" : "商品创建成功");
  } catch (error) {
    setMessage(error.message, true);
  }
});

resetBtn.addEventListener("click", () => {
  resetForm();
});

imageInput.addEventListener("change", () => {
  updateImagePreview("", imageInput.files[0] || null);
});

searchInput.addEventListener("input", (event) => {
  loadProducts(event.target.value.trim());
});

loginForm.addEventListener("submit", async (event) => {
  event.preventDefault();

  try {
    const result = await request("/api/login.php", {
      method: "POST",
      body: JSON.stringify({
        username: loginUsername.value.trim(),
        password: loginPassword.value
      })
    });

    authUser = result.user;
    updateAuthView();
    setLoginMessage("登录成功");
  } catch (error) {
    setLoginMessage(error.message, true);
  }
});

logoutBtn.addEventListener("click", async () => {
  try {
    await request("/api/logout.php", {
      method: "POST",
      body: "{}"
    });
    authUser = null;
    updateAuthView();
    setMessage("已退出登录");
  } catch (error) {
    setMessage(error.message, true);
  }
});

changePasswordBtn.addEventListener("click", () => {
  passwordOverlay.classList.remove("hidden");
  setPasswordMessage("");
  passwordForm.reset();
});

cancelPasswordBtn.addEventListener("click", () => {
  passwordOverlay.classList.add("hidden");
});

passwordForm.addEventListener("submit", async (event) => {
  event.preventDefault();

  try {
    const result = await request("/api/change_password.php", {
      method: "POST",
      body: JSON.stringify({
        current_password: currentPasswordInput.value,
        new_password: newPasswordInput.value
      })
    });

    setPasswordMessage(result.message);
    passwordForm.reset();
    setTimeout(() => {
      passwordOverlay.classList.add("hidden");
    }, 800);
  } catch (error) {
    setPasswordMessage(error.message, true);
  }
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

async function loadAuth() {
  try {
    const result = await request("/api/auth.php", { headers: {} });
    authUser = result.user;
    updateAuthView();
  } catch (error) {
    authUser = null;
    updateAuthView();
  }
}

async function bootstrap() {
  await loadAuth();
  await loadProducts();
  renderDetail(null);
  updateImagePreview();
}

bootstrap();
