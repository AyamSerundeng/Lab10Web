async function loadArtikel() {
    const container = document.getElementById('daftar-artikel');
    container.textContent = 'Memuat data...';

    try {
        const response = await fetch('/Lab10Web/api/artikel.php');
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const result = await response.json();
        if (!result.success) {
            throw new Error(result.message || 'Gagal mengambil data');
        }

        container.replaceChildren();
        result.data.forEach((artikel) => {
            const item = document.createElement('article');
            const judul = document.createElement('h3');
            const isi = document.createElement('p');

            judul.textContent = artikel.judul;
            isi.textContent = artikel.isi;
            item.append(judul, isi);
            container.appendChild(item);
        });

        if (result.data.length === 0) {
            container.textContent = 'Belum ada artikel.';
        }
    } catch (error) {
        container.textContent = 'Gagal memuat data: ' + error.message;
        console.error(error);
    }
}
document.addEventListener('DOMContentLoaded', loadArtikel);

const form = document.getElementById('form-artikel');

form.addEventListener('submit', async (event) => {
    event.preventDefault();

    const payload = {
        judul: document.getElementById('judul').value.trim(),
        isi: document.getElementById('isi').value.trim()
    };

    const pesan = document.getElementById('pesan-api');
    pesan.textContent = 'Mengirim data...';

    try {
        const response = await fetch('/Lab10Web/api/artikel.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': form.dataset.csrf || ''
            },
            body: JSON.stringify(payload)
        });

        const result = await response.json();
        if (!response.ok) {
            throw new Error(result.message || `HTTP ${response.status}`);
        }

        pesan.textContent = result.message;
        form.reset();
        await loadArtikel();
    } catch (error) {
        pesan.textContent = 'Gagal: ' + error.message;
    }
});