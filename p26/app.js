
const API_URL = 'api/mahasiswa.php';

const tokenInput = document.getElementById('token');
const daftar = document.getElementById('daftar');

// Mengambil data mahasiswa
async function muatData() {
    try {
        const response = await fetch(API_URL, {
            headers: {
                'Authorization': 'Bearer ' + tokenInput.value
            }
        });

        const hasil = await response.json();

        if (!response.ok) {
            alert(hasil.pesan);
            return;
        }

        daftar.innerHTML = '';

        hasil.data.forEach(mhs => {
            const item = document.createElement('p');

            item.textContent =
                `${mhs.id} - ${mhs.nama} - ${mhs.nim} - ${mhs.email}`;

            daftar.appendChild(item);
        });

    } catch (error) {
        alert('Gagal mengambil data mahasiswa');
    }
}

// Tombol muat data
document.getElementById('btnMuat')
    .addEventListener('click', muatData);

// Menambahkan mahasiswa
document.getElementById('formTambah')
    .addEventListener('submit', async function(event) {
        event.preventDefault();

        const data = {
            nama: document.getElementById('nama').value,
            nim: document.getElementById('nim').value,
            email: document.getElementById('email').value
        };

        try {
            const response = await fetch(API_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': 'Bearer ' + tokenInput.value
                },
                body: JSON.stringify(data)
            });

            const hasil = await response.json();

            alert(hasil.pesan);

            if (response.ok) {
                this.reset();
                muatData();
            }

        } catch (error) {
            alert('Gagal menambahkan mahasiswa');
        }
    });
