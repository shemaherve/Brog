const postForm = document.getElementById("post-form");
const postMessage = document.getElementById("post-message");
const categorySelect = document.getElementById("category_id");

async function loadCategories() {
	if (!categorySelect) return;
	categorySelect.innerHTML = "";

	try {
		const result = await apiJson(`${BASE_URL}/user/actions.php?action=list_categories`);
		const categories = result.data || [];

		if (!categories.length) {
			const option = document.createElement("option");
			option.value = "";
			option.textContent = "No categories available";
			categorySelect.appendChild(option);
			return;
		}

		categories.forEach((category) => {
			const option = document.createElement("option");
			option.value = category.id;
			option.textContent = category.name;
			categorySelect.appendChild(option);
		});
	} catch (error) {
		showMessage(postMessage, error.message || "Unable to load categories.", "error");
	}
}

if (postForm) {
	postForm.addEventListener("submit", async (event) => {
		event.preventDefault();
		postMessage.classList.add("hidden");

		const formData = new FormData(postForm);

		try {
			await apiForm(`${BASE_URL}/user/actions.php?action=create_post`, formData, "POST");
			showMessage(postMessage, "Post published.", "success");
			postForm.reset();
		} catch (error) {
			showMessage(postMessage, error.message || "Unable to publish post.", "error");
		}
	});
}

loadCategories();
