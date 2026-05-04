const BASE_URL = document.body.dataset.baseUrl || window.location.origin;

function showMessage(el, text, type = "info") {
	if (!el) return;
	const map = {
		info: "bg-slate-100 text-slate-600",
		success: "bg-emerald-100 text-emerald-700",
		error: "bg-rose-100 text-rose-700",
	};
	el.className = `rounded-lg px-3 py-2 text-sm ${map[type] || map.info}`;
	el.textContent = text;
	el.classList.remove("hidden");
}

async function apiJson(url, options = {}) {
	const headers = options.headers || {};
	if (!headers["Content-Type"]) {
		headers["Content-Type"] = "application/json";
	}

	const response = await fetch(url, {
		...options,
		headers,
	});

	const data = await response.json().catch(() => ({
		success: false,
		message: "Invalid server response.",
	}));

	if (response.status === 401) {
		window.location.href = `${BASE_URL}/login.php`;
		return data;
	}

	if (!response.ok || !data.success) {
		throw data;
	}

	return data;
}

async function apiForm(url, formData, method = "POST") {
	const response = await fetch(url, {
		method,
		body: formData,
	});

	const data = await response.json().catch(() => ({
		success: false,
		message: "Invalid server response.",
	}));

	if (response.status === 401) {
		window.location.href = `${BASE_URL}/login.php`;
		return data;
	}

	if (!response.ok || !data.success) {
		throw data;
	}

	return data;
}

function formatDate(value) {
	if (!value) return "";
	const date = new Date(value);
	return date.toLocaleString();
}
