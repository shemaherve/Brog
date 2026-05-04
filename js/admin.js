const adminMessage = document.getElementById("admin-message");
const categoriesEl = document.getElementById("categories");
const postsEl = document.getElementById("admin-posts");
const categoryForm = document.getElementById("category-form");
const categoryNameInput = document.getElementById("category-name");

function renderCategory(category) {
	const row = document.createElement("div");
	row.className = "flex items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm";

	const name = document.createElement("span");
	name.textContent = category.name;

	const button = document.createElement("button");
	button.className = "text-rose-600 hover:text-rose-500";
	button.textContent = "Delete";
	button.addEventListener("click", async () => {
		try {
			await apiJson(`${BASE_URL}/Admin/actions.php?action=delete_category`, {
				method: "POST",
				body: JSON.stringify({ id: category.id }),
			});
			loadCategories();
		} catch (error) {
			showMessage(adminMessage, error.message || "Unable to delete category.", "error");
		}
	});

	row.appendChild(name);
	row.appendChild(button);
	return row;
}

function renderPost(post) {
	const card = document.createElement("div");
	card.className = "rounded-2xl border border-slate-200 bg-white p-4 text-sm";

	const title = document.createElement("h3");
	title.className = "text-base font-semibold";
	title.textContent = post.title;

	const meta = document.createElement("p");
	meta.className = "mt-1 text-xs uppercase tracking-[0.3em] text-slate-400";
	const categoryName = post.category ? post.category.name : "Uncategorized";
	meta.textContent = `${categoryName} | ${post.author.name}`;

	const actions = document.createElement("div");
	actions.className = "mt-3 flex items-center justify-between";

	const date = document.createElement("span");
	date.className = "text-xs text-slate-400";
	date.textContent = formatDate(post.created_at);

	const button = document.createElement("button");
	button.className = "text-rose-600 hover:text-rose-500";
	button.textContent = "Delete";
	button.addEventListener("click", async () => {
		try {
			await apiJson(`${BASE_URL}/Admin/actions.php?action=delete_post`, {
				method: "POST",
				body: JSON.stringify({ id: post.id }),
			});
			loadPosts();
		} catch (error) {
			showMessage(adminMessage, error.message || "Unable to delete post.", "error");
		}
	});

	actions.appendChild(date);
	actions.appendChild(button);

	card.appendChild(title);
	card.appendChild(meta);
	card.appendChild(actions);

	return card;
}

async function loadCategories() {
	if (!categoriesEl) return;
	categoriesEl.innerHTML = "";

	try {
		const result = await apiJson(`${BASE_URL}/Admin/actions.php?action=list_categories`);
		const categories = result.data || [];

		if (!categories.length) {
			showMessage(adminMessage, "No categories yet.", "info");
			return;
		}

		categories.forEach((category) => {
			categoriesEl.appendChild(renderCategory(category));
		});
	} catch (error) {
		showMessage(adminMessage, error.message || "Unable to load categories.", "error");
	}
}

async function loadPosts() {
	if (!postsEl) return;
	postsEl.innerHTML = "";

	try {
		const result = await apiJson(`${BASE_URL}/Admin/actions.php?action=list_posts`);
		const posts = result.data || [];

		if (!posts.length) {
			return;
		}

		posts.forEach((post) => {
			postsEl.appendChild(renderPost(post));
		});
	} catch (error) {
		showMessage(adminMessage, error.message || "Unable to load posts.", "error");
	}
}

if (categoryForm) {
	categoryForm.addEventListener("submit", async (event) => {
		event.preventDefault();
		adminMessage.classList.add("hidden");

		try {
			await apiJson(`${BASE_URL}/Admin/actions.php?action=create_category`, {
				method: "POST",
				body: JSON.stringify({ name: categoryNameInput.value }),
			});
			categoryNameInput.value = "";
			loadCategories();
		} catch (error) {
			showMessage(adminMessage, error.message || "Unable to create category.", "error");
		}
	});
}

loadCategories();
loadPosts();
