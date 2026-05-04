const postsContainer = document.getElementById("posts");
const feedMessage = document.getElementById("feed-message");

function createPostCard(post) {
	const card = document.createElement("article");
	card.className = "surface rounded-3xl p-6";

	const title = document.createElement("h3");
	title.className = "text-xl font-semibold text-slate-900";
	title.textContent = post.title;

	const meta = document.createElement("p");
	meta.className = "mt-2 text-xs uppercase tracking-[0.3em] text-slate-400";
	const categoryName = post.category ? post.category.name : "Uncategorized";
	meta.textContent = `${categoryName} | ${post.author.name}`;

	const content = document.createElement("p");
	content.className = "mt-4 text-sm text-slate-600";
	content.textContent = post.content;

	const footer = document.createElement("div");
	footer.className = "mt-4 flex items-center justify-between text-xs text-slate-400";

	const date = document.createElement("span");
	date.textContent = formatDate(post.created_at);

	footer.appendChild(date);

	if (post.file_url) {
		const link = document.createElement("a");
		link.href = post.file_url;
		link.target = "_blank";
		link.rel = "noopener";
		link.className = "text-cyan-600 hover:text-cyan-500";
		link.textContent = "View file";
		footer.appendChild(link);
	}

	card.appendChild(title);
	card.appendChild(meta);
	card.appendChild(content);
	card.appendChild(footer);

	return card;
}

async function loadPosts() {
	if (!postsContainer) return;
	postsContainer.innerHTML = "";

	try {
		const result = await apiJson(`${BASE_URL}/user/actions.php?action=list_posts`);
		const posts = result.data || [];

		if (!posts.length) {
			showMessage(feedMessage, "No posts yet.", "info");
			return;
		}

		posts.forEach((post) => {
			postsContainer.appendChild(createPostCard(post));
		});
	} catch (error) {
		showMessage(feedMessage, error.message || "Unable to load posts.", "error");
	}
}

loadPosts();
