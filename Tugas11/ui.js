// Konfirmasi hapus
function confirmDelete() {
    return confirm("Yakin ingin menghapus aset multimedia ini?");
}

// Dark / Light Mode
const themeToggle = document.getElementById('themeToggle');
const savedTheme = localStorage.getItem('theme') || 'light';
document.documentElement.setAttribute('data-theme', savedTheme);
if (themeToggle) {
    themeToggle.textContent = savedTheme === 'dark' ? '☀️' : '🌙';
    themeToggle.addEventListener('click', () => {
        const current = document.documentElement.getAttribute('data-theme');
        const next = current === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-theme', next);
        localStorage.setItem('theme', next);
        themeToggle.textContent = next === 'dark' ? '☀️' : '🌙';
    });
}

// Live Search & Filter Kategori
const searchInput = document.getElementById('searchInput');
const pills = document.querySelectorAll('.pill');
const cards = document.querySelectorAll('.card');
let activeFilter = 'all';

function filterCards() {
    const query = searchInput ? searchInput.value.toLowerCase().trim() : '';
    cards.forEach(card => {
        const type = card.dataset.type;
        const title = card.dataset.title || '';
        const desc = card.dataset.desc || '';
        const matchType = activeFilter === 'all' || type === activeFilter;
        const matchSearch = title.includes(query) || desc.includes(query);
        card.style.display = (matchType && matchSearch) ? 'flex' : 'none';
    });
}

if (searchInput) {
    searchInput.addEventListener('input', filterCards);
}

pills.forEach(pill => {
    pill.addEventListener('click', () => {
        pills.forEach(p => p.classList.remove('active'));
        pill.classList.add('active');
        activeFilter = pill.dataset.filter;
        filterCards();
    });
});

// Live Preview untuk Gambar, Video, dan Audio saat Upload/Edit
function previewMedia(event) {
    const file = event.target.files[0];
    const container = document.getElementById('previewContainer');
    if (!container) return;
    container.innerHTML = '';
    if (!file) return;

    const url = URL.createObjectURL(file);
    if (file.type.startsWith('image/')) {
        container.innerHTML = `<img src="${url}" alt="Preview">`;
    } else if (file.type.startsWith('video/')) {
        container.innerHTML = `<video src="${url}" controls></video>`;
    } else if (file.type.startsWith('audio/')) {
        container.innerHTML = `<audio src="${url}" controls></audio>`;
    } else {
        container.innerHTML = `<p style="font-size:0.85rem;color:var(--text-muted)">📄 File dipilih: <strong>${file.name}</strong></p>`;
    }
}