const searchInput = document.getElementById('product-search');
const productCards = Array.from(document.querySelectorAll('[data-product-name]'));

if (searchInput && productCards.length > 0) {
	searchInput.addEventListener('input', (event) => {
		const query = event.target.value.trim().toLowerCase();

		productCards.forEach((card) => {
			const productName = card.dataset.productName ?? '';
			const isVisible = productName.includes(query);

			card.hidden = !isVisible;
		});
	});
}
